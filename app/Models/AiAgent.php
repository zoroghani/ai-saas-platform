<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiAgent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'type',
        'status',
        'configuration',
        'api_key',
        'webhook_url',
        'user_id',
        'last_activity_at',
        'tasks_completed',
        'tasks_failed',
        'settings',
    ];

    protected $casts = [
        'configuration' => 'json',
        'settings' => 'json',
        'last_activity_at' => 'datetime',
        'tasks_completed' => 'integer',
        'tasks_failed' => 'integer',
    ];

    protected $hidden = [
        'api_key',
    ];

    /**
     * Agent types
     */
    const TYPES = [
        'chatbot' => 'Chatbot',
        'automation' => 'Task Automation',
        'analytics' => 'Data Analytics',
        'content' => 'Content Generation',
        'customer_service' => 'Customer Service',
        'custom' => 'Custom Agent',
    ];

    /**
     * Agent statuses
     */
    const STATUSES = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'training' => 'Training',
        'error' => 'Error',
        'maintenance' => 'Maintenance',
    ];

    /**
     * Get the agent's type name
     */
    public function getTypeNameAttribute()
    {
        return self::TYPES[$this->type] ?? 'Unknown';
    }

    /**
     * Get the agent's status name
     */
    public function getStatusNameAttribute()
    {
        return self::STATUSES[$this->status] ?? 'Unknown';
    }

    /**
     * Check if agent is active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Check if agent is in error state
     */
    public function hasError()
    {
        return $this->status === 'error';
    }

    /**
     * Get agent's success rate
     */
    public function getSuccessRateAttribute()
    {
        $total = $this->tasks_completed + $this->tasks_failed;
        if ($total === 0) {
            return 0;
        }
        
        return round(($this->tasks_completed / $total) * 100, 2);
    }

    /**
     * Get agent owner
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get agent tasks
     */
    public function tasks()
    {
        return $this->hasMany(AgentTask::class);
    }

    /**
     * Get agent logs
     */
    public function logs()
    {
        return $this->hasMany(AgentLog::class);
    }

    /**
     * Generate API key for agent
     */
    public function generateApiKey()
    {
        $this->api_key = 'agent_' . bin2hex(random_bytes(32));
        $this->save();
        
        return $this->api_key;
    }

    /**
     * Execute agent task
     */
    public function executeTask($taskData)
    {
        // This would integrate with actual AI services
        // For now, we'll simulate task execution
        
        $task = $this->tasks()->create([
            'type' => $taskData['type'] ?? 'generic',
            'input' => $taskData['input'] ?? [],
            'status' => 'pending',
            'started_at' => now(),
        ]);

        // Log the task start
        $this->logs()->create([
            'level' => 'info',
            'message' => "Task {$task->id} started",
            'context' => $taskData,
        ]);

        // Update agent activity
        $this->update(['last_activity_at' => now()]);

        return $task;
    }

    /**
     * Scope for active agents
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for agents by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope for user's agents
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Boot method for model events
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($agent) {
            // Set default status if not provided
            if (!$agent->status) {
                $agent->status = 'inactive';
            }
            
            // Generate API key if not provided
            if (!$agent->api_key) {
                $agent->api_key = 'agent_' . bin2hex(random_bytes(32));
            }
            
            // Set default configuration
            if (!$agent->configuration) {
                $agent->configuration = [
                    'max_tasks_per_hour' => 100,
                    'timeout' => 30,
                    'retry_attempts' => 3,
                ];
            }
        });

        static::created(function ($agent) {
            // Log agent creation
            $agent->logs()->create([
                'level' => 'info',
                'message' => 'Agent created',
                'context' => ['agent_id' => $agent->id],
            ]);
        });
    }
}
