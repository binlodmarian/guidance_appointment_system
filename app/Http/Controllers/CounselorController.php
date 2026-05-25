<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\ScheduleSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CounselorController extends Controller
{
    /**
     * Display the counselor dashboard (appointment lists).
     */
    public function dashboard()
    {
        $counselorId = Auth::id();

        // Pending sessions list
        $pendingAppointments = Appointment::with(['student', 'scheduleSlot'])
            ->where('counselor_id', $counselorId)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        // Confirmed sessions list
        $confirmedAppointments = Appointment::with(['student', 'scheduleSlot'])
            ->where('counselor_id', $counselorId)
            ->where('status', 'confirmed')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('counselor.dashboard', compact('pendingAppointments', 'confirmedAppointments'));
    }

    /**
     * Accept a pending appointment request.
     */
    public function acceptAppointment(Appointment $appointment)
    {
        // Ensure the appointment belongs to the logged-in counselor
        if ($appointment->counselor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $appointment->status = 'confirmed';
        $appointment->save();

        return redirect()->route('counselor.dashboard')->with('success', 'Appointment confirmed successfully.');
    }

    /**
     * Reject a pending appointment request.
     */
    public function rejectAppointment(Appointment $appointment)
    {
        // Ensure the appointment belongs to the logged-in counselor
        if ($appointment->counselor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        // Free up the schedule slot so other students can book it
        if ($appointment->scheduleSlot) {
            $appointment->scheduleSlot->status = 'available';
            $appointment->scheduleSlot->save();
        }

        return redirect()->route('counselor.dashboard')->with('success', 'Appointment rejected and slot freed up.');
    }

    /**
     * Show schedule slot management page.
     */
    public function schedule()
    {
        $slots = ScheduleSlot::where('counselor_id', Auth::id())
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        return view('counselor.schedule', compact('slots'));
    }

    /**
     * Create a new schedule slot.
     */
    public function storeSlot(Request $request)
    {
        $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        // Check for duplicate slots for this counselor
        $exists = ScheduleSlot::where('counselor_id', Auth::id())
            ->where('date', $request->date)
            ->where('start_time', $request->start_time)
            ->exists();

        if ($exists) {
            return back()->withErrors(['start_time' => 'You already have a slot registered for this date and time.']);
        }

        ScheduleSlot::create([
            'counselor_id' => Auth::id(),
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'status' => 'available',
        ]);

        return redirect()->route('counselor.schedule')->with('success', 'Schedule slot created successfully.');
    }

    /**
     * Delete a schedule slot.
     */
    public function destroySlot(ScheduleSlot $slot)
    {
        if ($slot->counselor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // If slot is booked, we should cancel any associated pending/confirmed appointment
        if ($slot->status === 'booked' && $slot->appointment) {
            $appointment = $slot->appointment;
            $appointment->status = 'cancelled';
            $appointment->save();
        }

        $slot->delete();

        return redirect()->route('counselor.schedule')->with('success', 'Schedule slot removed successfully.');
    }
}
