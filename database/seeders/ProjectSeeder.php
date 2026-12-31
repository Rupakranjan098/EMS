<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Labour;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::updateOrCreate(
            ['project_code' => 'PRJ-0001'],
            [
                'project_name' => 'Building Construction',
                'project_location' => 'Sector 62, Noida',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-16',
                'description' => 'Main commercial building construction project.',
                'status' => 'active',
            ]
        );

        $labours = Labour::where('status', 'active')->take(5)->get();
        $admin = User::first();

        foreach ($labours as $labour) {
            $project->labours()->syncWithoutDetaching([
                $labour->id => [
                    'assignment_date' => '2026-12-01',
                    'status' => 'active',
                ],
            ]);

            $cursor = Carbon::parse('2026-12-01');
            $end = Carbon::parse('2026-12-12');
            while ($cursor->lte($end)) {
                $status = ($cursor->day + $labour->id) % 7 === 0 ? 'A' : 'P';
                Attendance::updateOrCreate(
                    [
                        'project_id' => $project->id,
                        'labour_id' => $labour->id,
                        'attendance_date' => $cursor->toDateString(),
                    ],
                    [
                        'day_name' => $cursor->format('l'),
                        'status' => $status,
                        'marked_by' => $admin?->id,
                    ]
                );
                $cursor->addDay();
            }
        }
    }
}
