<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportTemplate;
use App\Models\ScheduledReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Get report templates
     */
    public function templates()
    {
        $templates = ReportTemplate::where('status', 'active')
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return response()->json([
            'status' => 'success',
            'data' => [
                'templates' => $templates,
                'categories' => $templates->keys(),
                'total_templates' => ReportTemplate::where('status', 'active')->count()
            ]
        ]);
    }

    /**
     * Get reports
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $reports = Report::where('user_id', $user->id)
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->type, function ($query, $type) {
                return $query->where('type', $type);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->with('template')
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'status' => 'success',
            'data' => [
                'reports' => $reports->items(),
                'pagination' => [
                    'current_page' => $reports->currentPage(),
                    'last_page' => $reports->lastPage(),
                    'per_page' => $reports->perPage(),
                    'total' => $reports->total(),
                ],
                'statistics' => [
                    'total' => Report::where('user_id', $user->id)->count(),
                    'completed' => Report::where('user_id', $user->id)->where('status', 'completed')->count(),
                    'processing' => Report::where('user_id', $user->id)->where('status', 'processing')->count(),
                    'failed' => Report::where('user_id', $user->id)->where('status', 'failed')->count(),
                ]
            ]
        ]);
    }

    /**
     * Generate custom report
     */
    public function generate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'template_id' => 'required|exists:report_templates,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'parameters' => 'required|array',
            'format' => 'required|in:pdf,excel,csv,json',
            'filters' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $template = ReportTemplate::findOrFail($request->template_id);

        // Validate required parameters
        $requiredParams = $template->required_parameters ?? [];
        foreach ($requiredParams as $param) {
            if (!isset($request->parameters[$param])) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Required parameter '{$param}' is missing"
                ], 422);
            }
        }

        $report = Report::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'name' => $request->name,
            'description' => $request->description,
            'type' => $template->type,
            'parameters' => $request->parameters,
            'filters' => $request->filters,
            'format' => $request->format,
            'status' => 'processing'
        ]);

        // Queue report generation job
        // GenerateReportJob::dispatch($report);

        return response()->json([
            'status' => 'success',
            'message' => 'Report generation started',
            'data' => $report
        ], 201);
    }

    /**
     * Get report details
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $report = Report::with('template')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$report) {
            return response()->json([
                'status' => 'error',
                'message' => 'Report not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $report
        ]);
    }

    /**
     * Download report
     */
    public function download($id)
    {
        $user = Auth::user();
        
        $report = Report::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'completed')
            ->first();

        if (!$report) {
            return response()->json([
                'status' => 'error',
                'message' => 'Report not found or not ready for download'
            ], 404);
        }

        if (!$report->file_path || !Storage::disk('private')->exists($report->file_path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Report file not found'
            ], 404);
        }

        // Update download count
        $report->increment('download_count');

        $filename = $report->name . '.' . $report->format;
        return Storage::disk('private')->download($report->file_path, $filename);
    }

    /**
     * Delete report
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $report = Report::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$report) {
            return response()->json([
                'status' => 'error',
                'message' => 'Report not found'
            ], 404);
        }

        // Delete file if exists
        if ($report->file_path && Storage::disk('private')->exists($report->file_path)) {
            Storage::disk('private')->delete($report->file_path);
        }

        $report->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Report deleted successfully'
        ]);
    }

    /**
     * Get scheduled reports
     */
    public function scheduledReports(Request $request)
    {
        $user = Auth::user();
        
        $scheduledReports = ScheduledReport::with('template')
            ->where('user_id', $user->id)
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'status' => 'success',
            'data' => [
                'scheduled_reports' => $scheduledReports->items(),
                'pagination' => [
                    'current_page' => $scheduledReports->currentPage(),
                    'last_page' => $scheduledReports->lastPage(),
                    'per_page' => $scheduledReports->perPage(),
                    'total' => $scheduledReports->total(),
                ],
                'statistics' => [
                    'active' => ScheduledReport::where('user_id', $user->id)->where('status', 'active')->count(),
                    'paused' => ScheduledReport::where('user_id', $user->id)->where('status', 'paused')->count(),
                    'next_run' => ScheduledReport::where('user_id', $user->id)
                        ->where('status', 'active')
                        ->min('next_run_at')
                ]
            ]
        ]);
    }

    /**
     * Schedule report
     */
    public function schedule(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'template_id' => 'required|exists:report_templates,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'parameters' => 'required|array',
            'format' => 'required|in:pdf,excel,csv,json',
            'frequency' => 'required|in:daily,weekly,monthly,quarterly',
            'day_of_week' => 'nullable|integer|min:0|max:6', // For weekly
            'day_of_month' => 'nullable|integer|min:1|max:31', // For monthly
            'time' => 'required|date_format:H:i',
            'email_recipients' => 'nullable|array',
            'email_recipients.*' => 'email',
            'filters' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $template = ReportTemplate::findOrFail($request->template_id);

        // Calculate next run time
        $nextRunAt = $this->calculateNextRun(
            $request->frequency,
            $request->time,
            $request->day_of_week,
            $request->day_of_month
        );

        $scheduledReport = ScheduledReport::create([
            'user_id' => $user->id,
            'template_id' => $template->id,
            'name' => $request->name,
            'description' => $request->description,
            'parameters' => $request->parameters,
            'filters' => $request->filters,
            'format' => $request->format,
            'frequency' => $request->frequency,
            'day_of_week' => $request->day_of_week,
            'day_of_month' => $request->day_of_month,
            'time' => $request->time,
            'email_recipients' => $request->email_recipients,
            'next_run_at' => $nextRunAt,
            'status' => 'active'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Report scheduled successfully',
            'data' => $scheduledReport->load('template')
        ], 201);
    }

    /**
     * Update scheduled report
     */
    public function updateScheduled(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'parameters' => 'sometimes|array',
            'format' => 'sometimes|in:pdf,excel,csv,json',
            'frequency' => 'sometimes|in:daily,weekly,monthly,quarterly',
            'day_of_week' => 'nullable|integer|min:0|max:6',
            'day_of_month' => 'nullable|integer|min:1|max:31',
            'time' => 'sometimes|date_format:H:i',
            'email_recipients' => 'nullable|array',
            'email_recipients.*' => 'email',
            'status' => 'sometimes|in:active,paused',
            'filters' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $scheduledReport = ScheduledReport::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$scheduledReport) {
            return response()->json([
                'status' => 'error',
                'message' => 'Scheduled report not found'
            ], 404);
        }

        $updateData = $validator->validated();

        // Recalculate next run time if frequency or time changed
        if (isset($updateData['frequency']) || isset($updateData['time']) || 
            isset($updateData['day_of_week']) || isset($updateData['day_of_month'])) {
            
            $updateData['next_run_at'] = $this->calculateNextRun(
                $updateData['frequency'] ?? $scheduledReport->frequency,
                $updateData['time'] ?? $scheduledReport->time,
                $updateData['day_of_week'] ?? $scheduledReport->day_of_week,
                $updateData['day_of_month'] ?? $scheduledReport->day_of_month
            );
        }

        $scheduledReport->update($updateData);

        return response()->json([
            'status' => 'success',
            'message' => 'Scheduled report updated successfully',
            'data' => $scheduledReport->load('template')
        ]);
    }

    /**
     * Delete scheduled report
     */
    public function deleteScheduled($id)
    {
        $user = Auth::user();
        
        $scheduledReport = ScheduledReport::where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$scheduledReport) {
            return response()->json([
                'status' => 'error',
                'message' => 'Scheduled report not found'
            ], 404);
        }

        $scheduledReport->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Scheduled report deleted successfully'
        ]);
    }

    /**
     * Get report statistics
     */
    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'reports' => [
                'total' => Report::where('user_id', $user->id)->count(),
                'completed' => Report::where('user_id', $user->id)->where('status', 'completed')->count(),
                'processing' => Report::where('user_id', $user->id)->where('status', 'processing')->count(),
                'failed' => Report::where('user_id', $user->id)->where('status', 'failed')->count(),
                'this_month' => Report::where('user_id', $user->id)
                    ->whereMonth('created_at', now()->month)->count(),
            ],
            'scheduled_reports' => [
                'total' => ScheduledReport::where('user_id', $user->id)->count(),
                'active' => ScheduledReport::where('user_id', $user->id)->where('status', 'active')->count(),
                'paused' => ScheduledReport::where('user_id', $user->id)->where('status', 'paused')->count(),
            ],
            'popular_formats' => Report::where('user_id', $user->id)
                ->selectRaw('format, count(*) as count')
                ->groupBy('format')
                ->get()
                ->pluck('count', 'format'),
            'popular_templates' => Report::where('user_id', $user->id)
                ->with('template:id,name')
                ->selectRaw('template_id, count(*) as count')
                ->groupBy('template_id')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get(),
            'recent_activity' => [
                'last_report' => Report::where('user_id', $user->id)->latest()->value('created_at'),
                'total_downloads' => Report::where('user_id', $user->id)->sum('download_count'),
            ]
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }

    /**
     * Calculate next run time for scheduled report
     */
    private function calculateNextRun($frequency, $time, $dayOfWeek = null, $dayOfMonth = null)
    {
        $now = now();
        $timeToday = Carbon::createFromFormat('H:i', $time);
        
        switch ($frequency) {
            case 'daily':
                $nextRun = $now->copy()->setTimeFromTimeString($time);
                if ($nextRun <= $now) {
                    $nextRun->addDay();
                }
                break;
                
            case 'weekly':
                $nextRun = $now->copy()->next($dayOfWeek ?? Carbon::MONDAY)->setTimeFromTimeString($time);
                if ($nextRun <= $now) {
                    $nextRun->addWeek();
                }
                break;
                
            case 'monthly':
                $nextRun = $now->copy()->startOfMonth()->addDays(($dayOfMonth ?? 1) - 1)->setTimeFromTimeString($time);
                if ($nextRun <= $now) {
                    $nextRun->addMonth();
                }
                break;
                
            case 'quarterly':
                $nextRun = $now->copy()->startOfQuarter()->addDays(($dayOfMonth ?? 1) - 1)->setTimeFromTimeString($time);
                if ($nextRun <= $now) {
                    $nextRun->addQuarter();
                }
                break;
                
            default:
                $nextRun = $now->addDay();
        }
        
        return $nextRun;
    }
}
