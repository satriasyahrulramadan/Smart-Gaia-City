<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi Smart Gaia City</title>
     <!-- Fonts -->
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    

    <style>
      * {
        box-sizing: border-box;
        font-family: "Inter", sans-serif;
      }

      body {
        margin: 0;
        background: #234d61;
        background: linear-gradient(
          157deg,
          rgba(35, 77, 97, 1) 0%,
          rgba(97, 199, 140, 1) 94%,
          rgba(237, 221, 83, 1) 100%
        );
        background-attachment: fixed;
        color: #fff;
      }

      /* ===== NAVBAR ===== */
      .navbar {
        position: sticky;
        top: 0;
        z-index: 1000;
        padding: 16px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
      }

      .nav-left .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 20px;
        font-weight: 700;
        background: linear-gradient(to right, #10b981, #0ea5e9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
      }

      .nav-menu {
        list-style: none;
        display: flex;
        gap: 20px;
        padding: 0;
        margin: 0;
      }

      .nav-menu a {
        color: #fff;
        text-decoration: none;
        opacity: 0.85;
        font-weight: 500;
      }

      .nav-menu a:hover {
        opacity: 1;
      }

      .nav-btn {
        padding: 8px 14px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
      }

      /* ===== GLASS ===== */
      .glass {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
      }

      .container {
        padding: 24px;
        max-width: 1400px;
        margin: auto;
      }

      .header {
        padding: 32px;
        margin-bottom: 24px;
      }

      .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
      }

      .stat-card {
        padding: 20px;
        position: relative;
      }

      .stat-value {
        font-size: 28px;
        font-weight: 700;
      }

      .actions {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
      }

      .action-btn {
        padding: 12px 20px;
        border-radius: 12px;
        background: linear-gradient(to right, #10b981, #0ea5e9);
        border: none;
        color: white;
        font-weight: 600;
        cursor: pointer;
      }

      .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
      }

      #map {
        height: 300px;
        border-radius: 16px;
        margin-top: 12px;
      }
      nav img {
        width: 50px;
        height: 50px;
      }
    </style>
  </head>

  <body>
    <!-- ===== NAVBAR (DI SINI!) ===== -->
    <nav class="navbar glass">
      <div class="nav-left">
        <span class="logo"
          ><img src="https://png.pngtree.com/png-clipart/20230623/original/pngtree-environmental-protection-natural-environment-logo-vector-png-image_9204796.png" alt="" />
          GaiaCity</span
        >
      </div>

      <ul class="nav-menu">
        <li>
          <a
            href="#"
            style="
              background-color: #10b98199;
              padding: 4px 10px;
              border-radius: 20px;
            "
            >Dashboard </a >
        </li>
        
        <li><a href="../Citizen_Report/index.html" style="color:green;">Reports</a></li>
        
        <li>
          <a href="../My_Report/index.html" style="color:green;">My Reports</a>
        </li>
        <li><a href="#" style="color:green;">Leaderboard</a></li>
        <li><a href="#" style="color:green;">Profile</a></li>
      </ul>

      <div class="nav-right">
        
        <button class="nav-btn" style="color:green;">Logout</button>
        
        
      </div>
    </nav>

    <!-- ===== DASHBOARD ===== -->
    <div class="container">
      <div class="glass header">
        <h1>Selamat Datang, Warga</h1>
        <p>Pantau kualitas udara dan kontribusi hijau Anda untuk kota.</p>
      </div>

    <style>
    body {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      background: linear-gradient(to bottom, #ecfdf5, #ffffff);
      color: #1f2937;
    }

    h2, h3 { margin: 0; }

    .container {
      max-width: 1000px;
      margin: auto;
      padding: 40px 20px;
    }

    .features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .card {
      background: white;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .btn {
      padding: 12px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      font-size: 14px;
      width: 100%;
      margin-top: 15px;
    }

    .btn-primary {
      background: #16a34a;
      color: white;
    }

    .btn-outline {
      background: transparent;
      border: 1px solid #16a34a;
      color: #16a34a;
    }

    .link {
      margin-top: 10px;
      color: #16a34a;
      cursor: pointer;
      font-size: 14px;
    }
  </style>
</head>

<body>
    <div class="card">
      
        <h3>Login</h3>

        <form method="get" onsubmit="login(event)">
          <input type="text" id="loginUser" placeholder="Email atau Username" required />
          <input type="password" id="loginPass" placeholder="Password" required />

          <label style="display:block;margin-top:10px">
            <input type="checkbox" id="rememberMe" /> Remember me
          </label>

          <button class="btn btn-primary">Login</button>
        </form>

        <div class="link" onclick="forgotPassword()">Forgot password?</div>
        <input type="submit" value="Registarsi">

        <button class="btn btn-outline" onclick="guestMode()">
          Masuk sebagai Tamu
        </button>
      </div>

      
        </form>
    
     
</body>
</html>