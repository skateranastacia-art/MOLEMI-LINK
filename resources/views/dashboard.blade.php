<x-layouts::app :title="__('Dashboard')">

<style>
@import url('https://fonts.bunny.net/css?family=fraunces:400,500,600,700,900italic&family=plus-jakarta-sans:400,500,600,700,800&display=swap');

:root {
    --forest:  #1D5C1D;
    --canopy:  #267A26;
    --leaf:    #3DA63D;
    --pale:    #C8E6C8;
    --mist:    #F0F7EE;
    --gold:    #B8680A;
    --amber:   #D4820E;
    --honey:   #FEF3DC;
    --cream:   #FDFAF2;
    --white:   #FFFFFF;
    --ink:     #1A2B18;
    --body:    #3D4E3A;
    --muted:   #7A8C76;
    --dust:    #E4DAC8;
    --border:  #DDD5C0;
    --sand:    #F5EDD8;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

.dash-root {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--cream);
    min-height: 100vh;
    color: var(--ink);
}

/* ── TOPBAR ── */
.topbar {
    background: var(--white);
    border-bottom: 2px solid var(--border);
    padding: 0 2rem;
    height: 66px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 50;
    box-shadow: 0 2px 12px rgba(26,43,24,0.06);
}

.topbar-logo {
    font-family: 'Fraunces', serif;
    font-size: 1.35rem;
    font-weight: 900;
    color: var(--forest);
    letter-spacing: -0.5px;
    display: flex; align-items: center; gap: 0.4rem;
}

.topbar-logo em { color: var(--amber); font-style: italic; }

.topbar-right { display: flex; align-items: center; gap: 0.75rem; }

.topbar-user {
    display: flex; align-items: center; gap: 0.55rem;
    background: var(--mist);
    border: 1.5px solid var(--pale);
    border-radius: 100px;
    padding: 0.3rem 0.9rem 0.3rem 0.3rem;
}

.t-avatar {
    width: 30px; height: 30px; border-radius: 50%;
    background: linear-gradient(135deg, var(--forest), var(--amber));
    display: flex; align-items: center; justify-content: center;
    font-size: 0.72rem; font-weight: 800; color: white;
}

.t-name { font-size: 0.8rem; font-weight: 700; color: var(--forest); }

/* ── USER DROPDOWN ── */
.user-menu-wrap { position: relative; }

.user-menu-btn {
    display: flex; align-items: center; gap: 0.55rem;
    background: var(--mist);
    border: 1.5px solid var(--pale);
    border-radius: 100px;
    padding: 0.3rem 0.75rem 0.3rem 0.3rem;
    cursor: pointer; transition: all 0.15s;
    font-family: inherit;
}

.user-menu-btn:hover { border-color: var(--leaf); background: var(--pale); }

.user-menu-btn .um-avatar {
    width: 30px; height: 30px; border-radius: 50%;
    background: linear-gradient(135deg, var(--forest), var(--amber));
    display: flex; align-items: center; justify-content: center;
    font-size: 0.72rem; font-weight: 800; color: white; flex-shrink: 0;
}

.user-menu-btn .um-name { font-size: 0.8rem; font-weight: 700; color: var(--forest); }

.chevron { font-size: 0.55rem; color: var(--muted); transition: transform 0.2s; margin-left: 0.1rem; }
.user-menu-wrap.open .chevron { transform: rotate(180deg); }

.user-dropdown {
    position: absolute; right: 0; top: calc(100% + 0.55rem);
    width: 235px;
    background: white;
    border: 1.5px solid var(--border);
    border-radius: 16px;
    box-shadow: 0 16px 48px rgba(26,43,24,0.14);
    overflow: hidden;
    opacity: 0; pointer-events: none;
    transform: translateY(-8px) scale(0.97);
    transition: all 0.2s cubic-bezier(0.34,1.2,0.64,1);
    z-index: 100;
}

.user-menu-wrap.open .user-dropdown { opacity: 1; pointer-events: all; transform: translateY(0) scale(1); }

.ud-profile {
    padding: 1rem 1.1rem 0.9rem;
    border-bottom: 1px solid var(--border);
    background: var(--mist);
    display: flex; align-items: center; gap: 0.75rem;
}

.ud-avatar {
    width: 40px; height: 40px; border-radius: 50%;
    background: linear-gradient(135deg, var(--forest), var(--amber));
    display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem; font-weight: 800; color: white; flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(29,92,29,0.2);
}

.ud-name { font-size: 0.88rem; font-weight: 800; color: var(--ink); line-height: 1.2; }
.ud-email { font-size: 0.72rem; color: var(--muted); margin-top: 0.1rem; }

.ud-menu { padding: 0.4rem 0; }

.ud-sep { height: 1px; background: var(--border); margin: 0.25rem 0; }

.ud-item {
    display: flex; align-items: center; gap: 0.65rem;
    padding: 0.65rem 1.1rem;
    font-size: 0.84rem; font-weight: 600; color: var(--body);
    text-decoration: none; cursor: pointer;
    transition: background 0.12s;
    border: none; background: none; width: 100%; text-align: left;
    font-family: inherit;
}

.ud-item:hover { background: var(--mist); color: var(--forest); }

