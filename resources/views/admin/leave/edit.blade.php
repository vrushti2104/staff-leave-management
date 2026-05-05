<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Leave Application') }}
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.leave.update', $leaveApplication) }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="mb-6 p-4 bg-gray-50 rounded">
                            <h3 class="font-semibold mb-4">{{ __('Application Information') }}</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">{{ __('Employee') }}</p>
                                    <p class="text-lg">{{ $leaveApplication->user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">{{ __('Leave Type') }}</p>
                                    <p class="text-lg">{{ $leaveApplication->leaveType->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">{{ __('From') }}</p>
                                    <p class="text-lg">{{ $leaveApplication->start_date->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600">{{ __('To') }}</p>
                                    <p class="text-lg">{{ $leaveApplication->end_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="status" class="block text-sm font-medium text-gray-700">{{ __('Status') }}</label>
                            <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="pending" @selected($leaveApplication->status === 'pending')>{{ __('Pending') }}</option>
                                <option value="approved" @selected($leaveApplication->status === 'approved')>{{ __('Approved') }}</option>
                                <option value="rejected" @selected($leaveApplication->status === 'rejected')>{{ __('Rejected') }}</option>
                            </select>
                            @error('status')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="manager_comment" class="block text-sm font-medium text-gray-700">{{ __('Comment') }}</label>
                            <textarea id="manager_comment" name="manager_comment" rows="4" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $leaveApplication->manager_comment }}</textarea>
                            @error('manager_comment')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex gap-4">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Update') }}
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                {{ __('Cancel') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
