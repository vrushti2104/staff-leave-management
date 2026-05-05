<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LeaveType;
use App\Models\LeaveApplication;
use App\Models\LeaveBalance;
use App\Services\LeaveBalanceService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'department' => 'Administration',
        ]);

        // Create Managers
        $manager1 = User::create([
            'name' => 'Jane Manager',
            'email' => 'jane.manager@example.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
            'department' => 'Human Resources',
        ]);

        $manager2 = User::create([
            'name' => 'John Manager',
            'email' => 'john.manager@example.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
            'department' => 'Operations',
        ]);

        // Create Employees
        $employee1 = User::create([
            'name' => 'Alice Employee',
            'email' => 'alice@example.com',
            'password' => Hash::make('password123'),
            'role' => 'employee',
            'department' => 'Human Resources',
            'manager_id' => $manager1->id,
        ]);

        $employee2 = User::create([
            'name' => 'Bob Employee',
            'email' => 'bob@example.com',
            'password' => Hash::make('password123'),
            'role' => 'employee',
            'department' => 'Human Resources',
            'manager_id' => $manager1->id,
        ]);

        $employee3 = User::create([
            'name' => 'Charlie Employee',
            'email' => 'charlie@example.com',
            'password' => Hash::make('password123'),
            'role' => 'employee',
            'department' => 'Operations',
            'manager_id' => $manager2->id,
        ]);

        // Create Leave Types
        $annualLeave = LeaveType::create([
            'name' => 'Annual Leave',
            'description' => 'Annual leave entitlement',
            'entitlement_days' => 20,
        ]);

        $sickLeave = LeaveType::create([
            'name' => 'Sick Leave',
            'description' => 'Sick leave for medical reasons',
            'entitlement_days' => 10,
        ]);

        $casualLeave = LeaveType::create([
            'name' => 'Casual Leave',
            'description' => 'Casual leave for personal reasons',
            'entitlement_days' => 5,
        ]);

        $maternityLeave = LeaveType::create([
            'name' => 'Maternity Leave',
            'description' => 'Maternity leave for new mothers',
            'entitlement_days' => 90,
        ]);

        // Initialize leave balances for all employees
        $employees = [$employee1, $employee2, $employee3];
        foreach ($employees as $employee) {
            LeaveBalanceService::initializeBalancesForUser($employee);
        }

        // Create Sample Leave Applications
        $app1 = LeaveApplication::create([
            'user_id' => $employee1->id,
            'leave_type_id' => $annualLeave->id,
            'start_date' => Carbon::now()->addDays(10)->toDateString(),
            'end_date' => Carbon::now()->addDays(15)->toDateString(),
            'reason' => 'Planned vacation to Europe',
            'status' => 'pending',
        ]);
        LeaveBalanceService::createPendingLeave($app1);

        $app2 = LeaveApplication::create([
            'user_id' => $employee2->id,
            'leave_type_id' => $sickLeave->id,
            'start_date' => Carbon::now()->addDay()->toDateString(),
            'end_date' => Carbon::now()->addDays(2)->toDateString(),
            'reason' => 'Medical appointment and recovery',
            'status' => 'approved',
            'approved_by' => $manager1->id,
            'approved_at' => now(),
            'manager_comment' => 'Approved - valid medical reason',
        ]);
        LeaveBalanceService::approveLeave($app2);

        $app3 = LeaveApplication::create([
            'user_id' => $employee3->id,
            'leave_type_id' => $casualLeave->id,
            'start_date' => Carbon::now()->addDays(5)->toDateString(),
            'end_date' => Carbon::now()->addDays(5)->toDateString(),
            'reason' => 'Personal errands',
            'status' => 'rejected',
            'approved_by' => $manager2->id,
            'approved_at' => now(),
            'manager_comment' => 'Rejected - insufficient notice period',
        ]);
        LeaveBalanceService::rejectLeave($app3);

        $app4 = LeaveApplication::create([
            'user_id' => $employee1->id,
            'leave_type_id' => $annualLeave->id,
            'start_date' => Carbon::now()->subDays(30)->toDateString(),
            'end_date' => Carbon::now()->subDays(25)->toDateString(),
            'reason' => 'Previous vacation',
            'status' => 'approved',
            'approved_by' => $manager1->id,
            'approved_at' => Carbon::now()->subDays(35),
            'manager_comment' => 'Approved',
        ]);
        LeaveBalanceService::approveLeave($app4);
    }
}

