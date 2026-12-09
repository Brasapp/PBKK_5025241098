<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hello, {{ $name }}! — {{ config('app.name') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: system-ui, "Segoe UI", sans-serif; background: linear-gradient(135deg, #ff2d20 0%, #f97316 100%); color: #fff; }
        main { text-align: center; padding: 2rem; }
        h1 { font-size: clamp(2.5rem, 8vw, 5rem); margin: 0 0 .5rem; }
        p { opacity: .9; margin: .25rem 0; }
        a { color: #fff; }
        form { margin-top: 1.5rem; display: flex; gap: .5rem; justify-content: center; }
        input, button { font: inherit; padding: .5rem .75rem; border-radius: .5rem; border: 0; }
        button { background: #111827; color: #fff; cursor: pointer; }
    </style>
</head>
<body>
<main>
    <h1>Hello, {{ $name }}!</h1>
    <p>Halaman ini dirender oleh <strong>Laravel {{ app()->version() }}</strong> di PHP {{ PHP_VERSION }}.</p>
    <p>Alur: <code>routes/web.php</code> → <code>HelloController</code> → <code>resources/views/hello.blade.php</code></p>

    <form onsubmit="event.preventDefault(); const n = this.name.value.trim(); if (n) location.href = '{{ url('hello') }}/' + encodeURIComponent(n);">
        <input id="name" name="name" placeholder="Nama kamu" maxlength="50" aria-label="Nama">
        <button type="submit">Sapa</button>
    </form>
    <p style="margin-top: 1rem"><a href="{{ route('hello') }}">Kembali ke Hello World</a></p>
</main>
</body>
</html>
