<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log Aktivitas - Dashboard</title>

  <!-- GLOBAL CSS -->
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* ===========================
       KATEGORI DINAMIS (X BUTTON)
       (SAMA DENGAN KPI)
    ============================ */
    .nav-item-category a{
      display:flex;align-items:center;gap:10px;
    }
    .category-remove{
      margin-left:auto;background:transparent;border:none;
      color:#2D2A6C;font-size:18px;cursor:pointer;
      padding:0 4px;line-height:1;
    }
    .category-remove:hover{color:#E74C3C;}
    .sidebar.collapsed .category-remove,
    .sidebar.collapsed .nav-item-category a span{
      display:none;
    }

    /* ===========================
       SIDEBAR: PILIH KATEGORI DROPDOWN
       (DISAMAIN DENGAN KPI/index)
    ============================ */
    .sidebar-category-wrapper{
      margin-top:12px;
    }

    .nav-category-toggle{
      display:flex;
      align-items:center;
      gap:10px;
    }
    .nav-category-toggle .caret{
      margin-left:auto;
      font-size:11px;
    }

    .sidebar-category-dropdown{
      margin-top:8px;
      background:#fff;
      border-radius:18px;
      box-shadow:0 6px 18px rgba(0,0,0,.18);
      padding:0;
      display:none;
      width:100%;
      overflow:hidden;
    }
    .sidebar-category-dropdown.show{ display:block; }

    .sidebar-category-dropdown ul{
      list-style:none;
      margin:0;
      padding:0;
    }

    .sidebar-category-item{
      width:100%;
      padding:10px 18px;
      background:none;
      border:none;
      text-align:left;
      font-size:13px;
      cursor:pointer;
      color:#2D2A6C;
      display:flex;
      align-items:center;
      gap:8px;
      box-sizing:border-box;
    }
    .sidebar-category-item i{ font-size:13px; }
    .sidebar-category-item span{ flex:1; }
    .sidebar-category-item:hover{ background:#EDEBFF; }

    .sidebar-category-remove{
      font-size:16px;
      border:none;
      background:transparent;
      cursor:pointer;
      color:#2D2A6C;
    }
    .sidebar-category-remove:hover{ color:#E74C3C; }

    .sidebar-category-manage{
      border-bottom:1px solid #eee;
    }

    .sidebar-category-item.active{
      background:#2D2A6C;
      color:#fff;
    }
    .sidebar-category-item.active .sidebar-category-remove{
      color:#fff;
    }

    /* ===========================
       MODAL KATEGORI SIDEBAR
       (OVERLAY DI TENGAH)
    ============================ */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.35);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }
    .modal-overlay.show {
      display: flex;
    }

    .modal-box {
      width: 380px;
      background: #fff;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 5px 25px rgba(0,0,0,.15);
    }

    .modal-title {
      font-size: 19px;
      font-weight: 700;
      margin-bottom: 12px;
      color: #2D2A6C;
    }

    .category-list {
      margin-top: 10px;
      border: 1px solid #bbb;
      border-radius: 10px;
      padding: 8px 10px;
      max-height: 260px;
      overflow-y: auto;
      background: #fafafa;
    }

    .category-option {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 6px 4px;
      font-size: 14px;
      cursor: pointer;
      border-radius: 6px;
    }

    .category-option:hover {
      background: #EDEBFF;
    }

    .category-option input[type="checkbox"] {
      width: 16px;
      height: 16px;
    }

    .modal-actions {
      display: flex;
      justify-content: flex-end;
      margin-top: 18px;
      gap: 10px;
    }
    .modal-cancel {
      background: #ccc;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 600;
      border: none;
      cursor: pointer;
    }
    .modal-apply {
      background: #2D2A6C;
      color: white;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: 600;
      border: none;
      cursor: pointer;
    }

    /* ===========================
       HEADER & PROFILE DROPDOWN
       (SAMA KPI)
    ============================ */
    .header{
      display:flex;justify-content:space-between;
      align-items:center;padding-right:30px;
    }
    .profile-dropdown{
      position:relative;overflow:visible !important;
      z-index:9999;cursor:pointer;
    }
    .user-profile{
      display:flex;align-items:center;gap:8px;
      padding:6px 12px;border-radius:10px;transition:.2s;
    }
    .user-profile:hover{
      background:rgba(0,0,0,.05);
    }
    .dropdown-menu{
      position:absolute;top:115%;right:0;width:170px;
      background:#fff;border-radius:12px;
      box-shadow:0 4px 14px rgba(0,0,0,.15);
      display:none;flex-direction:column;padding:6px 0;
    }
    .dropdown-menu.show{display:flex;}
    .dropdown-item{
      padding:12px 18px;border:none;background:none;
      width:100%;text-align:left;cursor:pointer;
      font-size:14px;color:#333;
    }
    .dropdown-item:hover{background:#f5f5f5;}
    .dropdown-item.logout{color:#d63031;}

    /* ===========================
       BADGE LOGIN / LOGOUT
       (TEKS SAJA BERWARNA)
    ============================ */
    .badge {
      display: inline-block;
      padding: 0;
      border-radius: 0;
      background: transparent !important;
      font-weight: 600;
      font-size: 13px;
      color: inherit;
    }
    .badge.login {
      color: #27ae60;
    }
    .badge.logout {
      color: #e74c3c;
    }
  </style>
</head>

<body>

  <!-- ========= SIDEBAR ========= -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="logo-container">
        <a href="index.html">
          <img src="../img/cpfcLogoNoBG.png" class="logo" alt="Logo">
        </a>
      </div>

      <button class="toggle-btn" id="toggleBtn">
        <i id="toggleIcon" class="fa-solid fa-arrow-left"></i>
      </button>
    </div>

    <nav class="navigation">

      <!-- MENU UTAMA (STATIC) — SAMA KPI/index -->
      <ul id="staticMenu">
        <li class="nav-item"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
        <li class="nav-item"><a href="{{ route('dashboard.input') }}"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
        @if(auth()->user()->role_id === 1)
        <li class="nav-item">
            <a href="{{ route('dashboard.user') }}">
              <i class="fa-solid fa-user"></i><span>User</span>
            </a>
          </li>

          <li class="nav-item">
            <a href="{{ route('dashboard.log-aktivitas') }}">
              <i class="fa-solid fa-person-walking"></i><span>Log Aktivitas</span>
            </a>
        </li>
        @endif
        <!-- PILIH KATEGORI: DROPDOWN -->
        <li class="nav-item sidebar-category-wrapper">
          <a href="javascript:void(0)" class="nav-category-toggle" id="sidebarCategoryToggle">
            <i class="fa-solid fa-layer-group"></i>
            <span>Pilih kategori</span>
            <i class="fa-solid fa-caret-down caret"></i>
          </a>

          <div class="sidebar-category-dropdown" id="sidebarCategoryDropdown">
            <button type="button"
                    class="sidebar-category-item sidebar-category-manage"
                    onclick="openCategoryModal()">
              <i class="fa-solid fa-sliders"></i>
              <span>Kelola kategori sidebar</span>
            </button>

            <ul id="categoryMenu"></ul>
          </div>
        </li>
      </ul>

    </nav>
  </aside>

  <!-- ========= MAIN CONTENT ========= -->
  <div class="content-wrapper">

    <header class="header">
      <h1 class="header-title">Log Aktivitas</h1>

      <div class="profile-dropdown" id="roleDropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder">
          <span id="roleName">{{ auth()->user()->full_name }}<</span>
          <i class="fa-solid fa-caret-down"></i>
        </div>

        <div class="dropdown-menu" id="roleMenu">
          <button class="dropdown-item" onclick="openProfile()">Profile</button>
          <form id="logoutForm" action="{{ route('logout') }}" method="POST">
            @csrf
          </form>
          <button class="dropdown-item logout" onclick="document.getElementById('logoutForm').submit()">
            Logout
          </button>
        </div>
      </div>
    </header>

    <main class="user-container">
      <div class="user-table-wrapper">
        <div class="table-header">
          <h2>Riwayat Log</h2>
        </div>

        <table class="user-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Email</th>
              <th>Waktu</th>
              <th>Riwayat</th>
              <th>Tempat</th>
            </tr>
          </thead>
          <tbody>
            @forelse($logs as $log)
            <tr>
                <td>{{ $log->user->full_name ?? '-' }}</td>
                <td>{{ $log->user->email ?? '-' }}</td>
                <td>{{ $log->created_at->format('H:i, d-M-Y') }}</td>
                <td>
                    <span class="badge {{ $log->activity === 'Login' ? 'login' : 'logout' }}">
                     {{ $log->activity }}
                    </span>
                </td>
                <td>{{ $log->module }}</td>
            </tr>
            @empty
            <tr>
            <td colspan="5" style="text-align:center;color:#888;">
             Belum ada aktivitas
            </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </main>

  </div>

  <!-- ========= MODAL KATEGORI SIDEBAR ========= -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <p style="font-size:13px;margin-bottom:8px;color:#555;">
        Pilih kategori yang ingin ditampilkan di sidebar. Bisa lebih dari satu.
      </p>

      <div class="category-list" id="categoryList"></div>

      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- ========= JS ========= -->
  <script src="../js/sidebar-categories.js"></script>

  <script>
    // Sidebar collapse & profile dropdown (sama KPI)
    document.addEventListener("DOMContentLoaded", () => {
      const toggleBtn  = document.getElementById("toggleBtn");
      const sidebar    = document.getElementById("sidebar");
      const toggleIcon = document.getElementById("toggleIcon");

      if (toggleBtn && sidebar && toggleIcon) {
        toggleBtn.addEventListener("click", () => {
          sidebar.classList.toggle("collapsed");
          toggleIcon.classList.toggle("fa-arrow-right");
          toggleIcon.classList.toggle("fa-arrow-left");
        });
      }

      const roleToggle = document.getElementById("roleToggle");
      const roleMenu   = document.getElementById("roleMenu");

      if (roleToggle && roleMenu) {
        roleToggle.addEventListener("click", e => {
          e.stopPropagation();
          roleMenu.classList.toggle("show");
        });
        window.addEventListener("click", () => roleMenu.classList.remove("show"));
      }

      const role = localStorage.getItem("userRole") || "SuperAdmin";
      const roleNameEl = document.getElementById("roleName");
      if (roleNameEl) roleNameEl.textContent = role;
    });

    function openProfile(){
      window.location.href = "/dashboard/profile";
    }
    function logoutUser(){
      localStorage.removeItem("userRole");
      window.location.href = "../login.html";
    }
  </script>

  <script>
    // Load profile photo + name
    window.addEventListener("DOMContentLoaded", () => {
      const navPhoto = document.getElementById("navPhoto");
      const roleName = document.getElementById("roleName");
      const savedPhoto = localStorage.getItem("profilePhoto");
      const savedName  = localStorage.getItem("profileName");

      if (navPhoto && savedPhoto) navPhoto.src = savedPhoto;
      if (roleName && savedName) roleName.textContent = savedName;
    });
  </script>

  <script>
    /* SIDEBAR CATEGORY DROPDOWN (OPEN/CLOSE) — SAMA KPI/index */
    document.addEventListener("DOMContentLoaded", () => {
      const sidebarCatToggle   = document.getElementById("sidebarCategoryToggle");
      const sidebarCatDropdown = document.getElementById("sidebarCategoryDropdown");

      if (sidebarCatToggle && sidebarCatDropdown){
        sidebarCatToggle.addEventListener("click", (e) => {
          e.stopPropagation();
          sidebarCatDropdown.classList.toggle("show");
        });

        sidebarCatDropdown.addEventListener("click", (e) => {
          e.stopPropagation();
        });

        window.addEventListener("click", () => {
          sidebarCatDropdown.classList.remove("show");
        });
      }
    });
  </script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    requireRole(["superadmin"]);
    renderMenuByRole();
  </script>
</body>
</html>
