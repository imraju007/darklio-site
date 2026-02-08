<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 — Page Not Found</title>
    <style>
        :root{
            --bg:#070A12;
            --card:rgba(255,255,255,.06);
            --border:rgba(255,255,255,.12);
            --text:#ffffff;
            --muted:rgba(255,255,255,.72);
            --muted2:rgba(255,255,255,.55);
            --shadow: 0 18px 60px rgba(0,0,0,.55);
            --grad: linear-gradient(90deg,#a78bfa,#f472b6,#fb923c);
            --btn:#ffffff;
            --btnText:#0b0f19;
            --btnHover:#f1f5f9;
            --btn2:rgba(255,255,255,.08);
            --btn2Hover:rgba(255,255,255,.12);
        }

        *{box-sizing:border-box}
        body{
            margin:0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji","Segoe UI Emoji";
            background:
                    radial-gradient(900px 600px at 15% 20%, rgba(167,139,250,.22), transparent 60%),
                    radial-gradient(900px 600px at 80% 10%, rgba(244,114,182,.18), transparent 55%),
                    radial-gradient(900px 600px at 60% 90%, rgba(251,146,60,.16), transparent 55%),
                    var(--bg);
            color:var(--text);
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:32px 18px;
        }

        .wrap{
            width:100%;
            max-width:980px;
            display:grid;
            grid-template-columns: 1.1fr .9fr;
            gap:20px;
            align-items:stretch;
        }

        @media (max-width: 860px){
            .wrap{grid-template-columns:1fr}
        }

        .card{
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            padding: 28px;
            position:relative;
            overflow:hidden;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            gap:10px;
            border:1px solid rgba(167,139,250,.35);
            background: rgba(167,139,250,.12);
            color:#d9ccff;
            padding:8px 12px;
            border-radius: 999px;
            font-size: 13px;
            letter-spacing:.2px;
        }

        .badge .dot{
            width:10px;height:10px;border-radius:999px;
            background: linear-gradient(180deg, #a78bfa, #f472b6);
            box-shadow: 0 0 0 3px rgba(167,139,250,.15);
        }

        h1{
            margin:18px 0 10px;
            font-size: clamp(40px, 7vw, 72px);
            line-height: 1.02;
            letter-spacing: -1px;
        }

        .grad{
            background: var(--grad);
            -webkit-background-clip: text;
            background-clip: text;
            color:transparent;
        }

        p{
            margin:0;
            color: var(--muted);
            font-size: 16px;
            line-height: 1.6;
            max-width: 54ch;
        }

        .actions{
            display:flex;
            flex-wrap:wrap;
            gap:12px;
            margin-top: 22px;
        }

        a.btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            padding: 12px 16px;
            border-radius: 14px;
            text-decoration:none;
            font-weight: 600;
            font-size: 14px;
            border:1px solid transparent;
            transition: transform .08s ease, background .15s ease, border-color .15s ease;
            user-select:none;
        }

        a.btn:active{transform: scale(.98);}

        .primary{
            background: var(--btn);
            color: var(--btnText);
        }
        .primary:hover{background: var(--btnHover);}

        .secondary{
            background: var(--btn2);
            color: var(--text);
            border-color: rgba(255,255,255,.14);
        }
        .secondary:hover{background: var(--btn2Hover);}

        .meta{
            margin-top:16px;
            color: var(--muted2);
            font-size: 13px;
        }

        .meta code{
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            color: rgba(255,255,255,.86);
        }

        /* Right panel */
        .panel{
            display:flex;
            flex-direction:column;
            gap:14px;
            justify-content:space-between;
        }

        .big404{
            border-radius: 22px;
            border: 1px dashed rgba(255,255,255,.16);
            background:
                    radial-gradient(700px 300px at 50% 0%, rgba(255,255,255,.08), transparent 60%),
                    rgba(255,255,255,.03);
            padding: 24px;
            position:relative;
            overflow:hidden;
            min-height: 220px;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .big404 span{
            font-size: 92px;
            font-weight: 800;
            letter-spacing: -4px;
            line-height: 1;
            background: var(--grad);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 12px 40px rgba(0,0,0,.35);
        }

        .hint{
            border-radius: 22px;
            border: 1px solid rgba(255,255,255,.12);
            background: rgba(0,0,0,.18);
            padding: 18px;
        }

        .hint h3{
            margin:0 0 8px;
            font-size: 16px;
            color: rgba(255,255,255,.92);
        }

        .hint ul{
            margin:0;
            padding-left: 18px;
            color: var(--muted);
            line-height: 1.7;
            font-size: 14px;
        }

        /* Subtle floating blobs */
        .blob{
            position:absolute;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            filter: blur(40px);
            opacity: .35;
            pointer-events:none;
        }
        .b1{background:#a78bfa; top:-120px; left:-120px;}
        .b2{background:#f472b6; bottom:-140px; right:-120px;}
        .b3{background:#fb923c; top:40px; right:-160px; opacity:.22;}
    </style>
</head>

<body>
<div class="wrap">
    <div class="card">
        <div class="blob b1"></div>
        <div class="blob b2"></div>

        <div class="badge">
            <span class="dot"></span>
            <span>404 Error</span>
        </div>

        <h1>Page <span class="grad">Not Found</span></h1>
        <p>
            The page you’re looking for doesn’t exist, was moved, or the link is broken.
            Don’t worry — you can jump back to safety in one click.
        </p>

        <div class="actions">
            <a class="btn primary" href="/" aria-label="Go to homepage">
                <!-- Home icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10.5 12 3l9 7.5"/>
                    <path d="M5 10v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V10"/>
                    <path d="M9 21V14a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v7"/>
                </svg>
                Go to Homepage
            </a>

            <a class="btn secondary" href="javascript:history.back()" aria-label="Go back">
                <!-- Arrow icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
                Go Back
            </a>

            <a class="btn secondary" href="/contact" aria-label="Contact support">
                <!-- Mail icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16v16H4z"/>
                    <path d="m22 6-10 7L2 6"/>
                </svg>
                Contact Support
            </a>
        </div>

        <div class="meta">
            Requested URL: <code id="path">/</code>
        </div>
    </div>

    <div class="panel">
        <div class="big404">
            <div class="blob b3"></div>
            <span>404</span>
        </div>

        <div class="hint">
            <h3>Quick checks</h3>
            <ul>
                <li>Double-check the URL spelling.</li>
                <li>If you pasted a link, try removing extra characters.</li>
                <li>Use the homepage button and navigate again.</li>
            </ul>
        </div>
    </div>
</div>

<script>
    // Show the current path (nice for debugging / support)
    document.getElementById("path").textContent =
        window.location.pathname + window.location.search + window.location.hash;
</script>
</body>
</html>
