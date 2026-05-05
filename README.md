# Staff Leave Management System

A comprehensive Laravel-based staff leave management system designed for mid-sized organizations. This system allows employees to apply for leave, managers to approve or reject requests, and administrators to manage the entire system.

## Features

### Role-Based Access Control (RBAC)
- **Employee**: Apply for leave, view own applications, cancel pending requests
- **Manager**: Review pending leave requests from assigned employees, approve/reject with comments
- **Admin**: Full CRUD operations, manage users and leave types, global leave overview, CSV export

### Core Functionality

#### Employee Features
- Register and login with secure authentication
- Apply for leave with type, dates, and reason
- View all personal leave applications with status
- Filter leave applications by status and type
- Cancel pending leave applications
- View manager comments on rejected applications

#### Manager Features
- Dashboard showing pending applications from assigned employees
- Review leave applications with detailed information
- Approve or reject leave requests with optional comments
- View history of processed applications
- Filter applications by employee and status

#### Admin Features
- **User Management**
  - Create, read, update, and delete users
  - Assign employees to managers
  - Manage user roles and departments
  
- **Leave Type Management**
  - Create and configure leave types
  - Set entitlement days per leave type
  - Edit or delete leave types
  
- **Leave Application Management**
  - View all leave applications across the organization
  - Override leave status if needed
  - Add admin comments
  - Filter by status, department, and date range
  - Export leave applications as CSV
  
### Business Logic
- **Date Validation**: Start date cannot be in the past, end date must be after start date
- **Overlap Prevention**: Prevents employees from having overlapping approved leave
- **Status Workflow**: Pending → Approved/Rejected (only admins can change status)
- **Lock After Processing**: Approved/rejected leaves cannot be edited by employees
- **Secure Assignments**: Employees must be assigned to a manager

## Tech Stack

- **Backend**: Laravel 12
- **Database**: MySQL/SQLite
- **Frontend**: Blade templates with Tailwind CSS
- **Authentication**: Laravel built-in authentication
- **Testing**: PHPUnit

## Installation & Setup

### Prerequisites
- PHP 8.2+ with extensions (PDO, OpenSSL, GD, etc.)
- Composer
- MySQL 5.7+ or SQLite
- Node.js and npm (for asset compilation)

### Quick Start

1. **Clone and Install**
```bash
git clone <repository-url>
cd staff-leave-management
composer install
npm install
```

2. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Configure Database**
Edit `.env` file for your database:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=leave_management
DB_USERNAME=root
DB_PASSWORD=
```

4. **Run Migrations and Seeders**
```bash
php artisan migrate --seed
```

This will create all necessary tables and seed test data.

5. **Start Development Server**
```bash
php artisan serve
npm run dev  # In another terminal for asset compilation
```

The application will be available at `http://localhost:8000`

## Test Credentials

After running the seeder, you can login with:

### Admin
- **Email**: `admin@example.com`
- **Password**: `password123`

### Manager
- **Email**: `jane.manager@example.com` (HR Manager)
- **Email**: `john.manager@example.com` (Operations Manager)
- **Password**: `password123` (for both)

### Employee
- **Email**: `alice@example.com`
- **Email**: `bob@example.com`
- **Email**: `charlie@example.com`
- **Password**: `password123` (for all)

## Project Structure

```
staff-leave-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── EmployeeLeaveController.php
│   │   │   ├── ManagerLeaveController.php
│   │   │   ├── AdminLeaveController.php
│   │   │   └── AdminUserController.php
│   │   ├── Middleware/
│   │   │   └── EnsureUserHasRole.php
│   │   └── Requests/
│   ├── Models/
│   │   ├── User.php
│   │   ├── LeaveApplication.php
│   │   └── LeaveType.php
│   └── Providers/
├── resources/
│   └── views/
│       ├── employee/
│       │   ├── dashboard.blade.php
│       │   ├── create.blade.php
│       │   └── show.blade.php
│       ├── manager/
│       │   ├── dashboard.blade.php
│       │   ├── show.blade.php
│       │   └── history.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── leave/
│       │   ├── users/
│       │   └── leave-types/
│       ├── layouts/
│       └── auth/
├── database/
│   ├── migrations/
│   │   ├── 2025_04_01_000000_add_role_to_users_table.php
│   │   ├── 2025_04_01_000001_create_leave_types_table.php
│   │   └── 2025_04_01_000002_create_leave_applications_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── routes/
│   ├── web.php
│   └── auth.php
└── README.md
```

