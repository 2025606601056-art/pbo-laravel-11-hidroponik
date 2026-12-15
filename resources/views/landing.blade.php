<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HANJANI — Sistem Manajemen Hidroponik & Greenhouse</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top right, #1b4d3e 0%, #0b1915 55%, #060e0b 100%);
            color: #eefaf4;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 6%;
            border-bottom: 1px solid rgba(134, 239, 172, 0.16);
        }
        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 11px 22px;
            border-radius: 10px;
            font-weight: 600;
            transition: transform 0.15s ease, background 0.15s ease;
        }
        .btn-primary {
            background: #22c55e;
            color: #052e16;
        }
        .btn-primary:hover { background: #4ade80; transform: translateY(-1px); }
        .btn-outline {
            border: 1px solid rgba(134, 239, 172, 0.45);
            color: #dcfce7;
        }
        .btn-outline:hover { background: rgba(34, 197, 94, 0.14); }
        .hero {
            flex: 1;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 40px;
            align-items: center;
            padding: 48px 6%;
        }
        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
            padding: 14px 22px;
            border-radius: 18px;
            background: rgba(16, 44, 35, 0.75);
            border: 1px solid rgba(74, 222, 128, 0.35);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
        }
        .big-h {
            font-size: clamp(4.2rem, 8vw, 6.2rem);
            font-weight: 900;
            line-height: 0.85;
            color: #4ade80;
            text-shadow: 0 0 28px rgba(74, 222, 128, 0.35);
            user-select: none;
        }
        .stack-words {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 8px;
        }
        .stack-top,
        .stack-bottom {
            font-size: clamp(1rem, 2.2vw, 1.45rem);
            font-weight: 800;
            letter-spacing: 0.22em;
            line-height: 1.1;
            color: #f0fdf4;
        }
        .stack-divider {
            height: 2px;
            width: 100%;
            background: linear-gradient(90deg, #4ade80, rgba(74, 222, 128, 0.1));
        }
        h1 {
            font-size: clamp(1.9rem, 3.5vw, 2.85rem);
            line-height: 1.18;
            margin-bottom: 16px;
        }
        .lead {
            color: #bbf7d0;
            line-height: 1.65;
            margin-bottom: 28px;
            max-width: 600px;
        }
        .actions { display: flex; flex-wrap: wrap; gap: 14px; }
        .panel {
            background: rgba(13, 34, 28, 0.85);
            border: 1px solid rgba(134, 239, 172, 0.22);
            border-radius: 20px;
            padding: 26px;
        }
        .panel h2 { font-size: 1.15rem; margin-bottom: 14px; color: #86efac; }
        .feature-list { list-style: none; display: grid; gap: 12px; }
        .feature-list li {
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.03);
            border-left: 3px solid #22c55e;
            font-size: 0.94rem;
            color: #dcfce7;
        }
        .meta-footer {
            padding: 18px 6%;
            border-top: 1px solid rgba(134, 239, 172, 0.14);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
            font-size: 0.88rem;
            color: #86efac;
        }
        @media (max-width: 860px) {
            .hero { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div style="font-weight:700; letter-spacing:0.08em; color:#86efac;">HANJANI HYDROPONICS</div>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Masuk Sistem</a>
            @endauth
        </div>
    </header>

    <main class="hero">
        <div>
            <div class="brand-lockup" aria-label="HANJANI Hydroponics">
                <span class="big-h">H</span>
                <div class="stack-words">
                    <span class="stack-top">YDROPONICS</span>
                    <span class="stack-divider"></span>
                    <span class="stack-bottom">ANJANI</span>
                </div>
            </div>

            <h1>Sistem Manajemen Hidroponik &amp; Greenhouse Cerdas</h1>
            <p class="lead">
                Kelola instalasi NFT &amp; Dutch Bucket, jadwal semai dan panen, dosis nutrisi AB Mix otomatis,
                serta pemantauan sensor pH/PPM dalam satu platform terstruktur berbasis konsep PBO.
            </p>
            <div class="actions">
                <a href="{{ route('login') }}" class="btn btn-primary">Mulai Kelola Greenhouse</a>
                <a href="#fitur" class="btn btn-outline">Lihat Fitur Utama</a>
            </div>
        </div>

        <aside id="fitur" class="panel">
            <h2>Sorotan Sistem Hidroponik</h2>
            <ul class="feature-list">
                <li><strong>Instalasi NFT &amp; Dutch Bucket:</strong> Kalkulasi dosis nutrisi AB Mix &amp; estimasi hasil harian otomatis.</li>
                <li><strong>Kontrol Sensor pH &amp; PPM:</strong> Deteksi otomatis kondisi optimal atau perlu koreksi nutrisi.</li>
                <li><strong>Jadwal Semai &amp; Panen:</strong> Pantau fase tumbuh tanaman hingga pencatatan hasil panen.</li>
                <li><strong>Arsitektur PBO &amp; Laporan:</strong> Domain terstruktur, validasi bisnis, pencarian/filter, dan rekap laporan.</li>
            </ul>
        </aside>
    </main>

    <footer class="meta-footer">
        <span>Hanjani Mufaidah — NPM 2025606601056</span>
        <span>Fakultas Ilmu Komputer • Sistem Teknologi dan Informasi</span>
    </footer>
</body>
</html>