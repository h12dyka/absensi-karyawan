<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendens;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AttendensController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        Carbon::setLocale('id');
        $now = Carbon::now('Asia/Jakarta');
        
        // PERBAIKAN: Pakai checkIn_time, bukan created_at
        $todayAttendens = Attendens::where('user_id', $user->id)
            ->whereDate('checkIn_time', $now->toDateString())
            ->first();
        
        $recentAttendens = Attendens::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('attendens.index', compact('todayAttendens', 'recentAttendens'));
    }
    public function clockIn(Request $request)
    {
        $now = now();
        $now = Carbon::now('Asia/Jakarta');

        $existing = Attendens::where('user_id', $request->user()->id)
            ->whereDate('checkIn_time', now()->toDateString())
            ->first();  

        if ($existing) {
            return response()->json(['message' => 'Sudah melakukan absen masuk hari ini.'], 200);
        }

        $attendens = Attendens::create([
            'user_id' => $request->user()->id,
            'checkIn_time' => $now,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        $status = $now->format('H:i') <= '08:30' ? 'Tepat waktu' : 'Terlambat';

        return response()->json([
            'success' => true,
            'message' => 'Absen masuk berhasil!',
            'data' => [
                'status' => $status,
                'checkIn_time' => $attendens->checkIn_time->format('H:i'),
                'location' => $attendens->latitude
                    ? "Lat: {$attendens->latitude}, Lng: {$attendens->longitude}"
                    : 'Tidak tersedia',
            ],
        ]);
    }

    public function clockOut(Request $request)
    {
        $now = now();

        $attendens = Attendens::where('user_id', $request->user()->id)
            ->whereDate('checkIn_time', now()->toDateString())
            ->first();

        if (!$attendens) {
            return response()->json(['message' => 'Belum melakukan absen masuk.'], 200);
        }

        $attendens->update([
            'checkOut_time' => $now,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

         $statusPulang = $now->format('H:i') >= '17:00' ? 'Pulang Tepat' : 'Pulang Cepat';

        $duration = $attendens->checkIn_time
            ? $attendens->checkIn_time->diffInHours($now)
            : null;

        return response()->json([
            'success' => true,
            'message' => 'Absen pulang berhasil!',
            'data' => [
                'check_out_at' => $attendens->checkOut_time->format('H:i'),
                'duration' => $duration ? "{$duration} jam" : '-',
                'location' => $attendens->latitude
                    ? "Lat: {$attendens->latitude}, Lng: {$attendens->longitude}"
                    : 'Tidak tersedia',
            ],
        ]);
    }

    public function edit(Attendens $attendens)
    {
        return view('admin.Attendenss.edit', compact('attendens'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'checkIn_time' => 'required',
            'checkOut_time' => 'nullable',
            'note' => 'nullable|max:100'
        ]);

        $attendance = Attendens::findOrFail($id);
        $attendance->checkIn_time = $request->checkIn_time;
        
        // Cek apakah checkOut_time diisi atau kosong
        if ($request->checkOut_time) {
            $attendance->checkOut_time = $request->checkOut_time;
        } else {
            $attendance->checkOut_time = null; // Set null jika kosong
        }
        
        $attendance->note = $request->note;
        $attendance->save();

        return redirect()->back()->with('success', 'Data absensi berhasil diperbarui.');
    }
}

