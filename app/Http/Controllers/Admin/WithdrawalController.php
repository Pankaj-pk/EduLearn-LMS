<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WithdrawalController extends Controller
{
    public function index()
    {
        $withdrawals = Withdrawal::with('instructor')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $pendingCount = Withdrawal::where('status', 'pending')->count();
        $pendingTotal = Withdrawal::where('status', 'pending')->sum('amount');

        return view('admin.withdrawals.index', compact('withdrawals', 'pendingCount', 'pendingTotal'));
    }

    public function approve($id)
    {
        try {
            $withdrawal = Withdrawal::findOrFail($id);
            
            if ($withdrawal->status !== 'pending') {
                return redirect()->route('admin.withdrawals.index')
                    ->with('error', 'This withdrawal has already been processed.');
            }

            $withdrawal->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);

            AppNotification::create([
                'user_id' => $withdrawal->instructor_id,
                'title' => 'Withdrawal Approved ✅',
                'message' => 'Your withdrawal request of ₹' . number_format($withdrawal->amount, 2) . ' has been approved.',
                'type' => 'success',
            ]);

            return redirect()->route('admin.withdrawals.index')
                ->with('success', 'Withdrawal #' . $withdrawal->id . ' approved successfully!');
                
        } catch (\Exception $e) {
            Log::error('Approve withdrawal error: ' . $e->getMessage());
            return redirect()->route('admin.withdrawals.index')
                ->with('error', 'Failed to approve withdrawal: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        try {
            Log::info('Reject method called for ID: ' . $id);
            Log::info('Request data: ', $request->all());

            // 🔥 Validate
            $request->validate([
                'admin_notes' => 'required|string|min:3',
            ]);

            Log::info('Validation passed');

            $withdrawal = Withdrawal::findOrFail($id);
            Log::info('Withdrawal found. Current status: ' . $withdrawal->status);
            
            // 🔥 Check if already processed
            if ($withdrawal->status !== 'pending') {
                Log::info('Withdrawal already processed: ' . $withdrawal->status);
                return redirect()->route('admin.withdrawals.index')
                    ->with('error', 'This withdrawal has already been processed.');
            }

            // 🔥 Update withdrawal
            $updated = $withdrawal->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'admin_notes' => $request->admin_notes,
            ]);

            Log::info('Update result: ' . ($updated ? 'true' : 'false'));

            // 🔥 Verify update
            $withdrawal->refresh();
            Log::info('Updated status: ' . $withdrawal->status);
            Log::info('Updated admin_notes: ' . $withdrawal->admin_notes);

            // 🔥 Notify instructor
            try {
                AppNotification::create([
                    'user_id' => $withdrawal->instructor_id,
                    'title' => 'Withdrawal Rejected ❌',
                    'message' => 'Your withdrawal request of ₹' . number_format($withdrawal->amount, 2) . ' has been rejected. Reason: ' . $request->admin_notes,
                    'type' => 'error',
                ]);
                Log::info('Notification created successfully');
            } catch (\Exception $e) {
                Log::error('Notification failed: ' . $e->getMessage());
            }

            Log::info('=== REJECT COMPLETED SUCCESSFULLY ===');
            
            return redirect()->route('admin.withdrawals.index')
                ->with('success', 'Withdrawal #' . $withdrawal->id . ' rejected successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation failed: ', $e->errors());
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Reject withdrawal error: ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            
            return redirect()->route('admin.withdrawals.index')
                ->with('error', 'Failed to reject withdrawal: ' . $e->getMessage());
        }
    }

    public function complete($id)
    {
        try {
            $withdrawal = Withdrawal::findOrFail($id);
            
            if ($withdrawal->status === 'completed') {
                return redirect()->route('admin.withdrawals.index')
                    ->with('info', 'This withdrawal is already completed.');
            }

            $withdrawal->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            AppNotification::create([
                'user_id' => $withdrawal->instructor_id,
                'title' => 'Withdrawal Completed 🎉',
                'message' => 'Your withdrawal request of ₹' . number_format($withdrawal->amount, 2) . ' has been completed.',
                'type' => 'success',
            ]);

            return redirect()->route('admin.withdrawals.index')
                ->with('success', 'Withdrawal #' . $withdrawal->id . ' completed successfully!');
                
        } catch (\Exception $e) {
            Log::error('Complete withdrawal error: ' . $e->getMessage());
            return redirect()->route('admin.withdrawals.index')
                ->with('error', 'Failed to complete withdrawal: ' . $e->getMessage());
        }
    }
}