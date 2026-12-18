<div class="top-navbar">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-list fs-4 cursor-pointer text-muted"></i>
        <input type="text" class="form-control" style="width: 360px;" placeholder="Cari pelanggan, bunga, kategori">
    </div>
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-moon fs-5 text-muted"></i>

        @if(Auth::check())
            <i class="bi bi-bell fs-5 text-muted"></i>

            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <!-- Foto profil jika ada, jika belum pakai inisial 2 huruf -->
                    @if(Auth::user()->profile_photo)
                        <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Foto Profil"
                            class="rounded-circle object-fit-cover" style="width: 36px; height: 36px;">
                    @else
                        <span class="badge bg-secondary-subtle text-dark p-2 rounded-circle fw-bold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </span>
                    @endif
                    <div class="d-flex flex-column text-start">
                        <span class="fw-semibold" style="line-height: 1.2;">
                            {{ Auth::user()->name }}
                            <span class="badge bg-primary ms-1" style="font-size: 0.7rem;">{{ Auth::user()->role }}</span>
                        </span>
                        <small class="text-muted" style="font-size: 0.7rem;">
                            Login: {{ session('last_login') }}
                        </small>
                    </div>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <span class="dropdown-item-text small text-muted">
                            {{ Auth::user()->email }}
                        </span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}" class="dropdown-item d-flex align-items-center gap-2">
                            <i class="bi bi-person-circle"></i> Edit Profil
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('auth.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @else
            <a href="{{ route('login') }}" class="btn btn-sm btn-dark">Login</a>
        @endif
    </div>
</div>