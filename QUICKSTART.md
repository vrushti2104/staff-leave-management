# Quick Start Guide - Staff Leave Management System

## Installation & Setup

### 1. Prerequisites
```bash
php >= 8.1
mysql >= 5.7
composer
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database
Update `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=staff_leave
DB_USERNAME=root
DB_PASSWORD=
```

Create database:
```bash
mysql -u root -p -e "CREATE DATABASE staff_leave;"
```

### 5. Run Migrations & Seeding
```bash
php artisan migrate:fresh --seed
```

### 6. Start Development Server
```bash
php artisan serve
```

Access: http://localhost:8000

---

## Test Credentials

### Admin
- **Email**: admin@example.com
- **Password**: password123
- **Role**: Full system access, user & leave type management

### Managers  
- **Jane (HR Manager)**
  - Email: jane.manager@example.com
  - Password: password123
  - Manages: Alice, Bob

- **John (Operations Manager)**
  - Email: john.manager@example.com
  - Password: password123
  - Manages: Charlie

### Employees
- **Alice**: alice@example.com (Reports to Jane)
- **Bob**: bob@example.com (Reports to Jane)
- **Charlie**: charlie@example.com (Reports to John)
- **Password (all)**: password123

---

## Key Features

### Employee Dashboard
- **Leave Balance Overview**
  - Year-to-date totals
  - Per-leave-type breakdown
  - Remaining days with color coding
  - Usage percentage progress bars

- **Leave Applications**
  - Apply for leave (select type, dates, reason)
  - View application status
  - Cancel pending applications
  - See manager comments

### Manager Dashboard
- **Pending Applications**
  - View all pending requests from assigned employees
  - Quick statistics (pending/approved/rejected counts)
  - Click-to-review interface

- **Review & Action**
  - Detailed application view
  - Approve with optional comment
  - Reject with mandatory comment
  - View application history

- **Leave History**
  - Processed applications (approved/rejected)
  - Audit trail with dates and feedback

### Leave Balance System
- **Automatic Balance Tracking**
  - Entitlement days per leave type
  - Used days (approved leaves)
  - Pending days (awaiting approval)
  - Remaining days calculation

- **Real-time Updates**
  - Submit application → Days marked **pending**
  - Manager approves → Days converted to **used**
  - Manager rejects → Days released to available
  - Cancel application → Days released to available

---

## System Architecture

### Leave Balance States
```
Employee applies for 5 days
├─ Balance: Remaining: 20 → 15 (pending increases by 5)
├─ Status: Pending (awaiting manager review)
│
├─ Manager approves
│  └─ Balance: Remaining: 15 → 10 (pending -5, used +5)
│  └─ Status: Approved
│
└─ Manager rejects
   └─ Balance: Remaining: 20 (pending reduced to 0)
   └─ Status: Rejected
```

### Database Tables
- **users**: User accounts with roles
- **leave_types**: Annual Leave, Sick Leave, etc. with entitlements
- **leave_applications**: Submitted requests with status
- **leave_balances**: Track usage per user per leave type per year

---

## Common Operations

### Apply for Leave (as Employee)
1. Login to dashboard
2. Click "Apply for Leave"
3. Select leave type, start date, end date
4. Enter reason (min 10 chars)
5. Submit → Dashboard updates with pending days

### Review Leave (as Manager)
1. Go to dashboard → See pending applications
2. Click "Review" on application
3. Read details and employee reason
4. Enter optional comment (if approving) or required comment (if rejecting)
5. Click Approve/Reject
6. Application status updated, balance recalculated

### View Balances (as Employee)
1. Dashboard shows:
   - Year-to-date summary card
   - Individual leave type cards with:
     - Entitlement
     - Used
     - Pending
     - Remaining
     - Usage % bar

---

## Validation Rules

### Leave Application
- ✅ Leave type is required and must exist
- ✅ Start date cannot be in the past
- ✅ End date must be >= start date
- ✅ Reason minimum 10 characters
- ✅ Cannot overlap with approved leave

### Manager Actions
- ✅ Can only review own employees
- ✅ Can only act on pending applications
- ✅ Cannot approve already processed applications
- ✅ Rejection requires comment

---

## Troubleshooting

### Database Connection Error
**Problem**: "Connection refused" or "getaddrinfo failed"
**Solution**: Ensure MySQL is running and credentials in `.env` are correct
```bash
mysql -u root -p -e "SELECT 1;"
```

### Migration Errors
**Problem**: Migration fails with integrity violation
**Solution**: Check foreign key references are correct
```bash
php artisan migrate:fresh --seed  # Start fresh
```

### Blade Template Errors
**Problem**: "Undefined variable" in views
**Solution**: Ensure controller passes correct data
```php
return view('employee.dashboard', compact('leaveBalances', 'yearSummary'));
```

---

## File Structure

```
app/
├── Controllers/
│   ├── EmployeeLeaveController.php    [Updated: Balance tracking]
│   └── ManagerLeaveController.php     [Updated: Balance updates]
├── Models/
│   ├── LeaveBalance.php              [New: Balance model]
│   ├── LeaveApplication.php          [Updated: Balance relations]
│   └── User.php                      [Updated: Balance methods]
└── Services/
    └── LeaveBalanceService.php       [New: Balance business logic]

database/
├── migrations/
│   └── 2025_04_01_000003_create_leave_balances_table.php  [New]
└── seeders/
    └── DatabaseSeeder.php            [Updated: Balance initialization]

resources/views/
├── employee/
│   └── dashboard.blade.php           [Updated: Balance display]
└── manager/
    └── show.blade.php                [Updated: Days calculation]
```

---

## Performance Notes

- Leave balances lazy-loaded with relationships
- Pagination on application lists (10 per page)
- Indexes on: user_id, leave_type_id, year in leave_balances
- Queries use eager loading to prevent N+1 problems

---

## Support & Next Steps

### Ready for Deployment-Ready Features
- ✅ Pending approval workflow
- ✅ Leave balance tracking
- ✅ Role-based access control
- ✅ Real-time balance updates
- ✅ Email-ready (hooks in place)
- ✅ Database seeded with test data

### Optional Enhancements Available
- [ ] Email notifications (Mailtrap integration)
- [ ] CSV export of leave reports
- [ ] REST API endpoints
- [ ] Balance adjustments by admin
- [ ] Carry-over policies
- [ ] Employee self-service reports

---

**For questions or issues, review IMPLEMENTATION.md for detailed architecture notes.**
