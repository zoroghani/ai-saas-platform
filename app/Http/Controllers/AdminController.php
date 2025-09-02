<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function tenants()
    {
        // Mock tenant data for now
        $tenants = [
            [
                'id' => 1,
                'name' => 'TechCorp Solutions',
                'plan' => 'Enterprise',
                'users' => 125,
                'api_calls' => 45000,
                'revenue' => 2500,
                'status' => 'active',
                'created_at' => '2024-01-15'
            ],
            [
                'id' => 2,
                'name' => 'StartupX',
                'plan' => 'Pro',
                'users' => 25,
                'api_calls' => 12000,
                'revenue' => 500,
                'status' => 'active',
                'created_at' => '2024-02-01'
            ],
        ];

        return view('admin.tenants', compact('tenants'));
    }

    public function users()
    {
        // Mock user data for now
        $users = [
            [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'tenant' => 'TechCorp Solutions',
                'role' => 'Admin',
                'last_login' => '2024-01-20',
                'status' => 'active'
            ],
            [
                'id' => 2,
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'tenant' => 'StartupX',
                'role' => 'User',
                'last_login' => '2024-01-19',
                'status' => 'active'
            ],
        ];

        return view('admin.users', compact('users'));
    }

    public function features()
    {
        return view('admin.features');
    }

    public function support()
    {
        return view('admin.support');
    }
}