.ud-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; flex-shrink: 0;
}

.ud-item.ud-settings .ud-icon { background: #e8f0e4; }
.ud-item.ud-logout   .ud-icon { background: #fdecea; }
.ud-item.ud-logout { color: #c02828; }
.ud-item.ud-logout:hover { background: #fff5f5; }

.browse-btn {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 0.5rem 1.1rem;
    border-radius: 100px;
    background: var(--forest);
    color: white;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700; font-size: 0.8rem;
    text-decoration: none;
    border: none;
    transition: all 0.18s;
}

.browse-btn:hover {
    background: var(--canopy);
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(29,92,29,0.25);
}

/* ── NOTIF BELL ── */
.notif-wrap { position: relative; }

.notif-btn {
    width: 40px; height: 40px;
    border-radius: 12px;
    background: var(--mist);
    border: 1.5px solid var(--pale);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; font-size: 1rem;
    transition: all 0.15s;
    position: relative;
}

.notif-btn:hover { background: var(--pale); border-color: var(--leaf); }

.notif-badge {
    position: absolute; top: -5px; right: -5px;
    min-width: 18px; height: 18px;
    border-radius: 100px;
    background: #E53030; color: white;
    font-size: 0.6rem; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    padding: 0 4px;
    border: 2px solid white;
}

.notif-panel {
    position: absolute; right: 0; top: calc(100% + 0.6rem);
    width: 390px;
    background: white;
    border: 1.5px solid var(--border);
    border-radius: 18px;
    box-shadow: 0 20px 60px rgba(26,43,24,0.14);
    overflow: hidden;
    z-index: 100;
}

.notif-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 1.25rem;
    border-bottom: 1.5px solid var(--border);
    background: var(--mist);
}

.notif-head h4 { font-size: 0.88rem; font-weight: 800; color: var(--ink); }

.mark-all-btn {
    background: none; border: none;
    color: var(--canopy); font-size: 0.75rem; font-weight: 700;
    cursor: pointer; font-family: inherit;
}

.mark-all-btn:hover { color: var(--forest); }

.notif-list { max-height: 440px; overflow-y: auto; }

.notif-item {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid #f0ebe0;
    transition: background 0.12s;
}

.notif-item.unread { background: #f4fbf2; }
.notif-item:hover { background: var(--mist); }

/* ── BODY ── */
.dash-body {
    max-width: 1320px;
    margin: 0 auto;
    padding: 2rem 2rem 5rem;
}

/* ── WELCOME BAND ── */
.welcome-band {
    background: linear-gradient(135deg, var(--forest) 0%, #1a4e1a 40%, #266026 100%);
    border-radius: 22px;
    padding: 2.2rem 2.5rem;
    margin-bottom: 1.75rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    flex-wrap: wrap;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(29,92,29,0.22);
}

/* Decorative rings */
.welcome-band::before {
    content: '';
    position: absolute;
    width: 350px; height: 350px; border-radius: 50%;
    border: 60px solid rgba(255,255,255,0.04);
    top: -100px; right: -80px;
    pointer-events: none;
}

.welcome-band::after {
    content: '';
    position: absolute;
    width: 200px; height: 200px; border-radius: 50%;
    border: 40px solid rgba(255,255,255,0.04);
    bottom: -70px; left: 200px;
    pointer-events: none;
}

.welcome-left { position: relative; z-index: 1; }

.welcome-pill {
    display: inline-flex; align-items: center; gap: 0.45rem;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 100px;
    padding: 0.28rem 0.85rem;
    font-size: 0.65rem; font-weight: 800;
    letter-spacing: 1.3px; text-transform: uppercase;
    color: rgba(255,255,255,0.85);
    margin-bottom: 0.8rem;
}

.welcome-pill::before {
    content: '';
    width: 6px; height: 6px; border-radius: 50%;
    background: #7adf7a;
    animation: blink 2s infinite;
}

@keyframes blink {
    0%,100% { opacity:1; }
    50% { opacity:0.3; }
}

.welcome-band h1 {
    font-family: 'Fraunces', serif;
    font-size: clamp(1.7rem, 3vw, 2.5rem);
    font-weight: 900;
    color: white;
    letter-spacing: -0.8px;
    line-height: 1.1;
    margin-bottom: 0.4rem;
}

.welcome-band h1 em { color: #FFD580; font-style: italic; }

.welcome-band p { color: rgba(255,255,255,0.6); font-size: 0.88rem; }

.welcome-right { position: relative; z-index: 1; }

.clock-box {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 14px;
    padding: 0.85rem 1.25rem;
    text-align: right;
    backdrop-filter: blur(4px);
}

.clock-time {
    font-family: 'Fraunces', serif;
    font-size: 2rem; font-weight: 700;
    color: white; letter-spacing: -1px; line-height: 1;
}

.clock-date { font-size: 0.72rem; color: rgba(255,255,255,0.55); margin-top: 0.2rem; }

/* ── STATS ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.75rem;
}

@media (max-width: 900px) { .stats-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 500px) { .stats-grid { grid-template-columns: 1fr 1fr; } }

.stat-card {
    background: white;
    border-radius: 18px;
    border: 1.5px solid var(--border);
    padding: 1.4rem 1.5rem 1.3rem;
    position: relative;
    overflow: hidden;
    transition: transform 0.2s, box-shadow 0.2s;
    animation: rise 0.4s ease both;
}

.stat-card:nth-child(1) { animation-delay: 0.05s; }
.stat-card:nth-child(2) { animation-delay: 0.10s; }
.stat-card:nth-child(3) { animation-delay: 0.15s; }
.stat-card:nth-child(4) { animation-delay: 0.20s; }

@keyframes rise {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 36px rgba(26,43,24,0.10);
}

/* Left accent bar */
.stat-card::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    border-radius: 0 2px 2px 0;
}

.stat-card.s-green::before  { background: linear-gradient(180deg, var(--leaf), var(--canopy)); }
.stat-card.s-amber::before  { background: linear-gradient(180deg, #F0A820, #C06808); }
.stat-card.s-sky::before    { background: linear-gradient(180deg, #38B8E8, #1878C8); }
.stat-card.s-violet::before { background: linear-gradient(180deg, #A058E8, #6028B8); }

/* Tinted bg square */
.stat-icon-wrap {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
    margin-bottom: 1rem;
}

.stat-card.s-green  .stat-icon-wrap { background: #e6f5e6; }
.stat-card.s-amber  .stat-icon-wrap { background: #fef3dc; }
.stat-card.s-sky    .stat-icon-wrap { background: #dcf0fc; }
.stat-card.s-violet .stat-icon-wrap { background: #f0e4fc; }

.stat-num {
    font-family: 'Fraunces', serif;
    font-size: 2.6rem; font-weight: 700;
    letter-spacing: -1.5px; line-height: 1;
    display: block; margin-bottom: 0.3rem;
}

.stat-card.s-green  .stat-num { color: var(--forest); }
.stat-card.s-amber  .stat-num { color: #B06008; }
.stat-card.s-sky    .stat-num { color: #1878C8; }
.stat-card.s-violet .stat-num { color: #6028B8; }

.stat-label {
    font-size: 0.75rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.8px;
    color: var(--body); margin-bottom: 0.1rem;
}

.stat-sub { font-size: 0.72rem; color: var(--muted); }

/* ── PANELS ── */
.panel {
    background: white;
    border: 1.5px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 1.5rem;
    animation: rise 0.4s ease 0.3s both;
    box-shadow: 0 2px 12px rgba(26,43,24,0.04);
}

.panel-head {
    padding: 1.2rem 1.5rem;
    border-bottom: 1.5px solid var(--border);
    background: var(--mist);
    display: flex; align-items: center;
    justify-content: space-between;
    gap: 1rem; flex-wrap: wrap;
}

.panel-title {
    font-family: 'Fraunces', serif;
    font-size: 1.05rem; font-weight: 700;
    color: var(--ink); letter-spacing: -0.3px;
    display: flex; align-items: center; gap: 0.5rem;
}

.panel-sub { font-size: 0.76rem; color: var(--muted); font-weight: 500; }

/* ── TABLE ── */
.dt { width: 100%; border-collapse: collapse; }

.dt thead tr { background: #faf6ee; }

.dt th {
    padding: 0.75rem 1.25rem;
    text-align: left;
    font-size: 0.62rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 1px;
    color: var(--muted); white-space: nowrap;
    border-bottom: 1.5px solid var(--border);
}

.dt td {
    padding: 0.9rem 1.25rem;
    border-bottom: 1px solid #f5f0e8;
    vertical-align: middle;
    font-size: 0.84rem; color: var(--body);
}

.dt tbody tr { transition: background 0.12s; }
.dt tbody tr:hover { background: #fafaf5; }
.dt tbody tr:last-child td { border-bottom: none; }

/* Crop badge */
.crop-badge {
    display: inline-flex; align-items: center; gap: 0.35rem;
    padding: 0.28rem 0.8rem;
    border-radius: 100px;
    background: #e8f5e8;
    border: 1px solid #c0dcc0;
    font-size: 0.76rem; font-weight: 700;
    color: var(--forest);
}

/* Price */
.price-val {
    font-family: 'Fraunces', serif;
    font-size: 1.05rem; font-weight: 700;
    color: var(--gold); letter-spacing: -0.3px;
}

/* Farmer chip */
.f-row { display: flex; align-items: center; gap: 0.55rem; }

.f-av {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(135deg, var(--forest), var(--amber));
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 0.72rem; font-weight: 800;
    flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(29,92,29,0.2);
}

.f-name { font-weight: 700; color: var(--ink); font-size: 0.84rem; }

/* Location / time */
.loc-val { font-size: 0.76rem; color: var(--muted); }
.time-val { font-size: 0.72rem; color: #b0a890; }

/* Active listings pill */
.active-pill {
    display: inline-flex; align-items: center;
    padding: 0.22rem 0.75rem;
    border-radius: 100px;
    background: var(--honey);
    border: 1px solid #e8d4a0;
    font-size: 0.72rem; font-weight: 700;
    color: var(--gold);
}

/* Contact btn */
.contact-btn {
    display: inline-flex; align-items: center; gap: 0.3rem;
    padding: 0.4rem 0.95rem;
    border-radius: 100px;
    background: var(--forest);
    color: white;
    font-size: 0.74rem; font-weight: 700;
    border: none; cursor: pointer;
    font-family: inherit;
    transition: all 0.15s;
    white-space: nowrap;
}

.contact-btn:hover {
    background: var(--canopy);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(29,92,29,0.25);
}

.login-btn {
    display: inline-flex; align-items: center;
    padding: 0.4rem 0.95rem;
    border-radius: 100px;
    border: 1.5px solid var(--leaf);
    color: var(--forest);
    font-size: 0.74rem; font-weight: 700;
    text-decoration: none;
    transition: all 0.15s;
}

.login-btn:hover { background: var(--mist); }

/* Pagination */
.pag-wrap {
    padding: 1rem 1.25rem;
    border-top: 1.5px solid var(--border);
    background: #fafaf5;
}

/* Empty state */
.empty {
    padding: 4.5rem 2rem;
    text-align: center;
}

.empty-icon { font-size: 3rem; margin-bottom: 1rem; opacity: 0.55; display: block; }

.empty h3 {
    font-family: 'Fraunces', serif;
    font-size: 1.15rem; font-weight: 700;
    color: var(--body); margin-bottom: 0.5rem;
}

.empty p { font-size: 0.84rem; color: var(--muted); line-height: 1.65; }

/* ── MODAL ── */
.modal-bg {
    position: fixed; inset: 0; z-index: 200;
    display: flex; align-items: center; justify-content: center;
    background: rgba(26,43,24,0.5);
    backdrop-filter: blur(6px);
    padding: 1rem;
    opacity: 0; pointer-events: none;
    transition: opacity 0.22s;
}

.modal-bg.open { opacity: 1; pointer-events: all; }

.modal-box {
    background: white;
    border-radius: 22px;
    width: 100%; max-width: 460px;
    box-shadow: 0 32px 80px rgba(26,43,24,0.2);
    transform: translateY(20px) scale(0.97);
    transition: transform 0.26s cubic-bezier(0.34,1.2,0.64,1);
    overflow: hidden;
}

.modal-bg.open .modal-box { transform: translateY(0) scale(1); }

.modal-hdr {
    background: linear-gradient(135deg, var(--forest), var(--canopy));
    padding: 1.4rem 1.6rem;
    display: flex; align-items: center; justify-content: space-between;
}

.modal-hdr-left {}
.modal-eyebrow { font-size: 0.62rem; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: rgba(255,255,255,0.6); margin-bottom: 0.2rem; }
.modal-hdr h3 { font-family: 'Fraunces', serif; font-size: 1.2rem; font-weight: 700; color: white; }

.modal-close {
    width: 32px; height: 32px; border-radius: 8px;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.2);
    color: rgba(255,255,255,0.8);
    cursor: pointer; font-size: 0.9rem;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.15s;
}

.modal-close:hover { background: rgba(255,255,255,0.25); color: white; }

.modal-body { padding: 1.5rem 1.6rem; }

.listing-grid {
    background: var(--mist);
    border: 1.5px solid var(--pale);
    border-radius: 14px;
    padding: 1rem 1.1rem;
    margin-bottom: 1.1rem;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 0.6rem 1rem;
}

.lg-item {}
.lg-lbl { font-size: 0.6rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: var(--muted); margin-bottom: 0.15rem; }
.lg-val { font-size: 0.88rem; font-weight: 700; color: var(--ink); }
.lg-val.price { color: var(--gold); font-family: 'Fraunces', serif; font-size: 1.05rem; }

.buyer-box {
    background: #f0f9f0;
    border: 1px solid #c8e4c8;
    border-radius: 10px;
    padding: 0.7rem 0.95rem;
    margin-bottom: 1rem;
    font-size: 0.78rem;
    color: #3a6a36;
    display: flex; align-items: center; gap: 0.5rem;
}

.buyer-box strong { color: var(--forest); }

.cstatus { display: none; padding: 0.7rem 0.9rem; border-radius: 10px; font-size: 0.82rem; font-weight: 600; margin-bottom: 0.9rem; align-items: center; gap: 0.4rem; }
.cstatus.ok  { display: flex; background: #e8f5e8; border: 1px solid #b8d8b8; color: var(--forest); }
.cstatus.err { display: flex; background: #fdecea; border: 1px solid #f0c0bc; color: #c02828; }

.mfield { margin-bottom: 0.9rem; }
.mfield label { display: block; font-size: 0.62rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.9px; color: var(--muted); margin-bottom: 0.4rem; }

.mfield input,
.mfield textarea {
    width: 100%;
    padding: 0.72rem 0.9rem;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-family: inherit; font-size: 0.86rem;
    color: var(--ink); background: white;
    outline: none; transition: all 0.15s;
}

.mfield input:focus,
.mfield textarea:focus { border-color: var(--leaf); box-shadow: 0 0 0 3px rgba(61,166,61,0.1); }

.mfield input[readonly] { background: var(--mist); color: var(--muted); }
.mfield textarea { resize: none; }

.msub {
    width: 100%; padding: 0.9rem;
    background: var(--forest); color: white;
    border: none; border-radius: 12px;
    font-family: inherit; font-weight: 800; font-size: 0.9rem;
    cursor: pointer; transition: all 0.18s;
    display: flex; align-items: center; justify-content: center; gap: 0.5rem;
}

.msub:hover { background: var(--canopy); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(29,92,29,0.25); }
.msub:disabled { opacity: 0.55; cursor: not-allowed; transform: none; box-shadow: none; }

/* ── RESPONSIVE ── */
@media (max-width: 720px) {
    .dash-body { padding: 1.25rem 1rem 4rem; }
    .topbar { padding: 0 1rem; }
    .welcome-band { padding: 1.6rem; }
    .clock-box { display: none; }
}
</style>

<div class="dash-root">

{{-- TOPBAR --}}
<div class="topbar">
    <div class="topbar-logo">🌿 MOLEMI <em>LINK</em></div>

    <div class="topbar-right">

        {{-- Notification bell --}}
        <div class="notif-wrap" id="notifWrapper">
            <button class="notif-btn" onclick="toggleNotifPanel()">
                🔔
                @php
                    $unread = \App\Models\UserNotification::where('user_id', auth()->id())
                        ->where('is_read', false)->count();
                @endphp
                @if($unread > 0)
                <span class="notif-badge">{{ $unread > 9 ? '9+' : $unread }}</span>
                @endif
            </button>

            <div id="notifPanel" class="notif-panel" style="display:none;">
                <div class="notif-head">
                    <h4>🔔 Notifications</h4>
                    <button class="mark-all-btn" onclick="markAllRead()">Mark all read</button>
                </div>
                <div id="notifList" class="notif-list">
                    <div style="padding:2rem;text-align:center;font-size:0.82rem;color:#a09070;">Loading…</div>
                </div>
            </div>
        </div>

        <a href="{{ route('browse') }}" class="browse-btn">🥬 Browse Produce</a>

        {{-- User menu --}}
        <div class="user-menu-wrap" id="userMenuWrap">
            <button class="user-menu-btn" onclick="toggleUserMenu()">
                <div class="um-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <span class="um-name">{{ explode(' ', auth()->user()->name)[0] }}</span>
                <span class="chevron">▼</span>
            </button>

            <div class="user-dropdown" id="userDropdown">
                <div class="ud-profile">
                    <div class="ud-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div>
                        <div class="ud-name">{{ auth()->user()->name }}</div>
                        <div class="ud-email">{{ auth()->user()->email ?? auth()->user()->phone }}</div>
                    </div>
                </div>
                <div class="ud-menu">
                    <a href="{{ route('profile.edit') }}" class="ud-item ud-settings" wire:navigate>
                        <span class="ud-icon">⚙️</span> Settings
                    </a>
                    <div class="ud-sep"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="ud-item ud-logout">
                            <span class="ud-icon">🚪</span> Log out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- BODY --}}
<div class="dash-body">

    {{-- WELCOME --}}
    <div class="welcome-band">
        <div class="welcome-left">
            <div class="welcome-pill">Buyer Dashboard · Active</div>
            <h1>Welcome back, <em>{{ explode(' ', auth()->user()->name)[0] }}</em> 👋</h1>
            <p>Here's what's fresh from Botswana's farms today.</p>
        </div>
        <div class="welcome-right">
            <div class="clock-box">
                <div class="clock-time" id="live-time">--:--</div>
                <div class="clock-date" id="live-date">---</div>
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="stats-grid">
        <div class="stat-card s-green">
            <div class="stat-icon-wrap">👨‍🌾</div>
            <span class="stat-num">{{ \App\Models\Farmer::whereNotNull('pin')->count() }}</span>
            <div class="stat-label">Farmers</div>
            <div class="stat-sub">fully registered</div>
        </div>
        <div class="stat-card s-amber">
            <div class="stat-icon-wrap">🌾</div>
            <span class="stat-num">{{ \App\Models\ProduceListing::where('status','available')->count() }}</span>
            <div class="stat-label">Listings</div>
            <div class="stat-sub">available now</div>
        </div>
        <div class="stat-card s-sky">
            <div class="stat-icon-wrap">📍</div>
            <span class="stat-num">{{ \App\Models\Farmer::whereNotNull('village')->distinct('village')->count('village') }}</span>
            <div class="stat-label">Villages</div>
            <div class="stat-sub">across Botswana</div>
        </div>
        <div class="stat-card s-violet">
            <div class="stat-icon-wrap">✨</div>
            <span class="stat-num">{{ \App\Models\Farmer::where('created_at','>=',now()->subDays(7))->count() }}</span>
            <div class="stat-label">New This Week</div>
            <div class="stat-sub">registrations</div>
        </div>
    </div>

    {{-- LISTINGS TABLE --}}
    @php
        $listings = \App\Models\ProduceListing::with('farmer')
            ->where('status','available')
            ->latest()
            ->paginate(10);
    @endphp

    <div class="panel">
        <div class="panel-head">
            <span class="panel-title">🌾 Available Produce Listings</span>
            <span class="panel-sub">Contact farmers directly — no middlemen</span>
        </div>

        @if($listings->count() > 0)
        <div style="overflow-x:auto;">
            <table class="dt">
                <thead>
                    <tr>
                        <th>Crop</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Farmer</th>
                        <th>Village</th>
                        <th>Listed</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($listings as $listing)
                    @php
                        $cl = strtolower($listing->crop);
                        $em = '🌿';
                        foreach(['tomato'=>'🍅','maize'=>'🌽','corn'=>'🌽','spinach'=>'🥬','cabbage'=>'🥬','carrot'=>'🥕','onion'=>'🧅','potato'=>'🥔','sweet potato'=>'🍠','mango'=>'🥭','banana'=>'🍌','orange'=>'🍊','watermelon'=>'🍉','avocado'=>'🥑','bean'=>'🫘','groundnut'=>'🥜','peanut'=>'🥜','pea'=>'🫛','wheat'=>'🌾','sorghum'=>'🌾','millet'=>'🌾'] as $k=>$v) {
                            if(str_contains($cl,$k)){$em=$v;break;}
                        }
                    @endphp
                    <tr>
                        <td><span class="crop-badge">{{ $em }} {{ ucfirst($listing->crop) }}</span></td>
                        <td style="font-weight:700;color:var(--ink);">{{ $listing->quantity }} {{ $listing->unit }}</td>
                        <td><span class="price-val">P{{ number_format($listing->price,2) }}</span></td>
                        <td>
                            <div class="f-row">
                                <div class="f-av">{{ strtoupper(substr($listing->farmer->name ?? 'F',0,1)) }}</div>
                                <span class="f-name">{{ $listing->farmer->name ?? 'Unknown' }}</span>
                            </div>
                        </td>
                        <td><span class="loc-val">📍 {{ $listing->farmer->village ?? '—' }}</span></td>
                        <td><span class="time-val">{{ $listing->created_at->diffForHumans() }}</span></td>
                        <td>
                            @auth
                                <button class="contact-btn"
                                    onclick="openContactModal(
                                        {{ $listing->id }},
                                        '{{ addslashes($listing->farmer->name ?? 'Farmer') }}',
                                        '{{ addslashes(ucfirst($listing->crop)) }}',
                                        '{{ $listing->quantity }} {{ $listing->unit }}',
                                        'P{{ number_format($listing->price,2) }}'
                                    )">
                                    📞 Contact
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="login-btn">Login</a>
                            @endauth
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="pag-wrap">{{ $listings->links() }}</div>
        @else
        <div class="empty">
            <span class="empty-icon">🌱</span>
            <h3>No produce listed yet</h3>
            <p>Listings appear once farmers text <strong>SELL</strong> to shortcode <strong>68322</strong>.</p>
        </div>
        @endif
    </div>

    {{-- FARMERS TABLE --}}
    @php $farmers = \App\Models\Farmer::whereNotNull('pin')->latest()->take(10)->get(); @endphp

    <div class="panel" style="animation-delay:0.4s;">
        <div class="panel-head">
            <span class="panel-title">👨‍🌾 Registered Farmers</span>
            <span class="panel-sub">Latest 10 registrations</span>
        </div>

        @if($farmers->count() > 0)
        <div style="overflow-x:auto;">
            <table class="dt">
                <thead>
                    <tr>
                        <th>Farmer</th>
                        <th>Phone</th>
                        <th>Village</th>
                        <th>Active Listings</th>
                        <th>Joined</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($farmers as $farmer)
                    <tr>
                        <td>
                            <div class="f-row">
                                <div class="f-av">{{ strtoupper(substr($farmer->name ?? 'F',0,1)) }}</div>
                                <span class="f-name">{{ $farmer->name }}</span>
                            </div>
                        </td>
                        <td style="font-family:monospace;font-size:0.78rem;color:var(--muted);letter-spacing:0.3px;">{{ $farmer->phone }}</td>
                        <td><span class="loc-val">📍 {{ $farmer->village ?? '—' }}</span></td>
                        <td>
                            <span class="active-pill">
                                {{ $farmer->produceListings()->where('status','available')->count() }} active
                            </span>
                        </td>
                        <td><span class="time-val">{{ $farmer->created_at->diffForHumans() }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty">
            <span class="empty-icon">🌱</span>
            <h3>No farmers registered yet</h3>
            <p>Farmers register by texting <strong>REGISTER</strong> to <strong>68322</strong>.</p>
        </div>
        @endif
    </div>

</div>{{-- /dash-body --}}
</div>{{-- /dash-root --}}

{{-- CONTACT MODAL --}}
<div id="contactModal" class="modal-bg" onclick="closeModalBg(event)">
    <div class="modal-box">
        <div class="modal-hdr">
            <div class="modal-hdr-left">
                <div class="modal-eyebrow">Get in touch</div>
                <h3>📞 Contact Farmer</h3>
            </div>
            <button class="modal-close" onclick="closeContactModal()">✕</button>
        </div>
        <div class="modal-body">
            <div class="listing-grid">
                <div class="lg-item"><div class="lg-lbl">Farmer</div><div class="lg-val" id="m-farmer"></div></div>
                <div class="lg-item"><div class="lg-lbl">Crop</div><div class="lg-val" id="m-crop"></div></div>
                <div class="lg-item"><div class="lg-lbl">Quantity</div><div class="lg-val" id="m-qty"></div></div>
                <div class="lg-item"><div class="lg-lbl">Price</div><div class="lg-val price" id="m-price"></div></div>
            </div>
            @auth
            <div class="buyer-box">
                👤 Sending as <strong>{{ auth()->user()->name }}</strong> &nbsp;·&nbsp; {{ auth()->user()->phone ?? 'No phone' }} &nbsp;·&nbsp; {{ auth()->user()->district ?? 'Unknown district' }}
            </div>
            @endauth
            <div class="cstatus" id="c-status"></div>
            <input type="hidden" id="m-id">
            <div class="mfield">
                <label>Your Message</label>
                <textarea id="m-msg" rows="3" placeholder="e.g. Hi, I'm interested in your maize. Is it still available?"></textarea>
            </div>
            <div class="mfield">
                <label>Your Phone</label>
                @auth
                <input type="tel" id="m-phone" value="{{ auth()->user()->phone ?? '' }}" placeholder="+267 7X XXX XXX" {{ auth()->user()->phone ? 'readonly' : '' }}>
                @else
                <input type="tel" id="m-phone" placeholder="+267 7X XXX XXX">
                @endauth
            </div>
            <button class="msub" id="m-submit" onclick="submitContact()">
                <span>📨</span> Send Message to Farmer
            </button>
        </div>
    </div>
</div>

<script>
// Clock
(function(){
    function tick(){
        const n=new Date(), h=String(n.getHours()).padStart(2,'0'), m=String(n.getMinutes()).padStart(2,'0');
        const days=['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        const mons=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        document.getElementById('live-time').textContent=`${h}:${m}`;
        document.getElementById('live-date').textContent=`${days[n.getDay()]}, ${n.getDate()} ${mons[n.getMonth()]}`;
    }
    tick(); setInterval(tick,30000);
})();

// Modal
function openContactModal(id,farmer,crop,qty,price){
    document.getElementById('m-id').value=id;
    document.getElementById('m-farmer').textContent=farmer;
    document.getElementById('m-crop').textContent=crop;
    document.getElementById('m-qty').textContent=qty;
    document.getElementById('m-price').textContent=price;
    document.getElementById('m-msg').value='';
    const s=document.getElementById('c-status'); s.className='cstatus'; s.textContent='';
    const b=document.getElementById('m-submit'); b.disabled=false; b.innerHTML='<span>📨</span> Send Message to Farmer';
    document.getElementById('contactModal').classList.add('open');
    document.body.style.overflow='hidden';
}

function closeContactModal(){
    document.getElementById('contactModal').classList.remove('open');
    document.body.style.overflow='';
}

function closeModalBg(e){ if(e.target===document.getElementById('contactModal')) closeContactModal(); }

document.addEventListener('keydown',e=>{ if(e.key==='Escape') closeContactModal(); });

async function submitContact(){
    const btn=document.getElementById('m-submit'), status=document.getElementById('c-status');
    const msg=document.getElementById('m-msg').value.trim(), phone=document.getElementById('m-phone').value.trim();
    if(!msg){ status.className='cstatus err'; status.innerHTML='❌ Please enter a message.'; return; }
    btn.disabled=true; btn.innerHTML='⏳ Sending…'; status.className='cstatus';
    try{
        const res=await fetch('{{ route("contact.farmer") }}',{
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content??''},
            body:JSON.stringify({listing_id:document.getElementById('m-id').value,message:msg,buyer_phone:phone}),
        });
        const data=await res.json();
        if(data.success){
            status.className='cstatus ok'; status.innerHTML='✅ Message sent! Farmer notified via SMS.';
            btn.innerHTML='✓ Sent!'; setTimeout(closeContactModal,2500);
        } else {
            status.className='cstatus err'; status.innerHTML='❌ '+(data.error??'Failed. Please try again.');
            btn.disabled=false; btn.innerHTML='<span>📨</span> Send Message to Farmer';
        }
    } catch(e){
        status.className='cstatus err'; status.innerHTML='❌ Network error. Please try again.';
        btn.disabled=false; btn.innerHTML='<span>📨</span> Send Message to Farmer';
    }
}

// Notifications
let notifOpen=false;
async function toggleNotifPanel(){
    notifOpen=!notifOpen;
    document.getElementById('notifPanel').style.display=notifOpen?'block':'none';
    if(notifOpen) await loadNotifications();
}

async function loadNotifications(){
    const list=document.getElementById('notifList');
    list.innerHTML='<div style="padding:2rem;text-align:center;font-size:0.82rem;color:#a09070;">Loading…</div>';
    try{
        const res=await fetch('{{ route("notifications.index") }}',{headers:{'Accept':'application/json'}});
        const data=await res.json();
        if(!data.data.length){ list.innerHTML='<div style="padding:2rem;text-align:center;font-size:0.82rem;color:#a09070;">No notifications yet.</div>'; return; }
        list.innerHTML=data.data.map(n=>`
            <div class="notif-item ${n.is_read?'':'unread'}" id="notif-${n.id}">
                <div style="display:flex;align-items:flex-start;gap:0.6rem;">
                    <span style="font-size:1.1rem;flex-shrink:0;">${n.type==='farmer_reply'?'💬':'📨'}</span>
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:0.5rem;margin-bottom:0.25rem;">
                            <p style="font-size:0.82rem;font-weight:700;color:#1a2b18;line-height:1.3;">${escHtml(n.title)}</p>
                            ${!n.is_read?'<span style="width:7px;height:7px;border-radius:50%;background:#3da63d;flex-shrink:0;margin-top:3px;"></span>':''}
                        </div>
                        <p style="font-size:0.76rem;color:#5a7050;line-height:1.55;white-space:pre-wrap;word-break:break-word;">${escHtml(n.message)}</p>
                        <p style="font-size:0.68rem;color:#b0a890;margin-top:0.35rem;">${escHtml(n.created_at)}</p>
                        <div style="display:flex;align-items:center;gap:0.6rem;margin-top:0.5rem;">
                            ${!n.is_read?`<button onclick="markRead(${n.id})" style="background:none;border:none;color:#267a26;font-size:0.72rem;font-weight:700;cursor:pointer;font-family:inherit;">✓ Mark read</button><span style="color:#d8d0c0;font-size:0.8rem;">|</span>`:''}
                            <button onclick="toggleReply(${n.id})" style="background:none;border:none;color:#2878c8;font-size:0.72rem;font-weight:700;cursor:pointer;font-family:inherit;">↩ Reply</button>
                        </div>
                        <div id="reply-box-${n.id}" style="display:none;margin-top:0.6rem;">
                            <textarea id="reply-text-${n.id}" rows="2" placeholder="Type your reply…"
                                style="width:100%;border:1.5px solid #ddd5c0;border-radius:8px;padding:0.55rem 0.75rem;font-family:inherit;font-size:0.76rem;color:#1a2b18;outline:none;resize:none;background:#fdfaf2;"></textarea>
                            <div style="display:flex;align-items:center;gap:0.5rem;margin-top:0.4rem;">
                                <button onclick="sendReply(${n.id})" id="reply-btn-${n.id}"
                                    style="padding:0.32rem 0.9rem;border-radius:100px;background:#1d5c1d;border:none;color:white;font-size:0.72rem;font-weight:700;cursor:pointer;font-family:inherit;">Send</button>
                                <button onclick="toggleReply(${n.id})"
                                    style="padding:0.32rem 0.9rem;border-radius:100px;border:1.5px solid #ddd5c0;background:none;color:#7a8c76;font-size:0.72rem;cursor:pointer;font-family:inherit;">Cancel</button>
                                <span id="reply-status-${n.id}" style="font-size:0.72rem;"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    } catch(e){ list.innerHTML='<div style="padding:2rem;text-align:center;font-size:0.82rem;color:#c04040;">Failed to load.</div>'; }
}

function escHtml(s){ if(!s)return''; return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }

function toggleReply(id){
    const b=document.getElementById(`reply-box-${id}`), vis=b.style.display==='none'||!b.style.display;
    b.style.display=vis?'block':'none'; if(vis) document.getElementById(`reply-text-${id}`).focus();
}

async function sendReply(notifId){
    const text=document.getElementById(`reply-text-${notifId}`).value.trim();
    const btn=document.getElementById(`reply-btn-${notifId}`), status=document.getElementById(`reply-status-${notifId}`);
    if(!text){ status.textContent='⚠ Enter message'; status.style.color='#c07010'; return; }
    btn.disabled=true; btn.textContent='Sending…'; status.textContent='';
    try{
        const res=await fetch(`/notifications/${notifId}/reply`,{
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content??''},
            body:JSON.stringify({message:text}),
        });
        const rawText=await res.text(); let data={};
        try{ data=JSON.parse(rawText); } catch(e){ status.textContent='❌ Server error'; status.style.color='#c02828'; btn.disabled=false; btn.textContent='Send'; return; }
        if(data.success){ status.textContent='✅ Sent!'; status.style.color='#267a26'; document.getElementById(`reply-text-${notifId}`).value=''; setTimeout(()=>{ document.getElementById(`reply-box-${notifId}`).style.display='none'; loadNotifications(); },1200); }
        else { status.textContent='❌ '+(data.error??'Failed'); status.style.color='#c02828'; btn.disabled=false; btn.textContent='Send'; }
    } catch(e){ status.textContent='❌ Network error'; status.style.color='#c02828'; btn.disabled=false; btn.textContent='Send'; }
}

async function markRead(id){
    await fetch(`/notifications/${id}/read`,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content??''}});
    await loadNotifications();
}

async function markAllRead(){
    await fetch('{{ route("notifications.readAll") }}',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content??''}});
    await loadNotifications();
}

document.addEventListener('click',function(e){
    if(!document.getElementById('notifWrapper').contains(e.target)){
        document.getElementById('notifPanel').style.display='none'; notifOpen=false;
    }
    if(!document.getElementById('userMenuWrap').contains(e.target)){
        document.getElementById('userMenuWrap').classList.remove('open');
    }
});

function toggleUserMenu(){
    const wrap = document.getElementById('userMenuWrap');
    wrap.classList.toggle('open');
}
</script>

</x-layouts::app>