<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\TeamInvitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    /**
     * Get team information
     */
    public function index()
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        if (!$team) {
            return response()->json([
                'status' => 'error',
                'message' => 'No team found'
            ], 404);
        }

        $members = TeamMember::with('user')
            ->where('team_id', $team->id)
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->id,
                    'user' => [
                        'id' => $member->user->id,
                        'name' => $member->user->name,
                        'email' => $member->user->email,
                        'avatar' => $member->user->avatar,
                    ],
                    'role' => $member->role,
                    'joined_at' => $member->created_at,
                    'last_active' => $member->user->last_active_at,
                    'status' => $member->status
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => [
                'team' => $team,
                'members' => $members,
                'member_count' => $members->count(),
                'pending_invitations' => TeamInvitation::where('team_id', $team->id)
                    ->where('status', 'pending')->count(),
                'user_role' => $user->teamRole($team->id),
            ]
        ]);
    }

    /**
     * Get team members
     */
    public function members(Request $request)
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        if (!$team) {
            return response()->json([
                'status' => 'error',
                'message' => 'No team found'
            ], 404);
        }

        $members = TeamMember::with('user')
            ->where('team_id', $team->id)
            ->when($request->role, function ($query, $role) {
                return $query->where('role', $role);
            })
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'status' => 'success',
            'data' => [
                'members' => $members->items(),
                'pagination' => [
                    'current_page' => $members->currentPage(),
                    'last_page' => $members->lastPage(),
                    'per_page' => $members->perPage(),
                    'total' => $members->total(),
                ]
            ]
        ]);
    }

    /**
     * Invite team member
     */
    public function invite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'role' => 'required|in:admin,manager,member,viewer',
            'message' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $team = $user->currentTeam;

        // Check if user has permission to invite
        if (!$user->canInviteToTeam($team->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to invite team members'
            ], 403);
        }

        // Check if user is already a member
        $existingMember = TeamMember::whereHas('user', function ($query) use ($request) {
            $query->where('email', $request->email);
        })->where('team_id', $team->id)->exists();

        if ($existingMember) {
            return response()->json([
                'status' => 'error',
                'message' => 'User is already a team member'
            ], 409);
        }

        // Check if there's already a pending invitation
        $existingInvitation = TeamInvitation::where('email', $request->email)
            ->where('team_id', $team->id)
            ->where('status', 'pending')
            ->exists();

        if ($existingInvitation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invitation already sent to this email'
            ], 409);
        }

        $invitation = TeamInvitation::create([
            'team_id' => $team->id,
            'email' => $request->email,
            'role' => $request->role,
            'invited_by' => $user->id,
            'token' => Str::uuid(),
            'message' => $request->message,
            'expires_at' => now()->addDays(7)
        ]);

        // Send invitation email
        // Mail::to($request->email)->send(new TeamInvitationMail($invitation));

        return response()->json([
            'status' => 'success',
            'message' => 'Invitation sent successfully',
            'data' => [
                'invitation' => $invitation,
                'invitation_url' => url("/team/invite/{$invitation->token}")
            ]
        ], 201);
    }

    /**
     * Accept team invitation
     */
    public function acceptInvitation($token)
    {
        $invitation = TeamInvitation::where('token', $token)
            ->where('status', 'pending')
            ->where('expires_at', '>', now())
            ->first();

        if (!$invitation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid or expired invitation'
            ], 404);
        }

        $user = Auth::user();

        // Check if user email matches invitation
        if ($user->email !== $invitation->email) {
            return response()->json([
                'status' => 'error',
                'message' => 'This invitation is for a different email address'
            ], 403);
        }

        // Add user to team
        TeamMember::create([
            'team_id' => $invitation->team_id,
            'user_id' => $user->id,
            'role' => $invitation->role,
            'status' => 'active'
        ]);

        // Update invitation status
        $invitation->update([
            'status' => 'accepted',
            'accepted_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully joined the team',
            'data' => [
                'team' => Team::find($invitation->team_id),
                'role' => $invitation->role
            ]
        ]);
    }

    /**
     * Update team member role
     */
    public function updateMemberRole(Request $request, $memberId)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:admin,manager,member,viewer'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $team = $user->currentTeam;

        // Check if user has permission to update roles
        if (!$user->canManageTeam($team->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to update team member roles'
            ], 403);
        }

        $member = TeamMember::where('id', $memberId)
            ->where('team_id', $team->id)
            ->first();

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Team member not found'
            ], 404);
        }

        // Prevent changing own role
        if ($member->user_id === $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot change your own role'
            ], 403);
        }

        $oldRole = $member->role;
        $member->update(['role' => $request->role]);

        return response()->json([
            'status' => 'success',
            'message' => 'Team member role updated successfully',
            'data' => [
                'member' => $member->load('user'),
                'old_role' => $oldRole,
                'new_role' => $request->role
            ]
        ]);
    }

    /**
     * Remove team member
     */
    public function removeMember($memberId)
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        // Check if user has permission to remove members
        if (!$user->canManageTeam($team->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to remove team members'
            ], 403);
        }

        $member = TeamMember::where('id', $memberId)
            ->where('team_id', $team->id)
            ->first();

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Team member not found'
            ], 404);
        }

        // Prevent removing self
        if ($member->user_id === $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot remove yourself from the team'
            ], 403);
        }

        $memberName = $member->user->name;
        $member->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Successfully removed {$memberName} from the team"
        ]);
    }

    /**
     * Leave team
     */
    public function leaveTeam()
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        $member = TeamMember::where('user_id', $user->id)
            ->where('team_id', $team->id)
            ->first();

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not a member of this team'
            ], 404);
        }

        // Check if user is the only admin
        $adminCount = TeamMember::where('team_id', $team->id)
            ->where('role', 'admin')
            ->count();

        if ($member->role === 'admin' && $adminCount === 1) {
            return response()->json([
                'status' => 'error',
                'message' => 'You cannot leave the team as you are the only admin. Please assign another admin first.'
            ], 409);
        }

        $member->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully left the team'
        ]);
    }

    /**
     * Get team invitations
     */
    public function invitations()
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        if (!$user->canManageTeam($team->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to view team invitations'
            ], 403);
        }

        $invitations = TeamInvitation::with('invitedBy')
            ->where('team_id', $team->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => [
                'invitations' => $invitations->items(),
                'pagination' => [
                    'current_page' => $invitations->currentPage(),
                    'last_page' => $invitations->lastPage(),
                    'per_page' => $invitations->perPage(),
                    'total' => $invitations->total(),
                ]
            ]
        ]);
    }

    /**
     * Cancel team invitation
     */
    public function cancelInvitation($invitationId)
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        if (!$user->canManageTeam($team->id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'You do not have permission to cancel invitations'
            ], 403);
        }

        $invitation = TeamInvitation::where('id', $invitationId)
            ->where('team_id', $team->id)
            ->where('status', 'pending')
            ->first();

        if (!$invitation) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invitation not found'
            ], 404);
        }

        $invitation->update(['status' => 'cancelled']);

        return response()->json([
            'status' => 'success',
            'message' => 'Invitation cancelled successfully'
        ]);
    }

    /**
     * Get team statistics
     */
    public function statistics()
    {
        $user = Auth::user();
        $team = $user->currentTeam;

        $stats = [
            'total_members' => TeamMember::where('team_id', $team->id)->count(),
            'active_members' => TeamMember::where('team_id', $team->id)
                ->where('status', 'active')->count(),
            'pending_invitations' => TeamInvitation::where('team_id', $team->id)
                ->where('status', 'pending')->count(),
            'roles_distribution' => TeamMember::where('team_id', $team->id)
                ->selectRaw('role, count(*) as count')
                ->groupBy('role')
                ->get()
                ->pluck('count', 'role'),
            'recent_activity' => [
                'new_members_this_month' => TeamMember::where('team_id', $team->id)
                    ->whereMonth('created_at', now()->month)->count(),
                'invitations_sent_this_month' => TeamInvitation::where('team_id', $team->id)
                    ->whereMonth('created_at', now()->month)->count(),
            ]
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }
}
