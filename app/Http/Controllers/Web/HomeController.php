<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $features = [
            [
                'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                'title' => 'AI-Powered Automation',
                'description' => 'Deploy intelligent agents that automate your business processes and enhance productivity.',
                'color' => 'from-blue-500 to-cyan-500'
            ],
            [
                'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                'title' => 'Lightning Fast Performance',
                'description' => 'Built with modern technology stack for optimal speed and reliability.',
                'color' => 'from-purple-500 to-pink-500'
            ],
            [
                'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
                'title' => 'Enterprise Security',
                'description' => 'Bank-grade security with end-to-end encryption and compliance standards.',
                'color' => 'from-green-500 to-teal-500'
            ],
            [
                'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4',
                'title' => 'Multi-Tenant Architecture',
                'description' => 'Scalable infrastructure that grows with your business needs.',
                'color' => 'from-orange-500 to-red-500'
            ],
            [
                'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                'title' => 'Advanced Analytics',
                'description' => 'Real-time insights and comprehensive reporting to drive your decisions.',
                'color' => 'from-indigo-500 to-purple-500'
            ],
            [
                'icon' => 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0',
                'title' => 'API Integration',
                'description' => 'Seamlessly connect with your existing tools and third-party services.',
                'color' => 'from-cyan-500 to-blue-500'
            ]
        ];

        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'role' => 'CEO, TechStart Inc.',
                'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                'content' => 'This platform revolutionized our workflow. The AI agents handle routine tasks perfectly, allowing our team to focus on strategic initiatives.'
            ],
            [
                'name' => 'Michael Chen',
                'role' => 'CTO, DataFlow Solutions',
                'avatar' => 'https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                'content' => 'Outstanding performance and reliability. The multi-tenant architecture scales beautifully with our growing client base.'
            ],
            [
                'name' => 'Emily Rodriguez',
                'role' => 'Operations Director, Growth Co.',
                'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                'content' => 'The analytics dashboard provides incredible insights. We\'ve improved our efficiency by 40% since implementation.'
            ]
        ];

        $stats = [
            ['number' => '50K+', 'label' => 'Active Users'],
            ['number' => '99.9%', 'label' => 'Uptime'],
            ['number' => '150+', 'label' => 'Integrations'],
            ['number' => '24/7', 'label' => 'Support']
        ];

        return view('home', compact('features', 'testimonials', 'stats'));
    }

    public function features()
    {
        $features = [
            [
                'category' => 'AI & Automation',
                'items' => [
                    [
                        'title' => 'Intelligent Chatbots',
                        'description' => 'Deploy AI-powered chatbots that understand context and provide personalized responses to your customers.',
                        'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'
                    ],
                    [
                        'title' => 'Workflow Automation',
                        'description' => 'Automate repetitive tasks and business processes with smart workflow agents.',
                        'icon' => 'M4.5 12.75l6 6 9-13.5'
                    ],
                    [
                        'title' => 'Data Analysis Agents',
                        'description' => 'Automatically analyze your data and generate insights with AI-powered analytics agents.',
                        'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'
                    ]
                ]
            ],
            [
                'category' => 'Platform Features',
                'items' => [
                    [
                        'title' => 'Multi-Tenant Architecture',
                        'description' => 'Isolated environments for each client with shared infrastructure for optimal resource usage.',
                        'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'
                    ],
                    [
                        'title' => 'Real-time Analytics',
                        'description' => 'Monitor performance, track KPIs, and get real-time insights into your operations.',
                        'icon' => 'M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z'
                    ],
                    [
                        'title' => 'Advanced Security',
                        'description' => 'Enterprise-grade security with encryption, access controls, and compliance standards.',
                        'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'
                    ]
                ]
            ],
            [
                'category' => 'Integration & API',
                'items' => [
                    [
                        'title' => 'RESTful API',
                        'description' => 'Comprehensive API for seamless integration with your existing systems and applications.',
                        'icon' => 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0'
                    ],
                    [
                        'title' => 'Webhook Support',
                        'description' => 'Real-time notifications and data sync with webhook integration capabilities.',
                        'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'
                    ],
                    [
                        'title' => 'Third-party Integrations',
                        'description' => 'Connect with popular tools like Slack, Zapier, Salesforce, and many more.',
                        'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'
                    ]
                ]
            ]
        ];

        return view('features', compact('features'));
    }

    public function about()
    {
        $team = [
            [
                'name' => 'Alex Thompson',
                'role' => 'CEO & Founder',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                'bio' => 'Former Google engineer with 15 years of experience in AI and machine learning.'
            ],
            [
                'name' => 'Maria Garcia',
                'role' => 'CTO',
                'avatar' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                'bio' => 'Expert in scalable architecture and cloud infrastructure with experience at Microsoft.'
            ],
            [
                'name' => 'David Kim',
                'role' => 'Head of Product',
                'avatar' => 'https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                'bio' => 'Product strategist with a track record of building successful SaaS platforms.'
            ],
            [
                'name' => 'Sarah Wilson',
                'role' => 'Head of Design',
                'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80',
                'bio' => 'Award-winning designer focused on creating intuitive and beautiful user experiences.'
            ]
        ];

        return view('about', compact('team'));
    }

    public function contact()
    {
        return view('contact');
    }
}
