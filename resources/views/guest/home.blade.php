@extends('layouts.guest.app')

@section('title', 'LaFemme Florist - Fresh Flowers')

@section('content')
  <!-- HERO -->
  <section class="hero" id="home">
    <div class="container">
      <div class="hero-grid">
        <div class="hero-copy">
          <span class="eyebrow">LAFEMME FLORIST — FRESH FLOWERS</span>
          <h1>Beautiful flowers, made with <em>love</em> for every moment</h1>
          <p class="hero-lead">Temukan rangkaian bunga dan buket cantik untuk setiap momen spesial. Dibuat dengan penuh
            perhatian untuk menyampaikan perasaan, menghadirkan kebahagiaan, dan membuat hari terasa lebih istimewa.</p>
          <div class="hero-cta">
            @guest
              <a href="{{ route('login') }}" class="btn btn-rose">MASUK KE AKUN</a>
              <a href="{{ route('register') }}" class="btn btn-outline">DAFTAR SEKARANG</a>
            @else
              <a href="#shop" class="btn btn-rose">LIHAT KATALOG</a>
              <a href="{{ Route::has('orders.index') ? route('orders.index') : route('cart.index') }}"
                class="btn btn-outline">PESANAN SAYA</a>
            @endguest
          </div>
          <div class="hero-meta">
            <div>
              <div class="num"><span data-count="60" data-suffix="+">60+</span></div>
              <div class="lbl">Pilihan Buket</div>
            </div>
            <div>
              <div class="num">Fresh</div>
              <div class="lbl">Bunga Pilihan</div>
            </div>
            <div>
              <div class="num">24/7</div>
              <div class="lbl">Pemesanan Online</div>
            </div>
          </div>
        </div>

        <div class="hero-figure">
          <img src="{{ asset('assets-guest/img/hero-bouquet.jpg') }}" alt="A hand-tied bouquet" width="720" height="900"
            fetchpriority="high">
        </div>
      </div>
    </div>
  </section>

  <!-- KATALOG FEATURED BOUQUETS (Dinamis Data Bunga & Kategori) -->
  <section class="section" id="shop">
    <div class="container">
      <div class="text-center reveal">
        <span class="eyebrow center">Katalog Pilihan</span>
        <h2 class="section-title">Koleksi Bunga Terbaru</h2>
      </div>

      @if(session('success'))
        <div class="alert alert-success text-center mt-3 rounded-pill">{{ session('success') }}</div>
      @endif

      <div class="product-grid mt-4" id="featured-grid">
        @forelse($flowers as $flower)
          <article class="product-card reveal" style="cursor: pointer;" data-bs-toggle="modal"
            data-bs-target="#detailBunga{{ $flower->bunga_id }}">
            <div class="product-media">
              <span class="product-tag">{{ $flower->kategori?->nama_kategori ?? 'Umum' }}</span>
              @if ($flower->images->count())
                <img src="{{ asset('storage/' . $flower->images->first()->image_path) }}" alt="{{ $flower->nama_bunga }}"
                  width="400" height="400" loading="lazy">
              @else
                <img src="{{ asset('assets-guest/img/hero-bouquet.jpg') }}" alt="{{ $flower->nama_bunga }}" width="400"
                  height="400" loading="lazy">
              @endif
            </div>
            <div class="product-body">
              <h3 class="text-truncate" title="{{ $flower->nama_bunga }}">{{ $flower->nama_bunga }}</h3>
              <div class="product-foot">
                <span class="product-price">Rp {{ number_format($flower->harga, 0, ',', '.') }}</span>
              </div>
            </div>
          </article>

          <!-- Modal Detail Bunga -->
          <div class="modal fade" id="detailBunga{{ $flower->bunga_id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
              <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-0 pb-0">
                  <h5 class="modal-title fw-bold">{{ $flower->nama_bunga }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-4 align-items-center">
                    <div class="col-md-6">
                      @if ($flower->images->count())
                        <img src="{{ asset('storage/' . $flower->images->first()->image_path) }}"
                          alt="{{ $flower->nama_bunga }}" class="img-fluid rounded-4 w-100"
                          style="max-height: 320px; object-fit: cover;">
                        @if ($flower->images->count() > 1)
                          <div class="d-flex gap-2 mt-2 flex-wrap">
                            @foreach ($flower->images as $img)
                              <img src="{{ asset('storage/' . $img->image_path) }}" alt="{{ $flower->nama_bunga }}"
                                class="rounded-3 border" style="width: 60px; height: 60px; object-fit: cover;">
                            @endforeach
                          </div>
                        @endif
                      @else
                        <img src="{{ asset('assets-guest/img/hero-bouquet.jpg') }}" alt="{{ $flower->nama_bunga }}"
                          class="img-fluid rounded-4 w-100" style="max-height: 320px; object-fit: cover;">
                      @endif
                    </div>
                    <div class="col-md-6">
                      <span class="badge rounded-pill mb-2" style="background-color: #b54865;">
                        {{ $flower->kategori?->nama_kategori ?? 'Umum' }}
                      </span>
                      <h4 class="fw-bold mb-2">{{ $flower->nama_bunga }}</h4>
                      <p class="fs-5 fw-semibold mb-3" style="color: #b54865;">
                        Rp {{ number_format($flower->harga, 0, ',', '.') }}
                      </p>
                      <p class="text-muted mb-0">
                        {{ $flower->deskripsi ?? 'Rangkaian bunga segar pilihan dari LaFemme Florist.' }}
                      </p>

                      <form action="{{ route('cart.add', $flower->bunga_id) }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn rounded-pill text-white px-4" style="background-color: #b54865;">
                          + Tambah ke Keranjang
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 text-center py-5">
            <p class="text-muted">Belum ada koleksi bunga yang ditampilkan.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- KATEGORI -->
  <section class="section" id="subscription" style="background-color: #faf6f3;">
    <div class="container">
      <div class="text-center reveal">
        <span class="eyebrow center">Kategori</span>
        <h2 class="section-title">Pilihan Berdasarkan Momen</h2>
      </div>

      <div class="row g-4 mt-3">
        @php
          $kategoriList = $flowers->pluck('kategori.nama_kategori')->filter()->unique();
        @endphp

        @forelse($kategoriList as $namaKategori)
          <div class="col-md-4 col-sm-6">
            <div class="p-4 text-center rounded-4 h-100 bg-white border">
              <h5 class="mb-2">{{ $namaKategori }}</h5>
              <p class="text-muted small mb-0">Rangkaian bunga segar untuk kategori {{ $namaKategori }}.</p>
            </div>
          </div>
        @empty
          <div class="col-12 text-center py-3">
            <p class="text-muted">Kategori bunga akan tampil otomatis sesuai data produk.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- TENTANG KAMI -->
  <section class="section" id="story">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <span class="eyebrow">Tentang Kami</span>
          <h2 class="section-title">Dirangkai dengan Sepenuh Hati</h2>
          <p class="text-muted">
            LaFemme Florist hadir untuk membantu kamu menyampaikan perasaan melalui rangkaian bunga segar berkualitas
            tinggi. Setiap buket dibuat dengan perpaduan warna yang lembut, elegan, dan tahan lama untuk setiap momen
            berharga.
          </p>
        </div>
        <div class="col-lg-6 text-center">
          <img src="{{ asset('assets-guest/img/hero-bouquet.jpg') }}" alt="Tentang LaFemme Florist"
            class="img-fluid rounded-4" style="max-height: 360px; object-fit: cover;">
        </div>
      </div>
    </div>
  </section>

  <!-- LAYANAN (Bisa Diklik ke Katalog Buket) -->
  <section class="section" id="services" style="background-color: #faf6f3;">
    <div class="container">
      <div class="text-center reveal">
        <span class="eyebrow center">Layanan Kami</span>
        <h2 class="section-title">LaFemme Florist Menawarkan</h2>
      </div>

      <div class="row g-4 mt-3">
        <div class="col-md-4">
          <a href="#shop" class="text-decoration-none text-dark d-block h-100">
            <div class="p-4 rounded-4 h-100 bg-white border shadow-sm">
              <h5 class="mb-2" style="color: #b54865;">Buket Custom</h5>
              <p class="text-muted small mb-0">Sesuaikan warna, jenis bunga, dan kartu ucapan sesuai keinginanmu.</p>
            </div>
          </a>
        </div>
        <div class="col-md-4">
          <a href="#shop" class="text-decoration-none text-dark d-block h-100">
            <div class="p-4 rounded-4 h-100 bg-white border shadow-sm">
              <h5 class="mb-2" style="color: #b54865;">Bunga Segar Harian</h5>
              <p class="text-muted small mb-0">Dipilih setiap hari agar tetap segar, wangi, dan indah lebih lama.</p>
            </div>
          </a>
        </div>
        <div class="col-md-4">
          <a href="#shop" class="text-decoration-none text-dark d-block h-100">
            <div class="p-4 rounded-4 h-100 bg-white border shadow-sm">
              <h5 class="mb-2" style="color: #b54865;">Hadiah & Event</h5>
              <p class="text-muted small mb-0">Melayani kebutuhan wisuda, ulang tahun, anniversary, dan acara spesial
                lainnya.</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- PESANAN SAYA & PENGIRIMAN -->
  <section class="section" id="delivery">
    <div class="container">
      <div class="text-center reveal">
        <span class="eyebrow center">Pengiriman & Riwayat</span>
        <h2 class="section-title">Cepat, Aman & Tepat Waktu</h2>
        <p class="text-muted mx-auto" style="max-width: 640px;">
          Kami melayani pengiriman di hari yang sama (same-day delivery) dengan pengemasan khusus agar rangkaian bunga
          tetap rapi dan segar sampai ke tangan penerima.
        </p>
        <a href="{{ Route::has('orders.index') ? route('orders.index') : route('cart.index') }}"
          class="btn rounded-pill text-white px-4 mt-2" style="background-color: #b54865;">
          Cek Pesanan Saya
        </a>
      </div>
    </div>
  </section>
@endsection