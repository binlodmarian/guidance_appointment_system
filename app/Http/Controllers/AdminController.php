<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard, including analytics, user accounts, and sessions.
     */
    public function dashboard(Request $request)
    {
        // Analytics calculations
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalCounselors = User::where('role', 'counselor')->count();
        $totalStudents = User::where('role', 'student')->count();

        $totalAppointments = Appointment::count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $confirmedAppointments = Appointment::where('status', 'confirmed')->count();
        $cancelledAppointments = Appointment::where('status', 'cancelled')->count();

        // Appointment count per counselor (for analytics)
        $counselors = User::where('role', 'counselor')->withCount('counselorAppointments')->get();

        // Lists
        $users = User::orderBy('name')->get();
        $appointments = Appointment::with(['student', 'counselor', 'scheduleSlot'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalCounselors',
            'totalStudents',
            'totalAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'cancelledAppointments',
            'counselors',
            'users',
            'appointments'
        ));
    }

    /**
     * Show form to create a new user.
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Rules\Password::defaults()],
            'role' => ['required', 'string', 'in:admin,counselor,student'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User account created successfully.');
    }

    /**
     * Toggle the active status of a user.
     */
    public function toggleStatus(User $user)
    {
        // Don't allow self-deactivation
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.dashboard')->with('success', "User account {$user->name} has been {$status} successfully.");
    }
}
