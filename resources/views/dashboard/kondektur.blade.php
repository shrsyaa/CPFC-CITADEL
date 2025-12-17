<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kondektur - Dashboard</title>

  <!-- GLOBAL CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Chart.js + Datalabels -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <style>
    /* =========================================
       PROFILE DROPDOWN
    ========================================= */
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

    /* =========================================
       SIDEBAR: PILIH KATEGORI (SAMA UNIT SARANA)
    ========================================= */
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
    .sidebar-category-dropdown.show{display:block;}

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
    .sidebar-category-item.active .sidebar-category-remove:hover{
      color:#FFE0E0;
    }

    /* =========================================
       TOMBOL ACTION ATAS
    ========================================= */
    .dashboard-actions{
      display:flex;
      justify-content:center;
      align-items:center;
      margin-bottom:18px;
      gap:16px;
    }
    .dashboard-actions .logo-group{display:flex;align-items:center;gap:10px;}
    .dashboard-actions .action-buttons{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      justify-content:center;
    }

    /* =========================================
       MODAL KATEGORI SIDEBAR
    ========================================= */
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
      font-size:14px;
    }
    .modal-title{
      font-size:19px;
      font-weight:700;
      color:#2D2A6C;
      margin-bottom:10px;
    }
    .modal-desc{
      font-size:13px;
      color:#555;
      margin-bottom:8px;
    }
    .category-list{
      margin-top:6px;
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
    .modal-cancel,
    .modal-apply{
      padding:8px 16px;
      border-radius:8px;
      border:none;
      font-weight:600;
      cursor:pointer;
      font-size:14px;
    }
    .modal-cancel{background:#ccc;}
    .modal-apply{
      background:#2D2A6C;
      color:#fff;
    }

    /* =========================================
       MODAL FILTER / SYNC / COLOR (KONDEKTUR)
    ========================================= */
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
    .us-field{
      display:flex;
      flex-direction:column;
      gap:4px;
      margin-bottom:10px;
      font-size:13px;
    }
    .us-field label{
      font-weight:600;
      color:#2D2A6C;
    }
    .us-field input[type="date"]{
      padding:6px 8px;
      border-radius:8px;
      border:1px solid #bbb;
      font-size:13px;
      box-sizing:border-box;
      width:100%;
    }

    .us-field-color{
      flex-direction:row;
      align-items:center;
      justify-content:space-between;
      gap:10px;
      margin-bottom:8px;
    }
    .us-field-color label{
      margin:0;
      flex:1;
    }
    .us-field-color input[type="color"]{
      width: 40px;        /* lebih lebar */
      height: 40px;       /* jadi persegi */
      padding: 0;
      border-radius: 10px;
      border: 1px solid #ccc;
      cursor: pointer;
      box-sizing: border-box;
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
    .us-btn-cancel{background:#ccc;}
    .us-btn-primary{
      background:#2D2A6C;
      color:#fff;
    }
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
      to{transform:rotate(360deg);}
    }

    /* =========================================
       KONDEKTUR LAYOUT
    ========================================= */
    .kondektur-page{
      padding:100px 28px 28px;
    }
    .kondektur-layout{
      display:flex;
      gap:18px;
      align-items:flex-start;
    }
    .kondektur-main{
      flex:1;
      min-width:0;
    }

    /* =========================================
       FILTER ROW + CHIP
    ========================================= */
    .kondektur-filter-row-wrapper{
      display:flex;
      justify-content:space-between;
      gap:12px;
      align-items:flex-start;
      margin:16px 0 10px;
    }
    .kondektur-filter-row{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
    }

    .filter-chip-wrapper{
      position:relative;
    }
    .filter-chip{
      border:2px solid #001BB7;
      padding:6px 14px;
      border-radius:999px;
      font-size:13px;
      font-weight:600;
      color:#001BB7;
      display:flex;
      align-items:center;
      gap:8px;
      cursor:pointer;
      background:#fff;
      transition:background .15s, border-color .15s, color .15s;
    }
    .filter-chip i{
      font-size:12px;
    }
    .filter-chip.chip-active{
      background:#2D2A6C;
      color:#fff;
      border-color:#2D2A6C;
    }
    .filter-chip.chip-active i{
      transform:rotate(180deg);
    }
    .chip-clear{
      display:none;
      font-size:12px;
      font-weight:700;
      cursor:pointer;
    }
    .filter-chip.chip-active .chip-clear{
      display:inline-block;
    }

    .chip-dropdown{
      position:absolute;
      top:calc(100% + 6px);
      left:0;
      min-width:200px;
      background:#fff;
      box-shadow:0 6px 18px rgba(0,0,0,.15);
      border-radius:10px;
      padding:8px 10px;
      font-size:13px;
      max-height:230px;
      overflow-y:auto;
      box-sizing:border-box;
      display:none;
      z-index:50;
    }
    .chip-dropdown.show{display:block;}
    .chip-dropdown-title{
      font-weight:600;
      color:#2D2A6C;
      margin-bottom:6px;
    }
    .chip-search-input{
      width:100%;
      padding:6px 8px;
      margin-bottom:6px;
      border-radius:8px;
      border:1px solid #ccc;
      font-size:12px;
    }
    .chip-dropdown-option{
      padding:6px 6px;
      border-radius:8px;
      cursor:pointer;
      white-space:nowrap;
      text-overflow:ellipsis;
      overflow:hidden;
    }
    .chip-dropdown-option:hover{
      background:#EDEBFF;
    }
    .chip-dropdown-option-all{
      font-weight:600;
      margin-bottom:2px;
    }

    /* =========================================
       GRID GRAFIK (RESIZABLE) – DI ATAS TABEL
    ========================================= */
    .kondektur-charts-grid{
      margin-top:18px;
      margin-bottom:10px;
      display:flex;
      flex-wrap:wrap;
      gap:16px;
      align-items:stretch;
    }
    .k-resizable-card{
      background:#ffffff;
      border-radius:16px;
      padding:10px 14px 14px;
      box-shadow:0 8px 20px rgba(0,0,0,.16);
      flex:1 1 260px;
      min-width:220px;
      position:relative;
      display:flex;
      flex-direction:column;
    }
    .k-trend-card{
      flex-basis:100%;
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

    /* =========================================
       TABLE CARD (DI BAWAH GRAFIK)
    ========================================= */
    .k-table-card{
      background:#ffffff;
      border-radius:18px;
      padding:16px 16px 12px;
      box-shadow:0 10px 25px rgba(0,0,0,.20);
    }
    .kondektur-table-wrap{
      background:#ffffff;
      border-radius:14px;
      overflow:hidden;
      margin-bottom:0;
      overflow-x:auto;
      -webkit-overflow-scrolling:touch;
    }
    .kondektur-table{
      width:100%;
      border-collapse:collapse;
      font-size:13px;
      min-width:720px;
    }
    .kondektur-table thead th{
      background:#f3f3f3;
      padding:8px 10px;
      text-align:left;
      font-weight:600;
      color:#333;
      border-bottom:1px solid #e0e0e0;
    }
    .kondektur-table tbody td{
      padding:7px 10px;
      border-bottom:1px solid #f0f0f0;
      background:#ffffff;
    }

    /* =========================================
       RIGHT STATS COLUMN
    ========================================= */
    .kondektur-stats-column{
      width:230px;
      max-width:230px;
      display:flex;
      flex-direction:column;
      gap:10px;
    }
    .btn-update-status{
      background:#FF7A00;
      color:#ffffff;
      border-radius:16px;
      padding:10px 12px;
      font-size:14px;
      font-weight:700;
      border:none;
      cursor:pointer;
      box-shadow:0 8px 18px rgba(0,0,0,.18);
      text-transform:uppercase;
    }
    .stats-stack{
      display:flex;
      flex-direction:column;
      gap:8px;
    }
    .stat-box-k{
      background:#001BB7;
      color:#ffffff;
      border-radius:16px;
      padding:10px 12px;
      text-align:center;
      font-size:13px;
      box-shadow:0 8px 18px rgba(0,0,0,.25);
    }
    .stat-box-k .label{
      font-weight:500;
      margin-bottom:4px;
    }
    .stat-box-k .value{
      font-size:20px;
      font-weight:700;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */
    @media (max-width: 1024px){
      .kondektur-layout{
        flex-direction:column;
      }
      .kondektur-stats-column{
        width:100%;
        max-width:none;
        flex-direction:row;
        flex-wrap:wrap;
      }
      .btn-update-status{
        width:100%;
      }
      .stats-stack{
        flex-direction:row;
        flex-wrap:wrap;
      }
      .stat-box-k{
        flex:1 1 150px;
      }
    }
    @media (max-width: 992px){
      .kondektur-filter-row{
        gap:6px;
      }
      .kondektur-table{
        min-width:650px;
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
      .k-resizable-card{
        flex:1 1 100% !important;
        min-width:100% !important;
      }
      .kondektur-page{
        padding:90px 12px 20px;
      }
      .header-title{
        font-size:20px;
      }
      .user-profile span{
        font-size:13px;
      }
    }
    @media (max-width: 768px){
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
    #colorModal .us-modal-box{
      max-height:78vh;
      overflow-y:auto;
    }
  </style>
</head>

<body>

  <!-- ====================== SIDEBAR ====================== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="logo-container">
        <a href="index.html">
          <img src="../img/cpfcLogoNoBG.png" alt="Logo" class="logo">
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
        <!-- PILIH KATEGORI (DINAMIS) -->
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

            <!-- kategori dinamis -->
            <ul id="categoryMenu"></ul>
          </div>
        </li>
      </ul>
    </nav>
  </aside>

  <!-- ====================== CONTENT ====================== -->
  <div class="content-wrapper">
    <header class="header">
      <h1 class="header-title">Kondektur</h1>

      <div class="profile-dropdown" id="roleDropdown">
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
    </header>

    <main class="kondektur-page">

      <!-- TOMBOL ACTION (RANGE / SYNC / COLOR) -->
      <section class="dashboard-actions">
        <div class="logo-group"></div>
        <div class="action-buttons">
          <!-- <button class="btn btn-filter" onclick="openFilterModal()">Range data</button>
          <button class="btn btn-sync" onclick="openSyncModal()">Sync data</button> -->
          <button class="btn btn-color" onclick="openColorModal()">Change chart colors</button>
        </div>
      </section>

      <section class="kondektur-layout">

        <!-- KOLOM KIRI: GRAFIK ATAS + FILTER + TABEL -->
        <div class="kondektur-main">

          <!-- GRID GRAFIK RESIZABLE (ATAS) -->
          <section class="kondektur-charts-grid">
            <!-- Close vs Open (Pie) -->
            <div class="k-resizable-card" data-chart="closeOpen">
              <div class="k-chart-title">Close vs Open TT</div>
              <div class="k-chart-body">
                <canvas id="chartCloseOpen"></canvas>
              </div>
              <div class="k-resize-handle"></div>
            </div>

            <!-- Distribusi status (Pie) -->
            <div class="k-resizable-card" data-chart="statusDistrib">
              <div class="k-chart-title">Status tiket (close / assign / pending / dll)</div>
              <div class="k-chart-body">
                <canvas id="chartStatusDistrib"></canvas>
              </div>
              <div class="k-resize-handle"></div>
            </div>

            <!-- Open TT per Daop (Bar) -->
            <div class="k-resizable-card" data-chart="openTT">
              <div class="k-chart-title">Open TT per Daop/Divre</div>
              <div class="k-chart-body">
                <canvas id="chartOpenDaop"></canvas>
              </div>
              <div class="k-resize-handle"></div>
            </div>

            <!-- Top problem (Bar) -->
            <div class="k-resizable-card" data-chart="topProblem">
              <div class="k-chart-title">PIDS kabin, CCTV, informasi, dll</div>
              <div class="k-chart-body">
                <canvas id="chartTopProblem"></canvas>
              </div>
              <div class="k-resize-handle"></div>
            </div>

            <!-- Trend (Line) – full width -->
            <div class="k-resizable-card k-trend-card" data-chart="trend">
              <div class="k-chart-title">Trend progres / unresponed / pending / assign / close</div>
              <div class="k-chart-body">
                <canvas id="chartTrend"></canvas>
              </div>
              <div class="k-resize-handle"></div>
            </div>
          </section>

          <!-- FILTER CHIPS DI BAWAH GRAFIK -->
          <div class="kondektur-filter-row-wrapper">
            <div class="kondektur-filter-row">

              <!-- Status TT Dalyan -->
              <div class="filter-chip-wrapper">
                <div class="filter-chip" id="chipStatusTT">
                  <span class="chip-text" data-default="Status TT Dalyan">Status TT Dalyan</span>
                  <span class="chip-clear">&times;</span>
                  <i class="fa-solid fa-caret-down"></i>
                </div>
                <div class="chip-dropdown" id="dropdownStatusTT"></div>
              </div>

              <!-- No. Seri Sarana -->
              <div class="filter-chip-wrapper">
                <div class="filter-chip" id="chipSeri">
                  <span class="chip-text" data-default="No. Seri Sarana">No. Seri Sarana</span>
                  <span class="chip-clear">&times;</span>
                  <i class="fa-solid fa-caret-down"></i>
                </div>
                <div class="chip-dropdown" id="dropdownSeri"></div>
              </div>

              <!-- Daop / Divre -->
              <div class="filter-chip-wrapper">
                <div class="filter-chip" id="chipDaop">
                  <span class="chip-text" data-default="Daop/Divre">Daop/Divre</span>
                  <span class="chip-clear">&times;</span>
                  <i class="fa-solid fa-caret-down"></i>
                </div>
                <div class="chip-dropdown" id="dropdownDaop"></div>
              </div>

              <!-- Kategori -->
              <div class="filter-chip-wrapper">
                <div class="filter-chip" id="chipKategori">
                  <span class="chip-text" data-default="Kategori">Kategori</span>
                  <span class="chip-clear">&times;</span>
                  <i class="fa-solid fa-caret-down"></i>
                </div>
                <div class="chip-dropdown" id="dropdownKategori"></div>
              </div>

              <!-- Status Respon IT -->
              <div class="filter-chip-wrapper">
                <div class="filter-chip" id="chipStatusRespon">
                  <span class="chip-text" data-default="Status Respon IT">Status Respon IT</span>
                  <span class="chip-clear">&times;</span>
                  <i class="fa-solid fa-caret-down"></i>
                </div>
                <div class="chip-dropdown" id="dropdownStatusRespon"></div>
              </div>

            </div>
          </div>

          <!-- TABEL DI BAWAH FILTER -->
          <section class="k-table-card">
            <div class="kondektur-table-wrap">
              <table class="kondektur-table">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>No. Tiket</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Status TT</th>
                    <th>No. Seri</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- diisi dari JS -->
                </tbody>
              </table>
            </div>
          </section>

        </div>

        <!-- KOLOM KANAN: STATISTIK -->
        <aside class="kondektur-stats-column">
          <button class="btn-update-status">update status TT</button>

          <div class="stats-stack">
            <div class="stats-stack">
              <div class="stat-box-k">
                <div class="label">No. Tiket</div>
                <div class="value">{{ $summary['no_tiket'] }}</div>
              </div>

              <div class="stat-box-k">
                <div class="label">close TT</div>
                <div class="value">{{ $summary['close_tt'] }}</div>
              </div>

              <div class="stat-box-k">
                <div class="label">open TT</div>
                <div class="value">{{ $summary['open_tt'] }}</div>
              </div>

              <div class="stat-box-k">
                <div class="label">tunggu respon TT</div>
                <div class="value">{{ $summary['tunggu_respon_tt'] }}</div>
              </div>

              <div class="stat-box-k">
                <div class="label">JML respon TT</div>
                <div class="value">{{ $summary['jml_respon_tt'] }}</div>
              </div>
            </div>
        </aside>
      </section>

    </main>
  </div>

  <!-- MODAL KATEGORI SIDEBAR -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <p class="modal-desc">
        Pilih kategori yang ingin ditampilkan di sidebar. Bisa lebih dari satu.
      </p>
      <div class="category-list" id="categoryList"></div>
      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- MODAL RANGE DATE -->
  <div id="filterModal" class="modal-overlay">
    <div class="us-modal-box">
      <h2 class="us-modal-title">Range Date</h2>

      <div class="us-field">
        <label for="filterFrom">Dari tanggal</label>
        <input type="date" id="filterFrom">
      </div>
      <div class="us-field">
        <label for="filterTo">Sampai tanggal</label>
        <input type="date" id="filterTo">
      </div>

      <div class="us-modal-actions">
        <button class="us-btn us-btn-cancel" onclick="closeFilterModal()">Batal</button>
        <button class="us-btn us-btn-primary" onclick="applyFilterData()">Terapkan</button>
      </div>
    </div>
  </div>

  <!-- MODAL SYNC DATA -->
  <div id="syncModal" class="modal-overlay">
    <div class="us-modal-box">
      <h2 class="us-modal-title">Sync Data</h2>

      <div id="syncLoading" class="sync-loading">
        <div class="spinner"></div>
        <span>Menyinkronkan data...</span>
      </div>
      <div id="syncDone" style="display:none;">
      </div>

      <div class="us-modal-actions">
        <button class="us-btn us-btn-primary" onclick="closeSyncModal()">Tutup</button>
      </div>
    </div>
  </div>

  <!-- MODAL UBAH WARNA GRAFIK (SAMA POLA UNIT SARANA, TAPI LABEL KONDEKTUR) -->
  <div id="colorModal" class="modal-overlay">
    <div class="us-modal-box">
      <h2 class="us-modal-title">Change Chart Colors</h2>

      <!-- 1. CLOSE vs OPEN TT -->
      <div class="us-field us-field-color">
        <label for="colorCloseVsOpenClose">Close vs Open TT – Close</label>
        <input type="color" id="colorCloseVsOpenClose">
      </div>
      <div class="us-field us-field-color">
        <label for="colorCloseVsOpenOpen">Close vs Open TT – Open</label>
        <input type="color" id="colorCloseVsOpenOpen">
      </div>

      <hr style="margin:10px 0; border:none; border-top:1px solid #eee;">

      <!-- 2. STATUS TIKET (pie + legend + dipakai juga di beberapa chart lain) -->
      <div class="us-field us-field-color">
        <label for="colorStatusProgres">Status tiket – progres</label>
        <input type="color" id="colorStatusProgres">
      </div>
      <div class="us-field us-field-color">
        <label for="colorStatusUnresponed">Status tiket – unresponed</label>
        <input type="color" id="colorStatusUnresponed">
      </div>
      <div class="us-field us-field-color">
        <label for="colorStatusPending">Status tiket – pending</label>
        <input type="color" id="colorStatusPending">
      </div>
      <div class="us-field us-field-color">
        <label for="colorStatusAssign">Status tiket – assign</label>
        <input type="color" id="colorStatusAssign">
      </div>
      <div class="us-field us-field-color">
        <label for="colorStatusClose">Status tiket – close</label>
        <input type="color" id="colorStatusClose">
      </div>

      <hr style="margin:10px 0; border:none; border-top:1px solid #eee;">

      <!-- 3. OPEN TT per DAOP/DIVRE (BAR) -->
      <div class="us-field us-field-color">
        <label for="colorOpenTTBar">Open TT per Daop/Divre – bar</label>
        <input type="color" id="colorOpenTTBar">
      </div>

      <hr style="margin:10px 0; border:none; border-top:1px solid #eee;">

      <!-- 4. TOP PROBLEM (PIDS, CCTV, dll) -->
      <div class="us-field us-field-color">
        <label for="colorTopPids">Top problem – PIDS kabin</label>
        <input type="color" id="colorTopPids">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTopCctv">Top problem – CCTV</label>
        <input type="color" id="colorTopCctv">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTopInformasi">Top problem – informasi</label>
        <input type="color" id="colorTopInformasi">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTopKomunikasi">Top problem – komunikasi</label>
        <input type="color" id="colorTopKomunikasi">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTopSinyal">Top problem – sinyal</label>
        <input type="color" id="colorTopSinyal">
      </div>

      <hr style="margin:10px 0; border:none; border-top:1px solid #eee;">

      <!-- 5. TREND (LINE CHART) -->
      <div class="us-field us-field-color">
        <label for="colorTrendProgres">Trend – progres</label>
        <input type="color" id="colorTrendProgres">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTrendUnresponed">Trend – unresponed</label>
        <input type="color" id="colorTrendUnresponed">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTrendPending">Trend – pending</label>
        <input type="color" id="colorTrendPending">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTrendAssign">Trend – assign</label>
        <input type="color" id="colorTrendAssign">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTrendClose">Trend – close</label>
        <input type="color" id="colorTrendClose">
      </div>

      <div class="us-modal-actions">
        <button class="us-btn us-btn-cancel" onclick="closeColorModal()">Batal</button>
        <button class="us-btn us-btn-primary" onclick="saveColorSettings()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- GLOBAL SIDEBAR CATEGORY SYSTEM -->
  <script src="../js/sidebar-categories.js"></script>
  <!-- KONDEKTUR JS -->
  <script src="../js/kondektur.js"></script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>


</body>
</html>
