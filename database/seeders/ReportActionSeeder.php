<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\ReportAction;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReportActionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        if (! $admin) {
            $this->command->error('No admin user found.');
            return;
        }

        $samples = [
            ['status' => 'under_review', 'action_taken' => 'Report received and assigned for review.'],
            ['status' => 'verified',     'action_taken' => 'Incident verified through site inspection.'],
            ['status' => 'resolved',     'action_taken' => 'Patrol team dispatched and the issue was resolved.'],
            ['status' => 'rejected',     'action_taken' => 'Insufficient evidence, report rejected.'],
        ];

        foreach (Report::latest()->take(4)->get() as $i => $report) {
            $sample = $samples[$i % count($samples)];

            ReportAction::firstOrCreate(
                ['report_id' => $report->id, 'status' => $sample['status']],
                ['admin_id' => $admin->id, 'action_taken' => $sample['action_taken']]
            );
        }
    }
}