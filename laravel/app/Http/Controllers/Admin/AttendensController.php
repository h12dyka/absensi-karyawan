<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendens;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;

class AttendensController extends Controller
{
    public function index(Request $request)
    {
        // Pilih bulan, default bulan ini
        $month = $request->month ? Carbon::parse($request->month) : now();
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        // Data user untuk filter
        $users = User::all();

        // Ambil absensi sesuai bulan
        $attendances = Attendens::with('user')
            ->whereBetween('checkIn_time', [$start, $end])
            ->when($request->user_id, function ($q) use ($request) {
                $q->where('user_id', $request->user_id);
            })
            ->get();

        // Buat array kalender (tanggal 1–akhir bulan)
        $calendar = [];

        for ($date = $start->copy(); $date <= $end; $date->addDay()) {
            $calendar[] = [
                'date' => $date->copy(),
                'attendances' => $attendances->filter(function ($att) use ($date) {
                    return $att->checkIn_time?->isSameDay($date);
                }),
            ];
        }

        return view('admin.index', [
            'calendar' => $calendar,
            'users'    => $users,
            'selectedMonth' => $month->format('Y-m'),
            'selectedUser'  => $request->user_id
        ]);
    }


    public function export(Request $request)
    {
        $fileName = 'attendens-' .now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
        ];

        $callback = function () use ($request) {
            $stream = fopen('php://output', 'w');
            fputcsv($stream, ['User ID', 'Name', 'checkIn Time', 'checkOut Time', 'Date', 'Duration']);

            $query = Attendens::with('user');

            if ($request->filled('date')) {
                $date = Carbon::parse($request->input('date'))->toDateString();
                $query->whereDate('created_at', $date);
            }

            $attendens = $query->get();

            foreach ($attendens as $att) {
                $duration = $att->checkOut_time
                    ? round($att->checkIn_time->diffInMinutes($att->checkOut_time) / 60, 2)
                    : '—';

                fputcsv($stream, [
                    $att->user_id,
                    $att->user->name,
                    $att->checkIn_time,
                    $att->checkOut_time,
                    $att->created_at,
                    $duration,
                ]);
            }

            fclose($stream);
        };
                
        return response()->stream($callback, 200, $headers);
    }
}
