<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index(Request $request): JsonResponse
    {
        $query = User::query();
        
        // Search by name or email
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
        
        // Filter by role
        if ($request->has('role')) {
            $query->where('role', $request->role);
        }
        
        // Filter by status
        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $users = $query->paginate(15);
        
        return response()->json([
            'status' => 'success',
            'data' => $users
        ]);
    }
    
    /**
     * Display the specified user
     */
    public function show(string $id): JsonResponse
    {
        try {
            $user = User::findOrFail($id);
            
            return response()->json([
                'status' => 'success',
                'data' => $user
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }
    }
    
    /**
     * Update the specified user
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'role' => 'sometimes|in:admin,manager,user',
            'phone' => 'nullable|string|max:20',
            'timezone' => 'sometimes|string|max:50',
            'permissions' => 'sometimes|array'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $user = User::findOrFail($id);
            
            // Prevent non-admins from updating admin users
            if ($user->role === 'admin' && !$request->user()->isAdmin()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized to modify admin users'
                ], 403);
            }
            
            $user->update($request->only([
                'name', 'email', 'role', 'phone', 'timezone', 'permissions'
            ]));
            
            return response()->json([
                'status' => 'success',
                'message' => 'User updated successfully',
                'data' => $user->fresh()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update user',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Update user status (activate/deactivate)
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'is_active' => 'required|boolean'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $user = User::findOrFail($id);
            
            // Prevent deactivating admin users
            if ($user->role === 'admin' && !$request->is_active) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Cannot deactivate admin users'
                ], 422);
            }
            
            $user->update(['is_active' => $request->is_active]);
            
            $status = $request->is_active ? 'activated' : 'deactivated';
            
            return response()->json([
                'status' => 'success',
                'message' => "User {$status} successfully",
                'data' => $user->fresh()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update user status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Remove the specified user
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        try {
            $user = User::findOrFail($id);
            
            // Prevent deleting admin users
            if ($user->role === 'admin') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Cannot delete admin users'
                ], 422);
            }
            
            // Prevent users from deleting themselves
            if ($user->id === $request->user()->id) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Cannot delete your own account'
                ], 422);
            }
            
            $user->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'User deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete user',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reset user password
     */
    public function resetPassword(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'new_password' => 'required|string|min:8'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $user = User::findOrFail($id);
            
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Password reset successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to reset password',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get user statistics
     */
    public function stats(): JsonResponse
    {
        try {
            $stats = [
                'total_users' => User::count(),
                'active_users' => User::where('is_active', true)->count(),
                'inactive_users' => User::where('is_active', false)->count(),
                'users_by_role' => User::selectRaw('role, COUNT(*) as count')
                    ->groupBy('role')
                    ->get(),
                'recent_users' => User::latest()
                    ->limit(5)
                    ->get(['id', 'name', 'email', 'created_at']),
                'recent_activity' => User::whereNotNull('last_activity')
                    ->orderBy('last_activity', 'desc')
                    ->limit(10)
                    ->get(['id', 'name', 'email', 'last_activity'])
            ];
            
            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get user statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
