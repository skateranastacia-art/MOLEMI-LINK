<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Browse Produce — Molemi Link</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|display=swap" rel="stylesheet" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: #FEFCF5;
            color: #2C2A24;
            line-height: 1.55;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }
        header {
            padding: 1rem 0;
            border-bottom: 1px solid #E8E2D4;
            background: #FEFCF5;
            position: sticky;
            top: 0;
            z-index: 50;
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .logo {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2B5E2B;
            text-decoration: none;
        }
        .logo span { color: #D98C2B; }
        .nav { display: flex; gap: 0.75rem; align-items: center; }
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 0.5rem 1.1rem;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-outline { border-color: #2B5E2B; color: #2B5E2B; }
        .btn-outline:hover { background: #2B5E2B; color: white; }
        .btn-primary { background: #2B5E2B; color: white; }
        .btn-primary:hover { background: #1F451F; }
        .btn-ghost { color: #5C5748; }

        .page-header {
            padding: 2.5rem 0 1.5rem;
        }
        .page-header h1 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #1A3A1A;
            margin-bottom: 0.5rem;
        }
        .page-header p {
            color: #5C5748;
            font-size: 1rem;
        }

        .filters {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .filter-chip {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            border: 1.5px solid #E8E2D4;
            background: white;
            font-size: 0.85rem;
            color: #5C5748;
            cursor: pointer;
            transition: all 0.15s;
        }
        .filter-chip:hover, .filter-chip.active {
            border-color: #2B5E2B;
            background: #E8F5E8;
            color: #2B5E2B;
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.25rem;
            padding-bottom: 3rem;
        }
        .card {
            background: white;
            border-radius: 1.25rem;
            border: 1.5px solid #E8E2D4;
            padding: 1.5rem;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
        }
        .card:hover {
            border-color: #2B5E2B;
            box-shadow: 0 8px 24px rgba(43,94,43,0.08);
            transform: translateY(-2px);
        }
        .card-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.25rem 0.6rem;
            border-radius: 20px;
            background: #E8F5E8;
            color: #2B5E2B;
            margin-bottom: 0.75rem;
            width: fit-content;
        }
        .crop-name {
            font-size: 1.2rem;
            font-weight: 800;
            color: #1A3A1A;
            margin-bottom: 0.25rem;
            text-transform: capitalize;
        }
        .crop-price {
            font-size: 1.4rem;
            font-weight: 800;
            color: #D98C2B;
            margin-bottom: 0.75rem;
        }
        .crop-price small {
            font-size: 0.85rem;
            color: #7A7568;
            font-weight: 500;
        }
        .crop-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: #3A3A32;
            margin-bottom: 0.4rem;
        }
        .crop-detail strong {
            color: #1A1A1A;
            min-width: 70px;
        }
        .divider {
            height: 1px;
            background: #F0EBE0;
            margin: 1rem 0;
        }
        .farmer-row {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .farmer-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2B5E2B, #D98C2B);
            display: inline-flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 0.85rem;
        }
        .farmer-name {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1A1A1A;
        }
        .farmer-village {
            font-size: 0.78rem;
            color: #7A7568;
        }
        .card-footer {
            margin-top: auto;
            padding-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .listed-date {
            font-size: 0.75rem;
            color: #9A9588;
        }
        .contact-btn {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            background: #2B5E2B;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }
        .contact-btn:hover { background: #1F451F; }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }
        .empty-state-icon { font-size: 3rem; margin-bottom: 1rem; }
        .empty-state h3 { font-size: 1.3rem; color: #1A3A1A; margin-bottom: 0.5rem; }
        .empty-state p { color: #5C5748; margin-bottom: 1.5rem; }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.4rem;
            padding: 2rem 0;
        }
        .pagination a, .pagination span {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.85rem;
            text-decoration: none;
            color: #5C5748;
            border: 1px solid #E8E2D4;
        }
        .pagination a:hover { background: #E8F5E8; border-color: #2B5E2B; color: #2B5E2B; }
        .pagination span { background: #2B5E2B; color: white; border-color: #2B5E2B; }

        footer {
            background: #1A2E15;
            color: #CDD6C7;
            padding: 2rem;
            text-align: center;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<header>
    <div class="container header-inner">
        <a href="/" class="logo">🌿 MOLEMI <span>LINK</span></a>
        <div class="nav">
            <a href="/" class="btn btn-ghost">Home</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            @endauth
        </div>
    </div>
</header>

<main class="container">
    <div class="page-header">
        <h1>🥬 Browse Fresh Produce</h1>
        <p>Discover horticulture produce listed by farmers across Botswana. Contact farmers directly to negotiate and arrange pickup.</p>
    </div>

    <div class="filters">
        <span class="filter-chip active">All</span>
        <span class="filter-chip">Vegetables</span>
        <span class="filter-chip">Fruits</span>
        <span class="filter-chip">Grains</span>
        <span class="filter-chip">Legumes</span>
    </div>

    @if($listings->count() > 0)
    <div class="grid">
        @foreach($listings as $listing)
        <div class="card">
            <span class="card-badge">🟢 Available</span>
            <div class="crop-name">{{ $listing->crop }}</div>
            <div class="crop-price">
                P{{ number_format($listing->price, 2) }}
                <small>total</small>
            </div>
            <div class="crop-detail">
                <strong>Quantity:</strong> {{ $listing->quantity }} {{ $listing->unit }}
            </div>
            <div class="crop-detail">
                <strong>Price/Qty:</strong> P{{ number_format($listing->price / $listing->quantity, 2) }} per {{ $listing->unit }}
            </div>

            <div class="divider"></div>

            <div class="farmer-row">
                <div class="farmer-avatar">{{ strtoupper(substr($listing->farmer->name ?? 'F', 0, 1)) }}</div>
                <div>
                    <div class="farmer-name">{{ $listing->farmer->name ?? 'Unknown Farmer' }}</div>
                    <div class="farmer-village">📍 {{ $listing->farmer->village ?? 'Unknown' }}</div>
                </div>
            </div>

            <div class="card-footer">
                <span class="listed-date">Listed {{ $listing->created_at->diffForHumans() }}</span>
                @auth
                    <button class="contact-btn">Contact Farmer</button>
                @else
                    <a href="{{ route('login') }}" class="contact-btn">Login to Contact</a>
                @endauth
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $listings->links() }}
    </div>
    @else
    <div class="empty-state">
        <div class="empty-state-icon">🌱</div>
        <h3>No Produce Listed Yet</h3>
        <p>Be the first! If you're a farmer, text <strong>REGISTER</strong> to <strong>68322</strong>, then text your listing:<br><code>sell maize 100kg p20</code></p>
        <a href="/" class="btn btn-primary" style="margin-top: 0.5rem;">← Back to Home</a>
    </div>
    @endif
</main>

<footer>
    © {{ date('Y') }} Molemi Link Botswana • Farmers: Text 68322 • Buyers: Web Platform
</footer>

</body>
</html>

