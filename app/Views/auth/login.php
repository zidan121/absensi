<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= esc($title ?? 'Masuk — NEURO ABSENSI') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}body{min-height:100vh;margin:0;font-family:'Plus Jakarta Sans',sans-serif;background:#f3f7fd;color:#17243b}
        .login-shell{min-height:100vh;display:grid;grid-template-columns:1.05fr .95fr}
        .visual-panel{background:linear-gradient(145deg,#10264b,#1b4a83);color:#fff;padding:clamp(35px,7vw,100px);display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden}
        .visual-panel:before,.visual-panel:after{content:'';position:absolute;border:1px solid rgba(255,255,255,.09);border-radius:50%;width:440px;height:440px;right:-140px;top:12%}
        .visual-panel:after{width:300px;height:300px;right:-70px;top:22%}
        .brand{font-weight:800;letter-spacing:.05em;font-size:19px;position:relative;z-index:1}.brand i{font-size:25px;margin-right:10px;color:#93c5fd}
        .visual-copy{position:relative;z-index:1;max-width:530px}.visual-copy .eyebrow{font-size:11px;letter-spacing:.16em;color:#9ec5fa;font-weight:800}.visual-copy h1{font-size:clamp(30px,4vw,48px);font-weight:800;line-height:1.16;margin:18px 0}.visual-copy p{color:#c9d9ee;font-size:14px;line-height:1.9;max-width:450px}
        .visual-foot{position:relative;z-index:1;color:#9fb6d5;font-size:11px}
        .form-panel{display:flex;align-items:center;justify-content:center;padding:35px 24px}.login-card{width:100%;max-width:420px;background:#fff;border:1px solid #e5ecf5;border-radius:22px;padding:clamp(25px,4vw,42px);box-shadow:0 18px 55px rgba(24,48,84,.08)}
        .login-icon{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;background:#eaf2ff;color:#2563eb;font-size:25px;margin-bottom:25px}
        h2{font-size:25px;font-weight:800;color:#10264b;letter-spacing:-.04em}.sub{font-size:12px;color:#718096;line-height:1.7;margin-bottom:27px}
        .form-label{font-size:11px;font-weight:700;color:#42536b;margin-bottom:8px}.form-control{height:46px;border:1px solid #dce5f0;border-radius:10px;font-size:12px;padding:10px 13px}.form-control:focus{border-color:#8bb5fa;box-shadow:0 0 0 3px rgba(37,99,235,.1)}
        .btn-primary{height:46px;border-radius:10px;background:#2563eb;border-color:#2563eb;font-size:12px;font-weight:700;box-shadow:0 7px 16px rgba(37,99,235,.18)}.btn-primary:hover{background:#1d4ed8;border-color:#1d4ed8}
        .alert{border:0;border-radius:10px;font-size:12px}
        /* 3D login experience */
        .visual-panel{isolation:isolate;background:radial-gradient(circle at 78% 42%,rgba(64,139,255,.25),transparent 28%),linear-gradient(145deg,#0b1c39 0%,#143663 54%,#1c4b82 100%)}
        .visual-panel:before{width:520px;height:520px;right:-190px;top:8%;border-color:rgba(151,194,255,.13);box-shadow:0 0 70px rgba(59,130,246,.08),inset 0 0 70px rgba(59,130,246,.06)}
        .visual-panel:after{width:370px;height:370px;right:-115px;top:17%;border-color:rgba(151,194,255,.16)}
        .hero-3d{position:absolute;z-index:0;right:5%;top:24%;width:min(37vw,390px);height:390px;display:grid;place-items:center;perspective:900px;pointer-events:none}
        .hero-orbit{position:absolute;width:92%;height:42%;border:1px solid rgba(147,197,253,.35);border-radius:50%;transform:rotateX(67deg) rotateZ(-24deg);box-shadow:0 0 22px rgba(96,165,250,.12);animation:orbitFloat 8s ease-in-out infinite}
        .hero-orbit.orbit-two{width:75%;height:34%;transform:rotateX(67deg) rotateZ(48deg);border-color:rgba(191,219,254,.22);animation-delay:-3s}
        .hero-orb{position:relative;width:210px;height:210px;border-radius:50%;display:grid;place-items:center;color:#eaf4ff;font-size:82px;background:radial-gradient(circle at 32% 23%,#a9d5ff 0%,#4b94ed 13%,#1c5db5 43%,#123b78 72%,#09234c 100%);border:1px solid rgba(210,233,255,.8);box-shadow:inset -18px -22px 35px rgba(3,20,52,.55),inset 12px 12px 25px rgba(255,255,255,.38),0 18px 0 #092954,0 28px 35px rgba(0,0,0,.35),0 0 65px rgba(67,145,255,.3);transform:rotateY(-18deg) rotateX(12deg);animation:orbHover 5s ease-in-out infinite}
        .hero-orb:before{content:'';position:absolute;inset:13px;border-radius:50%;border:1px solid rgba(255,255,255,.32);box-shadow:inset 0 0 20px rgba(255,255,255,.12)}
        .hero-orb i{position:relative;z-index:1;filter:drop-shadow(0 5px 4px rgba(4,24,55,.55));text-shadow:0 2px 0 rgba(255,255,255,.25)}
        .hero-glass{position:absolute;right:3%;bottom:11%;width:142px;padding:13px 15px;border-radius:16px;border:1px solid rgba(219,238,255,.45);background:linear-gradient(145deg,rgba(255,255,255,.24),rgba(255,255,255,.07));backdrop-filter:blur(12px);box-shadow:inset 0 1px 0 rgba(255,255,255,.38),0 12px 28px rgba(0,0,0,.22);color:#fff;transform:rotateY(-16deg) rotateX(8deg);animation:cardHover 6s ease-in-out infinite}
        .hero-glass strong{display:block;font-size:11px;letter-spacing:.03em}.hero-glass span{display:block;font-size:9px;color:#c7defa;margin-top:4px}
        .hero-glass i{font-size:17px;color:#9dd1ff;margin-right:6px;vertical-align:middle}
        .visual-copy{max-width:560px;text-shadow:0 2px 12px rgba(0,0,0,.12)}
        .login-card{border:1px solid rgba(255,255,255,.95);background:linear-gradient(145deg,#fff 0%,#f7faff 100%);box-shadow:inset 0 1px 0 #fff,0 8px 0 #e1eaf7,0 24px 55px rgba(25,55,96,.14);transform:perspective(1100px) rotateY(-2deg);transition:transform .25s ease,box-shadow .25s ease}
        .login-card:hover{transform:perspective(1100px) rotateY(0) translateY(-3px);box-shadow:inset 0 1px 0 #fff,0 9px 0 #dce7f5,0 30px 65px rgba(25,55,96,.18)}
        .login-icon{background:linear-gradient(145deg,#fff,#dceaff);border:1px solid #d4e4fb;box-shadow:inset 0 2px 4px #fff,0 4px 0 #c8dbf6,0 9px 16px rgba(37,99,235,.14);color:#2563eb}
        .form-control{background:linear-gradient(180deg,#edf4ff,#e5eefb);box-shadow:inset 0 2px 4px rgba(34,66,110,.06),0 2px 0 rgba(255,255,255,.9)}
        .btn-primary{background:linear-gradient(145deg,#4389ff,#1d58cf);border-color:#2864d5;box-shadow:inset 0 1px 0 rgba(255,255,255,.4),0 4px 0 #1749a8,0 10px 18px rgba(37,99,235,.23)}
        .btn-primary:hover{background:linear-gradient(145deg,#5596ff,#1d58cf);border-color:#2864d5;transform:translateY(-2px);box-shadow:inset 0 1px 0 rgba(255,255,255,.45),0 6px 0 #1749a8,0 14px 22px rgba(37,99,235,.25)}
        @keyframes orbHover{0%,100%{transform:translateY(0) rotateY(-18deg) rotateX(12deg)}50%{transform:translateY(-13px) rotateY(-10deg) rotateX(16deg)}}
        @keyframes orbitFloat{0%,100%{translate:0 0}50%{translate:0 -9px}}
        @keyframes cardHover{0%,100%{translate:0 0}50%{translate:0 -10px}}
        @media(max-width:767px){.hero-3d{right:-35px;top:28px;width:190px;height:190px;opacity:.42}.hero-orb{width:110px;height:110px;font-size:43px}.hero-glass{display:none}.hero-orbit{width:95%}.hero-orbit.orbit-two{width:75%}.visual-copy{max-width:75%;text-shadow:0 2px 9px rgba(0,0,0,.2)}.login-card{transform:none}.login-card:hover{transform:translateY(-2px)}}
        @media(prefers-reduced-motion:reduce){.hero-orb,.hero-orbit,.hero-glass{animation:none!important}.login-card{transition:none}}

        @media(max-width:767px){.login-shell{grid-template-columns:1fr}.visual-panel{min-height:235px;padding:25px 26px}.visual-copy{margin-top:36px}.visual-copy h1{font-size:27px;margin:10px 0}.visual-copy p{font-size:12px;margin-bottom:0}.visual-foot{display:none}.form-panel{padding:25px 16px}.login-card{max-width:480px}}
    </style>
</head>
<body>
<div class="login-shell">
    <section class="visual-panel">
        <div class="brand"><i class="bi bi-fingerprint"></i>NEURO ABSENSI</div>
        <div class="hero-3d" aria-hidden="true">
            <div class="hero-orbit"></div>
            <div class="hero-orbit orbit-two"></div>
            <div class="hero-orb"><i class="bi bi-fingerprint"></i></div>
            <div class="hero-glass"><strong><i class="bi bi-shield-check"></i> SISTEM TERLINDUNGI</strong><span>Data kehadiran terkelola</span></div>
        </div>
        <div class="visual-copy">
            <div class="eyebrow">YAYASAN BINA INSANI GROBOGAN</div>
            <h1>Kelola kehadiran dengan lebih mudah.</h1>
            <p>Satu ruang kerja untuk data pegawai, fingerprint, kalender kerja, dan rekap absensi seluruh unit.</p>
        </div>
        <div class="visual-foot">Attendance Management System · Local Application</div>
    </section>
    <main class="form-panel">
        <div class="login-card">
            <div class="login-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h2>Selamat datang</h2>
            <p class="sub">Masuk menggunakan akun administrator untuk melanjutkan ke sistem.</p>
            <?php if ($msg = session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($msg) ?></div><?php endif ?>
            <form method="post" action="/login">
                <?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" autocomplete="username" placeholder="Masukkan username" required></div>
                <div class="mb-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" autocomplete="current-password" placeholder="Masukkan password" required></div>
                <button class="btn btn-primary w-100" type="submit">Masuk ke Dashboard <i class="bi bi-arrow-right ms-1"></i></button>
            </form>
        </div>
    </main>
</div>
</body>
</html>