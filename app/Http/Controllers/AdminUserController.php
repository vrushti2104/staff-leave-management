<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * Display all users.
     */
    public function index()
    {
        $users = User::paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form to create a new user.
     */
    public function create()
    {
        $managers = User::where('role', 'manager')->get();
        return view('admin.users.create', compact('managers'));
    }

    /**
     * Store a new user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:employee,manager,admin',
            'department' => 'nullable|string|max:255',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        if ($validated['role'] === 'employee' && !$validated['manager_id']) {
            return redirect()->back()->withErrors(['manager_id' => 'An employee must be assigned to a manager.']);
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'department' => $validated['department'],
            'manager_id' => $validated['manager_id'] ?? null,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    /**
     * Show user details.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form to edit a user.
     */
    public function edit(User $user)
    {
        $managers = User::where('role', 'manager')->where('id', '!=', $user->id)->get();
        return view('admin.users.edit', compact('user', 'managers'));
    }

    /**
     * Update a user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:employee,manager,admin',
            'department' => 'nullable|string|max:255',
            'manager_id' => 'nullable|exists:users,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validated['role'] === 'employee' && !$validated['manager_id']) {
            return redirect()->back()->withErrors(['manager_id' => 'An employee must be assigned to a manager.']);
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'department' => $validated['department'],
            'manager_id' => $validated['manager_id'] ?? null,
        ];

        if ($validated['password']) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->withErrors(['cannot_delete' => 'You cannot delete your own account.']);
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Display all leave types.
     */
    public function leaveTypesIndex()
    {
        $leaveTypes = LeaveType::paginate(15);
        return view('admin.leave-types.index', compact('leaveTypes'));
    }

    /**
     * Show the form to create a new leave type.
     */
    public function leaveTypesCreate()
    {
        return view('admin.leave-types.create');
    }

    /**
     * Store a new leave type.
     */
    public function leaveTypesStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:leave_types|max:255',
            'description' => 'nullable|string',
            'entitlement_days' => 'required|integer|min:0',
        ]);

        LeaveType::create($validated);

        return redirect()->route('admin.leave-types.index')->with('success', 'Leave type created successfully.');
    }

    /**
     * Show the form to edit a leave type.
     */
    public function leaveTypesEdit(LeaveType $leaveType)
    {
        return view('admin.leave-types.edit', compact('leaveType'));
    }

    /**
     * Update a leave type.
     */
    public function leaveTypesUpdate(Request $request, LeaveType $leaveType)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:leave_types,name,' . $leaveType->id . '|max:255',
            'description' => 'nullable|string',
            'entitlement_days' => 'required|integer|min:0',
        ]);

        $leaveType->update($validated);

        return redirect()->route('admin.leave-types.index')->with('success', 'Leave type updated successfully.');
    }

    /**
     * Delete a leave type.
     */
    public function leaveTypesDestroy(LeaveType $leaveType)
    {
        if ($leaveType->leaveApplications()->exists()) {
            return redirect()->back()->withErrors(['in_use' => 'Cannot delete a leave type that has applications.']);
        }

        $leaveType->delete();
        return redirect()->route('admin.leave-types.index')->with('success', 'Leave type deleted successfully.');
    }

    /**
     * Assign employee to manager.
     */
    public function assignEmployee(Request $request, User $user)
    {
        if ($user->role !== 'employee') {
            return redirect()->back()->withErrors(['invalid_role' => 'Only employees can be assigned to managers.']);
        }

        $validated = $request->validate([
            'manager_id' => 'required|exists:users,id',
        ]);

        $manager = User::find($validated['manager_id']);
        if ($manager->role !== 'manager') {
            return redirect()->back()->withErrors(['invalid_manager' => 'The selected user is not a manager.']);
        }

        $user->update(['manager_id' => $validated['manager_id']]);

        return redirect()->back()->with('success', 'Employee assigned to manager successfully.');
    }
}
