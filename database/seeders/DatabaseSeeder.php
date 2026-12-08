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
        $departments = [
            ['name' => 'Computer Engineering', 'code' => 'CE', 'description' => 'Hardware, embedded systems, and software engineering'],
            ['name' => 'Electrical Engineering', 'code' => 'EE', 'description' => 'Power systems, electronics, and telecommunications'],
            ['name' => 'Business Administration', 'code' => 'BA', 'description' => 'Management, strategy, and entrepreneurship'],
            ['name' => 'Accounting', 'code' => 'ACC', 'description' => 'Financial accounting, auditing, and taxation'],
            ['name' => 'Human Resource Management', 'code' => 'HRM', 'description' => 'Staff welfare, recruitment, and organisational policies'],
            ['name' => 'Mathematics', 'code' => 'MTH', 'description' => 'Pure and applied mathematical sciences'],
            ['name' => 'English', 'code' => 'ENG', 'description' => 'Language, literature, and communication studies'],
            ['name' => 'Administration', 'code' => 'ADM', 'description' => 'Central university governance and operations'],
        ];

        $deptMap = [];
        foreach ($departments as $dept) {
            $deptMap[$dept['code']] = Department::updateOrCreate(
                ['code' => $dept['code']],
                [
                    'name' => $dept['name'],
                    'description' => $dept['description'],
                    'is_active' => true,
                ]
            );
        }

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

        $admin = User::updateOrCreate(
            ['email' => 'admin@teamboard.local'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
                'department_id' => $deptMap['ADM']->id,
                'employee_code' => 'EMP-001',
                'job_title' => 'Intranet Administrator',
                'phone' => '+1 555-0101',
                'office_location' => 'Admin Block, Room 101',
            ]
        );

        User::updateOrCreate(
            ['email' => 'employee@teamboard.local'],
            [
                'name' => 'John Smith',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'department_id' => $deptMap['CE']->id,
                'employee_code' => 'EMP-002',
                'job_title' => 'Lecturer',
                'phone' => '+1 555-0102',
                'office_location' => 'Engineering Block, Room 204',
            ]
        );

        User::updateOrCreate(
            ['email' => 'sarah.hr@teamboard.local'],
            [
                'name' => 'Sarah Johnson',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'department_id' => $deptMap['HRM']->id,
                'employee_code' => 'EMP-003',
                'job_title' => 'HR Officer',
                'phone' => '+1 555-0103',
                'office_location' => 'Admin Block, Room 108',
            ]
        );

        User::updateOrCreate(
            ['email' => 'david.acc@teamboard.local'],
            [
                'name' => 'David Chen',
                'password' => Hash::make('password'),
                'role' => 'employee',
                'is_active' => true,
                'department_id' => $deptMap['ACC']->id,
                'employee_code' => 'EMP-004',
                'job_title' => 'Senior Accountant',
                'phone' => '+1 555-0104',
                'office_location' => 'Finance Wing, Room 302',
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'University-Wide Staff Meeting'],
            [
                'user_id' => $admin->id,
                'category_id' => $annCatMap['Staff Meetings']->id,
                'content' => 'All university staff across every department are invited to the semester briefing this Friday at 10:00 AM in the Main Auditorium.',
                'visibility' => 'general',
                'department_id' => null,
                'is_important' => true,
                'published_at' => now(),
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Computer Engineering Lab Schedule Update'],
            [
                'user_id' => $admin->id,
                'category_id' => $annCatMap['Academic Announcements']->id,
                'content' => 'Computer Engineering lecturers should submit updated embedded systems lab allocations by Wednesday.',
                'visibility' => 'departmental',
                'department_id' => $deptMap['CE']->id,
                'is_important' => false,
                'published_at' => now()->subHours(3),
            ]
        );
    }
}