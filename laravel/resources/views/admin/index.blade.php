{{-- @extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">📊 Dashboard Admin - Absensi Karyawan</h1>

    <!-- Filter -->
    <div class="bg-white p-4 rounded shadow mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="w-full border rounded px-2 py-1">
            </div>
            <div>
                <label class="block text-sm font-medium">Karyawan</label>
                <select name="user_id" class="w-full border rounded px-2 py-1">
                    <option value="">Semua</option>
                    @foreach($user as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mr-2">Filter</button>
                <a href="{{ route('admin.export') }}?{{ http_build_query(request()->all()) }}"
                   class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    📥 Ekspor CSV
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Absensi -->
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Karyawan</th>
                    <th class="px-4 py-2 text-left">Tanggal</th>
                    <th class="px-4 py-2 text-left">Masuk</th>
                    <th class="px-4 py-2 text-left">Pulang</th>
                    <th class="px-4 py-2 text-left">Durasi</th>
                    <th class="px-4 py-2 text-left">Lokasi</th>
                    <th class="px-4 py-2 text-left">Catatan</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendens as $att)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $att->user->name ?? '—' }}</td>
                        <td class="px-4 py-2">{{ $att->checkIn_time ? $att->checkIn_time->format('d-m-Y') : '—' }}
                        <td class="px-4 py-2">{{ $att->checkIn_time ? $att->checkIn_time->format('H:i') : '—' }}
                        <td class="px-4 py-2">{{ $att->checkOut_time ? $att->checkOut_time->format('H:i') : '—' }}</td>
                        <td class="px-4 py-2">
                            @if($att->checkOut_time)
                                {{ round($att->checkIn_time->diffInMinutes($att->checkOut_time) / 60, 1) }} jam
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-2 text-xs">
                            @if($att->latitude && $att->longitude)
                                <a href="https://maps.google.com/?q={{ $att->latitude }},{{ $att->longitude }}"
                                   target="_blank" class="text-blue-600">
                                    Lihat di Peta
                                </a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">Tidak ada data absensi.</td>
                    </tr>
                @endforelse

                @if($att->note)
                    <span class="text-gray-800">{{ $att->note }}</span>
                @else
                    <span class="text-gray-500">-</span>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $attendens->appends(request()->query())->links() }}
    </div>
</div>
@endsection --}}

@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-4">

    <h1 class="text-2xl font-bold mb-6">📅 Kalender Absensi Karyawan</h1>

    <!-- Filter Bulan -->
    <div class="bg-white p-4 rounded shadow mb-6">
        <form method="GET" class="flex gap-4">
            <div>
                <label class="block text-sm font-medium">Pilih Bulan</label>
                <input type="month" name="month" value="{{ request('month', now()->format('Y-m')) }}"
                    class="border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm font-medium">Karyawan</label>
                <select name="user_id" class="border rounded px-2 py-1">
                    <option value="">Semua</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
            </div>
        </form>
    </div>

    <!-- Kalender Grid -->
    <div class="grid grid-cols-7 gap-4">

        @foreach($calendar as $day)
            <div class="bg-white p-3 rounded-xl shadow hover:shadow-lg transition cursor-pointer">

                <div class="font-semibold mb-1">
                    {{ $day['date']->format('d M') }}
                </div>

                @forelse($day['attendances'] as $att)
                    <div class="text-sm border-l-4 border-blue-500 pl-2 mb-2">
                        <div class="font-medium">{{ $att->user->name }}</div>

                        <div>
                            Masuk:
                            <span class="font-semibold">
                                {{ $att->checkIn_time?->format('H:i') ?? '—' }}
                            </span>
                        </div>

                        <div>
                            Pulang:
                            <span class="font-semibold">
                                {{ $att->checkOut_time?->format('H:i') ?? '—' }}
                            </span>
                        </div>

                        <div class="text-xs text-gray-600">
                            Catatan:
                            @if($att->note)
                                <span>{{ $att->note }}</span>
                            @else
                                <span>-</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-xs text-gray-400">Tidak ada absensi</div>
                @endforelse

            </div>
        @endforeach

    </div>

</div>
@endsection
