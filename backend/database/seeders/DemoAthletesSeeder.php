<?php

namespace Database\Seeders;

use App\Models\Athlete;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DemoAthletesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $athletes = [
            [
                'id' => 1,
                'user_id' => 1,
                'birth_date' => '2000-12-12',
                'is_active' => true,
            ],
            [
                'id' => 2,
                'user_id' => 10,
                'birth_date' => '1996-10-31',
                'is_active' => false
            ],
            [
                'id' => 4,
                'user_id' => 20,
                'birth_date' => '1989-01-13',
                'is_active' => false,
            ],
        ];

        foreach ($athletes as $athlete) {
            $record = Athlete::firstOrNew(['birth_date' => $athlete['birth_date']]);
            $record->forceFill([
                'id' => $athlete['id'],
                'user_id' => $athlete['user_id'],
                'birth_date' => $athlete['birth_date'],
                'is_active' => true,
            ])->save();
        }
    
    }
}
