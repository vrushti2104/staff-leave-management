<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'reason',
        'status',
        'manager_comment',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who made this leave application.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the leave type of this application.
     */
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Get the user who approved this leave.
     */
    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the leave balance associated with this application.
     */
    public function leaveBalance()
    {
        return $this->belongsTo(LeaveBalance::class, 'leave_type_id', 'leave_type_id')
            ->where('user_id', $this->user_id)
            ->where('year', $this->start_date->year);
    }

    /**
     * Get the number of days for this leave.
     */
    public function getDaysAttribute()
    {
        if ($this->start_date && $this->end_date) {
            return abs($this->end_date->diffInDays($this->start_date)) + 1;
        }
        return 0;
    }

    /**
     * Check if leave is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }

    /**
     * Check if leave is approved.
     */
    public function isApproved()
    {
        return $this->status === 'approved';
    }

    /**
     * Check if leave is rejected.
     */
    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    /**
     * Check if leave can be cancelled.
     */
    public function canBeCancelled()
    {
        return $this->status === 'pending';
    }
}
