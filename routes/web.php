<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeLeaveController;
use App\Http\Controllers\ManagerLeaveController;
use App\Http\Controllers\AdminLeaveController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ImpersonationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Redirect to appropriate dashboard based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'manager') {
        return redirect()->route('manager.dashboard');
    } else {
        return redirect()->route('employee.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Employee Routes
Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeLeaveController::class, 'dashboard'])->name('dashboard');
    Route::get('/leaves/create', [EmployeeLeaveController::class, 'create'])->name('create');
    Route::get('/leaves/filter', [EmployeeLeaveController::class, 'filter'])->name('filter');
    Route::post('/leaves', [EmployeeLeaveController::class, 'store'])->name('store');
    Route::get('/leaves/{leaveApplication}', [EmployeeLeaveController::class, 'show'])->name('show');
    Route::delete('/leaves/{leaveApplication}', [EmployeeLeaveController::class, 'cancel'])->name('cancel');
});

// Manager Routes
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerLeaveController::class, 'dashboard'])->name('dashboard');
    Route::get('/history', [ManagerLeaveController::class, 'history'])->name('history');
    Route::get('/leaves/{leaveApplication}', [ManagerLeaveController::class, 'show'])->name('show');
    Route::post('/leaves/{leaveApplication}/approve', [ManagerLeaveController::class, 'approve'])->name('approve');
    Route::post('/leaves/{leaveApplication}/reject', [ManagerLeaveController::class, 'reject'])->name('reject');
    Route::get('/filter', [ManagerLeaveController::class, 'filter'])->name('filter');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Leave Management
    Route::get('/dashboard', [AdminLeaveController::class, 'dashboard'])->name('dashboard');
    Route::get('/leaves/filter', [AdminLeaveController::class, 'filter'])->name('leave.filter');
    Route::get('/leaves/export', [AdminLeaveController::class, 'export'])->name('leave.export');
    Route::get('/leaves/{leaveApplication}', [AdminLeaveController::class, 'show'])->name('leave.show');
    Route::get('/leaves/{leaveApplication}/edit', [AdminLeaveController::class, 'edit'])->name('leave.edit');
    Route::patch('/leaves/{leaveApplication}', [AdminLeaveController::class, 'update'])->name('leave.update');

    // User Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{user}/assign-manager', [AdminUserController::class, 'assignEmployee'])->name('users.assign');

    // Leave Type Management
    Route::get('/leave-types', [AdminUserController::class, 'leaveTypesIndex'])->name('leave-types.index');
    Route::get('/leave-types/create', [AdminUserController::class, 'leaveTypesCreate'])->name('leave-types.create');
    Route::post('/leave-types', [AdminUserController::class, 'leaveTypesStore'])->name('leave-types.store');
    Route::get('/leave-types/{leaveType}/edit', [AdminUserController::class, 'leaveTypesEdit'])->name('leave-types.edit');
    Route::patch('/leave-types/{leaveType}', [AdminUserController::class, 'leaveTypesUpdate'])->name('leave-types.update');
    Route::delete('/leave-types/{leaveType}', [AdminUserController::class, 'leaveTypesDestroy'])->name('leave-types.destroy');
});

// Impersonation Routes (Admin only)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/impersonate/{userId}', [ImpersonationController::class, 'start'])->name('impersonate.start');
});
    Route::post('/impersonate/stop', [ImpersonationController::class, 'stop'])->name('impersonate.stop')->middleware('auth');

require __DIR__.'/auth.php';

