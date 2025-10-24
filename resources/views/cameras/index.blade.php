@extends('layouts.app')

@section('content')
<div class="container py-4">
    {{-- Judul Halaman --}}
    <h2 class="mb-4 fw-bold text-center">📹 Dashboard CCTV</h2>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form Tambah Kamera --}}
    <div class="card mb-4 p-4 shadow-sm border-0 rounded-4">
        <form method="POST" action="{{ route('camera.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Nama Kamera</label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Kamera Utama Gedung A">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Lokasi / Gedung</label>
                    <input type="text" name="location" class="form-control" required placeholder="Contoh: Gedung A">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">IP Address</label>
                    <input type="text" name="ip_address" class="form-control" required placeholder="192.168.x.x">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold">Embed URL (Opsional)</label>
                    <input type="text" name="embed_url" class="form-control" placeholder="Contoh: http://localhost:8080/xxx/mjpeg/nama">
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary px-4">Tambah Kamera</button>
            </div>
        </form>
    </div>

    {{-- Filter Lokasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-semibold mb-0">Daftar Kamera Aktif</h4>
        <div class="d-flex align-items-center">
            <label class="me-2 fw-semibold text-muted">Filter lokasi:</label>
            <select id="locationFilter" class="form-select" style="width: 200px;">
                <option value="all">Semua Lokasi</option>
                @foreach ($locations as $loc)
                    <option value="{{ strtolower($loc->location) }}">{{ $loc->location }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Grid Kamera --}}
    <div class="row g-4" id="cameraGrid">
        @forelse ($cameras as $camera)
            <div class="col-md-6 camera-card" data-location="{{ strtolower($camera->location) }}">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="ratio ratio-16x9 bg-dark">
                        @if ($camera->embed_url)
                            <iframe 
                                src="{{ $camera->embed_url }}" 
                                allowfullscreen
                                class="w-100 h-100 border-0"
                                style="object-fit: contain;">
                            </iframe>
                        @else
                            <div class="d-flex align-items-center justify-content-center text-white h-100">
                                <span>Tidak ada stream</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <h5 class="card-title mb-1">{{ $camera->name }}</h5>
                        <p class="text-muted mb-0 small">
                            {{ $camera->location }} • {{ $camera->ip_address }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5">
                <p>Belum ada kamera terdaftar.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- Script Filter Lokasi --}}
<script>
document.getElementById('locationFilter').addEventListener('change', function() {
    const selected = this.value.toLowerCase();
    const cards = document.querySelectorAll('.camera-card');

    cards.forEach(card => {
        const loc = card.getAttribute('data-location').toLowerCase();
        card.style.display = (selected === 'all' || loc === selected) ? 'block' : 'none';
    });
});
</script>
@endsection
