<x-filament-panels::page.simple>
    <style>
        /* =========================================
           RESET DAN FULL SCREEN
        ========================================= */

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0 !important;
            overflow: hidden !important;
        }

        .fi-simple-page {
            width: 100% !important;
            max-width: none !important;
            height: 100dvh !important;
            min-height: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: hidden !important;
        }

        .fi-simple-main,
        .fi-simple-main-ctn {
            width: 100% !important;
            max-width: none !important;
            height: 100dvh !important;
            min-height: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            overflow: hidden !important;
        }

        .fi-simple-header {
            display: none !important;
        }

        /* =========================================
           MAIN LOGIN WRAPPER
        ========================================= */

        .fi-login-wrapper {
            width: 100%;
            height: 100dvh;
            min-height: 0;
            display: grid;
            grid-template-columns: 1.08fr .92fr;
            overflow: hidden;
            background: #ffffff;
            font-family: 'DM Sans', sans-serif;
        }

        /* =========================================
           LEFT PANEL - BRANDING
        ========================================= */

        .fi-login-visual {
            position: relative;
            height: 100%;
            min-height: 0;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(25px, 4vh, 55px) 7%;
            color: #ffffff;

            background:
                linear-gradient(145deg,
                    rgba(7, 35, 22, .94),
                    rgba(13, 57, 35, .82),
                    rgba(9, 42, 27, .65)),
                url('https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=1400&q=85') center / cover no-repeat;
        }

        .fi-login-visual::before {
            content: "";
            position: absolute;
            width: 600px;
            height: 600px;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 50%;
            right: -250px;
            top: -150px;
            pointer-events: none;
        }

        .fi-login-visual::after {
            content: "";
            position: absolute;
            width: 450px;
            height: 450px;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 50%;
            right: -170px;
            top: -70px;
            pointer-events: none;
        }

        .fi-login-brand,
        .fi-login-visual-content,
        .fi-login-visual-footer {
            position: relative;
            z-index: 2;
        }

        /* BRAND */
        .fi-login-brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .fi-login-logo {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            border-radius: 14px;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .2);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fi-login-logo svg {
            width: 28px;
            height: 28px;
        }

        .fi-login-brand-name {
            font-size: 17px;
            font-weight: 800;
            letter-spacing: .3px;
            color: #ffffff;
        }

        .fi-login-brand-subtitle {
            font-size: 10px;
            color: #c8d9cc;
            letter-spacing: 1.4px;
            margin-top: 3px;
        }

        /* LEFT CONTENT */
        .fi-login-visual-content {
            max-width: 590px;
            margin: auto 0;
            padding: 45px 0;
        }

        .fi-login-tag {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 14px;
            border: 1px solid rgba(255, 255, 255, .2);
            background: rgba(255, 255, 255, .08);
            border-radius: 50px;
            color: #e0ebdf;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .fi-login-tag span {
            width: 7px;
            height: 7px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #d3bd80;
        }

        .fi-login-visual-content h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(34px, 4vw, 54px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1.8px;
            margin-top: 28px;
            color: #ffffff;
        }

        .fi-login-visual-content h1 span {
            color: #d6c18a;
        }

        .fi-login-visual-content p {
            font-size: 14px;
            line-height: 1.9;
            color: #d0dfd4;
            max-width: 490px;
            margin-top: 22px;
        }

        /* LEFT FOOTER */
        .fi-login-visual-footer {
            font-size: 11px;
            color: #bdcfc1;
            border-top: 1px solid rgba(255, 255, 255, .16);
            padding-top: 20px;
        }

        /* =========================================
           RIGHT PANEL - LOGIN FORM
        ========================================= */

        .fi-login-form-panel {
            height: 100%;
            min-height: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: clamp(20px, 4vh, 55px) 10%;
            background: #ffffff;
            overflow: hidden;
        }

        .fi-login-form-container {
            width: 100%;
            max-width: 420px;
            max-height: 100%;
            overflow: hidden;
        }

        /* MOBILE BRAND */
        .fi-login-mobile-brand {
            display: none;
        }

        /* WELCOME TEXT */
        .fi-login-welcome {
            margin-bottom: 35px;
        }

        .fi-login-welcome .eyebrow {
            color: #65806c;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .fi-login-welcome h2 {
            color: #123d2b;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-top: 12px;
        }

        .fi-login-welcome p {
            color: #849087;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 10px;
        }

        /* =========================================
           FILAMENT FORM - LIGHT MODE
        ========================================= */

        .fi-login-form-container .fi-fo-field-wrp-label,
        .fi-login-form-container .fi-fo-field-wrp-label label {
            color: #263b2d !important;
            font-weight: 600 !important;
        }

        .fi-login-form-container input,
        .fi-login-form-container textarea {
            color: #263b2d !important;
            background-color: #ffffff !important;
            -webkit-text-fill-color: #263b2d !important;
            caret-color: #123d2b !important;
        }

        .fi-login-form-container input::placeholder {
            color: #9ca89f !important;
            opacity: 1 !important;
        }

        .fi-login-form-container .fi-input-wrp {
            background-color: #ffffff !important;
            border-color: #dce5de !important;
            border-radius: 10px !important;
            box-shadow: none !important;
            min-height: 48px;
        }

        .fi-login-form-container .fi-input-wrp:focus-within {
            border-color: #477b59 !important;
            box-shadow: 0 0 0 3px rgba(71, 123, 89, .1) !important;
        }

        .fi-login-form-container .fi-input-wrp svg {
            color: #718477 !important;
        }

        /* =========================================
           FILAMENT FORM - DARK MODE
        ========================================= */

        .dark .fi-login-form-panel {
            background: #111c16 !important;
        }

        .dark .fi-login-welcome .eyebrow {
            color: #9bc3a4 !important;
        }

        .dark .fi-login-welcome h2 {
            color: #f0f5f1 !important;
        }

        .dark .fi-login-welcome p {
            color: #b2c1b6 !important;
        }

        /* Label Email / Username / Password */
        .dark .fi-login-form-container .fi-fo-field-wrp-label,
        .dark .fi-login-form-container .fi-fo-field-wrp-label label,
        .dark .fi-login-form-container label {
            color: #e5eee7 !important;
        }

        /* Input text */
        .dark .fi-login-form-container input,
        .dark .fi-login-form-container textarea {
            color: #f1f5f2 !important;
            background-color: #1e2b23 !important;
            -webkit-text-fill-color: #f1f5f2 !important;
            caret-color: #ffffff !important;
        }

        /* Placeholder */
        .dark .fi-login-form-container input::placeholder {
            color: #9aa99e !important;
            opacity: 1 !important;
        }

        /* Input wrapper */
        .dark .fi-login-form-container .fi-input-wrp {
            background-color: #1e2b23 !important;
            border-color: #405547 !important;
        }

        .dark .fi-login-form-container .fi-input-wrp:focus-within {
            border-color: #6a9d76 !important;
            box-shadow: 0 0 0 3px rgba(106, 157, 118, .15) !important;
        }

        /* Input icons */
        .dark .fi-login-form-container .fi-input-wrp svg {
            color: #b7c9bb !important;
        }

        /* Remember me / checkbox */
        .dark .fi-login-form-container .fi-checkbox-label,
        .dark .fi-login-form-container .fi-checkbox-input {
            color: #e5eee7 !important;
        }

        /* =========================================
           LOGIN BUTTON
        ========================================= */

        .fi-login-form-container .fi-btn {
            width: 100%;
            min-height: 49px;
            border-radius: 10px !important;
            background: #123d2b !important;
            color: #ffffff !important;
            font-weight: 700;
            transition: background .2s ease;
        }

        .fi-login-form-container .fi-btn:hover {
            background: #1d6040 !important;
        }

        .fi-login-form-container .fi-btn-label {
            color: #ffffff !important;
            font-size: 13px;
        }

        /* =========================================
           BOTTOM FOOTER
        ========================================= */

        .fi-login-bottom {
            border-top: 1px solid #edf0ed;
            padding-top: 22px;
            margin-top: 32px;
            text-align: center;
            color: #9aa49d;
            font-size: 11px;
            line-height: 1.8;
        }

        .fi-login-bottom strong {
            color: #55705c;
        }

        .dark .fi-login-bottom {
            border-color: #304237 !important;
            color: #a9b8ad !important;
        }

        .dark .fi-login-bottom strong {
            color: #b5d5bd !important;
        }

        /* =========================================
           RESPONSIVE TABLET
        ========================================= */

        @media (max-width: 900px) {
            .fi-login-wrapper {
                grid-template-columns: .9fr 1.1fr;
            }

            .fi-login-visual {
                padding: 30px 7%;
            }

            .fi-login-form-panel {
                padding: 25px 6%;
            }

            .fi-login-visual-content h1 {
                font-size: 36px;
            }
        }

        /* =========================================
           RESPONSIVE MOBILE
        ========================================= */

        @media (max-width: 680px) {
            .fi-login-wrapper {
                display: block;
                width: 100%;
                height: 100dvh;
            }

            .fi-login-visual {
                display: none !important;
            }

            .fi-login-form-panel {
                width: 100%;
                height: 100dvh;
                min-height: 0;
                padding: 20px 24px;
                overflow: hidden;
            }

            .fi-login-form-container {
                width: 100%;
                max-width: 440px;
                overflow: hidden;
            }

            .fi-login-mobile-brand {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-bottom: clamp(20px, 5vh, 45px);
            }

            .fi-login-mobile-brand .logo {
                width: 45px;
                height: 45px;
                flex-shrink: 0;
                background: #123d2b;
                color: #ffffff;
                border-radius: 12px;
                display: grid;
                place-items: center;
            }

            .fi-login-mobile-brand strong {
                color: #123d2b;
                font-size: 15px;
                font-weight: 800;
            }

            .fi-login-mobile-brand span {
                display: block;
                color: #829087;
                font-size: 9px;
                letter-spacing: 1px;
                margin-top: 3px;
            }

            .dark .fi-login-mobile-brand strong {
                color: #e5eee7 !important;
            }

            .dark .fi-login-mobile-brand span {
                color: #a9b8ad !important;
            }

            .fi-login-welcome {
                margin-bottom: 24px;
            }

            .fi-login-welcome h2 {
                font-size: 27px;
            }

            .fi-login-bottom {
                margin-top: 22px;
                padding-top: 15px;
            }
        }

        /* =========================================
           SHORT SCREEN
        ========================================= */

        @media (max-height: 650px) {
            .fi-login-form-panel {
                padding-top: 12px;
                padding-bottom: 12px;
            }

            .fi-login-welcome {
                margin-bottom: 15px;
            }

            .fi-login-welcome h2 {
                font-size: 25px;
                margin-top: 7px;
            }

            .fi-login-welcome p {
                margin-top: 5px;
            }

            .fi-login-bottom {
                margin-top: 15px;
                padding-top: 12px;
            }

            .fi-login-visual-content {
                padding: 20px 0;
            }

            .fi-login-visual-content h1 {
                font-size: 34px;
                margin-top: 18px;
            }

            .fi-login-visual-content p {
                margin-top: 12px;
            }
        }


        /* =========================================
   PERBAIKAN POSISI TEKS INPUT FILAMENT
========================================= */

        /* Posisi teks di dalam input */
        .fi-login-form-container input.fi-input {
            height: 46px !important;
            min-height: 46px !important;
            line-height: normal !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            display: block !important;
            box-sizing: border-box !important;
            vertical-align: middle !important;
        }

        /* Input wrapper */
        .fi-login-form-container .fi-input-wrp {
            min-height: 48px !important;
            display: flex !important;
            align-items: center !important;
        }

        /* Bagian dalam input wrapper */
        .fi-login-form-container .fi-input-wrp-content {
            display: flex !important;
            align-items: center !important;
            min-height: 46px !important;
        }

        /* Posisi ikon email dan password */
        .fi-login-form-container .fi-input-wrp-prefix,
        .fi-login-form-container .fi-input-wrp-suffix {
            display: flex !important;
            align-items: center !important;
        }

        /* Perbaikan untuk tema gelap */
        .dark .fi-login-form-container input.fi-input {
            color: #f1f5f2 !important;
            -webkit-text-fill-color: #f1f5f2 !important;
        }

        /* Perbaikan untuk tema terang */
        .fi-login-form-container input.fi-input {
            color: #263b2d !important;
            -webkit-text-fill-color: #263b2d !important;
        }


        /* =========================================
   BRAND - PSR MONITORING
========================================= */

        .fi-login-brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        /* Logo container */
        .fi-login-logo {
            width: 66px;
            height: 66px;
            flex: 0 0 66px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;

            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, .45);
            border-radius: 16px;

            box-shadow:
                0 5px 18px rgba(0, 0, 0, .16),
                inset 0 0 0 1px rgba(20, 70, 40, .04);
        }

        /* Gambar logo */
        .fi-login-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Brand information */
        .fi-login-brand-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 4px;
        }

        .fi-login-brand-name {
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 800;
            line-height: 1.25;
            letter-spacing: .5px;
        }

        .fi-login-brand-subtitle {
            color: #e0eadf;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.5;
            letter-spacing: 1.5px;
        }

        .fi-login-brand-caption {
            color: #b9d0bf;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.5;
            margin-top: 2px;
        }

        /* Responsive brand */
        @media (max-width: 900px) {
            .fi-login-logo {
                width: 58px;
                height: 58px;
                flex-basis: 58px;
            }

            .fi-login-brand-name {
                font-size: 18px;
            }
        }


        /* =========================================
   MOBILE BRAND LOGO
========================================= */

        .fi-login-mobile-brand .logo {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            padding: 4px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e5ebe7;
            border-radius: 13px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .07);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fi-login-mobile-brand .logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .fi-login-mobile-brand strong {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: .2px;
        }

        .fi-login-mobile-brand span {
            font-family: 'DM Sans', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: .8px;
        }
    </style>

    {{-- GOOGLE FONTS --}}
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <div class="fi-login-wrapper">

        {{-- =====================================
             LEFT PANEL - BRANDING
        ====================================== --}}

        <div class="fi-login-visual">


            {{-- BRAND --}}
            <div class="fi-login-brand">

                <div class="fi-login-logo">
                    <img alt="Logo PSR Monitoring" src="{{ asset('images/logo.png') }}">
                </div>

                <div class="fi-login-brand-info">
                    <div class="fi-login-brand-name">
                        PSR MONITORING
                    </div>

                    <div class="fi-login-brand-subtitle">
                        PEREMAJAAN SAWIT RAKYAT
                    </div>

                    <div class="fi-login-brand-caption">
                        Sistem Informasi Monitoring Terintegrasi
                    </div>
                </div>

            </div>

            {{-- MAIN CONTENT --}}
            <div class="fi-login-visual-content">

                <div class="fi-login-tag">
                    <span></span>
                    Sistem Informasi Terintegrasi
                </div>

                <h1>
                    Kelola Program PSR dengan
                    <span>Lebih Terarah.</span>
                </h1>

                <p>
                    Platform digital untuk mendukung pengelolaan data
                    petani, kelompok tani, lahan, anggaran, serta
                    monitoring pelaksanaan kegiatan Peremajaan Sawit Rakyat.
                </p>

            </div>

            {{-- FOOTER --}}
            <div class="fi-login-visual-footer">
                Sistem Informasi Monitoring Program Peremajaan Sawit Rakyat
                <br>
                © {{ date('Y') }} Monitoring PSR
            </div>

        </div>

        {{-- =====================================
             RIGHT PANEL - LOGIN FORM
        ====================================== --}}

        <div class="fi-login-form-panel">

            <div class="fi-login-form-container">

                {{-- MOBILE BRAND --}}
                <div class="fi-login-mobile-brand">

                    <div class="logo">
                        <img alt="Logo Monitoring PSR  " src="{{ asset('images/logo.png') }}">
                    </div>

                    <div>
                        <strong>MONITORING PSR</strong>
                        <span>PEREMAJAAN SAWIT RAKYAT</span>
                    </div>

                </div>

                {{-- WELCOME TEXT --}}
                <div class="fi-login-welcome">

                    <div class="eyebrow">
                        Selamat Datang Kembali
                    </div>

                    <h2>
                        Masuk ke Sistem
                    </h2>

                    <p>
                        Silakan masukkan email dan kata sandi
                        akun Anda untuk melanjutkan.
                    </p>

                </div>

                {{-- FILAMENT 5 LOGIN FORM --}}
                <div class="fi-login-form">
                    {{ $this->content }}
                </div>

                {{-- BOTTOM FOOTER --}}
                <div class="fi-login-bottom">

                    <strong>MONITORING PSR</strong>

                    <br>

                    Sistem Informasi Peremajaan Sawit Rakyat

                    <br>

                    Akses sistem hanya untuk pengguna yang berwenang.

                </div>

            </div>

        </div>

    </div>

</x-filament-panels::page.simple>
