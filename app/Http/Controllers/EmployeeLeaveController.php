<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class EmployeeLeaveController extends Controller
{
    /**
     * Display the dashboard for employees.
     */
    public function dashboard()
    {
        $user = auth()->user();
        $leaveApplications = $user->leaveApplications()
            ->with('leaveType')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'pending' => $user->leaveApplications()->where('status', 'pending')->count(),
            'approved' => $user->leaveApplications()->where('status', 'approved')->count(),
            'rejected' => $user->leaveApplications()->where('status', 'rejected')->count(),
        ];

        // Initialize balances for the user
        LeaveBalanceService::initializeBalancesForUser($user);

        // Get leave balances
        $leaveBalances = LeaveBalanceService::getBalancesSummary($user);
        $yearSummary = LeaveBalanceService::getYearSummary($user);

        return view('employee.dashboard', compact('leaveApplications', 'stats', 'leaveBalances', 'yearSummary'));
    }

    /**
     * Show the form to create a new leave application.
     */
    public function create()
    {
        $leaveTypes = LeaveType::all();
        return view('employee.create', compact('leaveTypes'));
    }

    /**
     * Store a new leave application.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10|max:500',
        ]);

        // Check for overlapping approved leave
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
            return redirect()->back()->withErrors(['date_overlap' => 'You already have an approved leave during this period.']);
        }

        // Initialize balances if not already done
        LeaveBalanceService::initializeBalancesForUser(auth()->user());

        $leaveApplication = LeaveApplication::create([
            'user_id' => auth()->id(),
            'leave_type_id' => $validated['leave_type_id'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'reason' => $validated['reason'],
        ]);

        // Update leaf balance to mark days as pending
        LeaveBalanceService::createPendingLeave($leaveApplication);

        return redirect()->route('employee.dashboard')
            ->with('success', 'Leave application submitted successfully! Please wait for manager approval.');
    }

    /**
     * Show a specific leave application.
     */
    public function show(LeaveApplication $leaveApplication)
    {
        if ($leaveApplication->user_id !== auth()->id()) {
            abort(403);
        }

        return view('employee.show', compact('leaveApplication'));
    }

    /**
     * Cancel a pending leave application.
     */
    public function cancel(LeaveApplication $leaveApplication)
    {
        if ($leaveApplication->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$leaveApplication->canBeCancelled()) {
            return redirect()->back()->withErrors(['cannot_cancel' => 'Only pending leave applications can be cancelled.']);
        }

        // Update balance before deleting
        LeaveBalanceService::cancelLeave($leaveApplication);

        $leaveApplication->delete();

        return redirect()->route('employee.dashboard')->with('success', 'Leave application cancelled successfully.');
    }

    /**
     * Filter leave applications.
     */
    public function filter(Request $request)
    {
        $query = auth()->user()->leaveApplications()->with('leaveType');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->leave_type_id) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        $leaveApplications = $query->orderBy('created_at', 'desc')->paginate(10);
        $leaveTypes = LeaveType::all();

        return view('employee.dashboard', compact('leaveApplications', 'leaveTypes'));
    }
}
