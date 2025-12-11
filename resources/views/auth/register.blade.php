<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun | KostYuhu</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    /* --- MENGGUNAKAN CSS YANG SAMA DENGAN LOGIN AGAR IDENTIK --- */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body, html {
      width: 100%; height: 100%;
      font-family: 'Poppins', sans-serif;
      color: #fff;
      overflow-y: auto; /* Allow scroll jika form terlalu panjang */
    }
    
    body {
      display: flex; justify-content: center; align-items: center;
      background-color: #333; /* Fallback color */
    }

    .background {
      position: fixed; /* Fixed agar background diam saat discroll */
      top: 0; left: 0; width: 100%; height: 100%;
      background: url("{{ asset('images/start-image.png') }}") center/cover no-repeat;
      z-index: -1;
    }

    .overlay {
      position: absolute; top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(4px);
    }

    .login-container {
      position: relative;
      background-color: rgba(255, 255, 255, 0.95);
      padding: 40px 50px;
      border-radius: 10px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      text-align: center;
      width: 450px; /* Sedikit lebih lebar dari login */
      max-width: 90%;
      margin: 20px 0; /* Jarak atas bawah agar tidak mepet */
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo-login { width: 150px; margin-bottom: 20px; }

    .login-form { display: flex; flex-direction: column; gap: 15px; }

    .input-group {
      display: flex; align-items: center;
      background-color: #f3f0eb;
      border-radius: 30px;
      padding: 10px 20px;
    }

    .input-group i {
      color: #666; font-size: 16px; margin-right: 12px; width: 20px; text-align: center;
    }

    .input-group input {
      border: none; outline: none; background: none;
      width: 100%; font-size: 14px; color: #013220;
    }

    .login-btn {
      background-color: #046d3c; color: #fff;
      border: none; padding: 12px 45px;
      border-radius: 50px; font-weight: 600;
      letter-spacing: 1px; cursor: pointer;
      transition: all 0.3s ease; margin-top: 10px;
    }

    .login-btn:hover { background-color: #02562f; transform: scale(1.02); }

    .error-msg {
        color: #dc2626; font-size: 11px; text-align: left;
        margin-top: -10px; margin-left: 15px; margin-bottom: 5px;
    }

    .link-text {
        margin-top: 15px; color: #333; font-size: 13px;
    }
    .link-text a {
        color: #046d3c; font-weight: 600; text-decoration: none;
    }
    .link-text a:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <div class="background"><div class="overlay"></div></div>

  <div class="login-container">
    <img src="{{ asset('images/logo yuhu.png') }}" alt="KostYuhu Logo" class="logo-login">
    
    <h3 style="color: #333; margin-bottom: 20px; font-weight: 600;">Buat Akun Baru</h3>

    <form class="login-form" method="POST" action="{{ route('register') }}">
      @csrf

      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
      </div>
      @error('name') <div class="error-msg">{{ $message }}</div> @enderror

      <div class="input-group">
        <i class="fas fa-envelope"></i>
        <input type="email" name="email" placeholder="Alamat Email" value="{{ old('email') }}" required>
      </div>
      @error('email') <div class="error-msg">{{ $message }}</div> @enderror

      <div class="input-group">
        <i class="fas fa-phone"></i>
        <input type="text" name="phone" placeholder="Nomor WhatsApp" value="{{ old('phone') }}" required>
      </div>
      @error('phone') <div class="error-msg">{{ $message }}</div> @enderror

      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
      </div>
      @error('password') <div class="error-msg">{{ $message }}</div> @enderror

      <div class="input-group">
        <i class="fas fa-check-circle"></i>
        <input type="password" name="password_confirmation" placeholder="Ulangi Password" required>
      </div>
      @error('password_confirmation') <div class="error-msg">{{ $message }}</div> @enderror

      <button type="submit" class="login-btn">DAFTAR SEKARANG</button>
    </form>

    <p class="link-text">
      Sudah punya akun? <a href="{{ route('login') }}">Login disini</a>
    </p>
  </div>

</body>
</html>