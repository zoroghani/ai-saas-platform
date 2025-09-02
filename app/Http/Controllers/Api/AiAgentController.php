<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiAgent;
use App\Models\AiAgentTask;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class AiAgentController extends Controller
{
    /**
     * Display a listing of AI agents
     */
    public function index(Request $request): JsonResponse
    {
        $query = AiAgent::with(['creator', 'updater']);
        
        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        // Search by name
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $agents = $query->paginate(15);
        
        return response()->json([
            'status' => 'success',
            'data' => $agents
        ]);
    }
    
    /**
     * Store a newly created AI agent
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:chatbot,automation,analytics,workflow,custom',
            'configuration' => 'required|array',
            'capabilities' => 'required|array',
            'integration_settings' => 'nullable|array'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $agent = AiAgent::create([
                'name' => $request->name,
                'description' => $request->description,
                'type' => $request->type,
                'status' => 'inactive',
                'configuration' => $request->configuration,
                'capabilities' => $request->capabilities,
                'integration_settings' => $request->integration_settings,
                'created_by' => $request->user()->id
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'AI agent created successfully',
                'data' => $agent->load(['creator'])
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create AI agent',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Display the specified AI agent
     */
    public function show(string $id): JsonResponse
    {
        try {
            $agent = AiAgent::with(['creator', 'updater', 'tasks' => function($query) {
                $query->latest()->limit(10);
            }])->findOrFail($id);
            
            return response()->json([
                'status' => 'success',
                'data' => $agent
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'AI agent not found'
            ], 404);
        }
    }
    
    /**
     * Update the specified AI agent
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|in:chatbot,automation,analytics,workflow,custom',
            'status' => 'sometimes|in:active,inactive,training,error',
            'configuration' => 'sometimes|array',
            'capabilities' => 'sometimes|array',
            'integration_settings' => 'nullable|array'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $agent = AiAgent::findOrFail($id);
            
            // Check if user can update this agent
            if (!$request->user()->canManageAgent($agent)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized to update this agent'
                ], 403);
            }
            
            $agent->update(array_merge(
                $request->only([
                    'name', 'description', 'type', 'status',
                    'configuration', 'capabilities', 'integration_settings'
                ]),
                ['updated_by' => $request->user()->id]
            ));
            
            return response()->json([
                'status' => 'success',
                'message' => 'AI agent updated successfully',
                'data' => $agent->fresh(['creator', 'updater'])
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update AI agent',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Remove the specified AI agent
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        try {
            $agent = AiAgent::findOrFail($id);
            
            // Check if user can delete this agent
            if (!$request->user()->canManageAgent($agent)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized to delete this agent'
                ], 403);
            }
            
            $agent->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'AI agent deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete AI agent',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Execute a task with the AI agent
     */
    public function executeTask(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'task_type' => 'required|string',
            'input_data' => 'required|array',
            'priority' => 'sometimes|integer|between:1,10'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $agent = AiAgent::findOrFail($id);
            
            if ($agent->status !== 'active') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Agent is not active'
                ], 422);
            }
            
            $task = AiAgentTask::create([
                'agent_id' => $agent->id,
                'task_type' => $request->task_type,
                'input_data' => $request->input_data,
                'priority' => $request->priority ?? 5,
                'requested_by' => $request->user()->id,
                'status' => 'pending'
            ]);
            
            // Here you would typically queue the task for processing
            // For now, we'll just return the created task
            
            return response()->json([
                'status' => 'success',
                'message' => 'Task queued for execution',
                'data' => $task->load(['agent', 'requester'])
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to execute task',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get agent performance statistics
     */
    public function statistics(string $id): JsonResponse
    {
        try {
            $agent = AiAgent::findOrFail($id);
            
            $stats = [
                'total_tasks' => $agent->total_tasks,
                'successful_tasks' => $agent->successful_tasks,
                'success_rate' => $agent->success_rate,
                'last_activity' => $agent->last_activity,
                'recent_tasks' => $agent->tasks()
                    ->latest()
                    ->limit(5)
                    ->get(['id', 'task_type', 'status', 'created_at']),
                'task_distribution' => $agent->tasks()
                    ->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->get(),
                'performance_trend' => $agent->tasks()
                    ->selectRaw('DATE(created_at) as date, COUNT(*) as total, SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed')
                    ->where('created_at', '>=', now()->subDays(30))
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get()
            ];
            
            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get agent statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get agent tasks
     */
    public function tasks(Request $request, string $id): JsonResponse
    {
        try {
            $agent = AiAgent::findOrFail($id);
            
            $query = $agent->tasks()->with(['requester']);
            
            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }
            
            // Filter by date range
            if ($request->has('from_date')) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            
            if ($request->has('to_date')) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }
            
            $tasks = $query->latest()->paginate(15);
            
            return response()->json([
                'status' => 'success',
                'data' => $tasks
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get agent tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
