<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMS Test Harness — Molemi Link</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f5f3ef;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            width: 420px;
            max-width: 100%;
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        h1 { font-size: 1.25rem; margin-bottom: 0.5rem; color: #1A3A1A; }

        .subtitle {
            color: #666;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .form-group { margin-bottom: 1rem; }

        label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
            text-transform: uppercase;
            color: #444;
        }

        input {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 2px solid #e5e5e5;
            border-radius: 12px;
            font-size: 1rem;
            transition: 0.2s;
        }

        input:focus { border-color: #2B5E2B; outline: none; }

        button {
            width: 100%;
            padding: 0.95rem;
            background: #2B5E2B;
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover { background: #1f451f; }
        button:disabled { opacity: 0.7; cursor: not-allowed; }

        .response-box {
            margin-top: 1.5rem;
            padding: 1rem;
            background: #fafafa;
            border-radius: 12px;
            border: 1px solid #e5e5e5;
            display: none;
            line-height: 1.6;
        }

        .response-box.visible { display: block; }
        .success { color: #2B5E2B; font-weight: 600; }
        .error   { color: #c00;    font-weight: 600; }

        .help-box {
            margin-top: 1.5rem;
            background: #f8faf8;
            border: 1px solid #dfe8df;
            border-radius: 12px;
            padding: 1rem;
        }

        .help-box h3 { font-size: 0.95rem; margin-bottom: 0.7rem; color: #1A3A1A; }

        .help-box p { font-size: 0.85rem; color: #555; margin-bottom: 0.5rem; }

        .code {
            background: #edf5ed;
            padding: 0.3rem 0.5rem;
            border-radius: 6px;
            font-family: monospace;
            color: #2B5E2B;
            font-weight: bold;
        }

        /* Step indicator */
        .step-indicator {
            display: flex;
            gap: 6px;
            margin-bottom: 1.2rem;
        }

        .step-dot {
            width: 28px;
            height: 6px;
            border-radius: 3px;
            background: #e5e5e5;
            transition: background 0.3s;
        }

        .step-dot.active    { background: #2B5E2B; }
        .step-dot.complete  { background: #8ab98a; }
    </style>
</head>

<body>
<div class="container">

    <h1>📱 SMS Test Harness</h1>
    <p class="subtitle">Molemi-Link farmer registration and produce listing simulator</p>

    <!-- Step progress dots (steps 1–5 for registration) -->
    <div class="step-indicator" id="stepIndicator">
        <div class="step-dot active" id="dot-1"></div>
        <div class="step-dot"        id="dot-2"></div>
        <div class="step-dot"        id="dot-3"></div>
        <div class="step-dot"        id="dot-4"></div>
        <div class="step-dot"        id="dot-5"></div>
    </div>

    <div id="smsForm">

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" id="phone" value="+267" placeholder="Enter phone number">
        </div>

        <div class="form-group">
            <label>SMS Message</label>
            <input type="text" id="message" placeholder="Type REGISTER">
        </div>

        <button id="sendBtn" onclick="handleSend()">SEND</button>

    </div>

    <div class="response-box" id="responseBox">
        <div id="responseContent"></div>
    </div>

    <div class="help-box">
        <h3>📘 SMS Commands</h3>
        <p><span class="code">REGISTER</span> → Start farmer registration</p>
        <p><span class="code">SELL Maize 100kg P20</span> → List produce on Molemi-Link</p>
    </div>

</div>

<script>
/*
==========================================================
  MOLEMI-LINK — SMS TEST HARNESS
  Placeholder is ALWAYS driven by the server's response,
  never guessed from a step counter on the client.
==========================================================
*/

// ── DOM references ──────────────────────────────────────
const phoneInput      = document.getElementById('phone');
const messageInput    = document.getElementById('message');
const responseBox     = document.getElementById('responseBox');
const responseContent = document.getElementById('responseContent');
const sendBtn         = document.getElementById('sendBtn');
const stepIndicator   = document.getElementById('stepIndicator');

// ── CSRF token ──────────────────────────────────────────
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

// ── App state ───────────────────────────────────────────
// 'idle'         → hasn't typed REGISTER yet
// 'registering'  → mid-registration (steps 2-5)
// 'done'         → fully registered, can SELL or LOGIN
// 'login'        → prompted to log in (already registered phone)
let appState = 'idle';

// Which registration sub-step are we collecting?
// Advances only when the server confirms success.
// 1=REGISTER, 2=name, 3=village, 4=omang_no, 5=PIN
let regStep = 1;

// ── Placeholder map ─────────────────────────────────────
// Keyed by what the SERVER just asked for next.
// These match exactly what the server response strings say.
const PLACEHOLDERS = {
    idle:      'Type REGISTER to begin',
    name:      'Enter fullname',
    village:   'Enter village',
    omang:     'Enter omang number (9 digits)',
    pin:       '4 digits, e.g. 7823',
    login:     'LOGIN followed by your PIN — e.g. LOGIN 7823',
    sell:      'SELL [crop] [quantity] [price]',
};

// ── Step dot labels (what each dot means) ───────────────
// Shown as tooltip / aria so user knows what each dot is
const DOT_COUNT = 5;

// ── Helpers ─────────────────────────────────────────────
function escHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function nl2br(str) {
    return escHtml(str).replace(/\n/g, '<br>');
}

function setSending(isSending) {
    sendBtn.disabled    = isSending;
    sendBtn.textContent = isSending ? 'SENDING…' : 'SEND';
}

// Sets placeholder AND clears the input value
function setPlaceholder(key) {
    messageInput.value       = '';
    messageInput.placeholder = PLACEHOLDERS[key] ?? '';
}

// ── Step dots ───────────────────────────────────────────
function updateStepDots(activeStep) {
    for (let i = 1; i <= DOT_COUNT; i++) {
        const dot = document.getElementById(`dot-${i}`);
        if (!dot) continue;
        dot.classList.remove('active', 'complete');
        if (i < activeStep)        dot.classList.add('complete');
        else if (i === activeStep) dot.classList.add('active');
    }
}

function hideStepDots() {
    stepIndicator.style.display = 'none';
}

// ── Show response box ───────────────────────────────────
// type: 'success' | 'error' | '' (neutral/info)
function showResponse(html, type = '') {
    responseBox.classList.add('visible');
    responseContent.className = type;
    responseContent.innerHTML = html;
}

// ── POST to Laravel ─────────────────────────────────────
async function postSms(phone, message) {
    const res = await fetch('/sms/test', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept':       'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ phone, message }),
    });

    if (!res.ok) throw new Error(`Server returned ${res.status}`);
    return res.json();
}

// ── Response router ─────────────────────────────────────
// Single place that reads the server's action/error and
// updates placeholder + state accordingly.
function routeResponse(data) {

    // ── SELL success ────────────────────────────────────
    if (data.listing) {
        const { crop, quantity, unit, price } = data.listing;
        showResponse(`
            🌾 <strong>PRODUCE LISTED!</strong><br><br>
            <strong>Crop:</strong>     ${escHtml(crop)}<br>
            <strong>Quantity:</strong> ${escHtml(String(quantity))}${escHtml(unit)}<br>
            <strong>Price:</strong>    P${escHtml(String(price))}<br><br>
            Your produce is now live on Molemi-Link.
        `, 'success');
        setPlaceholder('sell');   // still in sell mode, ready for next listing
        return;
    }

    // ── SELL errors ─────────────────────────────────────
    if (data.error === 'NOT_REGISTERED') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('idle');
        appState = 'idle';
        regStep  = 1;
        updateStepDots(1);
        stepIndicator.style.display = 'flex';
        return;
    }

    if (data.error === 'INVALID_FORMAT') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('sell');   // keep sell placeholder, they just got the format wrong
        return;
    }

    // ── Already registered — prompt LOGIN ───────────────
    if (data.error === 'ALREADY_REGISTERED') {
        showResponse(`⚠️ ${nl2br(data.response)}`, 'error');
        setPlaceholder('login');
        appState = 'login';
        hideStepDots();
        return;
    }

    // ── LOGIN success ───────────────────────────────────
    if (data.success && data.action === 'LOGIN') {
        showResponse(`✅ ${nl2br(data.response)}`, 'success');
        setPlaceholder('sell');
        appState = 'done';
        hideStepDots();
        return;
    }

    // ── LOGIN errors ────────────────────────────────────
    if (data.error === 'WRONG_PIN') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('login');   // stay on login, try again
        return;
    }

    if (data.error === 'NOT_FOUND') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('idle');
        appState = 'idle';
        regStep  = 1;
        updateStepDots(1);
        stepIndicator.style.display = 'flex';
        return;
    }

    if (data.error === 'LOGIN_FORMAT') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('login');
        return;
    }

    // ── Registration complete ───────────────────────────
    if (data.success && data.action === 'REGISTERED') {
        showResponse(`🎉 ${nl2br(data.response)}`, 'success');
        setPlaceholder('sell');
        appState = 'done';
        hideStepDots();
        return;
    }

    // ── PIN validation failed (step 5 error) ───────────
    if (data.error === 'INVALID_PIN') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('pin');    // stay on PIN step, let them retry
        return;
    }

    // ── No session (sent random text before REGISTER) ──
    if (data.error === 'NO_SESSION') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('idle');
        appState = 'idle';
        regStep  = 1;
        updateStepDots(1);
        stepIndicator.style.display = 'flex';
        return;
    }

    // ── Input validation errors (name/village/crop too short) ──
    if (data.error === 'INVALID_NAME') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('name');
        return;
    }

    if (data.error === 'INVALID_VILLAGE') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('village');
        return;
    }

    if (data.error === 'INVALID_OMANG') {
        showResponse(`❌ ${nl2br(data.response)}`, 'error');
        setPlaceholder('omang');
        return;
    }

    // ── Registration step-by-step progression ──────────
    // We read the server's response text to know which
    // field it's asking for next — no step counter guessing.
    if (data.response) {
        const resp = data.response.toLowerCase();

        showResponse(`✅ ${nl2br(data.response)}`, 'success');

        if (resp.includes('full names') || resp.includes('enter your full')) {
            // Server just said: enter your full names
            setPlaceholder('name');
            appState = 'registering';
            regStep  = 2;
            updateStepDots(2);

        } else if (resp.includes('village')) {
            // Server just said: enter your village
            setPlaceholder('village');
            regStep = 3;
            updateStepDots(3);

        } else if (resp.includes('omang')) {
            // Server just said: enter your Omang number
            setPlaceholder('omang');
            regStep = 4;
            updateStepDots(4);

        } else if (resp.includes('pin') || resp.includes('4-digit')) {
            // Server just said: create a 4-digit PIN
            setPlaceholder('pin');
            regStep = 5;
            updateStepDots(5);

        } else if (resp.includes('already registered')) {
            // Fully registered nudge (fallback)
            setPlaceholder('sell');
            appState = 'done';
            hideStepDots();

        } else {
            // Generic info — keep current placeholder
            showResponse(`ℹ️ ${nl2br(data.response)}`, '');
        }

        return;
    }

    // ── Fallback ────────────────────────────────────────
    showResponse(`❌ Unexpected response from server.`, 'error');
}

// ── Main send handler ───────────────────────────────────
async function handleSend() {
    const phone   = phoneInput.value.trim();
    const message = messageInput.value.trim();

    if (!phone || !message) {
        showResponse('❌ Please enter both a phone number and a message.', 'error');
        return;
    }

    setSending(true);

    try {
        const data = await postSms(phone, message);
        routeResponse(data);
    } catch (err) {
        showResponse(`❌ Network error: ${escHtml(err.message)}`, 'error');
    } finally {
        setSending(false);
    }
}

// ── Enter key support ───────────────────────────────────
messageInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') { e.preventDefault(); handleSend(); }
});

// ── Initialise ──────────────────────────────────────────
setPlaceholder('idle');
updateStepDots(1);
</script>

</body>
</html>
