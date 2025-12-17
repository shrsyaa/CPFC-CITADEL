<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recovery - Dashboard</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <style>
    /* ====================================================
       PROFILE & SIDEBAR CATEGORY (UMUM)
    ==================================================== */
    .nav-item-category a { display:flex; align-items:center; gap:10px; }

    .profile-dropdown{ position:relative; z-index:9999;}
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

    /* ====================================================
       SIDEBAR: TOMBOL PILIH KATEGORI (MODEL NAV)
    ==================================================== */
    .sidebar-category-wrapper{
      margin-top:12px;
    }

    /* link utama, pakai styling nav-item bawaan */
    .nav-category-toggle{
      display:flex;
      align-items:center;
      gap:10px;
    }
    .nav-category-toggle .caret{
      margin-left:auto;
      font-size:11px;
    }

    /* dropdown di bawah tombol */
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

    /* UL di dalam dropdown */
    .sidebar-category-dropdown ul{
      list-style:none;
      margin:0;
      padding:0;
    }

    /* item kategori (lebar sama kayak kartu pilih kategori) */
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
      flex:1;           /* teks ngisi ruang, X di kanan */
    }
    .sidebar-category-item:hover{
      background:#EDEBFF;
    }

    /* tombol X untuk hapus kategori */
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

    /* item "Kelola kategori sidebar" punya garis atas tipis */
    .sidebar-category-manage{
      border-bottom:1px solid #eee;
    }
    /* item kategori yang sedang aktif (halaman sekarang) */
    .sidebar-category-item.active{
      background:#2D2A6C;
      color:#fff;
    }

    /* X di item aktif ikut putih */
    .sidebar-category-item.active .sidebar-category-remove{
      color:#fff;
    }
    .sidebar-category-item.active .sidebar-category-remove:hover{
      color:#FFE0E0;
    }

    /* ====================================================
       TABLE STYLE
    ==================================================== */
    .unit-table-section h2 {
      font-size:20px; font-weight:700; color:#2D2A6C; margin-bottom:12px;
    }

    .recovery-main-table thead th{
      background:#0026b3; color:#fff; text-align:center;
      font-weight:600; font-size:13px; padding:10px 8px; white-space:nowrap;
    }
    .recovery-main-table tbody td{
      font-size:13px; padding:9px 8px; text-align:center;
    }

    /* status jadi text biasa, tidak seperti button */
    .status-pill{
      display:inline;
      padding:0;
      border-radius:0;
      font-size:12px;
      font-weight:600;
      background:none;
      color:#000;
    }
    .status-proses{ color:#000; }
    .status-realisasi{ color:#000; }

    /* ====================================================
       FLEX LAYOUT (CHART + MINI TABLE)
    ==================================================== */
    .recovery-bottom{
      margin-top:26px;
      display:flex;
      flex-wrap:wrap;
      gap:24px;
      align-items:flex-start;
    }

    /* ====================================================
       CARD
    ==================================================== */
    .recovery-card{
      background:#fff;
      border-radius:18px;
      padding:14px 18px 18px;
      box-shadow:0 4px 18px rgba(0,0,0,0.08);
      position:relative;
      flex:1 1 380px;
      min-width:260px;
      box-sizing:border-box;
    }

    .recovery-card.resizable{
      overflow:hidden;
      min-width:260px;
      min-height:260px;
    }

    .recovery-card h3{
      font-size:15px; font-weight:600; color:#2D2A6C; margin-bottom:10px;
    }

    /* ====================================================
       CHART WRAPPER
    ==================================================== */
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

    /* ====================================================
       MINI TABLE
    ==================================================== */
    .mini-table-wrapper{
      width:100%;
      overflow-x:auto;
    }

    .recovery-mini-table .mini-table{
      width:100%;
      border-collapse:collapse;
      margin-top:4px;
      min-width:650px;
    }
    .recovery-mini-table thead th{
      background:#0026b3; color:#fff; font-size:12px; font-weight:600;
      padding:7px 6px; text-align:center; white-space:nowrap;
    }
    .recovery-mini-table tbody td{
      background:#c3c7de; border:1px solid #9da3c3;
      font-size:12px; padding:6px; text-align:center;
    }
    .recovery-mini-table tbody tr:nth-child(even) td{ background:#b4b8d4; }

    /* ====================================================
       RESIZE HANDLE
    ==================================================== */
    .resize-handle {
      position: absolute;
      width: 18px;
      height: 18px;
      right: 8px;
      bottom: 8px;
      cursor: se-resize;
      background: transparent;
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

    /* ====================================================
       MODAL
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
      box-sizing:border-box;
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

    .color-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin:6px 0;
      font-size:13px;
    }
    .color-row input[type="color"]{
      width:45px;
      height:30px;
      border:none;
      border-radius:6px;
      cursor:pointer;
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

    .category-modal-box {
      width: 420px;
      max-width: 90%;
      background: #fff;
      border-radius: 16px;
      padding: 24px 24px 20px;
      box-shadow: 0 8px 30px rgba(0,0,0,.25);
    }

    .modal-desc {
      font-size: 13px;
      color: #555;
      margin-top: -6px;
      margin-bottom: 10px;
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
    .category-option:hover{
      background:#EDEBFF;
    }
    .category-option input[type="checkbox"]{
      width:16px;
      height:16px;
    }

    /* ============================
       FILTER CHIP (No. SR & Pelaksana)
    ============================ */
    .filter-chip-container{
      display:flex;
      gap:12px;
      margin:14px 0 18px;
      flex-wrap:wrap;
    }

    .filter-chip-wrapper{
      position:relative;
    }

    .filter-chip{
      border:1px solid #d0d0d0;
      padding:6px 14px;
      border-radius:20px;
      font-size:14px;
      font-weight:600;
      color:#000;
      display:flex;
      align-items:center;
      gap:8px;
      cursor:pointer;
      background:#fafafa;
      box-shadow:0 2px 4px rgba(0,0,0,.1);
      transition: background-color .15s, box-shadow .15s, border-color .15s, color .15s;
    }

    .filter-chip:hover{
      background-color:#eaeaea;
      box-shadow:0 3px 6px rgba(0,0,0,.15);
    }

    .filter-chip i{
      font-size:12px;
    }

    .filter-chip.chip-active{
      background:#2D2A6C;
      color:#fff;
      border-color:#2D2A6C;
      box-shadow:0 3px 6px rgba(0,0,0,.2);
    }

    .filter-chip.chip-active i{
      transform:rotate(180deg);
    }

    .chip-dropdown{
      position:absolute;
      top:calc(100% + 6px);
      left:0;
      min-width:160px;
      background:#fff;
      box-shadow:0 6px 18px rgba(0,0,0,.15);
      border-radius:10px;
      padding:8px 10px;
      font-size:13px;
      max-height:210px;
      overflow-y:auto;
      box-sizing:border-box;
      display:none;
      z-index:50;
    }
    .chip-dropdown.show{
      display:block;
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

    .chip-search-input{
      width:100%;
      padding:6px 8px;
      font-size:13px;
      border-radius:6px;
      border:1px solid #ccc;
      margin-bottom:6px;
      box-sizing:border-box;
    }
  </style>
</head>

<body>

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="logo-container">
        <a href="index.html"><img src="../img/cpfcLogoNoBG.png" class="logo"></a>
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
      <h1 class="header-title">Recovery</h1>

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

      <!-- CHARTS DI ATAS TABEL -->
      <section class="recovery-bottom">
        <div class="recovery-card recovery-pie resizable">
          <h3>Komposisi Status SR</h3>
          <div class="chart-wrapper"><canvas id="recoveryPie"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <div class="recovery-card recovery-bar resizable">
          <h3>Top KA berdasarkan jumlah SR</h3>
          <div class="chart-wrapper"><canvas id="recoveryBar"></canvas></div>
          <div class="resize-handle"></div>
        </div>

        <div class="recovery-card recovery-mini-table">
          <h3>Ringkasan SR Terbaru</h3>
          <div class="mini-table-wrapper">
            <table class="mini-table">
              <thead>
                <tr>
                  <th>Tanggal</th>
                  <th>No SR</th>
                  <th>Jenis</th>
                  <th>Kompensasi</th>
                  <th>jml</th>
                  <th>Pelaksana</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody id="recoverySummaryBody"></tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- TABLE -->
      <section class="unit-table-section">
        <h2>Daftar SR Recovery</h2>

        <!-- FILTER CHIP -->
        <div class="filter-chip-container">
          <div class="filter-chip-wrapper">
            <div class="filter-chip" id="chipNoSr">
              <span class="chip-text" data-default="No. SR">No. SR</span>
              <span class="chip-clear" data-type="noSr">&times;</span>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="chip-dropdown" id="dropdownNoSr"></div>
          </div>

          <div class="filter-chip-wrapper">
            <div class="filter-chip" id="chipPelaksana">
              <span class="chip-text" data-default="Pelaksana">Pelaksana</span>
              <span class="chip-clear" data-type="pelaksana">&times;</span>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="chip-dropdown" id="dropdownPelaksana"></div>
          </div>
        </div>

        <table class="unit-table recovery-main-table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>No SR</th>
              <th>Pelaksana</th>
              <th>Alokasi</th>
              <th>KA</th>
              <th>Jenis SR</th>
              <th>Kompensasi</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="recoveryMainBody"></tbody>
        </table>
      </section>

    </main>
  </div>

  <!-- ======================= MODAL KATEGORI SIDEBAR ======================= -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box category-modal-box">

      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <p class="modal-desc">
        Pilih kategori yang ingin ditampilkan di sidebar. Bisa lebih dari satu.
      </p>

      <div class="category-list" id="categoryList">
        <!-- JS akan generate isi checkbox -->
      </div>

      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>

    </div>
  </div>

  <!-- ================== MODAL FILTER ================== -->
  <div id="filterModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Range Date</h2>
      <label class="modal-label">Dari tanggal</label>
      <input type="date" id="filterFrom" class="modal-input">
      <label class="modal-label">Sampai tanggal</label>
      <input type="date" id="filterTo" class="modal-input">

      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeFilterModal()">Batal</button>
        <button class="modal-apply" onclick="applyFilterData()">Terapkan</button>
      </div>
    </div>
  </div>

  <!-- ================== MODAL SYNC ================== -->
  <div id="syncModal" class="modal-overlay">
    <div class="modal-box" id="syncModalBox">
      <h2 class="modal-title">Sync Data</h2>
      <div id="syncLoading" class="sync-loading">
        <div class="spinner"></div>
        <span>Menyinkronkan data...</span>
      </div>
      <div id="syncDone" style="display:none;">
    
      </div>
      <div class="modal-actions">
        <button class="modal-apply" onclick="closeSyncModal()">Tutup</button>
      </div>
    </div>
  </div>

  <!-- ================== MODAL WARNA ================== -->
  <div id="colorModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Change Chart Colors</h2>
      <div class="color-row">
        <span>Realisasi</span>
        <input type="color" id="colorRealisasi">
      </div>
      <div class="color-row">
        <span>Eskalasi</span>
        <input type="color" id="colorEskalasi">
      </div>
      <div class="color-row">
        <span>Proses</span>
        <input type="color" id="colorProses">
      </div>
      <div class="color-row">
        <span>Tunggu eskalasi</span>
        <input type="color" id="colorTunggu">
      </div>
      <div class="color-row">
        <span>Bar chart KA</span>
        <input type="color" id="colorBar">
      </div>

      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeColorModal()">Batal</button>
        <button class="modal-apply" onclick="saveColorSettings()">Simpan</button>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/sidebar-categories.js') }}"></script>
<script src="{{ asset('js/auth.js') }}"></script>
<script src="{{ asset('js/recovery.js') }}"></script>


  <script>
    if (window.Chart && window.ChartDataLabels) {
      Chart.register(ChartDataLabels);
    }

    const RECOVERY_COLOR_KEY = "recoveryChartColors";

    let recoveryColors = {
      realisasi:      "#3498DB",
      eskalasi:       "#E74C3C",
      proses:         "#9B59B6",
      tungguEskalasi: "#F1C40F",
      bar:            "#3498DB"
    };

    

    const activeFilters = { noSr: null, pelaksana: null };
    let currentOpenDropdown = null;
    let pieChart = null;
    let barChart = null;

    (function loadRecoveryColors(){
      try{
        const saved = localStorage.getItem(RECOVERY_COLOR_KEY);
        if(saved){
          const parsed = JSON.parse(saved);
          recoveryColors = { ...recoveryColors, ...parsed };
        }
      }catch(e){
        console.warn("Failed load recovery colors", e);
      }
    })();

    document.addEventListener("DOMContentLoaded", function () {
      const sidebar   = document.getElementById("sidebar");
      const toggleBtn = document.getElementById("toggleBtn");
      const toggleIcon= document.getElementById("toggleIcon");

      if (toggleBtn && sidebar && toggleIcon){
        toggleBtn.addEventListener("click", () => {
          sidebar.classList.toggle("collapsed");
          toggleIcon.classList.toggle("fa-arrow-right");
          toggleIcon.classList.toggle("fa-arrow-left");
        });
      }

      const roleToggle = document.getElementById("roleToggle");
      const roleMenu   = document.getElementById("roleMenu");
      const navPhoto   = document.getElementById("navPhoto");
      const roleName   = document.getElementById("roleName");

      const savedPhoto = localStorage.getItem("profilePhoto");
      if (savedPhoto && navPhoto) navPhoto.src = savedPhoto;

      const savedName  = localStorage.getItem("profileName");
      if (savedName && roleName) roleName.textContent = savedName;

      if (roleToggle && roleMenu){
        roleToggle.addEventListener("click", (e)=>{
          e.stopPropagation();
          roleMenu.classList.toggle("show");
        });
        window.addEventListener("click", ()=> roleMenu.classList.remove("show"));
      }

      // dropdown "Pilih kategori"
      const sidebarCatToggle   = document.getElementById("sidebarCategoryToggle");
      const sidebarCatDropdown = document.getElementById("sidebarCategoryDropdown");
      if (sidebarCatToggle && sidebarCatDropdown){
        sidebarCatToggle.addEventListener("click", function(e){
          e.stopPropagation();
          sidebarCatDropdown.classList.toggle("show");
        });

        window.addEventListener("click", function(){
          sidebarCatDropdown.classList.remove("show");
        });

        sidebarCatDropdown.addEventListener("click", function(e){
          e.stopPropagation();
        });
      }

      renderRecoveryTables();
      setupFilterChips();
      initRecoveryCharts();
    });

    function rowPassesFilter(row){
      if (activeFilters.noSr && row.no !== activeFilters.noSr) return false;
      if (activeFilters.pelaksana && row.pelaksana !== activeFilters.pelaksana) return false;
      return true;
    }

    function renderRecoveryTables(){
      const mainBody    = document.getElementById("recoveryMainBody");
      const summaryBody = document.getElementById("recoverySummaryBody");
      if (!mainBody || !summaryBody) return;

      mainBody.innerHTML = "";
      summaryBody.innerHTML = "";

      const filtered = recoveryData.filter(rowPassesFilter);

      filtered.forEach(r=>{
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${r.tanggal}</td>
          <td>${r.no}</td>
          <td>${r.pelaksana}</td>
          <td>${r.alokasi}</td>
          <td>${r.ka}</td>
          <td>${r.jenis}</td>
          <td>${r.komp}</td>
          <td>
            <span class="status-pill ${r.status === "Proses" ? "status-proses" : "status-realisasi"}">
              ${r.status}
            </span>
          </td>
        `;
        mainBody.appendChild(tr);
      });

      filtered.forEach(r=>{
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td>${r.tanggal.split(", ")[1]}</td>
          <td>${r.no}</td>
          <td>${r.jenis}</td>
          <td>${r.komp}</td>
          <td>835</td>
          <td>${r.pelaksana}</td>
          <td>dibagikan di atas KA</td>
        `;
        summaryBody.appendChild(tr);
      });

      updateChipLabels();
    }

    function setupFilterChips(){
      const chipNoSr       = document.getElementById("chipNoSr");
      const chipPelaksana  = document.getElementById("chipPelaksana");
      const dropdownNoSr   = document.getElementById("dropdownNoSr");
      const dropdownPelaks = document.getElementById("dropdownPelaksana");

      if (!chipNoSr || !chipPelaksana || !dropdownNoSr || !dropdownPelaks) return;

      const clearNoSr = chipNoSr.querySelector(".chip-clear");
      const clearPel  = chipPelaksana.querySelector(".chip-clear");

      if (clearNoSr){
        clearNoSr.addEventListener("click", function(e){
          e.stopPropagation();
          activeFilters.noSr = null;
          renderRecoveryTables();
          closeChipDropdowns();
        });
      }

      if (clearPel){
        clearPel.addEventListener("click", function(e){
          e.stopPropagation();
          activeFilters.pelaksana = null;
          renderRecoveryTables();
          closeChipDropdowns();
        });
      }

      chipNoSr.addEventListener("click", function(e){
        e.stopPropagation();
        openChipDropdown("noSr");
      });

      chipPelaksana.addEventListener("click", function(e){
        e.stopPropagation();
        openChipDropdown("pelaksana");
      });

      dropdownNoSr.addEventListener("click", function(e){
        e.stopPropagation();
      });
      dropdownPelaks.addEventListener("click", function(e){
        e.stopPropagation();
      });

      window.addEventListener("click", function(){
        closeChipDropdowns();
      });
    }

    function closeChipDropdowns(){
      const dropdownNoSr   = document.getElementById("dropdownNoSr");
      const dropdownPelaks = document.getElementById("dropdownPelaksana");
      if (dropdownNoSr) dropdownNoSr.classList.remove("show");
      if (dropdownPelaks) dropdownPelaks.classList.remove("show");
      currentOpenDropdown = null;
    }

    function openChipDropdown(type){
      const dropdownNoSr   = document.getElementById("dropdownNoSr");
      const dropdownPelaks = document.getElementById("dropdownPelaksana");

      if (!dropdownNoSr || !dropdownPelaks) return;

      const isNoSr   = type === "noSr";
      const dropdown = isNoSr ? dropdownNoSr : dropdownPelaks;

      if (currentOpenDropdown === type && dropdown.classList.contains("show")) {
        dropdown.classList.remove("show");
        currentOpenDropdown = null;
        return;
      }

      closeChipDropdowns();
      currentOpenDropdown = type;

      const values = [...new Set(recoveryData.map(r => isNoSr ? r.no : r.pelaksana))];

      const searchId        = isNoSr ? "noSrSearchInput"      : "pelaksanaSearchInput";
      const containerId     = isNoSr ? "noSrOptionsContainer" : "pelaksanaOptionsContainer";
      const optionClass     = isNoSr ? "noSr-option"          : "pelaksana-option";
      const placeholderText = isNoSr ? "Cari No. SR..."       : "Cari Pelaksana...";
      const allLabelText    = isNoSr ? "Semua No. SR"         : "Semua Pelaksana";

      dropdown.innerHTML = `
        <input type="text" id="${searchId}" class="chip-search-input" placeholder="${placeholderText}">
        <div class="chip-dropdown-option chip-dropdown-option-all" data-value="">
          ${allLabelText}
        </div>
        <div id="${containerId}">
          ${values.map(v => `
            <div class="chip-dropdown-option ${optionClass}" data-value="${v}">
              ${v}
            </div>
          `).join("")}
        </div>
      `;
      dropdown.classList.add("show");

      dropdown.querySelectorAll(".chip-dropdown-option").forEach(opt=>{
        opt.addEventListener("click", function(){
          const val = this.getAttribute("data-value");
          if (isNoSr){
            activeFilters.noSr = val || null;
          }else{
            activeFilters.pelaksana = val || null;
          }
          renderRecoveryTables();
          closeChipDropdowns();
        });
      });

      const searchInput = document.getElementById(searchId);
      const container   = document.getElementById(containerId);

      if (searchInput && container){
        searchInput.addEventListener("input", function(){
          const term = this.value.toLowerCase();
          container.querySelectorAll(`.${optionClass}`).forEach(opt=>{
            const text = opt.textContent.toLowerCase();
            opt.style.display = text.includes(term) ? "" : "none";
          });
        });
      }
    }

    function updateChipLabels(){
      const chipNoSr      = document.getElementById("chipNoSr");
      const chipPelaksana = document.getElementById("chipPelaksana");

      if (chipNoSr){
        const textEl = chipNoSr.querySelector(".chip-text");
        if (textEl){
          const def = textEl.dataset.default || "No. SR";
          textEl.textContent = activeFilters.noSr ? `${def}: ${activeFilters.noSr}` : def;
        }
        chipNoSr.classList.toggle("chip-active", !!activeFilters.noSr);
      }

      if (chipPelaksana){
        const textEl = chipPelaksana.querySelector(".chip-text");
        if (textEl){
          const def = textEl.dataset.default || "Pelaksana";
          textEl.textContent = activeFilters.pelaksana ? `${def}: ${activeFilters.pelaksana}` : def;
        }
        chipPelaksana.classList.toggle("chip-active", !!activeFilters.pelaksana);
      }
    }

    function initRecoveryCharts(){
      if(!window.Chart) return;

      const pieCtx = document.getElementById("recoveryPie")?.getContext("2d");
      const barCtx = document.getElementById("recoveryBar")?.getContext("2d");

      if (pieCtx){
        if (pieChart) pieChart.destroy();
        pieChart = new Chart(pieCtx, {
          type:"pie",
          data:{
            labels:["realisasi","eskalasi","proses","tunggu eskalasi"],
            datasets:[{
              data:[30,10,15,45],
              backgroundColor:[
                recoveryColors.realisasi,
                recoveryColors.eskalasi,
                recoveryColors.proses,
                recoveryColors.tungguEskalasi
              ],
              borderWidth:1
            }]
          },
          options:{
            responsive:true,
            maintainAspectRatio:false,
            plugins:{
              legend:{
                position:"top",
                labels:{ font:{ size:13 } }
              },
              title:{ display:false },
              datalabels:{
                color:"#fff",
                font:{ size:12, weight:"bold" },
                formatter:(value)=> value
              }
            },
            layout:{ padding:5 }
          }
        });
      }

      if (barCtx){
        if (barChart) barChart.destroy();
        barChart = new Chart(barCtx, {
          type:"bar",
          data:{
            labels:[
              "6 argo semeru",
              "7 bima",
              "176 menoreh",
              "30F argo anjasmoro",
              "105 gajahwong",
              "204 tegal bahari",
              "s1 sindang marga"
            ],
            datasets:[{
              label:"Jumlah SR",
              data:[4,3,2,2,2,2,2],
              backgroundColor: recoveryColors.bar,
              borderRadius:4,
              maxBarThickness:24
            }]
          },
          options:{
            indexAxis:"y",
            responsive:true,
            maintainAspectRatio:false,
            scales:{
              x:{ ticks:{ font:{ size:11 } }, grid:{ display:false } },
              y:{ ticks:{ font:{ size:11 } }, grid:{ display:false } }
            },
            plugins:{
              legend:{ display:false },
              title:{ display:false },
              datalabels:{
                anchor:"end",
                align:"end",
                color:"#000",
                font:{ size:11, weight:"bold" },
                formatter:(value)=> value
              }
            },
            layout:{ padding:{ top:10,right:10,bottom:10,left:5 } }
          }
        });
      }
    }

    function openFilterModal(){ document.getElementById("filterModal").classList.add("show"); }
    function closeFilterModal(){ document.getElementById("filterModal").classList.remove("show"); }
    function applyFilterData(){ closeFilterModal(); alert("Filter data diterapkan."); }

    function openSyncModal(){
      const modal = document.getElementById("syncModal");
      const loading = document.getElementById("syncLoading");
      const done    = document.getElementById("syncDone");
      loading.style.display = "flex";
      done.style.display = "none";
      modal.classList.add("show");

      setTimeout(()=>{
        loading.style.display = "none";
        done.style.display = "block";
      }, 1500);
    }
    function closeSyncModal(){ document.getElementById("syncModal").classList.remove("show"); }

    function openColorModal(){
      document.getElementById("colorRealisasi").value = recoveryColors.realisasi;
      document.getElementById("colorEskalasi").value  = recoveryColors.eskalasi;
      document.getElementById("colorProses").value    = recoveryColors.proses;
      document.getElementById("colorTunggu").value    = recoveryColors.tungguEskalasi;
      document.getElementById("colorBar").value       = recoveryColors.bar;
      document.getElementById("colorModal").classList.add("show");
    }
    function closeColorModal(){ document.getElementById("colorModal").classList.remove("show"); }
    function saveColorSettings(){
      recoveryColors.realisasi      = document.getElementById("colorRealisasi").value;
      recoveryColors.eskalasi       = document.getElementById("colorEskalasi").value;
      recoveryColors.proses         = document.getElementById("colorProses").value;
      recoveryColors.tungguEskalasi = document.getElementById("colorTunggu").value;
      recoveryColors.bar            = document.getElementById("colorBar").value;

      localStorage.setItem(RECOVERY_COLOR_KEY, JSON.stringify(recoveryColors));

      if (pieChart){
        pieChart.data.datasets[0].backgroundColor = [
          recoveryColors.realisasi,
          recoveryColors.eskalasi,
          recoveryColors.proses,
          recoveryColors.tungguEskalasi
        ];
        pieChart.update();
      }
      if (barChart){
        barChart.data.datasets[0].backgroundColor = recoveryColors.bar;
        barChart.update();
      }

      closeColorModal();
    }

    function openProfile(){ window.location.href = "/dashboard/profile"; }
    function logoutUser(){
      localStorage.removeItem("userRole");
      window.location.href = "../login.html";
    }

    (function () {
      const cards = document.querySelectorAll(".recovery-card.resizable");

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
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
</body>
</html>
