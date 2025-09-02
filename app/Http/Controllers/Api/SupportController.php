<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\TicketMessage;
use App\Models\KnowledgeBaseArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SupportController extends Controller
{
    /**
     * Get support tickets
     */
    public function tickets(Request $request)
    {
        $user = Auth::user();
        
        $tickets = SupportTicket::where('user_id', $user->id)
            ->with(['latestMessage'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->priority, function ($query, $priority) {
                return $query->where('priority', $priority);
            })
            ->when($request->category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->orderBy('updated_at', 'desc')
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'status' => 'success',
            'data' => [
                'tickets' => $tickets->items(),
                'pagination' => [
                    'current_page' => $tickets->currentPage(),
                    'last_page' => $tickets->lastPage(),
                    'per_page' => $tickets->perPage(),
                    'total' => $tickets->total(),
                ],
                'statistics' => [
                    'open' => SupportTicket::where('user_id', $user->id)->where('status', 'open')->count(),
                    'pending' => SupportTicket::where('user_id', $user->id)->where('status', 'pending')->count(),
                    'resolved' => SupportTicket::where('user_id', $user->id)->where('status', 'resolved')->count(),
                    'closed' => SupportTicket::where('user_id', $user->id)->where('status', 'closed')->count(),
                ]
            ]
        ]);
    }

    /**
     * Create support ticket
     */
    public function createTicket(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subject' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'category' => 'required|in:technical,billing,general,feature_request,bug_report',
            'priority' => 'required|in:low,medium,high,urgent',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:10240' // 10MB max per file
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        $ticket = SupportTicket::create([
            'user_id' => $user->id,
            'ticket_number' => 'TKT-' . strtoupper(uniqid()),
            'subject' => $request->subject,
            'description' => $request->description,
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => 'open'
        ]);

        // Create initial message
        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $request->description,
            'is_internal' => false
        ]);

        // Handle attachments
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('support/attachments', $filename, 'private');
                
                $attachments[] = [
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType()
                ];
            }
            
            $message->update(['attachments' => $attachments]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Support ticket created successfully',
            'data' => $ticket->load('latestMessage')
        ], 201);
    }

    /**
     * Get ticket details with messages
     */
    public function showTicket($ticketId)
    {
        $user = Auth::user();
        
        $ticket = SupportTicket::with(['messages' => function ($query) {
            $query->where('is_internal', false)->orderBy('created_at', 'asc');
        }])
        ->where('id', $ticketId)
        ->where('user_id', $user->id)
        ->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $ticket
        ]);
    }

    /**
     * Reply to ticket
     */
    public function replyToTicket(Request $request, $ticketId)
    {
        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:2000',
            'attachments' => 'nullable|array|max:3',
            'attachments.*' => 'file|max:10240'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $ticket = SupportTicket::where('id', $ticketId)
            ->where('user_id', $user->id)
            ->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket not found'
            ], 404);
        }

        if ($ticket->status === 'closed') {
            return response()->json([
                'status' => 'error',
                'message' => 'Cannot reply to closed ticket'
            ], 409);
        }

        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'message' => $request->message,
            'is_internal' => false
        ]);

        // Handle attachments
        $attachments = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('support/attachments', $filename, 'private');
                
                $attachments[] = [
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                    'mime_type' => $file->getMimeType()
                ];
            }
            
            $message->update(['attachments' => $attachments]);
        }

        // Update ticket status if it was resolved
        if ($ticket->status === 'resolved') {
            $ticket->update(['status' => 'pending']);
        }

        $ticket->touch(); // Update updated_at timestamp

        return response()->json([
            'status' => 'success',
            'message' => 'Reply sent successfully',
            'data' => $message
        ], 201);
    }

    /**
     * Close ticket
     */
    public function closeTicket($ticketId)
    {
        $user = Auth::user();
        
        $ticket = SupportTicket::where('id', $ticketId)
            ->where('user_id', $user->id)
            ->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket not found'
            ], 404);
        }

        if ($ticket->status === 'closed') {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket is already closed'
            ], 409);
        }

        $ticket->update([
            'status' => 'closed',
            'closed_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Ticket closed successfully'
        ]);
    }

    /**
     * Rate ticket support
     */
    public function rateTicket(Request $request, $ticketId)
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $ticket = SupportTicket::where('id', $ticketId)
            ->where('user_id', $user->id)
            ->whereIn('status', ['resolved', 'closed'])
            ->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ticket not found or not eligible for rating'
            ], 404);
        }

        $ticket->update([
            'rating' => $request->rating,
            'rating_feedback' => $request->feedback,
            'rated_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you for your feedback!'
        ]);
    }

    /**
     * Get knowledge base articles
     */
    public function knowledgeBase(Request $request)
    {
        $articles = KnowledgeBaseArticle::where('status', 'published')
            ->when($request->category, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($request->search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                      ->orWhere('content', 'like', '%' . $search . '%')
                      ->orWhere('tags', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('order')
            ->orderBy('title')
            ->paginate($request->per_page ?? 20);

        $categories = KnowledgeBaseArticle::where('status', 'published')
            ->distinct()
            ->pluck('category')
            ->filter();

        return response()->json([
            'status' => 'success',
            'data' => [
                'articles' => $articles->items(),
                'pagination' => [
                    'current_page' => $articles->currentPage(),
                    'last_page' => $articles->lastPage(),
                    'per_page' => $articles->perPage(),
                    'total' => $articles->total(),
                ],
                'categories' => $categories,
                'popular_articles' => KnowledgeBaseArticle::where('status', 'published')
                    ->orderBy('views', 'desc')
                    ->limit(5)
                    ->get(['id', 'title', 'views'])
            ]
        ]);
    }

    /**
     * Get knowledge base article
     */
    public function knowledgeBaseArticle($articleId)
    {
        $article = KnowledgeBaseArticle::where('id', $articleId)
            ->where('status', 'published')
            ->first();

        if (!$article) {
            return response()->json([
                'status' => 'error',
                'message' => 'Article not found'
            ], 404);
        }

        // Increment views
        $article->increment('views');

        // Get related articles
        $relatedArticles = KnowledgeBaseArticle::where('status', 'published')
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->limit(3)
            ->get(['id', 'title', 'category']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'article' => $article,
                'related_articles' => $relatedArticles
            ]
        ]);
    }

    /**
     * Rate knowledge base article
     */
    public function rateArticle(Request $request, $articleId)
    {
        $validator = Validator::make($request->all(), [
            'helpful' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $article = KnowledgeBaseArticle::where('id', $articleId)
            ->where('status', 'published')
            ->first();

        if (!$article) {
            return response()->json([
                'status' => 'error',
                'message' => 'Article not found'
            ], 404);
        }

        if ($request->helpful) {
            $article->increment('helpful_votes');
        } else {
            $article->increment('not_helpful_votes');
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you for your feedback!'
        ]);
    }

    /**
     * Get support statistics
     */
    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'tickets' => [
                'total' => SupportTicket::where('user_id', $user->id)->count(),
                'open' => SupportTicket::where('user_id', $user->id)->where('status', 'open')->count(),
                'pending' => SupportTicket::where('user_id', $user->id)->where('status', 'pending')->count(),
                'resolved' => SupportTicket::where('user_id', $user->id)->where('status', 'resolved')->count(),
                'closed' => SupportTicket::where('user_id', $user->id)->where('status', 'closed')->count(),
                'average_rating' => SupportTicket::where('user_id', $user->id)->whereNotNull('rating')->avg('rating'),
            ],
            'response_times' => [
                'average' => '2 hours', // This would be calculated from actual data
                'fastest' => '15 minutes',
                'slowest' => '1 day'
            ],
            'categories' => SupportTicket::where('user_id', $user->id)
                ->selectRaw('category, count(*) as count')
                ->groupBy('category')
                ->get()
                ->pluck('count', 'category'),
            'recent_activity' => [
                'tickets_this_month' => SupportTicket::where('user_id', $user->id)
                    ->whereMonth('created_at', now()->month)->count(),
                'last_ticket_date' => SupportTicket::where('user_id', $user->id)
                    ->latest()->value('created_at'),
            ]
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }
}
