<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ImpersonationController extends Controller
{
    /**
     * Start impersonating a user.
     */
    public function start($userId)
    {
        // Only admin can impersonate
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Only admins can impersonate users.');
        }

        // Cannot impersonate non-existent user
        $user = User::findOrFail($userId);

        // Log the impersonation
        Log::info('Admin impersonation started', [
            'admin_id' => auth()->id(),
            'admin_name' => auth()->user()->name,
            'impersonated_user_id' => $userId,
            'impersonated_user_name' => $user->name,
            'timestamp' => now(),
        ]);

        // Store original admin ID and user to impersonate
        session()->put('admin_id', auth()->id());
        session()->put('impersonate_id', $userId);
        session()->put('is_impersonating', true);

        // Login as the target user
        auth()->loginUsingId($userId);

        return redirect('/dashboard')->with('success', "Impersonating {$user->name}");
    }

    /**
     * Stop impersonating a user.
     */
    public function stop()
    {
        if (!session()->has('admin_id')) {
            return redirect('/dashboard');
        }

        $adminId = session()->get('admin_id');
        $impersonatedUserId = session()->get('impersonate_id');

        // Log the impersonation stop
        Log::info('Admin impersonation stopped', [
            'admin_id' => $adminId,
            'impersonated_user_id' => $impersonatedUserId,
            'timestamp' => now(),
        ]);

        // Clear impersonation session
        session()->forget(['admin_id', 'impersonate_id', 'is_impersonating']);

        // Login back as the original admin
        auth()->loginUsingId($adminId);

        return redirect('/dashboard')->with('success', 'Stopped impersonating user');
    }
}
