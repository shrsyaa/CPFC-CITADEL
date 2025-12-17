<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kesehatan - Dashboard</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
  /* PROFILE DROPDOWN */
  .profile-dropdown{
    position:relative;
    z-index:9999;
  }
  .user-profile{
    display:flex;
    align-items:center;
    gap:8px;
    padding:6px 12px;
    border-radius:10px;
    cursor:pointer;
    transition:.2s;
  }
  .user-profile:hover{
    background:rgba(0,0,0,.05);
  }
  .dropdown-arrow{font-size:14px;}
  .dropdown-menu{
    position:absolute;
    top:48px;
    right:0;
    width:180px;
    background:#fff;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.12);
    display:none;
    flex-direction:column;
    padding:6px 0;
    overflow:hidden;
  }
  .dropdown-menu.show{display:flex;}
  .dropdown-item{
    padding:10px 18px;
    font-size:14px;
    font-weight:500;
    color:#2D2A6C;
    border:none;
    background:none;
    text-align:left;
    cursor:pointer;
  }
  .dropdown-item:hover{background:#f5f5f7;}
  .dropdown-item.logout{color:#E53935;font-weight:600;}

  /* 4 TOMBOL ATAS */
  .dashboard-actions{
    display:flex;
    justify-content:center;
    align-items:center;
    margin-bottom:18px;
    gap:16px;
  }
  .dashboard-actions .logo-group{
    display:flex;
    align-items:center;
    gap:10px;
  }
  .dashboard-actions .action-buttons{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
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
  .btn-category{ background:#2D2A6C; }
  .btn-filter  { background:#4B7BEC; }
  .btn-sync    { background:#20BF6B; }
  .btn-color   { background:#E67E22; }

  /* MODAL KATEGORI */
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
    background:#fff;
    border-radius:15px;
    padding:25px;
    box-shadow:0 5px 25px rgba(0,0,0,.15);
  }
  .modal-title{
    font-size:19px;
    font-weight:700;
    color:#2D2A6C;
    margin-bottom:12px;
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
  .category-option:hover{background:#EDEBFF;}
  .category-option input[type="checkbox"]{
    width:16px;
    height:16px;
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

  /* MODAL SIMPLE (FILTER / SYNC / WARNA) */
  .us-modal-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.35);
    display:none;
    justify-content:center;
    align-items:center;
    backdrop-filter:blur(3px);
    z-index:9999;
  }
  .us-modal-overlay.show{display:flex;}
  .us-modal-box{
    width:360px;
    max-width:90%;
    background:#fff;
    border-radius:14px;
    padding:22px;
    box-shadow:0 8px 30px rgba(0,0,0,.25);
    text-align:center;
    font-size:14px;
  }
  .us-field{
    text-align:left;
    margin:10px 0;
    font-size:13px;
  }
  .us-field label{
    display:block;
    margin-bottom:4px;
    font-weight:600;
  }
  .us-field input{
    width:100%;
    padding:6px 8px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:13px;
  }
  .us-modal-actions{
    margin-top:14px;
    display:flex;
    justify-content:flex-end;
    gap:8px;
  }
  .us-btn{
    padding:7px 14px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-weight:600;
    font-size:13px;
  }
  .us-btn-primary{
    background:#2D2A6C;
    color:#fff;
  }

  .color-row-k{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin:6px 0;
    font-size:13px;
  }
  .color-row-k span{
    flex:1;
    text-align:left;
  }
  .color-row-k input[type="color"]{
    width:52px;
    height:32px;
    border-radius:8px;
    border:1px solid #ccc;
    padding:0;
    background:#fff;
    cursor:pointer;
  }

  /* SYNC LOADING (SPINNER) */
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
  @keyframes spin{
    to{ transform:rotate(360deg); }
  }

  /* LAYOUT KESEHATAN */
  .kesehatan-page{
    padding:100px 28px 28px;
  }

  /* FLEX GRID + WRAP (BIAR KARTU LAIN TURUN SAAT DI-RESIZE) */
  .kesehatan-grid-top,
  .kesehatan-grid-bottom{
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    align-items:stretch;
  }

  /* jarak vertikal antar blok grid */
  .kesehatan-grid-top{
    margin-bottom:24px;   /* jarak ke grid bawah */
  }
  .kesehatan-grid-bottom{
    margin-top:4px;
  }

  /* lebar default kartu */
  .kesehatan-grid-top > .k-card{
    flex:1 1 320px;
    min-width:260px;
  }

  .kesehatan-grid-bottom > .k-card{
    min-width:260px;
  }
  /* bawah: kira-kira 2:1 */
  #cardTrend{ flex:2 1 420px; }
  #cardBarTahunan{ flex:1 1 260px; }

  .k-card{
    background:#ffffff;
    border-radius:18px;
    padding:10px 14px 14px;
    box-shadow:0 10px 25px rgba(0,0,0,.20);
    display:flex;
    flex-direction:column;
    position:relative;
  }
  .k-chart-title{
    font-size:14px;
    font-weight:700;
    color:#2D2A6C;
    margin-bottom:6px;
  }
  .k-chart-body{
    flex:1;
    min-height:220px;
    position:relative;
  }
  .k-chart-body canvas{
    width:100% !important;
    height:100% !important;
  }

  /* header card + toggle tipe chart */
  .k-card-header-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:8px;
    margin-bottom:6px;
  }
  .k-chart-toggle{
    display:inline-flex;
    border-radius:999px;
    padding:2px;
    background:#f0f0ff;
    gap:2px;
  }
  .k-toggle-btn{
    border:none;
    background:transparent;
    padding:4px 10px;
    border-radius:999px;
    font-size:11px;
    font-weight:600;
    color:#2D2A6C;
    cursor:pointer;
  }
  .k-toggle-btn.k-toggle-active{
    background:#2D2A6C;
    color:#fff;
  }

  /* TABLE KESEHATAN */
  .khealth-table-wrap{
    flex:1;
    border-radius:14px;
    overflow:hidden;
  }
  .khealth-table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
  }
  .khealth-table thead th{
    background:#f3f3f3;
    padding:8px 10px;
    text-align:left;
    font-weight:600;
    color:#333;
    border-bottom:1px solid #e0e0e0;
  }
  .khealth-table tbody td{
    padding:7px 10px;
    border-bottom:1px solid #f0f0f0;
    background:#ffffff;
  }

  /* RESIZABLE CARD */
  .k-resizable-card{
    min-width:260px;
  }
  .k-resize-handle{
    position:absolute;
    width:22px;
    height:22px;
    right:6px;
    bottom:6px;
    cursor:se-resize;
    pointer-events:auto;
  }
  .k-resize-handle::before,
  .k-resize-handle::after{
    content:"";
    position:absolute;
    background:#1F237A;
    border-radius:2px;
  }
  .k-resize-handle::before{
    left:4px;
    right:0;
    bottom:0;
    height:3px;
  }
  .k-resize-handle::after{
    right:0;
    top:4px;
    bottom:0;
    width:3px;
  }

  /* SIDEBAR PILIH KATEGORI (MODEL BARU) */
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

  .sidebar-category-manage{
    border-bottom:1px solid #eee;
  }

  /* TOMBOL X SEDERHANA */
  .sidebar-category-remove{
    font-size:16px;
    color:#2D2A6C;
    background:none;
    border:none;
    padding:0;
    cursor:pointer;
    line-height:1;
  }
  .sidebar-category-remove:hover{
    color:#1b1850;
  }

  .sidebar-category-item.active{
    background:#2D2A6C;
    color:#fff;
  }
  .sidebar-category-item.active i,
  .sidebar-category-item.active .sidebar-category-remove{
    color:#fff;
  }
  .sidebar-category-item.active .sidebar-category-remove:hover{
    color:#eee;
  }

  /* RESPONSIVE */
  @media (max-width: 1024px){
    .kesehatan-grid-top > .k-card,
    .kesehatan-grid-bottom > .k-card{
      flex:1 1 100%;
    }
  }
  @media (max-width: 768px){
    .dashboard-actions{
      flex-direction:column;
      gap:12px;
    }
    .dashboard-actions .action-buttons{
      flex-wrap:wrap;
      width:100%;
    }
    .kesehatan-page{
      padding:90px 12px 20px;
    }
    .header{
      width:100%;
      padding:14px !important;
      display:flex !important;
      flex-direction:row !important;
      justify-content:space-between !important;
      align-items:center !important;
      gap:0 !important;
    }
  }
  </style>
</head>

<body>
  <!-- SIDEBAR -->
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

  <!-- CONTENT -->
  <div class="content-wrapper">
    <header class="header">
      <h1 class="header-title">Kesehatan</h1>

      <div class="profile-dropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder" alt="Profile">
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

    <main class="kesehatan-page">

      <!-- 4 TOMBOL -->
      <section class="dashboard-actions">
        <div class="logo-group"></div>
        <div class="action-buttons">
          <!-- <button class="btn btn-filter" id="btnFilterData">Range date</button>
          <button class="btn btn-sync" id="btnSyncData">Sync data</button> -->
          <button class="btn btn-color" id="btnColorTheme">Change Chart Color</button>
        </div>
      </section>

      <!-- GRID ATAS -->
      <section class="kesehatan-grid-top">
        <div class="k-card k-resizable-card" id="cardTopKiri">
          <div class="k-chart-title">Top 5 KA / Kota (kiri)</div>
          <div class="k-chart-body">
            <canvas id="chartTopLeft"></canvas>
          </div>
          <div class="k-resize-handle"></div>
        </div>

        <div class="k-card k-resizable-card" id="cardTopTengah">
          <div class="k-chart-title">Top 5 KA (tengah)</div>
          <div class="k-chart-body">
            <canvas id="chartTopMiddle"></canvas>
          </div>
          <div class="k-resize-handle"></div>
        </div>

        <div class="k-card" id="cardTopKanan">
          <div class="k-chart-title">Daftar KA dan Stasiun</div>
          <div class="khealth-table-wrap">
            <table class="khealth-table">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>Kereta Api</th>
                  <th>Stasiun</th>
                </tr>
              </thead>
              <tbody id="kesehatanTableBody">
                <!-- DIISI OLEH kesehatan.js -->
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- GRID BAWAH -->
      <section class="kesehatan-grid-bottom">
        <div class="k-card k-resizable-card" id="cardTrend">
          <div class="k-card-header-row">
            <div class="k-chart-title">Trend laporan kesehatan per bulan</div>
            <div class="k-chart-toggle" id="trendToggle">
              <button type="button" class="k-toggle-btn k-toggle-active" data-type="line">Line</button>
              <button type="button" class="k-toggle-btn" data-type="bar">Bar</button>
            </div>
          </div>
          <div class="k-chart-body">
            <canvas id="chartTrendKesehatan"></canvas>
          </div>
          <div class="k-resize-handle"></div>
        </div>

        <div class="k-card k-resizable-card" id="cardBarTahunan">
          <div class="k-chart-title">Total laporan per tahun</div>
          <div class="k-chart-body">
            <canvas id="chartYearKesehatan"></canvas>
          </div>
          <div class="k-resize-handle"></div>
        </div>
      </section>

    </main>
  </div>

  <!-- MODAL KATEGORI -->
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

  <!-- MODAL FILTER -->
  <div id="kFilterModal" class="us-modal-overlay">
    <div class="us-modal-box">
      <h3>Range Date</h3>
      <div class="us-field">
        <label>Dari tanggal</label>
        <input type="date" id="filterFrom">
      </div>
      <div class="us-field">
        <label>Sampai tanggal</label>
        <input type="date" id="filterTo">
      </div>
      <div class="us-modal-actions">
        <button class="us-btn us-btn-close" data-close="kFilterModal">Batal</button>
        <button class="us-btn us-btn-primary us-btn-close" data-close="kFilterModal">Terapkan</button>
      </div>
    </div>
  </div>

  <!-- MODAL SYNC (DENGAN LOADING) -->
  <div id="kSyncModal" class="us-modal-overlay">
    <div class="us-modal-box">
      <h3>Sync Data</h3>
      <div id="kSyncLoading" class="sync-loading">
        <div class="spinner"></div>
        <span>Menyinkronkan data...</span>
      </div>
      <p>Data berhasil disinkronkan.</p>
      <div id="kSyncDone" style="display:none;margin-top:12px;">
      </div>
      <div class="us-modal-actions">
        <button class="us-btn us-btn-primary us-btn-close" data-close="kSyncModal">Tutup</button>
      </div>
    </div>
  </div>

  <!-- MODAL WARNA GRAFIK (6 SERIES) -->
  <div id="kColorModal" class="us-modal-overlay">
    <div class="us-modal-box">
      <h3>Change Chart Color</h3>

      <div class="color-row-k">
        <span>Top 5 Kota / Stasiun</span>
        <input type="color" id="colorTopLeft">
      </div>
      <div class="color-row-k">
        <span>Top 5 KA</span>
        <input type="color" id="colorTopMiddle">
      </div>
      <div class="color-row-k">
        <span>Trend - tahun sebelumnya</span>
        <input type="color" id="colorTrendPrev">
      </div>
      <div class="color-row-k">
        <span>Trend - tahun berjalan</span>
        <input type="color" id="colorTrendCurr">
      </div>
      <div class="color-row-k">
        <span>Total per tahun - tahun sebelumnya</span>
        <input type="color" id="colorYearPrev">
      </div>
      <div class="color-row-k">
        <span>Total per tahun - tahun berjalan</span>
        <input type="color" id="colorYearCurr">
      </div>

      <div class="us-modal-actions">
        <button class="us-btn us-btn-close" data-close="kColorModal">Batal</button>
        <button class="us-btn us-btn-primary" id="kSaveColors">Simpan</button>
      </div>
    </div>
  </div>

  <!-- GLOBAL SIDEBAR CATEGORY SYSTEM -->
  <script src="{{ asset('js/sidebar-categories.js') }}"></script>
<script src="{{ asset('js/kesehatan.js') }}"></script>
<script src="{{ asset('js/auth.js') }}"></script>

  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
</body>
</html>