## Database Schema

### Users Table
- id (Primary Key)
- name
- email (Unique)
- password (Hashed)
- role (enum: 'employee', 'manager', 'admin')
- manager_id (Foreign Key - for employees)
- department
- timestamps

### Leave Types Table
- id (Primary Key)
- name (Unique)
- description
- entitlement_days
- timestamps

### Leave Applications Table
- id (Primary Key)
- user_id (Foreign Key - who applied)
- leave_type_id (Foreign Key)
- start_date
- end_date
- reason
- status (enum: 'pending', 'approved', 'rejected')
- manager_comment
- approved_by (Foreign Key - who approved)
- approved_at
- timestamps

## Validation Rules

### Leave Application Submission
- Start date must be today or later
- End date must be after or equal to start date
- Leave type must exist in the system
- Reason must be 10-500 characters
- No overlapping approved leaves for same employee

### User Management
- Email must be unique
- Password must be at least 8 characters
- Employee must be assigned to a manager
- Role must be valid (employee, manager, admin)

## Bonus Features Implemented

- ✅ Email notification preparation (log driver ready for Mailtrap)
- ✅ Leave balance tracking (days used calculation)
- ✅ CSV export functionality for leave reports
- ✅ API-ready route structure for future mobile app integration
- ✅ Comprehensive validation and error handling

## Security Features

- All passwords are hashed using bcrypt
- Role-based middleware prevents unauthorized access
- CSRF protection on all POST/PATCH/DELETE requests
- SQL injection prevented through Laravel's query builder
- XSS protection through Blade template escaping
- Session management with database storage
- HTTP 403 errors for unauthorized access (not redirect loops)

## Common Tasks

### Adding a New Leave Type
1. Login as Admin
2. Go to "Manage Leave Types"
3. Click "Add New Leave Type"
4. Fill in name, entitlement days, and description
5. Click "Create"

### Creating a New User
1. Login as Admin
2. Go to "Manage Users"
3. Click "Add New User"
4. Fill in details and select role
5. If role is Employee, assign to a manager
6. Click "Create User"

### Approving/Rejecting Leave Applications
1. Login as Manager
2. View pending applications from your dashboard
3. Click "Review" on the application
4. Add optional comment for approval or required comment for rejection
5. Click "Approve" or "Reject"

### Exporting Leave Reports
1. Login as Admin
2. Go to Admin Dashboard
3. Click "Export as CSV" in the Reports section
4. File will download with all leave applications

## Troubleshooting

### Migrations Not Running
```bash
php artisan migrate:refresh --seed
```

### Permission Denied on Storage
```bash
chmod -R 775 storage bootstrap/cache
```

### Views Not Compiling
```bash
npm run build
php artisan view:clear
```

### Database Connection Error
- Check `.env` file database credentials
- Ensure database exists
- Run `php artisan migrate`

## Performance Considerations

- Leave application queries use pagination (10-15 items per page)
- Indexes added on frequently searched columns (user_id, status, dates)
- N+1 queries prevented through eager loading with `with()`
- Database connections pooled for optimal resource usage

## Future Enhancements

- Email notifications for leave status changes
- Leave entitlement auto-calculation per year
- Recurring leave patterns
- Leave team calendar view
- Mobile app integration (API endpoints ready)
- Advanced reporting and analytics
- Automated reminders for pending approvals

## Architecture Decisions

1. **Role-Based Middleware**: Used Laravel's middleware system for clean role checks
2. **Soft Deletes Not Used**: Hard deletes prevent data inconsistencies with leave history
3. **Database Sessions**: Chosen for team environments with load balancers
4. **Blade Templates**: Kept simple and readable without complex JS frameworks
5. **CSV over PDF**: Chosen for flexibility and compatibility with spreadsheet tools

## License

This project is licensed under the MIT License.

---

**Built with** ❤️ using Laravel 12
