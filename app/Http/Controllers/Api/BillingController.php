<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\Subscription;
use Stripe\PaymentIntent;
use Stripe\Invoice;

class BillingController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }
    
    /**
     * Get current subscription details
     */
    public function subscription(Request $request): JsonResponse
    {
        try {
            $tenant = $request->current_tenant;
            
            $subscription = null;
            $invoices = [];
            $paymentMethods = [];
            
            if ($tenant->stripe_customer_id) {
                // Get active subscription
                $subscriptions = Subscription::all([
                    'customer' => $tenant->stripe_customer_id,
                    'status' => 'active',
                    'limit' => 1
                ]);
                
                if (!empty($subscriptions->data)) {
                    $subscription = $subscriptions->data[0];
                }
                
                // Get recent invoices
                $stripeInvoices = Invoice::all([
                    'customer' => $tenant->stripe_customer_id,
                    'limit' => 10
                ]);
                
                $invoices = collect($stripeInvoices->data)->map(function ($invoice) {
                    return [
                        'id' => $invoice->id,
                        'amount' => $invoice->amount_paid / 100,
                        'currency' => strtoupper($invoice->currency),
                        'status' => $invoice->status,
                        'created' => date('Y-m-d H:i:s', $invoice->created),
                        'pdf_url' => $invoice->invoice_pdf
                    ];
                });
            }
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'tenant' => $tenant->only(['name', 'email', 'plan_type', 'status', 'trial_ends_at']),
                    'subscription' => $subscription ? [
                        'id' => $subscription->id,
                        'status' => $subscription->status,
                        'plan' => $subscription->items->data[0]->price->nickname ?? 'Unknown',
                        'amount' => $subscription->items->data[0]->price->unit_amount / 100,
                        'currency' => strtoupper($subscription->items->data[0]->price->currency),
                        'interval' => $subscription->items->data[0]->price->recurring->interval,
                        'current_period_start' => date('Y-m-d', $subscription->current_period_start),
                        'current_period_end' => date('Y-m-d', $subscription->current_period_end),
                        'cancel_at_period_end' => $subscription->cancel_at_period_end
                    ] : null,
                    'invoices' => $invoices,
                    'trial_ends_at' => $tenant->trial_ends_at,
                    'is_trial' => $tenant->isOnTrial()
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve subscription details',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Subscribe to a plan
     */
    public function subscribe(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|string',
            'payment_method' => 'required|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $tenant = $request->current_tenant;
            
            // Create or get Stripe customer
            if (!$tenant->stripe_customer_id) {
                $customer = Customer::create([
                    'email' => $tenant->email,
                    'name' => $tenant->name,
                    'metadata' => [
                        'tenant_id' => $tenant->id
                    ]
                ]);
                
                $tenant->update(['stripe_customer_id' => $customer->id]);
            } else {
                $customer = Customer::retrieve($tenant->stripe_customer_id);
            }
            
            // Attach payment method to customer
            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method);
            $paymentMethod->attach(['customer' => $customer->id]);
            
            // Set as default payment method
            Customer::update($customer->id, [
                'invoice_settings' => [
                    'default_payment_method' => $request->payment_method
                ]
            ]);
            
            // Create subscription
            $subscription = Subscription::create([
                'customer' => $customer->id,
                'items' => [
                    ['price' => $request->plan_id]
                ],
                'default_payment_method' => $request->payment_method,
                'expand' => ['latest_invoice.payment_intent']
            ]);
            
            // Update tenant plan
            $planMapping = [
                'price_basic_monthly' => 'basic',
                'price_premium_monthly' => 'premium',
                'price_enterprise_monthly' => 'enterprise'
            ];
            
            $tenant->update([
                'plan_type' => $planMapping[$request->plan_id] ?? 'basic',
                'status' => 'active',
                'stripe_subscription_id' => $subscription->id,
                'trial_ends_at' => null
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Subscription created successfully',
                'data' => [
                    'subscription_id' => $subscription->id,
                    'client_secret' => $subscription->latest_invoice->payment_intent->client_secret ?? null
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create subscription',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Cancel subscription
     */
    public function cancel(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'cancel_at_period_end' => 'sometimes|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $tenant = $request->current_tenant;
            
            if (!$tenant->stripe_subscription_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No active subscription found'
                ], 404);
            }
            
            $cancelAtPeriodEnd = $request->get('cancel_at_period_end', true);
            
            if ($cancelAtPeriodEnd) {
                // Cancel at period end
                $subscription = Subscription::update($tenant->stripe_subscription_id, [
                    'cancel_at_period_end' => true
                ]);
                
                $message = 'Subscription will be cancelled at the end of the billing period';
            } else {
                // Cancel immediately
                $subscription = Subscription::retrieve($tenant->stripe_subscription_id);
                $subscription->cancel();
                
                $tenant->update([
                    'status' => 'cancelled',
                    'stripe_subscription_id' => null
                ]);
                
                $message = 'Subscription cancelled immediately';
            }
            
            return response()->json([
                'status' => 'success',
                'message' => $message,
                'data' => [
                    'subscription_id' => $subscription->id,
                    'status' => $subscription->status,
                    'cancel_at_period_end' => $subscription->cancel_at_period_end
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to cancel subscription',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Resume cancelled subscription
     */
    public function resume(Request $request): JsonResponse
    {
        try {
            $tenant = $request->current_tenant;
            
            if (!$tenant->stripe_subscription_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No subscription found'
                ], 404);
            }
            
            $subscription = Subscription::update($tenant->stripe_subscription_id, [
                'cancel_at_period_end' => false
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Subscription resumed successfully',
                'data' => [
                    'subscription_id' => $subscription->id,
                    'status' => $subscription->status
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to resume subscription',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update payment method
     */
    public function updatePaymentMethod(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'payment_method' => 'required|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $tenant = $request->current_tenant;
            
            if (!$tenant->stripe_customer_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No customer found'
                ], 404);
            }
            
            // Attach new payment method
            $paymentMethod = \Stripe\PaymentMethod::retrieve($request->payment_method);
            $paymentMethod->attach(['customer' => $tenant->stripe_customer_id]);
            
            // Update customer's default payment method
            Customer::update($tenant->stripe_customer_id, [
                'invoice_settings' => [
                    'default_payment_method' => $request->payment_method
                ]
            ]);
            
            // Update subscription's default payment method if exists
            if ($tenant->stripe_subscription_id) {
                Subscription::update($tenant->stripe_subscription_id, [
                    'default_payment_method' => $request->payment_method
                ]);
            }
            
            return response()->json([
                'status' => 'success',
                'message' => 'Payment method updated successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update payment method',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get available plans
     */
    public function plans(): JsonResponse
    {
        try {
            $plans = [
                [
                    'id' => 'price_basic_monthly',
                    'name' => 'Basic Plan',
                    'description' => 'Perfect for small teams getting started',
                    'price' => 29.99,
                    'currency' => 'USD',
                    'interval' => 'month',
                    'features' => [
                        'Up to 5 AI Agents',
                        '1,000 tasks per month',
                        'Basic analytics',
                        'Email support'
                    ]
                ],
                [
                    'id' => 'price_premium_monthly',
                    'name' => 'Premium Plan',
                    'description' => 'Great for growing businesses',
                    'price' => 79.99,
                    'currency' => 'USD',
                    'interval' => 'month',
                    'features' => [
                        'Up to 20 AI Agents',
                        '10,000 tasks per month',
                        'Advanced analytics',
                        'Priority support',
                        'Custom integrations'
                    ]
                ],
                [
                    'id' => 'price_enterprise_monthly',
                    'name' => 'Enterprise Plan',
                    'description' => 'For large organizations with advanced needs',
                    'price' => 199.99,
                    'currency' => 'USD',
                    'interval' => 'month',
                    'features' => [
                        'Unlimited AI Agents',
                        'Unlimited tasks',
                        'Enterprise analytics',
                        '24/7 phone support',
                        'Custom development',
                        'SLA guarantee'
                    ]
                ]
            ];
            
            return response()->json([
                'status' => 'success',
                'data' => $plans
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve plans',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Create payment intent for one-time payments
     */
    public function createPaymentIntent(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'currency' => 'sometimes|string|size:3',
            'description' => 'sometimes|string'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $tenant = $request->current_tenant;
            
            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount * 100, // Convert to cents
                'currency' => $request->get('currency', 'usd'),
                'customer' => $tenant->stripe_customer_id,
                'description' => $request->get('description', 'One-time payment'),
                'metadata' => [
                    'tenant_id' => $tenant->id
                ]
            ]);
            
            return response()->json([
                'status' => 'success',
                'data' => [
                    'client_secret' => $paymentIntent->client_secret,
                    'payment_intent_id' => $paymentIntent->id
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create payment intent',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get invoices
     */
    public function invoices(Request $request): JsonResponse
    {
        try {
            $tenant = $request->current_tenant;
            
            if (!$tenant->stripe_customer_id) {
                return response()->json([
                    'status' => 'success',
                    'data' => []
                ]);
            }
            
            $limit = $request->get('limit', 10);
            
            $stripeInvoices = Invoice::all([
                'customer' => $tenant->stripe_customer_id,
                'limit' => $limit
            ]);
            
            $invoices = collect($stripeInvoices->data)->map(function ($invoice) {
                return [
                    'id' => $invoice->id,
                    'number' => $invoice->number,
                    'amount_due' => $invoice->amount_due / 100,
                    'amount_paid' => $invoice->amount_paid / 100,
                    'currency' => strtoupper($invoice->currency),
                    'status' => $invoice->status,
                    'created' => date('Y-m-d H:i:s', $invoice->created),
                    'due_date' => $invoice->due_date ? date('Y-m-d', $invoice->due_date) : null,
                    'pdf_url' => $invoice->invoice_pdf,
                    'hosted_url' => $invoice->hosted_invoice_url
                ];
            });
            
            return response()->json([
                'status' => 'success',
                'data' => $invoices
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve invoices',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
