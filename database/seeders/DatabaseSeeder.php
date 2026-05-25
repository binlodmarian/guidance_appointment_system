<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ScheduleSlot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed System Administrator
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@guidance.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Seed Guidance Counselors
        $counselor1 = User::create([
            'name' => 'Dr. Sarah Jenkins',
            'email' => 'sarah.counselor@guidance.com',
            'password' => Hash::make('password'),
            'role' => 'counselor',
            'is_active' => true,
        ]);

        $counselor2 = User::create([
            'name' => 'Prof. Marcus Vance',
            'email' => 'marcus.counselor@guidance.com',
            'password' => Hash::make('password'),
            'role' => 'counselor',
            'is_active' => true,
        ]);

        // 3. Seed Students
        $student1 = User::create([
            'name' => 'Liam Carter',
            'email' => 'liam.student@guidance.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'is_active' => true,
        ]);

        $student2 = User::create([
            'name' => 'Sophia Bennett',
            'email' => 'sophia.student@guidance.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'is_active' => true,
        ]);

        // 4. Seed Schedule Slots
        // Slots for Dr. Sarah Jenkins (today and tomorrow)
        $slot1 = ScheduleSlot::create([
            'counselor_id' => $counselor1->id,
            'date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => 'booked', // will link to a booked appointment
        ]);

        $slot2 = ScheduleSlot::create([
            'counselor_id' => $counselor1->id,
            'date' => now()->toDateString(),
            'start_time' => '11:00',
            'end_time' => '12:00',
            'status' => 'available',
        ]);

        $slot3 = ScheduleSlot::create([
            'counselor_id' => $counselor1->id,
            'date' => now()->addDay()->toDateString(),
            'start_time' => '14:00',
            'end_time' => '15:00',
            'status' => 'booked', // will link to a pending appointment
        ]);

        // Slots for Prof. Marcus Vance
        $slot4 = ScheduleSlot::create([
            'counselor_id' => $counselor2->id,
            'date' => now()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'status' => 'available',
        ]);

        $slot5 = ScheduleSlot::create([
            'counselor_id' => $counselor2->id,
            'date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => 'available',
        ]);

        // 5. Seed Appointments
        // Confirmed Appointment
        Appointment::create([
            'student_id' => $student1->id,
            'counselor_id' => $counselor1->id,
            'schedule_slot_id' => $slot1->id,
            'concern' => 'I feel extremely stressed out about the upcoming graduation requirements and final theses. Need career and stress advice.',
            'status' => 'confirmed',
        ]);

        // Pending Appointment
        Appointment::create([
            'student_id' => $student2->id,
            'counselor_id' => $counselor1->id,
            'schedule_slot_id' => $slot3->id,
            'concern' => 'Experiencing mild test anxiety and would love to learn some breathing exercises or time management techniques.',
            'status' => 'pending',
        ]);
    }
}
