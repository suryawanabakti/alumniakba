@extends('components.layouts.master') {{-- Sesuaikan dengan path layout master Anda --}}

@section('title', 'Prestasi Saya') {{-- Contoh judul halaman --}}

@section('content')
    <div class="flex-grow-1 mt-3"> {{-- Saya ubah mt-6 jadi mt-3, sesuaikan jika perlu --}}
        <section id="fakultas-detail" class="mt-6"> {{-- ID lebih deskriptif --}}
            <div class="container mt-3"> {{-- Tambahkan container atau styling yang sesuai --}}
                <div class="row mb-3">
                    <div class="col">
                        <h2>Daftar Prestasi Saya</h2>
                    </div>
                    <div class="col text-end">
                        <a href="{{ route('prestasi-mahasiswa.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Prestasi
                        </a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($prestasiMahasiswas->isEmpty())
                    <div class="alert alert-info">
                        Anda belum memiliki data prestasi. Silakan tambahkan prestasi baru.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Judul Prestasi</th>
                                    <th scope="col">File</th>
                                    <th scope="col">Tanggal Upload</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($prestasiMahasiswas as $index => $prestasi)
                                    <tr>
                                        <th scope="row">{{ $prestasiMahasiswas->firstItem() + $index }}</th>
                                        <td>{{ $prestasi->judul }}</td>
                                        <td>
                                            @if ($prestasi->file)
                                                <a href="{{ Storage::url($prestasi->file) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye"></i> Lihat File
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $prestasi->created_at->format('d M Y, H:i') }}</td>
                                        <td>
                                            <a href="{{ route('prestasi-mahasiswa.edit', $prestasi->id) }}" class="btn btn-sm btn-warning me-1">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('prestasi-mahasiswa.destroy', $prestasi->id) }}" method="POST" style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus prestasi ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $prestasiMahasiswas->links() }} {{-- Paginasi --}}
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection

@push('styles')
    {{-- Jika Anda menggunakan Font Awesome dari CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    {{-- Tambahkan CSS custom jika perlu --}}
    <style>
        /* CSS kustom Anda */
    </style>
@endpush

@push('scripts')
    {{-- Tambahkan JS custom jika perlu --}}
    <script>
        // JS kustom Anda
    </script>
@endpush