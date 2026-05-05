<x-app-layout>
    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 class="page-title">{{ __('Review Leave Application') }}</h2>
            <span class="badge badge-info">
                <i class="bi bi-file-text"></i> 
                {{ ucfirst($leaveApplication->status) }}
            </span>
        </div>
    </x-slot>

    <div class="row">
        <!-- Application Details -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ __('Application Details') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase;">{{ __('Employee') }}</label>
                                <div style="font-size: 1.1rem; font-weight: 600; color: #333; display: flex; align-items: center; gap: 0.5rem;">
                                    <div style="width: 35px; height: 35px; background: linear-gradient(135deg, #009ef7 0%, #0064b0 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.85rem;">
                                        {{ substr($leaveApplication->user->name, 0, 1) }}
                                    </div>
                                    {{ $leaveApplication->user->name }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase;">{{ __('Leave Type') }}</label>
                                <div style="font-size: 1.1rem; font-weight: 600; color: #333;">
                                    <span class="badge badge-primary">
                                        <i class="bi bi-calendar-check"></i>
                                        {{ $leaveApplication->leaveType->name }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase;">{{ __('Start Date') }}</label>
                                <div style="font-size: 1rem; font-weight: 600; color: #333;">
                                    <i class="bi bi-calendar-event" style="color: #009ef7;"></i>
                                    {{ $leaveApplication->start_date->format('M d, Y (D)') }}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase;">{{ __('End Date') }}</label>
                                <div style="font-size: 1rem; font-weight: 600; color: #333;">
                                    <i class="bi bi-calendar-event" style="color: #009ef7;"></i>
                                    {{ $leaveApplication->end_date->format('M d, Y (D)') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase;">{{ __('Total Days') }}</label>
                                <div style="font-size: 1.5rem; font-weight: 700; color: #009ef7;">
                                    {{ abs($leaveApplication->end_date->diffInDays($leaveApplication->start_date)) + 1 }}
                                    <span style="font-size: 0.9rem; color: #666; font-weight: 500;">{{ __('days') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase;">{{ __('Reason') }}</label>
                                <div style="padding: 1rem; background-color: #f8f9fa; border-left: 4px solid #009ef7; border-radius: 0.35rem; color: #333;">
                                    {{ $leaveApplication->reason }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 0.85rem; font-weight: 700; color: #666; text-transform: uppercase;">{{ __('Applied On') }}</label>
                                <div style="font-size: 0.95rem; color: #666;">
                                    <i class="bi bi-clock-history" style="color: #50cd89;"></i>
                                    {{ $leaveApplication->created_at->format('M d, Y \a\t H:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Panel -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ __('Manager Actions') }}</h5>
                </div>
                <div class="card-body">
                    <!-- Approve Form -->
                    <form id="approveForm" action="{{ route('manager.approve', $leaveApplication) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label for="approve_comment" class="form-label">{{ __('Optional Comment') }}</label>
                            <textarea id="approve_comment" name="manager_comment" rows="4" class="form-control" placeholder="Add any approval notes..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100" onclick="approveLeave(event)">
                            <i class="bi bi-check-circle"></i> {{ __('Approve') }}
                        </button>
                    </form>

                    <!-- Reject Form -->
                    <form id="rejectForm" action="{{ route('manager.reject', $leaveApplication) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="mb-3">
                            <label for="reject_comment" class="form-label">{{ __('Rejection Reason (Required)') }}</label>
                            <textarea id="reject_comment" name="manager_comment" rows="4" class="form-control @error('manager_comment') is-invalid @enderror" placeholder="Please provide clear reason for rejection..."></textarea>
                            @error('manager_comment')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-danger w-100" onclick="rejectLeave(event)">
                            <i class="bi bi-x-circle"></i> {{ __('Reject') }}
                        </button>
                    </form>

                    <a href="{{ route('manager.dashboard') }}" class="btn btn-secondary w-100">
                        <i class="bi bi-arrow-left"></i> {{ __('Back to Dashboard') }}
                    </a>
                </div>
            </div>

            <!-- Leave Balance Info Card -->
            <div class="card mt-3">
                <div class="card-header bg-info">
                    <h5 class="card-title" style="color: white; margin: 0;">{{ __('Employee Info') }}</h5>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <small style="color: #666; font-weight: 500;">{{ __('Department') }}</small>
                        <div style="font-weight: 600;">{{ $leaveApplication->user->department ?? 'N/A' }}</div>
                    </div>
                    <div class="mb-2">
                        <small style="color: #666; font-weight: 500;">{{ __('Email') }}</small>
                        <div style="font-size: 0.9rem; color: #009ef7;">{{ $leaveApplication->user->email }}</div>
                    </div>
                    <div>
                        <small style="color: #666; font-weight: 500;">{{ __('Role') }}</small>
                        <div>
                            <span class="badge badge-success">
                                <i class="bi bi-person-check"></i>
                                {{ ucfirst($leaveApplication->user->role) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function approveLeave(event) {
            event.preventDefault();
            
            const comment = document.getElementById('approve_comment').value;
            const employeeName = '{{ $leaveApplication->user->name }}';
            
            Swal.fire({
                title: 'Approve Leave Application',
                html: `<div style="text-align: left;">
                    <p>Are you sure you want to <strong>approve</strong> this leave application?</p>
                    <p style="margin: 1rem 0; font-size: 0.9rem; color: #666;">
                        <strong>Employee:</strong> ${employeeName}<br>
                        <strong>Leave Dates:</strong> {{ $leaveApplication->start_date->format('M d, Y') }} - {{ $leaveApplication->end_date->format('M d, Y') }}
                    </p>
                </div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#50cd89',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-check-circle"></i> Yes, Approve',
                cancelButtonText: 'Cancel',
                html: `<div style="text-align: left;">
                    <p>Are you sure you want to <strong>approve</strong> this leave application?</p>
                    <p style="margin: 1rem 0; font-size: 0.9rem; color: #666;">
                        <strong>Employee:</strong> ${employeeName}<br>
                        <strong>Leave Dates:</strong> {{ $leaveApplication->start_date->format('M d, Y') }} - {{ $leaveApplication->end_date->format('M d, Y') }}
                    </p>
                </div>`,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('approveForm').submit();
                }
            });
        }

        function rejectLeave(event) {
            event.preventDefault();
            
            const comment = document.getElementById('reject_comment').value;
            
            if (!comment.trim()) {
                toastr.warning('Please provide a rejection reason before proceeding.');
                return;
            }
            
            const employeeName = '{{ $leaveApplication->user->name }}';
            
            Swal.fire({
                title: 'Reject Leave Application',
                html: `<div style="text-align: left;">
                    <p>Are you sure you want to <strong>reject</strong> this leave application?</p>
                    <p style="margin: 1rem 0; font-size: 0.9rem; color: #666;">
                        <strong>Employee:</strong> ${employeeName}<br>
                        <strong>Leave Dates:</strong> {{ $leaveApplication->start_date->format('M d, Y') }} - {{ $leaveApplication->end_date->format('M d, Y') }}
                    </p>
                    <div style="margin-top: 1rem; padding: 0.75rem; background-color: #fff3cd; border-left: 4px solid #ffc800; border-radius: 0.35rem;">
                        <strong style="color: #856404;">Reason:</strong><br>
                        <span style="color: #856404; font-size: 0.9rem;">${comment}</span>
                    </div>
                </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f1416c',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="bi bi-x-circle"></i> Yes, Reject',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('rejectForm').submit();
                }
            });
        }
    </script>
</x-app-layout>
