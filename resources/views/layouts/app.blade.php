<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Staff Leave Management') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
        
        <!-- Toastr CSS -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
        
        <!-- SweetAlert2 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

        <!-- Custom Enhanced Metronic Theme CSS -->
        <style>
            :root {
                --bs-primary: #009ef7;
                --bs-secondary: #50cd89;
                --bs-danger: #f1416c;
                --bs-warning: #ffc800;
                --bs-info: #3fda9f;
                --bs-light: #f8f9fa;
                --bs-dark: #1b202c;
                --primary-gradient: linear-gradient(135deg, #009ef7 0%, #0064b0 100%);
                --secondary-gradient: linear-gradient(135deg, #50cd89 0%, #2e8b57 100%);
                --danger-gradient: linear-gradient(135deg, #f1416c 0%, #c72c48 100%);
                --info-gradient: linear-gradient(135deg, #3fda9f 0%, #2db88f 100%);
            }

            * {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            html, body {
                height: 100%;
                background-color: #f5f7fa;
                color: #3f4254;
            }

            .page-wrapper {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
            }

            /* Enhanced Sidebar */
            .sidebar {
                background: linear-gradient(180deg, #1b202c 0%, #242a3a 50%, #1b202c 100%);
                min-height: 100vh;
                box-shadow: 2px 0 8px rgba(0, 0, 0, 0.15);
                position: fixed;
                width: 250px;
                left: 0;
                top: 0;
                overflow-y: auto;
            }

            .sidebar .nav-link {
                color: rgba(255, 255, 255, 0.7);
                transition: all 0.3s ease;
                padding: 0.75rem 1.5rem;
                border-left: 3px solid transparent;
                margin: 0.25rem 0;
            }

            .sidebar .nav-link:hover {
                color: #fff;
                background-color: rgba(0, 158, 247, 0.15);
                border-left-color: #009ef7;
                padding-left: 1.35rem;
            }

            .sidebar .nav-link.active {
                color: #fff;
                background: linear-gradient(90deg, rgba(0, 158, 247, 0.2) 0%, transparent 100%);
                border-left-color: #009ef7;
                font-weight: 600;
                padding-left: 1.35rem;
            }

            /* Enhanced Navigation Bar */
            .navbar-top {
                background: #fff;
                border-bottom: 1px solid #e5e7eb;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                padding: 1rem 2rem;
            }

            .navbar-brand {
                font-weight: 700;
                font-size: 1.25rem;
                background: var(--primary-gradient);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                letter-spacing: 0.5px;
            }

            /* Enhanced Cards */
            .card {
                border: 0;
                box-shadow: 0 0 2rem 0 rgba(69, 90, 100, 0.12);
                border-radius: 0.55rem;
                transition: all 0.3s ease;
            }

            .card:hover {
                box-shadow: 0 0 3rem 0 rgba(69, 90, 100, 0.2);
            }

            .card-header {
                background: linear-gradient(135deg, #f5f7fa 0%, #eef2f8 100%);
                border-bottom: 2px solid #e5e7eb;
                border-radius: 0.55rem 0.55rem 0 0;
                font-weight: 600;
                color: #3f4254;
            }

            /* Enhanced Buttons */
            .btn {
                border-radius: 0.35rem;
                font-weight: 600;
                padding: 0.55rem 1.25rem;
                transition: all 0.2s ease;
                text-transform: uppercase;
                font-size: 0.85rem;
                letter-spacing: 0.5px;
            }

            .btn-primary {
                background: var(--primary-gradient);
                border: 0;
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 16px rgba(0, 158, 247, 0.3);
            }

            .btn-success {
                background: var(--secondary-gradient);
                border: 0;
            }

            .btn-success:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 16px rgba(80, 205, 137, 0.3);
            }

            .btn-danger {
                background: var(--danger-gradient);
                border: 0;
            }

            .btn-danger:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 16px rgba(241, 65, 108, 0.3);
            }

            .btn-sm {
                padding: 0.35rem 0.75rem;
                font-size: 0.75rem;
            }

            /* Enhanced Badges */
            .badge {
                padding: 0.5rem 0.875rem;
                font-size: 0.75rem;
                font-weight: 700;
                border-radius: 0.25rem;
                text-transform: uppercase;
                letter-spacing: 0.3px;
            }

            .badge-primary {
                background: var(--primary-gradient);
                color: white;
            }

            .badge-success {
                background: var(--secondary-gradient);
                color: white;
            }

            .badge-danger {
                background: var(--danger-gradient);
                color: white;
            }

            .badge-warning {
                background: linear-gradient(135deg, #ffc800 0%, #ffb300 100%);
                color: #000;
            }

            .badge-info {
                background: var(--info-gradient);
                color: white;
            }

            /* Enhanced Alerts */
            .alert {
                border: 0;
                border-radius: 0.55rem;
                border-left: 4px solid;
                padding: 1rem 1.5rem;
                animation: slideIn 0.3s ease;
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .alert-success {
                background-color: #f0fdf4;
                border-left-color: #50cd89;
                color: #15803d;
            }

            .alert-danger {
                background-color: #fef2f2;
                border-left-color: #f1416c;
                color: #991b1b;
            }

            .alert-warning {
                background-color: #fffbeb;
                border-left-color: #ffc800;
                color: #92400e;
            }

            .alert-info {
                background-color: #f0f9ff;
                border-left-color: #009ef7;
                color: #0c2d79;
            }

            /* Enhanced Tables */
            .table {
                border-collapse: separate;
                border-spacing: 0;
            }

            .table thead th {
                background: linear-gradient(90deg, #f5f7fa 0%, #eef2f8 100%);
                border: 1px solid #e5e7eb;
                color: #3f4254;
                font-weight: 700;
                text-transform: uppercase;
                font-size: 0.8rem;
                letter-spacing: 0.5px;
                padding: 1rem;
            }

            .table tbody td {
                border: 1px solid #f1f1f1;
                padding: 1rem;
                vertical-align: middle;
            }

            .table tbody tr {
                transition: background-color 0.2s ease;
            }

            .table tbody tr:hover {
                background-color: #f8f9fa;
            }

            /* Stat Cards */
            .stat-card {
                background: var(--primary-gradient);
                color: white;
                border-radius: 0.55rem;
                padding: 2rem;
                box-shadow: 0 8px 16px rgba(0, 158, 247, 0.25);
                transition: all 0.3s ease;
                border: 0;
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 24px rgba(0, 158, 247, 0.35);
            }

            .stat-card.secondary {
                background: var(--secondary-gradient);
                box-shadow: 0 8px 16px rgba(80, 205, 137, 0.25);
            }

            .stat-card.secondary:hover {
                box-shadow: 0 12px 24px rgba(80, 205, 137, 0.35);
            }

            .stat-card.danger {
                background: var(--danger-gradient);
                box-shadow: 0 8px 16px rgba(241, 65, 108, 0.25);
            }

            .stat-card.danger:hover {
                box-shadow: 0 12px 24px rgba(241, 65, 108, 0.35);
            }

            .stat-card.info {
                background: var(--info-gradient);
                box-shadow: 0 8px 16px rgba(63, 218, 159, 0.25);
            }

            .stat-card.info:hover {
                box-shadow: 0 12px 24px rgba(63, 218, 159, 0.35);
            }

            .stat-card-title {
                font-size: 0.875rem;
                font-weight: 500;
                opacity: 0.9;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                margin-bottom: 0.5rem;
            }

            .stat-card-value {
                font-size: 2rem;
                font-weight: 700;
            }

            .stat-card-footer {
                font-size: 0.8rem;
                margin-top: 1rem;
                opacity: 0.8;
            }

            /* Impersonate Banner */
            .impersonate-banner {
                background: linear-gradient(90deg, #ffc800 0%, #ffb300 100%);
                color: #000;
                padding: 1rem;
                text-align: center;
                font-weight: 600;
                box-shadow: 0 4px 12px rgba(255, 200, 0, 0.3);
                animation: pulse 2s infinite;
            }

            @keyframes pulse {
                0%, 100% {
                    box-shadow: 0 4px 12px rgba(255, 200, 0, 0.3);
                }
                50% {
                    box-shadow: 0 4px 20px rgba(255, 200, 0, 0.5);
                }
            }

            .impersonate-banner i {
                margin-right: 0.5rem;
            }

            /* Page Header */
            .page-header {
                padding: 2rem 0;
            }

            .page-title {
                font-size: 1.75rem;
                font-weight: 700;
                color: #1b202c;
                letter-spacing: -0.5px;
            }

            .page-body {
                padding: 2rem 0;
                flex: 1;
            }

            .header-spacer {
                height: 70px;
            }

            .sidebar-nav {
                padding: 1.5rem 0;
            }

            .sidebar-logo {
                padding: 1.5rem;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                text-align: center;
            }

            .sidebar-logo img {
                max-width: 100%;
                height: auto;
            }

            /* Form Enhancements */
            .form-control, .form-select {
                border: 1px solid #d9d9d9;
                border-radius: 0.35rem;
                padding: 0.625rem 0.875rem;
                font-size: 0.95rem;
                transition: all 0.2s ease;
            }

            .form-control:focus, .form-select:focus {
                border-color: #009ef7;
                box-shadow: 0 0 0 0.2rem rgba(0, 158, 247, 0.25);
            }

            /* Modal Enhancements */
            .modal-content {
                border: 0;
                border-radius: 0.55rem;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.16);
            }

            .modal-header {
                background: var(--primary-gradient);
                color: white;
                border: 0;
                border-radius: 0.55rem 0.55rem 0 0;
            }

            .modal-header .btn-close {
                filter: brightness(0) invert(1);
            }

            /* Pagination Enhancements */
            .pagination {
                gap: 0.25rem;
            }

            .page-link {
                color: #009ef7;
                border-radius: 0.35rem;
                border: 1px solid #e5e7eb;
                padding: 0.5rem 0.75rem;
                transition: all 0.2s ease;
            }

            .page-link:hover {
                background-color: #009ef7;
                color: white;
                border-color: #009ef7;
            }

            .page-item.active .page-link {
                background-color: #009ef7;
                border-color: #009ef7;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .sidebar {
                    width: 100%;
                    position: relative;
                }

                .page-title {
                    font-size: 1.25rem;
                }

                .stat-card {
                    padding: 1.5rem;
                }

                .stat-card-value {
                    font-size: 1.5rem;
                }
            }
        </style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <!-- Impersonation Banner -->
        @if(session()->has('is_impersonating'))
            <div class="impersonate-banner">
                <i class="bi bi-mask"></i> 
                You are currently impersonating <strong>{{ auth()->user()->name }}</strong>
                <form action="{{ route('impersonate.stop') }}" method="POST" style="display: inline; margin-left: 1rem;">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-dark">Stop Impersonation</button>
                </form>
            </div>
        @endif

        <div class="container-xxl">
            <div class="page-wrapper">
                <!-- Header -->
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <div class="container-xxl">
                        <div class="page-header d-print-none">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h2 class="page-title">
                                        {{ $header }}
                                    </h2>
                                </div>
                            </div>
                        </div>
                    </div>
                @endisset

                <!-- Page Content -->
                <div class="page-body">
                    <div class="container-xxl">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS Bundle -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- jQuery (required for Toastr) -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        <!-- Toastr JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        
        <!-- SweetAlert2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>

        <!-- Toastr Configuration -->
        <script>
            toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": false,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            // Display flash messages
            @if(session('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if(session('error'))
                toastr.error("{{ session('error') }}");
            @endif

            @if(session('warning'))
                toastr.warning("{{ session('warning') }}");
            @endif

            @if(session('info'))
                toastr.info("{{ session('info') }}");
            @endif

            // Display validation errors
            @if($errors->any())
                @foreach($errors->all() as $error)
                    toastr.error("{{ $error }}");
                @endforeach
            @endif
        </script>

        <!-- Confirmation Dialogs with SweetAlert2 -->
        <script>
            // Auto-confirm delete actions
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('confirm-delete')) {
                    e.preventDefault();
                    const message = e.target.getAttribute('data-message') || 'Are you sure you want to delete this item?';
                    
                    Swal.fire({
                        title: 'Confirm Delete',
                        text: message,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f1416c',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, delete it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (e.target.form) {
                                e.target.form.submit();
                            }
                        }
                    });
                }
            });

            // Auto-confirm cancel actions
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('confirm-cancel')) {
                    e.preventDefault();
                    const message = e.target.getAttribute('data-message') || 'Are you sure you want to cancel?';
                    
                    Swal.fire({
                        title: 'Confirm Cancellation',
                        text: message,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#009ef7',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, cancel it!',
                        cancelButtonText: 'No, keep it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            if (e.target.form) {
                                e.target.form.submit();
                            }
                        }
                    });
                }
            });

            // Logout confirmation function
            function confirmLogout(event) {
                event.preventDefault();
                
                Swal.fire({
                    title: 'Confirm Logout',
                    html: `<div style="text-align: left;">
                        <p>Are you sure you want to <strong>log out</strong> from the system?</p>
                        <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                            <i class="bi bi-info-circle"></i>
                            You will need to log in again to access the application.
                        </p>
                    </div>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#f1416c',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-door-left"></i> Yes, Log Out',
                    cancelButtonText: 'Cancel',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'btn btn-danger me-2',
                        cancelButton: 'btn btn-secondary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show a loading toast
                        toastr.info('Logging out...', 'Goodbye!', {
                            timeOut: 1500,
                            closeButton: false,
                            onHidden: function() {
                                // Submit the logout form
                                document.getElementById('logoutForm').submit();
                            }
                        });
                    }
                });
            }
        </script>
    </body>
</html>
