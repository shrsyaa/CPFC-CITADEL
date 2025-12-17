<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PIC KAI Service - Dashboard</title>

 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Chart.js untuk grafik PIC -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* ============================
       SIDEBAR: PILIH KATEGORI
       (SAMA KAYAK KONDEKTUR / PENGALIHAN)
    ============================= */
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
    .sidebar-category-dropdown.show{
      display:block;
    }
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
    .sidebar-category-item i{
      font-size:13px;
    }
    .sidebar-category-item span{
      flex:1;
    }
    .sidebar-category-item:hover{
      background:#EDEBFF;
    }
    .sidebar-category-remove{
      font-size:16px;
      border:none;
      background:transparent;
      cursor:pointer;
      color:#2D2A6C;
    }
    .sidebar-category-remove:hover{
      color:#E74C3C;
    }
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

    /* ============================
       PROFILE DROPDOWN
    ============================= */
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

    /* ============================
       4 TOMBOL ATAS (GLOBAL .btn)
    ============================= */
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

    /* ============================
       MODAL KATEGORI SIDEBAR
    ============================= */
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

    /* ============================
       MODAL SIMPLE (Filter / Sync / Warna)
    ============================= */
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
      margin:8px 0;
      font-size:13px;
    }
    .us-field label{
      display:block;
      margin-bottom:4px;
      font-weight:500;
      color:#444;
    }
    .us-field input[type="date"]{
      width:100%;
      border-radius:8px;
      border:1px solid #ccc;
      padding:6px 8px;
      font-size:13px;
    }
    .us-modal-actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      margin-top:16px;
    }
    .us-btn{
      border:none;
      border-radius:8px;
      padding:8px 14px;
      font-size:13px;
      font-weight:600;
      cursor:pointer;
    }
    .us-btn-close{background:#ccc;}
    .us-btn-primary{background:#2D2A6C;color:#fff;}

    /* ============================
       MODAL WARNA GRAFIK PIC
    ============================= */
    .color-row-pic{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin:6px 0;
      font-size:13px;
    }
    .color-row-pic input[type="color"]{
      width:45px;
      height:30px;
      border:none;
      border-radius:6px;
      cursor:pointer;
      padding:0;
    }

    /* ====================================
       DASHBOARD PIC KAI SERVICE (grid)
    ==================================== */
    .pic-dashboard-section{
      margin-top:10px;
      margin-bottom:26px;
    }

    .pic-filter-row{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin-bottom:14px;
    }
    .filter-chip-wrapper{
      position:relative;
    }
    .filter-chip{
      border:2px solid #000;
      padding:6px 14px;
      border-radius:999px;
      font-size:13px;
      font-weight:600;
      color:#000;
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
      box-sizing:border-box;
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

    .pic-top-grid{
      display:flex;
      flex-wrap:wrap;
      gap:16px;
      margin-bottom:16px;
      align-items:stretch;
    }

    .pic-summary-card{
      flex:0 0 240px;
      max-width:260px;
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .pic-resizable-card{
      background:#ffffff;
      border-radius:18px;
      padding:14px 16px 14px;
      box-shadow:0 10px 25px rgba(0,0,0,0.16);
      position:relative;
      display:flex;
      flex-direction:column;
      flex:1 1 260px;
      min-width:260px;
    }

    .pic-bottom-grid{
      display:flex;
      flex-wrap:wrap;
      gap:16px;
      align-items:stretch;
    }

    .pic-card{
      background:#ffffff;
      border-radius:18px;
      padding:14px 16px 14px;
      box-shadow:0 10px 25px rgba(0,0,0,0.12);
      position:relative;
      display:flex;
      flex-direction:column;
    }

    .pic-summary-item{
      background:#fafafa;
      border-radius:12px;
      padding:10px 12px;
      border:1px solid #ececec;
    }
    .pic-summary-label{
      font-size:12px;
      font-weight:600;
      color:#777;
      margin-bottom:2px;
    }
    .pic-summary-value{
      font-size:26px;
      font-weight:700;
      color:#111;
      line-height:1.2;
    }
    .pic-summary-change{
      font-size:12px;
      margin-top:2px;
      color:#e67e22;
    }
    .pic-summary-change span{
      font-weight:600;
    }

    .pic-chart-title{
      font-size:13px;
      font-weight:600;
      color:#555;
      margin-bottom:6px;
    }
    .pic-chart-body{
      position:relative;
      flex:1;
      min-height:200px;
    }
    .pic-chart-body canvas{
      width:100% !important;
      height:100% !important;
      display:block;
    }

    .pic-resize-handle{
      position:absolute;
      width:22px;
      height:22px;
      right:6px;
      bottom:6px;
      cursor:se-resize;
      pointer-events:auto;
    }
    .pic-resize-handle::before,
    .pic-resize-handle::after{
      content:"";
      position:absolute;
      background:#1F237A;
      border-radius:2px;
    }
    .pic-resize-handle::before{
      left:4px;
      right:0;
      bottom:0;
      height:3px;
    }
    .pic-resize-handle::after{
      right:0;
      top:4px;
      bottom:0;
      width:3px;
    }

    .pic-chart-legend{
      display:flex;
      gap:10px;
      font-size:11px;
      margin-top:6px;
      align-items:center;
      flex-wrap:wrap;
    }
    .pic-legend-dot{
      width:10px;
      height:10px;
      border-radius:50%;
      display:inline-block;
      margin-right:4px;
    }

    /* ====================================
       RESPONSIVE
    ==================================== */
    @media (max-width:1200px){
      .pic-top-grid{
        grid-template-columns:minmax(220px,260px) repeat(2,minmax(0,1fr));
      }
    }
    @media (max-width:992px){
      .pic-top-grid{
        grid-template-columns:1fr 1fr;
      }
      .pic-bottom-grid{
        grid-template-columns:1fr;
      }
    }
    @media (max-width:768px){
      .pic-top-grid{
        grid-template-columns:1fr;
      }
      .pic-dashboard-section{
        margin-top:6px;
      }
      .dashboard-actions{
        flex-direction:column;
        gap:12px;
      }
      .dashboard-actions .action-buttons{
        flex-wrap:wrap;
        width:100%;
      }
      .pic-resizable-card{
        min-width:100% !important;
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

  <!-- ============================
          SIDEBAR
  ============================= -->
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

  <!-- ============================
          CONTENT WRAPPER
  ============================= -->
  <div class="content-wrapper">

    <header class="header">
      <h1 class="header-title">PIC KAI Service</h1>

      <div class="profile-dropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder" alt="Profile">
          <span id="roleName">SuperAdmin</span>
          <i class="fa-solid fa-caret-down dropdown-arrow"></i>
        </div>

        <div class="dropdown-menu" id="roleMenu">
          <button class="dropdown-item" onclick="openProfile()">Profile</button>
          <button class="dropdown-item logout" onclick="logoutUser()">Logout</button>
        </div>
      </div>
    </header>

    <!-- ============================
             MAIN CONTENT
    ============================= -->
    <main class="unit-sarana-page">

      <!-- 4 TOMBOL ATAS -->
      <section class="dashboard-actions">
        <div class="logo-group"></div>
        <div class="action-buttons">
          <!-- <button class="btn btn-filter" id="btnFilterData">Range date</button>
          <button class="btn btn-sync" id="btnSyncData">Sync data</button> -->
          <button class="btn btn-color" id="btnColorTheme">Change chart colors</button>
        </div>
      </section>

      <!-- DASHBOARD PIC -->
      <section class="pic-dashboard-section">

        <!-- FILTER CHIP -->
        <div class="pic-filter-row">
          <div class="filter-chip-wrapper">
            <div class="filter-chip" id="chipKategoriData">
              <span class="chip-text" data-default="Kategori Data">Kategori Data</span>
              <span class="chip-clear" data-type="kategoriData">&times;</span>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="chip-dropdown" id="dropdownKategoriData"></div>
          </div>

          <div class="filter-chip-wrapper">
            <div class="filter-chip" id="chipNamaKA">
              <span class="chip-text" data-default="Nama KA">Nama KA</span>
              <span class="chip-clear" data-type="namaKA">&times;</span>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="chip-dropdown" id="dropdownNamaKA"></div>
          </div>

          <div class="filter-chip-wrapper">
            <div class="filter-chip" id="chipSeriKereta">
              <span class="chip-text" data-default="Seri Kereta">Seri Kereta</span>
              <span class="chip-clear" data-type="seriKereta">&times;</span>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="chip-dropdown" id="dropdownSeriKereta"></div>
          </div>

          <div class="filter-chip-wrapper">
            <div class="filter-chip" id="chipLokasi">
              <span class="chip-text" data-default="Lokasi">Lokasi</span>
              <span class="chip-clear" data-type="lokasi">&times;</span>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="chip-dropdown" id="dropdownLokasi"></div>
          </div>

          <div class="filter-chip-wrapper">
            <div class="filter-chip" id="chipDaopDivre">
              <span class="chip-text" data-default="DAOP - DIVRE">DAOP - DIVRE</span>
              <span class="chip-clear" data-type="daopDivre">&times;</span>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="chip-dropdown" id="dropdownDaopDivre"></div>
          </div>
        </div>

        <!-- GRID ATAS -->
        <div class="pic-top-grid">
          <div class="pic-card pic-summary-card">
            <div class="pic-summary-item">
              <div class="pic-summary-label">JML TT</div>
              <div class="pic-summary-value" id="sumJmlTT">0</div>
              <div class="pic-summary-change" id="sumJmlTTDesc">
                <!-- diisi JS -->
              </div>
            </div>

            <div class="pic-summary-item">
              <div class="pic-summary-label">JML Kereta</div>
              <div class="pic-summary-value" id="sumJmlKereta">0</div>
              <div class="pic-summary-change" id="sumJmlKeretaDesc">
                <!-- diisi JS -->
              </div>
            </div>

            <div class="pic-summary-item">
              <div class="pic-summary-label">Respon PIC</div>
              <div class="pic-summary-value" id="sumResponPIC">0</div>
            </div>

          </div>



          <div class="pic-resizable-card" data-chart="daop">
            <div class="pic-chart-title">TT per Daop / Divre</div>
            <div class="pic-chart-body">
              <canvas id="picChartDaop"></canvas>
            </div>
            <div class="pic-resize-handle"></div>
          </div>

          <div class="pic-resizable-card" data-chart="kategori">
            <div class="pic-chart-title">Kategori TT</div>
            <div class="pic-chart-body">
              <canvas id="picChartKategori"></canvas>
            </div>
            <div class="pic-resize-handle"></div>
          </div>

          <div class="pic-resizable-card" data-chart="namaKA">
            <div class="pic-chart-title">Nama KA (Top)</div>
            <div class="pic-chart-body">
              <canvas id="picChartNamaKA"></canvas>
            </div>
            <div class="pic-resize-handle"></div>
          </div>
        </div>

        <!-- GRID BAWAH -->
        <div class="pic-bottom-grid">
          <div class="pic-resizable-card" data-chart="seriKereta">
            <div class="pic-chart-title">Seri Kereta (Top)</div>
            <div class="pic-chart-body">
              <canvas id="picChartSeriKereta"></canvas>
            </div>
            <div class="pic-resize-handle"></div>
          </div>

          <div class="pic-resizable-card" data-chart="bulanan">
            <div class="pic-chart-title">TT Bulanan</div>
            <div class="pic-chart-body">
              <canvas id="picChartBulanan"></canvas>
            </div>
            <div class="pic-chart-legend">
              <span><span class="pic-legend-dot pic-legend-tt-now"></span>TT Bulanan</span>
              <span><span class="pic-legend-dot pic-legend-tt-prev"></span>TT Bulanan (tahun sebelumnya)</span>
            </div>
            <div class="pic-resize-handle"></div>
          </div>
        </div>

      </section>

    </main>
  </div>

  <!-- MODAL KATEGORI SIDEBAR -->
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

  <!-- MODAL FILTER DATA -->
  <div id="picFilterModal" class="us-modal-overlay">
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
        <button class="us-btn us-btn-close" data-close="picFilterModal">Batal</button>
        <button class="us-btn us-btn-primary" data-close="picFilterModal">Terapkan</button>
      </div>
    </div>
  </div>

  <!-- MODAL SYNC DATA -->
  <div id="picSyncModal" class="us-modal-overlay">
    <div class="us-modal-box">
      <h3>Sync Data</h3>
      <p>Data berhasil disinkronkan (dummy).</p>
      <div class="us-modal-actions">
        <button class="us-btn us-btn-primary us-btn-close" data-close="picSyncModal">Tutup</button>
      </div>
    </div>
  </div>

  <!-- MODAL WARNA GRAFIK PIC -->
  <div id="picColorModal" class="us-modal-overlay">
    <div class="us-modal-box">
      <h3>Change Chart Colors</h3>
      <div class="color-row-pic">
        <span>TT per Daop / Divre</span>
        <input type="color" id="colorDaop">
      </div>
      <div class="color-row-pic">
        <span>Kategori TT</span>
        <input type="color" id="colorKategori">
      </div>
      <div class="color-row-pic">
        <span>Nama KA</span>
        <input type="color" id="colorNamaKA">
      </div>
      <div class="color-row-pic">
        <span>Seri Kereta</span>
        <input type="color" id="colorSeriKereta">
      </div>
      <div class="color-row-pic">
        <span>TT Bulanan</span>
        <input type="color" id="colorTTNow">
      </div>
      <div class="color-row-pic">
        <span>TT Bulanan (tahun sebelumnya)</span>
        <input type="color" id="colorTTPrev">
      </div>
      <div class="us-modal-actions">
        <button class="us-btn us-btn-close" data-close="picColorModal">Batal</button>
        <button class="us-btn us-btn-primary" id="picSaveColors">Simpan</button>
      </div>
    </div>
  </div>

  <!-- SCRIPTS -->
  <script src="../js/sidebar-categories.js"></script>
  <script src="../js/picKaiService.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const sidebar    = document.getElementById("sidebar");
      const toggleBtn  = document.getElementById("toggleBtn");
      const toggleIcon = document.getElementById("toggleIcon");

      if (toggleBtn && sidebar && toggleIcon) {
        toggleBtn.addEventListener("click", () => {
          sidebar.classList.toggle("collapsed");
          toggleIcon.classList.toggle("fa-arrow-left");
          toggleIcon.classList.toggle("fa-arrow-right");
        });
      }

      const roleToggle = document.getElementById("roleToggle");
      const roleMenu   = document.getElementById("roleMenu");

      if (roleToggle && roleMenu) {
        roleToggle.addEventListener("click", (e) => {
          e.stopPropagation();
          roleMenu.classList.toggle("show");
        });
        window.addEventListener("click", () => {
          roleMenu.classList.remove("show");
        });
      }

      // LOAD PROFILE dari localStorage
      const navPhoto   = document.getElementById("navPhoto");
      const roleName   = document.getElementById("roleName");
      const savedPhoto = localStorage.getItem("profilePhoto");
      const savedName  = localStorage.getItem("profileName");
      if (navPhoto && savedPhoto) navPhoto.src = savedPhoto;
      if (roleName && savedName) roleName.textContent = savedName;

      // dropdown "Pilih kategori" di sidebar
      const sidebarCatToggle   = document.getElementById("sidebarCategoryToggle");
      const sidebarCatDropdown = document.getElementById("sidebarCategoryDropdown");
      if (sidebarCatToggle && sidebarCatDropdown){
        sidebarCatToggle.addEventListener("click", (e)=>{
          e.stopPropagation();
          sidebarCatDropdown.classList.toggle("show");
        });
        window.addEventListener("click", ()=>{
          sidebarCatDropdown.classList.remove("show");
        });
        sidebarCatDropdown.addEventListener("click", (e)=>{
          e.stopPropagation();
        });
      }

      // MODAL BUTTONS (4 TOMBOL ATAS)
      const btnFilter = document.getElementById("btnFilterData");
      const btnSync   = document.getElementById("btnSyncData");
      const btnColor  = document.getElementById("btnColorTheme");

      if (btnFilter) {
        btnFilter.addEventListener("click", () => {
          const m = document.getElementById("picFilterModal");
          if (m) m.classList.add("show");
        });
      }
      if (btnSync) {
        btnSync.addEventListener("click", () => {
          const m = document.getElementById("picSyncModal");
          if (m) m.classList.add("show");
        });
      }
      if (btnColor) {
        btnColor.addEventListener("click", () => {
          const m = document.getElementById("picColorModal");
          if (m) m.classList.add("show");
        });
      }

      // tombol .us-btn-close menutup modal us-modal-overlay
      document.querySelectorAll(".us-btn-close").forEach(btn => {
        btn.addEventListener("click", () => {
          const targetId = btn.dataset.close;
          if (targetId) {
            const el = document.getElementById(targetId);
            if (el) el.classList.remove("show");
          } else {
            const overlay = btn.closest(".us-modal-overlay");
            if (overlay) overlay.classList.remove("show");
          }
        });
      });
    });

    function openCategoryModal() {
      const m = document.getElementById("categoryModal");
      if (m) m.classList.add("show");
    }
    function closeCategoryModal() {
      const m = document.getElementById("categoryModal");
      if (m) m.classList.remove("show");
    }

    function openProfile() {
      window.location.href = "/dashboard/profile";
    }
    function logoutUser() {
      window.location.href = "../login.html";
    }
  </script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
  <script>
document.addEventListener("DOMContentLoaded", () => {
  fetch("/dashboard/pic/data")
    .then(res => res.json())
    .then(data => {
      if (!data.summary) return;

      const { jml_tt, jml_kereta, respon_pic } = data.summary;

      // ===== SET ANGKA =====
      setText("sumJmlTT", jml_tt);
      setText("sumJmlKereta", jml_kereta);
      setText("sumResponPIC", respon_pic);

      // ===== OPTIONAL: DESKRIPSI (kalau mau diisi belakangan) =====
      // contoh dummy dulu
    })
    .catch(err => {
      console.error("Gagal load summary PIC:", err);
    });

  function setText(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value ?? 0;
  }
});
</script>

</body>
</html>
