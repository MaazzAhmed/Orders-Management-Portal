  <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-deep: #060b18;
            --bg-mid: #0a1228;
            --blue-bright: #2e7dfa;
            --blue-glow: #1a5fd4;
            --cyan: #00c2ff;
            --glass-card: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --input-bg: rgba(255, 255, 255, 0.07);
            --input-border: rgba(255, 255, 255, 0.14);
            --text-primary: rgba(255, 255, 255, 0.95);
            --text-muted: rgba(255, 255, 255, 0.45);
            --text-sub: rgba(255, 255, 255, 0.62);
        }

        html,
        body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-deep);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* ─── BACKGROUND ─── */
        .scene {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 90% 70% at 15% 20%, rgba(30, 90, 220, 0.38) 0%, transparent 55%),
                radial-gradient(ellipse 70% 60% at 85% 80%, rgba(0, 180, 255, 0.18) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 60% 10%, rgba(100, 60, 220, 0.2) 0%, transparent 60%),
                linear-gradient(170deg, #060b18 0%, #0c1630 50%, #060e20 100%);
        }

        /* Grid lines */
        .grid {
            position: fixed;
            inset: 0;
            z-index: 0;
            opacity: 0.04;
            background-image:
                linear-gradient(rgba(100, 160, 255, 1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(100, 160, 255, 1) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Glow orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
            filter: blur(90px);
            animation: pulse 9s ease-in-out infinite;
        }

        .o1 {
            width: 500px;
            height: 500px;
            top: -150px;
            left: -150px;
            background: rgba(30, 100, 255, 0.22);
            animation-delay: 0s;
        }

        .o2 {
            width: 380px;
            height: 380px;
            bottom: -100px;
            right: -80px;
            background: rgba(0, 180, 255, 0.15);
            animation-delay: -4.5s;
        }

        .o3 {
            width: 260px;
            height: 260px;
            top: 40%;
            left: 40%;
            background: rgba(80, 40, 200, 0.12);
            animation-delay: -2s;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1) translate(0, 0);
            }

            50% {
                transform: scale(1.08) translate(10px, -10px);
            }
        }

        /* ─── WRAPPER ─── */
        .wrapper {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }

        /* ─── MAIN CARD ─── */
        .card {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            width: min(900px, 98vw);
            min-height: 540px;
            border-radius: 28px;
            overflow-x: hidden;
            box-shadow:
                0 0 0 1px rgba(255, 255, 255, 0.08),
                0 40px 100px rgba(0, 0, 0, 0.7),
                0 0 80px rgba(30, 90, 255, 0.08) inset;
            animation: rise 0.75s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(28px) scale(0.975);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ─── LEFT PANEL ─── */
        .left {
            position: relative;
            background: rgba(8, 18, 50, 0.55);
            backdrop-filter: blur(32px) saturate(160%);
            -webkit-backdrop-filter: blur(32px) saturate(160%);
            border-right: 1px solid rgba(255, 255, 255, 0.07);
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-x: hidden;
        }

        /* Subtle inner glow top-left */
        .left::before {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(46, 125, 250, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }

        /* Decorative circuit lines */
        .left::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 200px;
            height: 200px;
            background:
                linear-gradient(rgba(46, 125, 250, 0.12) 1px, transparent 1px),
                linear-gradient(90deg, rgba(46, 125, 250, 0.12) 1px, transparent 1px);
            background-size: 20px 20px;
            mask-image: radial-gradient(ellipse 80% 80% at 100% 100%, black 0%, transparent 70%);
        }

        /* LOGO */
        .logo-wrap {
            display: flex;
            align-items: center;
        }

        .logo-img {
            height: 42px;
            filter: brightness(1.1) drop-shadow(0 0 12px rgba(46, 125, 250, 0.4));
        }

        /* CENTER CONTENT */
        .left-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 16px 0;
        }

        .portal-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(46, 125, 250, 0.12);
            border: 1px solid rgba(46, 125, 250, 0.3);
            border-radius: 100px;
            padding: 6px 14px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #7ab6ff;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 20px;
            width: fit-content;
        }

        .portal-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #2e7dfa;
            box-shadow: 0 0 8px #2e7dfa;
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1
            }

            50% {
                opacity: 0.3
            }
        }

        .left-headline {
            font-family: 'Outfit', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.25;
            letter-spacing: -0.04em;
            margin-bottom: 14px;
        }

        .left-headline span {
            color: var(--cyan);
        }

        .left-desc {
            font-size: 0.85rem;
            color: var(--text-sub);
            line-height: 1.7;
            max-width: 240px;
            margin-bottom: 28px;
        }

        /* Feature pills */
        .features {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .feat {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.8rem;
            color: var(--text-sub);
        }

        .feat-icon {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            flex-shrink: 0;
            background: rgba(46, 125, 250, 0.15);
            border: 1px solid rgba(46, 125, 250, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feat-icon svg {
            width: 14px;
            height: 14px;
            stroke: #7ab6ff;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
        }

        /* Bottom powered-by */
        .powered {
            font-size: 0.68rem;
            color: var(--text-muted);
            letter-spacing: 0.06em;
        }

        .powered strong {
            color: rgba(255, 255, 255, 0.5);
        }

        /* ─── RIGHT PANEL ─── */
        .right {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(40px) saturate(180%);
            -webkit-backdrop-filter: blur(40px) saturate(180%);
            padding: 48px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-head {
            margin-bottom: 28px;
        }

        .form-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.55rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            margin-bottom: 5px;
        }

        .form-sub {
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        /* Input field */
        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.5);
            letter-spacing: 0.07em;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .inp-wrap {
            position: relative;
        }

        .inp-wrap .ico {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            stroke: rgba(255, 255, 255, 0.3);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            transition: stroke 0.2s;
        }

        .inp-wrap input,
        .inp-wrap select {
            width: 100%;
            padding: 12px 12px 12px 38px;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 11px;
            color: var(--text-primary);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.88rem;
            outline: none;
            transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
            appearance: none;
        }

        .inp-wrap input::placeholder {
            color: rgba(255, 255, 255, 0.25);
        }

        .inp-wrap select option {
            background: #0a1228;
            color: #fff;
        }

        .inp-wrap input:focus,
        .inp-wrap select:focus {
            border-color: rgba(46, 125, 250, 0.65);
            background: rgba(46, 125, 250, 0.07);
            box-shadow: 0 0 0 3px rgba(46, 125, 250, 0.14);
        }

        .inp-wrap input:focus~.ico,
        .inp-wrap select:focus~.ico {
            stroke: rgba(46, 125, 250, 0.8);
        }

        /* Select arrow */
        .sel-arrow {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .sel-arrow svg {
            width: 14px;
            height: 14px;
            stroke: rgba(255, 255, 255, 0.3);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
        }

        /* Eye toggle */
        .eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            opacity: 0.35;
            transition: opacity 0.2s;
            background: none;
            border: none;
            padding: 0;
            line-height: 0;
        }

        .eye-btn:hover {
            opacity: 0.75;
        }

        .eye-btn svg {
            width: 16px;
            height: 16px;
            stroke: white;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
        }

        /* Remember / forgot row */
        .meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 20px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .remember input[type=checkbox] {
            width: 14px;
            height: 14px;
            accent-color: var(--blue-bright);
        }

        .forgot {
            font-size: 0.78rem;
            color: rgba(100, 170, 255, 0.8);
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot:hover {
            color: var(--cyan);
        }

        /* Login btn */
        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #2e7dfa 0%, #1255cc 100%);
            border: none;
            border-radius: 11px;
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 0.01em;
            box-shadow: 0 6px 28px rgba(46, 125, 250, 0.38);
            transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
            position: relative;
            overflow-x: hidden;
        }

        .btn-login::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(255, 255, 255, 0.14), transparent);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 36px rgba(46, 125, 250, 0.52);
            filter: brightness(1.08);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Bottom hint */
        .bottom-hint {
            text-align: center;
            margin-top: 18px;
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .bottom-hint a {
            color: rgba(120, 180, 255, 0.85);
            text-decoration: none;
            transition: color 0.2s;
        }

        .bottom-hint a:hover {
            color: var(--cyan);
        }

        /* Separator */
        .sep {
            border: none;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            margin: 18px 0 15px;
        }

        /* Laravel error messages */
        .err-msg {
            display: block;
            margin-top: 5px;
            font-size: 0.72rem;
            color: #ff6b6b;
            padding-left: 4px;
        }

        /* Version tag */
        .version-tag {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.68rem;
            color: var(--text-muted);
        }

        .v-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(46, 125, 250, 0.5);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .card {
                grid-template-columns: 1fr;
            }

            .left {
                display: none;
            }

            .right {
                padding: 36px 28px;
            }
        }

        .alert-error-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 71, 87, 0.1);
            border: 1px solid rgba(255, 71, 87, 0.3);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.82rem;
            color: #ff6b6b;
            margin-bottom: 18px;
        }

        /* Success alert */
        .alert-success-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.3);
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.82rem;
            color: #4ade80;
            margin-bottom: 18px;
        }

        <style>
.m-card-disabled {
    opacity: 0.45;
    pointer-events: none;
}
.m-card-disabled:hover {
    border-color: rgba(255,255,255,0.1) !important;
    background: rgba(255,255,255,0.04) !important;
}
</style>
    </style>