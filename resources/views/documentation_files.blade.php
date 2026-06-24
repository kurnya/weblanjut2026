@extends('app')

@section('title', 'Documentation Files')

@section('content')

<form action="/documentations" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama Dokumen/Gambar</label>
        <input type="text" name="title" class="mt-1 block w-full border rounded p-2" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Pilih File (PDF, DOCX, PNG, JPG - Maks 5MB)</label>
        <input type="file" name="attachment" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Unggah File</button>
</form>


<!-- Tugas -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-10">
    @forelse($files as $file)
    <div class="border rounded-lg overflow-hidden bg-white shadow-sm flex flex-col justify-between">

        @if(in_array($file->file_type, ['png', 'jpg', 'jpeg']))
        <img src="{{ asset('storage/' . $file->file_path) }}" alt="Pratinjau" class="w-full h-40 object-cover">

        @else
        <div class="w-full h-40 bg-gray-100 flex flex-col items-center justify-center p-4">
            <span class="text-4xl">📄</span>
            <span class="text-xs font-bold uppercase mt-2 px-2 py-0.5 bg-red-200 text-red-800 rounded">
                {{ $file->file_type }}
            </span>
        </div>
        @endif

        <div class="p-4">
            <p class="font-semibold text-gray-800 truncate">{{ $file->title }}</p>

            <a href="{{ asset('storage/' . $file->file_path) }}" target="_blank" class="mt-3 block text-center bg-gray-800 hover:bg-gray-900 text-white text-xs py-2 rounded font-medium">
                🔍 Lihat / Unduh File
            </a>
        </div>
    </div>
    @empty
    <p class="text-gray-500 italic col-span-3 text-center py-4">Belum ada file yang diunggah.</p>
    @endforelse
</div>

@endsection