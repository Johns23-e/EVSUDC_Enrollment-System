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
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Montserrat:wght@700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --evsu-red: #cc0000;
            --evsu-orange: #ff8800;
            --evsu-black: #1a1a1a;
            --evsu-dark-grey: #2d2d2d;
            --white: #ffffff;
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --header-height: 80px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            padding-top: var(--header-height); /* Prevent content from hiding under fixed nav */
        }

        /* --- Main Header Container --- */
        .site-header {
            width: 100%;
            height: var(--header-height);
            background: var(--white);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            border-bottom: 4px solid var(--evsu-red);
        }

        .header-inner {
            width: 100%;
            max-width: 1200px;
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

        .logo-box {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--evsu-red), var(--evsu-orange));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 22px;
            box-shadow: 0 4px 10px rgba(204, 0, 0, 0.3);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-text .main-name {
            font-family: 'Montserrat', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: var(--evsu-black);
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .brand-text .sub-name {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--evsu-red);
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
            color: var(--evsu-dark-grey);
            font-size: 14px;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 6px;
            transition: var(--transition-smooth);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-item:hover {
            color: var(--evsu-red);
            background: rgba(204, 0, 0, 0.05);
        }

        .btn-register {
            background: var(--evsu-black);
            color: var(--white) !important;
            margin-left: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn-register:hover {
            background: var(--evsu-red);
            color: var(--white) !important;
            transform: translateY(-2px);
        }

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
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a href="<?php echo base_url('index')?>" class="brand-area">
            <div class="logo-box">E</div>
            <div class="brand-text">
                <span class="main-name">EVSU DULAG</span>
                <span class="sub-name">Enrollment Portal</span>
            </div>
        </a>

        <nav class="main-nav" id="mainNav">
            <a href="<?php echo base_url('welcome/home'); ?>" class="nav-item">
                <span>HOME</span>
            </a>
            <a href="<?php echo base_url('welcome/login'); ?>" class="nav-item">
                <span>LOGIN</span>
            </a>
            <a href="<?php echo base_url('welcome/register'); ?>" class="nav-item btn-register">
                <span>CREATE AN ACCOUNT</span>
            </a>
            <a href="<?php echo base_url('welcome/admission'); ?>" class="nav-item btn-register">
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