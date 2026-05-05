<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_type_id',
        'year',
        'entitlement_days',
        'used_days',
        'pending_days',
        'status',
    ];

    /**
     * Get the user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the leave type.
     */
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Get remaining days.
     */
    public function getRemainingDaysAttribute()
    {
        return $this->entitlement_days - $this->used_days - $this->pending_days;
    }

    /**
     * Get usage percentage.
     */
    public function getUsagePercentageAttribute()
    {
        if ($this->entitlement_days == 0) {
            return 0;
        }
        return round((($this->used_days + $this->pending_days) / $this->entitlement_days) * 100);
    }

    /**
     * Check if balance is low (less than 3 days).
     */
    public function isLow()
    {
        return $this->getRemainingDaysAttribute() <= 3 && $this->getRemainingDaysAttribute() > 0;
    }

    /**
     * Check if balance is exhausted.
     */
    public function isExhausted()
    {
        return $this->getRemainingDaysAttribute() <= 0;
    }
}
