<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Application Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ __('Leave Type') }}</p>
                            <p class="text-lg font-semibold">{{ $leaveApplication->leaveType->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ __('Status') }}</p>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                @if ($leaveApplication->status === 'pending') bg-yellow-100 text-yellow-800
                                @elseif ($leaveApplication->status === 'approved') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($leaveApplication->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ __('Start Date') }}</p>
                            <p class="text-lg">{{ $leaveApplication->start_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">{{ __('End Date') }}</p>
                            <p class="text-lg">{{ $leaveApplication->end_date->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <p class="text-sm font-medium text-gray-600">{{ __('Duration') }}</p>
                        <p class="text-lg">{{ abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1 }} days</p>
                    </div>

                    <div class="mb-6">
                        <p class="text-sm font-medium text-gray-600">{{ __('Reason') }}</p>
                        <p class="text-lg">{{ $leaveApplication->reason }}</p>
                    </div>

                    @if ($leaveApplication->manager_comment)
                        <div class="mb-6 p-4 bg-gray-50 rounded">
                            <p class="text-sm font-medium text-gray-600">{{ __('Manager Comment') }}</p>
                            <p class="text-lg">{{ $leaveApplication->manager_comment }}</p>
                        </div>
                    @endif

                    <div class="flex gap-4">
                        @if ($leaveApplication->canBeCancelled())
                            <form action="{{ route('employee.cancel', $leaveApplication) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded confirm-cancel" data-message="This action cannot be undone. Your leave application will be cancelled and the days will be restored to your balance.">
                                    {{ __('Cancel Application') }}
                                </button>
                            </form>
                        @endif
                        <a href="{{ route('employee.dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            {{ __('Back') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
