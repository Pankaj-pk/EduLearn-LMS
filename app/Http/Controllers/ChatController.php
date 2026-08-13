<?php

namespace App\Http\Controllers;

use App\Models\ChatAttachment;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;
use App\Events\MessageEdited;
use App\Events\MessageDeleted;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $conversations = collect();
        $users = collect();

        if ($user->role === 'admin') {
            $conversations = ChatConversation::with(['user', 'instructor', 'admin', 'lastMessage'])
                ->orderBy('last_message_at', 'desc')
                ->get();

            $users = User::where('id', '!=', $user->id)
                ->where('is_active', true)
                ->get();
        } elseif ($user->role === 'instructor') {
            $conversations = ChatConversation::with(['user', 'instructor', 'admin', 'lastMessage'])
                ->where(function ($q) use ($user) {
                    $q->where('instructor_id', $user->id)
                        ->orWhere('admin_id', $user->id);
                })
                ->whereNotNull('user_id')
                ->orderBy('last_message_at', 'desc')
                ->get();

            $users = User::where('role', 'student')
                ->where('id', '!=', $user->id)
                ->where('is_active', true)
                ->get();
        } else {
            $conversations = ChatConversation::with(['user', 'instructor', 'admin', 'lastMessage'])
                ->where('user_id', $user->id)
                ->orderBy('last_message_at', 'desc')
                ->get();

            $users = User::where('role', 'instructor')
                ->where('id', '!=', $user->id)
                ->where('is_active', true)
                ->where('is_approved', true)
                ->get();
        }

        return view('chat.index', compact('conversations', 'users'));
    }

    public function getConversation($id)
    {
        $conversation = ChatConversation::with(['messages.sender', 'messages.attachments', 'messages.parent.sender', 'user', 'instructor', 'admin'])
            ->findOrFail($id);

        // 🔥 FIX: Only mark messages as read when recipient opens the conversation
        $currentUserId = auth()->id();
        
        // Get all unread messages where current user is NOT the sender
        $unreadMessages = ChatMessage::where('conversation_id', $id)
            ->where('sender_id', '!=', $currentUserId)
            ->where('is_read', false)
            ->get();

        $updatedCount = 0;
        foreach ($unreadMessages as $message) {
            // Check if current user is a participant in this conversation
            $isParticipant = ($conversation->user_id == $currentUserId || 
                             $conversation->instructor_id == $currentUserId || 
                             $conversation->admin_id == $currentUserId);
            
            if ($isParticipant) {
                $message->update([
                    'is_read' => true,
                    'read_at' => now(),
                ]);
                $updatedCount++;
            }
        }

        if ($updatedCount > 0) {
            Log::info('✅ Messages marked as read: ' . $updatedCount);
        }

        return response()->json([
            'success' => true,
            'conversation' => $conversation,
            'messages' => $conversation->messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender->name,
                    'sender_role' => $message->sender->role ?? 'student',
                    'sender_avatar' => $message->sender->avatar_url,
                    'is_read' => $message->is_read,
                    'is_edited' => $message->is_edited,
                    'parent_id' => $message->parent_id,
                    'parent_message' => $message->parent ? $message->parent->message : null,
                    'parent_sender' => $message->parent ? $message->parent->sender->name : null,
                    'created_at' => $message->created_at->format('h:i A'),
                    'created_at_full' => $message->created_at->format('F d, Y h:i A'),
                    'attachments' => $message->attachments->map(function ($attachment) {
                        return [
                            'id' => $attachment->id,
                            'file_name' => $attachment->file_name,
                            'file_url' => $attachment->file_url,
                            'file_type' => $attachment->file_type,
                            'file_extension' => $attachment->file_extension,
                            'file_size_formatted' => $attachment->file_size_formatted,
                            'is_image' => $attachment->is_image,
                        ];
                    }),
                ];
            }),
            'unread_count' => ChatMessage::where('conversation_id', $id)
                ->where('sender_id', '!=', auth()->id())
                ->where('is_read', false)
                ->count(),
        ]);
    }

    public function startConversation(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject' => 'nullable|string|max:255',
        ]);

        $user = auth()->user();
        $otherUser = User::find($request->user_id);

        if ($user->role === 'student' && $otherUser->role !== 'instructor') {
            return response()->json([
                'success' => false,
                'message' => 'Students can only chat with instructors.'
            ], 403);
        }

        if ($user->role === 'instructor' && $otherUser->role !== 'student') {
            return response()->json([
                'success' => false,
                'message' => 'Instructors can only chat with students.'
            ], 403);
        }

        $existingConversation = ChatConversation::where(function ($q) use ($user, $otherUser) {
            $q->where('user_id', $user->id)->where('instructor_id', $otherUser->id);
        })->orWhere(function ($q) use ($user, $otherUser) {
            $q->where('user_id', $otherUser->id)->where('instructor_id', $user->id);
        })->first();

        if ($existingConversation) {
            return response()->json([
                'success' => true,
                'conversation_id' => $existingConversation->id,
            ]);
        }

        $conversation = ChatConversation::create([
            'user_id' => $user->role === 'student' ? $user->id : $otherUser->id,
            'instructor_id' => $user->role === 'instructor' ? $user->id : $otherUser->id,
            'admin_id' => $user->role === 'admin' ? $user->id : null,
            'subject' => $request->subject ?? 'General Inquiry',
            'status' => 'open',
            'last_message_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
        ]);
    }

    public function sendMessage(Request $request)
    {
        try {
            Log::info('📤 sendMessage called', $request->all());

            $validator = Validator::make($request->all(), [
                'conversation_id' => 'required|exists:chat_conversations,id',
                'message' => 'nullable|string|max:5000',
                'parent_id' => 'nullable|exists:chat_messages,id',
                'attachments.*' => 'nullable|file|max:20480|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,csv,txt,zip,rar,mp4,mov,mp3',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                ], 422);
            }

            if (!$request->message && !$request->hasFile('attachments')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please provide a message or attachment.',
                ], 422);
            }

            $message = ChatMessage::create([
                'conversation_id' => $request->conversation_id,
                'sender_id' => auth()->id(),
                'message' => $request->message ?? '',
                'is_read' => false,
                'parent_id' => $request->parent_id ?? null,
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('chat/' . date('Y/m/d'), 'public');
                    ChatAttachment::create([
                        'message_id' => $message->id,
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $file->getMimeType(),
                        'file_extension' => $file->getClientOriginalExtension(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            ChatConversation::where('id', $request->conversation_id)
                ->update(['last_message_at' => now()]);

            $message->load(['sender', 'attachments', 'parent.sender']);

            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'conversation_id' => $message->conversation_id,
                    'message' => $message->message,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $message->sender->name ?? 'Unknown',
                    'sender_role' => $message->sender->role ?? 'student',
                    'sender_avatar' => $message->sender->avatar_url ?? asset('assets/images/default-avatar.svg'),
                    'is_read' => $message->is_read,
                    'is_edited' => $message->is_edited,
                    'parent_id' => $message->parent_id,
                    'parent_message' => $message->parent ? $message->parent->message : null,
                    'parent_sender' => $message->parent ? $message->parent->sender->name : null,
                    'created_at' => $message->created_at->format('h:i A'),
                    'created_at_full' => $message->created_at->format('F d, Y h:i A'),
                    'attachments' => $message->attachments->map(function ($attachment) {
                        return [
                            'id' => $attachment->id,
                            'file_name' => $attachment->file_name,
                            'file_url' => $attachment->file_url,
                            'file_type' => $attachment->file_type,
                            'file_extension' => $attachment->file_extension,
                            'file_size_formatted' => $attachment->file_size_formatted,
                            'is_image' => $attachment->is_image,
                        ];
                    }),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('❌ sendMessage error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function editMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $message = ChatMessage::where('id', $id)
            ->where('sender_id', auth()->id())
            ->firstOrFail();

        $message->update([
            'message' => $request->message,
            'is_edited' => true,
            'edited_at' => now(),
        ]);

        $message->load(['sender', 'attachments', 'parent.sender']);


        // 🔥 Broadcast event to all users in the conversation
        try {
            broadcast(new MessageEdited($message))->toOthers();
            Log::info('✅ Message edited broadcast sent: ' . $message->id);
        } catch (\Exception $e) {
            Log::error('❌ Message edited broadcast failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'message' => $message->message,
                'is_edited' => $message->is_edited,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name ?? 'Unknown',
                'sender_avatar' => $message->sender->avatar_url ?? asset('assets/images/default-avatar.svg'),
                'parent_id' => $message->parent_id,
                'parent_message' => $message->parent ? $message->parent->message : null,
                'parent_sender' => $message->parent ? $message->parent->sender->name : null,
                'created_at' => $message->created_at->format('h:i A'),
                'created_at_full' => $message->created_at->format('F d, Y h:i A'),
                'attachments' => $message->attachments->map(function ($attachment) {
                    return [
                        'id' => $attachment->id,
                        'file_name' => $attachment->file_name,
                        'file_url' => $attachment->file_url,
                        'file_type' => $attachment->file_type,
                        'file_extension' => $attachment->file_extension,
                        'file_size_formatted' => $attachment->file_size_formatted,
                        'is_image' => $attachment->is_image,
                    ];
                }),
            ],
        ]);
    }

    public function deleteMessage($id)
    {
        $message = ChatMessage::where('id', $id)
            ->where('sender_id', auth()->id())
            ->firstOrFail();

        $message->delete(); 

        // 🔥 Broadcast event to all users in the conversation
        try {
            broadcast(new MessageDeleted($messageId, $conversationId))->toOthers();
            Log::info('✅ Message deleted broadcast sent: ' . $messageId);
        } catch (\Exception $e) {
            Log::error('❌ Message deleted broadcast failed: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully.',
        ]);
    }

public function typing(Request $request)
{
    $request->validate([
        'conversation_id' => 'required|exists:chat_conversations,id',
    ]);

    $user = auth()->user();

    // 🔥 Broadcast typing event
    try {
        broadcast(new \App\Events\UserTyping(
            $request->conversation_id,
            $user->id,
            $user->name
        ))->toOthers();
        Log::info('✅ Typing broadcast sent');
    } catch (\Exception $e) {
        Log::error('❌ Typing broadcast failed: ' . $e->getMessage());
    }

    return response()->json(['success' => true]);
}
    public function markAsRead(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:chat_conversations,id',
        ]);

        $updated = ChatMessage::where('conversation_id', $request->conversation_id)
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'updated' => $updated,
        ]);
    }

    public function getUnreadCount()
    {
        $user = auth()->user();

        $conversationIds = ChatConversation::where('user_id', $user->id)
            ->orWhere('instructor_id', $user->id)
            ->orWhere('admin_id', $user->id)
            ->pluck('id');

        $unreadCount = ChatMessage::whereIn('conversation_id', $conversationIds)
            ->where('sender_id', '!=', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
        ]);
    }

    public function updateOnlineStatus(Request $request)
    {
        $user = auth()->user();
        $user->update([
            'is_online' => $request->is_online ?? true,
            'last_seen' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    public function downloadFile($id)
    {
        $attachment = ChatAttachment::findOrFail($id);
        $message = ChatMessage::findOrFail($attachment->message_id);
        $conversation = ChatConversation::findOrFail($message->conversation_id);

        $user = auth()->user();
        if ($user->id != $conversation->user_id &&
            $user->id != $conversation->instructor_id &&
            $user->id != $conversation->admin_id) {
            abort(403);
        }

        return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
    }

    /**
     * Clear entire conversation (delete all messages)
     */
    public function clearConversation($id)
    {
        $conversation = ChatConversation::findOrFail($id);

        $user = auth()->user();
        if ($conversation->user_id != $user->id &&
            $conversation->instructor_id != $user->id &&
            $conversation->admin_id != $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 403);
        }

        ChatMessage::where('conversation_id', $id)->delete();

        $conversation->update([
            'last_message_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Conversation cleared successfully.'
        ]);
    }

    /**
     * Search messages in conversation
     */
    public function searchMessages(Request $request)
    {
        $request->validate([
            'conversation_id' => 'required|exists:chat_conversations,id',
            'query' => 'required|string|min:1|max:100',
        ]);

        $conversationId = $request->conversation_id;
        $query = $request->query;

        $messages = ChatMessage::where('conversation_id', $conversationId)
            ->where('message', 'LIKE', "%{$query}%")
            ->with(['sender', 'attachments'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'message' => $message->message,
                    'sender_name' => $message->sender->name,
                    'sender_role' => $message->sender->role,
                    'sender_avatar' => $message->sender->avatar_url,
                    'created_at' => $message->created_at->format('h:i A'),
                    'created_at_full' => $message->created_at->format('F d, Y h:i A'),
                    'attachments' => $message->attachments->map(function ($attachment) {
                        return [
                            'id' => $attachment->id,
                            'file_name' => $attachment->file_name,
                            'file_url' => $attachment->file_url,
                            'is_image' => $attachment->is_image,
                        ];
                    }),
                ];
            });

        return response()->json([
            'success' => true,
            'messages' => $messages,
            'count' => $messages->count(),
        ]);
    }
}