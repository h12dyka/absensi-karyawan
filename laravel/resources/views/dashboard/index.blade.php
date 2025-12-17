@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h2 class="text-2xl font-bold mb-4">Attendence</h2>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        {{-- Waktu Real-time --}}
        <div class="mb-4 p-3 bg-blue-50 rounded">
            <p class="text-sm text-gray-600">
                Current Time: <strong id="realtime-clock" class="text-blue-600"></strong>
            </p>
            <p class="text-sm text-gray-600 mt-1">
                <span id="realtime-date"></span>
            </p>
        </div>

        @php
            $today = $todayAttendens;
            $now = \Carbon\Carbon::now('Asia/Jakarta');
        @endphp

        {{-- Status Absensi --}}
        @if(!$today)
            <p class="mb-4">Not attendence today.</p>
            <button id="clockInBtn" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded">
                Clcok In
            </button>
        @elseif(!$today->checkOut_time)
            <p class="mb-2">
                ✅ Has clocked in on:
                <strong>{{ $today->checkIn_time->format('H:i') }}</strong>
            </p>
            <button id="clockOutBtn" class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded">
                Clock Out
            </button>
        @else
            <div class="bg-green-50 p-4 rounded">
                <p class="text-green-800 font-medium">✅ today's attendance is complete!</p>
                <p class="mt-2">
                    Clock In: <strong>{{ $today->checkIn_time->format('H:i') }}</strong> |
                    Clock Out: <strong>{{ $today->checkOut_time->format('H:i') }}</strong>
                </p>
            </div>
        @endif
    </div>

    <!-- Riwayat Absensi -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-xl font-bold mb-4">Attendence History</h3>

        @if(isset($recentAttendens) && !$recentAttendens->isEmpty())
            <table class="min-w-full bg-white border rounded-lg shadow-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="px-4 py-2 border">Date</th>
                        <th class="px-4 py-2 border">Clock In</th>
                        <th class="px-4 py-2 border">Clock Out</th>
                        <th class="px-4 py-2 border">Duration</th>
                        {{-- <th class="px-4 py-2 border">Status</th>
                        <th class="px-4 py-2 border">Status Pulang</th> --}}
                        <th class="px-4 py-2 text-left">Aksi</th>
                        <th class="px-4 py-2 text-left">Note</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentAttendens as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2 text-center">
                                {{ $item->created_at->format('d-m-Y') }}
                            </td>

                            <td class="border px-4 py-2 text-center">
                                {{ $item->checkIn_time ? $item->checkIn_time->format('H:i') : '-' }}
                            </td>

                            <td class="border px-4 py-2 text-center">
                                {{ $item->checkOut_time ? $item->checkOut_time->format('H:i') : '-' }}
                            </td>

                            <td class="border px-4 py-2 text-center">
                                @if($item->checkIn_time && $item->checkOut_time)
                                    {{ $item->checkIn_time->diff($item->checkOut_time)->format('%H jam %I menit') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-2 text-center">
                                <button 
                                    class="bg-yellow-500 text-white px-3 py-1 rounded text-sm"
                                    onclick="openEditModal({{ $item->id }}, '{{ $item->checkIn_time }}', '{{ $item->checkOut_time }}', '{{ $item->note }}')"
                                >
                                    Edit
                                </button>
                            </td>

                            {{-- STATUS MASUK --}}
                            {{-- <td class="border px-4 py-2 text-center">

                                @if($item->status)
                                    <span class="px-2 py-1 rounded-full text-sm 
                                        {{ $item->status === 'Tepat Waktu' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $item->status }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td> --}}

                            {{-- STATUS PULANG --}}
                            {{-- <td class="border px-4 py-2 text-center">
                                @if($item->status_pulang)
                                    <span class="px-2 py-1 rounded-full text-sm
                                        {{ $item->status_pulang === 'Pulang Tepat' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $item->status_pulang }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td> --}}

                            <td class="px-4 py-2 text-left">
                                @if($item->note)
                                    <span class="text-gray-800">{{ $item->note }}</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-500">No attendance record for today.</p>
        @endif
    </div>

    <!-- Modal Edit Note -->
    <div id="editModal"
        class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center hidden">
        <div class="bg-white p-6 rounded-lg shadow-xl w-96">

            <h3 class="text-xl font-bold mb-4">Edit Absensi</h3>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <label class="block mb-2 text-sm">Clock In</label>
                <input type="time" name="checkIn_time" id="editClockIn"
                    class="w-full border p-2 rounded mb-3">

                <label class="block mb-2 text-sm">Clock Out</label>
                <input type="time" name="checkOut_time" id="editClockOut"
                    class="w-full border p-2 rounded mb-3">

                <label class="block mb-2 text-sm">Catatan (max 100 karakter)</label>
                <textarea name="note" id="editNote" maxlength="100"
                    class="w-full border p-2 rounded mb-4"></textarea>

                <div class="flex justify-end gap-2">
                    <button type="button"
                            onclick="closeEditModal()"
                            class="px-3 py-2 bg-gray-400 text-white rounded">
                        Tutup
                    </button>

                    <button type="submit"
                            class="px-3 py-2 bg-blue-600 text-white rounded">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>


<script>
// Update jam real-time
function updateRealTimeClock() {
    const now = new Date();
    
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    const timeString = `${hours}:${minutes}:${seconds}`;
    
    const clockElement = document.getElementById('realtime-clock');
    if (clockElement) {
        clockElement.textContent = timeString;
    }
    
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const dateString = now.toLocaleDateString('id-ID', options);
    const dateElement = document.getElementById('realtime-date');
    if (dateElement) {
        dateElement.textContent = dateString;
    }
}

updateRealTimeClock();
setInterval(updateRealTimeClock, 1000);

// Absensi
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    async function submitAttendens(url) {
        if (!navigator.geolocation) {
            alert('❌ Browser tidak mendukung geolocation!');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const payload = {
                    latitude: pos.coords.latitude,
                    longitude: pos.coords.longitude,
                };
                sendRequest(url, payload);
            },
            (err) => {
                console.error(err);
                alert('⚠️ Gagal mendapatkan lokasi.');
                sendRequest(url, {});
            }
        );
    }

    async function sendRequest(url, data) {
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            const result = await res.json();

            if (result.success) {
                alert('✅ ' + result.message);
                location.reload();
            } else {
                alert('❌ ' + result.message);
            }
        } catch (e) {
            console.error(e);
            alert('❌ Gagal mengirim data.');
        }
    }

    document.getElementById('clockInBtn')?.addEventListener('click', () => {
        submitAttendens("{{ route('attendens.clockIn') }}");
    });

    document.getElementById('clockOutBtn')?.addEventListener('click', () => {
        submitAttendens("{{ route('attendens.clockOut') }}");
    });
});
</script>

<script>
    window.openEditModal = function (id, checkIn, checkOut, note) {
        document.getElementById("editModal").classList.remove("hidden");

        const form = document.getElementById("editForm");
        form.action = "/attendens/" + id;

        document.getElementById("editClockIn").value = checkIn ? checkIn.substring(11,16) : '';
        document.getElementById("editClockOut").value = checkOut ? checkOut.substring(11,16) : '';
        document.getElementById("editNote").value = note ?? '';
    };

        window.closeEditModal = function () {
        document.getElementById("editModal").classList.add("hidden");
    };
</script>


@endsection