<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="page-title">{{ __('Manage Users') }}</h2>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> {{ __('Add New User') }}
            </a>
        </div>
    </x-slot>

    <div class="card">
        <div class="card-body p-6">
            @if ($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">
                                    <i class="bi bi-person-circle"></i>
                                </th>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Role') }}</th>
                                <th>{{ __('Department') }}</th>
                                <th>{{ __('Manager') }}</th>
                                <th class="text-center">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="text-center">
                                        <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #009ef7 0%, #0064b0 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; margin: 0 auto;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    </td>
                                    <td>
                                        <b>{{ $user->name }}</b>
                                    </td>
                                    <td>
                                        <code style="font-size: 0.85rem;">{{ $user->email }}</code>
                                    </td>
                                    <td>
                                        <span class="badge 
                                            @if ($user->role === 'admin') badge-danger
                                            @elseif ($user->role === 'manager') badge-primary
                                            @else badge-success
                                            @endif">
                                            <i class="bi 
                                                @if ($user->role === 'admin') bi-shield-check
                                                @elseif ($user->role === 'manager') bi-briefcase
                                                @else bi-person-check
                                                @endif"></i>
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span style="color: #666;">
                                            {{ $user->department ?? '<em>N/A</em>' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($user->manager)
                                            <span style="color: #666;">{{ $user->manager->name }}</span>
                                        @else
                                            <span style="color: #999;"><em>-</em></span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary" title="Edit">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            @if ($user->id !== auth()->id())
                                                <a href="{{ route('impersonate.start', $user->id) }}" class="btn btn-sm btn-info" title="Impersonate this user" onclick="return confirm('Impersonate {{ $user->name }}?')">
                                                    <i class="bi bi-mask"></i> Impersonate
                                                </a>
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger confirm-delete" data-message="Are you sure you want to delete {{ $user->name }}?">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </form>
                                            @else
                                                <span class="btn btn-sm btn-secondary" disabled title="Cannot delete yourself">
                                                    <i class="bi bi-check-circle"></i> (You)
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div style="margin-top: 2rem; display: flex; justify-content: center;">
                    {{ $users->links() }}
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> {{ __('No users found yet.') }}
                    <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary mt-2">
                        {{ __('Create the first user') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
