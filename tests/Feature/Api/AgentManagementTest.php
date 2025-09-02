<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Tenant;
use App\Models\AiAgent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create tenant and user for testing
        $this->tenant = Tenant::factory()->create();
        $this->user = User::factory()->create(['tenant_id' => $this->tenant->id]);
    }

    public function test_can_list_agents()
    {
        // Create some agents
        AiAgent::factory(3)->create([
            'tenant_id' => $this->tenant->id,
            'created_by' => $this->user->id
        ]);

        $response = $this->actingAs($this->user)
            ->getJson('/api/v1/agents');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'model',
                        'status',
                        'created_at'
                    ]
                ]
            ]);
    }

    public function test_can_create_agent()
    {
        $agentData = [
            'name' => 'Test Agent',
            'description' => 'A test agent for unit testing',
            'model' => 'gpt-4',
            'system_prompt' => 'You are a helpful assistant',
            'temperature' => 0.7,
            'max_tokens' => 1000
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/v1/agents', $agentData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'name',
                    'description',
                    'model'
                ]
            ]);

        $this->assertDatabaseHas('ai_agents', [
            'name' => 'Test Agent',
            'tenant_id' => $this->tenant->id,
            'created_by' => $this->user->id
        ]);
    }

    public function test_can_execute_agent()
    {
        $agent = AiAgent::factory()->create([
            'tenant_id' => $this->tenant->id,
            'created_by' => $this->user->id,
            'status' => 'active'
        ]);

        $response = $this->actingAs($this->user)
            ->postJson("/api/v1/agents/{$agent->id}/execute", [
                'input' => [
                    'message' => 'Hello, how are you?'
                ]
            ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'execution_id',
                    'output',
                    'metadata' => [
                        'duration',
                        'tokens_used',
                        'cost'
                    ]
                ]
            ]);
    }

    public function test_cannot_execute_inactive_agent()
    {
        $agent = AiAgent::factory()->create([
            'tenant_id' => $this->tenant->id,
            'created_by' => $this->user->id,
            'status' => 'inactive'
        ]);

        $response = $this->actingAs($this->user)
            ->postJson("/api/v1/agents/{$agent->id}/execute", [
                'input' => ['message' => 'Hello']
            ]);

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'Agent is not active'
            ]);
    }

    public function test_cannot_access_other_tenant_agents()
    {
        // Create another tenant and agent
        $otherTenant = Tenant::factory()->create();
        $otherAgent = AiAgent::factory()->create([
            'tenant_id' => $otherTenant->id
        ]);

        $response = $this->actingAs($this->user)
            ->getJson("/api/v1/agents/{$otherAgent->id}");

        $response->assertStatus(404);
    }
}
