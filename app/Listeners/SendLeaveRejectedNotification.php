<?php

namespace App\Listeners;

use App\Events\LeaveRejected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendLeaveRejectedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(LeaveRejected $event): void
    {
        $leaveApplication = $event->leaveApplication;
        $employee = $leaveApplication->user;
        $rejector = $leaveApplication->approver;

        // Log the notification
        Log::info('Leave rejected notification sent', [
            'employee_id' => $employee->id,
            'employee_name' => $employee->name,
            'employee_email' => $employee->email,
            'leave_application_id' => $leaveApplication->id,
            'rejector_name' => $rejector->name,
            'rejection_reason' => $leaveApplication->manager_comment,
            'leave_dates' => $leaveApplication->start_date . ' to ' . $leaveApplication->end_date,
        ]);

        // You can add email notification here
        // Mail::send(new LeaveRejectedMail($leaveApplication));

        // Or add a database notification
        // $employee->notify(new LeaveRejectedNotification($leaveApplication));
    }
}
