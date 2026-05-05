<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Services\LeaveBalanceService;
use Illuminate\Http\Request;

class ManagerLeaveController extends Controller
{
    /**
     * Display the manager dashboard.
     */
    public function dashboard()
    {
        $manager = auth()->user();
        $employees = $manager->employees()->pluck('id')->toArray();

        $pendingApplications = LeaveApplication::whereIn('user_id', $employees)
            ->where('status', 'pending')
            ->with('user', 'leaveType')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'pending' => LeaveApplication::whereIn('user_id', $employees)->where('status', 'pending')->count(),
            'approved' => LeaveApplication::whereIn('user_id', $employees)->where('status', 'approved')->count(),
            'rejected' => LeaveApplication::whereIn('user_id', $employees)->where('status', 'rejected')->count(),
        ];

        return view('manager.dashboard', compact('pendingApplications', 'stats'));
    }

    /**
     * Show leave applications history.
     */
    public function history()
    {
        $manager = auth()->user();
        $employees = $manager->employees()->pluck('id')->toArray();

        $applications = LeaveApplication::whereIn('user_id', $employees)
            ->whereIn('status', ['approved', 'rejected'])
            ->with('user', 'leaveType')
            ->orderBy('approved_at', 'desc')
            ->paginate(10);

        return view('manager.history', compact('applications'));
    }

    /**
     * Show the form to approve/reject a leave.
     */
    public function show(LeaveApplication $leaveApplication)
    {
        // Check if the employee is assigned to this manager
        if ($leaveApplication->user->manager_id !== auth()->id()) {
            abort(403);
        }

        return view('manager.show', compact('leaveApplication'));
    }

    /**
     * Approve a leave application.
     */
    public function approve(Request $request, LeaveApplication $leaveApplication)
    {
        // Check if the employee is assigned to this manager
        if ($leaveApplication->user->manager_id !== auth()->id()) {
            abort(403);
        }

        if (!$leaveApplication->isPending()) {
            return redirect()->back()->withErrors(['already_processed' => 'This leave has already been processed.']);
        }

        $validated = $request->validate([
            'manager_comment' => 'nullable|string|max:500',
        ]);

        $leaveApplication->update([
            'status' => 'approved',
            'manager_comment' => $validated['manager_comment'] ?? null,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Update leave balance
        LeaveBalanceService::approveLeave($leaveApplication);

        return redirect()->route('manager.dashboard')
            ->with('success', "Leave application approved successfully! {$leaveApplication->user->name}'s leave has been confirmed.");
    }

    /**
     * Reject a leave application.
     */
    public function reject(Request $request, LeaveApplication $leaveApplication)
    {
        // Check if the employee is assigned to this manager
        if ($leaveApplication->user->manager_id !== auth()->id()) {
            abort(403);
        }

        if (!$leaveApplication->isPending()) {
            return redirect()->back()->withErrors(['already_processed' => 'This leave has already been processed.']);
        }

        $validated = $request->validate([
            'manager_comment' => 'required|string|min:5|max:500',
        ]);

        $leaveApplication->update([
            'status' => 'rejected',
            'manager_comment' => $validated['manager_comment'],
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        // Update leave balance
        LeaveBalanceService::rejectLeave($leaveApplication);

        return redirect()->route('manager.dashboard')
            ->with('success', "Leave application rejected! {$leaveApplication->user->name} has been notified.");
    }

    /**
     * Filter leave applications.
     */
    public function filter(Request $request)
    {
        $manager = auth()->user();
        $employees = $manager->employees()->pluck('id')->toArray();

        $query = LeaveApplication::whereIn('user_id', $employees)->with('user', 'leaveType');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->employee_id) {
            $query->where('user_id', $request->employee_id);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(10);
        $employees_list = $manager->employees;

        return view('manager.dashboard', compact('applications', 'employees_list'));
    }
}
