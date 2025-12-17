<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>KPI - Dashboard</title>

  <!-- GLOBAL CSS -->
 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    /* ===========================
       KATEGORI DINAMIS (X BUTTON)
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
       (DISAMAIN DENGAN index.html)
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
       HEADER & PROFILE DROPDOWN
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
       KPI PAGE LAYOUT
    ============================ */
    .kpi-page{
      padding-top: calc(70px + 20px); /* navbar + jarak */
      padding-left: 40px;
      padding-right: 40px;
      padding-bottom: 40px;
    }
    .kpi-title{
      font-size:20px;color:#2D2A6C;font-weight:600;
      margin-bottom:20px;text-align:center;
    }

    .kpi-box-group{
      display:flex;flex-wrap:wrap;gap:20px;
      justify-content:center;margin-bottom:32px;
    }
    .kpi-box{
      background:#001bb7;padding:18px 22px;border-radius:16px;
      width:230px;color:#fff;
      box-shadow:0 10px 24px rgba(0,0,0,.16);
      transition:.2s;
    }
    .kpi-box:hover{transform:translateY(-4px);}

    .kpi-label{font-size:14px;opacity:.95;margin-bottom:8px;}
    .kpi-value{font-size:30px;font-weight:700;}
    .kpi-value span{font-size:15px;margin-left:4px;opacity:.9;}

    /* ===========================
       STAFF LIST + DROPDOWN
    ============================ */
    .kpi-staff-list{
      display:flex;flex-direction:column;gap:14px;
    }

    .kpi-staff-header{
      background:#ffffff;border-radius:12px;
      padding:14px 18px;display:flex;
      justify-content:space-between;align-items:center;
      box-shadow:0 2px 8px rgba(0,0,0,.08);
      font-size:14px;font-weight:500;
    }

    .staff-name{color:#2D2A6C;font-weight:600;}
    .staff-actions{display:flex;align-items:center;gap:8px;}

    .btn-view{
      background:#0052ff;color:#fff;border:none;
      border-radius:999px;padding:6px 18px;
      font-size:13px;font-weight:600;cursor:pointer;
      box-shadow:0 4px 10px rgba(0,0,0,.12);
    }
    .btn-view:hover{background:#003fd1;}

    .btn-toggle{
      width:32px;height:32px;border-radius:999px;
      border:1px solid #ddd;display:flex;
      align-items:center;justify-content:center;
      background:#fff;cursor:pointer;
    }
    .btn-toggle:hover{background:#f5f5f5;}

    .staff-block.open .kpi-staff-header{
      background:#0052ff;color:#fff;
      box-shadow:0 8px 18px rgba(0,0,0,.18);
    }
    .staff-block.open .staff-name{color:#fff;}
    .staff-block.open .btn-view.main-view{
      background:#ffffff;color:#0052ff;box-shadow:none;
    }
    .staff-block.open .btn-toggle{
      background:#0040d0;border:none;color:#fff;
    }

    /* DETAIL */
    .staff-detail{
      margin-top:0;background:#ffffff;
      border-radius:0 0 12px 12px;
      box-shadow:0 8px 18px rgba(0,0,0,.14);
      padding:16px 20px 20px;display:none;
    }
    .staff-block.open .staff-detail{display:block;}

    .staff-detail-actions{
      display:flex;gap:10px;margin-bottom:15px;
    }

    .detail-kpi-grid{
      display:grid;
      grid-template-columns:repeat(2, minmax(0,1fr));
      gap:18px;
    }

    .detail-kpi-card{
      background:#0052ff;border-radius:14px;
      padding:16px 18px;color:#fff;
      box-shadow:0 6px 14px rgba(0,0,0,.14);
      font-size:13px;
    }
    .detail-kpi-title{
      display:flex;align-items:center;gap:6px;
      font-weight:600;margin-bottom:8px;
    }
    .detail-kpi-sub{
      font-weight:600;margin-top:8px;margin-bottom:4px;
    }
    .detail-kpi-row{
      display:flex;justify-content:space-between;
      flex-wrap:wrap;gap:4px;
    }

    /* ===========================
       FULLSCREEN MODAL (VIEW + EDIT)
    ============================ */
    .kpi-modal{
      position:fixed;inset:0;
      background:rgba(0,0,0,.45);
      display:none;justify-content:center;
      align-items:center;z-index:99999;
      padding:20px;
    }
    .kpi-modal.show{display:flex;}

    .kpi-modal-inner{
      background:#f5f7ff;
      border-radius:20px;

      width:95%;
      height:95vh;
      max-width:1800px;

      display:flex;
      flex-direction:column;

      overflow:hidden;
      box-shadow:0 20px 45px rgba(0,0,0,.30);
      animation:popupScale .25s ease;
    }

    @keyframes popupScale{
      from{ transform:scale(.9); opacity:0; }
      to{ transform:scale(1); opacity:1; }
    }

    .kpi-modal-header{
      background:#0034c4;color:#fff;
      padding:16px 24px;
      display:flex;justify-content:space-between;
      align-items:center;
      border-radius:20px 20px 0 0;
      font-size:18px;font-weight:600;
      flex-shrink:0;
    }

    .btn-close{
      background:#ff4d4d;
      border:none;
      color:#8a0000;
      font-size:18px;
      font-weight:700;
      cursor:pointer;
      width:36px;
      height:36px;
      display:flex;
      align-items:center;
      justify-content:center;
      border-radius:999px;
      transition:0.15s ease;
    }

    .btn-close:hover{
      background:#e63939;
    }

    .kpi-modal-body{
      flex:1;
      overflow-y:auto;
      padding:24px;
    }

    .kpi-modal-footer{
      padding:16px 24px;
      display:flex;
      justify-content:flex-end;
      gap:10px;
      flex-shrink:0;
    }

    .kpi-modal-footer .btn-cetak{
      background:#ff8f4b;
      color:white;
      font-weight:600;
      border:none;
      padding:8px 20px;
      border-radius:999px;
      cursor:pointer;
      font-size:14px;
    }
    .kpi-modal-footer .btn-cetak:hover{
      background:#ff7a26;
    }

    /* CETAK DI DALAM DROPDOWN STAFF (STYLE BARU) */
    .staff-detail-actions .btn-cetak{
      background:#ff8f4b !important;
      color:#fff !important;
      padding:8px 20px !important;
      border-radius:999px !important;
      border:none !important;
      font-size:13px !important;
      font-weight:600 !important;
      box-shadow:0 4px 10px rgba(0,0,0,.1);
      cursor:pointer;
    }

    .staff-detail-actions .btn-cetak:hover{
      background:#ff7a26 !important;
    }

    /* ====== FORM INPUT DI MODAL EDIT KPI ====== */
    .edit-kpi-grid{
      display:grid;
      grid-template-columns:repeat(2,minmax(0,1fr));
      gap:18px;
    }
    .edit-kpi-card{
      background:#ffffff;
      border-radius:16px;
      padding:16px 18px;
      box-shadow:0 4px 12px rgba(0,0,0,0.08);
      font-size:13px;
    }
    .edit-kpi-title{
      display:flex;
      align-items:center;
      gap:6px;
      font-weight:600;
      color:#2D2A6C;
      margin-bottom:8px;
    }
    .edit-kpi-title i{
      font-size:16px;
    }
    .edit-kpi-section{
      margin-top:8px;
    }
    .edit-kpi-section-label{
      font-size:12px;
      font-weight:600;
      margin-bottom:4px;
      color:#555;
    }
    .edit-kpi-row{
      display:grid;
      grid-template-columns:repeat(3,minmax(0,1fr));
      gap:8px;
    }
    .edit-kpi-field label{
      display:block;
      font-size:11px;
      color:#777;
      margin-bottom:2px;
    }
    .edit-kpi-field input{
      width:100%;
      padding:6px 8px;
      font-size:12px;
      border-radius:8px;
      border:1px solid #ddd;
      outline:none;
      font-family:'Poppins',sans-serif;
    }
    .edit-kpi-field input:focus{
      border-color:#0052ff;
      box-shadow:0 0 0 1px rgba(0,82,255,0.2);
    }
    .btn-save-kpi{
      background:#0052ff !important;
      color:#fff !important;
    }
    .btn-save-kpi:hover{
      background:#003fd1 !important;
    }

    @media (max-width:900px){
      .detail-kpi-grid{grid-template-columns:1fr;}
      .kpi-page{padding:70px 16px 20px;}
      .edit-kpi-grid{grid-template-columns:1fr;}
    }
    @media (max-width: 600px){
      .kpi-page{
        padding-top: calc(90px + 20px);
        padding-left: 16px;
        padding-right: 16px;
        padding-bottom: 20px;
      }
      .header{
        padding-right:16px;
      }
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
      <!-- === MENU UTAMA (STATIC) === -->
      <ul id="staticMenu">
        <li class="nav-item"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
        <li class="nav-item"><a href="{{ route('dashboard.input') }}"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
        <li class="nav-item" data-role="superadmin"><a href="{{ route('dashboard.user') }}"><i class="fa-solid fa-user"></i><span>User</span></a></li>
        <li class="nav-item active" data-role="superadmin"><a href="{{ route('dashboard.kpi') }}"><i class="fa-solid fa-chart-line"></i><span>KPI</span></a></li>
        <li class="nav-item" data-role="superadmin"><a href="{{ route('dashboard.log-aktivitas') }}"><i class="fa-solid fa-person-walking"></i><span>Log Aktivitas</span></a></li>

        <!-- PILIH KATEGORI: DROPDOWN (SAMA SEPERTI index.html) -->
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
      <h1 class="header-title">KPI</h1>

      <div class="profile-dropdown" id="roleDropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder">
          <span id="roleName">SuperAdmin</span>
          <i class="fa-solid fa-caret-down"></i>
        </div>

        <div class="dropdown-menu" id="roleMenu">
          <button class="dropdown-item" onclick="openProfile()">Profile</button>
          <button class="dropdown-item logout" onclick="logoutUser()">Logout</button>
        </div>
      </div>
    </header>

    <main class="kpi-page">
      <h2 class="kpi-title">Total KPI</h2>

      <!-- TOP KPI CARDS -->
      <div class="kpi-box-group">
        <div class="kpi-box">
          <p class="kpi-label">Laporan Kondisi Khusus</p>
          <p class="kpi-value">75%<span>/100%</span></p>
        </div>
        <div class="kpi-box">
          <p class="kpi-label">Kendali Kegiatan Layanan Penumpang</p>
          <p class="kpi-value">750x<span>/1200x</span></p>
        </div>
        <div class="kpi-box">
          <p class="kpi-label">Pembuatan Draft Laporan Harian</p>
          <p class="kpi-value">125x<span>/248x</span></p>
        </div>
        <div class="kpi-box">
          <p class="kpi-label">Index Kepuasan Pelanggan</p>
          <p class="kpi-value">4.00<span>/4.51</span></p>
        </div>
      </div>

      <!-- STAFF LIST (dummy 2 staff) -->
      <div class="kpi-staff-list">

        <!-- ===== STAF 01 ===== -->
        <section class="staff-block" data-staff="staf01">
          <div class="kpi-staff-header">
            <span class="staff-name">Staf01</span>
            <div class="staff-actions">
              <button class="btn-view main-view" data-staff="staf01">View</button>
              <button class="btn-toggle" data-staff="staf01">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            </div>
          </div>

          <div class="staff-detail" id="detail-staf01">
            <div class="staff-detail-actions">
              <button class="btn-cetak" onclick="printStaff('staf01')">Cetak</button>
              <button class="btn-view detail-view" onclick="openModal('staf01')">View</button>
            </div>

            <div class="detail-kpi-grid">
              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-regular fa-bookmark"></i>
                  <span>Persentase Pelaporan Kondisi Khusus</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 75%</span>
                  <span>SMT1: 75%</span>
                  <span>SMT2: 75%</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 100%</span>
                  <span>SMT1: 100%</span>
                  <span>SMT2: 100%</span>
                </div>
              </div>

              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-solid fa-shield-heart"></i>
                  <span>Pengendalian Kegiatan Pelayanan Penumpang</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 800x</span>
                  <span>SMT1: 400x</span>
                  <span>SMT2: 400x</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 1200x</span>
                  <span>SMT1: 600x</span>
                  <span>SMT2: 600x</span>
                </div>
              </div>

              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-regular fa-file-lines"></i>
                  <span>Pembuatan Draft Laporan Harian</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 200x</span>
                  <span>SMT1: 100x</span>
                  <span>SMT2: 100x</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 248x</span>
                  <span>SMT1: 124x</span>
                  <span>SMT2: 124x</span>
                </div>
              </div>

              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-solid fa-chart-line"></i>
                  <span>Index Kepuasan Pelanggan</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 4.00</span>
                  <span>SMT1: 4.00</span>
                  <span>SMT2: 4.00</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 4.51</span>
                  <span>SMT1: 4.51</span>
                  <span>SMT2: 4.51</span>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- ===== STAF 02 ===== -->
        <section class="staff-block" data-staff="staf02">
          <div class="kpi-staff-header">
            <span class="staff-name">Staf02</span>
            <div class="staff-actions">
              <button class="btn-view main-view" data-staff="staf02">View</button>
              <button class="btn-toggle" data-staff="staf02">
                <i class="fa-solid fa-chevron-down"></i>
              </button>
            </div>
          </div>

          <div class="staff-detail" id="detail-staf02">
            <div class="staff-detail-actions">
              <button class="btn-cetak" onclick="printStaff('staf02')">Cetak</button>
              <button class="btn-view detail-view" onclick="openModal('staf02')">View</button>
            </div>

            <div class="detail-kpi-grid">
              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-regular fa-bookmark"></i>
                  <span>Persentase Pelaporan Kondisi Khusus</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 70%</span>
                  <span>SMT1: 70%</span>
                  <span>SMT2: 70%</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 100%</span>
                  <span>SMT1: 100%</span>
                  <span>SMT2: 100%</span>
                </div>
              </div>

              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-solid fa-shield-heart"></i>
                  <span>Pengendalian Kegiatan Pelayanan Penumpang</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 700x</span>
                  <span>SMT1: 350x</span>
                  <span>SMT2: 350x</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 1200x</span>
                  <span>SMT1: 600x</span>
                  <span>SMT2: 600x</span>
                </div>
              </div>

              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-regular fa-file-lines"></i>
                  <span>Pembuatan Draft Laporan Harian</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 180x</span>
                  <span>SMT1: 90x</span>
                  <span>SMT2: 90x</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 248x</span>
                  <span>SMT1: 124x</span>
                  <span>SMT2: 124x</span>
                </div>
              </div>

              <div class="detail-kpi-card">
                <div class="detail-kpi-title">
                  <i class="fa-solid fa-chart-line"></i>
                  <span>Index Kepuasan Pelanggan</span>
                </div>
                <div class="detail-kpi-sub">Capaian</div>
                <div class="detail-kpi-row">
                  <span>IThn: 3.90</span>
                  <span>SMT1: 3.90</span>
                  <span>SMT2: 3.90</span>
                </div>
                <div class="detail-kpi-sub">Target</div>
                <div class="detail-kpi-row">
                  <span>IThn: 4.51</span>
                  <span>SMT1: 4.51</span>
                  <span>SMT2: 4.51</span>
                </div>
              </div>
            </div>
          </div>
        </section>

      </div>
    </main>
  </div>

  <!-- ========= MODAL VIEW ========= -->
  <div class="kpi-modal" id="kpiModal">
    <div class="kpi-modal-inner">

      <div class="kpi-modal-header">
        <h2 id="modalTitle">Detail KPI</h2>
        <button class="btn-close" id="modalClose" style="font-size:22px;">✕</button>
      </div>

      <div class="kpi-modal-body" id="modalBody"></div>

      <div class="kpi-modal-footer">
        <button class="btn-cetak" id="modalPrint">Cetak</button>
      </div>

    </div>
  </div>

  <!-- ========= MODAL EDIT KPI (BARU) ========= -->
  <div class="kpi-modal" id="kpiEditModal">
    <div class="kpi-modal-inner">

      <div class="kpi-modal-header">
        <h2 id="editModalTitle">Edit KPI - <span id="editStaffName"></span></h2>
        <button class="btn-close" id="editModalClose" style="font-size:22px;">✕</button>
      </div>

      <div class="kpi-modal-body">
        <form id="kpiEditForm">
          <div class="edit-kpi-grid">

            <!-- Pelaporan Kondisi Khusus -->
            <div class="edit-kpi-card">
              <div class="edit-kpi-title">
                <i class="fa-regular fa-bookmark"></i>
                <span>Persentase Pelaporan Kondisi Khusus</span>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Capaian</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="khusus_c_it">IThn</label>
                    <input type="text" id="khusus_c_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="khusus_c_smt1">SMT1</label>
                    <input type="text" id="khusus_c_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="khusus_c_smt2">SMT2</label>
                    <input type="text" id="khusus_c_smt2">
                  </div>
                </div>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Target</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="khusus_t_it">IThn</label>
                    <input type="text" id="khusus_t_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="khusus_t_smt1">SMT1</label>
                    <input type="text" id="khusus_t_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="khusus_t_smt2">SMT2</label>
                    <input type="text" id="khusus_t_smt2">
                  </div>
                </div>
              </div>
            </div>

            <!-- Pengendalian Kegiatan Pelayanan Penumpang -->
            <div class="edit-kpi-card">
              <div class="edit-kpi-title">
                <i class="fa-solid fa-shield-heart"></i>
                <span>Pengendalian Kegiatan Pelayanan Penumpang</span>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Capaian</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="layanan_c_it">IThn</label>
                    <input type="text" id="layanan_c_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="layanan_c_smt1">SMT1</label>
                    <input type="text" id="layanan_c_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="layanan_c_smt2">SMT2</label>
                    <input type="text" id="layanan_c_smt2">
                  </div>
                </div>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Target</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="layanan_t_it">IThn</label>
                    <input type="text" id="layanan_t_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="layanan_t_smt1">SMT1</label>
                    <input type="text" id="layanan_t_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="layanan_t_smt2">SMT2</label>
                    <input type="text" id="layanan_t_smt2">
                  </div>
                </div>
              </div>
            </div>

            <!-- Draft Laporan Harian -->
            <div class="edit-kpi-card">
              <div class="edit-kpi-title">
                <i class="fa-regular fa-file-lines"></i>
                <span>Pembuatan Draft Laporan Harian</span>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Capaian</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="draft_c_it">IThn</label>
                    <input type="text" id="draft_c_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="draft_c_smt1">SMT1</label>
                    <input type="text" id="draft_c_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="draft_c_smt2">SMT2</label>
                    <input type="text" id="draft_c_smt2">
                  </div>
                </div>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Target</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="draft_t_it">IThn</label>
                    <input type="text" id="draft_t_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="draft_t_smt1">SMT1</label>
                    <input type="text" id="draft_t_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="draft_t_smt2">SMT2</label>
                    <input type="text" id="draft_t_smt2">
                  </div>
                </div>
              </div>
            </div>

            <!-- Index Kepuasan Pelanggan -->
            <div class="edit-kpi-card">
              <div class="edit-kpi-title">
                <i class="fa-solid fa-chart-line"></i>
                <span>Index Kepuasan Pelanggan</span>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Capaian</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="index_c_it">IThn</label>
                    <input type="text" id="index_c_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="index_c_smt1">SMT1</label>
                    <input type="text" id="index_c_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="index_c_smt2">SMT2</label>
                    <input type="text" id="index_c_smt2">
                  </div>
                </div>
              </div>

              <div class="edit-kpi-section">
                <div class="edit-kpi-section-label">Target</div>
                <div class="edit-kpi-row">
                  <div class="edit-kpi-field">
                    <label for="index_t_it">IThn</label>
                    <input type="text" id="index_t_it">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="index_t_smt1">SMT1</label>
                    <input type="text" id="index_t_smt1">
                  </div>
                  <div class="edit-kpi-field">
                    <label for="index_t_smt2">SMT2</label>
                    <input type="text" id="index_t_smt2">
                  </div>
                </div>
              </div>
            </div>

          </div>
        </form>
      </div>

      <div class="kpi-modal-footer">
        <button class="btn-cetak" id="editCancelBtn">Batal</button>
        <button class="btn-cetak btn-save-kpi" id="editSaveBtn">Simpan Perubahan</button>
      </div>

    </div>
  </div>

  <!-- ========= JS ========= -->
  <script src="../js/sidebar-categories.js"></script>

  <script>
    // Sidebar collapse & profile dropdown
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
  /* SIDEBAR CATEGORY DROPDOWN (OPEN/CLOSE) — DISAMAIN index.html */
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
  // Toggle staff block + View/Edit behavior
  document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".staff-block").forEach(block => {
      const staffId   = block.dataset.staff;
      const toggleBtn = block.querySelector(`.btn-toggle[data-staff="${staffId}"]`);
      const mainView  = block.querySelector(`.btn-view.main-view[data-staff="${staffId}"]`);

      if (!toggleBtn || !mainView) return;

      toggleBtn.addEventListener("click", e => {
        e.stopPropagation();

        const isOpen = !block.classList.contains("open");
        block.classList.toggle("open", isOpen);

        const icon = toggleBtn.querySelector("i");
        if (icon) {
          icon.classList.toggle("fa-chevron-down", !isOpen);
          icon.classList.toggle("fa-chevron-up", isOpen);
        }

        mainView.textContent = isOpen ? "Edit" : "View";
      });

      // View / Edit:
      // - kalau header tertutup -> View (modal detail)
      // - kalau header sudah kebuka (status "Edit") -> buka modal Edit KPI
      mainView.onclick = e => {
        e.stopPropagation();

        if (!block.classList.contains("open")) {
          openModal(staffId);
        } else {
          openEditModal(staffId);
        }
      };
    });
  });
  </script>

  <script>
    // MODAL VIEW + CETAK PER STAFF
    let currentStaffId = null;
    const modal       = document.getElementById("kpiModal");
    const modalBody   = document.getElementById("modalBody");
    const modalTitle  = document.getElementById("modalTitle");
    const modalClose  = document.getElementById("modalClose");
    const modalPrint  = document.getElementById("modalPrint");

    function openModal(staffId){
      currentStaffId = staffId;
      const block = document.querySelector(`.staff-block[data-staff="${staffId}"]`);
      if (!block) return;

      const grid = block.querySelector(".detail-kpi-grid");
      const name = block.querySelector(".staff-name")?.textContent || staffId;

      modalTitle.textContent = "Detail KPI - " + name;
      modalBody.innerHTML = grid ? grid.outerHTML : "<p>Data tidak tersedia.</p>";

      modal.classList.add("show");
    }

    function closeModal(){
      modal.classList.remove("show");
    }

    if (modalClose){
      modalClose.addEventListener("click", closeModal);
    }
    modal.addEventListener("click", e => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener("keydown", e => {
      if (e.key === "Escape") closeModal();
    });

    if (modalPrint){
      modalPrint.addEventListener("click", () => {
        if (currentStaffId) printStaff(currentStaffId);
      });
    }

    // CETAK PER STAFF -> buka window baru berisi grid staff tsb
    function printStaff(staffId){
      const block = document.querySelector(`.staff-block[data-staff="${staffId}"]`);
      if (!block) return;
      const grid = block.querySelector(".detail-kpi-grid");
      const name = block.querySelector(".staff-name")?.textContent || staffId;
      if (!grid) return;

      const w = window.open("", "_blank");
      w.document.write(`
        <html>
          <head>
            <title>Cetak KPI ${name}</title>
            <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
            <style>
              *{box-sizing:border-box;}
              body{font-family:'Poppins',sans-serif;padding:20px;}
              h2{margin-bottom:16px;}
              .detail-kpi-grid{
                display:grid;
                grid-template-columns:repeat(2,minmax(0,1fr));
                gap:18px;
              }
              .detail-kpi-card{
                background:#0052ff;border-radius:14px;
                padding:16px 18px;color:#fff;
                font-size:12px;
              }
              .detail-kpi-title{
                display:flex;align-items:center;gap:6px;
                font-weight:600;margin-bottom:8px;
              }
              .detail-kpi-sub{
                font-weight:600;margin-top:8px;margin-bottom:4px;
              }
              .detail-kpi-row{
                display:flex;justify-content:space-between;
                flex-wrap:wrap;gap:4px;
              }
              @media print{
                body{padding:0;margin:0;}
              }
            </style>
          </head>
          <body>
            <h2>KPI ${name}</h2>
            ${grid.outerHTML}
          </body>
        </html>
      `);
      w.document.close();
      w.focus();
      w.print();
      w.close();
    }

    // ========= MODAL EDIT KPI =========
    let currentEditStaffId = null;
    const kpiEditModal   = document.getElementById("kpiEditModal");
    const editStaffName  = document.getElementById("editStaffName");
    const editModalClose = document.getElementById("editModalClose");
    const editCancelBtn  = document.getElementById("editCancelBtn");
    const editSaveBtn    = document.getElementById("editSaveBtn");

    function parseValue(text){
      // dari "IThn: 75%" -> "75%"
      const parts = text.split(":");
      return parts.length > 1 ? parts[1].trim() : text.trim();
    }

    function openEditModal(staffId){
      currentEditStaffId = staffId;
      const block = document.querySelector(`.staff-block[data-staff="${staffId}"]`);
      if (!block) return;

      const name = block.querySelector(".staff-name")?.textContent || staffId;
      if (editStaffName) editStaffName.textContent = name;

      const cards = block.querySelectorAll(".detail-kpi-card");
      if (cards.length < 4) return;

      // Helper untuk ambil rows capaian & target di setiap card
      function getRows(card){
        const rows = card.querySelectorAll(".detail-kpi-row");
        return {
          capaian: rows[0]?.querySelectorAll("span") || [],
          target : rows[1]?.querySelectorAll("span") || []
        };
      }

      const cardKhusus  = getRows(cards[0]);
      const cardLayanan = getRows(cards[1]);
      const cardDraft   = getRows(cards[2]);
      const cardIndex   = getRows(cards[3]);

      // Isi form dengan data dari span
      // Pelaporan Khusus
      document.getElementById("khusus_c_it").value   = cardKhusus.capaian[0] ? parseValue(cardKhusus.capaian[0].textContent) : "";
      document.getElementById("khusus_c_smt1").value = cardKhusus.capaian[1] ? parseValue(cardKhusus.capaian[1].textContent) : "";
      document.getElementById("khusus_c_smt2").value = cardKhusus.capaian[2] ? parseValue(cardKhusus.capaian[2].textContent) : "";

      document.getElementById("khusus_t_it").value   = cardKhusus.target[0] ? parseValue(cardKhusus.target[0].textContent) : "";
      document.getElementById("khusus_t_smt1").value = cardKhusus.target[1] ? parseValue(cardKhusus.target[1].textContent) : "";
      document.getElementById("khusus_t_smt2").value = cardKhusus.target[2] ? parseValue(cardKhusus.target[2].textContent) : "";

      // Layanan
      document.getElementById("layanan_c_it").value   = cardLayanan.capaian[0] ? parseValue(cardLayanan.capaian[0].textContent) : "";
      document.getElementById("layanan_c_smt1").value = cardLayanan.capaian[1] ? parseValue(cardLayanan.capaian[1].textContent) : "";
      document.getElementById("layanan_c_smt2").value = cardLayanan.capaian[2] ? parseValue(cardLayanan.capaian[2].textContent) : "";

      document.getElementById("layanan_t_it").value   = cardLayanan.target[0] ? parseValue(cardLayanan.target[0].textContent) : "";
      document.getElementById("layanan_t_smt1").value = cardLayanan.target[1] ? parseValue(cardLayanan.target[1].textContent) : "";
      document.getElementById("layanan_t_smt2").value = cardLayanan.target[2] ? parseValue(cardLayanan.target[2].textContent) : "";

      // Draft
      document.getElementById("draft_c_it").value   = cardDraft.capaian[0] ? parseValue(cardDraft.capaian[0].textContent) : "";
      document.getElementById("draft_c_smt1").value = cardDraft.capaian[1] ? parseValue(cardDraft.capaian[1].textContent) : "";
      document.getElementById("draft_c_smt2").value = cardDraft.capaian[2] ? parseValue(cardDraft.capaian[2].textContent) : "";

      document.getElementById("draft_t_it").value   = cardDraft.target[0] ? parseValue(cardDraft.target[0].textContent) : "";
      document.getElementById("draft_t_smt1").value = cardDraft.target[1] ? parseValue(cardDraft.target[1].textContent) : "";
      document.getElementById("draft_t_smt2").value = cardDraft.target[2] ? parseValue(cardDraft.target[2].textContent) : "";

      // Index
      document.getElementById("index_c_it").value   = cardIndex.capaian[0] ? parseValue(cardIndex.capaian[0].textContent) : "";
      document.getElementById("index_c_smt1").value = cardIndex.capaian[1] ? parseValue(cardIndex.capaian[1].textContent) : "";
      document.getElementById("index_c_smt2").value = cardIndex.capaian[2] ? parseValue(cardIndex.capaian[2].textContent) : "";

      document.getElementById("index_t_it").value   = cardIndex.target[0] ? parseValue(cardIndex.target[0].textContent) : "";
      document.getElementById("index_t_smt1").value = cardIndex.target[1] ? parseValue(cardIndex.target[1].textContent) : "";
      document.getElementById("index_t_smt2").value = cardIndex.target[2] ? parseValue(cardIndex.target[2].textContent) : "";

      kpiEditModal.classList.add("show");
    }

    function closeEditModal(){
      kpiEditModal.classList.remove("show");
    }

    if (editModalClose){
      editModalClose.addEventListener("click", closeEditModal);
    }
    if (editCancelBtn){
      editCancelBtn.addEventListener("click", closeEditModal);
    }
    kpiEditModal.addEventListener("click", e => {
      if (e.target === kpiEditModal) closeEditModal();
    });

    if (editSaveBtn){
      editSaveBtn.addEventListener("click", () => {
        if (!currentEditStaffId) { closeEditModal(); return; }

        const block = document.querySelector(`.staff-block[data-staff="${currentEditStaffId}"]`);
        if (!block) { closeEditModal(); return; }

        const cards = block.querySelectorAll(".detail-kpi-card");
        if (cards.length < 4) { closeEditModal(); return; }

        function getRows(card){
          const rows = card.querySelectorAll(".detail-kpi-row");
          return {
            capaian: rows[0]?.querySelectorAll("span") || [],
            target : rows[1]?.querySelectorAll("span") || []
          };
        }

        const cardKhusus  = getRows(cards[0]);
        const cardLayanan = getRows(cards[1]);
        const cardDraft   = getRows(cards[2]);
        const cardIndex   = getRows(cards[3]);

        // Update helper: label tetap (IThn / SMT1 / SMT2), nilai diganti
        function setSpan(span, label, value){
          if (span) span.textContent = `${label}: ${value}`;
        }

        // Pelaporan Khusus
        setSpan(cardKhusus.capaian[0], "IThn", document.getElementById("khusus_c_it").value);
        setSpan(cardKhusus.capaian[1], "SMT1", document.getElementById("khusus_c_smt1").value);
        setSpan(cardKhusus.capaian[2], "SMT2", document.getElementById("khusus_c_smt2").value);

        setSpan(cardKhusus.target[0], "IThn", document.getElementById("khusus_t_it").value);
        setSpan(cardKhusus.target[1], "SMT1", document.getElementById("khusus_t_smt1").value);
        setSpan(cardKhusus.target[2], "SMT2", document.getElementById("khusus_t_smt2").value);

        // Layanan
        setSpan(cardLayanan.capaian[0], "IThn", document.getElementById("layanan_c_it").value);
        setSpan(cardLayanan.capaian[1], "SMT1", document.getElementById("layanan_c_smt1").value);
        setSpan(cardLayanan.capaian[2], "SMT2", document.getElementById("layanan_c_smt2").value);

        setSpan(cardLayanan.target[0], "IThn", document.getElementById("layanan_t_it").value);
        setSpan(cardLayanan.target[1], "SMT1", document.getElementById("layanan_t_smt1").value);
        setSpan(cardLayanan.target[2], "SMT2", document.getElementById("layanan_t_smt2").value);

        // Draft
        setSpan(cardDraft.capaian[0], "IThn", document.getElementById("draft_c_it").value);
        setSpan(cardDraft.capaian[1], "SMT1", document.getElementById("draft_c_smt1").value);
        setSpan(cardDraft.capaian[2], "SMT2", document.getElementById("draft_c_smt2").value);

        setSpan(cardDraft.target[0], "IThn", document.getElementById("draft_t_it").value);
        setSpan(cardDraft.target[1], "SMT1", document.getElementById("draft_t_smt1").value);
        setSpan(cardDraft.target[2], "SMT2", document.getElementById("draft_t_smt2").value);

        // Index
        setSpan(cardIndex.capaian[0], "IThn", document.getElementById("index_c_it").value);
        setSpan(cardIndex.capaian[1], "SMT1", document.getElementById("index_c_smt1").value);
        setSpan(cardIndex.capaian[2], "SMT2", document.getElementById("index_c_smt2").value);

        setSpan(cardIndex.target[0], "IThn", document.getElementById("index_t_it").value);
        setSpan(cardIndex.target[1], "SMT1", document.getElementById("index_t_smt1").value);
        setSpan(cardIndex.target[2], "SMT2", document.getElementById("index_t_smt2").value);

        closeEditModal();
      });
    }
  </script>
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    requireRole(["superadmin"]);
    renderMenuByRole();
  </script>
</body>
</html>
