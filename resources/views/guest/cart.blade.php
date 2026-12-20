@extends('layouts.guest.app')

@section('title', 'Keranjang Belanja - LaFemme Florist')

@section('content')
<section class="section" style="padding-top: 120px; min-height: 75vh;">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Keranjang Belanja</h2>
      <a href="{{ route('home') }}#shop" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
        ← Lanjut Belanja
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success rounded-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
    @endif

    @if(session('checkout_success'))
      <div class="alert alert-success rounded-4 p-4 border-0 shadow-sm">
        <h5 class="fw-bold mb-1">🎉 {{ session('checkout_success') }}</h5>
        @if(session('last_order'))
          <p class="mb-1">Atas nama: <strong>{{ session('last_order.nama_penerima') }}</strong> ({{ session('last_order.no_hp') }})</p>
          <p class="mb-1">Alamat kirim: {{ session('last_order.alamat') }}</p>
          <p class="mb-0">Total bayar: <strong style="color: #b54865;">Rp {{ number_format(session('last_order.total'), 0, ',', '.') }}</strong></p>
        @endif
      </div>
    @endif

    @if(count($cart) > 0)
      <div class="row g-4">
        <!-- Daftar Produk -->
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead>
                  <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th style="width: 120px;">Qty</th>
                    <th>Subtotal</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($cart as $id => $item)
                    <tr>
                      <td>
                        <div class="d-flex align-items-center gap-2">
                          <img src="{{ $item['image'] ? asset('storage/' . $item['image']) : asset('assets-guest/img/hero-bouquet.jpg') }}"
                               alt="{{ $item['name'] }}"
                               style="width: 55px; height: 55px; object-fit: cover;" class="rounded-3">
                          <span class="fw-semibold">{{ $item['name'] }}</span>
                        </div>
                      </td>
                      <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                      <td>
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex gap-1">
                          @csrf
                          @method('PUT')
                          <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="form-control form-control-sm">
                          <button type="submit" class="btn btn-sm btn-outline-secondary">Ok</button>
                        </form>
                      </td>
                      <td class="fw-semibold">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</td>
                      <td>
                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2">Hapus</button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <div class="d-flex justify-content-end pt-3 border-top mt-3">
              <h5 class="mb-0">Total: <span style="color: #b54865;">Rp {{ number_format($total, 0, ',', '.') }}</span></h5>
            </div>
          </div>
        </div>

        <!-- Form Checkout -->
        <div class="col-lg-5">
          <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-3">Data Pengiriman & Checkout</h5>
            <form action="{{ route('cart.checkout') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label small fw-semibold">Nama Penerima</label>
                <input type="text" name="nama_penerima" class="form-control rounded-3"
                       value="{{ Auth::check() ? Auth::user()->name : old('nama_penerima') }}" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control rounded-3" placeholder="08xxxxxxxxxx" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Alamat Pengiriman</label>
                <textarea name="alamat" rows="3" class="form-control rounded-3" placeholder="Masukkan alamat lengkap..." required></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Catatan Kartu Ucapan (Opsional)</label>
                <textarea name="catatan" rows="2" class="form-control rounded-3" placeholder="Contoh: Happy Graduation!"></textarea>
              </div>
              <button type="submit" class="btn w-100 rounded-pill text-white py-2 fw-semibold" style="background-color: #b54865;">
                Checkout Sekarang (Rp {{ number_format($total, 0, ',', '.') }})
              </button>
            </form>
          </div>
        </div>
      </div>
    @else
      <div class="text-center py-5 bg-white rounded-4 shadow-sm">
        <p class="text-muted mb-3">Keranjang belanja kamu masih kosong.</p>
        <a href="{{ route('home') }}#shop" class="btn rounded-pill text-white px-4" style="background-color: #b54865;">
          Lihat Katalog Bunga
        </a>
      </div>
    @endif
  </div>
</section>
@endsection