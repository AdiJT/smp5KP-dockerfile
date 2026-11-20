<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Login Panel Admin &mdash; SMP Negeri 5 Kota Kupang</title>
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">
  <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body>
  <div class="login-page">
    <div class="login-form-side">
      <div class="login-card">
        <div class="brand">
          <img class="crest" src="{{ asset('assets/img/logo.png') }}" alt="Logo SMP Negeri 5 Kota Kupang">
          <span><span class="brand-name">SMP Negeri 5 Kota Kupang</span><span class="brand-sub">Kota Kupang, Nusa Tenggara Timur</span></span>
        </div>
        <h1 class="mt-32" style="font-size:28px">Login Panel Admin</h1>
        <p class="small muted mt-8">Gunakan akun yang diberikan operator sekolah.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-24">
          @csrf
          <div class="field">
            <label for="login">Username atau Email</label>
            <input id="login" name="login" type="text" value="{{ old('login') }}" placeholder="Masukkan username atau email" autocomplete="username" required autofocus>
          </div>
          <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="Masukkan password" autocomplete="current-password" required>
          </div>
          <label class="check" style="font-size:13px"><input type="checkbox" name="remember"> Ingat saya</label>
          @if ($errors->any())
            <div class="note-box note-danger mt-16" role="alert">{{ $errors->first() }}</div>
          @endif
          <button class="btn btn-primary btn-block mt-16" type="submit">Login</button>
        </form>

        <p class="tiny muted mt-16">Lupa password? Hubungi operator sekolah untuk reset. Akun hanya dibuat oleh operator.</p>
        <a class="btn btn-text mt-16" href="{{ route('beranda') }}">&larr; Kembali ke situs sekolah</a>
      </div>
    </div>
    <div class="login-photo">
      <blockquote>&ldquo;Mengelola informasi sekolah dengan rapi, satu halaman setiap hari.&rdquo;</blockquote>
      <div class="caption">Panel Admin SMPN 5 Kota Kupang</div>
    </div>
  </div>
</body>
</html>
