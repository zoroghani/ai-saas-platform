<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSession;
use App\Models\UserActivityLog;
use App\Models\TwoFactorAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use PragmaRX\Google2FA\Google2FA;

class AdvancedAuthController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    /**
     * Enable Two-Factor Authentication
     */
    public function enableTwoFactor(Request $request)
    {
        $user = Auth::user();

        // Check if 2FA is already enabled
        if ($user->twoFactorAuth && $user->twoFactorAuth->enabled) {
            return response()->json([
                'status' => 'error',
                'message' => 'Two-factor authentication is already enabled'
            ], 409);
        }

        // Generate secret key
        $secretKey = $this->google2fa->generateSecretKey();
        
        // Create or update 2FA record
        $twoFactorAuth = TwoFactorAuth::updateOrCreate(
            ['user_id' => $user->id],
            [
                'secret' => encrypt($secretKey),
                'enabled' => false,
                'recovery_codes' => $this->generateRecoveryCodes()
            ]
        );

        // Generate QR code
        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secretKey
        );

        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString($qrCodeUrl);

        return response()->json([
            'status' => 'success',
            'message' => 'Two-factor authentication setup initiated',
            'data' => [
                'secret' => $secretKey,
                'qr_code' => base64_encode($qrCodeSvg),
                'recovery_codes' => decrypt($twoFactorAuth->recovery_codes),
                'backup_codes_count' => 8
            ]
        ]);
    }

    /**
     * Confirm and activate Two-Factor Authentication
     */
    public function confirmTwoFactor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $twoFactorAuth = $user->twoFactorAuth;

        if (!$twoFactorAuth) {
            return response()->json([
                'status' => 'error',
                'message' => 'Two-factor authentication not initiated'
            ], 404);
        }

        $secretKey = decrypt($twoFactorAuth->secret);
        $valid = $this->google2fa->verifyKey($secretKey, $request->code);

        if (!$valid) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid verification code'
            ], 400);
        }

        $twoFactorAuth->update([
            'enabled' => true,
            'confirmed_at' => now()
        ]);

        // Log activity
        $this->logActivity('two_factor_enabled', 'Two-factor authentication enabled');

        return response()->json([
            'status' => 'success',
            'message' => 'Two-factor authentication enabled successfully',
            'data' => [
                'recovery_codes' => decrypt($twoFactorAuth->recovery_codes)
            ]
        ]);
    }

    /**
     * Disable Two-Factor Authentication
     */
    public function disableTwoFactor(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string',
            'code' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid password'
            ], 401);
        }

        $twoFactorAuth = $user->twoFactorAuth;

        if (!$twoFactorAuth || !$twoFactorAuth->enabled) {
            return response()->json([
                'status' => 'error',
                'message' => 'Two-factor authentication is not enabled'
            ], 404);
        }

        // Verify 2FA code or recovery code
        $codeValid = false;
        
        if (strlen($request->code) === 6) {
            // Regular 2FA code
            $secretKey = decrypt($twoFactorAuth->secret);
            $codeValid = $this->google2fa->verifyKey($secretKey, $request->code);
        } else {
            // Recovery code
            $recoveryCodes = decrypt($twoFactorAuth->recovery_codes);
            $codeValid = in_array($request->code, $recoveryCodes);
        }

        if (!$codeValid) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid verification code or recovery code'
            ], 400);
        }

        $twoFactorAuth->delete();

        // Log activity
        $this->logActivity('two_factor_disabled', 'Two-factor authentication disabled');

        return response()->json([
            'status' => 'success',
            'message' => 'Two-factor authentication disabled successfully'
        ]);
    }

    /**
     * Generate new recovery codes
     */
    public function generateRecoveryCodes(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid password'
            ], 401);
        }

        $twoFactorAuth = $user->twoFactorAuth;

        if (!$twoFactorAuth || !$twoFactorAuth->enabled) {
            return response()->json([
                'status' => 'error',
                'message' => 'Two-factor authentication is not enabled'
            ], 404);
        }

        $newRecoveryCodes = $this->generateRecoveryCodes();
        $twoFactorAuth->update(['recovery_codes' => $newRecoveryCodes]);

        // Log activity
        $this->logActivity('recovery_codes_generated', 'New recovery codes generated');

        return response()->json([
            'status' => 'success',
            'message' => 'New recovery codes generated successfully',
            'data' => [
                'recovery_codes' => decrypt($newRecoveryCodes)
            ]
        ]);
    }

    /**
     * Get active sessions
     */
    public function sessions()
    {
        $user = Auth::user();
        
        $sessions = UserSession::where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->orderBy('last_activity', 'desc')
            ->get()
            ->map(function ($session) {
                return [
                    'id' => $session->id,
                    'ip_address' => $session->ip_address,
                    'user_agent' => $session->user_agent,
                    'device' => $this->parseUserAgent($session->user_agent),
                    'location' => $session->location,
                    'last_activity' => $session->last_activity,
                    'is_current' => $session->session_token === request()->bearerToken(),
                    'created_at' => $session->created_at
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => [
                'sessions' => $sessions,
                'total_sessions' => $sessions->count(),
                'active_sessions' => $sessions->where('last_activity', '>', now()->subMinutes(30))->count()
            ]
        ]);
    }

    /**
     * Revoke session
     */
    public function revokeSession($sessionId)
    {
        $user = Auth::user();
        
        $session = UserSession::where('id', $sessionId)
            ->where('user_id', $user->id)
            ->first();

        if (!$session) {
            return response()->json([
                'status' => 'error',
                'message' => 'Session not found'
            ], 404);
        }

        // Don't allow revoking current session
        if ($session->session_token === request()->bearerToken()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot revoke current session'
            ], 409);
        }

        $session->delete();

        // Log activity
        $this->logActivity('session_revoked', "Session revoked for IP: {$session->ip_address}");

        return response()->json([
            'status' => 'success',
            'message' => 'Session revoked successfully'
        ]);
    }

    /**
     * Revoke all other sessions
     */
    public function revokeAllSessions()
    {
        $user = Auth::user();
        $currentToken = request()->bearerToken();
        
        $revokedCount = UserSession::where('user_id', $user->id)
            ->where('session_token', '!=', $currentToken)
            ->delete();

        // Log activity
        $this->logActivity('all_sessions_revoked', "Revoked {$revokedCount} sessions");

        return response()->json([
            'status' => 'success',
            'message' => "Successfully revoked {$revokedCount} sessions"
        ]);
    }

    /**
     * Get user activity log
     */
    public function activityLog(Request $request)
    {
        $user = Auth::user();
        
        $activities = UserActivityLog::where('user_id', $user->id)
            ->when($request->action, function ($query, $action) {
                return $query->where('action', $action);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 20);

        $recentActions = UserActivityLog::where('user_id', $user->id)
            ->select('action')
            ->distinct()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->pluck('action');

        return response()->json([
            'status' => 'success',
            'data' => [
                'activities' => $activities->items(),
                'pagination' => [
                    'current_page' => $activities->currentPage(),
                    'last_page' => $activities->lastPage(),
                    'per_page' => $activities->perPage(),
                    'total' => $activities->total(),
                ],
                'recent_actions' => $recentActions,
                'summary' => [
                    'total_activities' => UserActivityLog::where('user_id', $user->id)->count(),
                    'activities_today' => UserActivityLog::where('user_id', $user->id)
                        ->whereDate('created_at', today())->count(),
                    'activities_this_week' => UserActivityLog::where('user_id', $user->id)
                        ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                ]
            ]
        ]);
    }

    /**
     * Update privacy settings
     */
    public function updatePrivacySettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_visibility' => 'sometimes|in:public,team,private',
            'activity_tracking' => 'sometimes|boolean',
            'analytics_sharing' => 'sometimes|boolean',
            'marketing_emails' => 'sometimes|boolean',
            'data_retention' => 'sometimes|in:1_year,2_years,5_years,indefinite'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $privacySettings = array_merge(
            $user->privacy_settings ?? [],
            $validator->validated()
        );

        $user->update(['privacy_settings' => $privacySettings]);

        // Log activity
        $this->logActivity('privacy_settings_updated', 'Privacy settings updated');

        return response()->json([
            'status' => 'success',
            'message' => 'Privacy settings updated successfully',
            'data' => $privacySettings
        ]);
    }

    /**
     * Get privacy settings
     */
    public function getPrivacySettings()
    {
        $user = Auth::user();
        
        $defaultSettings = [
            'profile_visibility' => 'team',
            'activity_tracking' => true,
            'analytics_sharing' => true,
            'marketing_emails' => true,
            'data_retention' => '2_years'
        ];

        $privacySettings = array_merge($defaultSettings, $user->privacy_settings ?? []);

        return response()->json([
            'status' => 'success',
            'data' => $privacySettings
        ]);
    }

    /**
     * Generate recovery codes
     */
    private function generateRecoveryCodes()
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(Str::random(8));
        }
        return encrypt($codes);
    }

    /**
     * Parse user agent for device information
     */
    private function parseUserAgent($userAgent)
    {
        // Basic user agent parsing - in production, use a proper library
        if (strpos($userAgent, 'iPhone') !== false) {
            return 'iPhone';
        } elseif (strpos($userAgent, 'Android') !== false) {
            return 'Android';
        } elseif (strpos($userAgent, 'iPad') !== false) {
            return 'iPad';
        } elseif (strpos($userAgent, 'Windows') !== false) {
            return 'Windows';
        } elseif (strpos($userAgent, 'Macintosh') !== false) {
            return 'Mac';
        } elseif (strpos($userAgent, 'Linux') !== false) {
            return 'Linux';
        }
        
        return 'Unknown Device';
    }

    /**
     * Log user activity
     */
    private function logActivity($action, $description = null, $metadata = [])
    {
        UserActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'metadata' => $metadata
        ]);
    }
}
