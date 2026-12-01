<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>400 — Permintaan Tidak Valid | PW-PAYROLL</title>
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
    :root { --bg:#F5F5F9; --surface:#FFFFFF; --text:#32475C; --text-2:#566A7F; --text-3:#8592A3; --accent:#696CFF; --accent-hover:#5F61E6; --border:#D9DEE3; }
    [data-theme="dark"] { --bg:#232333; --surface:#2B2C40; --text:#CBCBE2; --text-2:#A3A4CC; --text-3:#7071A4; --accent:#696CFF; --accent-hover:#787BFF; --border:#444564; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--bg); color: var(--text); font-family: 'Public Sans', system-ui, sans-serif; padding: 28px 18px; text-align: center; }
    .misc-wrapper { max-width: 540px; width: 100%; }
    .misc-code { font-size: clamp(3rem, 7vw, 4.2rem); font-weight: 800; line-height: 1.05; margin-bottom: 10px; }
    .misc-title { font-size: 1.35rem; font-weight: 700; margin-bottom: 8px; }
    .misc-desc { font-size: 0.94rem; color: var(--text-2); line-height: 1.6; margin-bottom: 22px; }
    .misc-debug { background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 10px 14px; font-size: 0.8rem; color: var(--text-3); margin-bottom: 22px; word-break: break-word; }
    .btn-home { display: inline-flex; align-items: center; gap: 8px; background: var(--accent); color: #fff; text-decoration: none; font-weight: 600; font-size: 0.9rem; padding: 10px 22px; border-radius: 7px; box-shadow: 0 0.125rem 0.25rem 0 rgba(105, 108, 255, 0.4); }
    .btn-home:hover { background: var(--accent-hover); }
  </style>
</head>
<body>
  <div class="misc-wrapper">
    <div class="misc-code">400</div>
    <h1 class="misc-title">Permintaan Tidak Valid</h1>
    <p class="misc-desc">Server tidak dapat memproses permintaan karena format parameter tidak valid.</p>
    <?php if (ENVIRONMENT !== 'production' && ! empty($message)): ?>
      <div class="misc-debug"><?= nl2br(esc($message)) ?></div>
    <?php endif; ?>
    <a href="<?= function_exists('site_url') ? site_url('dashboard') : '/' ?>" class="btn-home">&larr; Kembali ke Dashboard</a>
  </div>
</body>
</html>
