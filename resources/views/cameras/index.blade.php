@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #0d1117;
    }
    .card {
        transition: all 0.2s ease-in-out;
        border: none;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.25);
    }
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #ced4da;
    }
    .btn-primary {
        background-color: #0d6efd;
        border: none;
        border-radius: 10px;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
    }
    .camera-card .card-body {
        background-color: #f8f9fa;
    }
    .ratio {
        background-color: #000;
    }
    .text-light-title {
        color: #f1f1f1;
    }
    .btn-delete {
        background-color: #dc3545;
        border: none;
        color: #fff;
        border-radius: 10px;
        transition: 0.2s;
    }
    .btn-delete:hover {
        background-color: #bb2d3b;
    }
    .video-box {
        position: relative;
        background-color: #000;
        border-radius: 10px 10px 0 0;
        overflow: hidden;
    }
    .video-box iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: none;
        border-radius: 10px 10px 0 0;
    }
    .video-box .spinner-border {
        position: absolute;
        z-index: 2;
    }
</style>

<div class="container-fluid py-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-semibold text-light-title text-uppercase tracking-wide">📹 Monitoring Kamera</h4>
        <select id="filterLocation" class="form-select w-auto shadow-sm">
            <option value="">Semua Lokasi</option>
            @php
                $locations = $cameras->pluck('location')->unique();
            @endphp
            @foreach ($locations as $loc)
                <option value="{{ $loc }}">{{ $loc }}</option>
            @endforeach
        </select>
    </div>

    {{-- Form Tambah Kamera --}}
    <div class="card mb-4 p-4 shadow-sm border-0 rounded-4">
        <h5 class="fw-semibold mb-3">➕ Tambah Kamera Baru</h5>
        <form method="POST" action="{{ route('cameras.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Nama Kamera</label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Kamera Utama Gedung A">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Lokasi / Gedung</label>
                    <input type="text" name="location" class="form-control" required placeholder="Contoh: Gedung A">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">IP Address</label>
                    <input type="text" name="ip_address" class="form-control" required placeholder="192.168.x.x">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Embed URL (Opsional)</label>
                    <input type="text" name="embed_url" class="form-control" placeholder="http://localhost:8080/...">
                </div>
            </div>
            <div class="mt-3 text-end">
                <button type="submit" class="btn btn-primary px-4">Tambah Kamera</button>
            </div>
        </form>
    </div>

    {{-- Grid Kamera --}}
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="cameraGrid">
        @foreach ($cameras as $camera)
        <div class="col camera-card" data-location="{{ $camera->location }}">
            <div class="card shadow-sm rounded-4 overflow-hidden h-100 border-0">
                <div class="ratio ratio-16x9 video-box d-flex align-items-center justify-content-center">
                    @if ($camera->embed_url)
                        <iframe src="{{ $camera->embed_url }}" allowfullscreen loading="lazy"></iframe>
                        <div class="spinner-border text-light" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    @else
                        <div class="text-center text-light">
                            <i class="bi bi-play-circle display-3 opacity-75"></i>
                            <p class="mt-2 small text-secondary">Tidak ada preview</p>
                        </div>
                    @endif
                </div>
                <div class="card-body text-center bg-light">
                    <h6 class="fw-bold mb-1 text-dark text-uppercase">{{ $camera->location }}</h6>
                    <p class="text-muted small mb-2">{{ $camera->name }}</p>
                    <div class="d-flex justify-content-center align-items-center gap-2">
                        <a href="{{ route('cameras.fullscreen', $camera->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">Lihat</a>
                        <form method="POST" action="{{ route('cameras.destroy', $camera->id) }}" 
                              class="d-inline" 
                              onsubmit="return confirm('Yakin ingin menghapus kamera ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-delete">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
document.getElementById('filterLocation').addEventListener('change', function() {
    const selected = this.value.toLowerCase();
    document.querySelectorAll('.camera-card').forEach(card => {
        const loc = card.dataset.location.toLowerCase();
        card.style.display = !selected || loc.includes(selected) ? '' : 'none';
    });
});

// Hilangkan spinner setelah iframe berhasil dimuat
document.querySelectorAll('iframe').forEach(iframe => {
    iframe.addEventListener('load', () => {
        const spinner = iframe.parentElement.querySelector('.spinner-border');
        if (spinner) spinner.remove();
    });
});
</script>
@endsection
