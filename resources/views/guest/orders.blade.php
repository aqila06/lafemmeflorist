@extends('layouts.guest.app')

@section('title', 'Pesanan Saya - LaFemme Florist')

@section('content')
<section class="section" style="padding-top: 120px; min-height: 75vh;">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="section-title mb-0">Pesanan Saya</h2>
      <a href="{{ route('home') }}#shop" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
        ← Kembali Belanja
      </a>
    </div>

    @if(session('success'))
      <div class="alert alert-success rounded-pill text-center">{{ session('success') }}</div>
    @endif

    @forelse($orders as $order)
      @php
        $badgeColor = match($order->status) {
            'Pending'   => 'bg-secondary',
            'Dirangkai' => 'bg-warning text-dark',
            'Dikirim'   => 'bg-info text-dark',
            'Selesai'   => 'bg-success',
            default     => 'bg-secondary',
        };
      @endphp

      <div class="card border-0 shadow-sm rounded-4 p-4 mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-3 gap-2">
          <div>
            <span class="fw-bold">Order #{{ $order->order_id }}</span>
            <span class="text-muted small ms-2">{{ $order->created_at->format('d M Y, H:i') }}</span>
          </div>
          <span class="badge rounded-pill px-3 py-2 {{ $badgeColor }}">
            {{ $order->status }}
          </span>
        </div>

        <div class="row g-3">
          <div class="col-md-7">
            @foreach($order->items as $item)
              <div class="d-flex align-items-center gap-3 mb-2">
                <img src="{{ $item->bunga?->images->first() ? asset('storage/' . $item->bunga->images->first()->image_path) : asset('assets-guest/img/hero-bouquet.jpg') }}"
                     alt="{{ $item->bunga?->nama_bunga }}"
                     style="width: 55px; height: 55px; object-fit: cover;" class="rounded-3">
                <div>
                  <div class="fw-semibold">{{ $item->bunga?->nama_bunga ?? 'Produk dihapus' }}</div>
                  <div class="text-muted small">{{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="col-md-5 text-md-end">
            <div class="small text-muted">Penerima: <strong class="text-dark">{{ $order->nama_penerima }}</strong> ({{ $order->no_hp }})</div>
            <div class="small text-muted mb-2">{{ $order->alamat }}</div>
            @if($order->catatan)
              <div class="small fst-italic text-muted mb-2">"{{ $order->catatan }}"</div>
            @endif
            <div class="fs-6 fw-bold" style="color: #b54865;">
              Total: Rp {{ number_format($order->total_harga, 0, ',', '.') }}
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="text-center py-5 bg-white rounded-4 shadow-sm">
        <p class="text-muted mb-3">Kamu belum memiliki riwayat pesanan.</p>
        <a href="{{ route('home') }}#shop" class="btn rounded-pill text-white px-4" style="background-color: #b54865;">
          Mulai Belanja
        </a>
      </div>
    @endforelse
  </div>
</section>
@endsection