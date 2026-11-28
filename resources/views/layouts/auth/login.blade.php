<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
  <title>Login Administrator — Pusat Layanan Disabilitas Universitas Ibnu Sina</title>
  <meta name="description" content="Portal Login Administrasi Pusat Layanan Disabilitas (PLD) Universitas Ibnu Sina">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets/img/logouis.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('assets/img/logouis.png') }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    :root {
      --primary-navy: #173B65;
      --access-blue:  #2563A6;
      --soft-blue:    #EAF2FA;
      --teal-accent:  #168C83;
      --warm-yellow:  #F2C14E;
      --dark-text:    #263238;
      --muted-gray:   #64748B;
      --border-color: #CBD5E1;
      --surface-bg:   #F1F5F9;
      --white:        #FFFFFF;
    }

    body {
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
      background-color: var(--surface-bg);
      background-image: linear-gradient(180deg, #E2ECF7 0%, #F1F5F9 45%, #F8FAFC 100%);
      color: var(--dark-text);
      -webkit-font-smoothing: antialiased;
    }

    .login-wrapper {
      width: 100%;
      max-width: 420px;
    }

    .login-card {
      background: var(--white);
      border-radius: 12px;
      border: 1px solid #D8E2EE;
      box-shadow: 0 10px 30px rgba(23, 59, 101, 0.08);
      overflow: hidden;
    }

    /* Institutional Header inside Card */
    .login-card-header {
      background: var(--primary-navy);
      color: var(--white);
      padding: 28px 32px 24px;
      text-align: center;
      border-bottom: 3px solid var(--warm-yellow);
    }

    .institution-logo {
      width: 58px;
      height: 58px;
      object-fit: contain;
      background: var(--white);
      padding: 6px;
      border-radius: 12px;
      margin-bottom: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .institution-name {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 16px;
      font-weight: 800;
      letter-spacing: 0.3px;
      color: var(--white);
      line-height: 1.3;
      text-transform: uppercase;
    }

    .institution-sub {
      font-size: 12px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.82);
      margin-top: 3px;
      letter-spacing: 0.4px;
      text-transform: uppercase;
    }

    /* Form Body */
    .login-card-body {
      padding: 28px 32px 30px;
    }

    .login-heading {
      margin-bottom: 20px;
      text-align: center;
    }

    .login-heading h1 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 18px;
      font-weight: 700;
      color: var(--dark-text);
      margin-bottom: 4px;
    }

    .login-heading p {
      font-size: 13px;
      color: var(--muted-gray);
    }

    /* Alert Messages */
    .alert-box {
      border-radius: 8px;
      padding: 11px 14px;
      font-size: 13px;
      font-weight: 500;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 18px;
      line-height: 1.45;
    }

    .alert-err {
      background: #FEF2F2;
      border: 1px solid #FECACA;
      color: #991B1B;
    }

    .alert-ok {
      background: #F0FDF4;
      border: 1px solid #BBF7D0;
      color: #166534;
    }

    /* Form Controls */
    .form-group {
      margin-bottom: 16px;
    }

    .form-label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: var(--dark-text);
      margin-bottom: 6px;
    }

    .input-group {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--muted-gray);
      font-size: 15px;
      pointer-events: none;
    }

    .form-control {
      width: 100%;
      height: 42px;
      background: #F8FAFC;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      padding: 8px 38px 8px 38px;
      font-size: 13.5px;
      color: var(--dark-text);
      font-family: 'Inter', sans-serif;
      outline: none;
      transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .form-control:focus {
      background: var(--white);
      border-color: var(--access-blue);
      box-shadow: 0 0 0 3px rgba(37, 99, 166, 0.14);
    }

    .btn-toggle-pw {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
      color: var(--muted-gray);
      font-size: 15px;
      padding: 4px 6px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .btn-toggle-pw:hover {
      color: var(--dark-text);
    }

    .field-error {
      font-size: 12px;
      color: #DC2626;
      margin-top: 5px;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .form-options {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 20px;
      font-size: 13px;
      color: var(--muted-gray);
    }

    .remember-label {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      cursor: pointer;
      user-select: none;
    }

    .remember-label input {
      width: 15px;
      height: 15px;
      accent-color: var(--primary-navy);
      cursor: pointer;
    }

    .btn-submit {
      width: 100%;
      height: 44px;
      background: var(--primary-navy);
      border: none;
      border-radius: 8px;
      color: var(--white);
      font-size: 14px;
      font-weight: 700;
      font-family: 'Plus Jakarta Sans', sans-serif;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: background-color 0.15s ease;
    }

    .btn-submit:hover {
      background: var(--access-blue);
    }

    .login-card-footer {
      padding: 14px 32px;
      background: #F8FAFC;
      border-top: 1px solid #E2E8F0;
      text-align: center;
    }

    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 13px;
      font-weight: 600;
      color: var(--access-blue);
      text-decoration: none;
    }

    .back-link:hover {
      color: var(--primary-navy);
      text-decoration: underline;
    }

    .copyright-text {
      margin-top: 18px;
      text-align: center;
      font-size: 12px;
      color: var(--muted-gray);
    }

    @media (max-width: 480px) {
      .login-card-header {
        padding: 24px 20px 20px;
      }
      .login-card-body {
        padding: 24px 20px;
      }
      .login-card-footer {
        padding: 14px 20px;
      }
    }
  </style>
</head>

<body>

  <div class="login-wrapper">
    <div class="login-card">
      <!-- Header Institusi -->
      <div class="login-card-header">
        <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo Universitas Ibnu Sina" class="institution-logo">
        <div class="institution-name">Pusat Layanan Disabilitas</div>
        <div class="institution-sub">Universitas Ibnu Sina</div>
      </div>

      <!-- Form Login -->
      <div class="login-card-body">
        <div class="login-heading">
          <h1>Login Administrator</h1>
          <p>Masukkan akun resmi untuk mengelola portal PLD</p>
        </div>

        @if (session('success'))
          <div class="alert-box alert-ok">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if ($errors->has('email') && str_contains($errors->first('email'), 'salah'))
          <div class="alert-box alert-err">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ $errors->first('email') }}</span>
          </div>
        @endif

        <form id="formLogin" action="{{ route('loginproses') }}" method="POST" novalidate>
          @csrf

          <div class="form-group">
            <label class="form-label" for="email">Alamat Email</label>
            <div class="input-group">
              <i class="bi bi-envelope input-icon"></i>
              <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="nama@uis.ac.id"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                autofocus
              >
            </div>
            @error('email')
              @if (!str_contains($message, 'salah'))
                <div class="field-error">
                  <i class="bi bi-exclamation-circle"></i> {{ $message }}
                </div>
              @endif
            @enderror
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Kata Sandi</label>
            <div class="input-group">
              <i class="bi bi-lock input-icon"></i>
              <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Masukkan kata sandi"
                required
                autocomplete="current-password"
              >
              <button type="button" id="togglePw" class="btn-toggle-pw" aria-label="Tampilkan kata sandi">
                <i class="bi bi-eye" id="eyeIcon"></i>
              </button>
            </div>
            @error('password')
              <div class="field-error">
                <i class="bi bi-exclamation-circle"></i> {{ $message }}
              </div>
            @enderror
          </div>

          <div class="form-options">
            <label class="remember-label">
              <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
              <span>Ingat perangkat ini</span>
            </label>
          </div>

          <button type="submit" class="btn-submit" id="btnMasuk">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Masuk ke Dashboard</span>
          </button>
        </form>
      </div>

      <!-- Footer Kartu -->
      <div class="login-card-footer">
        <a href="{{ route('homepage') }}" class="back-link">
          <i class="bi bi-arrow-left"></i>
          <span>Kembali ke Beranda Website</span>
        </a>
      </div>
    </div>

    <div class="copyright-text">
      &copy; {{ date('Y') }} Pusat Layanan Disabilitas &mdash; Universitas Ibnu Sina
    </div>
  </div>

  <script>
    document.getElementById('togglePw').addEventListener('click', function () {
      const inp = document.getElementById('password');
      const icon = document.getElementById('eyeIcon');
      const isPassword = inp.type === 'password';
      inp.type = isPassword ? 'text' : 'password';
      icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
  </script>

</body>
</html>
