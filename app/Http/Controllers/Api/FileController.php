<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FileController extends Controller
{
    /**
     * Get all files for the authenticated user
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $files = File::where('user_id', $user->id)
            ->when($request->folder, function ($query, $folder) {
                return $query->where('folder', $folder);
            })
            ->when($request->type, function ($query, $type) {
                return $query->where('mime_type', 'like', $type . '%');
            })
            ->when($request->search, function ($query, $search) {
                return $query->where('name', 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'status' => 'success',
            'data' => [
                'files' => $files->items(),
                'pagination' => [
                    'current_page' => $files->currentPage(),
                    'last_page' => $files->lastPage(),
                    'per_page' => $files->perPage(),
                    'total' => $files->total(),
                ],
                'storage_used' => File::where('user_id', $user->id)->sum('size'),
                'storage_limit' => $user->storage_limit ?? 1073741824, // 1GB default
            ]
        ]);
    }

    /**
     * Upload file(s)
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'files.*' => 'required|file|max:51200', // 50MB max per file
            'folder' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'description' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $uploadedFiles = [];

        // Check storage limit
        $totalSize = collect($request->file('files'))->sum(function ($file) {
            return $file->getSize();
        });

        $currentUsage = File::where('user_id', $user->id)->sum('size');
        $storageLimit = $user->storage_limit ?? 1073741824; // 1GB default

        if (($currentUsage + $totalSize) > $storageLimit) {
            return response()->json([
                'status' => 'error',
                'message' => 'Storage limit exceeded'
            ], 413);
        }

        foreach ($request->file('files') as $uploadedFile) {
            try {
                $filename = Str::uuid() . '.' . $uploadedFile->getClientOriginalExtension();
                $path = $uploadedFile->storeAs('files/' . $user->id, $filename, 'private');

                $file = File::create([
                    'user_id' => $user->id,
                    'name' => $uploadedFile->getClientOriginalName(),
                    'filename' => $filename,
                    'path' => $path,
                    'size' => $uploadedFile->getSize(),
                    'mime_type' => $uploadedFile->getMimeType(),
                    'folder' => $request->folder,
                    'tags' => $request->tags,
                    'description' => $request->description
                ]);

                $uploadedFiles[] = $file;
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to upload file: ' . $uploadedFile->getClientOriginalName(),
                    'error' => $e->getMessage()
                ], 500);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => count($uploadedFiles) . ' file(s) uploaded successfully',
            'data' => $uploadedFiles
        ], 201);
    }

    /**
     * Get file details
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $file = File::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$file) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $file
        ]);
    }

    /**
     * Download file
     */
    public function download($id)
    {
        $user = Auth::user();
        
        $file = File::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$file) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found'
            ], 404);
        }

        if (!Storage::disk('private')->exists($file->path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found on storage'
            ], 404);
        }

        // Update download count
        $file->increment('download_count');

        return Storage::disk('private')->download($file->path, $file->name);
    }

    /**
     * Update file details
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'folder' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'description' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $file = File::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$file) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found'
            ], 404);
        }

        $file->update($validator->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'File updated successfully',
            'data' => $file
        ]);
    }

    /**
     * Delete file
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $file = File::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$file) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found'
            ], 404);
        }

        // Delete from storage
        if (Storage::disk('private')->exists($file->path)) {
            Storage::disk('private')->delete($file->path);
        }

        $file->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'File deleted successfully'
        ]);
    }

    /**
     * Share file (generate temporary URL)
     */
    public function share(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'expires_in' => 'nullable|integer|min:1|max:168', // Max 7 days in hours
            'password' => 'nullable|string|min:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $file = File::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$file) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found'
            ], 404);
        }

        $expiresAt = now()->addHours($request->expires_in ?? 24);
        $shareToken = Str::random(32);

        $file->update([
            'share_token' => $shareToken,
            'share_expires_at' => $expiresAt,
            'share_password' => $request->password ? bcrypt($request->password) : null
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'File shared successfully',
            'data' => [
                'share_url' => url("/api/v1/files/shared/{$shareToken}"),
                'expires_at' => $expiresAt,
                'password_protected' => !is_null($request->password)
            ]
        ]);
    }

    /**
     * Access shared file
     */
    public function shared(Request $request, $token)
    {
        $file = File::where('share_token', $token)
            ->where('share_expires_at', '>', now())
            ->first();

        if (!$file) {
            return response()->json([
                'status' => 'error',
                'message' => 'Shared file not found or expired'
            ], 404);
        }

        // Check password if protected
        if ($file->share_password && !password_verify($request->password ?? '', $file->share_password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid password'
            ], 401);
        }

        if (!Storage::disk('private')->exists($file->path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'File not found on storage'
            ], 404);
        }

        // Update share count
        $file->increment('share_count');

        return Storage::disk('private')->download($file->path, $file->name);
    }

    /**
     * Get file statistics
     */
    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'total_files' => File::where('user_id', $user->id)->count(),
            'total_size' => File::where('user_id', $user->id)->sum('size'),
            'storage_limit' => $user->storage_limit ?? 1073741824,
            'by_type' => File::where('user_id', $user->id)
                ->selectRaw('SUBSTRING_INDEX(mime_type, "/", 1) as type, count(*) as count, sum(size) as size')
                ->groupBy('type')
                ->get(),
            'recent_uploads' => File::where('user_id', $user->id)
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->count(),
            'most_downloaded' => File::where('user_id', $user->id)
                ->orderBy('download_count', 'desc')
                ->limit(5)
                ->get(['name', 'download_count'])
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }
}
