<?php

namespace Database\Seeders;

use App\Models\Athlete;
use App\Models\Attendance;
use App\Models\Evaluation;
use App\Models\Exercise;
use App\Models\GroupCoach;
use App\Models\GroupMembership;
use App\Models\ScheduleRule;
use App\Models\SessionCoach;
use App\Models\SessionExercise;
use App\Models\TrainingGroup;
use App\Models\TrainingSession;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoTrainingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $squat = Exercise::firstOrCreate(
            ['name' => 'Guggolás'],
            ['description' => 'Teljes mélységű guggolás saját testsúllyal vagy rúddal', 'is_active' => true]
        );
        $plank = Exercise::firstOrCreate(
            ['name' => 'Plank'],
            ['description' => 'Törzserősítő alkartámasz', 'is_active' => true]
        );
        $sprint = Exercise::firstOrCreate(
            ['name' => 'Intervall futás'],
            ['description' => '400m gyors futás, 1 perc pihenő', 'is_active' => true]
        );

        $group = TrainingGroup::firstOrCreate(
            ['name' => 'Haladó Atlétika Csoport'],
            [
                'start_date' => now()->subWeeks(2)->toDateString(),
                'duration_weeks' => 12,
                'status' => 'active',
            ]
        );

        GroupCoach::firstOrCreate(
            ['group_id' => $group->id, 'coach_id' => 10],
            ['role' => 'head_coach', 'valid_from' => $group->start_date]
        );

        $athletes = Athlete::all();
        foreach ($athletes as $athlete) {
            GroupMembership::firstOrCreate(
                ['group_id' => $group->id, 'athlete_id' => $athlete->id],
                ['valid_from' => $group->start_date]
            );
        }

        $rule = ScheduleRule::firstOrCreate(
            ['group_id' => $group->id, 'weekday' => 2, 'start_time' => '17:00:00'],
            ['duration_minutes' => 90, 'valid_from' => $group->start_date]
        );

        $sessionDate = now()->toDateString();
        $session = TrainingSession::firstOrCreate(
            ['schedule_rule_id' => $rule->id, 'session_date' => $sessionDate],
            [
                'created_by' => 1,
                'starts_at' => $sessionDate . ' 17:00:00',
                'ends_at' => $sessionDate . ' 18:30:00',
                'status' => 'scheduled',
            ]
        );

        SessionCoach::firstOrCreate(
            ['session_id' => $session->id, 'coach_id' => 10],
            ['role' => 'head_coach']
        );

        SessionExercise::firstOrCreate(
            ['session_id' => $session->id, 'exercise_id' => $squat->id],
            ['position' => 1, 'sets' => 4, 'reps' => 12, 'coach_note' => 'Egyenes hát!']
        );
        SessionExercise::firstOrCreate(
            ['session_id' => $session->id, 'exercise_id' => $plank->id],
            ['position' => 2, 'sets' => 3, 'duration_seconds' => 60, 'coach_note' => 'Feszes törzs']
        );
        SessionExercise::firstOrCreate(
            ['session_id' => $session->id, 'exercise_id' => $sprint->id],
            ['position' => 3, 'sets' => 5, 'reps' => 1, 'coach_note' => '85%-os tempó']
        );

        foreach ($athletes as $index => $athlete) {
            $attendance = Attendance::firstOrCreate(
                ['session_id' => $session->id, 'athlete_id' => $athlete->id],
                [
                    'marked_by' => 10,
                    'status' => $index === 0 ? 'present' : 'registered',
                    'marked_at' => $index === 0 ? now() : null,
                ]
            );

            if ($index === 0) {
                Evaluation::firstOrCreate(
                    ['attendance_id' => $attendance->id],
                    [
                        'coach_id' => 10,
                        'rating' => 9,
                        'comment' => 'Kiváló hozzáállás és pontos végrehajtás!',
                    ]
                );
            }
        }
    }
}
