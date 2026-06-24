<?php

namespace App\Http\Controllers;

use App\Models\DocumentationFile;
use Illuminate\Http\Request;

class DocumentationFileController extends Controller
{
    public function index()
    {
        $files = DocumentationFile::latest()->get();
        return view('documentation_files', compact('files'));
    }

    public function store(Request $request)
    {
        // Validasi mendukung PDF, DOCX, dan Gambar
        $request->validate([
            'title' => 'required|string|max:100',
            'attachment' => 'required|mimes:pdf,docx,png,jpg,jpeg|max:5120', // Maks 5MB
        ]);

        $file = $request->file('attachment');

        // Dapatkan ekstensi file untuk disimpan ke DB
        $extension = $file->getClientOriginalExtension();

        // Tentukan folder berdasarkan jenis file secara otomatis
        $folder = in_array($extension, ['pdf', 'docx']) ? 'documents' : 'images';
        $path = $file->store($folder, 'public');

        DocumentationFile::create([
            'title' => $request->title,
            'file_path' => $path,
            'file_type' => $extension,
        ]);

        return redirect()->back()->with('success', 'File berhasil diunggah!');
    }
}
