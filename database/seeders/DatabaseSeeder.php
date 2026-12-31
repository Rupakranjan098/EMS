<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Labour;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Models\WeeklyOff;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            [
                'display_name' => 'Administrator',
                'description' => 'Full access to all system modules, settings, and user management.',
                'permissions' => ['manage_labours', 'manage_attendance', 'manage_weekly_offs', 'view_reports', 'export_reports', 'manage_settings', 'manage_users'],
            ]
        );

        $userRole = Role::updateOrCreate(
            ['name' => 'user'],
            [
                'display_name' => 'Standard User',
                'description' => 'Read-only access to dashboard, attendance register, and reports.',
                'permissions' => ['view_dashboard', 'view_register', 'view_reports'],
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@ams.local'],
            [
                'name' => 'System Admin',
                'username' => 'admin',
                'phone' => '9876543210',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@ams.local'],
            [
                'name' => 'Site Supervisor',
                'username' => 'user',
                'phone' => '9876543211',
                'password' => Hash::make('password'),
                'role_id' => $userRole->id,
                'is_active' => true,
            ]
        );

        $defaultSettings = [
            'company_name' => 'Apex Construction & Labour Co.',
            'company_logo' => '',
            'default_weekly_off' => 'Sunday',
            'default_daily_wage' => '600',
            'symbol_P' => 'Present',
            'symbol_A' => 'Absent',
            'symbol_W' => 'Weekly Off',
            'symbol_H' => 'Half Day',
            'symbol_L' => 'Leave',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $sampleLabours = [
            ['labour_code' => 'LAB-0001', 'name' => 'Ram', 'phone' => '9811122201', 'address' => 'Sector 12, Noida', 'joining_date' => '2025-01-10', 'daily_wage' => 750, 'weekly_off_day' => 'Sunday', 'work_type' => 'Mason', 'status' => 'active', 'details' => 'Senior Mason'],
            ['labour_code' => 'LAB-0002', 'name' => 'Suresh', 'phone' => '9811122202', 'address' => 'Sector 15, Noida', 'joining_date' => '2025-02-01', 'daily_wage' => 600, 'weekly_off_day' => 'Friday', 'work_type' => 'Helper', 'status' => 'active', 'details' => 'Site Helper'],
            ['labour_code' => 'LAB-0003', 'name' => 'Raju', 'phone' => '9811122203', 'address' => 'Indirapuram, Ghaziabad', 'joining_date' => '2025-02-15', 'daily_wage' => 800, 'weekly_off_day' => 'Monday', 'work_type' => 'Electrician', 'status' => 'active', 'details' => 'Wiring & Panel'],
            ['labour_code' => 'LAB-0004', 'name' => 'Mahesh', 'phone' => '9811122204', 'address' => 'Vaishali, Ghaziabad', 'joining_date' => '2025-03-05', 'daily_wage' => 700, 'weekly_off_day' => 'Sunday', 'work_type' => 'Carpenter', 'status' => 'active', 'details' => 'Shuttering'],
            ['labour_code' => 'LAB-0005', 'name' => 'Kiran', 'phone' => '9811122205', 'address' => 'Mayur Vihar, Delhi', 'joining_date' => '2025-04-12', 'daily_wage' => 650, 'weekly_off_day' => 'Sunday', 'work_type' => 'Painter', 'status' => 'active', 'details' => 'Exterior & Interior'],
            ['labour_code' => 'LAB-0006', 'name' => 'Anil', 'phone' => '9811122206', 'address' => 'Laxmi Nagar, Delhi', 'joining_date' => '2025-05-20', 'daily_wage' => 720, 'weekly_off_day' => 'Wednesday', 'work_type' => 'Plumber', 'status' => 'active', 'details' => 'Sanitary & Piping'],
            ['labour_code' => 'LAB-0007', 'name' => 'Vijay', 'phone' => '9811122207', 'address' => 'Sector 62, Noida', 'joining_date' => '2025-06-01', 'daily_wage' => 580, 'weekly_off_day' => 'Sunday', 'work_type' => 'Helper', 'status' => 'active', 'details' => 'Material Handling'],
            ['labour_code' => 'LAB-0008', 'name' => 'Sanjay', 'phone' => '9811122208', 'address' => 'Khora Colony, Noida', 'joining_date' => '2025-07-10', 'daily_wage' => 750, 'weekly_off_day' => 'Saturday', 'work_type' => 'Welder', 'status' => 'inactive', 'details' => 'On temporary break'],
        ];

        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();

        foreach ($sampleLabours as $index => $data) {
            $labour = Labour::updateOrCreate(['labour_code' => $data['labour_code']], $data);

            WeeklyOff::updateOrCreate(
                ['labour_id' => $labour->id],
                ['off_day' => $labour->weekly_off_day, 'details' => 'Weekly Holiday']
            );

            if ($labour->status === 'active') {
                $cursor = $startOfMonth->copy();
                while ($cursor->lte($today)) {
                    $dayName = $cursor->format('l');
                    if ($dayName === $labour->weekly_off_day) {
                        $status = 'W';
                    } else {
                        $mod = ($cursor->day + $index) % 11;
                        $status = match (true) {
                            $mod === 0 => 'A',
                            $mod === 5 => 'H',
                            $mod === 9 => 'L',
                            default => 'P',
                        };
                    }

                    Attendance::updateOrCreate(
                        [
                            'labour_id' => $labour->id,
                            'attendance_date' => $cursor->toDateString(),
                        ],
                        [
                            'status' => $status,
                            'marked_by' => $admin->id,
                        ]
                    );
                    $cursor->addDay();
                }
            }
        }
    }
}
