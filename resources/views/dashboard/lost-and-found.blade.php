<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Lost and Found - Dashboard</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* ================================
       X KATEGORI LAMA (BIAR KOMPAT)
    ================================= */
    .nav-item-category a { display:flex; align-items:center; gap:10px; }
    .category-remove{
      margin-left:auto; background:transparent; border:none;
      color:#2D2A6C; font-size:17px; cursor:pointer; padding:0 4px; line-height:1;
    }
    .category-remove:hover{ color:#E74C3C; }
    .sidebar.collapsed .category-remove,
    .sidebar.collapsed .nav-item-category a span { display:none; }

    /* ================================
       SIDEBAR: PILIH KATEGORI (MODEL BARU)
    ================================= */
    .sidebar-category-wrapper{ margin-top:12px; }
    .nav-category-toggle{ display:flex; align-items:center; gap:10px; }
    .nav-category-toggle .caret{ margin-left:auto; font-size:11px; }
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
    .sidebar-category-dropdown ul{ list-style:none; margin:0; padding:0; }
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
    .sidebar-category-manage{ border-bottom:1px solid #eee; }
    .sidebar-category-item.active{ background:#2D2A6C; color:#fff; }
    .sidebar-category-item.active .sidebar-category-remove{ color:#fff; }
    .sidebar-category-item.active .sidebar-category-remove:hover{ color:#FFE0E0; }

    /* ================================
       PROFILE DROPDOWN
    ================================= */
    .profile-dropdown{ position:relative; z-index:9999; }
    .user-profile{
      display:flex;
      align-items:center;
      gap:8px;
      padding:6px 12px;
      border-radius:10px;
      cursor:pointer;
      transition:.2s;
    }
    .user-profile:hover{ background:rgba(0,0,0,.05); }
    .dropdown-arrow{ font-size:14px; }
    .dropdown-menu{
      position:absolute; top:48px; right:0; width:180px;
      background:#fff; border-radius:12px;
      box-shadow:0 4px 12px rgba(0,0,0,.12);
      display:none; flex-direction:column; padding:6px 0;
      overflow:hidden;
    }
    .dropdown-menu.show{ display:flex; }
    .dropdown-item{
      padding:10px 18px; font-size:14px; font-weight:500;
      color:#2D2A6C; background:none; border:none; text-align:left; cursor:pointer;
    }
    .dropdown-item:hover{ background:#f5f5f7; }
    .dropdown-item.logout{ color:#E53935; font-weight:600; }

    /* ================================
         3 TOMBOL ATAS (ikut pattern page lain)
    ================================= */
    .dashboard-actions{
      margin-top:8px;
      margin-bottom:18px;
      display:flex;
      justify-content:center;
    }
    .action-buttons{
      display:flex;
      gap:18px;
      flex-wrap:wrap;
      justify-content:center;
    }
    .btn{
      padding:10px 26px;
      font-size:14px;
      font-weight:600;
      border-radius:10px;
      cursor:pointer;
      border:none;
      color:#fff;
      box-shadow:0 3px 8px rgba(0,0,0,.15);
      transition:.15s ease;
      background:#2D2A6C;
      white-space:nowrap;
    }
    .btn:hover{
      transform:translateY(-2px);
      box-shadow:0 6px 12px rgba(0,0,0,.18);
    }
    .btn-filter  { background:#4B7BEC; }
    .btn-sync    { background:#20BF6B; }
    .btn-color   { background:#E67E22; }

    /* ================================
        GRAFIK LOST & FOUND
    ================================= */
    .lostfound-charts{
      margin-top:4px;
      display:flex;
      flex-direction:column;
      gap:25px;
    }
    .chart-row{
      display:flex;
      flex-wrap:wrap;
      gap:25px;
    }
    .chart-card{
      background:#fff;
      border-radius:18px;
      padding:16px 18px 18px;
      box-shadow:0 4px 18px rgba(0,0,0,0.08);
      flex:1 1 380px;
      min-width:260px;
      box-sizing:border-box;
      position:relative;
      min-height:320px;
      height:auto;
    }
    .chart-card.half{ flex:1 1 350px; }
    .chart-card h3{
      font-size:15px;
      font-weight:600;
      color:#2D2A6C;
      margin-bottom:10px;
    }
    .chart-card canvas{
      width:100% !important;
      height:100% !important;
      display:block;
    }

    /* ================================
        RESIZABLE CHART
    ================================= */
    .chart-card.resizable{ overflow:hidden; }
    .resize-handle{
      position:absolute;
      width:18px;
      height:18px;
      right:8px;
      bottom:8px;
      cursor:se-resize;
      background:transparent;
    }
    .resize-handle::after{
      content:"";
      position:absolute;
      width:12px;
      height:12px;
      right:0;
      bottom:0;
      border-right:3px solid #2D2A6C;
      border-bottom:3px solid #2D2A6C;
      border-radius:2px;
    }

    /* ================================
        MODAL UMUM
    ================================= */
    .modal-overlay{
      position:fixed; inset:0;
      background:rgba(0,0,0,.35);
      backdrop-filter:blur(3px);
      display:none;
      justify-content:center;
      align-items:center;
      z-index:9999;
    }
    .modal-overlay.show{ display:flex; }
    .modal-box{
      width:380px;
      max-width:90%;
      background:#fff;
      border-radius:15px;
      padding:22px 24px;
      box-shadow:0 8px 30px rgba(0,0,0,.25);
      font-size:14px;
    }
    .modal-title{
      font-size:19px;
      font-weight:700;
      color:#2D2A6C;
      margin-bottom:12px;
    }
    .modal-label{
      display:block;
      font-weight:600;
      margin:8px 0 4px;
      color:#2D2A6C;
    }
    .modal-input{
      width:100%;
      padding:8px 10px;
      border-radius:8px;
      border:1px solid #bbb;
      font-size:13px;
    }
    .modal-actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      margin-top:18px;
    }
    .modal-cancel{
      background:#e0e0e0;
      padding:8px 16px;
      border-radius:8px;
      border:none;
      cursor:pointer;
      font-weight:600;
      color:#333;
    }
    .modal-apply{
      background:#2D2A6C;
      color:#fff;
      padding:8px 16px;
      border-radius:8px;
      border:none;
      cursor:pointer;
      font-weight:600;
    }

    /* CATEGORY LIST */
    .category-list{
      margin-top:10px;
      border:1px solid #bbb;
      border-radius:10px;
      padding:8px 10px;
      max-height:260px;
      overflow-y:auto;
      background:#fafafa;
    }
    .category-option{
      display:flex;
      align-items:center;
      gap:8px;
      padding:6px 4px;
      font-size:14px;
      cursor:pointer;
      border-radius:6px;
    }
    .category-option:hover{ background:#EDEBFF; }
    .category-option input[type="checkbox"]{ width:16px; height:16px; }

    /* SYNC LOADING */
    .sync-loading{
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:8px;
      font-size:14px;
    }
    .spinner{
      width:24px;
      height:24px;
      border-radius:50%;
      border:3px solid #ddd;
      border-top-color:#2D2A6C;
      animation:spin 1s linear infinite;
    }
    @keyframes spin{ to{ transform:rotate(360deg); } }

    /* MODAL WARNA */
    .color-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin:8px 0;
      font-size:14px;
      color:#2D2A6C;
      gap:20px;
    }
    .color-row span{
      flex:1;
      font-weight:600;
      color:#2D2A6C;
    }
    .color-row input[type="color"]{
      width:52px;
      height:32px;
      border-radius:8px;
      border:1px solid #ccc;
      padding:0;
      background:#fff;
      cursor:pointer;
    }

    /* RESPONSIVE */
    @media (max-width:768px){
      .chart-row{ flex-direction:column; }
      .chart-card{ min-width:100%; }
      .dashboard-actions{ margin-top:2px; }
      .action-buttons{ width:100%; }
    }

    /* FIX MEROSOT KHUSUS CHART 2, 3, 4 */
    .chart-fixed { position: relative; width: 100%; height: 260px; }
    .chart-fixed canvas { width: 100% !important; height: 100% !important; display:block; }
  </style>
</head>

<body>

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="logo-container">
        <a href="index.html">
          <img src="../img/cpfcLogoNoBG.png" class="logo" alt="Logo" />
        </a>
      </div>

      <button class="toggle-btn" id="toggleBtn">
        <i id="toggleIcon" class="fa-solid fa-arrow-left"></i>
      </button>
    </div>

    <nav class="navigation">
    <ul id="staticMenu">
        <li class="nav-item"><a href="{{ route ('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
        <li class="nav-item"><a href="{{ route ('dashboard.input') }}"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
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
        <!-- PILIH KATEGORI -->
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

  <!-- MAIN CONTENT -->
  <div class="content-wrapper">

    <header class="header">
      <h1 class="header-title">Lost and Found</h1>

      <div class="profile-dropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder" alt="Profile" />
          <span id="roleName">SuperAdmin</span>
          <i class="fa-solid fa-caret-down dropdown-arrow"></i>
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

    <main class="unit-sarana-page">

      <!-- 3 TOMBOL -->
      <section class="dashboard-actions">
        <div class="action-buttons">
          <!-- <button class="btn btn-filter" onclick="openFilterModal()">Range date</button>
          <button class="btn btn-sync" onclick="openSyncModal()">Sync data</button> -->
          <button class="btn btn-color" onclick="openColorModal()">Change chart colors</button>
        </div>
      </section>

      <!-- GRAFIK -->
      <section class="lostfound-charts">

        <div class="chart-card resizable">
          <h3>Rekap Lost and Found Tahunan</h3>
          <canvas id="chartTahunan"></canvas>
          <div class="resize-handle"></div>
        </div>

        <div class="chart-row">

          <div class="chart-card half resizable">
            <h3>Tren Harian Lost and Found</h3>
            <div class="chart-fixed">
              <canvas id="chartHarian"></canvas>
            </div>
            <div class="resize-handle"></div>
          </div>

          <div class="chart-card half resizable">
            <h3>Top KA Lost and Found</h3>
            <div class="chart-fixed">
              <canvas id="chartKA"></canvas>
            </div>
            <div class="resize-handle"></div>
          </div>

          <div class="chart-card half resizable">
            <h3>Penemuan Barang di Atas KA</h3>
            <div class="chart-fixed">
              <canvas id="chartKAFound"></canvas>
            </div>
            <div class="resize-handle"></div>
          </div>

        </div>

        <div class="chart-card resizable">
          <h3>Perbandingan Record Count Bulanan</h3>
          <canvas id="chartBulanan"></canvas>
          <div class="resize-handle"></div>
        </div>

      </section>

    </main>
  </div>

  <!-- MODAL KATEGORI -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <p style="font-size:13px; margin-top:-4px; margin-bottom:10px;">
        Pilih kategori yang ingin ditampilkan di sidebar. Bisa lebih dari satu.
      </p>
      <div class="category-list" id="categoryList"></div>
      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- MODAL FILTER -->
  <div id="filterModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Range Date Lost and Found</h2>
      <label class="modal-label">Dari tanggal</label>
      <input type="date" id="filterFrom" class="modal-input" />
      <label class="modal-label">Sampai tanggal</label>
      <input type="date" id="filterTo" class="modal-input" />
      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeFilterModal()">Batal</button>
        <button class="modal-apply" onclick="applyFilterData()">Terapkan</button>
      </div>
    </div>
  </div>

  <!-- MODAL SYNC -->
  <div id="syncModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Sync Data Lost and Found</h2>
      <div id="syncLoading" class="sync-loading">
        <div class="spinner"></div>
        <span>Menyinkronkan data...</span>
      </div>
      <div id="syncDone" style="display:none; margin-top:12px;">
      
      </div>
      <div class="modal-actions">
        <button class="modal-apply" onclick="closeSyncModal()">Tutup</button>
      </div>
    </div>
  </div>

  <!-- MODAL WARNA -->
  <div id="colorModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Change Chart Colors</h2>

      <div class="color-row">
        <span>Temuan barang:</span>
        <input type="color" id="colorTemuan" />
      </div>

      <div class="color-row">
        <span>Kehilangan barang:</span>
        <input type="color" id="colorKehilangan" />
      </div>

      <div class="color-row">
        <span>Penemuan barang di kereta:</span>
        <input type="color" id="colorKereta" />
      </div>

      <div class="color-row">
        <span>Barang tertinggal:</span>
        <input type="color" id="colorTertinggal" />
      </div>

      <div class="color-row">
        <span>Record Count (tahun sebelumnya):</span>
        <input type="color" id="colorPrev" />
      </div>

      <div class="color-row">
        <span>Record Count (tahun berjalan):</span>
        <input type="color" id="colorCurr" />
      </div>

      <div class="modal-actions">
        <button class="modal-cancel" type="button" onclick="resetColorSettings()">Reset Default</button>
        <button class="modal-apply" type="button" onclick="saveColorSettings()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- SCRIPTS -->
  <script src="../js/sidebar-categories.js"></script>
  <script src="../js/lost-and-found.js"></script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
</body>
</html>
