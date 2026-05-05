# Validation & Error Handling Reference

## Leave Application Validation

### Field Validations

```php
// In EmployeeLeaveController@store()
$validated = $request->validate([
    'leave_type_id' => 'required|exists:leave_types,id',
    'start_date' => 'required|date|after_or_equal:today',
    'end_date' => 'required|date|after_or_equal:start_date',
    'reason' => 'required|string|min:10|max:500',
]);
```

| Field | Rules | Error Message |
|-------|-------|---------------|
| `leave_type_id` | required, exists | "Leave Type is required" or "Invalid leave type" |
| `start_date` | required, date, after_or_equal:today | "Start Date cannot be in the past" |
| `end_date` | required, date, after_or_equal:start_date | "End Date must be on or after Start Date" |
| `reason` | required, string, min:10, max:500 | "Reason must be 10-500 characters" |

### Business Logic Validations

```php
// 1. OVERLAP CHECK
$overlap = LeaveApplication::where('user_id', auth()->id())
    ->where('status', 'approved')
    ->where(function ($query) use ($validated) {
        $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
            ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
            ->orWhere(function ($q) use ($validated) {
                $q->where('start_date', '<=', $validated['start_date'])
                    ->where('end_date', '>=', $validated['end_date']);
            });
    })
    ->exists();

if ($overlap) {
    return redirect()->back()->withErrors([
        'date_overlap' => 'You already have an approved leave during this period.'
    ]);
}
```

**What it checks:**
- ✓ Application start date falls within existing approved leave
- ✓ Application end date falls within existing approved leave
- ✓ Application completely contains an existing approved leave
- ✓ Only checks APPROVED leaves (pending doesn't block new applications)

## Manager Action Validations

### Approval Validations

```php
// In ManagerLeaveController@approve()

// 1. AUTHORIZATION - Manager owns employee
if ($leaveApplication->user->manager_id !== auth()->id()) {
    abort(403);  // Forbidden
}

// 2. STATUS CHECK - Application must be pending
if (!$leaveApplication->isPending()) {
    return redirect()->back()->withErrors([
        'already_processed' => 'This leave has already been processed.'
    ]);
}

// 3. COMMENT VALIDATION
$validated = $request->validate([
    'manager_comment' => 'nullable|string|max:500',
]);
```

### Rejection Validations

```php
// In ManagerLeaveController@reject()

// 1. AUTHORIZATION - Manager owns employee
if ($leaveApplication->user->manager_id !== auth()->id()) {
    abort(403);
}

// 2. STATUS CHECK - Application must be pending
if (!$leaveApplication->isPending()) {
    return redirect()->back()->withErrors([
        'already_processed' => 'This leave has already been processed.'
    ]);
}

// 3. COMMENT VALIDATION - REQUIRED
$validated = $request->validate([
    'manager_comment' => 'required|string|min:5|max:500',
]);
// Error if comment is empty or < 5 chars
```

## Cancellation Validations

```php
// In EmployeeLeaveController@cancel()

// 1. OWNERSHIP CHECK
if ($leaveApplication->user_id !== auth()->id()) {
    abort(403);  // Cannot cancel other employees' leaves
}

// 2. STATUS CHECK - Only pending can be cancelled
if (!$leaveApplication->canBeCancelled()) {
    return redirect()->back()->withErrors([
        'cannot_cancel' => 'Only pending leave applications can be cancelled.'
    ]);
}
```

## Display Validations (Blade Views)

### Error Display Component

```blade
@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

### Individual Field Errors

```blade
@error('leave_type_id')
    <span class="text-red-600 text-sm">{{ $message }}</span>
@enderror

@error('start_date')
    <span class="text-red-600 text-sm">{{ $message }}</span>
@enderror
```

### Success Messages

```blade
@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif
```

## HTTP Status Codes

| Code | Scenario | Response |
|------|----------|----------|
| 200 | Form submitted successfully | Redirect with success message |
| 302 | Redirect after action | Return to dashboard or application list |
| 403 | Authorization failed | `abort(403)` - Forbidden |
| 422 | Validation failed | Return to form with errors |

## Common Error Scenarios

### Scenario 1: Overlapping Leave Dates
```
Employee tries to apply: May 5-10, 2026
Existing approved leave: May 8-12, 2026

Result: ❌ ERROR
Message: "You already have an approved leave during this period."
Action: User returns to form, must pick different dates
```

### Scenario 2: Past Date Application
```
Current date: April 30, 2026
Employee tries to apply: April 25, 2026 (past date)

Result: ❌ ERROR
Message: "Start Date must be today or later"
Action: Validation error, form re-displayed
```

### Scenario 3: Invalid Date Range
```
Start Date: May 15, 2026
End Date: May 10, 2026 (before start)

Result: ❌ ERROR
Message: "End Date must be on or after Start Date"
Action: Validation error, form re-displayed
```

### Scenario 4: Short Reason
```
Reason entered: "Vacation" (7 characters, need 10 minimum)

Result: ❌ ERROR
Message: "Reason must be 10-500 characters"
Action: Validation error, form re-displayed
```

### Scenario 5: Manager Reviewing Non-Employee
```
Manager A tries to review Employee C
Employee C reports to Manager B (not A)

Result: ❌ FORBIDDEN (403)
Action: System blocks access, returns 403 error page
```

### Scenario 6: Double Processing
```
Manager A approved Leave Application #5
Manager B (error) clicks approve on same app again

Result: ❌ ERROR
Message: "This leave has already been processed."
Action: Silently blocked, no status change, error shown
```

### Scenario 7: Rejecting Already-Approved Leave
```
Manager tries to reject an approved leave

Result: ❌ ERROR
Message: "This leave has already been processed."
Action: Silently blocked, status remains approved
```

## Balance-Related Validations

### Insufficient Balance (Blocked at UI Level Only)

```blade
@if ($balance->isLow())
    <div class="alert alert-warning">
        ⚠️ Low Balance: Only {{ $balance->remaining_days }} days remaining
    </div>
@endif

@if ($balance->isExhausted())
    <div class="alert alert-danger">
        🚫 No Balance: Cannot apply for {{ $balance->leaveType->name }}
    </div>
@endif
```

**Note:** System technically allows negative balance applications. 
Future enhancement: Add validation rule:
```php
// Proposed future validation
'leave_type_id' => [
    'required',
    'exists:leave_types,id',
    new ValidateLeaveBalance,  // Custom rule
]
```

## Custom Validation Rule Example

```php
// app/Rules/ValidateLeaveBalance.php
<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidateLeaveBalance implements Rule
{
    public function passes($attribute, $value)
    {
        $balance = auth()->user()->getLeaveBalance($value);
        if (!$balance) return false;
        
        // Check if balance available
        // (would need days parameter passed separately)
        return $balance->remaining_days > 0;
    }
    
    public function message()
    {
        return 'Insufficient leave balance for this leave type.';
    }
}
```

## Error Recovery Flow

```
User submits invalid form
         ↓
Form validation fails
         ↓
Laravel collects errors
         ↓
Redirect back with errors + form data preserved (old())
         ↓
View displays error messages
         ↓
View fills form fields with old data
         ↓
User corrects errors and resubmits
         ↓
Validation passes or fails again (repeat)
```

## Logs & Debugging

All major actions logged:
```php
Log::info('Leave application approved', [
    'application_id' => $leaveApplication->id,
    'user_id' => $leaveApplication->user_id,
    'manager_id' => auth()->id(),
    'timestamp' => now(),
]);
```

View logs:
```bash
tail -f storage/logs/laravel.log
```

---

**Comprehensive validation and error handling ensures data integrity and user-friendly error messages.**
