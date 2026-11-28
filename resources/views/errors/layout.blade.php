<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code ?? 'Error' }} - {{ config('app.name', 'Klinik Sehat') }}</title>
    <style>
        :root{--primary:#0d8a72;--bg:#f5faf9;--text:#1f2937;--muted:#6b7280}
        *{box-sizing:border-box}body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .card{background:#fff;border-radius:16px;padding:48px 32px;max-width:560px;width:100%;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,.06)}
        .code{font-size:64px;font-weight:800;color:var(--primary);line-height:1;margin-bottom:8px}
        h1{font-size:24px;margin:0 0 12px}.msg{color:var(--muted);margin:0 0 28px;line-height:1.6}
        .btn{display:inline-block;background:var(--primary);color:#fff;text-decoration:none;padding:12px 24px;border-radius:10px;font-weight:600}
        .btn:hover{opacity:.92}
    </style>
</head>
<body>
    <div class="card">
        <div class="code">{{ $code }}</div>
        <h1>{{ $title }}</h1>
        <p class="msg">{{ $message }}</p>
        <a class="btn" href="{{ url('/') }}">Kembali ke Beranda</a>
    </div>
</body>
</html>
