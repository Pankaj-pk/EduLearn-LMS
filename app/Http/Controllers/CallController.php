<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Events\IncomingCall;
use App\Events\CallAccepted;
use App\Events\CallRejected;
use App\Events\CallEnded;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CallController extends Controller
{
    public function index($userId = null)
    {
        $caller = auth()->user();
        $receiver = null;
        
        if ($userId) {
            $receiver = User::where('id', $userId)->first();
        }
        
        // 🔥 Simple user ID with prefix for video call
        $myId = 'user_' . auth()->id();
        
        return view('call.index', compact('caller', 'receiver', 'myId'));
    }
    
    public function audioCall($userId = null)
    {
        $caller = auth()->user();
        $receiver = null;
        
        if ($userId) {
            $receiver = User::where('id', $userId)->first();
        }
        
        // 🔥 Simple user ID with prefix for audio call
        $myId = 'user_' . auth()->id();
        
        return view('call.audio', compact('caller', 'receiver', 'myId'));
    }

    public function initiateCall(Request $request)
    {
        try {
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
                'call_type' => 'required|in:audio,video'
            ]);

            $caller = auth()->user();
            $receiver = User::find($request->receiver_id);
            $callId = uniqid('call_');

            // 🔥 Broadcast incoming call to receiver
            try {
                broadcast(new IncomingCall(
                    $caller->id,
                    $caller->name,
                    $caller->avatar_url ?? asset('assets/images/default-avatar.svg'),
                    $request->call_type,
                    $callId,
                    $receiver->id   // 🔥 FIX: pass receiver id so the event knows who to ring
                ))->toOthers();
                
                Log::info('📞 Call initiated from ' . $caller->id . ' to ' . $receiver->id);
                
                return response()->json([
                    'success' => true,
                    'call_id' => $callId,
                    'message' => 'Calling ' . $receiver->name . '...'
                ]);
            } catch (\Exception $e) {
                Log::error('❌ Broadcast failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Broadcast failed: ' . $e->getMessage()
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('❌ Call initiation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to initiate call: ' . $e->getMessage()
            ], 500);
        }
    }

    public function acceptCall(Request $request)
    {
        try {
            $request->validate([
                'caller_id' => 'required|exists:users,id',
                'call_id' => 'required|string'
            ]);

            $callee = auth()->user();
            $caller = User::find($request->caller_id);

            broadcast(new CallAccepted(
                $caller->id,
                $callee->id,
                $request->call_id
            ))->toOthers();
            
            Log::info('✅ Call accepted by ' . $callee->id . ' from ' . $caller->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Call accepted'
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Call accept failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to accept call'
            ], 500);
        }
    }

    public function rejectCall(Request $request)
    {
        try {
            $request->validate([
                'caller_id' => 'required|exists:users,id',
                'call_id' => 'required|string'
            ]);

            $callee = auth()->user();
            $caller = User::find($request->caller_id);

            broadcast(new CallRejected(
                $caller->id,
                $callee->id,
                $request->call_id
            ))->toOthers();
            
            Log::info('❌ Call rejected by ' . $callee->id . ' from ' . $caller->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Call rejected'
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Call reject failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject call'
            ], 500);
        }
    }

    public function endCall(Request $request)
    {
        try {
            $request->validate([
                'receiver_id' => 'required|exists:users,id',
                'call_id' => 'required|string'
            ]);

            $caller = auth()->user();
            $receiver = User::find($request->receiver_id);

            broadcast(new CallEnded(
                $caller->id,
                $receiver->id,
                $request->call_id
            ))->toOthers();
            
            Log::info('🔴 Call ended by ' . $caller->id . ' with ' . $receiver->id);
            
            return response()->json([
                'success' => true,
                'message' => 'Call ended'
            ]);
        } catch (\Exception $e) {
            Log::error('❌ Call end failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to end call'
            ], 500);
        }
    }
}