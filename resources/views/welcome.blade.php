<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="Molemi Link — Fresh horticulture produce from Botswana's rural farmers, delivered to buyers. Farmers use SMS, buyers use the web.">
    <title>{{ __('Molemi Link') }} — {{ __('Fresh from Farm to Market') }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Instrument Sans', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: #FEFCF5;
            color: #2C2A24;
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .container {
            width: 100%;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }

        /* Header */
        .site-header {
            padding: 1rem 0;
            border-bottom: 1px solid #E8E2D4;
            background: #FEFCF5;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .header-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .logo {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #2B5E2B;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }
        .logo span { color: #D98C2B; }
        .nav-links { display: flex; gap: 0.75rem; align-items: center; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 1.25rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1.5px solid transparent;
            cursor: pointer;
            background: transparent;
            gap: 0.35rem;
        }
        .btn-outline {
            border-color: #2B5E2B;
            color: #2B5E2B;
        }
        .btn-outline:hover { background: #2B5E2B; color: white; }
        .btn-primary {
            background: #2B5E2B;
            color: white;
            box-shadow: 0 2px 6px rgba(43,94,43,0.2);
        }
        .btn-primary:hover { background: #1F451F; transform: translateY(-1px); }
        .btn-ghost { color: #5C5748; }
        .btn-ghost:hover { color: #2B5E2B; }

        /* Hero */
        .hero {
            padding: 3.5rem 0 2.5rem;
            background: linear-gradient(180deg, #FEFCF5 0%, #F5F0E6 100%);
        }
        .hero-grid {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 3rem;
        }
        .hero-content { flex: 1; min-width: 300px; }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: #E8F5E8;
            color: #2B5E2B;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.35rem 0.9rem;
            border-radius: 40px;
            margin-bottom: 1.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .hero-title {
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1.25rem;
            color: #1A3A1A;
            letter-spacing: -0.02em;
        }
        .hero-title .highlight { color: #D98C2B; }
        .hero-desc {
            font-size: 1.1rem;
            color: #4A4540;
            margin-bottom: 2rem;
            max-width: 520px;
        }
        .hero-ctas { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-bottom: 1.5rem; }
        .hero-cta-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.9rem;
            color: #5C5748;
        }

        /* Live preview */
        .hero-image { flex: 1; min-width: 300px; }
        .phone-frame {
            background: #1A1A1A;
            border-radius: 2.5rem;
            padding: 0.7rem;
            max-width: 320px;
            margin: 0 auto;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
        }
        .phone-screen {
            background: #FEF9EF;
            border-radius: 1.8rem;
            padding: 1.1rem;
            min-height: 380px;
            display: flex;
            flex-direction: column;
        }
        .phone-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #E8E2D4;
        }
        .phone-header span { font-size: 0.65rem; font-weight: 700; color: #8A8070; text-transform: uppercase; }
        .produce-card {
            background: white;
            border-radius: 1rem;
            padding: 0.7rem 0.85rem;
            margin-bottom: 0.55rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: transform 0.15s;
        }
        .produce-card:hover { transform: translateX(3px); }
        .produce-icon {
            width: 32px; height: 32px;
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 1rem; flex-shrink: 0;
        }
        .produce-info { flex: 1; }
        .produce-info strong {
            display: block;
            font-size: 0.78rem;
            color: #1A1A1A;
            line-height: 1.3;
        }
        .produce-info small {
            font-size: 0.68rem;
            color: #7A7568;
        }
        .produce-price {
            font-size: 0.8rem;
            font-weight: 700;
            color: #2B5E2B;
            white-space: nowrap;
        }

        /* Stats bar */
        .stats-bar {
            background: #2B5E2B;
            color: white;
            border-radius: 1.25rem;
            padding: 1.25rem 1.75rem;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            gap: 1rem;
            margin: 2.5rem 0;
        }
        .stat-item { text-align: center; }
        .stat-number {
            font-size: 1.6rem;
            font-weight: 800;
            display: block;
            line-height: 1;
        }
        .stat-label {
            font-size: 0.75rem;
            opacity: 0.85;
            margin-top: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* How it works */
        .section { padding: 3.5rem 0; }
        .section-title {
            text-align: center;
            font-size: 1.85rem;
            font-weight: 800;
            margin-bottom: 2.5rem;
            color: #1A3A1A;
        }
        .two-paths {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        .path-card {
            flex: 1;
            min-width: 300px;
            background: white;
            border-radius: 1.5rem;
            padding: 2rem;
            border: 1.5px solid #E8E2D4;
            position: relative;
            overflow: hidden;
        }
        .path-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
        }
        .path-card.farmer::before { background: #2B5E2B; }
        .path-card.buyer::before { background: #D98C2B; }
        .path-badge {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.3rem 0.7rem;
            border-radius: 20px;
            margin-bottom: 1rem;
        }
        .path-card.farmer .path-badge { background: #E8F5E8; color: #2B5E2B; }
        .path-card.buyer .path-badge { background: #FFF3E0; color: #D98C2B; }
        .path-title { font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem; color: #1A1A1A; }
        .path-desc { color: #5C5748; font-size: 0.92rem; margin-bottom: 1.5rem; }
        .path-steps { list-style: none; }
        .path-steps li {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #3A3A32;
        }
        .path-steps .step-num {
            width: 26px; height: 26px;
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.75rem; font-weight: 700;
            flex-shrink: 0;
        }
        .path-card.farmer .step-num { background: #2B5E2B; color: white; }
        .path-card.buyer .step-num { background: #D98C2B; color: white; }

        /* Shortcode banner */
        .shortcode-banner {
            background: linear-gradient(135deg, #1a3a1a, #2B5E2B);
            color: white;
            border-radius: 1.5rem;
            padding: 2.5rem;
            text-align: center;
            margin: 2rem 0;
        }
        .shortcode-banner h3 { font-size: 1.5rem; margin-bottom: 0.5rem; }
        .shortcode-banner p { opacity: 0.9; margin-bottom: 1.25rem; }
        .shortcode-box {
            display: inline-block;
            background: rgba(0,0,0,0.3);
            color: #7FFF7F;
            font-family: monospace;
            font-size: 2rem;
            font-weight: bold;
            padding: 0.6rem 1.5rem;
            border-radius: 1rem;
            letter-spacing: 3px;
            margin-bottom: 0.75rem;
        }
        .shortcode-note {
            font-size: 0.8rem;
            opacity: 0.75;
        }

        /* Browse CTA */
        .browse-cta {
            background: white;
            border: 1.5px solid #E8E2D4;
            border-radius: 1.5rem;
            padding: 2.5rem;
            text-align: center;
            margin: 2rem 0;
        }
        .browse-cta h3 { font-size: 1.4rem; margin-bottom: 0.5rem; color: #1A3A1A; }
        .browse-cta p { color: #5C5748; margin-bottom: 1.5rem; max-width: 500px; margin-left: auto; margin-right: auto; }

        /* Footer */
        .footer {
            background: #1A2E15;
            color: #CDD6C7;
            padding: 2.5rem 0;
            margin-top: auto;
            font-size: 0.82rem;
        }
        .footer-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            justify-content: space-between;
            margin-bottom: 2rem;
        }
        .footer-col { min-width: 200px; }
        .footer-col h4 { color: white; font-size: 0.9rem; margin-bottom: 0.75rem; }
        .footer-col a { color: #CDD6C7; text-decoration: none; display: block; margin-bottom: 0.4rem; }
        .footer-col a:hover { color: #D98C2B; }
        .footer-bottom {
            border-top: 1px solid #2A3E25;
            padding-top: 1.5rem;
            text-align: center;
            opacity: 0.7;
            font-size: 0.78rem;
        }

        /* Animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate { animation: fadeUp 0.6s ease forwards; opacity: 0; }
        .d1 { animation-delay: 0.1s; }
        .d2 { animation-delay: 0.2s; }
        .d3 { animation-delay: 0.3s; }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title { font-size: 2rem; }
            .section-title { font-size: 1.5rem; }
            .stats-bar { gap: 1.5rem; }
            .stat-number { font-size: 1.3rem; }
            .shortcode-box { font-size: 1.5rem; }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="/" class="logo">
            🌿 MOLEMI <span>LINK</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('browse') }}" class="btn btn-ghost">Browse Produce</a>
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Buyer Login</a>
                @endauth
            @endif
        </div>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-content animate d1">
                <div class="hero-badge">
                    🇧🇼 Botswana's Horticulture Marketplace
                </div>
                <h1 class="hero-title">
                    Fresh Produce,<br>
                    <span class="highlight">Direct from Farmers</span><br>
                    to Your Business
                </h1>
                <p class="hero-desc">
                    Molemi Link connects <strong>offline rural farmers</strong> with <strong>online buyers</strong>.
                    Farmers register via SMS on any phone. Buyers browse, filter, and contact farmers directly on the web.
                    No middlemen. Better prices. Fresher produce.
                </p>

                <div class="hero-ctas">
                    <a href="{{ route('browse') }}" class="btn btn-primary" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                        🛒 Browse Produce as Guest
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline" style="font-size: 1rem; padding: 0.75rem 1.5rem;">
                        Buyer Registration
                    </a>
                </div>
                <p class="hero-cta-secondary">
                    🌾 Are you a farmer? <strong>Text REGISTER to 68322</strong> from any phone
                </p>
            </div>

            <!-- Live farmer preview on phone mockup -->
            <div class="hero-image animate d2">
                <div class="phone-frame">
                    <div class="phone-screen">
                        <div class="phone-header">
                            <span>📍 Botswana</span>
                            <span>🟢 Live Now</span>
                        </div>

                        @php
                            $farmers = \App\Models\Farmer::latest()->take(4)->get();
                        @endphp

                        @forelse($farmers as $farmer)
                        <div class="produce-card">
                            <div class="produce-icon" style="background: #E8F5E8;">🥬</div>
                            <div class="produce-info">
                                <strong>{{ $farmer->crops }}</strong>
                                <small>{{ $farmer->name }} • {{ $farmer->village }}</small>
                            </div>
                            <span class="produce-price">Available</span>
                        </div>
                        @empty
                        <div class="produce-card">
                            <div class="produce-icon" style="background: #E8F5E8;">🌽</div>
                            <div class="produce-info">
                                <strong>Maize (Fresh)</strong>
                                <small>Kgosi Farms • Molepolole</small>
                            </div>
                            <span class="produce-price">Available</span>
                        </div>
                        <div class="produce-card">
                            <div class="produce-icon" style="background: #FFF3E0;">🍅</div>
                            <div class="produce-info">
                                <strong>Tomatoes (Organic)</strong>
                                <small>MmaKgabo • Palapye</small>
                            </div>
                            <span class="produce-price">Available</span>
                        </div>
                        <div class="produce-card">
                            <div class="produce-icon" style="background: #E3F2FD;">🥕</div>
                            <div class="produce-info">
                                <strong>Carrots</strong>
                                <small>RraTlhapi • Maun</small>
                            </div>
                            <span class="produce-price">Available</span>
                        </div>
                        <div class="produce-card">
                            <div class="produce-icon" style="background: #F3E5F5;">🍆</div>
                            <div class="produce-info">
                                <strong>Brinjals / Eggplant</strong>
                                <small>Molemi Co-op • Ghanzi</small>
                            </div>
                            <span class="produce-price">Available</span>
                        </div>
                        @endforelse

                        <div style="margin-top: auto; text-align: center; padding-top: 0.5rem;">
                            <span style="font-size: 0.7rem; color: #8A8070;">
                                💬 Farmers registered via SMS
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats -->
    <div class="container">
        <div class="stats-bar animate d3">
            <div class="stat-item">
                <span class="stat-number">{{ \App\Models\Farmer::count() }}+</span>
                <span class="stat-label">Registered Farmers</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">50+</span>
                <span class="stat-label">Villages Covered</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">0</span>
                <span class="stat-label">Data Needed</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">24/7</span>
                <span class="stat-label">SMS Access</span>
            </div>
        </div>
    </div>

    <!-- How It Works -->
    <section class="section">
        <div class="container">
            <h2 class="section-title">How Molemi Link Works</h2>
            <div class="two-paths">
                <!-- Farmer Path -->
                <div class="path-card farmer animate d1" id="how-to-register">
                    <span class="path-badge">🌾 For Farmers</span>
                    <h3 class="path-title">Sell Your Produce via SMS</h3>
                    <p class="path-desc">No smartphone needed. Works on any basic phone with SMS.</p>
                    <ul class="path-steps">
                        <li>
                            <span class="step-num">1</span>
                            <div><strong>Text REGISTER</strong> to <strong>68322</strong></div>
                        </li>
                        <li>
                            <span class="step-num">2</span>
                            <div>Enter your <strong>name, village, and Omang Number</strong></div>
                        </li>
                        <li>
                            <span class="step-num">3</span>
                            <div>Set a <strong>4-digit PIN</strong> for your account</div>
                        </li>
                        <li>
                            <span class="step-num">4</span>
                            <div>You are now connected to <strong>Molemi-Link</div>
                        </li>
                    </ul>
                    <div style="margin-top: 1.5rem; padding: 1rem; background: #F5FAF5; border-radius: 0.75rem;">
                        <span style="font-size: 0.85rem; color: #2B5E2B; font-weight: 600;">
                            📞 Text 68322 to register now
                        </span>
                    </div>
                </div>

                <!-- Buyer Path -->
                <div class="path-card buyer animate d2">
                    <span class="path-badge">🏪 For Buyers</span>
                    <h3 class="path-title">Source Fresh Produce Online</h3>
                    <p class="path-desc">Browse registered farmers, filter by crop or location, and connect directly.</p>
                    <ul class="path-steps">
                        <li>
                            <span class="step-num">1</span>
                            <div><strong>Browse</strong> as a guest or <strong>register</strong> a buyer account</div>
                        </li>
                        <li>
                            <span class="step-num">2</span>
                            <div>Search and <strong>filter farmers</strong> by crop type or village</div>
                        </li>
                        <li>
                            <span class="step-num">3</span>
                            <div><strong>Contact farmers</strong> directly to negotiate price and arrange pickup</div>
                        </li>
                    </ul>
                    <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
                        <a href="{{ route('browse') }}" class="btn btn-primary" style="flex:1;">Browse Produce</a>
                        <a href="{{ route('register') }}" class="btn btn-outline" style="flex:1;">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SMS Shortcode Banner -->
    <div class="container">
        <div class="shortcode-banner animate d3">
            <h3>🌱 Farmers: Register in 30 Seconds via SMS</h3>
            <p>No app download. No internet. Just send a text from any phone in Botswana.</p>
            <div class="shortcode-box">68322</div>
            <p class="shortcode-note">Text REGISTER to start • Works on Mascom, Orange & BTC • Free registration</p>
        </div>
    </div>

    <!-- Guest Browse CTA -->
    <div class="container">
        <div class="browse-cta animate d3">
            <h3>👀 See What's Available Right Now</h3>
            <p>You don't need an account to browse farmer listings. View available crops, locations, and farmer details. Register when you're ready to contact a farmer.</p>
            <a href="{{ route('browse') }}" class="btn btn-primary" style="font-size: 1rem; padding: 0.8rem 2rem;">
                Browse All Farmers & Produce →
            </a>
        </div>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h4>🌿 Molemi Link</h4>
                <p style="color: #CDD6C7; font-size: 0.85rem; line-height: 1.5;">
                    Connecting Botswana's rural horticulture farmers with buyers through inclusive technology.
                </p>
            </div>
            <div class="footer-col">
                <h4>For Farmers</h4>
                <a href="#how-to-register">How to Register</a>
                
            </div>
            <div class="footer-col">
                <h4>For Buyers</h4>
                <a href="{{ route('browse') }}">Browse Produce</a>
                <a href="{{ route('register') }}">Create Account</a>
                <a href="{{ route('login') }}">Login</a>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <a href="">📞 68322</a>
                
            </div>
        </div>
        <div class="footer-bottom">
            © {{ date('Y') }} Molemi Link Botswana. Empowering smallholder farmers with inclusive technology.<br>
            Feature phone compatible • SMS Code: 68322 • Works on all networks
        </div>
    </div>
</footer>



    <script>
    (function() {
        console.log("Molemi Link loaded — Farmers: 68322 | Buyers: /browse");
    })();

    // Smooth scroll for all anchor links + fix sticky header offset
    document.querySelectorAll('a[href^="#"]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            var targetId = this.getAttribute('href').slice(1);
            var target   = document.getElementById(targetId);
            if (!target) return;

            e.preventDefault();

            // Account for sticky header height
            var headerHeight = document.querySelector('.site-header')?.offsetHeight ?? 0;
            var targetTop    = target.getBoundingClientRect().top + window.scrollY - headerHeight - 16;

            // Force element visible before scrolling (in case animation hasn't fired)
            target.style.opacity  = '1';
            target.style.transform = 'none';

            window.scrollTo({ top: targetTop, behavior: 'smooth' });

            // Briefly highlight the card
            target.style.transition = 'box-shadow 0.3s ease';
            target.style.boxShadow  = '0 0 0 3px #2B5E2B55';
            setTimeout(function() {
                target.style.boxShadow = '';
            }, 1800);
        });
    });
</script>

</body>
</html>

