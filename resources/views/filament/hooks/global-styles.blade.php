<style>
    /*
    |--------------------------------------------------------------------------
    | PSR MONITORING - GLOBAL HEADER
    |--------------------------------------------------------------------------
    */

    .fi-header {
        position: relative;
        overflow: hidden;
        padding: 1.5rem 1.75rem !important;
        margin-bottom: 1.25rem;
        border: 1px solid rgba(148, 163, 184, 0.18);
        border-radius: 1rem;

        background:
            radial-gradient(circle at 95% 5%,
                rgba(245, 158, 11, 0.20),
                transparent 30%),
            linear-gradient(125deg,
                #172554 0%,
                #1e3a8a 55%,
                #1d4ed8 100%);

        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.10);
    }

    /* Judul halaman */
    .fi-header-heading {
        color: #ffffff !important;
        font-size: 1.65rem !important;
        font-weight: 750 !important;
        letter-spacing: -0.035em;
        line-height: 1.3 !important;
    }

    /* Deskripsi halaman */
    .fi-header-subheading {
        margin-top: 0.45rem !important;
        color: #dbeafe !important;
        font-size: 0.875rem !important;
        line-height: 1.6;
    }

    /* Breadcrumb */
    .fi-header .fi-breadcrumbs {
        margin-bottom: 0.7rem;
    }

    .fi-header .fi-breadcrumbs-item-label {
        color: #bfdbfe !important;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .fi-header .fi-breadcrumbs-item-separator {
        color: #93c5fd !important;
    }

    .fi-header .fi-breadcrumbs-item:last-child .fi-breadcrumbs-item-label {
        color: #ffffff !important;
        font-weight: 650;
    }

    /* Tombol header */
    .fi-header .fi-header-actions {
        gap: 0.65rem;
    }

    .fi-header .fi-btn {
        border-radius: 0.65rem;
        font-weight: 650;
        transition: all 180ms ease;
    }

    .fi-header .fi-btn:hover {
        transform: translateY(-1px);
    }

    /* Dark mode */
    .dark .fi-header {
        border-color: rgba(148, 163, 184, 0.16);

        background:
            radial-gradient(circle at 95% 5%,
                rgba(245, 158, 11, 0.13),
                transparent 30%),
            linear-gradient(125deg,
                #0f172a 0%,
                #172554 55%,
                #1e3a8a 100%);
    }

    /* Tampilan mobile */
    @media (max-width: 640px) {
        .fi-header {
            padding: 1.15rem !important;
            border-radius: 0.8rem;
        }

        .fi-header-heading {
            font-size: 1.25rem !important;
        }

        .fi-header-subheading {
            font-size: 0.8rem !important;
        }
    }


    /*
|--------------------------------------------------------------------------
| PSR MONITORING - GLOBAL TABLE DESIGN
|--------------------------------------------------------------------------
*/

    /* Container utama tabel */
    .fi-ta-ctn {
        overflow: hidden;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.9rem !important;
        background: #ffffff;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.035);
    }

    /* Area header tabel */
    .fi-ta-header {
        padding: 1rem 1.15rem;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    /* Judul dan deskripsi tabel */
    .fi-ta-header-heading {
        color: #172554 !important;
        font-weight: 750 !important;
        letter-spacing: -0.02em;
    }

    .fi-ta-header-description {
        color: #64748b !important;
        font-size: 0.82rem;
    }

    /* Header kolom */
    .fi-ta-table thead {
        background: #f1f5f9;
    }

    .fi-ta-table thead th {
        padding-top: 0.9rem !important;
        padding-bottom: 0.9rem !important;
        color: #334155 !important;
        font-size: 0.75rem !important;
        font-weight: 750 !important;
        letter-spacing: 0.035em;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    /* Isi tabel */
    .fi-ta-table tbody td {
        padding-top: 0.9rem !important;
        padding-bottom: 0.9rem !important;
        color: #334155;
        font-size: 0.875rem;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Baris tabel */
    .fi-ta-table tbody tr {
        transition:
            background-color 160ms ease,
            box-shadow 160ms ease;
    }

    /* Hover baris */
    .fi-ta-table tbody tr:hover {
        background: #f8fafc !important;
    }

    /* Baris terakhir */
    .fi-ta-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Tautan dan teks utama tabel */
    .fi-ta-table tbody td .fi-ta-text {
        color: #1e293b;
    }

    /* Checkbox */
    .fi-ta-table input[type="checkbox"] {
        accent-color: #d97706;
    }

    /*
|--------------------------------------------------------------------------
| SEARCH & FILTER
|--------------------------------------------------------------------------
*/

    /* Input pencarian dan filter */
    .fi-ta-search-field input,
    .fi-ta-filters input,
    .fi-ta-filters select {
        border-radius: 0.65rem !important;
    }

    /* Area toolbar */
    .fi-ta-header-toolbar {
        gap: 0.75rem;
    }

    /* Tombol filter */
    .fi-ta-filters-trigger {
        border-radius: 0.65rem !important;
    }

    /* Area filter */
    .fi-ta-filters {
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.85rem;
        background: #f8fafc;
    }

    /*
|--------------------------------------------------------------------------
| BADGES
|--------------------------------------------------------------------------
*/

    /* Bentuk badge */
    .fi-badge {
        border-radius: 999px !important;
        font-weight: 650 !important;
        padding-inline: 0.65rem;
    }

    /*
|--------------------------------------------------------------------------
| TABLE ACTIONS
|--------------------------------------------------------------------------
*/

    /* Tombol aksi tabel */
    .fi-ta-actions .fi-btn {
        border-radius: 0.6rem !important;
        transition: all 160ms ease;
    }

    .fi-ta-actions .fi-btn:hover {
        transform: translateY(-1px);
    }

    /* Menu dropdown aksi */
    .fi-dropdown-panel {
        border: 1px solid #e2e8f0;
        border-radius: 0.8rem !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
    }

    /*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

    .fi-ta-pagination {
        padding: 0.9rem 1.15rem;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    /*
|--------------------------------------------------------------------------
| DARK MODE
|--------------------------------------------------------------------------
*/

    .dark .fi-ta-ctn {
        border-color: #334155 !important;
        background: #0f172a;
    }

    .dark .fi-ta-header,
    .dark .fi-ta-pagination {
        border-color: #334155;
        background: #172554;
    }

    .dark .fi-ta-table thead {
        background: #1e293b;
    }

    .dark .fi-ta-table thead th {
        color: #e2e8f0 !important;
        border-color: #334155;
    }

    .dark .fi-ta-table tbody td {
        color: #cbd5e1;
        border-color: #1e293b;
    }

    .dark .fi-ta-table tbody tr:hover {
        background: #1e293b !important;
    }

    .dark .fi-ta-filters {
        border-color: #334155;
        background: #172554;
    }

    /*
|--------------------------------------------------------------------------
| RESPONSIVE
|--------------------------------------------------------------------------
*/

    @media (max-width: 640px) {
        .fi-ta-ctn {
            border-radius: 0.7rem !important;
        }

        .fi-ta-table thead th {
            font-size: 0.7rem !important;
        }

        .fi-ta-table tbody td {
            font-size: 0.8rem;
        }

        .fi-ta-header,
        .fi-ta-pagination {
            padding: 0.8rem;
        }
    }


    /* =========================================================
   GLOBAL FORM DESIGN - MONITORING PSR
   Berlaku untuk halaman Tambah dan Ubah Data
   ========================================================= */

    /* Form layout */
    .fi-fo {
        color: #1e293b;
    }

    /* Section / kartu formulir */
    .fi-section {
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        background: #ffffff !important;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.045) !important;
        overflow: hidden;
    }

    .fi-section-header {
        padding: 18px 22px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .fi-section-header-heading {
        color: #172554 !important;
        font-weight: 700 !important;
        letter-spacing: -0.02em;
    }

    .fi-section-header-description {
        color: #64748b !important;
        font-size: 0.85rem !important;
    }

    .fi-section-content {
        padding: 22px !important;
    }

    /* Label formulir */
    .fi-fo-field-wrp-label {
        color: #334155 !important;
        font-weight: 600 !important;
        font-size: 0.875rem !important;
    }

    /* Input, select, textarea, date picker */
    .fi-input-wrp {
        border: 1px solid #cbd5e1 !important;
        border-radius: 9px !important;
        background: #ffffff !important;
        box-shadow: none !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .fi-input-wrp:focus-within {
        border-color: #d49a25 !important;
        box-shadow: 0 0 0 3px rgba(212, 154, 37, 0.13) !important;
    }

    .fi-input,
    .fi-select-input,
    .fi-textarea {
        color: #1e293b !important;
        font-size: 0.9rem !important;
    }

    .fi-input::placeholder,
    .fi-textarea::placeholder {
        color: #94a3b8 !important;
    }

    /* Deskripsi dan petunjuk input */
    .fi-fo-field-wrp-hint {
        color: #64748b !important;
        font-size: 0.78rem !important;
    }

    /* Checkbox dan radio */
    .fi-checkbox-input,
    .fi-radio-input {
        accent-color: #d49a25;
    }

    /* Repeater dan komponen berulang */
    .fi-fo-repeater {
        border-radius: 12px !important;
    }

    .fi-fo-repeater-item {
        border: 1px solid #e2e8f0 !important;
        border-radius: 11px !important;
        background: #ffffff !important;
        margin-bottom: 12px;
    }

    /* Tabs pada formulir */
    .fi-tabs {
        border-bottom: 1px solid #e2e8f0;
    }

    .fi-tabs-item {
        font-weight: 600 !important;
    }

    /* Tombol aksi formulir */
    .fi-ac .fi-btn {
        border-radius: 9px !important;
        font-weight: 600 !important;
        transition: all 0.2s ease;
    }

    .fi-ac .fi-btn-primary {
        box-shadow: 0 3px 8px rgba(30, 58, 138, 0.13);
    }

    .fi-ac .fi-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(30, 58, 138, 0.18);
    }

    /* Pesan validasi */
    .fi-fo-field-wrp-error-message {
        font-size: 0.8rem !important;
        font-weight: 500 !important;
    }

    /* Dark mode */
    .dark .fi-section {
        background: #172033 !important;
        border-color: #334155 !important;
    }

    .dark .fi-section-header {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    .dark .fi-section-header-heading {
        color: #f1f5f9 !important;
    }

    .dark .fi-section-header-description,
    .dark .fi-fo-field-wrp-hint {
        color: #94a3b8 !important;
    }

    .dark .fi-fo-field-wrp-label {
        color: #e2e8f0 !important;
    }

    .dark .fi-input-wrp,
    .dark .fi-fo-repeater-item {
        background: #0f172a !important;
        border-color: #475569 !important;
    }

    .dark .fi-input,
    .dark .fi-select-input,
    .dark .fi-textarea {
        color: #f1f5f9 !important;
    }

    .dark .fi-input::placeholder,
    .dark .fi-textarea::placeholder {
        color: #64748b !important;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .fi-section-header {
            padding: 15px 16px !important;
        }

        .fi-section-content {
            padding: 16px !important;
        }

        .fi-ac {
            flex-wrap: wrap;
        }

        .fi-ac .fi-btn {
            min-height: 40px;
        }
    }



    /* =========================================================
   PSR MONITORING - PREMIUM TOPBAR
   ========================================================= */

    .fi-topbar {
        position: relative !important;
        isolation: isolate;
        min-height: 88px !important;
        overflow: visible !important;

        background:
            radial-gradient(ellipse at 75% 120%,
                rgba(37, 99, 235, 0.35),
                transparent 38%),
            linear-gradient(110deg,
                #102b59 0%,
                #173d7a 55%,
                #12366d 100%) !important;

        border-bottom: 3px solid #e8a323 !important;
        box-shadow: 0 5px 18px rgba(15, 35, 75, 0.2) !important;
    }

    /* Motif cahaya dekoratif */
    .fi-topbar::after {
        content: "";
        position: absolute;
        z-index: -1;
        inset: 0;
        pointer-events: none;

        background:
            radial-gradient(ellipse at 58% 100%,
                rgba(255, 255, 255, 0.10),
                transparent 28%),
            linear-gradient(160deg,
                transparent 65%,
                rgba(232, 163, 35, 0.12) 100%);
    }

    /* Susunan elemen topbar */
    .fi-topbar nav,
    .fi-topbar>div {
        min-height: 84px;
    }

    /* Logo utama */
    .fi-topbar .fi-logo {
        max-height: 54px !important;
        width: auto !important;
        object-fit: contain;
    }

    /* Teks identitas sistem setelah logo */
    .psr-topbar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-left: 22px;
        margin-left: 18px;
        border-left: 1px solid rgba(255, 255, 255, 0.25);
        min-width: 230px;
    }

    .psr-topbar-brand-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #a8d45b;
    }

    .psr-topbar-brand-text {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .psr-topbar-brand-title {
        color: #ffffff;
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .psr-topbar-brand-description {
        color: #dbeafe;
        font-size: 0.78rem;
        font-weight: 400;
    }

    /* Seluruh teks dan ikon topbar */
    .fi-topbar,
    .fi-topbar a,
    .fi-topbar button,
    .fi-topbar .fi-icon-btn {
        color: #ffffff !important;
    }

    /* Tombol ikon */
    .fi-topbar .fi-icon-btn {
        border-radius: 50% !important;
        transition: all 180ms ease;
    }

    .fi-topbar .fi-icon-btn:hover {
        background: rgba(255, 255, 255, 0.14) !important;
        transform: translateY(-1px);
    }

    /* Menu akun */
    .fi-topbar .fi-user-menu-trigger {
        border-radius: 12px !important;
    }

    /* Panel dropdown */
    .fi-dropdown-panel {
        border-radius: 12px !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.15);
    }

    /* Dark mode */
    .dark .fi-topbar {
        background: linear-gradient(110deg,
                #091a36 0%,
                #102b59 55%,
                #17366f 100%) !important;
    }

    /* Tablet */
    @media (max-width: 1024px) {
        .psr-topbar-brand {
            min-width: auto;
            padding-left: 14px;
            margin-left: 10px;
        }

        .psr-topbar-brand-description {
            display: none;
        }
    }

    /* Mobile */
    @media (max-width: 640px) {
        .fi-topbar {
            min-height: 64px !important;
        }

        .fi-topbar .fi-logo {
            max-height: 38px !important;
        }

        .psr-topbar-brand {
            display: none;
        }
    }


    /* =========================================================
   PSR HEADER - LOGO IMPROVEMENT
   ========================================================= */

    /* Area brand/logo */
    .fi-topbar .fi-logo {
        display: block !important;
        width: auto !important;
        height: 54px !important;
        max-height: 54px !important;
        max-width: 230px !important;
        object-fit: contain !important;

        padding: 5px 12px !important;
        background: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 11px !important;

        box-shadow:
            0 3px 10px rgba(0, 0, 0, 0.16),
            0 0 0 2px rgba(255, 255, 255, 0.08);
    }

    /* Jarak logo dengan identitas sistem */
    .psr-topbar-brand {
        padding-left: 24px !important;
        margin-left: 20px !important;
    }

    /* Logo pada layar kecil */
    @media (max-width: 640px) {
        .fi-topbar .fi-logo {
            height: 42px !important;
            max-height: 42px !important;
            padding: 4px 8px !important;
        }
    }

    /* =========================================================
       PSR MONITORING - GLOBAL SEARCH BAR
       Satu kapsul putih, ikon dan input menyatu
       ========================================================= */

    /* Wadah utama pencarian */
    .fi-topbar .fi-global-search-field {
        width: 310px !important;
        min-width: 270px !important;
        max-width: 310px !important;
        position: relative !important;
    }

    /* Kapsul pencarian utama */
    .fi-topbar .fi-global-search-field .fi-input-wrp {
        display: flex !important;
        align-items: center !important;
        min-height: 46px !important;
        padding: 0 14px !important;
        gap: 8px !important;

        background: #ffffff !important;
        border: 1px solid #dbe5f2 !important;
        border-radius: 999px !important;

        box-shadow: 0 3px 12px rgba(0, 0, 0, 0.10) !important;
        transition:
            border-color 180ms ease,
            box-shadow 180ms ease,
            transform 180ms ease !important;
    }

    /* Fokus pada seluruh kapsul */
    .fi-topbar .fi-global-search-field .fi-input-wrp:focus-within {
        background: #ffffff !important;
        border-color: #e8a323 !important;
        box-shadow:
            0 0 0 3px rgba(232, 163, 35, 0.18),
            0 4px 12px rgba(0, 0, 0, 0.08) !important;
        transform: translateY(-1px);
    }

    /* Input pencarian: tanpa kotak/border sendiri */
    .fi-topbar .fi-global-search-field input {
        width: 100% !important;
        min-width: 0 !important;
        min-height: 42px !important;
        padding: 0 5px !important;

        color: #17366f !important;
        background: transparent !important;
        border: 0 !important;
        outline: 0 !important;
        box-shadow: none !important;

        font-size: 0.86rem !important;
        font-weight: 500 !important;
        caret-color: #173d7a !important;
    }

    .fi-topbar .fi-global-search-field input::placeholder {
        color: #8795a9 !important;
        opacity: 1 !important;
        font-weight: 400 !important;
    }

    /* Ikon pencarian dan ikon di dalam field */
    .fi-topbar .fi-global-search-field svg {
        width: 19px !important;
        height: 19px !important;
        flex-shrink: 0 !important;
        color: #64748b !important;
    }

    /* Tombol ikon/clear di dalam pencarian */
    .fi-topbar .fi-global-search-field button {
        color: #64748b !important;
        background: transparent !important;
        border: 0 !important;
        border-radius: 999px !important;
        box-shadow: none !important;
    }

    .fi-topbar .fi-global-search-field button:hover {
        color: #17366f !important;
        background: #eff6ff !important;
    }

    /* Shortcut keyboard */
    .fi-topbar .fi-global-search-field kbd {
        color: #52627a !important;
        background: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 6px !important;
        font-size: 0.68rem !important;
        box-shadow: none !important;
    }

    /* Panel hasil pencarian */
    .fi-global-search-results,
    .fi-global-search-results-ctn {
        color: #1e293b !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 13px !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16) !important;
    }

    /* Dark mode: pertahankan field putih agar kontras dengan topbar */
    .dark .fi-topbar .fi-global-search-field .fi-input-wrp {
        background: #ffffff !important;
        border-color: #dbe5f2 !important;
    }

    .dark .fi-topbar .fi-global-search-field input {
        color: #17366f !important;
        background: transparent !important;
    }

    .dark .fi-topbar .fi-global-search-field input::placeholder {
        color: #8795a9 !important;
    }

    /* Tablet */
    @media (max-width: 1024px) {
        .fi-topbar .fi-global-search-field {
            width: 250px !important;
            min-width: 210px !important;
            max-width: 250px !important;
        }
    }

    /* Mobile */
    @media (max-width: 640px) {
        .fi-topbar .fi-global-search-field {
            width: 180px !important;
            min-width: 150px !important;
            max-width: 180px !important;
        }

        .fi-topbar .fi-global-search-field .fi-input-wrp {
            min-height: 40px !important;
            padding: 0 10px !important;
        }

        .fi-topbar .fi-global-search-field input {
            min-height: 36px !important;
            font-size: 0.78rem !important;
        }
    }


    /* =========================================================
   PSR HEADER - BRAND IDENTITY
   ========================================================= */

    .psr-topbar-brand {
        min-width: 270px !important;
    }

    .psr-topbar-brand-icon {
        width: 40px;
        height: 40px;
        flex-shrink: 0;

        border-radius: 11px;
        background: rgba(168, 212, 91, 0.14);
        border: 1px solid rgba(168, 212, 91, 0.25);
    }

    .psr-topbar-brand-title {
        color: #ffffff !important;
        font-size: 1.05rem !important;
        font-weight: 750 !important;
    }

    .psr-topbar-brand-description {
        color: #dbeafe !important;
        font-size: 0.8rem !important;
    }

    @media (max-width: 1024px) {
        .psr-topbar-brand {
            min-width: auto !important;
        }
    }

    /* Dropdown Theme */

    /* =========================================================
   PSR - USER PROFILE DROPDOWN
   ========================================================= */

    /* Panel dropdown akun */
    .fi-dropdown-panel {
        min-width: 245px !important;
        padding: 7px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 14px !important;
        box-shadow: 0 14px 35px rgba(15, 23, 42, 0.17) !important;
    }

    /* Semua teks menu dropdown */
    .fi-dropdown-panel,
    .fi-dropdown-panel * {
        color: #334155;
    }

    /* Tombol dan tautan menu */
    .fi-dropdown-panel button,
    .fi-dropdown-panel a {
        color: #334155 !important;
        border-radius: 9px !important;
    }

    /* Ikon menu */
    .fi-dropdown-panel svg {
        color: #64748b !important;
    }

    /* Hover menu */
    .fi-dropdown-panel button:hover,
    .fi-dropdown-panel a:hover {
        color: #17366f !important;
        background: #eff6ff !important;
    }

    /* Bagian pemisah */
    .fi-dropdown-panel hr {
        border-color: #e2e8f0 !important;
    }

    /* Item logout */
    .fi-dropdown-panel [data-color="danger"] {
        color: #dc2626 !important;
    }

    /* Dark mode dropdown */
    .dark .fi-dropdown-panel {
        background: #172033 !important;
        border-color: #334155 !important;
    }

    .dark .fi-dropdown-panel,
    .dark .fi-dropdown-panel * {
        color: #e2e8f0;
    }

    .dark .fi-dropdown-panel button:hover,
    .dark .fi-dropdown-panel a:hover {
        background: #263750 !important;
        color: #ffffff !important;
    }

    .dark .fi-dropdown-panel svg {
        color: #cbd5e1 !important;
    }


    /* =========================================================
       PSR MONITORING - PROFILE PAGE
       Tampilan profil akun yang konsisten dengan identitas PSR
       ========================================================= */

    /* Latar halaman profil */
    body:has(.fi-profile-page),
    .fi-body:has(.fi-profile-page) {
        background:
            radial-gradient(circle at 12% 8%,
                rgba(219, 234, 254, 0.72),
                transparent 30%),
            linear-gradient(135deg, #f8fafc 0%, #eef4fb 55%, #f8fafc 100%) !important;
    }

    /* Kontainer halaman profil */
    .fi-profile-page {
        width: 100%;
        min-height: calc(100vh - 2rem);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 3.5rem 1.25rem 3rem !important;
    }

    .fi-profile-page .fi-page-content {
        width: 100%;
        max-width: 760px !important;
        margin-inline: auto !important;
    }

    /* Header halaman profil */
    .fi-profile-page .fi-header {
        max-width: 760px;
        margin: 0 auto 1.5rem !important;
        padding: 1.5rem 1.75rem !important;
        border: 1px solid rgba(255, 255, 255, 0.18) !important;
        border-radius: 18px !important;
        background:
            radial-gradient(circle at 92% 15%,
                rgba(232, 163, 35, 0.24),
                transparent 30%),
            linear-gradient(115deg, #102b59 0%, #173d7a 58%, #244fa0 100%) !important;
        box-shadow: 0 12px 28px rgba(16, 43, 89, 0.15) !important;
    }

    .fi-profile-page .fi-header-heading {
        color: #ffffff !important;
        font-size: 1.55rem !important;
        font-weight: 750 !important;
        letter-spacing: -0.035em;
    }

    .fi-profile-page .fi-header-subheading {
        color: #dbeafe !important;
    }

    /* Kartu formulir profil */
    .fi-profile-page .fi-section,
    .fi-profile-page .fi-sc-section {
        max-width: 680px;
        margin-inline: auto !important;
        overflow: hidden;
        border: 1px solid #dce5f0 !important;
        border-radius: 18px !important;
        background: rgba(255, 255, 255, 0.98) !important;
        box-shadow:
            0 12px 32px rgba(15, 35, 75, 0.07),
            0 2px 6px rgba(15, 35, 75, 0.03) !important;
    }

    .fi-profile-page .fi-section-header,
    .fi-profile-page .fi-sc-section-header {
        padding: 1.35rem 1.6rem !important;
        background: linear-gradient(110deg, #f8fafc, #eff5fc) !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .fi-profile-page .fi-section-header-heading,
    .fi-profile-page .fi-sc-section-header-heading {
        color: #17366f !important;
        font-size: 1.05rem !important;
        font-weight: 750 !important;
    }

    .fi-profile-page .fi-section-header-description,
    .fi-profile-page .fi-sc-section-header-description {
        color: #64748b !important;
        font-size: 0.84rem !important;
    }

    .fi-profile-page .fi-section-content,
    .fi-profile-page .fi-sc-section-content {
        padding: 1.6rem !important;
    }

    /* Label dan input pada profil */
    .fi-profile-page .fi-fo-field-wrp-label {
        color: #334155 !important;
        font-size: 0.86rem !important;
        font-weight: 650 !important;
    }

    .fi-profile-page .fi-input-wrp {
        min-height: 44px;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        background: #ffffff !important;
        box-shadow: none !important;
        transition: border-color 180ms ease, box-shadow 180ms ease;
    }

    .fi-profile-page .fi-input-wrp:focus-within {
        border-color: #d49a25 !important;
        box-shadow: 0 0 0 3px rgba(212, 154, 37, 0.15) !important;
    }

    .fi-profile-page .fi-input {
        color: #1e293b !important;
        font-size: 0.9rem !important;
    }

    .fi-profile-page .fi-input::placeholder {
        color: #94a3b8 !important;
    }

    /* Tombol simpan dan batal */
    .fi-profile-page .fi-ac {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.7rem !important;
        margin-top: 0.5rem;
    }

    .fi-profile-page .fi-ac .fi-btn {
        min-height: 42px;
        padding-inline: 1.15rem !important;
        border-radius: 10px !important;
        font-weight: 650 !important;
        transition: transform 160ms ease, box-shadow 160ms ease;
    }

    .fi-profile-page .fi-ac .fi-btn-primary {
        background: #d99a18 !important;
        color: #172554 !important;
        border-color: #d99a18 !important;
        box-shadow: 0 4px 10px rgba(217, 154, 24, 0.18) !important;
    }

    .fi-profile-page .fi-ac .fi-btn-primary:hover {
        background: #c8870d !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 14px rgba(217, 154, 24, 0.24) !important;
    }

    .fi-profile-page .fi-ac .fi-btn:not(.fi-btn-primary) {
        background: #ffffff !important;
        color: #334155 !important;
        border: 1px solid #dbe3ed !important;
    }

    .fi-profile-page .fi-ac .fi-btn:not(.fi-btn-primary):hover {
        background: #f1f5f9 !important;
    }

    /* Ikon tampilkan password */
    .fi-profile-page .fi-input-wrp button {
        color: #64748b !important;
    }

    /* Dark mode */
    .dark body:has(.fi-profile-page),
    .dark .fi-body:has(.fi-profile-page) {
        background:
            radial-gradient(circle at 12% 8%, rgba(30, 58, 138, 0.20), transparent 32%),
            linear-gradient(135deg, #0b1220 0%, #111c30 55%, #0f172a 100%) !important;
    }

    .dark .fi-profile-page .fi-section,
    .dark .fi-profile-page .fi-sc-section {
        background: #172033 !important;
        border-color: #334155 !important;
    }

    .dark .fi-profile-page .fi-section-header,
    .dark .fi-profile-page .fi-sc-section-header {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    .dark .fi-profile-page .fi-section-header-heading,
    .dark .fi-profile-page .fi-sc-section-header-heading {
        color: #f1f5f9 !important;
    }

    .dark .fi-profile-page .fi-section-header-description,
    .dark .fi-profile-page .fi-sc-section-header-description,
    .dark .fi-profile-page .fi-fo-field-wrp-label {
        color: #cbd5e1 !important;
    }

    .dark .fi-profile-page .fi-input-wrp {
        background: #0f172a !important;
        border-color: #475569 !important;
    }

    .dark .fi-profile-page .fi-input {
        color: #f1f5f9 !important;
    }

    .dark .fi-profile-page .fi-ac .fi-btn:not(.fi-btn-primary) {
        background: #1e293b !important;
        color: #e2e8f0 !important;
        border-color: #475569 !important;
    }

    /* Responsif */
    @media (max-width: 640px) {
        .fi-profile-page {
            min-height: auto;
            padding: 1.5rem 0.85rem 2rem !important;
        }

        .fi-profile-page .fi-header {
            padding: 1.2rem !important;
            margin-bottom: 1rem !important;
            border-radius: 14px !important;
        }

        .fi-profile-page .fi-section-content,
        .fi-profile-page .fi-sc-section-content {
            padding: 1.15rem !important;
        }

        .fi-profile-page .fi-section-header,
        .fi-profile-page .fi-sc-section-header {
            padding: 1.1rem 1.15rem !important;
        }

        .fi-profile-page .fi-ac .fi-btn {
            min-height: 40px;
        }
    }

    /* =========================================================
   PSR MONITORING - SETTINGS PAGE
   ========================================================= */

    .psr-settings {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    /* Header */
    .psr-settings-header {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 145px;
        padding: 28px 34px;
        border-radius: 18px;
        background:
            radial-gradient(circle at 85% 20%, rgba(232, 163, 35, .22), transparent 30%),
            linear-gradient(115deg, #102b59, #173d7a 60%, #244fa0);
        box-shadow: 0 10px 25px rgba(16, 43, 89, .14);
    }

    .psr-settings-header-content {
        display: flex;
        align-items: center;
        gap: 18px;
        position: relative;
        z-index: 1;
    }

    .psr-settings-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 15px;
        background: rgba(255, 255, 255, .12);
        color: #f5c45e;
    }

    .psr-settings-header h1 {
        color: #fff;
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -.035em;
    }

    .psr-settings-header p {
        margin-top: 6px;
        color: #dbeafe;
        font-size: .88rem;
    }

    .psr-settings-header-decoration {
        color: rgba(255, 255, 255, .10);
        transform: rotate(-12deg);
    }

    /* Layout */
    .psr-settings-layout {
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    /* Sidebar Settings */
    .psr-settings-sidebar,
    .psr-settings-content {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(15, 35, 75, .045);
    }

    .psr-settings-sidebar {
        padding: 20px 14px;
    }

    .psr-settings-account {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 7px 18px;
    }

    .psr-settings-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border: 3px solid #fff;
        border-radius: 50%;
        background: linear-gradient(135deg, #e8a323, #f7d47e);
        color: #17366f;
        font-size: 1rem;
        font-weight: 800;
        box-shadow: 0 3px 10px rgba(23, 54, 111, .15);
    }

    .psr-settings-account-info {
        min-width: 0;
    }

    .psr-settings-account-info h3 {
        overflow: hidden;
        color: #172554;
        font-size: .9rem;
        font-weight: 750;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .psr-settings-account-info p {
        overflow: hidden;
        margin-top: 3px;
        color: #64748b;
        font-size: .72rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .psr-settings-account-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 7px;
        color: #15803d;
        font-size: .7rem;
        font-weight: 650;
    }

    .psr-settings-account-status span {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #22c55e;
    }

    .psr-settings-divider {
        height: 1px;
        margin: 12px 0;
        background: #e9eef5;
    }

    .psr-settings-nav-heading {
        display: block;
        padding: 10px 11px 7px;
        color: #94a3b8;
        font-size: .67rem;
        font-weight: 800;
        letter-spacing: .08em;
    }

    .psr-settings-nav-item {
        display: flex;
        align-items: center;
        gap: 11px;
        width: 100%;
        padding: 11px;
        margin: 3px 0;
        border-radius: 10px;
        color: #64748b;
        text-align: left;
        transition: .18s ease;
    }

    .psr-settings-nav-item>svg {
        flex-shrink: 0;
    }

    .psr-settings-nav-item span {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 3px;
    }

    .psr-settings-nav-item strong {
        color: #334155;
        font-size: .83rem;
        font-weight: 700;
    }

    .psr-settings-nav-item small {
        color: #94a3b8;
        font-size: .7rem;
    }

    .psr-settings-nav-item:hover {
        background: #f1f5f9;
    }

    .psr-settings-nav-item.active {
        background: #fff5dc;
        color: #b77913;
        box-shadow: inset 3px 0 #e8a323;
    }

    .psr-settings-nav-item.active strong {
        color: #17366f;
    }

    .psr-settings-nav-arrow {
        width: 16px;
        height: 16px;
        color: #c58b19;
    }

    .psr-settings-sidebar-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 22px;
        padding: 13px 8px 3px;
        border-top: 1px solid #e9eef5;
        color: #94a3b8;
        font-size: .72rem;
        font-weight: 650;
    }

    /* Content */
    .psr-settings-content {
        min-width: 0;
        padding: 27px;
    }

    .psr-settings-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 23px;
    }

    .psr-settings-section-heading h2 {
        color: #172554;
        font-size: 1.15rem;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .psr-settings-section-heading p {
        margin-top: 5px;
        color: #64748b;
        font-size: .8rem;
    }

    .psr-settings-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #fff5dc;
        color: #bd831a;
    }

    /* Profile card */
    .psr-settings-profile-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 13px;
        background: #fff;
    }

    .psr-settings-profile-banner {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 21px 23px;
        border-bottom: 1px solid #e8edf4;
        background: linear-gradient(110deg, #f8fafc, #f0f5fb);
    }

    .psr-settings-avatar-large {
        width: 62px;
        height: 62px;
        font-size: 1.25rem;
    }

    .psr-settings-profile-banner h3 {
        color: #172554;
        font-size: 1rem;
        font-weight: 800;
    }

    .psr-settings-profile-banner p {
        margin-top: 3px;
        color: #64748b;
        font-size: .78rem;
    }

    .psr-settings-profile-banner span {
        display: inline-block;
        margin-top: 7px;
        color: #a36e12;
        font-size: .7rem;
        font-weight: 700;
    }

    /* Form */
    .psr-settings-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        padding: 24px;
    }

    .psr-settings-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .psr-settings-field.full {
        grid-column: 1 / -1;
    }

    .psr-settings-field label {
        color: #334155;
        font-size: .82rem;
        font-weight: 700;
    }

    .psr-settings-field label span {
        color: #dc2626;
    }

    .psr-settings-field input {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        color: #1e293b;
        font-size: .85rem;
        outline: none;
        transition: .18s ease;
    }

    .psr-settings-field input::placeholder {
        color: #94a3b8;
    }

    .psr-settings-field input:focus {
        border-color: #d49a25;
        box-shadow: 0 0 0 3px rgba(212, 154, 37, .13);
    }

    .psr-settings-field>small {
        color: #94a3b8;
        font-size: .72rem;
    }

    .psr-settings-error {
        color: #dc2626 !important;
        font-weight: 600;
    }

    .psr-settings-readonly {
        display: flex;
        align-items: center;
        gap: 9px;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        color: #334155;
        font-size: .84rem;
    }

    .psr-settings-readonly svg {
        color: #bd831a;
    }

    /* Form footer */
    .psr-settings-form-footer {
        display: flex;
        justify-content: flex-end;
        padding: 17px 23px;
        border-top: 1px solid #e8edf4;
        background: #fafcff;
    }

    .psr-settings-primary-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        padding: 0 19px;
        border: 1px solid #d99a18;
        border-radius: 9px;
        background: #e8a323;
        color: #17366f;
        font-size: .82rem;
        font-weight: 750;
        box-shadow: 0 4px 10px rgba(217, 154, 24, .15);
        transition: .18s ease;
    }

    .psr-settings-primary-button:hover {
        transform: translateY(-1px);
        background: #d99a18;
        box-shadow: 0 6px 14px rgba(217, 154, 24, .23);
    }

    .psr-settings-primary-button:disabled {
        cursor: not-allowed;
        opacity: .65;
    }

    /* Notice */
    .psr-settings-security-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
        padding: 16px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: #eff6ff;
        color: #1d4e89;
    }

    .psr-settings-security-notice>svg {
        flex-shrink: 0;
        color: #2563eb;
    }

    .psr-settings-security-notice strong {
        display: block;
        font-size: .82rem;
        font-weight: 750;
    }

    .psr-settings-security-notice p {
        margin-top: 4px;
        color: #526b89;
        font-size: .75rem;
        line-height: 1.6;
    }

    /* Appearance */
    .psr-settings-appearance-intro {
        padding: 22px 23px 8px;
    }

    .psr-settings-appearance-intro h3 {
        color: #172554;
        font-size: .95rem;
        font-weight: 750;
    }

    .psr-settings-appearance-intro p {
        margin-top: 5px;
        color: #64748b;
        font-size: .78rem;
    }

    .psr-settings-theme-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
        padding: 16px 23px 23px;
    }

    .psr-settings-theme-card {
        min-width: 0;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #fff;
    }

    .psr-settings-theme-info {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-top: 11px;
        color: #17366f;
    }

    .psr-settings-theme-info strong {
        font-size: .76rem;
    }

    .psr-settings-theme-card>small {
        display: block;
        margin-top: 5px;
        color: #94a3b8;
        font-size: .68rem;
    }

    .psr-theme-preview {
        display: flex;
        flex-direction: column;
        gap: 5px;
        height: 90px;
        padding: 10px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
    }

    .psr-theme-preview div {
        height: 9px;
        border-radius: 4px;
    }

    .psr-theme-preview div:first-child {
        width: 65%;
    }

    .psr-theme-preview div:nth-child(2) {
        width: 90%;
    }

    .psr-theme-preview div:nth-child(3) {
        width: 75%;
    }

    .psr-theme-preview.theme-light {
        background: #f8fafc;
    }

    .psr-theme-preview.theme-light div {
        background: #cbd5e1;
    }

    .psr-theme-preview.theme-light div:first-child {
        background: #17366f;
    }

    .psr-theme-preview.theme-dark {
        background: #172033;
        border-color: #334155;
    }

    .psr-theme-preview.theme-dark div {
        background: #475569;
    }

    .psr-theme-preview.theme-dark div:first-child {
        background: #e8a323;
    }

    .psr-theme-preview.theme-system {
        background: linear-gradient(90deg, #f8fafc 50%, #172033 50%);
    }

    .psr-theme-preview.theme-system div {
        background: linear-gradient(90deg, #cbd5e1 50%, #475569 50%);
    }

    /* Dark mode */
    .dark .psr-settings-sidebar,
    .dark .psr-settings-content,
    .dark .psr-settings-profile-card,
    .dark .psr-settings-theme-card {
        background: #172033;
        border-color: #334155;
    }

    .dark .psr-settings-account-info h3,
    .dark .psr-settings-section-heading h2,
    .dark .psr-settings-profile-banner h3,
    .dark .psr-settings-appearance-intro h3 {
        color: #f1f5f9;
    }

    .dark .psr-settings-nav-item strong,
    .dark .psr-settings-field label {
        color: #e2e8f0;
    }

    .dark .psr-settings-nav-item:hover {
        background: #263750;
    }

    .dark .psr-settings-nav-item.active {
        background: #3a321e;
    }

    .dark .psr-settings-profile-banner,
    .dark .psr-settings-form-footer {
        background: #1e293b;
        border-color: #334155;
    }

    .dark .psr-settings-field input {
        background: #0f172a;
        border-color: #475569;
        color: #f1f5f9;
    }

    .dark .psr-settings-readonly {
        background: #1e293b;
        border-color: #475569;
        color: #e2e8f0;
    }

    .dark .psr-settings-security-notice {
        background: #172b49;
        border-color: #294c78;
    }

    .dark .psr-settings-security-notice p {
        color: #bfdbfe;
    }

    .dark .psr-settings-theme-card {
        background: #172033;
    }

    .dark .psr-settings-theme-info {
        color: #e2e8f0;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .psr-settings-layout {
            grid-template-columns: 1fr;
        }

        .psr-settings-sidebar {
            padding: 14px;
        }

        .psr-settings-account {
            padding-bottom: 12px;
        }

        .psr-settings-sidebar-footer {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .psr-settings-header {
            min-height: 120px;
            padding: 20px;
            border-radius: 14px;
        }

        .psr-settings-header h1 {
            font-size: 1.3rem;
        }

        .psr-settings-header p {
            font-size: .76rem;
        }

        .psr-settings-header-icon {
            width: 45px;
            height: 45px;
        }

        .psr-settings-header-decoration {
            display: none;
        }

        .psr-settings-content {
            padding: 17px;
        }

        .psr-settings-form-grid {
            grid-template-columns: 1fr;
            padding: 17px;
            gap: 16px;
        }

        .psr-settings-theme-grid {
            grid-template-columns: 1fr;
            padding: 12px 17px 17px;
        }

        .psr-settings-form-footer {
            padding: 14px 17px;
        }

        .psr-settings-primary-button {
            width: 100%;
        }
    }


    /* =========================================================
   PSR MONITORING - SETTINGS TYPOGRAPHY
   Menyamakan font dengan sidebar dan menu Filament
   ========================================================= */

    /* Gunakan font utama aplikasi */
    .psr-settings,
    .psr-settings button,
    .psr-settings input,
    .psr-settings p,
    .psr-settings h1,
    .psr-settings h2,
    .psr-settings h3,
    .psr-settings label,
    .psr-settings span,
    .psr-settings small {
        font-family: inherit !important;
    }

    /* Header pengaturan */
    .psr-settings-header h1 {
        font-size: 1.5rem !important;
        line-height: 1.35 !important;
        font-weight: 700 !important;
        letter-spacing: -0.025em !important;
    }

    .psr-settings-header p {
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        font-weight: 400 !important;
    }

    /* Nama pengguna di sidebar Settings */
    .psr-settings-account-info h3 {
        font-size: 0.875rem !important;
        line-height: 1.4 !important;
        font-weight: 650 !important;
    }

    .psr-settings-account-info p {
        font-size: 0.75rem !important;
        line-height: 1.4 !important;
    }

    /* Judul kategori sidebar */
    .psr-settings-nav-heading {
        font-size: 0.6875rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.055em !important;
    }

    /* Menu navigasi Settings */
    .psr-settings-nav-item strong {
        font-size: 0.875rem !important;
        line-height: 1.4 !important;
        font-weight: 600 !important;
    }

    .psr-settings-nav-item small {
        font-size: 0.75rem !important;
        line-height: 1.4 !important;
        font-weight: 400 !important;
    }

    /* Judul konten */
    .psr-settings-section-heading h2 {
        font-size: 1.125rem !important;
        line-height: 1.4 !important;
        font-weight: 700 !important;
        letter-spacing: -0.02em !important;
    }

    .psr-settings-section-heading p {
        font-size: 0.8125rem !important;
        line-height: 1.5 !important;
        font-weight: 400 !important;
    }

    /* Nama dan informasi profil */
    .psr-settings-profile-banner h3 {
        font-size: 0.9375rem !important;
        font-weight: 650 !important;
    }

    .psr-settings-profile-banner p {
        font-size: 0.8125rem !important;
    }

    .psr-settings-profile-banner span {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
    }

    /* Label formulir */
    .psr-settings-field label {
        font-size: 0.8125rem !important;
        line-height: 1.5 !important;
        font-weight: 600 !important;
    }

    /* Input formulir */
    .psr-settings-field input {
        font-size: 0.875rem !important;
        line-height: 1.5 !important;
        font-weight: 400 !important;
    }

    /* Petunjuk dan pesan validasi */
    .psr-settings-field>small,
    .psr-settings-field .psr-settings-error {
        font-size: 0.75rem !important;
        line-height: 1.5 !important;
    }

    /* Tombol */
    .psr-settings-primary-button {
        font-size: 0.8125rem !important;
        line-height: 1.4 !important;
        font-weight: 600 !important;
    }

    /* Notifikasi informasi */
    .psr-settings-security-notice strong {
        font-size: 0.8125rem !important;
        font-weight: 650 !important;
    }

    .psr-settings-security-notice p {
        font-size: 0.8125rem !important;
        line-height: 1.6 !important;
    }

    /* Kartu tema */
    .psr-settings-appearance-intro h3 {
        font-size: 0.9375rem !important;
        font-weight: 650 !important;
    }

    .psr-settings-appearance-intro p {
        font-size: 0.8125rem !important;
    }

    .psr-settings-theme-info strong {
        font-size: 0.8125rem !important;
        font-weight: 600 !important;
    }

    .psr-settings-theme-card>small {
        font-size: 0.75rem !important;
    }

    /* Footer sidebar */
    .psr-settings-sidebar-footer {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
    }

    /* Dark mode tetap konsisten */
    .dark .psr-settings {
        color: #e2e8f0;
    }

    /* Tampilan mobile */
    @media (max-width: 640px) {
        .psr-settings-header h1 {
            font-size: 1.25rem !important;
        }

        .psr-settings-section-heading h2 {
            font-size: 1rem !important;
        }

        .psr-settings-nav-item strong {
            font-size: 0.8125rem !important;
        }
    }
</style>
