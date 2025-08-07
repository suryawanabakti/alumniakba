@extends('components.layouts.master')

@push('styles')
<style>
    .alumni-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border-radius: 15px;
        overflow: hidden;
        height: 100%;
    }
    
    .alumni-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        text-decoration: none;
    }
    
    .alumni-avatar {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin: -60px auto 20px;
        display: block;
        position: relative;
        z-index: 2;
    }
    
    .card-header-custom {
       background: linear-gradient(135deg, #e53935 0%, #1e88e5 100%);
        height: 100px;
        position: relative;
    }
    
    .card-body-custom {
        padding: 80px 25px 25px;
        text-align: center;
        position: relative;
    }
    
    .alumni-name {
        font-size: 1.2rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    
    .alumni-nim {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    
    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .info-icon {
        width: 16px;
        height: 16px;
        margin-right: 8px;
        color: #667eea;
    }
    
    .ipk-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .ipk-excellent { background-color: #d4edda; color: #155724; }
    .ipk-good { background-color: #fff3cd; color: #856404; }
    .ipk-fair { background-color: #f8d7da; color: #721c24; }
    
    .prodi-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .prodi-ti { background-color: #e3f2fd; color: #1565c0; }
    .prodi-si { background-color: #e8f5e8; color: #2e7d32; }
    .prodi-bd { background-color: #fff3e0; color: #ef6c00; }
    .prodi-tif { background-color: #fce4ec; color: #c2185b; }
    
    .filter-section {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    
    .filter-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    
    .filter-select {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .filter-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .page-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .page-title {
        font-size: 2.5rem;
        font-weight: 700;
       background: linear-gradient(135deg, #e53935 0%, #1e88e5 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 10px;
    }
    
    .page-subtitle {
        color: #6c757d;
        font-size: 1.1rem;
    }
    
    .no-results {
        text-align: center;
        padding: 60px 20px;
        color: #6c757d;
    }
    
    .no-results-icon {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }
    
    .stats-counter {
        background: white;
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .stats-number {
        font-size: 2rem;
        font-weight: 700;
        color: #667eea;
        display: block;
    }
    
    .stats-label {
        color: #6c757d;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
 <div class="flex-grow-1 container mt-6">
        <!-- Page Header -->
        <section class="py-5" id="fakultas-list">
        <div class="page-header mt-4">
            <h1 class="page-title">🏆 Alumni Berprestasi</h1>
            <p class="page-subtitle">Kebanggaan Fakultas dengan Pencapaian Luar Biasa</p>
        </div>

        <!-- Statistics -->
        <!--<div class="row mb-4">-->
        <!--    <div class="col-md-3">-->
        <!--        <div class="stats-counter">-->
        <!--            <span class="stats-number" id="total-alumni">{{ count($prestasi) }}</span>-->
        <!--            <span class="stats-label">Total Alumni</span>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="col-md-3">-->
        <!--        <div class="stats-counter">-->
        <!--            <span class="stats-number" id="avg-ipk">-->
        <!--                {{ number_format($prestasi->avg('ipk'), 2) }}-->
        <!--            </span>-->
        <!--            <span class="stats-label">Rata-rata IPK</span>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="col-md-3">-->
        <!--        <div class="stats-counter">-->
        <!--            <span class="stats-number">{{ $prestasi->unique('prodi')->count() }}</span>-->
        <!--            <span class="stats-label">Program Studi</span>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--    <div class="col-md-3">-->
        <!--        <div class="stats-counter">-->
        <!--            <span class="stats-number">{{ $prestasi->unique('angkatan')->count() }}</span>-->
        <!--            <span class="stats-label">Angkatan</span>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="row align-items-end">
                <div class="col-md-3">
                    <label class="filter-title">
                        <svg class="info-icon me-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"></path>
                        </svg>
                        Filter Tahun lulus
                    </label>
                    <select id="filter-angkatan" class="form-select filter-select">
                        <option value="">Semua Tahun</option>
                        @foreach($prestasi->unique('angkatan')->sortBy('angkatan') as $data)
                            <option value="{{ $data->angkatan }}">Tahun lulus {{ $data->angkatan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="filter-title">Filter Program Studi</label>
                    <select id="filter-prodi" class="form-select filter-select">
                        <option value="">Semua Prodi</option>
                        @foreach($prestasi->unique('prodi')->sortBy('prodi') as $data)
                            <option value="{{ $data->prodi }}">{{ $data->prodi }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="filter-title">Filter IPK</label>
                    <select id="filter-ipk" class="form-select filter-select">
                        <option value="">Semua IPK</option>
                        <option value="3.5-4.0">IPK 3.5 - 4.0 (Cum Laude)</option>
                        <option value="3.0-3.49">IPK 3.0 - 3.49 (Sangat Baik)</option>
                        <option value="2.5-2.99">IPK 2.5 - 2.99 (Baik)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button id="reset-filter" class="btn btn-outline-secondary w-100 filter-select" style="height: 48px;">
                        <svg class="info-icon me-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"></path>
                        </svg>
                        Reset Filter
                    </button>
                </div>
            </div>
        </div>

        <!-- Alumni Cards -->
        <section id="alumni-list">
            <div class="row g-4" id="alumni-container">
                @foreach ($prestasi as $data)
                    <div class="col-lg-4 col-md-6 alumni-item" 
                         data-angkatan="{{ $data->angkatan }}" 
                         data-prodi="{{ $data->prodi }}" 
                         data-ipk="{{ $data->ipk }}">
                        <a href="#" class="text-decoration-none alumni-card card h-100" 
                           data-bs-toggle="modal" 
                           data-bs-target="#alumniModal{{ $data->id }}">
                            <div class="card-header-custom"></div>
                            <div class="card-body-custom">
                                <img src="{{ $data->avatar ? asset('storage/' . $data->avatar) : asset('images/default-avatar.png') }}" 
                                     alt="{{ $data->name }}" 
                                     class="alumni-avatar"
                                     onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                
                                <h5 class="alumni-name">{{ $data->name }}</h5>
                                <p class="alumni-nim">{{ $data->username }}</p>
                                
                                <div class="ipk-badge {{ $data->ipk >= 3.5 ? 'ipk-excellent' : ($data->ipk >= 3.0 ? 'ipk-good' : 'ipk-fair') }}">
                                    IPK {{ number_format($data->ipk, 2) }}
                                </div>
                                
                                <div class="text-start">
                                    <div class="info-item">
                                        <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path>
                                        </svg>
                                        <span class="prodi-badge {{ 
                                            $data->prodi == 'Teknik Informatika' ? 'prodi-ti' : 
                                            ($data->prodi == 'Sistem Informasi' ? 'prodi-si' : 
                                            ($data->prodi == 'Bisnis Digital' ? 'prodi-bd' : 'prodi-tif')) 
                                        }}">
                                            {{ $data->prodi }}
                                        </span>
                                    </div>
                                    
                                    <div class="info-item">
                                        <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span>Tahun lulus {{ $data->angkatan }}</span>
                                    </div>
                                    
                                    @if($data->no_telp)
                                    <div class="info-item">
                                        <svg class="info-icon" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                                        </svg>
                                        <span>{{ $data->no_telp }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Modal for each alumni -->
                    <div class="modal fade" id="alumniModal{{ $data->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                    <h5 class="modal-title">Detail Alumni</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-4 text-center">
                                            <img src="{{ $data->avatar ? asset('storage/' . $data->avatar) : asset('images/default-avatar.png') }}" 
                                                 alt="{{ $data->name }}" 
                                                 class="img-fluid rounded-circle mb-3"
                                                 style="width: 150px; height: 150px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-8">
                                            <h4>{{ $data->name }}</h4>
                                            <p class="text-muted">{{ $data->username }}</p>
                                            
                                            <div class="row">
                                                <div class="col-sm-6">
                                                    <strong>Program Studi:</strong><br>
                                                    <span class="prodi-badge {{ 
                                                        $data->prodi == 'Teknik Informatika' ? 'prodi-ti' : 
                                                        ($data->prodi == 'Sistem Informasi' ? 'prodi-si' : 
                                                        ($data->prodi == 'Bisnis Digital' ? 'prodi-bd' : 'prodi-tif')) 
                                                    }}">{{ $data->prodi }}</span>
                                                </div>
                                                <div class="col-sm-6">
                                                    <strong>IPK:</strong><br>
                                                    <span class="ipk-badge {{ $data->ipk >= 3.5 ? 'ipk-excellent' : ($data->ipk >= 3.0 ? 'ipk-good' : 'ipk-fair') }}">
                                                        {{ number_format($data->ipk, 2) }}
                                                    </span>
                                                </div>
                                            </div>
                                            
                                            <div class="row mt-3">
                                                <div class="col-sm-6">
                                                    <strong>Tahun lulus:</strong><br>
                                                    {{ $data->angkatan }}
                                                </div>
                                                @if($data->no_telp)
                                                <div class="col-sm-6">
                                                    <strong>No. Telepon:</strong><br>
                                                    <a href="tel:{{ $data->no_telp }}">{{ $data->no_telp }}</a>
                                                </div>
                                                @endif
                                            </div>
                                            
                                            @if($data->skill)
                                            <div class="mt-3">
                                                <strong>Keahlian:</strong><br>
                                                <p>{{ $data->skill }}</p>
                                            </div>
                                            @endif
                                            
                                            @if($data->organisasi)
                                            <div class="mt-3">
                                                <strong>Pengalaman Organisasi:</strong><br>
                                                <p>{{ $data->organisasi }}</p>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- No Results Message -->
            <div id="no-results" class="no-results" style="display: none;">
                <div class="no-results-icon">🔍</div>
                <h4>Tidak ada alumni yang ditemukan</h4>
                <p>Coba ubah filter pencarian Anda</p>
            </div>
        </section>
        </section>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterAngkatan = document.getElementById('filter-angkatan');
    const filterProdi = document.getElementById('filter-prodi');
    const filterIpk = document.getElementById('filter-ipk');
    const resetButton = document.getElementById('reset-filter');
    const alumniItems = document.querySelectorAll('.alumni-item');
    const noResults = document.getElementById('no-results');
    const totalAlumniCounter = document.getElementById('total-alumni');
    const avgIpkCounter = document.getElementById('avg-ipk');

    function filterAlumni() {
        const selectedAngkatan = filterAngkatan.value;
        const selectedProdi = filterProdi.value;
        const selectedIpk = filterIpk.value;
        
        let visibleCount = 0;
        let totalIpk = 0;
        
        alumniItems.forEach(item => {
            const angkatan = item.dataset.angkatan;
            const prodi = item.dataset.prodi;
            const ipk = parseFloat(item.dataset.ipk);
            
            let showItem = true;
            
            // Filter by angkatan
            if (selectedAngkatan && angkatan !== selectedAngkatan) {
                showItem = false;
            }
            
            // Filter by prodi
            if (selectedProdi && prodi !== selectedProdi) {
                showItem = false;
            }
            
            // Filter by IPK range
            if (selectedIpk) {
                const [minIpk, maxIpk] = selectedIpk.split('-').map(parseFloat);
                if (ipk < minIpk || ipk > maxIpk) {
                    showItem = false;
                }
            }
            
            if (showItem) {
                item.style.display = 'block';
                item.style.animation = 'fadeIn 0.5s ease-in';
                visibleCount++;
                totalIpk += ipk;
            } else {
                item.style.display = 'none';
            }
        });
        
        // Update counters
        totalAlumniCounter.textContent = visibleCount;
        avgIpkCounter.textContent = visibleCount > 0 ? (totalIpk / visibleCount).toFixed(2) : '0.00';
        
        // Show/hide no results message
        if (visibleCount === 0) {
            noResults.style.display = 'block';
        } else {
            noResults.style.display = 'none';
        }
    }
    
    function resetFilters() {
        filterAngkatan.value = '';
        filterProdi.value = '';
        filterIpk.value = '';
        
        alumniItems.forEach(item => {
            item.style.display = 'block';
            item.style.animation = 'fadeIn 0.5s ease-in';
        });
        
        noResults.style.display = 'none';
        
        // Reset counters to original values
        totalAlumniCounter.textContent = '{{ count($prestasi) }}';
        avgIpkCounter.textContent = '{{ number_format($prestasi->avg("ipk"), 2) }}';
    }
    
    // Event listeners
    filterAngkatan.addEventListener('change', filterAlumni);
    filterProdi.addEventListener('change', filterAlumni);
    filterIpk.addEventListener('change', filterAlumni);
    resetButton.addEventListener('click', resetFilters);
    
    // Add CSS animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
});
</script>
@endpush