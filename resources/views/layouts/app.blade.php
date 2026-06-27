<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce') - CV Budi Luhur Abadi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Header & Navbar -->
    <header class="header">
        <div class="container navbar">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="brand">
                <div>
                    CV BUDI LUHUR ABADI
                    <span class="brand-subtitle">General Trading & Jasa</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="nav-links-container">
                <ul class="nav-menu">
                    <li>
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            Katalog
                        </a>
                    </li>
                    
                    @auth
                        @if(auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                    Panel Admin
                                </a>
                            </li>
                        @elseif(auth()->user()->isPimpinan())
                            <li>
                                <a href="{{ route('pimpinan.dashboard') }}" class="nav-link {{ request()->routeIs('pimpinan.*') ? 'active' : '' }}">
                                    Panel Pimpinan
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('customer.orders') }}" class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}">
                                    Pesanan Saya
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </nav>

            <!-- Actions (Cart & Auth) -->
            <div class="nav-actions">
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('cart.index') }}" class="cart-badge-container" title="Keranjang Belanja">
                            <span class="cart-icon">🛒</span>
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
                    
                    <span style="font-size: 0.9rem; color: var(--gray-700); font-weight: 600;">
                        {{ auth()->user()->name }} 
                        <span style="font-size: 0.75rem; color: var(--primary); background: var(--gray-100); padding: 2px 6px; border-radius: 4px; margin-left: 4px;">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </span>
                    
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="{{ request()->routeIs('home') && !request('category') && !request('q') ? 'has-hero' : 'no-hero' }}">
        <!-- Full-Width Hero Section -->
        @yield('hero')

        <div class="container">
            <!-- Flash Message Alerts -->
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

        <!-- Full-Width Contact Section -->
        @yield('contact-section')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-content-centered">
            <!-- Brand Logo -->
            <div class="footer-logo">
                <i class="fa-solid fa-cube logo-icon"></i> CV BUDI LUHUR
            </div>

            <!-- Categories -->
            <div class="footer-categories">
                <span>&bull; INTEGRATED CCTV SECURITY</span>
                <span>&bull; OFFICE COPIER & PRINTER SYSTEMS</span>
                <span>&bull; PROFESSIONAL INSTALLATION SERVICES</span>
            </div>

            <hr class="footer-divider">

            <!-- Links -->
            <div class="footer-links-row">
                <a href="{{ route('home') }}">Katalog</a>
                <a href="{{ route('home') }}#katalog">Layanan</a>
                <a href="{{ route('home') }}">Tentang Kami</a>
                <a href="{{ route('home') }}#katalog">Produk Pilihan</a>
                <a href="{{ route('home') }}#katalog">Hubungi Kami</a>
            </div>

            <!-- Social Media Icons -->
            <div class="footer-social-row">
                <a href="https://wa.me/6281239334764" class="social-btn" target="_blank" title="WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
                <a href="https://instagram.com" class="social-btn" target="_blank" title="Instagram">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="https://facebook.com" class="social-btn" target="_blank" title="Facebook">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="mailto:info@budiluhur.com" class="social-btn" title="Email">
                    <i class="fa-solid fa-envelope"></i>
                </a>
            </div>

            <!-- Terms, Privacy & Disclosures -->
            <div class="footer-policy-row">
                <a href="#">Syarat & Ketentuan</a>
                <span class="policy-divider">|</span>
                <a href="#">Kebijakan Privasi</a>
                <span class="policy-divider">|</span>
                <a href="#">Sitemap</a>
            </div>

            <!-- Copyright -->
            <div class="footer-copyright">
                &copy; {{ date('Y') }} CV Budi Luhur Abadi. All Rights Reserved.
            </div>
        </div>
    </footer>

    <!-- Scroll Detection Javascript -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const header = document.querySelector('.header');
            
            function checkScroll() {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }
            
            // Check immediately
            checkScroll();
            
            // Check on scroll
            window.addEventListener('scroll', checkScroll);
        });
    </script>

</body>
</html>
