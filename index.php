<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Anguli Mart</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(180deg, #0d0d0d, #1b0033);
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
      overflow: hidden;
      position: relative;
    }

    .pattern {
      position: absolute;
      inset: 0;
      background: repeating-linear-gradient(
        135deg,
        rgba(255, 255, 255, 0.05) 0,
        rgba(255, 255, 255, 0.05) 2px,
        transparent 2px,
        transparent 6px
      );
      pointer-events: none;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
      z-index: 2;
    }

    h1 {
      font-size: 72px;
      font-weight: 700;
      background: linear-gradient(90deg, #b517ff, #7f00ff);
      background-clip: text;
      -webkit-background-clip: text;
      color: transparent;
      -webkit-text-fill-color: transparent;
    }

    p {
      font-size: 20px;
      color: #ccc;
      margin-top: 10px;
      max-width: 600px;
      z-index: 2;
    }

    .btn {
      display: inline-block;
      margin-top: 30px;
      padding: 14px 36px;
      font-size: 18px;
      font-weight: 600;
      color: white;
      background: transparent;
      border: 2px solid #b517ff;
      border-radius: 6px;
      transition: all 0.3s ease;
      cursor: pointer;
      text-decoration: none;
      z-index: 2;
    }

    .btn:hover {
      background: #b517ff;
      color: white;
      transform: scale(1.05);
    }

    svg {
      width: 90px;
      height: 90px;
    }
  </style>
</head>
<body>
  <div class="pattern"></div>
  
  <div class="logo">
    <!-- SVG LOGO mirip Angular tapi untuk Anguli Mart -->
    <svg viewBox="0 0 250 250" xmlns="http://www.w3.org/2000/svg">
      <!-- Bentuk Hexagon -->
      <polygon points="125,5 240,65 240,185 125,245 10,185 10,65"
        fill="url(#grad)" />
      <!-- Huruf A -->
      <path d="M125 65 L160 180 L145 180 L135 150 L115 150 L105 180 L90 180 L125 65 Z M125 110 L115 135 L135 135 Z"
        fill="#fff" />
      <!-- Gradasi -->
      <defs>
        <linearGradient id="grad" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stop-color="#ff0044"/>
          <stop offset="100%" stop-color="#ff007f"/>
        </linearGradient>
      </defs>
    </svg>

    <h1>Anguli Mart</h1>
  </div>

  <p>Sistem kasir modern untuk mengelola transaksi dan stok dengan mudah dan cepat.</p>
  <a href="login.php" class="btn">Mulai Sekarang</a>
</body>
</html>
