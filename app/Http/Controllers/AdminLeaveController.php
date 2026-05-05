<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;

class AdminLeaveController extends Controller
{
    /**
     * Display the admin dashboard with all leave applications.
     */
    public function dashboard()
    {
        $applications = LeaveApplication::with('user', 'leaveType', 'approvedByUser')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'pending' => LeaveApplication::where('status', 'pending')->count(),
            'approved' => LeaveApplication::where('status', 'approved')->count(),
            'rejected' => LeaveApplication::where('status', 'rejected')->count(),
            'total_users' => User::where('role', 'employee')->count(),
        ];

        return view('admin.dashboard', compact('applications', 'stats'));
    }

    /**
     * Show a specific leave application.
     */
    public function show(LeaveApplication $leaveApplication)
    {
        $leaveApplication->load('user', 'leaveType', 'approvedByUser');
        return view('admin.leave.show', compact('leaveApplication'));
    }

    /**
     * Show the form to edit leave status.
     */
    public function edit(LeaveApplication $leaveApplication)
    {
        return view('admin.leave.edit', compact('leaveApplication'));
    }

    /**
     * Update leave status (admin override).
     */
    public function update(Request $request, LeaveApplication $leaveApplication)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'manager_comment' => 'nullable|string|max:500',
        ]);

        $leaveApplication->update([
            'status' => $validated['status'],
            'manager_comment' => $validated['manager_comment'] ?? $leaveApplication->manager_comment,
            'approved_by' => $validated['status'] !== 'pending' ? auth()->id() : $leaveApplication->approved_by,
            'approved_at' => $validated['status'] !== 'pending' ? now() : $leaveApplication->approved_at,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Leave status updated successfully.');
    }

    /**
     * Filter leave applications by various criteria.
     */
    public function filter(Request $request)
    {
        $query = LeaveApplication::with('user', 'leaveType');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->leave_type_id) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        if ($request->start_date) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(15);
        $users = User::where('role', 'employee')->get();
        $leaveTypes = LeaveType::all();

        return view('admin.dashboard', compact('applications', 'users', 'leaveTypes'));
    }

    /**
     * Export leave applications as CSV.
     */
    public function export(Request $request)
    {
        $query = LeaveApplication::with('user', 'leaveType');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->start_date) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        $applications = $query->get();

        $filename = 'leave_applications_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://memory', 'r+');

        fputcsv($handle, ['Employee', 'Leave Type', 'Start Date', 'End Date', 'Days', 'Reason', 'Status', 'Applied On']);

        foreach ($applications as $app) {
            fputcsv($handle, [
                $app->user->name,
                $app->leaveType->name,
                $app->start_date->format('Y-m-d'),
                $app->end_date->format('Y-m-d'),
                $app->days,
                $app->reason,
                ucfirst($app->status),
                $app->created_at->format('Y-m-d H:i:s'),
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
