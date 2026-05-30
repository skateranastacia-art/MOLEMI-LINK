<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Browse Produce — Molemi Link</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:400,500,600,700,900italic&family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet">

    <style>
        :root {
            --earth:    #1A2418;
            --forest:   #235C23;
            --canopy:   #2E7A2E;
            --leaf:     #4FA84F;
            --pale:     #A8D5A2;
            --mist:     #EEF5EB;
            --gold:     #D4821E;
            --amber:    #F0A830;
            --honey:    #FEF3DC;
            --cream:    #FDFAF2;
            --dust:     #E6DEC8;
            --bark:     #7A6040;
            --shadow:   rgba(26,36,24,0.10);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: var(--cream);
            color: var(--earth);
            min-height: 100vh;
        }

        /* ── HEADER ── */
        header {
            background: var(--earth);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-family: 'Fraunces', serif;
            font-size: 1.45rem;
            font-weight: 900;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: -0.5px;
        }

        .logo em { color: var(--amber); font-style: italic; }

        .nav { display: flex; gap: 0.5rem; align-items: center; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 1.2rem;
            border-radius: 100px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.82rem;
            text-decoration: none;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.18s;
        }

        .btn-ghost { color: #7a9970; }
        .btn-ghost:hover { color: #fff; }
        .btn-outline { border-color: var(--leaf); color: var(--leaf); }
        .btn-outline:hover { background: var(--forest); color: #fff; border-color: var(--forest); }
        .btn-primary { background: var(--gold); color: #fff; border-color: var(--gold); }
        .btn-primary:hover { background: #be6f12; border-color: #be6f12; transform: translateY(-1px); }

        /* ── HERO ── */
        .hero {
            background: var(--earth);
            padding: 0;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 80px;
            background: linear-gradient(to bottom, transparent, var(--cream));
            pointer-events: none;
            z-index: 2;
        }

        /* Decorative circles */
        .hero-deco {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .hero-deco::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(78,168,78,0.14) 0%, transparent 70%);
            top: -150px; right: -100px;
        }
        .hero-deco::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(212,130,30,0.10) 0%, transparent 70%);
            bottom: 0; left: 10%;
        }

        .hero-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 3.5rem 2rem 5rem;
            position: relative;
            z-index: 1;
        }

        .hero-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(78,168,78,0.15);
            border: 1px solid rgba(78,168,78,0.3);
            border-radius: 100px;
            padding: 0.3rem 0.85rem;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--pale);
            margin-bottom: 1.25rem;
        }

        .hero-tag::before {
            content: '';
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--leaf);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }

        .hero h1 {
            font-family: 'Fraunces', serif;
            font-size: clamp(2.4rem, 5vw, 3.6rem);
            font-weight: 900;
            color: #fff;
            line-height: 1.05;
            letter-spacing: -1.5px;
            margin-bottom: 1rem;
        }

        .hero h1 em { color: var(--amber); font-style: italic; }

        .hero-desc {
            color: #6a8a62;
            font-size: 1rem;
            max-width: 520px;
            line-height: 1.65;
            margin-bottom: 2rem;
        }

        /* Search */
        .search-wrap {
            display: flex;
            gap: 0.5rem;
            max-width: 580px;
            margin-bottom: 2rem;
        }

        .search-field {
            flex: 1;
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.06);
            border: 1.5px solid rgba(78,168,78,0.25);
            border-radius: 12px;
            padding: 0 1rem;
            transition: all 0.2s;
        }

        .search-field:focus-within {
            border-color: var(--leaf);
            background: rgba(255,255,255,0.1);
            box-shadow: 0 0 0 3px rgba(78,168,78,0.1);
        }

        .search-icon { color: #4a6e44; font-size: 1rem; margin-right: 0.6rem; flex-shrink: 0; }

        .search-field input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.92rem;
            color: #fff;
            padding: 0.8rem 0;
        }

        .search-field input::placeholder { color: #3f5e3a; }

        .clear-btn {
            background: none; border: none;
            color: #3f5e3a; cursor: pointer;
            font-size: 0.9rem; padding: 0.25rem;
            display: none;
        }
        .search-field input:not(:placeholder-shown) ~ .clear-btn { display: block; }

        .search-submit {
            padding: 0 1.5rem;
            background: var(--forest);
            color: #fff;
            border: 1.5px solid var(--canopy);
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .search-submit:hover { background: var(--canopy); transform: translateY(-1px); }

        /* Stats */
        .stats-row {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .stat {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
        }

        .stat-num {
            font-family: 'Fraunces', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.72rem;
            color: #4a6e44;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .stat-divider {
            width: 1px;
            background: rgba(78,168,78,0.2);
            align-self: stretch;
        }

        /* ── MAIN BODY ── */
        .page-body {
            max-width: 1320px;
            margin: 0 auto;
            padding: 2.5rem 2rem 5rem;
        }

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .toolbar-left { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }

        .toolbar-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a09070;
        }

        .filter-chips { display: flex; gap: 0.4rem; flex-wrap: wrap; }

        .chip {
            padding: 0.38rem 0.95rem;
            border-radius: 100px;
            border: 1.5px solid var(--dust);
            background: white;
            font-size: 0.78rem;
            font-weight: 600;
            color: #7a6a50;
            cursor: pointer;
            transition: all 0.15s;
            white-space: nowrap;
            user-select: none;
        }

        .chip:hover { border-color: var(--forest); color: var(--forest); background: var(--mist); }

        .chip.active {
            border-color: var(--forest);
            background: var(--forest);
            color: white;
        }

        .sort-wrap { display: flex; align-items: center; gap: 0.5rem; }

        .sort-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a09070;
            white-space: nowrap;
        }

        .sort-select {
            padding: 0.42rem 2rem 0.42rem 0.85rem;
            border: 1.5px solid var(--dust);
            border-radius: 8px;
            background: white url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23a09070' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 0.7rem center;
            appearance: none;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--earth);
            cursor: pointer;
            outline: none;
        }

        .sort-select:focus { border-color: var(--forest); }

        /* ── RESULT BANNER ── */
        .result-banner {
            display: none;
            align-items: center;
            justify-content: space-between;
            background: var(--mist);
            border: 1.5px solid #c0d8b8;
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            margin-bottom: 1.5rem;
            font-size: 0.88rem;
            color: var(--forest);
            font-weight: 500;
            gap: 1rem;
        }

        .result-banner.visible { display: flex; }

        .result-banner strong { color: var(--earth); }

        .result-banner button {
            background: none; border: none;
            color: var(--forest); cursor: pointer;
            font-size: 0.8rem; font-weight: 700;
            text-decoration: underline;
            white-space: nowrap;
        }

        /* ── GRID ── */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        /* ── CARD ── */
        .card {
            background: white;
            border-radius: 18px;
            border: 1.5px solid var(--dust);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: all 0.22s cubic-bezier(0.34, 1.2, 0.64, 1);
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--forest), var(--leaf));
            opacity: 0;
            transition: opacity 0.2s;
        }

        .card:hover {
            border-color: #b8d4b0;
            box-shadow: 0 16px 48px rgba(26,36,24,0.11), 0 4px 12px rgba(26,36,24,0.06);
            transform: translateY(-4px);
        }

        .card:hover::before { opacity: 1; }

        /* Card top section with color band */
        .card-band {
            background: linear-gradient(135deg, var(--mist) 0%, #f0f7ec 100%);
            padding: 1.25rem 1.35rem 1rem;
            border-bottom: 1px solid var(--dust);
        }

        .card-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.85rem;
        }

        .badge-avail {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.66rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 0.22rem 0.65rem;
            border-radius: 100px;
            background: #dcf0d8;
            color: var(--forest);
            border: 1px solid #b8d8b0;
        }

        .badge-avail::before {
            content: '';
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #3aad3a;
            animation: pulse 2s infinite;
        }

        .listed-time {
            font-size: 0.7rem;
            color: #a09070;
            font-weight: 500;
        }

        .crop-emoji {
            font-size: 2.2rem;
            line-height: 1;
            margin-bottom: 0.35rem;
        }

        .crop-name {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--earth);
            letter-spacing: -0.4px;
            text-transform: capitalize;
            line-height: 1.1;
        }

        /* Card body */
        .card-body {
            padding: 1.1rem 1.35rem;
            flex: 1;
        }

        .price-block {
            display: flex;
            align-items: flex-end;
            gap: 0.5rem;
            margin-bottom: 1.1rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed var(--dust);
        }

        .price-main {
            font-family: 'Fraunces', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            letter-spacing: -1px;
            line-height: 1;
        }

        .price-currency {
            font-size: 1rem;
            font-weight: 600;
            color: var(--bark);
            margin-bottom: 0.2rem;
        }

        .price-meta {
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
            margin-bottom: 0.2rem;
        }

        .price-label {
            font-size: 0.68rem;
            color: #a09070;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .per-unit {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--forest);
        }

        .details-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.6rem;
        }

        .detail-cell {
            background: var(--cream);
            border: 1px solid var(--dust);
            border-radius: 10px;
            padding: 0.6rem 0.75rem;
        }

        .detail-label {
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #b0a080;
            margin-bottom: 0.15rem;
        }

        .detail-value {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--earth);
        }

        /* Card footer */
        .card-footer {
            padding: 0.9rem 1.35rem;
            background: #fafaf7;
            border-top: 1.5px solid var(--dust);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .farmer-chip {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            min-width: 0;
        }

        .farmer-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--forest) 0%, var(--gold) 100%);
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 0.85rem;
            flex-shrink: 0;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(26,36,24,0.15);
        }

        .farmer-text { min-width: 0; }

        .farmer-name {
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--earth);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .farmer-location {
            font-size: 0.7rem;
            color: #a09070;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .contact-btn {
            flex-shrink: 0;
            padding: 0.5rem 1.15rem;
            border-radius: 100px;
            background: var(--earth);
            color: white;
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.2px;
        }

        .contact-btn:hover {
            background: var(--forest);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(35,92,35,0.25);
        }

        .login-btn {
            flex-shrink: 0;
            padding: 0.5rem 1.15rem;
            border-radius: 100px;
            background: transparent;
            color: var(--forest);
            font-size: 0.78rem;
            font-weight: 700;
            text-decoration: none;
            border: 1.5px solid var(--leaf);
            transition: all 0.15s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .login-btn:hover { background: var(--forest); color: white; }

        /* ── EMPTY STATE ── */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 6rem 2rem;
        }

        .empty-icon { font-size: 4rem; margin-bottom: 1.25rem; opacity: 0.6; }

        .empty-state h3 {
            font-family: 'Fraunces', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--earth);
            margin-bottom: 0.6rem;
        }

        .empty-state p {
            color: #7a7060;
            max-width: 420px;
            margin: 0 auto 1.75rem;
            line-height: 1.7;
            font-size: 0.92rem;
        }

        /* ── PAGINATION ── */
        .pagination-wrap {
            display: flex;
            justify-content: center;
            padding: 2.5rem 0 0;
        }

        /* ── MODAL ── */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(10,18,10,0.65);
            backdrop-filter: blur(6px);
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.22s;
        }

        .modal-backdrop.open {
            opacity: 1;
            pointer-events: all;
        }

        .modal {
            background: white;
            border-radius: 22px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 32px 80px rgba(0,0,0,0.25);
            transform: translateY(20px) scale(0.97);
            transition: transform 0.25s cubic-bezier(0.34, 1.2, 0.64, 1);
            overflow: hidden;
        }

        .modal-backdrop.open .modal { transform: translateY(0) scale(1); }

        .modal-header {
            background: var(--earth);
            padding: 1.35rem 1.6rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }

        .modal-header::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--forest), var(--gold));
        }

        .modal-header-left { display: flex; flex-direction: column; gap: 0.15rem; }

        .modal-eyebrow {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--pale);
            opacity: 0.7;
        }

        .modal-header h3 {
            font-family: 'Fraunces', serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            letter-spacing: -0.3px;
        }

        .modal-close {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 8px;
            color: #7a9970;
            font-size: 1rem;
            cursor: pointer;
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.15s;
        }

        .modal-close:hover { color: white; background: rgba(255,255,255,0.15); }

        .modal-body { padding: 1.5rem 1.6rem; }

        .listing-card {
            background: var(--cream);
            border: 1.5px solid var(--dust);
            border-radius: 14px;
            padding: 1.1rem;
            margin-bottom: 1.25rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem 1rem;
        }

        .lc-item { display: flex; flex-direction: column; gap: 0.15rem; }
        .lc-label { font-size: 0.62rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: #b0a080; }
        .lc-value { font-size: 0.9rem; font-weight: 700; color: var(--earth); }
        .lc-value.price { color: var(--gold); font-family: 'Fraunces', serif; font-size: 1.1rem; }

        .buyer-tag {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: var(--mist);
            border: 1px solid #c0d8b8;
            border-radius: 10px;
            padding: 0.7rem 0.9rem;
            margin-bottom: 1.1rem;
            font-size: 0.8rem;
            color: #3a6a35;
            font-weight: 500;
        }

        .buyer-tag-icon { font-size: 1rem; flex-shrink: 0; }

        .buyer-tag strong { color: var(--forest); }

        .contact-status {
            display: none;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
            align-items: center;
            gap: 0.5rem;
        }

        .contact-status.success { display: flex; background: #dcf0d8; color: var(--forest); border: 1.5px solid #b8d8b0; }
        .contact-status.error   { display: flex; background: #fdecea; color: #b92b27; border: 1.5px solid #f5c2be; }

        .field { margin-bottom: 0.9rem; }

        .field label {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #8a7a60;
            margin-bottom: 0.4rem;
        }

        .field input,
        .field textarea {
            width: 100%;
            padding: 0.72rem 0.95rem;
            border: 1.5px solid var(--dust);
            border-radius: 10px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.88rem;
            color: var(--earth);
            background: white;
            transition: all 0.15s;
            outline: none;
        }

        .field input:focus,
        .field textarea:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(35,92,35,0.08);
        }

        .field textarea { resize: none; }

        .field input[readonly] {
            background: var(--cream);
            color: #8a7a60;
        }

        .submit-btn {
            width: 100%;
            padding: 0.9rem;
            background: var(--earth);
            color: white;
            border: none;
            border-radius: 12px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.18s;
            letter-spacing: 0.2px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .submit-btn:hover { background: var(--forest); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(35,92,35,0.25); }
        .submit-btn:disabled { opacity: 0.55; cursor: not-allowed; transform: none; box-shadow: none; }

        /* ── FOOTER ── */
        footer {
            background: var(--earth);
            color: #4a6a44;
            padding: 1.75rem 2rem;
            text-align: center;
            font-size: 0.78rem;
            border-top: 3px solid var(--forest);
        }

        footer strong { color: #7a9a74; }

        /* ── RESPONSIVE ── */
        @media (max-width: 680px) {
            .hero-inner { padding: 2.5rem 1.25rem 4rem; }
            .search-wrap { flex-direction: column; }
            .search-submit { padding: 0.75rem; width: 100%; text-align: center; }
            .toolbar { flex-direction: column; align-items: flex-start; }
            .stats-row { gap: 1.25rem; }
            .stat-divider { display: none; }
            .page-body { padding: 1.75rem 1.25rem 4rem; }
            .header-inner { padding: 0 1.25rem; }
        }

        /* Staggered card animation on load */
        @keyframes card-in {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card {
            animation: card-in 0.4s ease both;
        }

        .card:nth-child(1)  { animation-delay: 0.05s; }
        .card:nth-child(2)  { animation-delay: 0.10s; }
        .card:nth-child(3)  { animation-delay: 0.15s; }
        .card:nth-child(4)  { animation-delay: 0.20s; }
        .card:nth-child(5)  { animation-delay: 0.25s; }
        .card:nth-child(6)  { animation-delay: 0.30s; }
        .card:nth-child(7)  { animation-delay: 0.35s; }
        .card:nth-child(8)  { animation-delay: 0.40s; }
        .card:nth-child(9)  { animation-delay: 0.45s; }
    </style>
</head>
<body>

{{-- ── HEADER ── --}}
<header>
    <div class="header-inner">
        <a href="/" class="logo">🌿 MOLEMI <em>LINK</em></a>
        <div class="nav">
            <a href="/" class="btn btn-ghost">Home</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Dashboard →</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            @endauth
        </div>
    </div>
</header>

{{-- ── HERO ── --}}
<section class="hero">
    <div class="hero-deco"></div>
    <div class="hero-inner">

        <div class="hero-tag">Fresh from the farm · Botswana</div>

        <h1>Browse <em>Fresh</em><br>Produce</h1>
        <p class="hero-desc">Horticulture produce listed directly by farmers across Botswana. No middlemen — contact farmers and arrange directly.</p>

        <form method="GET" action="{{ route('browse') }}" id="searchForm">
            <div class="search-wrap">
                <div class="search-field">
                    <span class="search-icon">🔍</span>
                    <input
                        type="text"
                        name="q"
                        id="searchInput"
                        value="{{ request('q') }}"
                        placeholder="Search crop, village or farmer name…"
                        autocomplete="off">
                    <button type="button" class="clear-btn" onclick="clearSearch()">✕</button>
                </div>
                <button type="submit" class="search-submit">Search</button>
            </div>
        </form>

        <div class="stats-row">
            <div class="stat">
                <span class="stat-num">{{ \App\Models\ProduceListing::where('status','available')->count() }}</span>
                <span class="stat-label">Listings available</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat">
                <span class="stat-num">{{ \App\Models\Farmer::whereNotNull('pin')->count() }}</span>
                <span class="stat-label">Farmers registered</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat">
                <span class="stat-num">{{ \App\Models\Farmer::whereNotNull('village')->distinct('village')->count('village') }}</span>
                <span class="stat-label">Villages</span>
            </div>
        </div>

    </div>
</section>

{{-- ── MAIN ── --}}
<main class="page-body">

    {{-- TOOLBAR --}}
    <div class="toolbar">
        <div class="toolbar-left">
            <span class="toolbar-label">Filter</span>
            <div class="filter-chips" id="filterChips">
                <span class="chip active" data-filter="all"       onclick="filterChip(this,'all')">All produce</span>
                <span class="chip"        data-filter="vegetable" onclick="filterChip(this,'vegetable')">🥦 Vegetables</span>
                <span class="chip"        data-filter="fruit"     onclick="filterChip(this,'fruit')">🍊 Fruits</span>
                <span class="chip"        data-filter="grain"     onclick="filterChip(this,'grain')">🌾 Grains</span>
                <span class="chip"        data-filter="legume"    onclick="filterChip(this,'legume')">🫘 Legumes</span>
            </div>
        </div>

        <div class="sort-wrap">
            <span class="sort-label">Sort</span>
            <select class="sort-select" onchange="sortListings(this.value)">
                <option value="newest">Newest first</option>
                <option value="price_asc">Price: Low → High</option>
                <option value="price_desc">Price: High → Low</option>
                <option value="qty_desc">Most quantity</option>
            </select>
        </div>
    </div>

    {{-- SEARCH RESULT BANNER --}}
    @if(request('q'))
    <div class="result-banner visible">
        <span>Showing <strong>{{ $listings->total() }} {{ Str::plural('listing', $listings->total()) }}</strong> for "<strong>{{ request('q') }}</strong>"</span>
        <button onclick="clearSearch()">✕ Clear search</button>
    </div>
    @endif

    {{-- GRID --}}
    @if($listings->count() > 0)
    <div class="grid" id="listingsGrid">
        @foreach($listings as $listing)

        {{-- Map crop to emoji --}}
        @php
            $cropLower = strtolower($listing->crop);
            $emoji = '🌿';
            $emojiMap = [
                'tomato'=>'🍅','spinach'=>'🥬','cabbage'=>'🥬','carrot'=>'🥕','onion'=>'🧅',
                'pepper'=>'🫑','lettuce'=>'🥬','potato'=>'🥔','sweet potato'=>'🍠',
                'mango'=>'🥭','banana'=>'🍌','orange'=>'🍊','apple'=>'🍎',
                'watermelon'=>'🍉','melon'=>'🍈','avocado'=>'🥑','lemon'=>'🍋',
                'maize'=>'🌽','corn'=>'🌽','wheat'=>'🌾','sorghum'=>'🌾',
                'bean'=>'🫘','groundnut'=>'🥜','peanut'=>'🥜','pea'=>'🫛',
            ];
            foreach($emojiMap as $key => $em) {
                if(str_contains($cropLower, $key)) { $emoji = $em; break; }
            }
        @endphp

        <div class="card"
             data-crop="{{ $cropLower }}"
             data-price="{{ $listing->price }}"
             data-qty="{{ $listing->quantity }}"
             data-date="{{ $listing->created_at->timestamp }}">

            {{-- Top band --}}
            <div class="card-band">
                <div class="card-meta-row">
                    <span class="badge-avail">Available</span>
                    <span class="listed-time">{{ $listing->created_at->diffForHumans() }}</span>
                </div>
                <div class="crop-emoji">{{ $emoji }}</div>
                <div class="crop-name">{{ ucfirst($listing->crop) }}</div>
            </div>

            {{-- Body --}}
            <div class="card-body">
                <div class="price-block">
                    <span class="price-currency">P</span>
                    <span class="price-main">{{ number_format($listing->price, 2) }}</span>
                    <div class="price-meta">
                        <span class="price-label">Total price</span>
                        <span class="per-unit">P{{ number_format($listing->price / max($listing->quantity, 0.01), 2) }} / {{ $listing->unit }}</span>
                    </div>
                </div>

                <div class="details-row">
                    <div class="detail-cell">
                        <div class="detail-label">Quantity</div>
                        <div class="detail-value">{{ $listing->quantity }} {{ $listing->unit }}</div>
                    </div>
                    <div class="detail-cell">
                        <div class="detail-label">Village</div>
                        <div class="detail-value">{{ $listing->farmer->village ?? '—' }}</div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="card-footer">
                <div class="farmer-chip">
                    <div class="farmer-avatar">
                        {{ strtoupper(substr($listing->farmer->name ?? 'F', 0, 1)) }}
                    </div>
                    <div class="farmer-text">
                        <div class="farmer-name">{{ $listing->farmer->name ?? 'Unknown Farmer' }}</div>
                        <div class="farmer-location">📍 {{ $listing->farmer->village ?? 'Unknown village' }}</div>
                    </div>
                </div>

                @auth
                    <button class="contact-btn"
                        onclick="openModal(
                            {{ $listing->id }},
                            '{{ addslashes($listing->farmer->name ?? 'Farmer') }}',
                            '{{ addslashes(ucfirst($listing->crop)) }}',
                            '{{ $listing->quantity }} {{ $listing->unit }}',
                            'P{{ number_format($listing->price, 2) }}'
                        )">
                        Contact →
                    </button>
                @else
                    <a href="{{ route('login') }}" class="login-btn">Login to contact</a>
                @endauth
            </div>

        </div>
        @endforeach
    </div>

    <div class="pagination-wrap">
        {{ $listings->appends(request()->query())->links() }}
    </div>

    @else
    <div class="grid">
        <div class="empty-state">
            <div class="empty-icon">🌱</div>
            <h3>{{ request('q') ? 'No results found' : 'No Produce Listed Yet' }}</h3>
            <p>
                @if(request('q'))
                    No listings match <strong>"{{ request('q') }}"</strong>. Try a different crop name or village.
                @else
                    Farmers list produce by texting <strong>SELL</strong> to shortcode <strong>68322</strong>.<br>
                    Example: <code>SELL Maize 100kg P20</code>
                @endif
            </p>
            @if(request('q'))
                <a href="{{ route('browse') }}" class="btn btn-primary">View all listings</a>
            @else
                <a href="/" class="btn btn-primary">← Back to Home</a>
            @endif
        </div>
    </div>
    @endif

</main>

{{-- ── FOOTER ── --}}
<footer>
    © {{ date('Y') }} <strong>Molemi Link</strong> Botswana &nbsp;·&nbsp;
    Farmers: Text <strong>68322</strong> &nbsp;·&nbsp;
    Buyers: <strong>Web Platform</strong>
</footer>

{{-- ── CONTACT MODAL ── --}}
<div class="modal-backdrop" id="modalBackdrop" onclick="closeModalOnBackdrop(event)">
    <div class="modal" id="modal">

        <div class="modal-header">
            <div class="modal-header-left">
                <span class="modal-eyebrow">Reach out</span>
                <h3>📞 Contact Farmer</h3>
            </div>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>

        <div class="modal-body">

            <div class="listing-card">
                <div class="lc-item">
                    <span class="lc-label">Farmer</span>
                    <span class="lc-value" id="m-farmer"></span>
                </div>
                <div class="lc-item">
                    <span class="lc-label">Crop</span>
                    <span class="lc-value" id="m-crop"></span>
                </div>
                <div class="lc-item">
                    <span class="lc-label">Quantity</span>
                    <span class="lc-value" id="m-qty"></span>
                </div>
                <div class="lc-item">
                    <span class="lc-label">Price</span>
                    <span class="lc-value price" id="m-price"></span>
                </div>
            </div>

            @auth
            <div class="buyer-tag">
                <span class="buyer-tag-icon">👤</span>
                <span>Sending as <strong>{{ auth()->user()->name }}</strong> &nbsp;·&nbsp; {{ auth()->user()->phone ?? 'No phone' }} &nbsp;·&nbsp; {{ auth()->user()->district ?? 'Unknown district' }}</span>
            </div>
            @endauth

            <div class="contact-status" id="contactStatus"></div>

            <div class="field">
                <label>Your Message</label>
                <textarea id="m-message" rows="3"
                    placeholder="e.g. Hi, I'm interested in your maize. Is it still available?"></textarea>
            </div>

            <div class="field">
                <label>Your Phone (farmer will call you back)</label>
                @auth
                <input type="tel" id="m-phone"
                    value="{{ auth()->user()->phone ?? '' }}"
                    placeholder="+267 7X XXX XXX"
                    {{ auth()->user()->phone ? 'readonly' : '' }}>
                @else
                <input type="tel" id="m-phone" placeholder="+267 7X XXX XXX">
                @endauth
            </div>

            <input type="hidden" id="m-listing-id">

            <button class="submit-btn" id="m-submit" onclick="submitContact()">
                <span>📨</span> Send Message to Farmer
            </button>

        </div>
    </div>
</div>

<script>
function clearSearch() {
    document.getElementById('searchInput').value = '';
    window.location = '{{ route("browse") }}';
}

const CATEGORY_KEYWORDS = {
    vegetable: ['tomato','spinach','cabbage','carrot','onion','pepper','lettuce','kale','beet','broccoli','cucumber','potato','sweet potato'],
    fruit:     ['mango','banana','orange','apple','watermelon','melon','grape','pear','avocado','guava','papaya','lemon'],
    grain:     ['maize','wheat','sorghum','millet','rice','corn','barley','oats'],
    legume:    ['bean','lentil','pea','groundnut','soybean','cowpea','chickpea','peanut'],
};

function filterChip(el, category) {
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    document.querySelectorAll('#listingsGrid .card').forEach(card => {
        if (category === 'all') { card.style.display = ''; return; }
        const crop = (card.dataset.crop || '').toLowerCase();
        const match = (CATEGORY_KEYWORDS[category] || []).some(k => crop.includes(k));
        card.style.display = match ? '' : 'none';
    });
}

function sortListings(method) {
    const grid = document.getElementById('listingsGrid');
    if (!grid) return;
    Array.from(grid.querySelectorAll('.card'))
        .sort((a, b) => {
            if (method === 'price_asc')  return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if (method === 'price_desc') return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            if (method === 'qty_desc')   return parseFloat(b.dataset.qty)   - parseFloat(a.dataset.qty);
            return parseInt(b.dataset.date) - parseInt(a.dataset.date);
        })
        .forEach(c => grid.appendChild(c));
}

function openModal(id, farmer, crop, qty, price) {
    document.getElementById('m-listing-id').value = id;
    document.getElementById('m-farmer').textContent = farmer;
    document.getElementById('m-crop').textContent   = crop;
    document.getElementById('m-qty').textContent    = qty;
    document.getElementById('m-price').textContent  = price;
    document.getElementById('m-message').value      = '';
    const status = document.getElementById('contactStatus');
    status.className = 'contact-status';
    status.textContent = '';
    const btn = document.getElementById('m-submit');
    btn.disabled = false;
    btn.innerHTML = '<span>📨</span> Send Message to Farmer';
    document.getElementById('modalBackdrop').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('modalBackdrop').classList.remove('open');
    document.body.style.overflow = '';
}

function closeModalOnBackdrop(e) {
    if (e.target === document.getElementById('modalBackdrop')) closeModal();
}

async function submitContact() {
    const btn     = document.getElementById('m-submit');
    const status  = document.getElementById('contactStatus');
    const message = document.getElementById('m-message').value.trim();
    const phone   = document.getElementById('m-phone').value.trim();

    if (!message) {
        status.className = 'contact-status error';
        status.innerHTML = '❌ Please enter a message before sending.';
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<span style="animation:spin 0.6s linear infinite;display:inline-block">⏳</span> Sending…';
    status.className = 'contact-status';

    try {
        const res  = await fetch('{{ route("contact.farmer") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept':       'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            },
            body: JSON.stringify({
                listing_id:  document.getElementById('m-listing-id').value,
                message, buyer_phone: phone,
            }),
        });

        const data = await res.json();

        if (data.success) {
            status.className = 'contact-status success';
            status.innerHTML = '✅ Message sent! The farmer has been notified via SMS.';
            btn.innerHTML = '✓ Message Sent';
            setTimeout(closeModal, 2800);
        } else {
            status.className = 'contact-status error';
            status.innerHTML = '❌ ' + (data.error ?? 'Failed to send. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<span>📨</span> Send Message to Farmer';
        }
    } catch (err) {
        status.className = 'contact-status error';
        status.innerHTML = '❌ Network error. Please try again.';
        btn.disabled = false;
        btn.innerHTML = '<span>📨</span> Send Message to Farmer';
    }
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>

</body>
</html>