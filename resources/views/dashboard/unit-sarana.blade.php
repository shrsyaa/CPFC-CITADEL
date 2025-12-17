<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unit Sarana - Dashboard</title>

  <!-- GLOBAL CSS -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Chart.js + Datalabels -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <style>
    /* ====================================================
       PROFILE DROPDOWN
    ==================================================== */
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
    .dropdown-arrow{ font-size:14px; }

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
    }
    .dropdown-menu.show{ display:flex; }

    .dropdown-item{
      width:100%;
      padding:10px 18px;
      font-size:14px;
      font-weight:500;
      color:#2D2A6C;
      background:transparent;
      border:none;
      text-align:left;
      cursor:pointer;
    }
    .dropdown-item:hover{ background:#f5f5f7; }
    .dropdown-item.logout{
      color:#E53935;
      font-weight:600;
    }

    /* ====================================================
       SIDEBAR: PILIH KATEGORI (SAMA RECOVERY)
    ==================================================== */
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
    .sidebar-category-item.active .sidebar-category-remove:hover{
      color:#FFE0E0;
    }

    /* ====================================================
       CATEGORY MODAL (SIDEBAR)
    ==================================================== */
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
    .modal-overlay.show{ display:flex; }

    .modal-box{
      width:380px;
      max-width:90%;
      background:#fff;
      border-radius:15px;
      padding:24px 24px 20px;
      box-shadow:0 8px 30px rgba(0,0,0,.25);
      font-size:14px;
    }
    .modal-title{
      font-size:19px;
      font-weight:700;
      margin-bottom:10px;
      color:#2D2A6C;
    }
    .modal-desc{
      font-size:13px;
      color:#555;
      margin-bottom:10px;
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
    .category-option:hover{ background:#EDEBFF; }
    .category-option input[type="checkbox"]{
      width:16px;height:16px;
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
    .modal-cancel{ background:#ccc; }
    .modal-apply{
      background:#2D2A6C;
      color:#fff;
    }

    /* ====================================================
       UNIT SARANA DASHBOARD
    ==================================================== */
    .unit-sarana-page .dashboard-actions{
      margin-bottom:20px;
      width:100%;
    }
    .action-buttons .btn{ min-width:140px; }

    /* ===== SUMMARY CARDS ===== */
    .us-summary-row{
      display:flex;
      flex-wrap:nowrap; /* 1 baris */
      gap:16px;
      margin-bottom:18px;

      width:100%;
      justify-content:space-between; /* bikin ukuran auto menyesuaikan */
    }

    .us-summary-card{
      flex:1 1 calc(14.28% - 16px);  
      /* 7 card = 100 / 7 = 14.28% */
      
      min-width:140px; /* biar tidak terlalu kecil saat layar sempit */
      max-width:200px; /* biar tidak terlalu melebar */

      background:#fff;
      border-radius:18px;
      padding:12px 16px;
      box-shadow:0 4px 14px rgba(0,0,0,.08);

      display:flex;
      flex-direction:column;
      gap:4px;
    }
    .us-summary-title{
      font-size:13px;
      font-weight:700;
      color:#2D2A6C;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    .us-summary-main{
      font-size:24px;
      font-weight:700;
      margin-top:2px;
    }
    .us-summary-sub{
      font-size:12px;
      color:#666;
    }

    /* ===== CHART GRID (SEMUA SAMA BESAR + RESIZABLE) ===== */
    .us-dashboard-grid{
      display:flex;
      flex-wrap:wrap;
      gap:20px;
      align-items:stretch;
      margin-bottom:26px;
    }
    .us-card{
      background:#fff;
      border-radius:18px;
      padding:14px 18px 18px;
      box-shadow:0 4px 18px rgba(0,0,0,.08);
      position:relative;
      box-sizing:border-box;
    }
    .us-card h3{
      font-size:15px;
      font-weight:600;
      color:#2D2A6C;
      margin-bottom:8px;
    }
    .us-card.resizable{
      flex:1 1 280px;
      min-width:260px;
      min-height:260px;
      overflow:hidden;
    }
    .chart-wrapper{
      position:absolute;
      left:18px;
      right:18px;
      top:40px;
      bottom:10px;
      box-sizing:border-box;
    }
    .chart-wrapper canvas{
      width:100% !important;
      height:100% !important;
      display:block;
    }

    /* ===== RESIZE HANDLE ===== */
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

    /* ===== TABEL MONITORING ===== */
    .unit-table-section h2{
      font-size:20px;
      font-weight:700;
      color:#2D2A6C;
      margin-bottom:12px;
    }
    .unit-table thead th{
      background:#0026b3;
      color:#fff;
      font-size:13px;
      font-weight:600;
      padding:9px 8px;
      text-align:center;
      white-space:nowrap;
    }
    .unit-table tbody td{
      font-size:13px;
      padding:8px 8px;
      text-align:center;
    }
    .status-open{ color:#27AE60;font-weight:600; }
    .status-closed{ color:#E74C3C;font-weight:600; }

    .pagination{
      margin-top:14px;
      display:flex;
      gap:6px;
      flex-wrap:wrap;
      justify-content:center;
    }
    .page-btn{
      min-width:30px;
      padding:6px 10px;
      border-radius:6px;
      border:none;
      cursor:pointer;
      font-size:13px;
      background:#fff;
      box-shadow:0 2px 6px rgba(0,0,0,.12);
    }
    .page-btn.active{
      background:#2D2A6C;
      color:#fff;
      font-weight:600;
    }
    .page-btn.disabled{
      opacity:.4;
      cursor:default;
    }

    /* ===== MODAL FILTER / SYNC / COLOR (UNIT SARANA) ===== */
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
      flex:0 0 auto;
      width:34px;
      height:24px;
      padding:0;
      border-radius:6px;
      border:1px solid #ccc;
      cursor:pointer;
    }

    #colorModal .us-modal-box{
      max-height:78vh;
      overflow-y:auto;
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
    .us-btn-cancel{ background:#ccc; }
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
        <li class="nav-item"><a href=""><i class="fa-solid fa-house"></i><span>Home</span></a></li>
        <li class="nav-item"><a href="input-data.html"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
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
            <button type="button" class="sidebar-category-item sidebar-category-manage" onclick="openCategoryModal()">
              <i class="fa-solid fa-sliders"></i>
              <span>Kelola kategori sidebar</span>
            </button>
            <ul id="categoryMenu"></ul>
          </div>
        </li>
      </ul>
    </nav>
  </aside>

  <!-- ====================== MAIN WRAPPER ====================== -->
  <div class="content-wrapper">

    <header class="header">
      <h1 class="header-title">Unit Sarana</h1>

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
      </div>
    </header>

    <main class="unit-sarana-page">

      <!-- ACTION BUTTONS -->
      <section class="dashboard-actions">
        <div class="logo-group"></div>

        <div class="action-buttons">
          <!-- <button class="btn btn-filter" onclick="openFilterModal()">Range date</button>
          <button class="btn btn-sync" onclick="openSyncModal()">Sync data</button> -->
          <button class="btn btn-color" onclick="openColorModal()">Change chart colors</button>
        </div>
      </section>

      <!-- SUMMARY CARDS (7 CARD) -->
      <section class="us-summary-row">
        <div class="us-summary-card">
          <div class="us-summary-title">
            <span>No TT</span>
          </div>
          <div class="us-summary-main" id="summaryNoTT">0</div>
        </div>

        <div class="us-summary-card">
          <div class="us-summary-title">
            <span>Jumlah Kereta</span>
          </div>
          <div class="us-summary-main" id="summaryKereta">0</div>
        </div>

        <div class="us-summary-card">
          <div class="us-summary-title">
            <span>Close</span>
          </div>
          <div class="us-summary-main" id="summaryClose">0</div>
        </div>

        <div class="us-summary-card">
          <div class="us-summary-title">
            <span>Open</span>
          </div>
          <div class="us-summary-main" id="summaryOpen">0</div>
        </div>

        <div class="us-summary-card">
          <div class="us-summary-title">
            <span>Tunggu Pusdal</span>
          </div>
          <div class="us-summary-main" id="summaryTungguPusdal">0</div>
        </div>

        <div class="us-summary-card">
          <div class="us-summary-title">
            <span>Tunggu Dipo</span>
          </div>
          <div class="us-summary-main" id="summaryTungguDipo">0</div>
        </div>

        <div class="us-summary-card">
          <div class="us-summary-title">
            <span>Tunggu Verif</span>
          </div>
          <div class="us-summary-main" id="summaryTungguVerif">0</div>
        </div>
      </section>

      <!-- CHARTS (7 KARTU, SEMUA RESIZABLE) -->
      <section class="us-dashboard-grid">
        <!-- 1: OPEN (NO TT) -->
        <div class="us-card resizable">
          <h3>Rekapitulasi TT Status Open – No TT</h3>
          <div class="chart-wrapper"><canvas id="openChart"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <!-- 2: DIPO INDUK / STASIUN -->
        <div class="us-card resizable">
          <h3>Rekapitulasi TT Status Open – Dipo Induk</h3>
          <div class="chart-wrapper"><canvas id="dipoChart"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <!-- 3: KATEGORI -->
        <div class="us-card resizable">
          <h3>Rekapitulasi TT Status Open – Kategori</h3>
          <div class="chart-wrapper"><canvas id="kategoriChart"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <!-- 4: KA -->
        <div class="us-card resizable">
          <h3>Rekapitulasi TT Status Open – KA</h3>
          <div class="chart-wrapper"><canvas id="kaChart"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <!-- 5: DAOP / DRIVE -->
        <div class="us-card resizable">
          <h3>Rekapitulasi TT Status Open – DAOP / DRIVE</h3>
          <div class="chart-wrapper"><canvas id="daopChart"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <!-- 6: STATUS RESPON (DONUT) -->
        <div class="us-card resizable">
          <h3>Status Respon</h3>
          <div class="chart-wrapper"><canvas id="statusResponChart"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <!-- 7: STATUS TROUBLE TIKET (DONUT) -->
        <div class="us-card resizable">
          <h3>Status Trouble Tiket</h3>
          <div class="chart-wrapper"><canvas id="statusTroubleChart"></canvas></div>
          <div class="resize-handle"></div>
        </div>
      </section>

      <!-- TABEL DI BAWAH -->
      <section class="unit-table-section">
        <h2>Monitoring Trouble Tiket</h2>

        <table class="unit-table">
          <thead>
            <tr>
              <th>Tgl</th>
              <th>Tiket</th>
              <th>KA</th>
              <th>Stasiun</th>
              <th>Status</th>
              <th>Respon</th>
              <th>Ringkasan</th>
            </tr>
          </thead>
          <tbody id="usTableBody"></tbody>
        </table>

        <div class="pagination" id="usPagination"></div>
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

  <!-- MODAL CHANGE CHART COLORS -->
  <div id="colorModal" class="modal-overlay">
    <div class="us-modal-box">
      <h2 class="us-modal-title">Change Chart Colors</h2>

      <div class="us-field us-field-color">
        <label for="colorTungguPusdal">Status TT – Tunggu Pusdal</label>
        <input type="color" id="colorTungguPusdal">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTungguDipo">Status TT – Tunggu Dipo</label>
        <input type="color" id="colorTungguDipo">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTungguVerif">Status TT – Tunggu Verif</label>
        <input type="color" id="colorTungguVerif">
      </div>
      <div class="us-field us-field-color">
        <label for="colorOpenTT">Status TT – Open</label>
        <input type="color" id="colorOpenTT">
      </div>

      <hr style="margin:10px 0; border:none; border-top:1px solid #eee;">

      <div class="us-field us-field-color">
        <label for="colorRespYes">Status Respon – Direspon</label>
        <input type="color" id="colorRespYes">
      </div>
      <div class="us-field us-field-color">
        <label for="colorRespNo">Status Respon – Tidak</label>
        <input type="color" id="colorRespNo">
      </div>

      <hr style="margin:10px 0; border:none; border-top:1px solid #eee;">

      <div class="us-field us-field-color">
        <label for="colorTroubleOpen">Status Trouble Tiket – Open</label>
        <input type="color" id="colorTroubleOpen">
      </div>
      <div class="us-field us-field-color">
        <label for="colorTroubleClosed">Status Trouble Tiket – Close</label>
        <input type="color" id="colorTroubleClosed">
      </div>

      <hr style="margin:10px 0; border:none; border-top:1px solid #eee;">

      <div class="us-field us-field-color">
        <label for="colorBarKA">Bar Chart – KA</label>
        <input type="color" id="colorBarKA">
      </div>
      <div class="us-field us-field-color">
        <label for="colorBarKategori">Bar Chart – Kategori TT</label>
        <input type="color" id="colorBarKategori">
      </div>
      <div class="us-field us-field-color">
        <label for="colorBarDaop">Bar Chart – DAOP / DRIVE</label>
        <input type="color" id="colorBarDaop">
      </div>

      <div class="us-modal-actions">
        <button class="us-btn us-btn-cancel" onclick="closeColorModal()">Batal</button>
        <button class="us-btn us-btn-primary" onclick="saveColorSettings()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- SCRIPT KATEGORI SIDEBAR & JS UTAMA -->
  <script src="../js/sidebar-categories.js"></script>
  <script src="../js/unit-sarana.js"></script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
</body>
</html>
