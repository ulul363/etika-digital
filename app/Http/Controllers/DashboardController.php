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

    /**
     * =========================
     * ADMIN DASHBOARD
     * =========================
     */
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

    /**
     * =========================
     * KONSULTAN DASHBOARD
     * =========================
     */
    protected function konsultanDashboard($user)
    {
        $stats = [
            'consultations_pending' => Consultation::where('konsultan_id', $user->id)
                ->where('status', 'pending')
                ->count(),

            'consultations_done' => Consultation::where('konsultan_id', $user->id)
                ->where('status', 'done')
                ->count(),
        ];

        $recentActivities = Consultation::where('konsultan_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentActivities'));
    }

    /**
     * =========================
     * USER DASHBOARD
     * =========================
     */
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
