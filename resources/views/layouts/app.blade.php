<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CV Budi Luhur Abadi — Penyedia terpercaya sistem keamanan CCTV, printer & mesin fotokopi, serta jasa instalasi profesional di Jawa Timur.">
    <title>@yield('title', 'E-Commerce') — CV Budi Luhur Abadi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- ═══ HEADER — ENTERPRISE GATEWAY ═══ -->
    <header class="header">
        <div class="container navbar">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                </div>
                <div class="brand-text-container">
                    <span class="brand-title">BUDI LUHUR</span>
                    <span class="brand-subtitle">Enterprise IT Solutions</span>
                </div>
            </a>

            <!-- Navigation -->
            <nav class="nav-links-container">
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Solusi & Produk</a>
                    </li>
                    <li><a href="{{ route('layanan.it') }}" class="nav-link {{ request()->routeIs('layanan.it') ? 'active' : '' }}">Layanan IT</a></li>
                    <li><a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a></li>
                    <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak Sales</a></li>
                    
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

            <!-- Actions -->
            <div class="nav-actions">
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('cart.index') }}" class="cart-trigger" title="Keranjang Belanja">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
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
                    
                    <span style="font-size: 0.9rem; color: var(--text-primary); font-weight: 600;">
                        {{ auth()->user()->name }} 
                        <span style="font-size: 0.7rem; color: var(--secondary); background: var(--bg-surface-alt); padding: 3px 8px; border-radius: 20px; margin-left: 4px;">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </span>
                    
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm" style="font-weight:600;">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Contact Sales</a>
                @endauth
            </div>

            <!-- Hamburger (Mobile) -->
            <button class="hamburger" id="hamburger-btn" aria-label="Toggle Navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Mobile Drawer (Moved outside header to avoid backdrop-filter issues) -->
    <div class="mobile-drawer" id="mobile-drawer">
        <ul class="nav-menu" style="flex-direction: column; display: flex; width: 100%; padding: 0; margin-bottom: 0;">
            <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" style="font-size: 1.15rem; display: block; padding: 12px 0;">Solusi & Produk</a></li>
            <li><a href="{{ route('layanan.it') }}" class="nav-link {{ request()->routeIs('layanan.it') ? 'active' : '' }}" style="font-size: 1.15rem; display: block; padding: 12px 0;">Layanan IT</a></li>
            <li><a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" style="font-size: 1.15rem; display: block; padding: 12px 0;">Tentang Kami</a></li>
            <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" style="font-size: 1.15rem; display: block; padding: 12px 0;">Kontak Sales</a></li>
            
            @auth
                @if(auth()->user()->isAdmin())
                    <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" style="font-size: 1.15rem; display: block; padding: 12px 0;">Panel Admin</a></li>
                @elseif(auth()->user()->isPimpinan())
                    <li><a href="{{ route('pimpinan.dashboard') }}" class="nav-link {{ request()->routeIs('pimpinan.*') ? 'active' : '' }}" style="font-size: 1.15rem; display: block; padding: 12px 0;">Panel Pimpinan</a></li>
                @else
                    <li><a href="{{ route('customer.orders') }}" class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}" style="font-size: 1.15rem; display: block; padding: 12px 0;">Pesanan Saya</a></li>
                @endif
            @endauth
        </ul>
        
        <div style="display: flex; flex-direction: column; gap: 16px; margin-top: auto; border-top: 1px solid var(--border); padding-top: 24px; padding-bottom: 24px;">
            @auth
                <div style="font-size: 1.05rem; color: var(--text-primary); font-weight: 600; text-align: center; margin-bottom: 8px;">
                    Halo, {{ auth()->user()->name }}
                </div>
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('cart.index') }}" class="btn btn-outline" style="width: 100%; justify-content: center;">Lihat Keranjang</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline" style="width: 100%; justify-content: center;">Login ke Portal</a>
                <a href="{{ route('register') }}" class="btn btn-primary" style="width: 100%; justify-content: center;">Hubungi Konsultan</a>
            @endauth
        </div>
    </div>

    <!-- ═══ MAIN CONTENT ═══ -->
    <main class="@hasSection('hero') has-hero @else no-hero @endif">
        <!-- Hero Slot (Full-Width) -->
        @yield('hero')

        <div class="container">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success">
                    <span>✅</span>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <span>❌</span>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @yield('content')
        </div>

        <!-- Contact Section Slot (Full-Width) -->
        @yield('contact-section')
    </main>

    <!-- ═══ FOOTER — ENTERPRISE ═══ -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="brand">
                        <div class="brand-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        </div>
                        <div class="brand-text-container">
                            <span class="brand-title">BUDI LUHUR</span>
                        </div>
                    </a>
                    <p class="footer-desc">Solusi Enterprise IT terdepan di Jawa Timur. Mengamankan dan mengoptimalkan infrastruktur teknologi perusahaan Anda.</p>
                    <div class="social-links">
                        <a href="#" class="social-btn"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg></a>
                        <a href="#" class="social-btn"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg></a>
                    </div>
                </div>

                <div class="footer-col">
                    <h4>Solusi Industri</h4>
                    <ul class="footer-links">
                        <li><a href="#">Sistem Keamanan CCTV</a></li>
                        <li><a href="#">Infrastruktur Jaringan</a></li>
                        <li><a href="#">Managed Print Services</a></li>
                        <li><a href="#">Access Control</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Perusahaan</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                        <li><a href="#">Studi Kasus</a></li>
                        <li><a href="{{ route('kontak') }}">Kemitraan</a></li>
                        <li><a href="#">Karir</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>Dukungan</h4>
                    <ul class="footer-links">
                        <li><a href="#">Pusat Bantuan</a></li>
                        <li><a href="#">Dokumentasi Teknis</a></li>
                        <li><a href="{{ route('kontak') }}">Kontak Support</a></li>
                        <li><a href="#">Status Sistem</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div>&copy; {{ date('Y') }} CV Budi Luhur Abadi. Hak Cipta Dilindungi.</div>
                <div style="display:flex; gap:16px;">
                    <a href="#" style="color:var(--text-muted)">Kebijakan Privasi</a>
                    <a href="#" style="color:var(--text-muted)">Ketentuan Layanan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ═══ SCRIPTS ═══ -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // --- Navbar Scroll Effect ---
            const header = document.querySelector('.header');
            function checkScroll() {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }
            checkScroll();
            window.addEventListener('scroll', checkScroll);

            // --- Scroll Reveal with IntersectionObserver ---
            const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right');
            if (revealElements.length > 0) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                        }
                    });
                }, {
                    threshold: 0.1,
                    rootMargin: '0px 0px -40px 0px'
                });

                revealElements.forEach(el => observer.observe(el));
            }

            // --- Mobile Menu Toggle ---
            const hamburgerBtn = document.getElementById('hamburger-btn');
            const mobileDrawer = document.getElementById('mobile-drawer');

            if (hamburgerBtn && mobileDrawer) {
                hamburgerBtn.addEventListener('click', function() {
                    hamburgerBtn.classList.toggle('open');
                    mobileDrawer.classList.toggle('active');
                    // Prevent background scrolling when menu is open
                    document.body.style.overflow = mobileDrawer.classList.contains('active') ? 'hidden' : '';
                });

                // Close drawer when clicking a link
                const mobileLinks = mobileDrawer.querySelectorAll('a');
                mobileLinks.forEach(link => {
                    link.addEventListener('click', () => {
                        hamburgerBtn.classList.remove('open');
                        mobileDrawer.classList.remove('active');
                        document.body.style.overflow = '';
                    });
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
