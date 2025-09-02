<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Integration;
use App\Models\Webhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class IntegrationController extends Controller
{
    /**
     * Get available integrations
     */
    public function index()
    {
        $availableIntegrations = [
            [
                'id' => 'slack',
                'name' => 'Slack',
                'description' => 'Send notifications and updates to Slack channels',
                'icon' => 'fab fa-slack',
                'category' => 'Communication',
                'fields' => [
                    ['name' => 'webhook_url', 'type' => 'url', 'required' => true, 'label' => 'Slack Webhook URL'],
                    ['name' => 'channel', 'type' => 'text', 'required' => false, 'label' => 'Default Channel']
                ]
            ],
            [
                'id' => 'discord',
                'name' => 'Discord',
                'description' => 'Send notifications to Discord channels',
                'icon' => 'fab fa-discord',
                'category' => 'Communication',
                'fields' => [
                    ['name' => 'webhook_url', 'type' => 'url', 'required' => true, 'label' => 'Discord Webhook URL']
                ]
            ],
            [
                'id' => 'zapier',
                'name' => 'Zapier',
                'description' => 'Connect with thousands of apps through Zapier',
                'icon' => 'fas fa-bolt',
                'category' => 'Automation',
                'fields' => [
                    ['name' => 'webhook_url', 'type' => 'url', 'required' => true, 'label' => 'Zapier Webhook URL']
                ]
            ],
            [
                'id' => 'github',
                'name' => 'GitHub',
                'description' => 'Integration with GitHub repositories',
                'icon' => 'fab fa-github',
                'category' => 'Development',
                'fields' => [
                    ['name' => 'token', 'type' => 'password', 'required' => true, 'label' => 'GitHub Personal Access Token'],
                    ['name' => 'repository', 'type' => 'text', 'required' => false, 'label' => 'Default Repository (owner/repo)']
                ]
            ],
            [
                'id' => 'email',
                'name' => 'Email Notifications',
                'description' => 'Send notifications via email',
                'icon' => 'fas fa-envelope',
                'category' => 'Communication',
                'fields' => [
                    ['name' => 'recipients', 'type' => 'textarea', 'required' => true, 'label' => 'Email Recipients (one per line)']
                ]
            ]
        ];

        $user = Auth::user();
        $connectedIntegrations = Integration::where('user_id', $user->id)
            ->get()
            ->keyBy('integration_id');

        $integrations = collect($availableIntegrations)->map(function ($integration) use ($connectedIntegrations) {
            $connected = $connectedIntegrations->get($integration['id']);
            $integration['connected'] = !is_null($connected);
            $integration['connected_at'] = $connected?->created_at;
            $integration['last_used'] = $connected?->last_used_at;
            $integration['status'] = $connected?->status ?? 'disconnected';
            return $integration;
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'integrations' => $integrations,
                'categories' => $integrations->groupBy('category')->keys(),
                'connected_count' => $connectedIntegrations->count()
            ]
        ]);
    }

    /**
     * Connect an integration
     */
    public function connect(Request $request, $integrationId)
    {
        $availableIntegrations = collect([
            'slack', 'discord', 'zapier', 'github', 'email'
        ]);

        if (!$availableIntegrations->contains($integrationId)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Integration not available'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'config' => 'required|array',
            'name' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Check if already connected
        $existing = Integration::where('user_id', $user->id)
            ->where('integration_id', $integrationId)
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'error',
                'message' => 'Integration already connected'
            ], 409);
        }

        // Test connection before saving
        $testResult = $this->testIntegrationConnection($integrationId, $request->config);
        
        if (!$testResult['success']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Connection test failed: ' . $testResult['error']
            ], 400);
        }

        $integration = Integration::create([
            'user_id' => $user->id,
            'integration_id' => $integrationId,
            'name' => $request->name ?? ucfirst($integrationId) . ' Integration',
            'config' => $request->config,
            'status' => 'active'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Integration connected successfully',
            'data' => $integration
        ], 201);
    }

    /**
     * Test integration connection
     */
    private function testIntegrationConnection($integrationId, $config)
    {
        try {
            switch ($integrationId) {
                case 'slack':
                case 'discord':
                case 'zapier':
                    if (empty($config['webhook_url'])) {
                        return ['success' => false, 'error' => 'Webhook URL is required'];
                    }
                    
                    $response = Http::timeout(10)->post($config['webhook_url'], [
                        'text' => 'Test connection from SaaS Platform'
                    ]);
                    
                    return ['success' => $response->successful(), 'error' => $response->body()];

                case 'github':
                    if (empty($config['token'])) {
                        return ['success' => false, 'error' => 'GitHub token is required'];
                    }
                    
                    $response = Http::timeout(10)
                        ->withToken($config['token'])
                        ->get('https://api.github.com/user');
                    
                    return ['success' => $response->successful(), 'error' => $response->body()];

                case 'email':
                    if (empty($config['recipients'])) {
                        return ['success' => false, 'error' => 'Email recipients are required'];
                    }
                    
                    $emails = array_filter(array_map('trim', explode("\n", $config['recipients'])));
                    $validEmails = array_filter($emails, function ($email) {
                        return filter_var($email, FILTER_VALIDATE_EMAIL);
                    });
                    
                    if (count($validEmails) === 0) {
                        return ['success' => false, 'error' => 'No valid email addresses found'];
                    }
                    
                    return ['success' => true, 'error' => null];

                default:
                    return ['success' => false, 'error' => 'Unknown integration type'];
            }
        } catch (\Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Update integration
     */
    public function update(Request $request, $integrationId)
    {
        $validator = Validator::make($request->all(), [
            'config' => 'sometimes|array',
            'name' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $integration = Integration::where('user_id', $user->id)
            ->where('integration_id', $integrationId)
            ->first();

        if (!$integration) {
            return response()->json([
                'status' => 'error',
                'message' => 'Integration not found'
            ], 404);
        }

        // Test connection if config is being updated
        if ($request->has('config')) {
            $testResult = $this->testIntegrationConnection($integrationId, $request->config);
            
            if (!$testResult['success']) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Connection test failed: ' . $testResult['error']
                ], 400);
            }
        }

        $integration->update($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Integration updated successfully',
            'data' => $integration
        ]);
    }

    /**
     * Disconnect integration
     */
    public function disconnect($integrationId)
    {
        $user = Auth::user();
        
        $integration = Integration::where('user_id', $user->id)
            ->where('integration_id', $integrationId)
            ->first();

        if (!$integration) {
            return response()->json([
                'status' => 'error',
                'message' => 'Integration not found'
            ], 404);
        }

        $integration->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Integration disconnected successfully'
        ]);
    }

    /**
     * Test integration
     */
    public function test($integrationId)
    {
        $user = Auth::user();
        
        $integration = Integration::where('user_id', $user->id)
            ->where('integration_id', $integrationId)
            ->where('status', 'active')
            ->first();

        if (!$integration) {
            return response()->json([
                'status' => 'error',
                'message' => 'Integration not found or inactive'
            ], 404);
        }

        $testResult = $this->testIntegrationConnection($integrationId, $integration->config);

        if ($testResult['success']) {
            $integration->update(['last_used_at' => now()]);
        }

        return response()->json([
            'status' => $testResult['success'] ? 'success' : 'error',
            'message' => $testResult['success'] ? 'Integration test successful' : 'Integration test failed',
            'error' => $testResult['error'] ?? null
        ]);
    }

    /**
     * Get webhooks
     */
    public function webhooks(Request $request)
    {
        $user = Auth::user();
        
        $webhooks = Webhook::where('user_id', $user->id)
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'status' => 'success',
            'data' => [
                'webhooks' => $webhooks->items(),
                'pagination' => [
                    'current_page' => $webhooks->currentPage(),
                    'last_page' => $webhooks->lastPage(),
                    'per_page' => $webhooks->perPage(),
                    'total' => $webhooks->total(),
                ]
            ]
        ]);
    }

    /**
     * Create webhook
     */
    public function createWebhook(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'events' => 'required|array|min:1',
            'events.*' => 'string|in:agent.created,agent.completed,agent.failed,user.registered,billing.subscription_updated',
            'secret' => 'nullable|string|min:8|max:64'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        $webhook = Webhook::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'url' => $request->url,
            'events' => $request->events,
            'secret' => $request->secret ?? Str::random(32),
            'status' => 'active'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Webhook created successfully',
            'data' => $webhook
        ], 201);
    }

    /**
     * Update webhook
     */
    public function updateWebhook(Request $request, $webhookId)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'url' => 'sometimes|url',
            'events' => 'sometimes|array|min:1',
            'events.*' => 'string|in:agent.created,agent.completed,agent.failed,user.registered,billing.subscription_updated',
            'status' => 'sometimes|in:active,inactive'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $webhook = Webhook::where('id', $webhookId)
            ->where('user_id', $user->id)
            ->first();

        if (!$webhook) {
            return response()->json([
                'status' => 'error',
                'message' => 'Webhook not found'
            ], 404);
        }

        $webhook->update($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Webhook updated successfully',
            'data' => $webhook
        ]);
    }

    /**
     * Delete webhook
     */
    public function deleteWebhook($webhookId)
    {
        $user = Auth::user();
        
        $webhook = Webhook::where('id', $webhookId)
            ->where('user_id', $user->id)
            ->first();

        if (!$webhook) {
            return response()->json([
                'status' => 'error',
                'message' => 'Webhook not found'
            ], 404);
        }

        $webhook->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Webhook deleted successfully'
        ]);
    }

    /**
     * Test webhook
     */
    public function testWebhook($webhookId)
    {
        $user = Auth::user();
        
        $webhook = Webhook::where('id', $webhookId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$webhook) {
            return response()->json([
                'status' => 'error',
                'message' => 'Webhook not found or inactive'
            ], 404);
        }

        try {
            $payload = [
                'event' => 'webhook.test',
                'data' => [
                    'webhook_id' => $webhook->id,
                    'timestamp' => now()->toISOString(),
                    'test' => true
                ]
            ];

            $response = Http::timeout(10)
                ->withHeaders([
                    'X-Webhook-Signature' => hash_hmac('sha256', json_encode($payload), $webhook->secret),
                    'Content-Type' => 'application/json'
                ])
                ->post($webhook->url, $payload);

            $success = $response->successful();
            
            $webhook->update([
                'last_used_at' => now(),
                'last_response_code' => $response->status(),
                'last_response_body' => $response->body()
            ]);

            return response()->json([
                'status' => $success ? 'success' : 'error',
                'message' => $success ? 'Webhook test successful' : 'Webhook test failed',
                'data' => [
                    'response_code' => $response->status(),
                    'response_body' => $response->body()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Webhook test failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
