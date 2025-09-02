<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Central/Master API routes (no tenant context)
Route::prefix('master')->group(function () {
    // Public routes
    Route::post('/tenants', [App\Http\Controllers\Api\TenantController::class, 'store']);
    
    // Admin routes for managing tenants
    Route::middleware(['auth:sanctum', 'admin'])->group(function () {
        Route::get('/tenants', [App\Http\Controllers\Api\TenantController::class, 'index']);
        Route::get('/tenants/{tenant}', [App\Http\Controllers\Api\TenantController::class, 'show']);
        Route::put('/tenants/{tenant}', [App\Http\Controllers\Api\TenantController::class, 'update']);
        Route::delete('/tenants/{tenant}', [App\Http\Controllers\Api\TenantController::class, 'destroy']);
        Route::get('/tenants/{tenant}/stats', [App\Http\Controllers\Api\TenantController::class, 'stats']);
        
        // System Administration
        Route::prefix('system')->group(function () {
            Route::get('/logs', [App\Http\Controllers\Api\SystemAdminController::class, 'logs']);
            Route::get('/audit', [App\Http\Controllers\Api\SystemAdminController::class, 'audit']);
            Route::get('/configuration', [App\Http\Controllers\Api\SystemAdminController::class, 'configuration']);
            Route::put('/configuration', [App\Http\Controllers\Api\SystemAdminController::class, 'updateConfiguration']);
            Route::get('/feature-flags', [App\Http\Controllers\Api\SystemAdminController::class, 'featureFlags']);
            Route::post('/feature-flags', [App\Http\Controllers\Api\SystemAdminController::class, 'createFeatureFlag']);
            Route::put('/feature-flags/{flag}', [App\Http\Controllers\Api\SystemAdminController::class, 'updateFeatureFlag']);
            Route::delete('/feature-flags/{flag}', [App\Http\Controllers\Api\SystemAdminController::class, 'deleteFeatureFlag']);
            Route::get('/health', [App\Http\Controllers\Api\SystemAdminController::class, 'healthCheck']);
            Route::post('/cache/clear', [App\Http\Controllers\Api\SystemAdminController::class, 'clearCache']);
            Route::get('/statistics', [App\Http\Controllers\Api\SystemAdminController::class, 'statistics']);
        });
    });
});

