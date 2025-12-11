<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | KostYuhu</title>
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    /* --- CSS ANDA (Saya gabungkan di sini) --- */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body, html {
      width: 100%;
      height: 100%;
      font-family: 'Poppins', sans-serif;
      color: #fff;
      overflow: hidden;
    }
    body {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .background {
      position: relative;
      width: 100%;
      height: 100vh;
      /* Menggunakan asset() agar path gambar aman */
      background: url("{{ asset('images/start-image.png') }}") center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(4px);
      z-index: 1;
    }

    .login-container {
      position: relative;
      z-index: 2;
      background-color: rgba(255, 255, 255, 0.95);
      padding: 40px 60px;
      border-radius: 10px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      text-align: center;
      width: 400px;
      max-width: 90%;
      animation: fadeIn 1.2s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .logo-login {
      width: 200px;
      margin-bottom: 10px;
    }

    .login-form {
      display: flex;
      flex-direction: column;
      top: 10px;
      gap: 20px;
    }

    .input-group {
      display: flex;
      align-items: center;
      background-color: #f3f0eb;
      border-radius: 30px;
      padding: 10px 20px;
      border: 1px solid transparent; /* Untuk efek focus error */
    }

    .input-group i {
      color: #666;
      font-size: 18px;
      margin-right: 12px;
    }

    .input-group input {
      border: none;
      outline: none;
      background: none;
      width: 100%;
      font-size: 15px;
      color: #013220;
    }

    /* Tambahan CSS untuk Tombol Submit */
    .login-btn {
      background-color: rgba(255, 255, 255, 0.85);
      text-decoration: none;
      color: #333;
      border: none;
      padding: 12px 45px;
      border-radius: 50px;
      font-weight: 500;
      letter-spacing: 2px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-block; /* Agar rapi */
      font-family: inherit; /* Agar font sama */
      font-size: 16px;
    }

    .login-btn:hover {
      background-color: #fff;
      transform: scale(1.05);
    }

    .green {
      background-color: #046d3c !important;
      color: #fff !important;
    }

    .green:hover {
      background-color: #02562f !important;
      transform: scale(1.05);
    }

    /* Tambahan: CSS untuk Pesan Error */
    .error-msg {
        color: #dc2626;
        font-size: 12px;
        text-align: left;
        margin-top: -15px;
        margin-left: 15px;
    }
  </style>
</head>
<body>
  <div class="background">
    <div class="overlay"></div>

    <div class="login-container">
      <img src="{{ asset('images/logo yuhu.png') }}" alt="KostYuhu Logo" class="logo-login">

      <form class="login-form" method="POST" action="{{ route('login') }}">
        @csrf <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
        </div>
        @error('email')
            <div class="error-msg">{{ $message }}</div>
        @enderror

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Password" required>
        </div>
        @error('password')
            <div class="error-msg">{{ $message }}</div>
        @enderror

        <button type="submit" class="login-btn green">LOGIN</button>
      </form>
    </div>
  </div>
</body>
</html>