<?php

namespace App\Observers;

use App\Models\LeaveApplication;
use App\Events\LeaveApproved;
use App\Events\LeaveRejected;
use Illuminate\Support\Facades\Log;

class LeaveApplicationObserver
{
    /**
     * Handle the LeaveApplication "created" event.
     * Logs when a new leave application is created.
     */
    public function created(LeaveApplication $leaveApplication): void
    {
        $days = abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1;
        
        Log::info('Leave application created', [
            'application_id' => $leaveApplication->id,
            'user_id' => $leaveApplication->user_id,
            'user_name' => $leaveApplication->user->name,
            'leave_type_id' => $leaveApplication->leave_type_id,
            'leave_type' => $leaveApplication->leaveType->name,
            'start_date' => $leaveApplication->start_date,
            'end_date' => $leaveApplication->end_date,
            'days' => $days,
            'reason' => $leaveApplication->reason,
        ]);

        // Send notification to manager
        if ($leaveApplication->user->manager) {
            Log::info('Manager notified of new leave application', [
                'manager_id' => $leaveApplication->user->manager_id,
                'manager_name' => $leaveApplication->user->manager->name,
                'application_id' => $leaveApplication->id,
            ]);
        }
    }

    /**
     * Handle the LeaveApplication "updated" event.
     * Logs and dispatches events when status changes.
     */
    public function updated(LeaveApplication $leaveApplication): void
    {
        $days = abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1;
        
        // Check if status changed to approved
        if ($leaveApplication->isDirty('status') && $leaveApplication->status === 'approved') {
            Log::info('Leave application approved', [
                'application_id' => $leaveApplication->id,
                'user_id' => $leaveApplication->user_id,
                'user_name' => $leaveApplication->user->name,
                'approved_by' => $leaveApplication->approved_by,
                'approver_name' => $leaveApplication->approver?->name,
                'approved_at' => $leaveApplication->approved_at,
                'manager_comment' => $leaveApplication->manager_comment,
                'days' => $days,
            ]);

            // Dispatch the LeaveApproved event to notify the employee
            event(new LeaveApproved($leaveApplication));
        }

        // Check if status changed to rejected
        if ($leaveApplication->isDirty('status') && $leaveApplication->status === 'rejected') {
            Log::info('Leave application rejected', [
                'application_id' => $leaveApplication->id,
                'user_id' => $leaveApplication->user_id,
                'user_name' => $leaveApplication->user->name,
                'rejected_by' => $leaveApplication->approved_by,
                'rejector_name' => $leaveApplication->approver?->name,
                'rejected_at' => $leaveApplication->approved_at,
                'rejection_reason' => $leaveApplication->manager_comment,
                'days' => abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1,
            ]);

            // Trigger any rejection-related events here
            event(new \App\Events\LeaveRejected($leaveApplication));
        }
    }

    /**
     * Handle the LeaveApplication "deleted" event.
     */
    public function deleted(LeaveApplication $leaveApplication): void
    {
        Log::info('Leave application deleted', [
            'application_id' => $leaveApplication->id,
            'user_id' => $leaveApplication->user_id,
            'status' => $leaveApplication->status,
        ]);
    }
}
