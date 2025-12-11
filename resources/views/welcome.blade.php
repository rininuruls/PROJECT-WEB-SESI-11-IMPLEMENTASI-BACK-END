<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Welcome | KostYuhu</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    /* --- CSS WELCOME PAGE --- */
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

    .background {
      position: relative;
      width: 100%;
      height: 100vh;
      /* Menggunakan asset() untuk memanggil gambar dari folder public */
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
      background-color: rgba(0, 0, 0, 0.5); /* Sedikit dipergelap agar tulisan terbaca */
      backdrop-filter: blur(3px);
      z-index: 1;
    }

    .header {
      position: absolute;
      top: 30px;
      left: 40px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      z-index: 2;
    }

    .logo {
      width: 140px;
      margin-bottom: 8px;
    }

    .content {
      position: relative;
      z-index: 2;
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      animation: fadeInUp 1.5s ease;
    }

    .welcome {
      font-size: 1rem;
      letter-spacing: 3px;
      margin-bottom: 5px;
      text-transform: uppercase;
    }

    .title {
      font-family: 'Great Vibes', cursive;
      font-size: 6rem;
      font-weight: 400;
      margin-bottom: 5px;
      line-height: 1.1;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .subtitle {
      font-size: 1.1rem;
      letter-spacing: 4px;
      margin-bottom: 50px;
      font-weight: 300;
      text-transform: uppercase;
    }

    /* Container untuk tombol agar sejajar */
    .btn-container {
        display: flex;
        gap: 20px; /* Jarak antar tombol */
    }

    .btn {
      text-decoration: none;
      padding: 12px 45px;
      border-radius: 50px;
      font-weight: 600;
      letter-spacing: 1px;
      cursor: pointer;
      transition: all 0.3s ease;
      min-width: 160px; /* Agar lebar tombol sama */
    }

    /* Tombol Login (Putih Solid) */
    .btn-login {
      background-color: #fff;
      color: #333;
      border: 2px solid #fff;
    }
    .btn-login:hover {
      background-color: #f0f0f0;
      transform: scale(1.05);
    }

    /* Tombol Register (Transparan / Outline) */
    .btn-register {
      background-color: transparent;
      color: #fff;
      border: 2px solid #fff;
    }
    .btn-register:hover {
      background-color: #fff;
      color: #333;
      transform: scale(1.05);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="background">
    <div class="overlay"></div>

    <header class="header">
      <img src="{{ asset('images/logo-kost.png') }}" alt="KostYuhu Logo" class="logo">
    </header>

    <main class="content">
      <p class="welcome">Welcome To</p>
      <h1 class="title">Kost Yuhu</h1>
      <p class="subtitle">Tenang, Aman dan Nyaman</p>
      
      <div class="btn-container">
          <a href="{{ route('login') }}" class="btn btn-login">LOGIN</a>
          <a href="{{ route('register') }}" class="btn btn-register">REGISTER</a>
      </div>
    </main>
  </div>
</body>
</html>