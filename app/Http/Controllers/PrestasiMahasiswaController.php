<?php

namespace App\Http\Controllers;

use App\Models\PrestasiMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log; // Untuk debugging jika perlu

class PrestasiMahasiswaController extends Controller
{
    public function __construct()
    {
        // Pastikan hanya user yang terautentikasi yang bisa akses
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource for the authenticated user.
     */
    public function index()
    {
        $prestasiMahasiswas = PrestasiMahasiswa::where('user_id', Auth::id())
            ->latest() // Tampilkan yang terbaru dulu
            ->paginate(10); // Paginasi jika banyak data

        // Menggunakan path view yang Anda berikan di pertanyaan
        return view('mahasiswa.prestasi.index', compact('prestasiMahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.prestasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120', // Maks 5MB
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            // Simpan file di storage/app/public/prestasi_files
            // Jangan lupa jalankan `php artisan storage:link`
            $filePath = $request->file('file')->store('prestasi_files', 'public');
        }

        PrestasiMahasiswa::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'file' => $filePath,
        ]);

        return redirect()->route('prestasi-mahasiswa.index')
            ->with('success', 'Prestasi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PrestasiMahasiswa $prestasiMahasiswa)
    {
        // Otorisasi: Pastikan mahasiswa hanya bisa edit prestasinya sendiri
        if ($prestasiMahasiswa->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan untuk mengedit prestasi ini.');
        }
        return view('mahasiswa.prestasi.edit', compact('prestasiMahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PrestasiMahasiswa $prestasiMahasiswa)
    {
        // Otorisasi
        if ($prestasiMahasiswa->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan untuk memperbarui prestasi ini.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
        ]);

        $dataToUpdate = ['judul' => $request->judul];

        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($prestasiMahasiswa->file && Storage::disk('public')->exists($prestasiMahasiswa->file)) {
                Storage::disk('public')->delete($prestasiMahasiswa->file);
            }
            // Simpan file baru
            $filePath = $request->file('file')->store('prestasi_files', 'public');
            $dataToUpdate['file'] = $filePath;
        } elseif ($request->boolean('remove_file')) { // Tambahkan opsi untuk menghapus file tanpa mengganti
            if ($prestasiMahasiswa->file && Storage::disk('public')->exists($prestasiMahasiswa->file)) {
                Storage::disk('public')->delete($prestasiMahasiswa->file);
            }
            $dataToUpdate['file'] = null;
        }


        $prestasiMahasiswa->update($dataToUpdate);

        return redirect()->route('prestasi-mahasiswa.index')
            ->with('success', 'Prestasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PrestasiMahasiswa $prestasiMahasiswa)
    {
        // Otorisasi
        if ($prestasiMahasiswa->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan untuk menghapus prestasi ini.');
        }

        // Hapus file dari storage jika ada
        if ($prestasiMahasiswa->file && Storage::disk('public')->exists($prestasiMahasiswa->file)) {
            Storage::disk('public')->delete($prestasiMahasiswa->file);
        }

        $prestasiMahasiswa->delete();

        return redirect()->route('prestasi-mahasiswa.index')
            ->with('success', 'Prestasi berhasil dihapus.');
    }
}
