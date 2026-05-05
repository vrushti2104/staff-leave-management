<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <p class="text-sm font-medium text-gray-600">Pending Applications</p>
                        <p class="text-3xl font-bold">{{ $stats['pending'] }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <p class="text-sm font-medium text-gray-600">Approved</p>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['approved'] }}</p>
                    </div>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-900">
                        <p class="text-sm font-medium text-gray-600">Rejected</p>
                        <p class="text-3xl font-bold text-red-600">{{ $stats['rejected'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Year-to-Date Summary -->
            @if ($yearSummary['total_entitlement'] > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Leave Balance Summary - {{ now()->year }}</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Entitlement</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $yearSummary['total_entitlement'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Used Days</p>
                            <p class="text-2xl font-bold text-red-600">{{ $yearSummary['total_used'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Pending Days</p>
                            <p class="text-2xl font-bold text-yellow-600">{{ $yearSummary['total_pending'] }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Remaining Days</p>
                            <p class="text-2xl font-bold @if($yearSummary['total_remaining'] <= 0) text-red-600 @elseif($yearSummary['total_remaining'] <= 3) text-yellow-600 @else text-green-600 @endif">
                                {{ $yearSummary['total_remaining'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Leave Type Balances -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Breakdown by Leave Type</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($leaveBalances as $balance)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 mb-2">{{ $balance->leaveType->name }}</h4>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Entitlement:</span>
                                        <span class="font-medium">{{ $balance->entitlement_days }} days</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Used:</span>
                                        <span class="font-medium text-red-600">{{ $balance->used_days }} days</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Pending:</span>
                                        <span class="font-medium text-yellow-600">{{ $balance->pending_days }} days</span>
                                    </div>
                                    <div class="flex justify-between border-t pt-2">
                                        <span class="text-gray-600">Remaining:</span>
                                        <span class="font-bold @if($balance->remaining_days <= 0) text-red-600 @elseif($balance->remaining_days <= 3) text-yellow-600 @else text-green-600 @endif">
                                            {{ $balance->remaining_days }} days
                                        </span>
                                    </div>
                                    <!-- Progress Bar -->
                                    <div class="mt-2">
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $balance->usage_percentage }}%"></div>
                                        </div>
                                        <p class="text-xs text-gray-500 mt-1">{{ $balance->usage_percentage }}% used</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="mb-6 flex gap-2">
                <a href="{{ route('employee.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    {{ __('Apply for Leave') }}
                </a>
            </div>

            <!-- Leave Applications Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">{{ __('My Leave Applications') }}</h3>
                    
                    @if ($leaveApplications->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leave Type</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($leaveApplications as $leave)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $leave->leaveType->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $leave->start_date->format('M d, Y') }} - {{ $leave->end_date->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ abs($leave->end_date->diffInDays($leave->start_date)) + 1 }} days
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                    @if ($leave->status === 'pending') bg-yellow-100 text-yellow-800
                                                    @elseif ($leave->status === 'approved') bg-green-100 text-green-800
                                                    @else bg-red-100 text-red-800
                                                    @endif">
                                                    {{ ucfirst($leave->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('employee.show', $leave) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                                @if ($leave->canBeCancelled())
                                                    <form action="{{ route('employee.cancel', $leave) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 ml-2" onclick="return confirm('Are you sure?')">
                                                            Cancel
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        {{ $leaveApplications->links() }}
                    @else
                        <p class="text-gray-500">{{ __('No leave applications yet.') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
