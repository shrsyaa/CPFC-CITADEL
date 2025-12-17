<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard SuperAdmin</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- INLINE CSS -->
  <style>
    /* =========================================
      MODAL FILTER + SYNC
    ========================================= */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,.35);
      backdrop-filter: blur(3px);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }
    .modal-overlay.show { display: flex; }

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
    .modal-label {
      margin-top: 14px;
      margin-bottom: 6px;
      font-size: 14px;
      font-weight: 600;
      color: #2D2A6C;
    }
    .modal-input {
      width: 100%;
      padding: 10px;
      margin-top: 4px;
      margin-bottom: 14px;
      border-radius: 8px;
      border: 1px solid #bbb;
      font-size: 14px;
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

    .spinner {
      width: 35px;
      height: 35px;
      border: 4px solid #ddd;
      border-top-color: #2D2A6C;
      border-radius: 50%;
      animation: spin .8s linear infinite;
      margin: auto;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* =========================================
      FILTER BADGE
    ========================================= */
    #activeFilterBadge {
      display: none;
      background: #EDEBFF;
      color: #2D2A6C;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 600;
      width: fit-content;
      margin-top: -10px;
      margin-bottom: 15px;
    }

    /* =========================================
      LAYOUT STRUCTURE
    ========================================= */
    .main-row{
      display:flex;
      gap:20px;
      align-items:stretch;
    }

    .right-column{
      flex:0 0 320px;
      max-width:360px;
    }

    /* ===== BOTTOM ROW: 2 chart sebelahan ===== */
    .bottom-row{
      display:flex;
      flex-wrap:wrap;
      gap:20px;
      align-items:stretch;
      margin-top:24px;
    }

    .bottom-row .resizable-card-wrapper{
      flex:1 1 calc(50% - 10px);
      display:flex;
    }

    .bottom-row .resizable-card{
      width:100%;
    }

    @media (max-width:1024px){
      .bottom-row{
        flex-direction:column;
      }
      .bottom-row .resizable-card-wrapper{
        flex:1 1 100%;
      }
    }

    .stats-grid{
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:14px;
    }

    .card-title{
      font-size:16px;
      font-weight:600;
      color:#2D2A6C;
      margin-bottom:8px;
    }

    /* =========================================
      CARD UTAMA (RESIZABLE)
    ========================================= */
    .resizable-card {
      position: relative;
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.06);
      padding: 18px 20px 20px;
      overflow: hidden;
      min-width: 260px;
      min-height: 240px;
      max-width: 100%;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    /* =========================================
      CHART WRAPPER GLOBAL
    ========================================= */
    .chart-wrapper {
      flex: 1 1 auto;
      position: relative;
      overflow: hidden;
      min-height: 220px;
    }

    .chart-wrapper canvas {
      width: 100% !important;
      height: 100% !important;
      display: block;
    }

    /* MAIN CHART tinggi stabil */
    .resizable-card[data-resize-id="mainChart"] .chart-wrapper {
      height: 380px !important;
      min-height: 240px;
      overflow: auto;
    }
    .resizable-card[data-resize-id="mainChart"] .chart-wrapper canvas {
      height: 100% !important;
    }

    /* TOPIC & RESPONSE */
    .resizable-card[data-resize-id="topicChart"] .chart-wrapper{
      overflow:auto;
      min-height:340px;
      min-width:360px;
    }
    .resizable-card[data-resize-id="responseChart"] .chart-wrapper {
      height:100% !important;
      min-height:200px;
      overflow:hidden;
    }
    .resizable-card[data-resize-id="responseChart"].too-small .chart-wrapper {
      overflow:auto;
    }

    /* =========================================
      RESIZE HANDLE
    ========================================= */
    .resize-handle {
      position: absolute;
      width: 18px;
      height: 18px;
      right: 8px;
      bottom: 8px;
      cursor: se-resize;
      background: transparent;
      pointer-events: auto;
    }
    .resize-handle::after {
      content: "";
      position: absolute;
      width: 12px;
      height: 12px;
      right: 0;
      bottom: 0;
      border-right: 3px solid #2D2A6C;
      border-bottom: 3px solid #2D2A6C;
      border-radius: 2px;
    }

    /* =========================================
      PROFILE DROPDOWN
    ========================================= */
    .profile-dropdown {
      position: relative;
      overflow: visible !important;
      z-index: 999999;
      cursor: pointer;
    }
    .profile-dropdown * {
      pointer-events: auto;
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      border-radius: 10px;
      transition: 0.2s;
    }

    .user-profile:hover {
      background: rgba(0,0,0,0.05);
    }

    .dropdown-arrow {
      font-size: 14px;
    }

    .dropdown-menu {
      position: absolute;
      top: 115%;
      right: 0;
      width: 160px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 4px 14px rgba(0,0,0,0.15);
      display: none;
      flex-direction: column;
      overflow: hidden;
      z-index: 999999;
    }

    .dropdown-menu.show { display:flex; }

    .dropdown-item {
      padding: 12px 16px;
      text-align: left;
      background: none;
      border: none;
      font-size: 14px;
      cursor: pointer;
    }

    .dropdown-item:hover { background:#f0f0f0; }
    .dropdown-item.logout { color:#d63031; }

    /* =========================================
      CATEGORY OPTIONS / SIDEBAR (MODAL)
    ========================================= */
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

    /* =========================================
      SIDEBAR: PILIH KATEGORI DROPDOWN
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

    /* ===== MODAL WARNA GRAPH ===== */
    #colorModal {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,.4);
      backdrop-filter: blur(2px);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 99999;
    }
    #colorModal.show { display:flex; }

    .color-box {
      width: 380px;
      background: #fff;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.15);
    }

    .color-box h2 {
      font-size: 19px;
      font-weight: 700;
      color: #2D2A6C;
      margin-bottom: 15px;
    }

    .color-row {
      display: flex;
      justify-content: space-between;
      margin: 10px 0 18px;
      font-size: 14px;
      font-weight: 600;
      color: #333;
    }

    .color-row input[type="color"] {
      width: 45px;
      height: 35px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .color-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 15px;
    }

    .btn-reset {
      background: #ddd;
      border: none;
      padding: 8px 12px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
    }

    .btn-save {
      background: #2D2A6C;
      color: white;
      border: none;
      padding: 8px 14px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
    }

    .legend-item {
      cursor: pointer;
      margin: 0 15px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-weight: 600;
    }

    .legend-item.legend-hidden { opacity:0.35; }

    .legend-dot {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      display: inline-block;
    }

    .chart-spacer { height:40px; pointer-events:none; visibility:hidden; }
    .legend-item.disabled { opacity:0.35; }

    .chart-header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:8px;
    }

    /* Kostum chart dropdown (Komposisi Unit) */
    .chart-toggle{
      position:relative;
      font-size:14px;
    }
    .chart-toggle-btn{
      display:flex;
      align-items:center;
      gap:8px;
      padding:8px 16px;
      border-radius:999px;
      border:1px solid #ddd;
      background:#fff;
      cursor:pointer;
      font-size:14px;
      font-weight:600;
    }
    .chart-toggle-btn i{ font-size:13px; }
    .chart-toggle-menu{
      position:absolute;
      right:0;
      top:115%;
      background:#fff;
      border-radius:10px;
      box-shadow:0 4px 12px rgba(0,0,0,.15);
      padding:4px 0;
      min-width:150px;
      display:none;
      z-index:30;
    }
    .chart-toggle-menu.show{ display:block; }
    .chart-toggle-item{
      padding:10px 14px;
      font-size:13px;
      cursor:pointer;
      white-space:nowrap;
    }
    .chart-toggle-item:hover{ background:#EDEBFF; }
    .chart-toggle-item.active{
      font-weight:600;
      color:#2D2A6C;
    }

    /* Legend Komposisi direspon */
    .response-legend{
      display:flex;
      align-items:center;
      gap:6px;
      font-size:12px;
      font-weight:500;
    }
    .response-legend .legend-dot{
      width:10px;
      height:10px;
      border-radius:50%;
      display:inline-block;
    }
    .response-legend .legend-label{
      margin-right:10px;
    }

    /* ===== STAT BOX DI KANAN ===== */
    .stats-row{
      margin-top:24px;
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:18px;
    }

    .stat-box{
      background:#fff;
      border-radius:18px;
      padding:18px 20px;
      box-shadow:0 8px 18px rgba(0,0,0,0.06);
    }

    .stat-box p{
      font-size:13px;
      margin-bottom:6px;
    }

    .stat-box h2{
      font-size:32px;
      line-height:1.15;
    }
    /* wrapper chart + legend samping */
    .chart-with-side-legend{
      display:flex;
      align-items:center;
      gap:18px;
    }

    /* chart tetap fleksibel */
    .chart-with-side-legend .chart-wrapper{
      flex:1 1 auto;
    }

    /* legend vertikal di samping */
    .response-legend{
      display:flex;
      flex-direction:column;
      gap:8px;
      font-size:13px;
      font-weight:500;
      min-width:80px;
    }

    .response-legend .legend-row{
      display:flex;
      align-items:center;
      gap:6px;
    }

    .legend-dot{
      width:10px;
      height:10px;
      border-radius:50%;
      display:inline-block;
    }

    /* fallback color (nanti dioverride JS pakai color picker) */
    .legend-yes{ background:#2ECC71; }
    .legend-no { background:#E74C3C; }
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

      <!-- === MENU UTAMA (STATIC) === -->
      <ul id="staticMenu">
        <li class="nav-item active"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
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
    <main class="main-container">

      <header class="header">
        <h1 class="header-title">HOME</h1>

        <div class="profile-dropdown" id="roleDropdown">
          <div class="user-profile" id="roleToggle">
            <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder">
            <span id="roleName">{{ auth()->user()->full_name?? '-' }}</span>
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

      <!-- ========= CONTENT ========= -->
      <section class="dashboard-content">

        <div class="dashboard-actions">
          <div class="logo-group">
            <img src="../img/kai-logo.jpg" class="logo-kai" alt="Logo KAI">
            <div class="divider"></div>
            <img src="../img/danantara-logo.png" class="logo-danantara" alt="Logo Danantara">
          </div>

          <div class="action-buttons">
            <button class="btn btn-filter" onclick="openFilterModal()">Range date</button>
            <!-- <button class="btn btn-sync" onclick="openSyncModal()">Sync data</button> -->
            <button
              id="btnChangeColor"
              type="button"
              style="
                position: relative;
                z-index: 9999;

                height: 44px;
                padding: 0 20px;

                background: linear-gradient(135deg, #3b3a98, #5a4fdc);
                color: #fff;

                border: none;
                border-radius: 12px;

                font-family: Poppins, sans-serif;
                font-size: 14px;
                font-weight: 600;

                display: inline-flex;
                align-items: center;
                justify-content: center;

                cursor: pointer;
                white-space: nowrap;

                box-shadow: 0 6px 14px rgba(0,0,0,.15);
                transition: all .2s ease;
              "
              onmouseover="this.style.transform='translateY(-1px)'"
              onmouseout="this.style.transform='translateY(0)'"
            >
              Change chart colors
            </button>


          </div>
        </div>

        <div id="activeFilterBadge">Filter: All data</div>

        <!-- === MAIN CHART + STATS === -->
        <div class="main-row">
          <div class="resizable-card" data-resize-id="mainChart">
            <h3 class="card-title">Rekapitulasi data tahunan</h3>
            <div class="chart-wrapper">
              <canvas id="mainChart"></canvas>
            </div>
            <!-- <div class="chart-legend">
              <span class="legend-item" data-dataset="0">
                <span class="legend-dot" id="legend2024"></span>2024
              </span>
              <span class="legend-item" data-dataset="1">
                <span class="legend-dot" id="legend2025"></span>2025
              </span>
            </div> -->
            <div class="resize-handle"></div>
          </div>

          <div class="right-column">
            <div class="stats-grid">
              <div class="stat-box"><p>Total LKP</p><h2 id="statLKP">0</h2></div>
              <div class="stat-box"><p>Diterima</p><h2 id="statAccepted">0</h2></div>
              <div class="stat-box"><p>Selesai</p><h2 id="statDone">0</h2></div>
              <div class="stat-box"><p>Verification</p><h2 id="statVerify">0</h2></div>
              <div class="stat-box"><p>Dalam Proses</p><h2 id="statProgress">0</h2></div>
              <div class="stat-box"><p>Ditunda</p><h2 id="statPending">0</h2></div>
            </div>
          </div>
        </div>

        <!-- === BOTTOM CHARTS: SEBELAHAN === -->
        <div class="bottom-row">
          <div class="resizable-card-wrapper">
            <div class="resizable-card" data-resize-id="topicChart">
              <div class="chart-header">
                <h3>Komposisi Unit</h3>
                <div class="chart-toggle" id="topicToggle">
                  <button type="button" class="chart-toggle-btn" id="topicToggleBtn">
                    <span id="topicToggleLabel">Bar</span>
                    <i class="fa-solid fa-caret-down"></i>
                  </button>
                  <div class="chart-toggle-menu" id="topicToggleMenu">
                    <div class="chart-toggle-item active" data-type="bar">Bar</div>
                    <div class="chart-toggle-item" data-type="pie">Pie</div>
                    <div class="chart-toggle-item" data-type="line">Line</div>
                  </div>
                </div>
              </div>

              <div class="chart-wrapper">
                <canvas id="topicChart"></canvas>
              </div>

              <div class="resize-handle"></div>
            </div>
          </div>

          <div class="resizable-card-wrapper">
            <div class="resizable-card" data-resize-id="responseChart">
              <div class="chart-header">
                <h3>Komposisi direspon</h3>
              </div>

              <!-- chart + legend di samping -->
              <div class="chart-with-side-legend">
                <div class="chart-wrapper">
                  <canvas id="responseChart"></canvas>
                </div>

                <div class="response-legend">
                  <div class="legend-row">
                    <span class="legend-dot legend-yes"></span>
                    <span>Ya</span>
                  </div>
                  <div class="legend-row">
                    <span class="legend-dot legend-no"></span>
                    <span>Tidak</span>
                  </div>
                </div>
              </div>

              <div class="resize-handle"></div>
            </div>
          </div>
        </div>

      </section>

    </main>
  </div>

  <!-- ========= MODAL FILTER ========= -->
  <div id="filterModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Range Date</h2>
      <label class="modal-label">From</label>
      <input type="date" id="filterFrom" class="modal-input">
      <label class="modal-label">To</label>
      <input type="date" id="filterTo" class="modal-input">

      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeFilterModal()">Cancel</button>
        <button class="modal-apply" onclick="applyFilterData()">Apply</button>
      </div>
    </div>
  </div>

  <!-- ========= MODAL SYNC ========= -->
  <div id="syncModal" class="modal-overlay">
    <div class="modal-box">
      <div id="syncLoading">
        <div class="spinner"></div>
        <p style="text-align:center;margin-top:10px;">Syncing data...</p>
        
      </div>

      <div id="syncDone" style="display:none;">
        <h3 style="text-align:center;color:#2D2A6C;">✔ Data berhasil disinkronkan</h3>
        <div class="modal-actions" style="justify-content:center;">
          <button class="modal-apply" onclick="closeSyncModal()">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- ========= MODAL KATEGORI ========= -->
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

  <!-- ========= MODAL WARNA GRAFIK ========= -->
  <div id="colorModal">
    <div class="color-box">
      <h2>Change Chart Colors</h2>

      <div class="color-row">
        <span>2024 Color:</span>
        <input type="color" id="color2024">
      </div>

      <div class="color-row">
        <span>2025 Color:</span>
        <input type="color" id="color2025">
      </div>

      <div class="color-row">
        <span>Responded (Yes) Color:</span>
        <input type="color" id="colorYes">
      </div>

      <div class="color-row">
        <span>Not Responded (No) Color:</span>
        <input type="color" id="colorNo">
      </div>

      <div class="color-actions">
        <button class="btn-reset" onclick="resetColorDefaults()">Reset Default</button>
        <button class="btn-save" onclick="saveColorChanges()">Save</button>
      </div>
    </div>
  </div>

  <!-- ========= SCRIPTS ========= -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
  <script src="../js/dashboard.js"></script>
  <script src="../js/runningTime.js"></script>
  <script src="../js/sidebar-categories.js"></script>

  <script>
  /* ===================== SIDEBAR COLLAPSE ===================== */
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

  /* ===================== MODAL FILTER ===================== */
  function openFilterModal() {
    document.getElementById("filterModal").classList.add("show");
  }
  function closeFilterModal() {
    document.getElementById("filterModal").classList.remove("show");
  }

  /* ===================== MODAL SYNC ===================== */
  function openSyncModal() {
    const modal = document.getElementById("syncModal");
    modal.classList.add("show");

    document.getElementById("syncLoading").style.display = "block";
    document.getElementById("syncDone").style.display = "none";

    setTimeout(() => {
      document.getElementById("syncLoading").style.display = "none";
      document.getElementById("syncDone").style.display = "block";

      const now = new Date();
      const lastSyncEl = document.getElementById("lastSync");
      const lastSyncTimeEl = document.getElementById("lastSyncTime");
      if (lastSyncEl && lastSyncTimeEl){
        lastSyncEl.innerText = now.toLocaleDateString("id-ID", {
          day: "2-digit",
          month: "long",
          year: "numeric",
        });
        lastSyncTimeEl.innerText = now.toLocaleTimeString("id-ID");
      }
    }, 1500);
  }
  function closeSyncModal() {
    document.getElementById("syncModal").classList.remove("show");
  }

  /* ===================== CUSTOM RESIZE CARD (MATCH RECOVERY) ===================== */
  (function () {
    const cards = document.querySelectorAll(".resizable-card");

    cards.forEach(card => {
      const handle = card.querySelector(".resize-handle");
      if (!handle) return;

      let startX, startY, startW, startH;

      handle.addEventListener("mousedown", e => {
        e.preventDefault();

        const rect = card.getBoundingClientRect();
        startX = e.clientX;
        startY = e.clientY;
        startW = rect.width;
        startH = rect.height;

        function onMove(ev) {
          const dx = ev.clientX - startX;
          const dy = ev.clientY - startY;

          let newW = startW + dx;
          let newH = startH + dy;

          if (newW < 260) newW = 260;
          if (newH < 240) newH = 240;

          card.style.flex = "0 0 auto";
          card.style.maxWidth = "none";
          card.style.width  = newW + "px";
          card.style.height = newH + "px";

          const canvas = card.querySelector("canvas");
          if (canvas && window.Chart) {
            const chart = Chart.getChart(canvas);
            if (chart) chart.resize();
          }
        }

        function onUp() {
          document.removeEventListener("mousemove", onMove);
          document.removeEventListener("mouseup", onUp);
          document.body.style.userSelect = "";
        }

        document.body.style.userSelect = "none";
        document.addEventListener("mousemove", onMove);
        document.addEventListener("mouseup", onUp);
      });
    });
  })();
  </script>

  <script>
  /* ===================== ROLE DINAMIS ===================== */
  let role = localStorage.getItem("userRole") || "SuperAdmin";
  if (document.getElementById("roleName")) {
    document.getElementById("roleName").innerText = role;
  }

  function openProfile() {
    window.location.href = "/dashboard/profile";
  }

  function logoutUser() {
    localStorage.removeItem("userRole");
    window.location.href = "../login.html";
  }
  </script>

  <script>
  /* LOAD PROFILE (GLOBAL) + LEGEND TOGGLE + FILTER BADGE */
  window.addEventListener("DOMContentLoaded", () => {
    const navPhoto = document.getElementById("navPhoto");
    const roleName = document.getElementById("roleName");

    const savedPhoto = localStorage.getItem("profilePhoto");
    const savedName  = localStorage.getItem("profileName");

    if (navPhoto && savedPhoto) navPhoto.src = savedPhoto;
    if (roleName && savedName) roleName.textContent = savedName;

    document.querySelectorAll(".legend-item").forEach((item) => {
      item.addEventListener("click", () => {
        const index = item.dataset.dataset * 1;
        if (!window.mainChart) return;
        const meta = mainChart.getDatasetMeta(index);
        meta.hidden = meta.hidden === null ? true : !meta.hidden;
        item.classList.toggle("legend-hidden");
        mainChart.update();
      });
    });
  });

  function applyFilterData() {
    const from = document.getElementById("filterFrom").value;
    const to   = document.getElementById("filterTo").value;

    let label = "All data";
    if (from && to)      label = `From ${from} → ${to}`;
    else if (from)       label = `From ${from}`;
    else if (to)         label = `To ${to}`;

    document.getElementById("activeFilterBadge").innerText = "Filter: " + label;
    document.getElementById("activeFilterBadge").style.display = "inline-block";

    closeFilterModal();

    localStorage.setItem("filterFrom", from);
    localStorage.setItem("filterTo", to);

    if (typeof loadAllDashboardData === "function") {
      loadAllDashboardData(from, to);
    }
  }
  </script>

  <script>
  /* SIDEBAR CATEGORY DROPDOWN (OPEN/CLOSE) */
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
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const sidebar    = document.getElementById("sidebar");
      const toggleBtn  = document.getElementById("toggleBtn");
      const toggleIcon = document.getElementById("toggleIcon");

      if (sidebar && toggleBtn && toggleIcon) {
        toggleBtn.addEventListener("click", () => {
          // tambah / hapus class "collapsed" di sidebar
          sidebar.classList.toggle("collapsed");

          // ubah ikon panah kiri <-> kanan
          toggleIcon.classList.toggle("fa-arrow-left");
          toggleIcon.classList.toggle("fa-arrow-right");
        });
      }
    });
  </script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();      // cek status pending / allowed
    renderMenuByRole();    // sembunyikan menu superadmin utk admin
  </script>
</body>
</html>
