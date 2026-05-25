<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ScheduleSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Display the student dashboard, including booking form and personal appointments.
     */
    public function dashboard()
    {
        $studentId = Auth::id();

        // Get available schedule slots (available and date is today or later)
        $availableSlots = ScheduleSlot::with('counselor')
            ->where('status', 'available')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        // Get student's appointments list
        $appointments = Appointment::with(['counselor', 'scheduleSlot'])
            ->where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.dashboard', compact('availableSlots', 'appointments'));
    }

    /**
     * Book a counseling appointment.
     */
    public function book(Request $request)
    {
        $request->validate([
            'schedule_slot_id' => ['required', 'exists:schedule_slots,id'],
            'concern' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $slot = ScheduleSlot::findOrFail($request->schedule_slot_id);

        // Ensure slot is still available
        if ($slot->status !== 'available') {
            return back()->withErrors(['schedule_slot_id' => 'This slot is no longer available. Please select another slot.']);
        }

        // Prevent booking an appointment in the past
        if ($slot->date < now()->toDateString()) {
            return back()->withErrors(['schedule_slot_id' => 'Cannot book an appointment for a past date.']);
        }

        // Create the appointment
        Appointment::create([
            'student_id' => Auth::id(),
            'counselor_id' => $slot->counselor_id,
            'schedule_slot_id' => $slot->id,
            'concern' => $request->concern,
            'status' => 'pending',
        ]);

        // Mark the slot as booked
        $slot->status = 'booked';
        $slot->save();

        return redirect()->route('student.dashboard')->with('success', 'Appointment requested successfully. Please wait for the counselor to confirm.');
    }

    /**
     * Cancel a pending appointment.
     */
    public function cancel(Appointment $appointment)
    {
        // Ensure the appointment belongs to the logged-in student
        if ($appointment->student_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Only allow cancellation of pending appointments
        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Only pending appointments can be cancelled.');
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        // Free up the slot
        if ($appointment->scheduleSlot) {
            $appointment->scheduleSlot->status = 'available';
            $appointment->scheduleSlot->save();
        }

        return redirect()->route('student.dashboard')->with('success', 'Appointment cancelled successfully. The slot is now available again.');
    }
}
