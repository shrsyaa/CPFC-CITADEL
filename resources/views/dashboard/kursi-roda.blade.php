<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kursi Roda - Dashboard</title>

 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    /* ====================================================
       PROFILE DROPDOWN
    ==================================================== */
    .profile-dropdown{ position:relative; z-index:9999;}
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
    .dropdown-menu{
      position:absolute; top:48px; right:0;
      width:180px; background:#fff; border-radius:12px;
      box-shadow:0 4px 12px rgba(0,0,0,.12);
      display:none; flex-direction:column; padding:6px 0;
    }
    .dropdown-menu.show{display:flex;}
    .dropdown-item{
      padding:10px 18px; font-size:14px; font-weight:500;
      color:#2D2A6C; cursor:pointer; border:none; background:none;
      text-align:left;
    }
    .dropdown-item:hover{background:#f5f5f7;}
    .dropdown-item.logout{color:#E53935;font-weight:600;}

    /* ====================================================
       SIDEBAR: PILIH KATEGORI (MODEL NAV, SAMA HALAMAN LAIN)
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

    /* ====================================================
       BODY KURSI RODA
    ==================================================== */
    .kursi-roda-layout{
      margin-top:10px;
      display:flex;
      flex-direction:column;
      gap:18px;
    }

    .kursi-row{
      display:flex;
      flex-wrap:wrap;
      gap:20px;
      width:100%;
      align-items:flex-start;
    }

    .kursi-card{
      background:#fff;
      border-radius:16px;
      padding:16px 18px 18px;
      box-shadow:0 4px 14px rgba(0,0,0,.06);
      display:flex;
      flex-direction:column;
      position:relative;
      box-sizing:border-box;
      flex:1 1 330px;
      min-width:300px;
    }

    /* card yang boleh di-resize */
    .kursi-card.resizable{
      min-width:260px;
    }

    .kursi-card h2{
      font-size:15px;
      font-weight:600;
      color:#2D2A6C;
      margin:0;
    }
    .kursi-card .card-subtitle{
      font-size:12px;
      color:#8c8fa5;
      margin-top:2px;
    }

    .chart-wrapper{
      margin-top:10px;
      height:240px;
      position:relative;
    }
    .chart-wrapper canvas{
      width:100% !important;
      height:100% !important;
      display:block;
    }

    .minuman-table{
      width:100%; border-collapse:collapse; font-size:12px;
    }
    .minuman-table th,.minuman-table td{
      padding:6px 8px; border-bottom:1px solid #ececf4; white-space:nowrap; text-align:left;
    }
    .minuman-table th{
      background:#f6f6fb; font-weight:600; color:#555a7a;
    }
    .minuman-table tbody tr:hover{background:#f9f9ff;}

    .legend-custom{
      display:flex; gap:12px; font-size:12px; margin-top:6px; color:#555a7a; flex-wrap:wrap;
    }
    .legend-dot{width:10px;height:10px;border-radius:999px;display:inline-block;}

    /* ====================================================
       MODAL
    ==================================================== */
    .modal-overlay{
      position:fixed; inset:0; background:rgba(0,0,0,.35); backdrop-filter:blur(3px);
      display:none; justify-content:center; align-items:center; z-index:9999;
    }
    .modal-overlay.show{display:flex;}

    .modal-box{
      width:380px; max-width:90%; background:#fff; border-radius:15px;
      padding:22px 24px; box-shadow:0 8px 30px rgba(0,0,0,.25); font-size:14px;
    }

    .modal-title{ font-size:19px; font-weight:700; margin-bottom:12px; color:#2D2A6C; }
    .modal-label{ display:block;font-weight:600;margin:8px 0 4px;color:#2D2A6C; }
    .modal-input{
      width:100%; padding:8px 10px; border-radius:8px;
      border:1px solid #bbb; font-size:13px;
    }

    .modal-actions{ display:flex; justify-content:flex-end; gap:10px; margin-top:18px; }
    .modal-cancel{
      background:#ccc; padding:8px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600;
    }
    .modal-apply{
      background:#2D2A6C; color:#fff; padding:8px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600;
    }

    .color-row{
      display:flex; justify-content:space-between; align-items:center;
      margin:6px 0; font-size:13px;
    }
    .color-row input[type="color"]{
      width:45px; height:30px; border:none; border-radius:6px; cursor:pointer;
    }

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

    /* CATEGORY LIST (MODAL) */
    .category-list {
      margin-top: 10px;
      border: 1px solid #d0d0d0;
      background: #ffffff;
      border-radius: 12px;
      padding: 10px;
      max-height: 260px;
      overflow-y: auto;

      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .category-option {
      display: flex;
      align-items: center;
      padding: 7px 8px;
      border-radius: 8px;
      cursor: pointer;
      gap: 8px;
      transition: 0.15s;
    }

    .category-option:hover {
      background: #F2F0FF;
    }

    .category-option input[type="checkbox"] {
      cursor: pointer;
      width: 16px;
      height: 16px;
    }

    /* =========================================================
       RESPONSIVE FIX
    ========================================================= */

    /* OVERRIDE inline style tabel (card daftar list) */
    .kursi-card[style*="430px"] {
      flex: 1 1 100% !important;
      min-width: 100% !important;
      width: 100% !important;
    }

    .kursi-card[style*="430px"] table {
      min-width: 650px;
    }

    /* Tablet */
    @media (max-width:1024px){

      .kursi-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
      }

      .kursi-card {
        flex: 1 1 auto !important;
        min-width: 0 !important;
      }

      .kursi-card[style*="430px"] {
        grid-column: span 2;
      }

      .chart-wrapper {
        height: 200px !important;
      }
    }

    /* HP */
    @media (max-width:768px){

      .kursi-row {
        display: flex;
        flex-direction: column;
      }

      .kursi-card {
        width: 100% !important;
        min-width: 100% !important;
      }

      .chart-wrapper {
        height: 180px !important;
      }

      .dashboard-actions .action-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
      }
    }

    /* Small phones */
    @media (max-width:480px){
      .chart-wrapper {
        height: 150px !important;
      }
      .dashboard-actions .action-buttons{
        grid-template-columns:1fr;
      }
      .kursi-card[style*="430px"] table {
        min-width: 550px;
      }
    }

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


  <!-- ================= MAIN CONTENT ================ -->
  <div class="content-wrapper">
    <header class="header">
      <h1 class="header-title">Kursi Roda</h1>

      <div class="profile-dropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder" alt="Profile">
          <span id="roleName">SuperAdmin</span>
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

    <main class="unit-sarana-page">

      <!-- ACTION BUTTONS -->
      <section class="dashboard-actions">
        <div class="action-buttons">
          <!-- <button class="btn btn-filter" onclick="openFilterModal()">Range date</button>
          <button class="btn btn-sync" onclick="openSyncModal()">Sync data</button> -->
          <button class="btn btn-color" onclick="openColorModal()">Change chart colors</button>
        </div>
      </section>

      <!-- BODY -->
      <section class="kursi-roda-layout">

        <!-- ROW 1: 3 grafik bar (resizable) -->
        <div class="kursi-row">

          <div class="kursi-card resizable">
            <h2>Top 10 Stasiun</h2>
            <span class="card-subtitle">Jumlah permintaan kursi roda</span>
            <div class="chart-wrapper">
              <canvas id="chartTopStasiun"></canvas>
            </div>
            <div class="resize-handle"></div>
          </div>

          <div class="kursi-card resizable">
            <h2>Top 10 KA</h2>
            <span class="card-subtitle">Layanan kursi roda per KA</span>
            <div class="chart-wrapper">
              <canvas id="chartTopKA"></canvas>
            </div>
            <div class="resize-handle"></div>
          </div>

          <div class="kursi-card resizable">
            <h2>Total Kursi Roda per Tahun</h2>
            <span class="card-subtitle">Agregat tahunan</span>
            <div class="chart-wrapper">
              <canvas id="chartKursiTahunan"></canvas>
            </div>
            <div class="resize-handle"></div>
          </div>

        </div>

        <!-- ROW 2: Tren per Bulan (resizable) -->
        <div class="kursi-row">
          <div class="kursi-card resizable" style="width:100%;">
            <h2>Tren Permintaan Kursi Roda per Bulan</h2>
            <span class="card-subtitle">Perbandingan tahun sebelumnya dan tahun berjalan</span>

            <div class="chart-wrapper" style="height:260px;">
              <canvas id="chartKursiBulanan"></canvas>
            </div>

            <div class="legend-custom">
              <span><span class="legend-dot" id="legendPrev"></span> Tahun Sebelumnya</span>
              <span><span class="legend-dot" id="legendCurr"></span> Tahun Berjalan</span>
            </div>

            <div class="resize-handle"></div>
          </div>
        </div>

        <!-- ROW 3: Daftar list (paling bawah, TIDAK resizable) -->
        <div class="kursi-row">
          <div class="kursi-card" style="flex:1 1 430px; min-width:430px;">
            <h2>Permintaan Kursi Roda Terakhir</h2>

            <div style="max-height:260px; overflow:auto; margin-top:10px;">
              <table class="minuman-table">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>KA</th>
                    <th>Stasiun</th>
                    <th>Kategori</th>
                  </tr>
                </thead>
                <tbody>
@forelse($latest as $row)
  <tr>
    <td>{{ \Carbon\Carbon::parse($row->tanggal_kasus)->format('d M Y') }}</td>
    <td>{{ $row->kereta_api ?? '-' }}</td>
    <td>{{ $row->stasiun ?? '-' }}</td>
    <td>{{ $row->kategori ?? '-' }}</td>
  </tr>
@empty
  <tr>
    <td colspan="4" style="text-align:center;color:#999;">
      Tidak ada data
    </td>
  </tr>
@endforelse
</tbody>

              </table>
            </div>
          </div>
        </div>

      </section>

    </main>
  </div>


  <!-- MODAL KATEGORI -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <p class="modal-desc">Pilih kategori yang ingin ditampilkan di sidebar.</p>
      <div class="category-list" id="categoryList"></div>
      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- MODAL RANGE DATE -->
  <div id="filterModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Range Date Kursi Roda</h2>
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

  <!-- MODAL SYNC -->
  <div id="syncModal" class="modal-overlay">
    <div class="modal-box">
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

  <!-- MODAL WARNA -->
  <div id="colorModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Change chart colors - Kursi Roda</h2>

      <div class="color-row"><span>Bar Top Stasiun</span><input type="color" id="colorTopStasiun"></div>
      <div class="color-row"><span>Bar Top KA</span><input type="color" id="colorTopKA"></div>
      <div class="color-row"><span>Bar Tahunan</span><input type="color" id="colorTahunan"></div>
      <div class="color-row"><span>Line Tahun Sebelumnya</span><input type="color" id="colorPrev"></div>
      <div class="color-row"><span>Line Tahun Berjalan</span><input type="color" id="colorCurr"></div>

      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeColorModal()">Batal</button>
        <button class="modal-apply" onclick="saveColorSettings()">Simpan</button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="../js/sidebar-categories.js"></script>
  <script src="../js/kursi-roda.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const sidebar   = document.getElementById("sidebar");
      const toggleBtn = document.getElementById("toggleBtn");
      const toggleIcon= document.getElementById("toggleIcon");

      if (toggleBtn && sidebar && toggleIcon){
        toggleBtn.addEventListener("click",()=>{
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
      if(savedPhoto && navPhoto) navPhoto.src = savedPhoto;

      const savedName = localStorage.getItem("profileName");
      if(savedName && roleName) roleName.textContent = savedName;

      if (roleToggle && roleMenu){
        roleToggle.addEventListener("click",(e)=>{
          e.stopPropagation();
          roleMenu.classList.toggle("show");
        });
        window.addEventListener("click",()=> roleMenu.classList.remove("show"));
      }

      // DROPDOWN "PILIH KATEGORI" SIDEBAR
      const sidebarCatToggle   = document.getElementById("sidebarCategoryToggle");
      const sidebarCatDropdown = document.getElementById("sidebarCategoryDropdown");

      if (sidebarCatToggle && sidebarCatDropdown){
        sidebarCatToggle.addEventListener("click",(e)=>{
          e.stopPropagation();
          sidebarCatDropdown.classList.toggle("show");
        });

        window.addEventListener("click",()=>{
          sidebarCatDropdown.classList.remove("show");
        });

        sidebarCatDropdown.addEventListener("click",(e)=>{
          e.stopPropagation();
        });
      }

      // INIT RESIZE UNTUK KARTU GRAFIK
      initKursiResizeCards();
    });

    function openProfile(){ window.location.href = "/dashboard/profile"; }
    function logoutUser(){
      localStorage.removeItem("userRole");
      window.location.href = "../login.html";
    }

    // MODAL KATEGORI SIDEBAR
    function openCategoryModal() {
      const m = document.getElementById("categoryModal");
      if (m) m.classList.add("show");
    }
    function closeCategoryModal() {
      const m = document.getElementById("categoryModal");
      if (m) m.classList.remove("show");
    }

    // RESIZE CARD: DRAG SUDUT BAWAH KANAN (untuk .kursi-card.resizable)
    function initKursiResizeCards(){
      const cards = document.querySelectorAll(".kursi-card.resizable");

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
            if (newH < 220) newH = 220;

            card.style.flex = "0 0 auto";
            card.style.maxWidth = "none";
            card.style.width  = newW + "px";
            card.style.height = newH + "px";

            // hitung tinggi chart-wrapper supaya grafik ikut membesar
            const wrapper = card.querySelector(".chart-wrapper");
            if (wrapper) {
              const titleH    = card.querySelector("h2")?.offsetHeight || 0;
              const subtitleH = card.querySelector(".card-subtitle")?.offsetHeight || 0;
              const padding   = 40; // padding + jarak kecil
              let h = newH - (titleH + subtitleH + padding);
              if (h < 150) h = 150;
              wrapper.style.height = h + "px";
            }

            const canvas = card.querySelector("canvas");
            if (canvas && window.Chart && typeof Chart.getChart === "function") {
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
    }
  </script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
  <script>
  document.addEventListener("DOMContentLoaded", () => {
    const rows = json($latest);

    const tbody = document.getElementById("kursiRodaLatestBody");
    if (!tbody) return;

    tbody.innerHTML = "";

    rows.forEach(r => {
      tbody.innerHTML += `
        <tr>
          <td>${r.tanggal_kasus}</td>
          <td>${r.kereta_api ?? '-'}</td>
          <td>${r.stasiun ?? '-'}</td>
          <td>${r.kategori ?? '-'}</td>
        </tr>
      `;
    });
  });
</script>

</body>
</html>
