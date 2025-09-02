<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Stripe\WebhookSignature;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    /**
     * Handle Stripe webhooks
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');
        $endpoint_secret = config('services.stripe.webhook_secret');
        
        try {
            $event = WebhookSignature::constructEvent($payload, $signature, $endpoint_secret);
        } catch (SignatureVerificationException $e) {
            Log::error('Stripe webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }
        
        // Handle the event
        try {
            switch ($event['type']) {
                case 'customer.subscription.created':
                    $this->handleSubscriptionCreated($event['data']['object']);
                    break;
                    
                case 'customer.subscription.updated':
                    $this->handleSubscriptionUpdated($event['data']['object']);
                    break;
                    
                case 'customer.subscription.deleted':
                    $this->handleSubscriptionDeleted($event['data']['object']);
                    break;
                    
                case 'invoice.payment_succeeded':
                    $this->handleInvoicePaymentSucceeded($event['data']['object']);
                    break;
                    
                case 'invoice.payment_failed':
                    $this->handleInvoicePaymentFailed($event['data']['object']);
                    break;
                    
                case 'customer.subscription.trial_will_end':
                    $this->handleTrialWillEnd($event['data']['object']);
                    break;
                    
                default:
                    Log::info('Unhandled Stripe webhook event: ' . $event['type']);
                    break;
            }
            
            return response()->json(['status' => 'success']);
            
        } catch (\Exception $e) {
            Log::error('Error processing Stripe webhook: ' . $e->getMessage());
            return response()->json(['error' => 'Webhook processing failed'], 500);
        }
    }
    
    /**
     * Handle subscription created
     */
    private function handleSubscriptionCreated($subscription)
    {
        $tenant = \App\Models\Tenant::where('stripe_subscription_id', $subscription['id'])->first();
        
        if ($tenant) {
            $tenant->update([
                'status' => 'active',
                'stripe_subscription_id' => $subscription['id']
            ]);
            
            Log::info("Subscription created for tenant {$tenant->id}");
        }
    }
    
    /**
     * Handle subscription updated
     */
    private function handleSubscriptionUpdated($subscription)
    {
        $tenant = \App\Models\Tenant::where('stripe_subscription_id', $subscription['id'])->first();
        
        if ($tenant) {
            $status = $subscription['status'] === 'active' ? 'active' : 'suspended';
            
            $tenant->update([
                'status' => $status
            ]);
            
            Log::info("Subscription updated for tenant {$tenant->id} - Status: {$status}");
        }
    }
    
    /**
     * Handle subscription deleted
     */
    private function handleSubscriptionDeleted($subscription)
    {
        $tenant = \App\Models\Tenant::where('stripe_subscription_id', $subscription['id'])->first();
        
        if ($tenant) {
            $tenant->update([
                'status' => 'cancelled',
                'stripe_subscription_id' => null
            ]);
            
            Log::info("Subscription cancelled for tenant {$tenant->id}");
        }
    }
    
    /**
     * Handle successful payment
     */
    private function handleInvoicePaymentSucceeded($invoice)
    {
        $tenant = \App\Models\Tenant::where('stripe_customer_id', $invoice['customer'])->first();
        
        if ($tenant) {
            // Update tenant status if it was suspended
            if ($tenant->status === 'suspended') {
                $tenant->update(['status' => 'active']);
            }
            
            // Log successful payment
            Log::info("Payment succeeded for tenant {$tenant->id} - Amount: {$invoice['amount_paid']}");
            
            // You could also store payment records here
            $this->createPaymentRecord($tenant, $invoice);
        }
    }
    
    /**
     * Handle failed payment
     */
    private function handleInvoicePaymentFailed($invoice)
    {
        $tenant = \App\Models\Tenant::where('stripe_customer_id', $invoice['customer'])->first();
        
        if ($tenant) {
            // Don't immediately suspend on first failure
            // You might want to implement a grace period or retry logic
            
            Log::warning("Payment failed for tenant {$tenant->id} - Invoice: {$invoice['id']}");
            
            // Send notification email to tenant about failed payment
            $this->sendPaymentFailedNotification($tenant, $invoice);
        }
    }
    
    /**
     * Handle trial ending soon
     */
    private function handleTrialWillEnd($subscription)
    {
        $tenant = \App\Models\Tenant::where('stripe_subscription_id', $subscription['id'])->first();
        
        if ($tenant) {
            Log::info("Trial ending soon for tenant {$tenant->id}");
            
            // Send trial ending notification
            $this->sendTrialEndingNotification($tenant);
        }
    }
    
    /**
     * Create payment record
     */
    private function createPaymentRecord($tenant, $invoice)
    {
        // You can create a payments table and store payment records
        // For now, we'll just log it
        
        Log::info("Creating payment record for tenant {$tenant->id}", [
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoice['id'],
            'amount' => $invoice['amount_paid'] / 100,
            'currency' => $invoice['currency'],
            'status' => 'succeeded'
        ]);
    }
    
    /**
     * Send payment failed notification
     */
    private function sendPaymentFailedNotification($tenant, $invoice)
    {
        // Implement email notification logic here
        // For now, we'll just log it
        
        Log::info("Sending payment failed notification to tenant {$tenant->id}");
    }
    
    /**
     * Send trial ending notification
     */
    private function sendTrialEndingNotification($tenant)
    {
        // Implement email notification logic here
        // For now, we'll just log it
        
        Log::info("Sending trial ending notification to tenant {$tenant->id}");
    }
}
