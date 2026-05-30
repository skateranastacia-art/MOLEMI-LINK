<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Molemi Link — Register</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:400,700,900italic&family=dm-sans:400,500,600&display=swap" rel="stylesheet">
    <style>
        :root {
            --earth:  #1C2B1A;
            --forest: #2B5E2B;
            --canopy: #3D7A3D;
            --leaf:   #6BAE6B;
            --mist:   #E8F0E4;
            --gold:   #D98C2B;
            --cream:  #FEFCF5;
            --dust:   #E8E0D0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', system-ui, sans-serif;
            background: var(--cream);
            color: var(--earth);
            min-height: 100vh;
        }

        /* ── HEADER ─────────────────────────────── */
        .site-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--dust);
            background: var(--earth);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Fraunces', serif;
            font-size: 1.3rem;
            font-weight: 900;
            color: var(--mist);
            text-decoration: none;
        }

        .logo em { color: var(--gold); font-style: italic; }

        .header-link {
            color: var(--leaf);
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .header-link:hover { color: white; }

        /* ── PAGE ───────────────────────────────── */
        .page {
            display: flex;
            justify-content: center;
            padding: 3rem 1rem 4rem;
        }

        .card {
            width: 100%;
            max-width: 520px;
            background: white;
            border: 1.5px solid var(--dust);
            border-radius: 20px;
            padding: 2.25rem;
            box-shadow: 0 12px 40px rgba(28,43,26,0.07);
        }

        .card-eyebrow {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--leaf);
            margin-bottom: 0.4rem;
        }

        .card h2 {
            font-family: 'Fraunces', serif;
            font-size: 1.75rem;
            font-weight: 900;
            color: var(--earth);
            margin-bottom: 0.3rem;
            letter-spacing: -0.5px;
        }

        .card-sub {
            color: #7a7060;
            font-size: 0.88rem;
            margin-bottom: 1.75rem;
            line-height: 1.5;
        }

        /* ── FORM FIELDS ────────────────────────── */
        .field { margin-bottom: 1rem; }

        label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #7a7060;
            margin-bottom: 0.35rem;
        }

        input, select {
            width: 100%;
            padding: 0.75rem 0.9rem;
            border: 1.5px solid var(--dust);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--earth);
            background: var(--cream);
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus, select:focus {
            border-color: var(--forest);
            box-shadow: 0 0 0 3px rgba(43,94,43,0.08);
        }

        .field-error {
            font-size: 0.75rem;
            color: #c0392b;
            margin-top: 0.3rem;
        }

        /* ── TWO COLUMN ROW ─────────────────────── */
        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        /* ── SUBMIT ─────────────────────────────── */
        .submit-btn {
            width: 100%;
            padding: 0.9rem;
            border-radius: 10px;
            border: none;
            background: var(--earth);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.15s, transform 0.15s;
            margin-top: 0.5rem;
            letter-spacing: 0.2px;
        }

        .submit-btn:hover {
            background: var(--forest);
            transform: translateY(-1px);
        }

        .footer-text {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.85rem;
            color: #7a7060;
        }

        .footer-text a {
            color: var(--forest);
            font-weight: 600;
            text-decoration: none;
        }

        .footer-text a:hover { color: var(--gold); }

        /* ── SUCCESS MODAL ──────────────────────── */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(28,43,26,0.55);
            backdrop-filter: blur(6px);
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .modal-backdrop.show {
            opacity: 1;
            pointer-events: all;
        }

        .success-modal {
            background: white;
            border-radius: 22px;
            padding: 2.5rem 2rem;
            max-width: 400px;
            width: 100%;
            text-align: center;
            box-shadow: 0 24px 64px rgba(0,0,0,0.18);
            transform: scale(0.9) translateY(20px);
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .modal-backdrop.show .success-modal {
            transform: scale(1) translateY(0);
        }

        /* Animated checkmark */
        .check-circle {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--forest), var(--canopy));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            box-shadow: 0 8px 24px rgba(43,94,43,0.25);
            animation: pop-in 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) 0.15s both;
        }

        @keyframes pop-in {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }

        .check-circle svg {
            width: 36px;
            height: 36px;
            stroke: white;
            stroke-width: 3;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .check-circle svg path {
            stroke-dasharray: 50;
            stroke-dashoffset: 50;
            animation: draw-check 0.4s ease 0.5s forwards;
        }

        @keyframes draw-check {
            to { stroke-dashoffset: 0; }
        }

        .success-modal h3 {
            font-family: 'Fraunces', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--earth);
            margin-bottom: 0.5rem;
            letter-spacing: -0.3px;
        }

        .success-modal p {
            color: #7a7060;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }

        .success-modal p strong { color: var(--forest); }

        .modal-actions {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .modal-btn-primary {
            display: block;
            padding: 0.8rem;
            border-radius: 10px;
            background: var(--earth);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: background 0.15s;
        }

        .modal-btn-primary:hover { background: var(--forest); }

        .modal-btn-ghost {
            display: block;
            padding: 0.7rem;
            border-radius: 10px;
            border: 1.5px solid var(--dust);
            color: #7a7060;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: border-color 0.15s, color 0.15s;
        }

        .modal-btn-ghost:hover { border-color: var(--forest); color: var(--forest); }

        /* Confetti dots */
        .confetti-wrap {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            border-radius: 22px;
        }

        .dot {
            position: absolute;
            width: 8px; height: 8px;
            border-radius: 50%;
            animation: fall 1.2s ease-out forwards;
            opacity: 0;
        }

        @keyframes fall {
            0%   { transform: translateY(-20px) rotate(0deg); opacity: 1; }
            100% { transform: translateY(180px) rotate(360deg); opacity: 0; }
        }
    </style>
</head>
<body>

{{-- HEADER --}}
<header class="site-header">
    <a href="/" class="logo">🌿 MOLEMI <em>LINK</em></a>
    <a href="{{ route('login') }}" class="header-link">Already have an account? Login →</a>
</header>

{{-- REGISTER FORM --}}
<div class="page">
    <div class="card">

        <div class="card-eyebrow">Join Molemi Link</div>
        <h2>Create Account</h2>
        <p class="card-sub">Connect to Botswana's fresh farm network. Buy directly from local farmers.</p>

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            {{-- Name --}}
            <div class="field">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Kagiso Moreki" required>
                @error('name') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            {{-- Phone + District --}}
            <div class="field-row">
               <div class="field">
    <label>Phone Number</label>
    <div style="display:flex; align-items:center; gap:0;">
        <span style="
            padding: 0.75rem 0.75rem;
            background: var(--dust);
            border: 1.5px solid var(--dust);
            border-right: none;
            border-radius: 10px 0 0 10px;
            font-size: 0.9rem;
            color: var(--earth);
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            white-space: nowrap;
        ">+267</span>
        <input
            type="text"
            name="phone"
            value="{{ old('phone') }}"
            placeholder="71 234 567"
            maxlength="9"
            style="border-radius: 0 10px 10px 0;"
            required>
    </div>
    @error('phone') <div class="field-error">{{ $message }}</div> @enderror
</div>
                <div class="field">
                    <label>District</label>
                    <input type="text" name="district" value="{{ old('district') }}" placeholder="e.g. Central" required>
                    @error('district') <div class="field-error">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Email --}}
            <div class="field">
                <label>Email <span style="font-weight:400;text-transform:none;letter-spacing:0;color:#b0a898">(optional)</span></label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com">
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            {{-- User Type --}}
            <div class="field">
                <label>Account Type</label>
                <select name="user_type" required>
                    <option value="">Select type</option>
                    <option value="buyer" {{ old('user_type') === 'buyer' ? 'selected' : '' }}>Buyer</option>
                </select>
                @error('user_type') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            {{-- Password row --}}
            <div class="field-row">
                <div class="field">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min 8 characters" required>
                    @error('password') <div class="field-error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Repeat password" required>
                </div>
            </div>

            <button type="submit" class="submit-btn">Create My Account →</button>
        </form>

        <div class="footer-text">
            Already have an account? <a href="{{ route('login') }}">Login here</a>
        </div>

    </div>
