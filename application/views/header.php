<?php
/**
 * EVSU Enrollment System - Global Header
 * Theme: Orange, Red, Black, White
 * Features: Responsive Nav, CSS variables, Hover Animations
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVSU Dulag Campus | Academic Portal</title>
    
    <style>
        :root {
            --evsu-red: #cc0000;
            --evsu-orange: #ff8800;
            --evsu-black: #1a1a1a;
            --evsu-dark-grey: #2d2d2d;
            --evsu-light: #f5f7fb;
            --evsu-border: #e6e9f2;
            --evsu-text: #283042;
            --white: #ffffff;
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --header-height: 74px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            padding-top: var(--header-height); /* Prevent content from hiding under fixed nav */
            color: var(--evsu-text);
            background: linear-gradient(180deg, #f2f4f8 0%, #eceff5 100%);
        }

        a {
            color: var(--evsu-red);
        }

        /* --- Main Header Container --- */
        .site-header {
            width: 100%;
            height: var(--header-height);
            background: linear-gradient(135deg, #1b1f2a 0%, #232a38 45%, #2d3445 100%);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.35);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            border-radius: 0 0 14px 14px;
        }

        .header-inner {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* --- Branding/Logo Area --- */
        .brand-area {
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 15px;
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.5);
            box-shadow: inset 0 3px 5px rgba(255,255,255,0.3), 0 8px 14px rgba(0,0,0,0.35);
            object-fit: cover;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-text .main-name {
            font-size: 20px;
            font-weight: 800;
            color: #f8fafc;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .brand-text .sub-name {
            font-size: 11px;
            text-transform: uppercase;
            color: #d1d5db;
            font-weight: 700;
            margin-top: 4px;
            letter-spacing: 1px;
        }

        /* --- Navigation Menu --- */
        .main-nav {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-item {
            text-decoration: none;
            color: #f8fafc;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.08em;
            padding: 10px 16px;
            border-radius: 6px;
            transition: var(--transition-smooth);
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
        }

        .nav-item:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
        }

        .btn-register {
            background: linear-gradient(145deg, #f8fafc 0%, #cbd5e1 50%, #f1f5f9 100%);
            color: #111827 !important;
            margin-left: 10px;
            border: 1px solid rgba(255,255,255,0.7);
            box-shadow: inset 0 1px 3px rgba(255,255,255,0.8), 0 6px 12px rgba(0,0,0,0.3);
        }

        .btn-register:hover {
            background: linear-gradient(145deg, #ffffff 0%, #e2e8f0 100%);
            color: #111827 !important;
            transform: translateY(-2px);
        }

        /* --- Shared page shells/forms for public pages --- */
        .page-shell {
            max-width: 1080px;
            margin: 32px auto;
            padding: 0 20px 32px;
        }

        .public-split {
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 16px;
            align-items: stretch;
        }

        .showcase-panel {
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.18);
            color: #fff;
            padding: 24px;
            background:
                linear-gradient(180deg, rgba(17,24,39,0.35) 0%, rgba(127,29,29,0.82) 100%),
                url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80') center/cover no-repeat;
            box-shadow: 0 10px 30px rgba(0,0,0,0.22);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            min-height: 380px;
        }

        .showcase-panel h3 {
            margin: 0 0 8px;
            color: #fff;
            font-size: 1.5rem;
        }

        .showcase-panel p {
            margin: 0;
            color: rgba(255,255,255,0.92);
            line-height: 1.45;
        }

        .page-hero {
            background: linear-gradient(135deg, #111827 0%, #1f2937 45%, #b91c1c 100%);
            color: #fff;
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 20px 45px rgba(17, 24, 39, 0.22);
            margin-bottom: 20px;
        }

        .page-hero h1, .page-hero h2 {
            margin: 0 0 8px;
            font-size: 1.8rem;
            letter-spacing: -0.02em;
        }

        .page-hero p {
            margin: 0;
            color: rgba(255,255,255,0.88);
        }

        .card {
            background: var(--white);
            border: 1px solid var(--evsu-border);
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
            margin-bottom: 16px;
        }

        .card h3 {
            margin: 0 0 16px;
            color: #101828;
            font-size: 1.15rem;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .field label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #344054;
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        input[type="date"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            border: 1px solid #d0d5dd;
            border-radius: 10px;
            padding: 11px 12px;
            background: #fff;
            font-size: 0.95rem;
            color: #101828;
            transition: var(--transition-smooth);
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #f97316;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.15);
        }

        .btn-primary, button, input[type="submit"] {
            border: none;
            border-radius: 10px;
            padding: 11px 16px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #dc2626, #f97316);
            cursor: pointer;
            transition: var(--transition-smooth);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover, button:hover, input[type="submit"]:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(220, 38, 38, 0.25);
        }

        .btn-secondary {
            background: #fff;
            color: #344054;
            border: 1px solid #d0d5dd;
        }

        .metal-chip {
            display: inline-flex;
            padding: 5px 10px;
            border-radius: 999px;
            background: linear-gradient(145deg, #f8fafc 0%, #dfe5ec 55%, #f8fafc 100%);
            border: 1px solid #bcc4d0;
            color: #1f2937;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .alert {
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.92rem;
            margin-bottom: 12px;
        }

        .alert-success { background: #ecfdf3; color: #027a48; border: 1px solid #abefc6; }
        .alert-error { background: #fef3f2; color: #b42318; border: 1px solid #fecdca; }
        .muted { color: #667085; font-size: 0.9rem; }

        /* --- Mobile Toggle --- */
        .mobile-toggle {
            display: none;
            flex-direction: column;
            gap: 6px;
            cursor: pointer;
            padding: 5px;
        }

        .mobile-toggle span {
            width: 25px;
            height: 3px;
            background: var(--evsu-black);
            border-radius: 3px;
            transition: var(--transition-smooth);
        }

        /* --- Responsive Logic --- */
        @media (max-width: 850px) {
            .mobile-toggle { display: flex; }
            
            .main-nav {
                position: absolute;
                top: var(--header-height);
                left: -100%;
                width: 100%;
                background: var(--white);
                flex-direction: column;
                padding: 40px 20px;
                height: calc(100vh - var(--header-height));
                transition: var(--transition-smooth);
                box-shadow: inset 0 10px 10px -10px rgba(0,0,0,0.1);
            }

            .main-nav.show {
                left: 0;
            }

            .nav-item {
                width: 100%;
                font-size: 18px;
                padding: 15px 25px;
                border-bottom: 1px solid #f0f0f0;
            }

            .btn-register {
                margin: 20px 0 0 0;
                justify-content: center;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .public-split {
                grid-template-columns: 1fr;
            }

            .showcase-panel {
                min-height: 260px;
            }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="<?php echo site_url('home'); ?>" class="brand-area">
            <img
                src="<?php echo base_url('assets/images/EVSU.png'); ?>"
                alt="EVSU Logo"
                class="brand-logo"
            >
            <div class="brand-text">
                <span class="main-name">EVSU DULAG</span>
                <span class="sub-name">Enrollment Portal</span>
            </div>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="<?php echo site_url('home'); ?>" class="nav-item">
                <span>HOME</span>
            </a>
            <a href="<?php echo site_url('login'); ?>" class="nav-item">
                <span>LOGIN</span>
            </a>
            <a href="<?php echo site_url('register'); ?>" class="nav-item btn-register">
                <span>CREATE AN ACCOUNT</span>
            </a>
            <a href="<?php echo site_url('admission'); ?>" class="nav-item btn-register">
                <span>ADMISSION</span>
            </a>
        </nav>

        <div class="mobile-toggle" onclick="toggleNav()">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>

<script>
    /**
     * Toggles the mobile navigation drawer
     */
    function toggleNav() {
        const nav = document.getElementById('mainNav');
        nav.classList.toggle('show');
        
        // Transform hamburger to X
        const toggle = document.querySelector('.mobile-toggle');
        toggle.classList.toggle('active');
    }

    // Close nav when clicking a link (useful for mobile)
    document.querySelectorAll('.nav-item').forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('mainNav').classList.remove('show');
        });
    });
</script>