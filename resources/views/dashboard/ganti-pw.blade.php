<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ganti Password - Dashboard</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body { font-family: 'Poppins','CircularStd',sans-serif; background:#f6f6f8; }

    .password-container{
      max-width:520px;
      margin:120px auto 50px;
      padding:40px;
      background:#fff;
      border-radius:20px;
      box-shadow:0 8px 20px rgba(0,0,0,.08);
    }

    .password-container h2{
      text-align:center;
      color:#2D2A6C;
      margin-bottom:25px;
    }

    .form-group{ margin-bottom:18px; }

    label{
      font-size:14px;
      font-weight:600;
      color:#555;
    }

    input{
      width:100%;
      padding:12px;
      border-radius:10px;
      border:1px solid #bbb;
      margin-top:6px;
    }

    .btn-group{
      display:flex;
      gap:15px;
      margin-top:30px;
    }

    .btn-primary{
      flex:1;
      background:#2D2A6C;
      color:#fff;
      border:none;
      padding:14px;
      border-radius:12px;
      font-weight:600;
      cursor:pointer;
    }

    .btn-orange{
      flex:1;
      background:#E67E22;
      color:#fff;
      border:none;
      padding:14px;
      border-radius:12px;
      font-weight:600;
      cursor:pointer;
      text-decoration:none;
      text-align:center;
    }

    .error{
      font-size:13px;
      color:#e74c3c;
      margin-top:4px;
    }

    .success{
      background:#e9f7ef;
      color:#27ae60;
      padding:12px;
      border-radius:10px;
      margin-bottom:20px;
      text-align:center;
      font-size:14px;
    }
  </style>
</head>
<body>

<!-- ============== SIDEBAR ============== -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-top">
    <div class="logo-container">
      <a href="#"><img src="../img/cpfcLogoNoBG.png" class="logo" alt="Logo"></a>
    </div>
    <button class="toggle-btn" id="toggleBtn">
      <i id="toggleIcon" class="fa-solid fa-arrow-left"></i>
    </button>
  </div>

  <nav class="navigation">
    <ul id="staticMenu">
      <li class="nav-item"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
      <li class="nav-item"><a href="{{ route('dashboard.input') }}"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
      <li class="nav-item"><a href="{{ route('dashboard.user') }}"><i class="fa-solid fa-user"></i><span>User</span></a></li>
      <!-- <li class="nav-item"><a href="{{ route('dashboard.kpi') }}"><i class="fa-solid fa-chart-line"></i><span>KPI</span></a></li> -->
      <li class="nav-item"><a href="{{ route('dashboard.log-aktivitas') }}"><i class="fa-solid fa-person-walking"></i><span>Log Aktivitas</span></a></li>
    </ul>
  </nav>
</aside>

<!-- ============== CONTENT ============== -->
<div class="content-wrapper">

  <!-- HEADER -->
  <header class="header">
    <h1 class="header-title">Ganti Password</h1>

    <div class="profile-dropdown" id="roleDropdown">
      <div class="user-profile" id="roleToggle">
        <img src="../img/defaultpfp.png" class="avatar-img">
        <span id="roleName">{{ auth()->user()->full_name }}</span>
        <i class="fa-solid fa-caret-down dropdown-arrow"></i>
      </div>

      <div class="dropdown-menu" id="roleMenu">
        <a href="{{ route('dashboard.profile') }}" class="dropdown-item">Profile</a>
        <form id="logoutForm" action="{{ route('logout') }}" method="POST">
            @csrf
        </form>
        <button class="dropdown-item logout" onclick="document.getElementById('logoutForm').submit()">
            Logout
        </button>
      </div>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <div class="password-container">

    <h2>Ganti Password</h2>

    @if (session('success'))
      <div class="success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('dashboard.password.update') }}">
      @csrf

      <div class="form-group">
        <label>Password Lama</label>
        <input type="password" name="current_password" required>
        @error('current_password')
          <div class="error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="password" required>
        @error('password')
          <div class="error">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <label>Konfirmasi Password Baru</label>
        <input type="password" name="password_confirmation" required>
      </div>

      <div class="btn-group">
        <a href="{{ route('dashboard.profile') }}" class="btn-orange">Batal</a>
        <button type="submit" class="btn-primary">Simpan</button>
      </div>
    </form>

  </div>
</div>

<script>
  const toggleBtn  = document.getElementById("toggleBtn");
  const sidebar    = document.getElementById("sidebar");
  const toggleIcon = document.getElementById("toggleIcon");

  toggleBtn?.addEventListener("click", () => {
    sidebar.classList.toggle("collapsed");
    toggleIcon.classList.toggle("fa-arrow-right");
    toggleIcon.classList.toggle("fa-arrow-left");
  });

  const roleToggle = document.getElementById("roleToggle");
  const roleMenu   = document.getElementById("roleMenu");

  roleToggle?.addEventListener("click", e => {
    e.stopPropagation();
    roleMenu.classList.toggle("show");
  });

  window.addEventListener("click", () => roleMenu?.classList.remove("show"));
</script>

</body>
</html>
