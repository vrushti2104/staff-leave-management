<?php

namespace App\Services;

use App\Models\LeaveApplication;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;

class LeaveBalanceService
{
    /**
     * Initialize leave balances for a user for the year.
     */
    public static function initializeBalancesForUser(User $user)
    {
        $leaveTypes = LeaveType::all();
        $year = now()->year;

        foreach ($leaveTypes as $type) {
            LeaveBalance::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'leave_type_id' => $type->id,
                    'year' => $year,
                ],
                [
                    'entitlement_days' => $type->entitlement_days,
                    'used_days' => 0,
                    'pending_days' => 0,
                    'status' => 'active',
                ]
            );
        }
    }

    /**
     * Update leave balance when a leave application is approved.
     */
    public static function approveLeave(LeaveApplication $leaveApplication)
    {
        $days = abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1;

        $balance = LeaveBalance::where('user_id', $leaveApplication->user_id)
            ->where('leave_type_id', $leaveApplication->leave_type_id)
            ->where('year', $leaveApplication->start_date->year)
            ->first();

        if ($balance) {
            // Reduce pending and add to used
            $balance->update([
                'pending_days' => max(0, $balance->pending_days - $days),
                'used_days' => $balance->used_days + $days,
            ]);
        }
    }

    /**
     * Update leave balance when a leave application is rejected.
     */
    public static function rejectLeave(LeaveApplication $leaveApplication)
    {
        $days = abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1;

        $balance = LeaveBalance::where('user_id', $leaveApplication->user_id)
            ->where('leave_type_id', $leaveApplication->leave_type_id)
            ->where('year', $leaveApplication->start_date->year)
            ->first();

        if ($balance) {
            // Just reduce pending days
            $balance->update([
                'pending_days' => max(0, $balance->pending_days - $days),
            ]);
        }
    }

    /**
     * Update leave balance when a leave application is created (set to pending).
     */
    public static function createPendingLeave(LeaveApplication $leaveApplication)
    {
        $days = abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1;

        $balance = LeaveBalance::where('user_id', $leaveApplication->user_id)
            ->where('leave_type_id', $leaveApplication->leave_type_id)
            ->where('year', $leaveApplication->start_date->year)
            ->first();

        if ($balance) {
            $balance->update([
                'pending_days' => $balance->pending_days + $days,
            ]);
        }
    }

    /**
     * Cancel a pending leave application.
     */
    public static function cancelLeave(LeaveApplication $leaveApplication)
    {
        $days = abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1;

        $balance = LeaveBalance::where('user_id', $leaveApplication->user_id)
            ->where('leave_type_id', $leaveApplication->leave_type_id)
            ->where('year', $leaveApplication->start_date->year)
            ->first();

        if ($balance) {
            $balance->update([
                'pending_days' => max(0, $balance->pending_days - $days),
            ]);
        }
    }

    /**
     * Get leave balances summary for a user.
     */
    public static function getBalancesSummary(User $user, $year = null)
    {
        $year = $year ?? now()->year;
        
        return $user->leaveBalances()
            ->where('year', $year)
            ->where('status', 'active')
            ->with('leaveType')
            ->get();
    }

    /**
     * Get year-to-date leave summary for a user.
     */
    public static function getYearSummary(User $user, $year = null)
    {
        $year = $year ?? now()->year;
        
        $totalEntitlement = $user->leaveBalances()
            ->where('year', $year)
            ->where('status', 'active')
            ->sum('entitlement_days');

        $totalUsed = $user->leaveBalances()
            ->where('year', $year)
            ->where('status', 'active')
            ->sum('used_days');

        $totalPending = $user->leaveBalances()
            ->where('year', $year)
            ->where('status', 'active')
            ->sum('pending_days');

        return [
            'total_entitlement' => $totalEntitlement,
            'total_used' => $totalUsed,
            'total_pending' => $totalPending,
            'total_remaining' => $totalEntitlement - $totalUsed - $totalPending,
        ];
    }
}
