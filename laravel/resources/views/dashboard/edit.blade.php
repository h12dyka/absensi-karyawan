@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-6 rounded-lg shadow mb-6">
        <h2 class="text-2xl font-bold mb-4">Edit Attendance Note</h2>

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

        <form action="{{ route('dashboard.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="note" class="block text-gray-700 font-medium mb-2">Note:</label>
                <textarea id="note" name="note" rows="4" class="w-full p-3 border border-gray-300 rounded" placeholder="Enter your note here...">{{ old('note', $attendance->note) }}</textarea>
            </div>

            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded">
                    Update Note
                </button>
            </div>
        </form>
    </div>