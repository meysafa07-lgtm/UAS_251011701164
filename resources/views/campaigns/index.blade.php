<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Campaign Iklan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        /* Membuat kotak Show entries & Search di DataTables lebih terang dan menonjol */
        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border: 1.5px solid #93c5fd !important;
            border-radius: 8px !important;
            padding: 5px 12px !important;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15) !important;
            transition: all 0.2s ease-in-out;
        }

        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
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
                <a href="{{ route('campaigns.index') }}" class="text-white text-decoration-none d-block pb-3 mb-3 border-bottom border-secondary">
                    <span class="fs-5 fw-bold d-block">CampaignHub</span>
                    <small class="text-secondary">NIM 251011701164</small>
                </a>

                <div class="small text-uppercase text-secondary fw-bold mb-2 px-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Menu Utama</div>
                <div class="nav flex-column gap-2 mb-4">
                    <a href="{{ route('home') }}" class="btn btn-outline-light text-start" target="_blank">
                        Halaman Publik
                    </a>
                    <a href="{{ route('campaigns.index') }}" class="btn btn-primary text-start fw-semibold">
                        Kelola Data
                    </a>
                </div>

                <div class="small text-uppercase text-secondary fw-bold mb-2 px-1" style="font-size: 0.7rem; letter-spacing: 0.05em;">Aksi Data</div>
                <div class="nav flex-column gap-2">
                    <a href="{{ route('campaigns.create') }}" class="btn btn-success text-start fw-semibold">
                        + Tambah Data
                    </a>
                    <a href="{{ route('campaigns.export.pdf') }}" class="btn btn-secondary text-start fw-semibold">
                        Export PDF
                    </a>
                </div>
            </div>

            <div class="pt-3 mt-4 border-top border-secondary">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 fw-semibold">Logout</button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama Kanan -->
        <main class="flex-grow-1 p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @php
                $totalCampaign = $campaigns->count();
                $totalBiaya = $campaigns->sum('biaya');
                $platformTerbanyak = $campaigns->groupBy('platform')->sortByDesc->count()->keys()->first() ?? '-';
            @endphp

            <!-- Kartu Ringkasan Statistik -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm border-start border-primary border-4 h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold text-uppercase">Total Campaign</div>
                            <div class="fs-4 fw-bold text-dark mt-1">{{ $totalCampaign }} Campaign</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm border-start border-success border-4 h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold text-uppercase">Total Biaya Iklan</div>
                            <div class="fs-4 fw-bold text-success mt-1">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm border-start border-warning border-4 h-100">
                        <div class="card-body">
                            <div class="text-muted small fw-semibold text-uppercase">Platform Terbanyak</div>
                            <div class="fs-4 fw-bold text-dark mt-1">{{ $platformTerbanyak }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Daftar Data Campaign Iklan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="campaignTable" class="table table-bordered table-striped align-middle w-100">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>ID Campaign</th>
                                    <th>Gambar</th>
                                    <th>Nama Produk</th>
                                    <th>Platform</th>
                                    <th>Durasi</th>
                                    <th>Biaya</th>
                                    <th style="min-width: 130px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($campaigns as $index => $campaign)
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
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $campaign->id_campaign }}</strong></td>
                                        <td>
                                            @if ($campaign->gambar)
                                                <img src="{{ asset('storage/' . $campaign->gambar) }}" alt="{{ $campaign->nama_produk }}" width="64" height="48" style="object-fit: cover; border-radius: 4px;">
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                        <td>{{ $campaign->nama_produk }}</td>
                                        <td>
                                            <span class="badge {{ $badgeClass }} px-2 py-1">{{ $campaign->platform }}</span>
                                        </td>
                                        <td>{{ $campaign->durasi }}</td>
                                        <td>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('campaigns.edit', $campaign->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#campaignTable').DataTable({
                language: {
                    searchPlaceholder: "Cari produk, ID, platform..."
                }
            });
        });
    </script>
</body>
</html>