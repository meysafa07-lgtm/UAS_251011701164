<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Campaign Iklan - UAS Rekayasa Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .filter-select-bright {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border: 1.5px solid #93c5fd !important;
            border-radius: 8px !important;
            padding: 8px 12px !important;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.14) !important;
            transition: all 0.2s ease-in-out;
        }

        .filter-select-bright:focus {
            background-color: #ffffff !important;
            border-color: #2563eb !important;
            box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.25) !important;
            outline: none !important;
        }
    </style>
</head>
<body class="bg-light">
    <div class="d-flex flex-column flex-md-row min-vh-100">
        <!-- Sidebar Kiri -->
        <aside class="bg-dark text-white p-3 d-flex flex-column justify-content-between" style="min-width: 240px;">
            <div>
                <a href="{{ route('home') }}" class="text-white text-decoration-none d-block pb-3 mb-3 border-bottom border-secondary">
                    <span class="fs-5 fw-bold d-block">CampaignHub</span>
                    <small class="text-secondary">NIM 251011701164</small>
                </a>

                <div class="nav flex-column gap-2">
                    <a href="{{ route('home') }}" class="btn btn-primary text-start fw-semibold">
                        Halaman Publik
                    </a>
                    @auth
                        <a href="{{ route('campaigns.index') }}" class="btn btn-success text-start fw-semibold">
                            Kelola Data
                        </a>
                    @endauth
                </div>
            </div>

            <div class="pt-3 mt-4 border-top border-secondary">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100 fw-semibold">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light w-100 fw-semibold">Login Admin</a>
                @endauth
            </div>
        </aside>

        <!-- Konten Utama Kanan -->
        <div class="flex-grow-1 d-flex flex-column">
            <header class="bg-primary text-white py-4 px-4 mb-4">
                <h2 class="fw-bold mb-1">Daftar Campaign Iklan Produk</h2>
                <p class="mb-0 text-white-50 small">Informasi publik campaign iklan (ID Campaign, Nama Produk, Platform, Durasi, dan Biaya)</p>
            </header>

            <main class="container-fluid px-4 pb-5">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form id="filterForm" method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
                    <div class="col-md-5">
                        <select name="search" class="form-select filter-select-bright" onchange="this.form.submit()">
                            <option value="">Semua Produk / Campaign</option>
                            @foreach ($campaigns as $item)
                                <option value="{{ $item->nama_produk }}" {{ request('search') == $item->nama_produk ? 'selected' : '' }}>
                                    {{ $item->id_campaign }} - {{ $item->nama_produk }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <select name="platform" class="form-select filter-select-bright" onchange="this.form.submit()">
                            <option value="">Semua Platform</option>
                            @foreach ($platforms as $platform)
                                <option value="{{ $platform }}" {{ request('platform') == $platform ? 'selected' : '' }}>{{ $platform }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        @if (request('search') || request('platform'))
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 fw-semibold">Reset</a>
                        @else
                            <button type="button" class="btn btn-outline-secondary w-100" disabled>Otomatis</button>
                        @endif
                    </div>
                </form>

                <div class="row g-4">
                    @forelse ($campaigns as $campaign)
                        @php
                            $platformLower = strtolower($campaign->platform);
                            $badgeClass = 'bg-secondary';
                            if (str_contains($platformLower, 'instagram')) {
                                $badgeClass = 'bg-danger';
                            } elseif (str_contains($platformLower, 'tiktok')) {
                                $badgeClass = 'bg-dark';
                            } elseif (str_contains($platformLower, 'google')) {
                                $badgeClass = 'bg-primary';
                            } elseif (str_contains($platformLower, 'facebook')) {
                                $badgeClass = 'bg-info text-dark';
                            } elseif (str_contains($platformLower, 'youtube')) {
                                $badgeClass = 'bg-warning text-dark';
                            }
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0">
                                @if ($campaign->gambar)
                                    <img src="{{ asset('storage/' . $campaign->gambar) }}" class="card-img-top" alt="{{ $campaign->nama_produk }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <span>{{ $campaign->id_campaign }}</span>
                                    </div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $campaign->id_campaign }}</span>
                                        <span class="badge {{ $badgeClass }} px-2 py-1">{{ $campaign->platform }}</span>
                                    </div>
                                    <h5 class="card-title fw-bold">{{ $campaign->nama_produk }}</h5>
                                    <p class="card-text text-muted small mb-3">Durasi: <strong>{{ $campaign->durasi }}</strong></p>
                                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                                        <span class="text-muted small">Biaya</span>
                                        <span class="fw-bold text-success fs-6">Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center">Belum ada data campaign iklan yang tersedia.</div>
                        </div>
                    @endforelse
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>