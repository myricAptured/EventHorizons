<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Student;
use App\Models\EventRegistration;
use App\Models\EventAttendance;
use App\Models\StudentAbsence;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $events = Event::all();
        $students = Student::all();

        if ($events->isEmpty() || $students->isEmpty()) {
            $this->command->warn('No events or students found. Please seed events and students first.');
            return;
        }

        // Register students for events
        foreach ($events as $event) {
            // Randomly register 60-80% of students for each event
            $registrationCount = rand(
                (int)($students->count() * 0.6),
                (int)($students->count() * 0.8)
            );
            
            $studentsToRegister = $students->random($registrationCount);
            
            foreach ($studentsToRegister as $student) {
                // Create registration
                $registration = EventRegistration::create([
                    'event_id' => $event->id,
                    'student_id' => $student->id,
                    'status' => 'registered',
                ]);

                // Randomly mark some as attended (70% attendance rate)
                if (rand(1, 100) <= 70) {
                    EventAttendance::create([
                        'event_id' => $event->id,
                        'student_id' => $student->id,
                        'registration_id' => $registration->id,
                        'check_in_method' => rand(0, 1) ? 'qr' : 'manual',
                    ]);
                }
            }
        }

        // Create some absence requests
        $randomStudents = $students->random(min(5, $students->count()));
        foreach ($randomStudents as $student) {
            StudentAbsence::create([
                'student_id' => $student->id,
                'absence_date' => now()->addDays(rand(1, 30)),
                'reason' => $this->getRandomReason(),
                'status' => ['pending', 'approved', 'rejected'][rand(0, 2)],
            ]);
        }

        $this->command->info('Registration and attendance data seeded successfully!');
    }

    private function getRandomReason()
    {
        $reasons = [
            'Medical appointment scheduled',
            'Family emergency',
            'Prior commitment to another academic event',
            'Transportation issues',
            'Illness recovery',
        ];

        return $reasons[array_rand($reasons)];
    }
}
