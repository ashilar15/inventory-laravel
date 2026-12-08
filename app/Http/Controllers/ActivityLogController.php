<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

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
                // Tanggal yang dipilih adalah tanggal WIB, sedangkan database menyimpan UTC.
                // Ubah satu hari WIB menjadi rentang waktu UTC.
                $start = Carbon::parse($dateFilter, 'Asia/Jakarta')->startOfDay()->utc();
                $end = $start->copy()->addDay();

                return $query->where('created_at', '>=', $start)
                    ->where('created_at', '<', $end);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString(); // Agar filter tidak hilang saat klik pagination

        // 3. Ambil daftar user untuk dropdown
        $users = User::select('id', 'name')
            ->whereIn('id', ActivityLog::select('user_id'))
            ->get();

        return view('activity-log.index', compact('logs', 'users'));
    }
}