// Tenant-scoped API routes
Route::middleware(['tenant'])->prefix('api/v1')->group(function () {
    
    // Public authentication routes
    Route::post('/auth/register', [App\Http\Controllers\Api\AuthController::class, 'register']);
    Route::post('/auth/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
    
    // Protected routes
    Route::middleware(['auth:sanctum'])->group(function () {
        
        // Authentication
        Route::prefix('auth')->group(function () {
            Route::get('/me', [App\Http\Controllers\Api\AuthController::class, 'me']);
            Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);
            Route::put('/profile', [App\Http\Controllers\Api\AuthController::class, 'updateProfile']);
            Route::put('/password', [App\Http\Controllers\Api\AuthController::class, 'changePassword']);
            Route::post('/api-key', [App\Http\Controllers\Api\AuthController::class, 'generateApiKey']);
        });
        
        // AI Agents
        Route::prefix('agents')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\AiAgentController::class, 'index']);
            Route::post('/', [App\Http\Controllers\Api\AiAgentController::class, 'store']);
            Route::get('/{agent}', [App\Http\Controllers\Api\AiAgentController::class, 'show']);
            Route::put('/{agent}', [App\Http\Controllers\Api\AiAgentController::class, 'update']);
            Route::delete('/{agent}', [App\Http\Controllers\Api\AiAgentController::class, 'destroy']);
            
            // Agent actions
            Route::post('/{agent}/execute', [App\Http\Controllers\Api\AiAgentController::class, 'executeTask']);
            Route::get('/{agent}/statistics', [App\Http\Controllers\Api\AiAgentController::class, 'statistics']);
            Route::get('/{agent}/tasks', [App\Http\Controllers\Api\AiAgentController::class, 'tasks']);
        });
        
        // User Management (Admin/Manager only)
        Route::middleware(['manager'])->prefix('users')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\UserController::class, 'index']);
            Route::get('/{user}', [App\Http\Controllers\Api\UserController::class, 'show']);
            Route::put('/{user}', [App\Http\Controllers\Api\UserController::class, 'update']);
            Route::put('/{user}/status', [App\Http\Controllers\Api\UserController::class, 'updateStatus']);
            Route::delete('/{user}', [App\Http\Controllers\Api\UserController::class, 'destroy']);
        });
        
        // Dashboard & Analytics
        Route::get('/dashboard', [App\Http\Controllers\Api\DashboardController::class, 'index']);
        Route::get('/analytics', [App\Http\Controllers\Api\AnalyticsController::class, 'index']);
        
        // Notifications
        Route::prefix('notifications')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\NotificationController::class, 'index']);
            Route::post('/{id}/read', [App\Http\Controllers\Api\NotificationController::class, 'markAsRead']);
            Route::post('/mark-all-read', [App\Http\Controllers\Api\NotificationController::class, 'markAllAsRead']);
            Route::delete('/{id}', [App\Http\Controllers\Api\NotificationController::class, 'destroy']);
            Route::get('/preferences', [App\Http\Controllers\Api\NotificationController::class, 'getPreferences']);
            Route::put('/preferences', [App\Http\Controllers\Api\NotificationController::class, 'updatePreferences']);
            Route::get('/statistics', [App\Http\Controllers\Api\NotificationController::class, 'statistics']);
        });

        // File Management
        Route::prefix('files')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\FileController::class, 'index']);
            Route::post('/upload', [App\Http\Controllers\Api\FileController::class, 'upload']);
            Route::get('/{id}', [App\Http\Controllers\Api\FileController::class, 'show']);
            Route::get('/{id}/download', [App\Http\Controllers\Api\FileController::class, 'download']);
            Route::put('/{id}', [App\Http\Controllers\Api\FileController::class, 'update']);
            Route::delete('/{id}', [App\Http\Controllers\Api\FileController::class, 'destroy']);
            Route::post('/{id}/share', [App\Http\Controllers\Api\FileController::class, 'share']);
            Route::get('/statistics', [App\Http\Controllers\Api\FileController::class, 'statistics']);
        });

        // Shared Files (public access with token)
        Route::get('/files/shared/{token}', [App\Http\Controllers\Api\FileController::class, 'shared'])->withoutMiddleware(['auth:sanctum']);

        // Team Management
        Route::prefix('team')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\TeamController::class, 'index']);
            Route::get('/members', [App\Http\Controllers\Api\TeamController::class, 'members']);
            Route::post('/invite', [App\Http\Controllers\Api\TeamController::class, 'invite']);
            Route::post('/accept-invitation/{token}', [App\Http\Controllers\Api\TeamController::class, 'acceptInvitation']);
            Route::put('/members/{member}/role', [App\Http\Controllers\Api\TeamController::class, 'updateMemberRole']);
            Route::delete('/members/{member}', [App\Http\Controllers\Api\TeamController::class, 'removeMember']);
            Route::post('/leave', [App\Http\Controllers\Api\TeamController::class, 'leaveTeam']);
            Route::get('/invitations', [App\Http\Controllers\Api\TeamController::class, 'invitations']);
            Route::delete('/invitations/{invitation}', [App\Http\Controllers\Api\TeamController::class, 'cancelInvitation']);
            Route::get('/statistics', [App\Http\Controllers\Api\TeamController::class, 'statistics']);
        });

        // Integrations
        Route::prefix('integrations')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\IntegrationController::class, 'index']);
            Route::post('/{integration}/connect', [App\Http\Controllers\Api\IntegrationController::class, 'connect']);
            Route::put('/{integration}', [App\Http\Controllers\Api\IntegrationController::class, 'update']);
            Route::delete('/{integration}', [App\Http\Controllers\Api\IntegrationController::class, 'disconnect']);
            Route::post('/{integration}/test', [App\Http\Controllers\Api\IntegrationController::class, 'test']);
        });

        // Webhooks
        Route::prefix('webhooks')->group(function () {
            Route::get('/', [App\Http\Controllers\Api\IntegrationController::class, 'webhooks']);
            Route::post('/', [App\Http\Controllers\Api\IntegrationController::class, 'createWebhook']);
            Route::put('/{webhook}', [App\Http\Controllers\Api\IntegrationController::class, 'updateWebhook']);
            Route::delete('/{webhook}', [App\Http\Controllers\Api\IntegrationController::class, 'deleteWebhook']);
            Route::post('/{webhook}/test', [App\Http\Controllers\Api\IntegrationController::class, 'testWebhook']);
        });

        // Support System
        Route::prefix('support')->group(function () {
            Route::get('/tickets', [App\Http\Controllers\Api\SupportController::class, 'tickets']);
            Route::post('/tickets', [App\Http\Controllers\Api\SupportController::class, 'createTicket']);
            Route::get('/tickets/{ticket}', [App\Http\Controllers\Api\SupportController::class, 'showTicket']);
            Route::post('/tickets/{ticket}/reply', [App\Http\Controllers\Api\SupportController::class, 'replyToTicket']);
            Route::post('/tickets/{ticket}/close', [App\Http\Controllers\Api\SupportController::class, 'closeTicket']);
            Route::post('/tickets/{ticket}/rate', [App\Http\Controllers\Api\SupportController::class, 'rateTicket']);
            Route::get('/knowledge-base', [App\Http\Controllers\Api\SupportController::class, 'knowledgeBase']);
            Route::get('/knowledge-base/{article}', [App\Http\Controllers\Api\SupportController::class, 'knowledgeBaseArticle']);
            Route::post('/knowledge-base/{article}/rate', [App\Http\Controllers\Api\SupportController::class, 'rateArticle']);
            Route::get('/statistics', [App\Http\Controllers\Api\SupportController::class, 'statistics']);
        });

        // Advanced Authentication Features
        Route::prefix('auth')->group(function () {
            // Two-Factor Authentication
            Route::post('/2fa/enable', [App\Http\Controllers\Api\AdvancedAuthController::class, 'enableTwoFactor']);
            Route::post('/2fa/confirm', [App\Http\Controllers\Api\AdvancedAuthController::class, 'confirmTwoFactor']);
            Route::post('/2fa/disable', [App\Http\Controllers\Api\AdvancedAuthController::class, 'disableTwoFactor']);
            Route::post('/2fa/recovery-codes', [App\Http\Controllers\Api\AdvancedAuthController::class, 'generateRecoveryCodes']);
            
            // Session Management
            Route::get('/sessions', [App\Http\Controllers\Api\AdvancedAuthController::class, 'sessions']);
            Route::delete('/sessions/{session}', [App\Http\Controllers\Api\AdvancedAuthController::class, 'revokeSession']);
            Route::post('/sessions/revoke-all', [App\Http\Controllers\Api\AdvancedAuthController::class, 'revokeAllSessions']);
            
            // Activity Log
            Route::get('/activity-log', [App\Http\Controllers\Api\AdvancedAuthController::class, 'activityLog']);
            
            // Privacy Settings
            Route::get('/privacy-settings', [App\Http\Controllers\Api\AdvancedAuthController::class, 'getPrivacySettings']);
            Route::put('/privacy-settings', [App\Http\Controllers\Api\AdvancedAuthController::class, 'updatePrivacySettings']);
        });

        // Reports
        Route::prefix('reports')->group(function () {
            Route::get('/templates', [App\Http\Controllers\Api\ReportController::class, 'templates']);
            Route::get('/', [App\Http\Controllers\Api\ReportController::class, 'index']);
            Route::post('/generate', [App\Http\Controllers\Api\ReportController::class, 'generate']);
            Route::get('/{report}', [App\Http\Controllers\Api\ReportController::class, 'show']);
            Route::get('/{report}/download', [App\Http\Controllers\Api\ReportController::class, 'download']);
            Route::delete('/{report}', [App\Http\Controllers\Api\ReportController::class, 'destroy']);
            
            // Scheduled Reports
            Route::get('/scheduled', [App\Http\Controllers\Api\ReportController::class, 'scheduledReports']);
            Route::post('/schedule', [App\Http\Controllers\Api\ReportController::class, 'schedule']);
            Route::put('/scheduled/{scheduledReport}', [App\Http\Controllers\Api\ReportController::class, 'updateScheduled']);
            Route::delete('/scheduled/{scheduledReport}', [App\Http\Controllers\Api\ReportController::class, 'deleteScheduled']);
            
            Route::get('/statistics', [App\Http\Controllers\Api\ReportController::class, 'statistics']);
        });
        
        // Billing (if applicable)
        Route::prefix('billing')->group(function () {
            Route::get('/subscription', [App\Http\Controllers\Api\BillingController::class, 'subscription']);
            Route::post('/subscribe', [App\Http\Controllers\Api\BillingController::class, 'subscribe']);
            Route::post('/cancel', [App\Http\Controllers\Api\BillingController::class, 'cancel']);
            Route::get('/invoices', [App\Http\Controllers\Api\BillingController::class, 'invoices']);
        });
    });
});

// Stripe webhook (no middleware needed)
Route::post('/stripe/webhook', [App\Http\Controllers\Api\StripeWebhookController::class, 'handle']);

// Health check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'version' => config('app.version', '1.0.0')
    ]);
});

// Fallback route
Route::fallback(function () {
    return response()->json([
        'status' => 'error',
        'message' => 'Route not found'
    ], 404);
});
