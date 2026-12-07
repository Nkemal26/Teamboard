<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\AnnouncementCategory;
use App\Models\Department;
use App\Models\DocumentCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Departments
        $departments = [
            ['name' => 'Information Technology', 'code' => 'IT', 'description' => 'Systems, networking, and technical support'],
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'Recruitment, staff welfare, and policies'],
            ['name' => 'Academic Affairs', 'code' => 'ACA', 'description' => 'Curriculum, teaching staff, and scheduling'],
            ['name' => 'Finance & Administration', 'code' => 'FIN', 'description' => 'Budgeting, payroll, and procurement'],
            ['name' => 'Operations', 'code' => 'OPS', 'description' => 'Facilities and daily operations'],
        ];

        $deptMap = [];
        foreach ($departments as $dept) {
            $deptMap[$dept['code']] = Department::updateOrCreate(
                ['code' => $dept['code']],
                ['name' => $dept['name'], 'description' => $dept['description']]
            );
        }

        // 2. Announcement Categories
        $announcementCategories = [
            'General Notices',
            'Academic Announcements',
            'Staff Meetings',
            'Administrative Notices',
            'Events',
        ];

        $annCatMap = [];
        foreach ($announcementCategories as $name) {
            $annCatMap[$name] = AnnouncementCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // 3. Document Categories
        $documentCategories = [
            'Policies & Handbooks',
            'Academic Resources',
            'Forms & Templates',
            'Meeting Minutes',
            'Reports',
        ];

        foreach ($documentCategories as $name) {
            DocumentCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // 4. Users / Employees
        $admin = User::updateOrCreate(
            ['email' => 'admin@teamboard.local'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'department_id' => $deptMap['IT']->id,
                'employee_code' => 'EMP-001',
                'job_title' => 'Intranet Administrator',
                'phone' => '+1 555-0101',
                'office_location' => 'Building A, Room 101',
            ]
        );

        User::updateOrCreate(
            ['email' => 'employee@teamboard.local'],
            [
                'name' => 'Test Employee',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'department_id' => $deptMap['ACA']->id,
                'employee_code' => 'EMP-002',
                'job_title' => 'Course Coordinator',
                'phone' => '+1 555-0102',
                'office_location' => 'Building B, Room 204',
            ]
        );

        User::updateOrCreate(
            ['email' => 'sarah.hr@teamboard.local'],
            [
                'name' => 'Sarah Johnson',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'department_id' => $deptMap['HR']->id,
                'employee_code' => 'EMP-003',
                'job_title' => 'HR Officer',
                'phone' => '+1 555-0103',
                'office_location' => 'Building A, Room 108',
            ]
        );

        User::updateOrCreate(
            ['email' => 'david.fin@teamboard.local'],
            [
                'name' => 'David Chen',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'department_id' => $deptMap['FIN']->id,
                'employee_code' => 'EMP-004',
                'job_title' => 'Finance Analyst',
                'phone' => '+1 555-0104',
                'office_location' => 'Building C, Room 302',
            ]
        );

        // 5. Starter Announcements
        Announcement::firstOrCreate(
            ['title' => 'Welcome to the New TeamBoard Intranet'],
            [
                'user_id' => $admin->id,
                'category_id' => $annCatMap['General Notices']->id,
                'content' => "Welcome everyone to TeamBoard! Use the Employee Directory to find colleagues, check this notice board regularly for updates, and download official templates from the Document Library.",
                'is_important' => true,
                'published_at' => now(),
            ]
        );

        Announcement::firstOrCreate(
            ['title' => 'Monthly All-Staff Meeting — Friday 10:00 AM'],
            [
                'user_id' => $admin->id,
                'category_id' => $annCatMap['Staff Meetings']->id,
                'content' => "Our monthly departmental review will take place this Friday at 10:00 AM in Conference Room B. Please review your team's progress notes beforehand.",
                'is_important' => false,
                'published_at' => now()->subDay(),
            ]
        );
    }
}