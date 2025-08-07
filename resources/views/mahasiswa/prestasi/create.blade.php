@extends('components.layouts.master') {{-- Sesuaikan path layout --}}

@section('title', 'Tambah Prestasi Baru')

@section('content')
    <div class="flex-grow-1 mt-3">
        <section id="prestasi-mahasiswa-create">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card">
                            <div class="card-header">
                                <h4>Tambah Prestasi Baru</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('prestasi-mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="judul" class="form-label">Judul Prestasi <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                                        @error('judul')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="file" class="form-label">File Pendukung (Opsional)</label>
                                        <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file">
                                        <small class="form-text text-muted">Format: PDF, JPG, PNG, DOC, DOCX. Maks: 5MB.</small>
                                        @error('file')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <a href="{{ route('prestasi-mahasiswa.index') }}" class="btn btn-secondary me-2">Batal</a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Simpan Prestasi
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endpush