<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 0. Validasi format tanggal SEBELUM dipakai di query
        $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        // 1. Ambil nilai filter dari URL
        $userFilter = $request->input('user_id');
        $activityFilter = $request->input('aktivitas');
        $dateFilter = $request->input('date');

        // 2. Query database dengan filter dinamis
        $logs = ActivityLog::with('user')
            ->when($userFilter, function ($query) use ($userFilter) {
                return $query->where('user_id', $userFilter);
            })
            ->when($activityFilter, function ($query) use ($activityFilter) {
                return $query->where('aktivitas', $activityFilter);
            })
            ->when($dateFilter, function ($query) use ($dateFilter) {
                return $query->whereDate('created_at', $dateFilter);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Agar filter tidak hilang saat klik pagination

        // 3. Ambil daftar user untuk dropdown
        $users = User::select('id', 'name')->get();

        return view('activity-log.index', compact('logs', 'users'));
    }
}
