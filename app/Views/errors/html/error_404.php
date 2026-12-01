<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>404 — Halaman Tidak Ditemukan | PW-PAYROLL</title>
  <script>
    (function () {
      var t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (!t) t = (window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #F5F5F9;
      --surface: #FFFFFF;
      --text: #32475C;
      --text-2: #566A7F;
      --text-3: #8592A3;
      --accent: #696CFF;
      --accent-hover: #5F61E6;
      --border: #D9DEE3;
    }
    [data-theme="dark"] {
      --bg: #232333;
      --surface: #2B2C40;
      --text: #CBCBE2;
      --text-2: #A3A4CC;
      --text-3: #7071A4;
      --accent: #696CFF;
      --accent-hover: #787BFF;
      --border: #444564;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--bg);
      color: var(--text);
      font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
      padding: 28px 18px;
      text-align: center;
    }
    .misc-wrapper {
      max-width: 560px;
      width: 100%;
    }
    .misc-code {
      font-size: clamp(3rem, 7vw, 4.5rem);
      font-weight: 800;
      color: var(--text);
      line-height: 1.05;
      letter-spacing: -0.03em;
      margin-bottom: 10px;
    }
    .misc-title {
      font-size: 1.35rem;
      font-weight: 700;
      color: var(--text);
      margin-bottom: 8px;
    }
    .misc-desc {
      font-size: 0.94rem;
      color: var(--text-2);
      line-height: 1.6;
      margin-bottom: 22px;
    }
    .misc-debug {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 10px 14px;
      font-size: 0.8rem;
      color: var(--text-3);
      margin-bottom: 22px;
      word-break: break-word;
    }
    .btn-home {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--accent);
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.9rem;
      padding: 10px 22px;
      border-radius: 7px;
      box-shadow: 0 0.125rem 0.25rem 0 rgba(105, 108, 255, 0.4);
      transition: all 0.18s ease;
    }
    .btn-home:hover {
      background: var(--accent-hover);
      transform: translateY(-1px);
    }
    .misc-illus {
      margin-top: 30px;
      display: flex;
      justify-content: center;
    }
  </style>
</head>
<body>
  <div class="misc-wrapper">
    <div class="misc-code">404</div>
    <h1 class="misc-title">Halaman Tidak Ditemukan ⚠️</h1>
    <p class="misc-desc">
      Maaf, alamat halaman yang Anda tuju tidak ditemukan atau sudah dipindahkan.
    </p>

    <?php if (ENVIRONMENT !== 'production' && ! empty($message)): ?>
      <div class="misc-debug"><?= nl2br(esc($message)) ?></div>
    <?php endif; ?>

    <a href="<?= function_exists('site_url') ? site_url('dashboard') : '/' ?>" class="btn-home">
      &larr; Kembali ke Dashboard
    </a>

    <div class="misc-illus">
      <svg width="340" height="220" viewBox="0 0 340 220" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <ellipse cx="170" cy="202" rx="132" ry="12" fill="rgba(105,108,255,0.12)"/>
        <rect x="65" y="42" width="210" height="136" rx="14" fill="var(--surface)" stroke="var(--border)" stroke-width="2"/>
        <rect x="65" y="42" width="210" height="28" rx="14" fill="rgba(105,108,255,0.12)"/>
        <circle cx="85" cy="56" r="4.5" fill="#FF6045"/>
        <circle cx="100" cy="56" r="4.5" fill="#FFAB00"/>
        <circle cx="115" cy="56" r="4.5" fill="#71DD37"/>
        <rect x="92" y="90" width="90" height="12" rx="6" fill="rgba(105,108,255,0.22)"/>
        <rect x="92" y="112" width="140" height="8" rx="4" fill="var(--border)"/>
        <rect x="92" y="128" width="110" height="8" rx="4" fill="var(--border)"/>
        <circle cx="235" cy="122" r="28" fill="#FFE0DB" stroke="#FF6045" stroke-width="2.5"/>
        <path d="M225 112L245 132M245 112L225 132" stroke="#E03417" stroke-width="3.5" stroke-linecap="round"/>
        <circle cx="52" cy="150" r="14" fill="#FFF2D6"/>
        <path d="M52 143V153M52 157H52.01" stroke="#FFAB00" stroke-width="2.5" stroke-linecap="round"/>
      </svg>
    </div>
  </div>
</body>
</html>