</div>

{{-- SUCCESS MODAL --}}
@if(session('success'))
<div class="modal-backdrop" id="successModal">
    <div class="success-modal" style="position:relative;">

        {{-- Confetti --}}
        <div class="confetti-wrap" id="confettiWrap"></div>

        {{-- Check circle --}}
        <div class="check-circle">
            <svg viewBox="0 0 24 24">
                <path d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h3>You're In! 🎉</h3>
        <p>
            Welcome to <strong>Molemi Link</strong>.<br>
            Your account has been created. You can now browse fresh produce from farmers across Botswana.
        </p>

        <div class="modal-actions">
            <a href="{{ route('login') }}" class="modal-btn-primary">Login to your account →</a>
            <a href="{{ route('browse') }}" class="modal-btn-ghost">Browse produce first</a>
        </div>

    </div>
</div>

<script>
    // Show modal with slight delay for effect
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(() => {
            document.getElementById('successModal').classList.add('show');
            spawnConfetti();
        }, 150);
    });

    // Confetti dots
    function spawnConfetti() {
        const wrap   = document.getElementById('confettiWrap');
        const colors = ['#2B5E2B','#D98C2B','#6BAE6B','#F5A623','#1C2B1A','#3D7A3D'];
        const count  = 28;

        for (let i = 0; i < count; i++) {
            const dot = document.createElement('div');
            dot.className = 'dot';
            dot.style.cssText = `
                left: ${Math.random() * 100}%;
                top: ${Math.random() * 30}%;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                animation-delay: ${Math.random() * 0.6}s;
                animation-duration: ${0.9 + Math.random() * 0.6}s;
                width: ${5 + Math.random() * 6}px;
                height: ${5 + Math.random() * 6}px;
            `;
            wrap.appendChild(dot);
        }
    }

    // Close on backdrop click
    document.getElementById('successModal').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('show');
    });
</script>
@endif

</body>
</html>