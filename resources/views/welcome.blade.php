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
    <link href="{{ asset('favicon.ico') }}" rel="icon" type="image/x-icon">
    <link href="{{ asset('favicon-32.png') }}" rel="icon" sizes="32x32" type="image/png">
    <link href="{{ asset('favicon-16.png') }}" rel="icon" sizes="16x16" type="image/png">
    <link href="{{ asset('favicon-180.png') }}" rel="apple-touch-icon" sizes="180x180">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body>

    <!-- NAVBAR -->
    <header class="navbar">

        <div class="nav-inner container">

            <a class="brand" href="{{ route('home') }}">
                <div class="brand-icon">
                    <img alt="Logo PSR Monitoring" src="{{ asset('images/logo.png') }}">
                </div>

                <div class="brand-text">
                    <span class="brand-title">PSR Monitoring</span>
                    <span class="brand-subtitle">
                        Peremajaan Sawit Rakyat
                    </span>
                </div>
            </a>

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
                                <svg fill="none" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="1.8" stroke="currentColor" viewBox="0 0 24 24">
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

        if (menuButton && navMenu) {
            menuButton.addEventListener('click', function() {
                const isOpen = navMenu.classList.toggle('active');
                menuButton.setAttribute('aria-expanded', String(isOpen));
            });

            navMenu.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    navMenu.classList.remove('active');
                    menuButton.setAttribute('aria-expanded', 'false');
                });
            });
        }
    </script>

</body>

</html>
