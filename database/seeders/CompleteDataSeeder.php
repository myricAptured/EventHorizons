<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\EventAttendance;
use App\Models\StudentAbsence;
use Illuminate\Support\Facades\Hash;

class CompleteDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure we have test students
        $students = Student::all();
        
        if ($students->count() < 5) {
            // Create additional test students
            for ($i = 1; $i <= 10; $i++) {
                $studentId = str_pad($i, 5, '0', STR_PAD_LEFT);
                Student::firstOrCreate(
                    ['email' => "student{$i}@pup.edu.ph"],
                    [
                        'name' => "Test Student {$i}",
                        'student_id' => "2023-{$studentId}",
                        'phone' => "09" . rand(100000000, 999999999),
                        'password' => Hash::make('password'),
                        'course' => ['CS', 'IT', 'IS'][rand(0, 2)],
                        'year_level' => rand(1, 4),
                    ]
                );
            }
            $students = Student::all();
            $this->command->info("Created test students");
        }

        // Ensure we have events
        $events = Event::all();
        if ($events->isEmpty()) {
            $this->command->warn('No events found. Run EventSeeder first.');
            return;
        }

        // Clear existing registrations for fresh data
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        EventAttendance::truncate();
        EventRegistration::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        // Register students for events
        foreach ($events as $event) {
            $registrationCount = min(rand(5, 15), $students->count());
            $studentsToRegister = $students->random($registrationCount);
            
            foreach ($studentsToRegister as $student) {
                try {
                    $registration = EventRegistration::create([
                        'event_id' => $event->id,
                        'student_id' => $student->id,
                        'status' => 'registered',
                    ]);

                    // 70% attendance rate
                    if (rand(1, 100) <= 70) {
                        EventAttendance::create([
                            'event_id' => $event->id,
                            'student_id' => $student->id,
                            'registration_id' => $registration->id,
                            'check_in_method' => ['qr', 'manual'][rand(0, 1)],
                        ]);
                    }
                } catch (\Exception $e) {
                    // Skip duplicates
                    continue;
                }
            }
        }

        // Create absence requests
        StudentAbsence::truncate();
        $randomStudents = $students->random(min(8, $students->count()));
        $statuses = ['pending', 'approved', 'rejected'];
        
        foreach ($randomStudents as $i => $student) {
            StudentAbsence::create([
                'student_id' => $student->id,
                'absence_date' => now()->addDays(rand(-5, 30)),
                'reason' => $this->getRandomReason(),
                'status' => $statuses[$i % 3],
            ]);
        }

        $this->command->info("✅ Complete data seeded successfully!");
        $this->command->info("   - Students: " . Student::count());
        $this->command->info("   - Events: " . Event::count());
        $this->command->info("   - Registrations: " . EventRegistration::count());
        $this->command->info("   - Attendances: " . EventAttendance::count());
        $this->command->info("   - Absences: " . StudentAbsence::count());
    }

    private function getRandomReason()
    {
        $reasons = [
            'Medical appointment',
            'Family emergency',
            'Academic conflict',
            'Transportation issues',
            'Health recovery',
            'University requirement',
        ];
        return $reasons[array_rand($reasons)];
    }
}
