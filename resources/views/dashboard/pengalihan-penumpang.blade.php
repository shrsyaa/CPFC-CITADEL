<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengalihan Penumpang - Dashboard</title>

   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- Chart.js + DataLabels -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <style>
    /* ================= PROFILE ================= */
    .profile-dropdown{ position:relative; z-index:9999; }
    .user-profile{
      display:flex; align-items:center; gap:8px;
      padding:6px 12px; border-radius:10px;
      cursor:pointer; transition:.2s;
    }
    .user-profile:hover{ background:rgba(0,0,0,.05); }
    .dropdown-menu{
      position:absolute; top:48px; right:0;
      width:180px; background:#fff; border-radius:12px;
      box-shadow:0 4px 12px rgba(0,0,0,.12);
      display:none; flex-direction:column; padding:6px 0;
    }
    .dropdown-menu.show{display:flex;}
    .dropdown-item{
      padding:10px 18px; font-size:14px; font-weight:500;
      color:#2D2A6C; cursor:pointer; border:none; text-align:left; background:none;
    }
    .dropdown-item:hover{background:#f5f5f7;}
    .dropdown-item.logout{color:#E53935;font-weight:600;}

    /* ================= SIDEBAR CATEGORY ================= */
    .sidebar-category-wrapper{ margin-top:12px; }
    .nav-category-toggle{ display:flex; align-items:center; gap:10px; }
    .nav-category-toggle .caret{ margin-left:auto; font-size:11px; }
    .sidebar-category-dropdown{
      margin-top:8px; background:#fff; border-radius:18px;
      box-shadow:0 6px 18px rgba(0,0,0,.18);
      padding:0; display:none; width:100%; overflow:hidden;
    }
    .sidebar-category-dropdown.show{ display:block; }
    .sidebar-category-dropdown ul{ list-style:none; margin:0; padding:0; }
    .sidebar-category-item{
      width:100%; padding:10px 18px; background:none; border:none;
      text-align:left; font-size:13px; cursor:pointer; color:#2D2A6C;
      display:flex; align-items:center; gap:8px; box-sizing:border-box;
    }
    .sidebar-category-item:hover{ background:#EDEBFF; }
    .sidebar-category-item span{ flex:1; }
    .sidebar-category-remove{
      font-size:16px; border:none; background:transparent;
      cursor:pointer; color:#2D2A6C;
    }
    .sidebar-category-remove:hover{ color:#E74C3C; }
    .sidebar-category-manage{ border-bottom:1px solid #eee; }
    .sidebar-category-item.active{ background:#2D2A6C; color:#fff; }
    .sidebar-category-item.active .sidebar-category-remove{ color:#fff; }
    .sidebar-category-item.active .sidebar-category-remove:hover{ color:#FFE0E0; }

    /* ================= LAYOUT CHART (BALIK KE LAMA) ================= */
    .pengalihan-bottom{
      margin-top:24px;
      display:flex;
      flex-wrap:wrap;
      gap:24px;
      align-items:flex-start;

      /* penting: jangan center, harus start kiri */
      justify-content:flex-start;
    }

    /* ini bantu biar flex item boleh ngecil dan ga “dorong” ke sidebar */
    .content-wrapper, .pengalihan-page, .pengalihan-bottom { min-width:0; }

    .pengalihan-card{
      background:#fff;
      border-radius:18px;
      padding:14px 18px 18px;
      box-shadow:0 4px 18px rgba(0,0,0,0.08);
      position:relative;

      /* balik ke lama */
      flex:1 1 380px;
      min-width:260px;
      box-sizing:border-box;
    }
    .pengalihan-card.resizable{
      overflow:hidden;
      min-width:260px;
      min-height:260px;
    }
    .pengalihan-card h3{
      font-size:15px;
      font-weight:600;
      color:#2D2A6C;
      margin-bottom:10px;
    }

    .chart-wrapper{
      position:absolute;
      left:18px;
      right:18px;
      top:40px;
      bottom:0;
      box-sizing:border-box;
    }
    .chart-wrapper canvas{
      width:100% !important;
      height:100% !important;
      display:block;
    }

    /* ================= RESIZE HANDLE ================= */
    .resize-handle{
      position:absolute;
      width:18px;
      height:18px;
      right:8px;
      bottom:8px;
      cursor:se-resize;
      background:transparent;
      z-index:20;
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

    /* ================= MODAL ================= */
    .modal-overlay{
      position:fixed;
      inset:0;
      background:rgba(0,0,0,.35);
      backdrop-filter:blur(3px);
      display:none;
      justify-content:center;
      align-items:center;
      z-index:9999;
    }
    .modal-overlay.show{display:flex;}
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
    .modal-actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      margin-top:18px;
    }
    .modal-cancel{
      background:#ccc;
      padding:8px 16px;
      border-radius:8px;
      border:none;
      cursor:pointer;
      font-weight:600;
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

    /* ================= MODAL SYNC ================= */
    .us-modal-box{
      width:360px;
      max-width:90%;
      background:#fff;
      border-radius:15px;
      padding:18px 20px;
      box-shadow:0 8px 30px rgba(0,0,0,.25);
      font-size:13px;
    }
    .us-modal-title{
      font-size:19px;
      font-weight:700;
      color:#2D2A6C;
      margin-bottom:12px;
    }
    .us-modal-actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      margin-top:16px;
    }
    .us-btn{
      padding:8px 16px;
      border-radius:10px;
      border:none;
      font-weight:600;
      cursor:pointer;
      font-size:14px;
    }
    .us-btn-primary{ background:#2D2A6C; color:#fff; }
    .sync-loading{
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:8px;
      font-size:14px;
      margin-top:4px;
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

    /* ================= MODAL WARNA (SIMPEL SESUAI MAUMU) ================= */
    .color-modal-overlay{
      position:fixed;
      inset:0;
      background:rgba(0,0,0,.35);
      display:none;
      justify-content:center;
      align-items:center;
      backdrop-filter:blur(3px);
      z-index:9999;
    }
    .color-modal-overlay.show{display:flex;}
    .color-modal-box{
      width:380px;
      max-width:90%;
      background:#fff;
      border-radius:16px;
      padding:22px 22px 18px;
      box-shadow:0 8px 30px rgba(0,0,0,.25);
      font-size:14px;
    }
    .color-modal-box h3{
      font-size:18px;
      font-weight:700;
      color:#2D2A6C;
      margin-bottom:14px;
    }
    .color-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin:10px 0;
      font-size:13px;
      color:#2D2A6C;
      font-weight:600;
    }
    .color-row input[type="color"]{
      width:58px;
      height:30px;
      border:none;
      border-radius:8px;
      cursor:pointer;
      background:transparent;
    }
    .color-modal-actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      margin-top:16px;
    }
    .color-btn{
      padding:8px 16px;
      border-radius:10px;
      border:none;
      font-weight:700;
      cursor:pointer;
      font-size:14px;
    }
    .color-btn-close{ background:#ccc; }
    .color-btn-save{ background:#2D2A6C; color:#fff; }

    /* ================= CHART TYPE DROPDOWN (GRAFIK 4) ================= */
    .chart-type-control{
      position:absolute;
      top:10px;
      right:20px;
      z-index:10;
      font-size:13px;
    }
    .chart-type-button{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:4px 10px;
      border-radius:999px;
      border:1px solid #ddd;
      background:#fff;
      cursor:pointer;
      font-size:13px;
      box-shadow:0 1px 3px rgba(15,23,42,.12);
    }
    .chart-type-button span{ font-weight:500; }
    .chart-type-button i{ font-size:10px; }
    .chart-type-menu{
      position:absolute;
      top:32px;
      right:0;
      min-width:110px;
      background:#fff;
      border-radius:12px;
      box-shadow:0 8px 20px rgba(15,23,42,.18);
      padding:6px 0;
      display:none;
    }
    .chart-type-menu.show{ display:block; }
    .chart-type-item{
      padding:6px 14px;
      font-size:13px;
      cursor:pointer;
      white-space:nowrap;
    }
    .chart-type-item:hover{ background:#F3F4FF; }
    .chart-type-item.active{ font-weight:600; color:#2D2A6C; }
  </style>
</head>

<body>
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="logo-container">
        <a href="index.html"><img src="../img/cpfcLogoNoBG.png" class="logo" alt="Logo"></a>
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

  <!-- MAIN WRAPPER -->
  <div class="content-wrapper">
    <header class="header">
      <h1 class="header-title">Pengalihan Penumpang</h1>

      <div class="profile-dropdown" id="roleDropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder">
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

    <main class="pengalihan-page">
      <!-- TOMBOL ATAS -->
      <section class="dashboard-actions">
        <div class="logo-group"></div>
        <div class="action-buttons">
          <!-- <button class="btn btn-sync" onclick="openSyncModal()">Sync data</button> -->
          <button class="btn btn-color" id="btnChangeColors">Change chart colors</button>
        </div>
      </section>

      <!-- FILTER -->
      <div class="filter-container">
        <input type="text" placeholder="Cari alasan pengalihan" class="search-input" />
        <div class="date-filter">
          <input type="date" class="date-input" />
          <span class="dash">—</span>
          <input type="date" class="date-input" />
        </div>
        <button class="apply-btn">Terapkan</button>
      </div>

      <!-- 4 CHART (MODEL LAMA) -->
      <section class="pengalihan-bottom">
        <div class="pengalihan-card resizable">
          <h3>Alasan Pengalihan Penumpang</h3>
          <div class="chart-wrapper"><canvas id="pengalihanPie"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <div class="pengalihan-card resizable">
          <h3>Stasiun dengan Pengalihan Terbanyak</h3>
          <div class="chart-wrapper"><canvas id="stasiunBar"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <div class="pengalihan-card resizable">
          <h3>Nomor KA dengan Pengalihan Terbanyak</h3>
          <div class="chart-wrapper"><canvas id="nomorBar"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <div class="pengalihan-card resizable">
          <h3>Jumlah Kejadian per Bulan</h3>

          <div class="chart-type-control">
            <button type="button" id="chartTypeButton" class="chart-type-button">
              <span id="chartTypeLabel">Bar</span>
              <i class="fa-solid fa-caret-down"></i>
            </button>
            <div id="chartTypeMenu" class="chart-type-menu">
              <div class="chart-type-item active" data-type="bar">Bar</div>
              <div class="chart-type-item" data-type="line">Line</div>
            </div>
          </div>

          <div class="chart-wrapper"><canvas id="kejadianLine"></canvas></div>
          <div class="resize-handle"></div>
        </div>
      </section>
    </main>
  </div>

  <!-- MODAL KATEGORI SIDEBAR -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <p style="font-size:13px;color:#555;margin-top:-6px;margin-bottom:10px;">
        Pilih kategori yang ingin ditampilkan di sidebar. Bisa lebih dari satu.
      </p>
      <div class="category-list" id="categoryList"></div>
      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- MODAL SYNC -->
  <div id="syncModal" class="modal-overlay">
    <div class="us-modal-box">
      <h2 class="us-modal-title">Sync Data Pengalihan</h2>

      <div id="syncLoading" class="sync-loading">
        <div class="spinner"></div>
        <span>Menyinkronkan data pengalihan penumpang...</span>
      </div>
      <div id="syncDone" style="display:none;font-size:14px;">
      </div>

      <div class="us-modal-actions">
        <button class="us-btn us-btn-primary" onclick="closeSyncModal()">Tutup</button>
      </div>
    </div>
  </div>

  <!-- MODAL WARNA (SIMPEL) -->
  <div class="color-modal-overlay" id="colorModal">
    <div class="color-modal-box">
      <h3>Change Chart Colors</h3>

      <div class="color-row">
        <span>Alasan Pengalihan</span>
        <input type="color" id="colorAlasan">
      </div>

      <div class="color-row">
        <span>Stasiun Terbanyak</span>
        <input type="color" id="colorStasiun">
      </div>

      <div class="color-row">
        <span>Nomor KA Terbanyak</span>
        <input type="color" id="colorNomor">
      </div>

      <div class="color-row" style="margin-top:14px;">
        <span>Jumlah Kejadian per Bulan (2024)</span>
        <input type="color" id="colorLine2024">
      </div>

      <div class="color-row">
        <span>Jumlah Kejadian per Bulan (2025)</span>
        <input type="color" id="colorLine2025">
      </div>

      <div class="color-modal-actions">
        <button class="color-btn color-btn-close" id="btnColorCancel">Batal</button>
        <button class="color-btn color-btn-save" id="btnColorSave">Simpan</button>
      </div>
    </div>
  </div>

  <script src="../js/sidebar-categories.js"></script>
  <script src="../js/pengalihan-penumpang.js"></script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
</body>
</html>
