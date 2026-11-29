<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8fafc">
    <title>RuangData — Kelola data lebih mudah</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #172033;
            --muted: #64748b;
            --line: #e8edf4;
            --blue: #4263eb;
            --blue-dark: #3451cf;
            --mint: #d9f6ec;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: #f8fafc;
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button, a { -webkit-tap-highlight-color: transparent; }
        .page-shell { overflow: hidden; }
        .container { width: min(1120px, calc(100% - 48px)); margin: 0 auto; }
        .site-header { padding: 24px 0; }
        .nav { display: flex; align-items: center; justify-content: space-between; }
        .brand { display: inline-flex; align-items: center; gap: 11px; font-size: 19px; font-weight: 750; letter-spacing: -.6px; }
        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 12px;
            background: var(--blue);
            color: #fff;
            box-shadow: 0 7px 16px #4263eb35;
        }
        .nav-links { display: flex; align-items: center; gap: 34px; color: var(--muted); font-size: 14px; font-weight: 550; }
        .nav-links a:not(.nav-login):hover, .text-link:hover { color: var(--blue); }
        .nav-links form { margin: 0; }
        .nav-login {
            padding: 11px 18px;
            border: 1px solid #dce3ed;
            border-radius: 10px;
            color: var(--ink);
            background: transparent;
            font: inherit;
            transition: border-color .2s, background .2s;
            cursor: pointer;
        }
        .nav-login:hover { border-color: var(--blue); background: #f1f4ff; }
        .nav-register {
            padding: 11px 18px;
            border: 1px solid var(--blue);
            border-radius: 10px;
            background: var(--blue);
            color: #fff;
            font: inherit;
            font-weight: 650;
            box-shadow: 0 6px 15px #4263eb25;
            transition: transform .2s, background .2s;
        }
        .nav-register:hover { transform: translateY(-1px); background: var(--blue-dark); }
        .hero { position: relative; padding: 70px 0 104px; }
        .hero::before {
            position: absolute;
            z-index: -1;
            top: -34px;
            right: -200px;
            width: 690px;
            height: 690px;
            border: 1px solid #e8edf8;
            border-radius: 50%;
            content: "";
        }
        .hero::after {
            position: absolute;
            z-index: -1;
            top: 65px;
            right: -112px;
            width: 510px;
            height: 510px;
            border: 1px solid #edf1f8;
            border-radius: 50%;
            content: "";
        }
        .hero-grid { display: grid; grid-template-columns: .94fr 1.06fr; align-items: center; gap: 56px; }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            border: 1px solid #e7ecf5;
            border-radius: 999px;
            background: #fff;
            color: #52617b;
            font-size: 12px;
            font-weight: 650;
            letter-spacing: .15px;
        }
        .eyebrow-dot { width: 7px; height: 7px; border-radius: 50%; background: #32b787; box-shadow: 0 0 0 4px #32b7871c; }
        h1 { max-width: 520px; margin: 22px 0 18px; font-size: clamp(42px, 5vw, 61px); line-height: 1.08; letter-spacing: -3.1px; }
        h1 span { color: var(--blue); }
        .hero-copy { max-width: 470px; color: var(--muted); font-size: 17px; line-height: 1.75; }
        .hero-actions { display: flex; align-items: center; gap: 22px; margin-top: 31px; }
        .button-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 20px;
            border-radius: 11px;
            background: var(--blue);
            color: #fff;
            font-size: 14px;
            font-weight: 650;
            box-shadow: 0 8px 18px #4263eb35;
            transition: transform .2s, background .2s, box-shadow .2s;
        }
        .button-primary:hover { transform: translateY(-2px); background: var(--blue-dark); box-shadow: 0 12px 23px #4263eb42; }
        .text-link { color: #475569; font-size: 14px; font-weight: 650; transition: color .2s; }
        .trust-note { display: flex; align-items: center; gap: 9px; margin-top: 29px; color: #8995a8; font-size: 12px; }
        .trust-note svg { color: #31a77e; }

        .dashboard-wrap { position: relative; padding: 22px 5px 16px 18px; }
        .dashboard-wrap::before {
            position: absolute;
            z-index: -1;
            inset: 45px -18px 0 58px;
            border-radius: 30px;
            background: #e9edff;
            content: "";
            transform: rotate(4deg);
        }
        .dashboard {
            overflow: hidden;
            border: 1px solid #e6eaf1;
            border-radius: 19px;
            background: #fff;
            box-shadow: 0 26px 70px #28375c17, 0 4px 12px #28375c08;
            transform: rotate(-2deg);
        }
        .dash-top { display: flex; align-items: center; justify-content: space-between; padding: 17px 19px; border-bottom: 1px solid #eff2f6; }
        .dash-title { display: flex; align-items: center; gap: 9px; font-size: 12px; font-weight: 700; }
        .dash-logo { display: grid; width: 25px; height: 25px; place-items: center; border-radius: 8px; background: #edf1ff; color: var(--blue); }
        .dash-dots { display: flex; gap: 4px; }
        .dash-dots i { width: 5px; height: 5px; border-radius: 50%; background: #cbd3df; }
        .dash-body { padding: 20px; }
        .dash-heading { display: flex; align-items: end; justify-content: space-between; margin-bottom: 16px; }
        .dash-heading strong { display: block; font-size: 15px; letter-spacing: -.35px; }
        .dash-heading span { display: block; margin-top: 4px; color: #97a1b1; font-size: 9px; }
        .dash-add { padding: 7px 10px; border-radius: 7px; background: var(--blue); color: #fff; font-size: 9px; font-weight: 650; }
        .dash-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 9px; margin-bottom: 17px; }
        .stat { padding: 12px; border: 1px solid #edf0f5; border-radius: 10px; }
        .stat span { display: block; color: #8b96a8; font-size: 8px; }
        .stat strong { display: block; margin-top: 6px; font-size: 17px; letter-spacing: -.5px; }
        .stat small { color: #26a778; font-size: 8px; }
        .table-head, .table-row { display: grid; grid-template-columns: 1.7fr 1fr .8fr; align-items: center; gap: 8px; }
        .table-head { padding: 9px 10px; border-radius: 7px 7px 0 0; background: #f7f8fb; color: #98a2b1; font-size: 8px; }
        .table-row { min-height: 39px; padding: 0 10px; border-bottom: 1px solid #f0f2f6; font-size: 9px; }
        .person { display: flex; align-items: center; gap: 7px; color: #465166; font-weight: 600; }
        .avatar { display: grid; width: 22px; height: 22px; place-items: center; border-radius: 7px; background: #e8f4ff; color: #4482c6; font-size: 8px; font-weight: 700; }
        .avatar.pink { background: #fff0ef; color: #d27872; }
        .avatar.gold { background: #fff4dc; color: #b98c30; }
        .table-row > span:nth-child(2) { color: #7f8a9b; }
        .status { justify-self: start; padding: 4px 7px; border-radius: 999px; background: #eaf8f1; color: #299467; font-size: 8px; }
        .status.pending { background: #fff5e3; color: #ba8732; }
        .float-card {
            position: absolute;
            right: -18px;
            bottom: 34px;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 15px;
            border: 1px solid #edf0f5;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 35px #28375c19;
            transform: rotate(2deg);
        }
        .float-icon { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 10px; background: var(--mint); color: #2e9b77; }
        .float-card strong { display: block; font-size: 10px; }
        .float-card span { display: block; margin-top: 3px; color: #8995a8; font-size: 8px; }

        .features { padding: 68px 0 77px; border-top: 1px solid #edf0f5; background: #fff; }
        .section-heading { max-width: 550px; margin: 0 auto 37px; text-align: center; }
        .section-heading p { color: var(--blue); font-size: 11px; font-weight: 750; letter-spacing: 1.2px; text-transform: uppercase; }
        .section-heading h2 { margin: 11px 0 9px; font-size: 30px; letter-spacing: -1.2px; }
        .section-heading span { color: var(--muted); font-size: 14px; line-height: 1.7; }
        .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .feature-card { padding: 23px; border: 1px solid #edf0f5; border-radius: 14px; background: #fff; }
        .feature-icon { display: grid; width: 40px; height: 40px; place-items: center; border-radius: 12px; background: #edf1ff; color: var(--blue); }
        .feature-card:nth-child(2) .feature-icon { background: #e8f8f2; color: #299b76; }
        .feature-card:nth-child(3) .feature-icon { background: #fff4e5; color: #c58a2a; }
        .feature-card h3 { margin: 17px 0 7px; font-size: 15px; letter-spacing: -.2px; }
        .feature-card p { margin: 0; color: var(--muted); font-size: 12px; line-height: 1.7; }
        .site-footer { padding: 22px 0; border-top: 1px solid #edf0f5; background: #fff; }
        .footer-inner { display: flex; align-items: center; justify-content: space-between; color: #8995a8; font-size: 11px; }
        .footer-brand { color: #536078; font-weight: 700; }

        a:focus-visible { outline: 3px solid #91a5ff; outline-offset: 3px; }
        @media (max-width: 900px) {
            .hero { padding: 55px 0 80px; }
            .hero-grid { grid-template-columns: 1fr; gap: 30px; }
            .hero-copy { max-width: 560px; }
            .dashboard-wrap { width: min(620px, 100%); margin: 0 auto; }
            .hero::before { top: 450px; right: -300px; }
            .hero::after { top: 500px; right: -230px; }
        }
        @media (max-width: 600px) {
            .container { width: min(100% - 36px, 460px); }
            .site-header { padding: 17px 0; }
            .brand { font-size: 17px; }
            .brand-mark { width: 34px; height: 34px; }
            .nav-links { gap: 14px; }
            .nav-links > a:not(.nav-login):not(.nav-register) { display: none; }
            .nav-login { padding: 9px 13px; font-size: 13px; }
            .nav-register { padding: 9px 13px; font-size: 13px; }
            .hero { padding: 45px 0 62px; }
            h1 { margin-top: 19px; font-size: clamp(39px, 11vw, 52px); letter-spacing: -2.4px; }
            .hero-copy { font-size: 15px; }
            .hero-actions { align-items: flex-start; flex-direction: column; gap: 16px; }
            .button-primary { padding: 14px 17px; }
            .dashboard-wrap { padding: 18px 5px 26px 7px; }
            .dashboard { border-radius: 14px; }
            .dash-body { padding: 13px; }
            .dash-top { padding: 13px; }
            .stat { padding: 9px; }
            .stat strong { font-size: 15px; }
            .float-card { right: -3px; bottom: 9px; }
            .features { padding: 55px 0; }
            .section-heading h2 { font-size: 26px; }
            .feature-grid { grid-template-columns: 1fr; gap: 12px; }
            .feature-card { padding: 19px; }
            .footer-inner { align-items: flex-start; flex-direction: column; gap: 8px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
<div class="page-shell">
    <header class="site-header">
        <nav class="container nav" aria-label="Navigasi utama">
            <a class="brand" href="{{ url('/') }}" aria-label="RuangData, beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                        <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Z" stroke="currentColor" stroke-width="1.7"/>
                        <path d="M8 8h8M8 12h8M8 16h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                RuangData
            </a>
            <div class="nav-links">
                <a href="#fitur">Fitur</a>
                <a href="#tentang">Tentang</a>
                @auth
                    <a class="nav-login" href="{{ route('data.index') }}">Data Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="nav-login" type="submit">Keluar</button>
                    </form>
                @else
                    <a class="nav-login" href="{{ route('login') }}">Masuk</a>
                    <a class="nav-register" href="{{ route('register') }}">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="container hero" id="tentang">
            <div class="hero-grid">
                <div>
                    <div class="eyebrow"><span class="eyebrow-dot"></span> Cara lebih praktis mengelola data</div>
                    <h1>Semua data rapi, kerja jadi <span>lebih berarti.</span></h1>
                    <p class="hero-copy">Kelola informasi dalam satu tempat yang sederhana. Tambah, temukan, dan perbarui data tanpa proses yang berbelit.</p>
                    <div class="hero-actions">
                        <a class="button-primary" href="{{ auth()->check() ? route('data.index') : route('register') }}">
                            {{ auth()->check() ? 'Kelola data' : 'Mulai sekarang' }}
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12h14m-6-6 6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a class="text-link" href="{{ auth()->check() ? '#fitur' : route('login') }}">
                            {{ auth()->check() ? 'Kenali fitur kami' : 'Saya sudah punya akun' }}
                        </a>
                    </div>
                    <div class="trust-note">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Antarmuka sederhana, fokus pada pekerjaan Anda
                    </div>
                </div>

                <div class="dashboard-wrap" aria-label="Pratinjau dashboard pengelolaan data">
                    <div class="dashboard">
                        <div class="dash-top">
                            <div class="dash-title">
                                <span class="dash-logo">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Z" stroke="currentColor" stroke-width="2"/>
                                        <path d="M8 8h8M8 12h8M8 16h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                Ringkasan data
                            </div>
                            <div class="dash-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                        </div>
                        <div class="dash-body">
                            <div class="dash-heading">
                                <div><strong>Selamat datang kembali!</strong><span>Berikut ringkasan data Anda hari ini.</span></div>
                                <span class="dash-add">+ Tambah data</span>
                            </div>
                            <div class="dash-stats">
                                <div class="stat"><span>Total data</span><strong>1.284</strong><small>↗ 12% bulan ini</small></div>
                                <div class="stat"><span>Data aktif</span><strong>1.190</strong><small>↗ 8% bulan ini</small></div>
                                <div class="stat"><span>Perlu ditinjau</span><strong>24</strong><small style="color:#ba8732">Perlu perhatian</small></div>
                            </div>
                            <div class="table-head"><span>Nama</span><span>Kategori</span><span>Status</span></div>
                            <div class="table-row"><span class="person"><i class="avatar">AR</i> Arsip proyek</span><span>Dokumen</span><span class="status">Aktif</span></div>
                            <div class="table-row"><span class="person"><i class="avatar pink">DT</i> Data pelanggan</span><span>Pelanggan</span><span class="status">Aktif</span></div>
                            <div class="table-row"><span class="person"><i class="avatar gold">LP</i> Laporan bulanan</span><span>Laporan</span><span class="status pending">Ditinjau</span></div>
                        </div>
                    </div>
                    <div class="float-card">
                        <span class="float-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span><strong>Data tersimpan</strong><span>Semua perubahan tercatat</span></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="features" id="fitur">
            <div class="container">
                <div class="section-heading">
                    <p>Lebih teratur setiap hari</p>
                    <h2>Fokus pada hal yang penting</h2>
                    <span>Peralatan sederhana untuk membantu pengelolaan data terasa lebih mudah dan terarah.</span>
                </div>
                <div class="feature-grid">
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Z" stroke="currentColor" stroke-width="1.7"/><path d="M8 8h8M8 12h8M8 16h4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <h3>Data terorganisir</h3>
                        <p>Simpan informasi dengan rapi agar lebih mudah dikelola dan ditemukan kembali.</p>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 3v18m9-9H3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6"/></svg>
                        </span>
                        <h3>Kelola dengan mudah</h3>
                        <p>Tambahkan, perbarui, dan hapus data lewat alur yang jelas dan praktis.</p>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M4 19V5m0 14h16M8 15l3-4 3 2 5-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 7h3v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>Informasi lebih jelas</h3>
                        <p>Lihat gambaran data secara ringkas untuk membantu menentukan langkah berikutnya.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <span class="footer-brand">RuangData</span>
            <span>&copy; {{ date('Y') }} RuangData. Kelola data dengan lebih baik.</span>
        </div>
    </footer>
</div>
</body>
</html>
