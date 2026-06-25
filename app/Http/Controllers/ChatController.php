<?php

namespace App\Http\Controllers;

use App\Models\ChatAttachment;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    // ================================================================
    // STUDENT / INSTRUCTOR CHAT PAGE
    // ================================================================

    public function index()
    {
        $user           = auth()->user();
        $conversations  = $this->getUserConversations($user);
        $availableUsers = $this->getAvailableUsers($user);
        $conversation   = null;
        $recipient      = null;

        return view('chat.index', compact('conversations', 'availableUsers', 'conversation', 'recipient'));
    }

    // ================================================================
    // ADMIN CHAT PAGE  (sees ALL conversations)
    // ================================================================

    public function adminIndex(Request $request)
    {
        $user = auth()->user();
        if (! $user->isAdmin()) abort(403);

        $search = $request->get('search', '');
        $filter = $request->get('filter', 'all');

        $query = ChatConversation::with(['user', 'instructor', 'admin', 'lastMessage'])
            ->withCount(['messages as unread_count' => fn($q) => $q->where('is_read', false)]);

        if ($filter === 'open')   $query->where('status', 'open');
        if ($filter === 'closed') $query->where('status', 'closed');
        if ($filter === 'unread') $query->having('unread_count', '>', 0);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user',       fn($s) => $s->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('instructor', fn($s) => $s->where('name', 'like', "%{$search}%"));
            });
        }

        $conversations  = $query->orderByDesc('last_message_at')->get();
        $availableUsers = $this->getAvailableUsers($user);
        $stats          = $this->getAdminStats();
        $conversation   = null;
        $recipient      = null;

        return view('chat.admin-index', compact(
            'conversations',
            'availableUsers',
            'conversation',
            'recipient',
            'stats',
            'search',
            'filter'
        ));
    }

    // ================================================================
    // LOAD CONVERSATION (AJAX)  – used by both /chat and /admin/chat
    // ================================================================

    public function getConversation($id)
    {
        try {
            $user         = auth()->user();
            $conversation = $this->findConversation($id, $user);

            if (! $conversation) {
                return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
            }

            $conversation->messages()
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            $recipient = $this->getRecipient($conversation, $user);
            $html      = view('chat.partials.chat-area', compact('conversation', 'recipient'))->render();

            return response()->json(['success' => true, 'html' => $html]);
        } catch (\Throwable $e) {
            Log::error('getConversation: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Admin version (no ownership restriction)
    public function adminGetConversation($id)
    {
        try {
            $user = auth()->user();
            if (! $user->isAdmin()) abort(403);

            $conversation = ChatConversation::with([
                'user',
                'instructor',
                'admin',
                'messages.sender',
                'messages.parent.sender',
                'messages.attachments',
            ])->findOrFail($id);

            $conversation->messages()
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            // For admin chat-area: recipient = student (primary party)
            $recipient = $conversation->user ?? $conversation->instructor;
            $html      = view('chat.partials.chat-area', compact('conversation', 'recipient'))->render();

            return response()->json(['success' => true, 'html' => $html]);
        } catch (\Throwable $e) {
            Log::error('adminGetConversation: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // ================================================================
    // SEND MESSAGE (AJAX)
    // ================================================================

    public function sendMessage(Request $request)
    {
        try {
            $user = auth()->user();

            // Basic validation
            $request->validate([
                'message'         => 'nullable|string|max:5000',
                'conversation_id' => 'nullable|integer',
                'recipient_id'    => 'nullable|integer|exists:users,id',
                'parent_id'       => 'nullable|integer|exists:chat_messages,id',
                'attachments'     => 'nullable|array|max:5',
                'attachments.*'   => 'file|max:10240',
            ]);

            $msgText = trim($request->message ?? '');
            if ($msgText === '' && ! $request->hasFile('attachments')) {
                return response()->json(['success' => false, 'message' => 'Message or attachment required'], 422);
            }

            // Resolve conversation
            if ($request->filled('conversation_id')) {
                $conversation = $this->findConversation((int)$request->conversation_id, $user);
                if (! $conversation) {
                    return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
                }
            } elseif ($request->filled('recipient_id')) {
                $conversation = $this->findOrCreateConversation($user, (int)$request->recipient_id, $request->subject ?? '');
            } else {
                return response()->json(['success' => false, 'message' => 'conversation_id or recipient_id required'], 422);
            }

            // Create message
            $chatMessage = ChatMessage::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => $user->id,
                'message'         => $msgText,
                'parent_id'       => $request->filled('parent_id') ? (int)$request->parent_id : null,
                'is_read'         => false,
            ]);

            // Store attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $this->storeAttachment($file, $chatMessage->id);
                }
            }

            $conversation->update(['last_message_at' => now()]);
            $chatMessage->load(['sender', 'parent.sender', 'attachments']);
            $html = view('chat.partials.message', ['msg' => $chatMessage])->render();

            return response()->json([
                'success'      => true,
                'message_html' => $html,
                'message_id'   => $chatMessage->id,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => implode(' ', $e->validator->errors()->all())], 422);
        } catch (\Throwable $e) {
            Log::error('sendMessage: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    // ================================================================
    // EDIT / DELETE
    // ================================================================

    public function editMessage(Request $request, $id)
    {
        try {
            $user = auth()->user();
            $message = ChatMessage::where('id', $id)->where('sender_id', $user->id)->firstOrFail();

            $request->validate(['message' => 'required|string|max:5000']);

            $message->update([
                'message' => $request->message,
                'is_edited' => true,
                'edited_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'new_message' => nl2br(e($message->message)),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteMessage($id)
    {
        try {
            $user = auth()->user();
            $message = ChatMessage::where('id', $id)->where('sender_id', $user->id)->firstOrFail();
            $message->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ================================================================
    // SECURE FILE DOWNLOAD
    // ================================================================

    public function downloadFile($id)
    {
        $user       = auth()->user();
        $attachment = ChatAttachment::with('message.conversation')->findOrFail($id);
        $conv       = $attachment->message->conversation;

        if (
            ! $user->isAdmin() &&
            $conv->user_id       !== $user->id &&
            $conv->instructor_id !== $user->id &&
            $conv->admin_id      !== $user->id
        ) {
            abort(403);
        }

        if (! Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'File not found');
        }

        return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
    }

    // ================================================================
    // ADMIN: TOGGLE STATUS
    // ================================================================

    public function adminToggleStatus($id)
    {
        if (! auth()->user()->isAdmin()) abort(403);
        $conv = ChatConversation::findOrFail($id);
        $conv->update(['status' => $conv->status === 'open' ? 'closed' : 'open']);
        return response()->json(['success' => true, 'status' => $conv->status]);
    }

    // ================================================================
    // MISC
    // ================================================================

    public function getUnreadCount()
    {
        $user  = auth()->user();
        $count = ChatMessage::whereHas(
            'conversation',
            fn($q) => $q
                ->where('user_id', $user->id)
                ->orWhere('instructor_id', $user->id)
                ->orWhere('admin_id', $user->id)
        )->where('sender_id', '!=', $user->id)->where('is_read', false)->count();

        return response()->json(['count' => $count]);
    }

    public function updateOnlineStatus(Request $request)
    {
        auth()->user()->update(['is_online' => $request->boolean('is_online', true), 'last_seen' => now()]);
        return response()->json(['success' => true]);
    }

    // ================================================================
    // PRIVATE HELPERS
    // ================================================================

    private function getUserConversations(User $user)
    {
        $q = ChatConversation::with(['user', 'instructor', 'admin', 'lastMessage']);
        if ($user->isAdmin()) {
            return $q->orderByDesc('last_message_at')->get();
        }
        return $q->where(
            fn($q) => $q
                ->where('user_id', $user->id)
                ->orWhere('instructor_id', $user->id)
                ->orWhere('admin_id', $user->id)
        )->orderByDesc('last_message_at')->get();
    }

    private function getAvailableUsers(User $user): array
    {
        if ($user->isStudent()) return [
            'instructors' => User::where('role', 'instructor')->get(),
            'admin'       => User::where('role', 'admin')->first(),
        ];
        if ($user->isInstructor()) return [
            'students' => User::where('role', 'student')->get(),
            'admin'    => User::where('role', 'admin')->first(),
        ];
        // admin
        return [
            'students'    => User::where('role', 'student')->get(),
            'instructors' => User::where('role', 'instructor')->get(),
        ];
    }

    private function findConversation(int $id, User $user): ?ChatConversation
    {
        $q = ChatConversation::with([
            'user',
            'instructor',
            'admin',
            'messages.sender',
            'messages.parent.sender',
            'messages.attachments',
        ])->where('id', $id);

        if (! $user->isAdmin()) {
            $q->where(
                fn($q) => $q
                    ->where('user_id', $user->id)
                    ->orWhere('instructor_id', $user->id)
                    ->orWhere('admin_id', $user->id)
            );
        }
        return $q->first();
    }

    private function findOrCreateConversation(User $from, int $toId, string $subject = ''): ChatConversation
    {
        $to = User::findOrFail($toId);
        [$uid, $iid, $aid] = $this->roleColumns($from, $to);

        $q = ChatConversation::where('status', 'open');
        if ($uid) $q->where('user_id', $uid);
        if ($iid) $q->where('instructor_id', $iid);
        if ($aid) $q->where('admin_id', $aid);

        return $q->first() ?? ChatConversation::create([
            'user_id'         => $uid,
            'instructor_id'   => $iid,
            'admin_id'        => $aid,
            'subject'         => $subject ?: 'New Conversation',
            'status'          => 'open',
            'last_message_at' => now(),
        ]);
    }

    private function roleColumns(User $from, User $to): array
    {
        $u = $i = $a = null;
        if ($from->isStudent()) {
            $u = $from->id;
            if ($to->isInstructor()) $i = $to->id;
            else                     $a = $to->id;
        } elseif ($from->isInstructor()) {
            $i = $from->id;
            if ($to->isStudent()) $u = $to->id;
            else                  $a = $to->id;
        } else {
            $a = $from->id;
            if ($to->isStudent())     $u = $to->id;
            elseif ($to->isInstructor()) $i = $to->id;
        }
        return [$u, $i, $a];
    }

    private function getRecipient(ChatConversation $conv, User $user): ?User
    {
        if ($user->isStudent())    return $conv->instructor ?? $conv->admin;
        if ($user->isInstructor()) return $conv->user ?? $conv->admin;
        return $conv->user ?? $conv->instructor; // admin
    }

    private function storeAttachment($file, int $msgId): ChatAttachment
    {
        return ChatAttachment::create([
            'message_id'     => $msgId,
            'file_name'      => $file->getClientOriginalName(),
            'file_path'      => $file->store('chat', 'public'),
            'file_type'      => $file->getMimeType(),
            'file_extension' => strtolower($file->getClientOriginalExtension()),
            'file_size'      => $file->getSize(),
        ]);
    }

    private function getAdminStats(): array
    {
        return [
            'total'  => ChatConversation::count(),
            'open'   => ChatConversation::where('status', 'open')->count(),
            'closed' => ChatConversation::where('status', 'closed')->count(),
            'unread' => ChatMessage::where('is_read', false)->count(),
            'today'  => ChatMessage::whereDate('created_at', today())->count(),
        ];
    }
}
