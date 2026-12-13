<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Campaign Iklan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #f8fafc 50%, #dbeafe 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="py-4">
    <div class="container" style="max-width: 760px;">
        <div class="card shadow border-0 rounded-3 overflow-hidden">
            <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Tambah Data Campaign Iklan</h5>
                <a href="{{ route('campaigns.index') }}" class="btn btn-light btn-sm fw-semibold">Kembali</a>
            </div>
            <div class="card-body p-4 bg-white">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label for="id_campaign" class="form-label fw-semibold">ID Campaign</label>
                            <input type="text" name="id_campaign" id="id_campaign" value="{{ old('id_campaign') }}" placeholder="Contoh: CMP-004" class="form-control" required>
                        </div>
                        <div class="col-md-7">
                            <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                            <input type="text" name="nama_produk" id="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: Sepatu Lari Pro" class="form-control" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="platform" class="form-label fw-semibold">Platform</label>
                            <select name="platform" id="platform" class="form-select" required>
                                <option value="" disabled {{ old('platform') ? '' : 'selected' }}>-- Pilih Platform --</option>
                                <option value="Instagram Ads" {{ old('platform') == 'Instagram Ads' ? 'selected' : '' }}>Instagram Ads</option>
                                <option value="TikTok Ads" {{ old('platform') == 'TikTok Ads' ? 'selected' : '' }}>TikTok Ads</option>
                                <option value="Google Ads" {{ old('platform') == 'Google Ads' ? 'selected' : '' }}>Google Ads</option>
                                <option value="Facebook Ads" {{ old('platform') == 'Facebook Ads' ? 'selected' : '' }}>Facebook Ads</option>
                                <option value="YouTube Ads" {{ old('platform') == 'YouTube Ads' ? 'selected' : '' }}>YouTube Ads</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="durasi" class="form-label fw-semibold">Durasi</label>
                            <input type="text" name="durasi" id="durasi" value="{{ old('durasi') }}" placeholder="Contoh: 14 Hari" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="biaya" class="form-label fw-semibold">Biaya</label>
                            <div class="input-group">
                                <span class="input-group-text fw-semibold">Rp</span>
                                <input type="number" name="biaya" id="biaya" value="{{ old('biaya') }}" min="0" placeholder="500000" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="gambar" class="form-label fw-semibold">Gambar Produk</label>
                        <input type="file" name="gambar" id="gambar" accept="image/*" class="form-control" onchange="previewImage(event)">
                        <div id="preview-container" class="mt-3 d-none">
                            <p class="small text-muted mb-1">Pratinjau Gambar:</p>
                            <img id="preview-img" src="#" alt="Preview Gambar" class="rounded border shadow-sm" style="max-height: 160px; object-fit: cover;">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const input = event.target;
            const container = document.getElementById('preview-container');
            const img = document.getElementById('preview-img');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    container.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                container.classList.add('d-none');
            }
        }
    </script>
</body>
</html>