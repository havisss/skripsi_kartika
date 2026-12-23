<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CV Budi Luhur Abadi — Penyedia dan instalasi sistem keamanan CCTV, mesin fotokopi, jaringan kantor, komputer kasir, timbangan digital, serta servis di Bali.">
    <title>@yield('title', 'Beranda') — CV Budi Luhur Abadi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <header class="header">
        <div class="container navbar">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </span>
                <span class="brand-title">Budi Luhur Abadi</span>
            </a>

            <nav class="nav-links-container" aria-label="Navigasi utama">
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Solusi &amp; Produk</a>
                    </li>
                    <li>
                        <a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
                    </li>

                    @auth
                        @if(auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Panel Admin</a>
                            </li>
                        @elseif(auth()->user()->isPimpinan())
                            <li>
                                <a href="{{ route('pimpinan.dashboard') }}" class="nav-link {{ request()->routeIs('pimpinan.*') ? 'active' : '' }}">Panel Pimpinan</a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('customer.orders') }}" class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}">Pesanan Saya</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </nav>

            <div class="nav-actions">
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('cart.index') }}" class="cart-trigger" title="Keranjang Belanja" aria-label="Keranjang Belanja">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                            @php
                                $cart = session('cart', []);
                                $cartCount = 0;
                                foreach($cart as $item) {
                                    $cartCount += $item['quantity'];
                                }
                            @endphp
                            @if($cartCount > 0)
                                <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                    @endif

                    <span class="nav-user-meta">
                        <span>{{ auth()->user()->name }}</span>
                        <span class="nav-role-tag">{{ ucfirst(auth()->user()->role) }}</span>
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-login-link">Masuk</a>
                    <a href="{{ route('kontak') }}" class="btn btn-primary btn-sm">Hubungi kami</a>
                @endauth
            </div>

            <button class="hamburger" id="hamburger-btn" type="button" aria-label="Buka navigasi" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
        <ul class="nav-menu">
            <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Solusi &amp; Produk</a></li>
            <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a></li>

            @auth
                @if(auth()->user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">Panel Admin</a></li>
                @elseif(auth()->user()->isPimpinan())
                    <li><a href="{{ route('pimpinan.dashboard') }}" class="nav-link {{ request()->routeIs('pimpinan.*') ? 'active' : '' }}">Panel Pimpinan</a></li>
                @else
                    <li><a href="{{ route('customer.orders') }}" class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}">Pesanan Saya</a></li>
                @endif
            @endauth
        </ul>

        <div class="mobile-drawer-footer">
            @auth
                <div class="nav-user-meta">
                    <span>{{ auth()->user()->name }}</span>
                    <span class="nav-role-tag">{{ ucfirst(auth()->user()->role) }}</span>
                </div>
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('cart.index') }}" class="btn btn-outline">Lihat keranjang</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                <a href="{{ route('kontak') }}" class="btn btn-primary">Hubungi kami</a>
            @endauth
        </div>
    </div>

    <main class="@hasSection('hero') has-hero @else no-hero @endif">
        @yield('hero')

        <div class="container">
            @if(session('success'))
                <div class="alert alert-success" role="status">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @yield('content')
        </div>

        @yield('contact-section')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="brand">
                        <span class="brand-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        </span>
                        <span class="brand-title">Budi Luhur Abadi</span>
                    </a>
                    <p class="footer-desc">Penyedia dan instalasi perangkat keamanan CCTV, mesin fotokopi, jaringan kantor, serta layanan servis di Bali.</p>
                    <div class="social-links">
                        <a href="#" class="social-btn" aria-label="LinkedIn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                        </a>
                        <a href="https://wa.me/6281239334764" target="_blank" rel="noopener noreferrer" class="social-btn" aria-label="WhatsApp">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                        </a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Solusi</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}#solusi">Sistem keamanan CCTV</a></li>
                        <li><a href="{{ route('home') }}#solusi">Mesin fotokopi &amp; cetak</a></li>
                        <li><a href="{{ route('home') }}#solusi">Infrastruktur jaringan</a></li>
                        <li><a href="{{ route('home') }}#layanan-lainnya">Kasir, timbangan &amp; absensi</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Perusahaan</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}#katalog">Katalog produk</a></li>
                        <li><a href="{{ route('kontak') }}">Kemitraan &amp; proyek</a></li>
                        <li><a href="{{ route('kontak') }}">Lokasi &amp; kontak</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Dukungan</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}#layanan-lainnya">Service &amp; sparepart</a></li>
                        <li><a href="{{ route('kontak') }}">Jadwalkan survei</a></li>
                        <li><a href="https://wa.me/6281239334764" target="_blank" rel="noopener noreferrer">WhatsApp sales</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>&copy; {{ date('Y') }} CV Budi Luhur Abadi. Seluruh hak cipta dilindungi.</div>
                <div class="footer-legal">
                    <a href="{{ route('kontak') }}">Kebijakan privasi</a>
                    <a href="{{ route('kontak') }}">Ketentuan layanan</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const header = document.querySelector('.header');
            function checkScroll() {
                if (window.scrollY > 24) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }
            checkScroll();
            window.addEventListener('scroll', checkScroll, { passive: true });

            const hamburgerBtn = document.getElementById('hamburger-btn');
            const mobileDrawer = document.getElementById('mobile-drawer');

            if (hamburgerBtn && mobileDrawer) {
                hamburgerBtn.addEventListener('click', function() {
                    const isOpen = hamburgerBtn.classList.toggle('open');
                    mobileDrawer.classList.toggle('active', isOpen);
                    hamburgerBtn.setAttribute('aria-expanded', String(isOpen));
                    mobileDrawer.setAttribute('aria-hidden', String(!isOpen));
                    document.body.style.overflow = isOpen ? 'hidden' : '';
                });

                mobileDrawer.querySelectorAll('a').forEach(function(link) {
                    link.addEventListener('click', function() {
                        hamburgerBtn.classList.remove('open');
                        mobileDrawer.classList.remove('active');
                        hamburgerBtn.setAttribute('aria-expanded', 'false');
                        mobileDrawer.setAttribute('aria-hidden', 'true');
                        document.body.style.overflow = '';
                    });
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
