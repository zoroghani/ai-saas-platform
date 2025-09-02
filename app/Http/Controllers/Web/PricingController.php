<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $plans = [
            [
                'name' => 'Basic',
                'price' => 29,
                'period' => 'month',
                'description' => 'Perfect for small businesses getting started with AI automation',
                'popular' => false,
                'color' => 'blue',
                'features' => [
                    '5 AI Agents',
                    '1,000 Monthly Tasks',
                    'Basic Analytics',
                    'Email Support',
                    'API Access',
                    '99.9% SLA',
                    '5GB Storage',
                    'Standard Integrations'
                ],
                'limits' => [
                    'agents' => 5,
                    'tasks' => 1000,
                    'storage' => '5GB',
                    'users' => 10
                ]
            ],
            [
                'name' => 'Premium',
                'price' => 79,
                'period' => 'month',
                'description' => 'Ideal for growing companies with advanced automation needs',
                'popular' => true,
                'color' => 'purple',
                'features' => [
                    '25 AI Agents',
                    '10,000 Monthly Tasks',
                    'Advanced Analytics',
                    'Priority Support',
                    'Full API Access',
                    '99.95% SLA',
                    '50GB Storage',
                    'Premium Integrations',
                    'Custom Workflows',
                    'Team Collaboration'
                ],
                'limits' => [
                    'agents' => 25,
                    'tasks' => 10000,
                    'storage' => '50GB',
                    'users' => 100
                ]
            ],
            [
                'name' => 'Enterprise',
                'price' => 199,
                'period' => 'month',
                'description' => 'For large organizations requiring maximum flexibility and support',
                'popular' => false,
                'color' => 'green',
                'features' => [
                    'Unlimited AI Agents',
                    'Unlimited Monthly Tasks',
                    'Enterprise Analytics',
                    '24/7 Phone Support',
                    'White-label API',
                    '99.99% SLA',
                    '500GB Storage',
                    'All Integrations',
                    'Custom Development',
                    'Dedicated Account Manager',
                    'Single Sign-On (SSO)',
                    'Advanced Security'
                ],
                'limits' => [
                    'agents' => 'Unlimited',
                    'tasks' => 'Unlimited',
                    'storage' => '500GB',
                    'users' => 'Unlimited'
                ]
            ]
        ];

        $addons = [
            [
                'name' => 'Additional Storage',
                'price' => 5,
                'unit' => '10GB/month',
                'description' => 'Extra storage space for your data and files'
            ],
            [
                'name' => 'Premium Support',
                'price' => 50,
                'unit' => 'month',
                'description' => '24/7 priority support with dedicated specialist'
            ],
            [
                'name' => 'Custom Integration',
                'price' => 500,
                'unit' => 'one-time',
                'description' => 'Custom API integration with your existing systems'
            ],
            [
                'name' => 'AI Model Training',
                'price' => 1000,
                'unit' => 'one-time',
                'description' => 'Custom AI model training for your specific use case'
            ]
        ];

        $faqs = [
            [
                'question' => 'Can I change my plan at any time?',
                'answer' => 'Yes, you can upgrade or downgrade your plan at any time. Changes will be prorated and reflected in your next billing cycle.'
            ],
            [
                'question' => 'What happens if I exceed my plan limits?',
                'answer' => 'You\'ll be notified when approaching limits. Overages are billed at standard rates, or you can upgrade to avoid additional charges.'
            ],
            [
                'question' => 'Is there a free trial available?',
                'answer' => 'Yes, we offer a 14-day free trial with full access to Premium features. No credit card required to start.'
            ],
            [
                'question' => 'Do you offer annual discounts?',
                'answer' => 'Yes, annual subscriptions receive a 20% discount. Enterprise customers can discuss custom pricing with our sales team.'
            ],
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept all major credit cards, PayPal, and bank transfers for Enterprise plans. All payments are processed securely through Stripe.'
            ],
            [
                'question' => 'Can I cancel my subscription anytime?',
                'answer' => 'Yes, you can cancel your subscription at any time. Your access will continue until the end of your current billing period.'
            ]
        ];

        return view('pricing', compact('plans', 'addons', 'faqs'));
    }
}
