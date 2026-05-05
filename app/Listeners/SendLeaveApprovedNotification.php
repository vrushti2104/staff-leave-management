<?php

namespace App\Listeners;

use App\Events\LeaveApproved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendLeaveApprovedNotification implements ShouldQueue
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
    public function handle(LeaveApproved $event): void
    {
        $leaveApplication = $event->leaveApplication;
        $employee = $leaveApplication->user;
        $approver = $leaveApplication->approver;

        // Log the notification
        Log::info('Leave approved notification sent', [
            'employee_id' => $employee->id,
            'employee_name' => $employee->name,
            'employee_email' => $employee->email,
            'leave_application_id' => $leaveApplication->id,
            'approver_name' => $approver->name,
            'leave_dates' => $leaveApplication->start_date . ' to ' . $leaveApplication->end_date,
        ]);

        // You can add email notification here
        // Mail::send(new LeaveApprovedMail($leaveApplication));

        // Or add a database notification
        // $employee->notify(new LeaveApprovedNotification($leaveApplication));
    }
}
