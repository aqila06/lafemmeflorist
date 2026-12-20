<header>
  <nav class="site-nav" aria-label="Primary">
    <div class="container">
      <a class="nav-brand" href="{{ route('home') }}" style="white-space: nowrap; flex-shrink: 0;">Lafemme Florist<span
          class="mark">.</span></a>

      <ul class="nav-links" id="primary-menu" style="flex-wrap: nowrap; white-space: nowrap;">
        <li><a href="{{ route('home') }}" style="white-space: nowrap;">Beranda</a></li>
        <li><a href="#shop" style="white-space: nowrap;">Katalog Buket</a></li>
        <li><a href="#subscription" style="white-space: nowrap;">Kategori</a></li>
        <li><a href="#story" style="white-space: nowrap;">Tentang Kami</a></li>
        <li><a href="#services" style="white-space: nowrap;">Layanan</a></li>
        <li><a href="{{ route('orders.index') }}" style="white-space: nowrap;">Pesanan Saya</a></li>
      </ul>

      <div class="nav-actions" style="flex-shrink: 0; white-space: nowrap;">
        <a href="{{ route('cart.index') }}" class="cart-pill text-decoration-none" aria-label="Open shopping bag">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
            <path d="M3 6h18" />
            <path d="M16 10a4 4 0 0 1-8 0" />
          </svg>
          <span>Keranjang</span>
          <span class="cart-count" aria-live="polite">{{ collect(session('cart', []))->sum('qty') }}</span>
        </a>

        @if(Auth::check())
          <div class="d-none d-lg-inline-flex align-items-center gap-2" style="white-space: nowrap;">
            <a href="{{ route('profile.edit') }}"
              class="d-inline-flex align-items-center gap-2 text-decoration-none text-dark"
              title="Edit Profil ({{ Auth::user()->name }})">
              @if(Auth::user()->profile_photo)
                <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil"
                  style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 1.5px solid #b54865;">
              @endif
              <span class="small fw-semibold text-dark">
                {{ \Illuminate\Support\Str::before(Auth::user()->name, ' ') }}
              </span>
            </a>
            <form method="POST" action="{{ route('auth.logout') }}" class="m-0">
              @csrf
              <button type="submit" class="btn btn-sm px-3"
                style="border: 1px solid #b54865; color: #b54865; border-radius: 50px; font-size: 0.75rem; font-weight: 600;">
                Logout
              </button>
            </form>
          </div>
        @else
          <a href="{{ route('login') }}" class="btn btn-rose btn-sm d-none d-lg-inline-flex">Login</a>
        @endif

        <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="primary-menu"
          aria-label="Toggle menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </nav>
  <div class="nav-backdrop" aria-hidden="true"></div>
</header>