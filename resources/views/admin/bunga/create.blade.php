@extends('layouts.admin.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge-pink text-uppercase">Bunga</span>
            <h2 class="fw-bold mt-2 mb-1">Tambah Bunga Baru</h2>
            <p class="text-muted small">Tambahkan produk bunga baru ke dalam katalog Lafemme Florist.</p>
        </div>
        <a href="{{ route('bunga.index') }}" class="btn btn-outline-secondary rounded-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-custom">
                <h5 class="fw-bold mb-3"><i class="bi bi-flower1 text-danger me-2"></i> Form Informasi Bunga</h5>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('bunga.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="kategori_id" class="form-label">Kategori</label>
                        <select name="kategori_id" id="kategori_id"
                            class="form-select @error('kategori_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $kat)
                                <option value="{{ $kat->kategori_id }}" {{ old('kategori_id') == $kat->kategori_id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nama_bunga" class="form-label">Nama Bunga</label>
                        <input type="text" name="nama_bunga" id="nama_bunga"
                            class="form-control @error('nama_bunga') is-invalid @enderror" value="{{ old('nama_bunga') }}"
                            placeholder="Contoh: Mawar Merah" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga"
                                class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}"
                                placeholder="50000" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" name="stok" id="stok"
                                class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok') }}"
                                placeholder="10" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">Deskripsi Bunga</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control"
                            placeholder="Deskripsi singkat bunga...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="images" class="form-label">Galeri Foto Bunga <span class="text-muted small">(Bisa pilih lebih dari 1 foto)</span></label>
                        <input type="file" name="images[]" id="images" class="form-control @error('images.*') is-invalid @enderror" multiple accept="image/*">
                        <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB per foto.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('bunga.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-pink">Simpan Bunga</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection