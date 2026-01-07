<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ForumThread;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => $this->adminDashboard(),
            'konsultan' => $this->konsultanDashboard($user),
            default => $this->userDashboard($user),
        };
    }

    // ---------------- Admin Dashboard ----------------
    protected function adminDashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'consultations_pending' => Consultation::where('status', 'pending')->count(),
            'consultations_done' => Consultation::where('status', 'done')->count(),
            'threads' => ForumThread::count(),
        ];

        $recentActivities = Consultation::latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentActivities'));
    }

    // ---------------- Konsultan Dashboard ----------------
    protected function konsultanDashboard($user)
    {
        $stats = [
            // Pending = belum diambil + yang sudah diambil konsultan ini
            'consultations_pending' => Consultation::where(function ($q) use ($user) {
                $q->where('konsultan_id', $user->id)
                    ->orWhereNull('konsultan_id');
            })
                ->where('status', 'pending')
                ->count(),

            // Done = hanya yang dia selesaikan
            'consultations_done' => Consultation::where('konsultan_id', $user->id)
                ->where('status', 'done')
                ->count(),
        ];

        $recentActivities = Consultation::where(function ($q) use ($user) {
            $q->where('konsultan_id', $user->id)
                ->orWhereNull('konsultan_id');
        })
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentActivities'));
    }

    // ---------------- User Dashboard ----------------
    protected function userDashboard($user)
    {
        $stats = [
            'consultations_pending' => Consultation::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),

            'consultations_done' => Consultation::where('user_id', $user->id)
                ->where('status', 'done')
                ->count(),

            'threads' => ForumThread::where('user_id', $user->id)->count(),
        ];

        $recentActivities = Consultation::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentActivities'));
    }
}
