<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="#123D2B" name="theme-color">

    <title>Monitoring PSR | Sistem Informasi Peremajaan Sawit Rakyat</title>

    <meta
        content="Sistem Informasi Monitoring Program Peremajaan Sawit Rakyat untuk pengelolaan data petani, kelompok tani, lahan, kegiatan, anggaran, dan pelaksanaan program PSR."
        name="description">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #123d2b;
            --primary-dark: #0b2d1e;
            --primary-light: #1d6040;
            --accent: #c6a45b;
            --background: #f7f9f6;
            --surface: #ffffff;
            --text: #182b20;
            --muted: #718078;
            --border: #e7ede7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font: inherit;
        }

        .container {
            width: min(1160px, calc(100% - 48px));
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(20, 60, 40, .08);
        }

        .nav-inner {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            background: var(--primary);
            color: white;
            display: grid;
            place-items: center;
        }

        .brand-icon svg {
            width: 26px;
            height: 26px;
        }

        .brand-text strong {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: var(--primary);
            line-height: 1.2;
        }

        .brand-text span {
            display: block;
            font-size: 10px;
            color: var(--muted);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-menu a {
            font-size: 13px;
            color: #56645b;
            font-weight: 600;
            transition: .2s;
        }

        .nav-menu a:hover {
            color: var(--primary-light);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 22px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: .25s ease;
            border: 1px solid transparent;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 7px 18px rgba(18, 61, 43, .16);
        }

        .btn-primary:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(18, 61, 43, .2);
        }

        .btn-outline {
            border-color: rgba(255, 255, 255, .4);
            color: white;
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, .1);
        }

        .btn svg {
            width: 17px;
            height: 17px;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: 0;
            color: var(--primary);
            cursor: pointer;
        }

        /* HERO */

        .hero {
            position: relative;
            min-height: 610px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                linear-gradient(110deg,
                    rgba(8, 37, 24, .97) 0%,
                    rgba(13, 54, 35, .93) 48%,
                    rgba(12, 53, 34, .68) 100%),
                url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=2000&q=85') center/cover no-repeat;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 650px;
            height: 650px;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 50%;
            right: -150px;
            top: -180px;
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            right: -50px;
            top: -80px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 740px;
            padding: 95px 0 115px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 14px;
            border: 1px solid rgba(213, 235, 216, .25);
            background: rgba(255, 255, 255, .07);
            border-radius: 50px;
            color: #d9e9dc;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            margin-bottom: 26px;
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #b8d68a;
            box-shadow: 0 0 12px #b8d68a;
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(36px, 5.3vw, 63px);
            line-height: 1.16;
            letter-spacing: -2.6px;
            font-weight: 800;
            color: white;
            max-width: 750px;
        }

        .hero h1 span {
            color: #d6c18a;
        }

        .hero-description {
            max-width: 590px;
            margin-top: 25px;
            font-size: 16px;
            line-height: 1.9;
            color: #d1dfd5;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 35px;
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 48px;
            color: #d0dfd4;
            font-size: 12px;
        }

        .hero-note span {
            width: 35px;
            height: 1px;
            background: var(--accent);
        }

        /* INTRO */

        .intro {
            padding: 100px 0;
        }

        .section-heading {
            max-width: 690px;
            margin-bottom: 48px;
        }

        .section-label {
            display: inline-block;
            color: #557b5d;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(27px, 3.5vw, 39px);
            line-height: 1.3;
            letter-spacing: -1.2px;
            color: var(--primary);
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            margin-top: 16px;
        }

        .intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 65px;
            align-items: center;
        }

        .intro-visual {
            min-height: 370px;
            border-radius: 20px;
            background:
                linear-gradient(160deg, rgba(12, 50, 31, .08), rgba(12, 50, 31, .3)),
                url('https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=1000&q=85') center/cover;
            position: relative;
        }

        .visual-card {
            position: absolute;
            bottom: 24px;
            left: 24px;
            right: 24px;
            padding: 20px;
            border-radius: 13px;
            background: rgba(255, 255, 255, .95);
            backdrop-filter: blur(10px);
        }

        .visual-card span {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #68816d;
            text-transform: uppercase;
        }

        .visual-card strong {
            display: block;
            margin-top: 5px;
            color: var(--primary);
            font-size: 19px;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .intro-copy .section-heading {
            margin-bottom: 25px;
        }

        .intro-copy .section-heading h2 {
            font-size: 32px;
        }

        .intro-points {
            display: grid;
            gap: 18px;
        }

        .intro-point {
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }

        .point-icon {
            flex-shrink: 0;
            width: 39px;
            height: 39px;
            border-radius: 11px;
            background: #e9f1e9;
            display: grid;
            place-items: center;
            color: var(--primary);
        }

        .point-icon svg {
            width: 20px;
            height: 20px;
        }

        .intro-point strong {
            display: block;
            font-size: 14px;
            margin-bottom: 3px;
        }

        .intro-point p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.7;
        }

        /* FEATURES */

        .features {
            padding: 100px 0;
            background: #edf3ed;
        }

        .features .section-heading {
            margin: 0 auto 50px;
            text-align: center;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .feature-card {
            padding: 29px;
            background: white;
            border: 1px solid #e7eee7;
            border-radius: 15px;
            transition: .25s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: #bdd2bd;
            box-shadow: 0 15px 35px rgba(27, 69, 42, .07);
        }

        .feature-icon {
            width: 49px;
            height: 49px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            background: #e9f2e9;
            color: var(--primary);
            margin-bottom: 21px;
        }

        .feature-icon svg {
            width: 24px;
            height: 24px;
        }

        .feature-card h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 12px;
            line-height: 1.8;
            color: var(--muted);
        }

        /* WORKFLOW */

        .workflow {
            padding: 100px 0;
            background: white;
        }

        .workflow .section-heading {
            margin: 0 auto 55px;
            text-align: center;
        }

        .workflow-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            position: relative;
        }

        .workflow-card {
            text-align: center;
            position: relative;
            padding: 0 12px;
        }

        .workflow-number {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: white;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px;
            font-weight: 800;
            box-shadow: 0 0 0 8px #edf3ed;
        }

        .workflow-card h3 {
            color: var(--primary);
            font-size: 14px;
            margin-bottom: 8px;
        }

        .workflow-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* CTA */

        .cta {
            padding: 75px 0;
            background: var(--primary);
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, .08);
            right: -120px;
            top: -280px;
        }

        .cta-inner {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 35px;
        }

        .cta h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: white;
            font-size: clamp(25px, 3vw, 34px);
            line-height: 1.3;
            max-width: 600px;
        }

        .cta p {
            color: #c7d8ca;
            font-size: 13px;
            margin-top: 12px;
        }

        .btn-light {
            background: white;
            color: var(--primary);
            white-space: nowrap;
        }

        .btn-light:hover {
            background: #eaf2e9;
            transform: translateY(-2px);
        }

        /* FOOTER */

        .footer {
            background: #0b281b;
            padding: 45px 0 25px;
            color: white;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            padding-bottom: 35px;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
        }

        .footer-brand {
            max-width: 400px;
        }

        .footer-brand .brand-text strong {
            color: white;
        }

        .footer-brand .brand-text span {
            color: #a7b9aa;
        }

        .footer-brand p {
            color: #aabaae;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 18px;
        }

        .footer-info h4 {
            font-size: 13px;
            margin-bottom: 13px;
        }

        .footer-info p {
            color: #aabaae;
            font-size: 12px;
            line-height: 2;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding-top: 22px;
            color: #91a397;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {
            .nav-menu {
                gap: 18px;
            }

            .nav-menu a {
                font-size: 12px;
            }

            .intro-grid {
                gap: 35px;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .workflow-grid {
                grid-template-columns: repeat(2, 1fr);
                row-gap: 40px;
            }
        }

        @media (max-width: 650px) {
            .container {
                width: min(100% - 34px, 1160px);
            }

            .nav-inner {
                min-height: 70px;
            }

            .mobile-menu-btn {
                display: block;
            }

            .nav-login {
                display: none;
            }

            .nav-menu {
                display: none;
                position: absolute;
                top: 70px;
                left: 0;
                right: 0;
                background: white;
                padding: 20px 25px;
                border-bottom: 1px solid var(--border);
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

            .nav-menu.active {
                display: flex;
            }

            .hero {
                min-height: 580px;
            }

            .hero-content {
                padding: 75px 0;
            }

            .hero h1 {
                letter-spacing: -1.5px;
            }

            .hero-description {
                font-size: 14px;
            }

            .hero-actions .btn {
                width: 100%;
            }

            .intro,
            .features,
            .workflow {
                padding: 75px 0;
            }

            .intro-grid {
                grid-template-columns: 1fr;
            }

            .intro-visual {
                min-height: 300px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .workflow-grid {
                grid-template-columns: 1fr 1fr;
            }

            .cta-inner {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer-top {
                flex-direction: column;
            }

            .footer-bottom {
                flex-direction: column;
            }
        }

        @media (max-width: 390px) {
            .workflow-grid {
                grid-template-columns: 1fr;
            }

            .brand-text strong {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">
        <div class="nav-inner container">

            <a class="brand" href="{{ route('home') }}">
                <div class="brand-icon">
                    <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21c0-6 1-11 8-17-1 8-3 13-8 17Z" />
                        <path d="M12 21C7 16 5 11 4 4c6 3 9 8 8 17Z" />
                        <path d="M12 21v-8" />
                    </svg>
                </div>

                <div class="brand-text">
                    <strong>MONITORING PSR</strong>
                    <span>Peremajaan Sawit Rakyat</span>
                </div>
            </a>

            <ul class="nav-menu" id="navMenu">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#tentang">Tentang</a></li>
                <li><a href="#fitur">Fitur Sistem</a></li>
                <li><a href="#alur">Alur Monitoring</a></li>
            </ul>

            <a class="btn btn-primary nav-login" href="{{ url('/admin/login') }}">
                Masuk Sistem
                <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>

            <button aria-expanded="false" aria-label="Buka menu navigasi" class="mobile-menu-btn" id="menuButton">
                <svg fill="none" height="27" stroke-linecap="round" stroke-width="2" stroke="currentColor"
                    viewBox="0 0 24 24" width="27">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

        </div>
    </header>


    <!-- HERO -->
    <section class="hero" id="beranda">
        <div class="container">

            <div class="hero-content">

                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    Sistem Informasi Monitoring PSR
                </div>

                <h1>
                    Pengelolaan Program PSR yang
                    <span>Terintegrasi dan Transparan.</span>
                </h1>

                <p class="hero-description">
                    Platform digital untuk mendukung pengelolaan dan
                    pemantauan Program Peremajaan Sawit Rakyat.
                    Mengintegrasikan data petani, kelompok tani, lahan,
                    kegiatan, dan anggaran dalam satu sistem informasi.
                </p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ url('/admin/login') }}">
                        Masuk ke Aplikasi

                        <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>

                    <a class="btn btn-outline" href="#tentang">
                        Pelajari Sistem
                    </a>
                </div>

                <div class="hero-note">
                    <span></span>
                    Mendukung pengelolaan dan monitoring program PSR
                </div>

            </div>

        </div>
    </section>


    <!-- TENTANG -->
    <section class="intro" id="tentang">
        <div class="container">

            <div class="intro-grid">

                <div class="intro-visual">
                    <div class="visual-card">
                        <span>Digitalisasi Pengelolaan PSR</span>
                        <strong>Satu Sistem, Pengelolaan Lebih Terarah.</strong>
                    </div>
                </div>

                <div class="intro-copy">

                    <div class="section-heading">
                        <span class="section-label">Tentang Sistem</span>

                        <h2>
                            Mendukung Pengelolaan Peremajaan Sawit Rakyat
                        </h2>

                        <p>
                            Monitoring PSR merupakan sistem informasi
                            yang dikembangkan untuk membantu pengelolaan
                            data dan pemantauan pelaksanaan Program
                            Peremajaan Sawit Rakyat secara terstruktur.
                        </p>
                    </div>

                    <div class="intro-points">

                        <div class="intro-point">
                            <div class="point-icon">
                                <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M20 8v6m3-3h-6" />
                                </svg>
                            </div>

                            <div>
                                <strong>Data Terpusat</strong>
                                <p>
                                    Pengelolaan informasi petani, kelompok
                                    tani, dan lahan dalam satu basis data.
                                </p>
                            </div>
                        </div>

                        <div class="intro-point">
                            <div class="point-icon">
                                <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-5 5" />
                                </svg>
                            </div>

                            <div>
                                <strong>Monitoring Kegiatan</strong>
                                <p>
                                    Mendukung pemantauan tahapan dan
                                    pelaksanaan kegiatan program PSR.
                                </p>
                            </div>
                        </div>

                        <div class="intro-point">
                            <div class="point-icon">
                                <svg fill="none" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.8" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect height="17" rx="2" width="18" x="3" y="4" />
                                    <path d="M16 2v4M8 2v4M3 10h18" />
                                    <path d="m9 16 2 2 4-4" />
                                </svg>
                            </div>

                            <div>
                                <strong>Administrasi Terstruktur</strong>
                                <p>
                                    Mendukung pengelolaan anggaran dan
                                    dokumentasi kegiatan secara sistematis.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>


    <!-- FITUR -->
    <section class="features" id="fitur">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">Fitur Sistem</span>

                <h2>
                    Seluruh Kebutuhan Pengelolaan PSR dalam Satu Platform
                </h2>

                <p>
                    Sistem dirancang dengan modul-modul yang saling
                    terintegrasi untuk membantu pengelolaan data dan
                    pelaksanaan Program Peremajaan Sawit Rakyat.
                </p>
            </div>

            <div class="features-grid">

                <!-- PETANI -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M20 8v6m3-3h-6" />
                        </svg>
                    </div>

                    <h3>Data Petani</h3>
                    <p>
                        Pengelolaan identitas, alamat, NIK, nomor KK,
                        dan informasi petani yang terdaftar dalam program.
                    </p>
                </div>

                <!-- KELOMPOK -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="9" cy="7" r="3" />
                            <circle cx="17" cy="8" r="2.5" />
                            <path d="M3 21v-2a6 6 0 0 1 12 0v2" />
                            <path d="M16 15a5 5 0 0 1 5 5v1" />
                        </svg>
                    </div>

                    <h3>Kelompok Tani</h3>
                    <p>
                        Pengelolaan kelompok tani, alamat kelompok,
                        ketua kelompok, dan informasi pendukung lainnya.
                    </p>
                </div>

                <!-- LAHAN -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="m3 7 6-4 6 4 6-4v14l-6 4-6-4-6 4V7Z" />
                            <path d="M9 3v14m6-10v14" />
                        </svg>
                    </div>

                    <h3>Data Lahan</h3>
                    <p>
                        Pencatatan nomor bidang, luas lahan, alamat,
                        dokumen kepemilikan, serta koordinat lokasi lahan.
                    </p>
                </div>

                <!-- TAHAPAN -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                    </div>

                    <h3>Tahapan Kegiatan</h3>
                    <p>
                        Pengelolaan tahapan program, kategori pekerjaan,
                        serta jenis kegiatan dalam setiap tahapan PSR.
                    </p>
                </div>

                <!-- ANGGARAN -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <rect height="14" rx="2" width="20" x="2" y="5" />
                            <path d="M2 10h20" />
                            <path d="M6 15h4" />
                        </svg>
                    </div>

                    <h3>Anggaran Kegiatan</h3>
                    <p>
                        Pengelolaan norma, volume, satuan, harga satuan,
                        dan anggaran kegiatan berdasarkan kelompok tani.
                    </p>
                </div>

                <!-- LAPORAN -->
                <div class="feature-card">
                    <div class="feature-icon">
                        <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                            <path d="M14 2v6h6M8 13h8M8 17h8" />
                        </svg>
                    </div>

                    <h3>Laporan dan Dokumentasi</h3>
                    <p>
                        Mendukung penyajian informasi dan dokumentasi
                        data untuk kebutuhan administrasi program.
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- ALUR KERJA -->
    <section class="workflow" id="alur">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">Alur Pengelolaan</span>

                <h2>
                    Pengelolaan Program yang Lebih Terstruktur
                </h2>

                <p>
                    Informasi program dikelola melalui tahapan yang
                    saling terhubung untuk mendukung proses monitoring.
                </p>
            </div>

            <div class="workflow-grid">

                <div class="workflow-card">
                    <div class="workflow-number">01</div>
                    <h3>Pengelolaan Data</h3>
                    <p>
                        Pencatatan data kelompok tani, petani,
                        dan bidang lahan.
                    </p>
                </div>

                <div class="workflow-card">
                    <div class="workflow-number">02</div>
                    <h3>Perencanaan Kegiatan</h3>
                    <p>
                        Pengaturan tahapan pekerjaan dan
                        anggaran kegiatan program.
                    </p>
                </div>

                <div class="workflow-card">
                    <div class="workflow-number">03</div>
                    <h3>Pelaksanaan Kegiatan</h3>
                    <p>
                        Pendataan dan pemantauan pelaksanaan
                        kegiatan di lapangan.
                    </p>
                </div>

                <div class="workflow-card">
                    <div class="workflow-number">04</div>
                    <h3>Monitoring dan Evaluasi</h3>
                    <p>
                        Penyajian informasi untuk membantu
                        pemantauan perkembangan program.
                    </p>
                </div>

            </div>

        </div>
    </section>


    <!-- CALL TO ACTION -->
    <section class="cta">
        <div class="container">

            <div class="cta-inner">

                <div>
                    <h2>
                        Mulai Pengelolaan Program PSR Secara Lebih Terintegrasi.
                    </h2>

                    <p>
                        Gunakan sistem informasi Monitoring PSR
                        untuk mendukung pengelolaan data dan kegiatan program.
                    </p>
                </div>

                <a class="btn btn-light" href="{{ url('/admin/login') }}">
                    Masuk ke Sistem

                    <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </a>

            </div>

        </div>
    </section>


    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">

            <div class="footer-top">

                <div class="footer-brand">
                    <a class="brand" href="{{ route('home') }}">
                        <div class="brand-icon">
                            <svg fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21c0-6 1-11 8-17-1 8-3 13-8 17Z" />
                                <path d="M12 21C7 16 5 11 4 4c6 3 9 8 8 17Z" />
                                <path d="M12 21v-8" />
                            </svg>
                        </div>

                        <div class="brand-text">
                            <strong>MONITORING PSR</strong>
                            <span>Peremajaan Sawit Rakyat</span>
                        </div>
                    </a>

                    <p>
                        Sistem Informasi Monitoring Program Peremajaan
                        Sawit Rakyat untuk mendukung pengelolaan data,
                        kegiatan, dan administrasi program secara
                        terstruktur dan terintegrasi.
                    </p>
                </div>

                <div class="footer-info">
                    <h4>Navigasi</h4>
                    <p>
                        <a href="#beranda">Beranda</a><br>
                        <a href="#tentang">Tentang Sistem</a><br>
                        <a href="#fitur">Fitur Sistem</a><br>
                        <a href="#alur">Alur Monitoring</a>
                    </p>
                </div>

                <div class="footer-info">
                    <h4>Akses Sistem</h4>
                    <p>
                        <a href="{{ url('/admin/login') }}">Login Administrator</a><br>
                        <span>Monitoring Program PSR</span>
                    </p>
                </div>

            </div>

            <div class="footer-bottom">
                <span>
                    © {{ date('Y') }} Monitoring PSR. All rights reserved.
                </span>

                <span>
                    Sistem Informasi Peremajaan Sawit Rakyat
                </span>
            </div>

        </div>
    </footer>


    <!-- MOBILE NAVIGATION -->
    <script>
        const menuButton = document.getElementById('menuButton');
        const navMenu = document.getElementById('navMenu');

        menuButton.addEventListener('click', function() {
            const isOpen = navMenu.classList.toggle('active');

            menuButton.setAttribute('aria-expanded', isOpen);
        });

        document.querySelectorAll('#navMenu a').forEach(function(link) {
            link.addEventListener('click', function() {
                navMenu.classList.remove('active');
                menuButton.setAttribute('aria-expanded', 'false');
            });
        });
    </script>

</body>

</html>
