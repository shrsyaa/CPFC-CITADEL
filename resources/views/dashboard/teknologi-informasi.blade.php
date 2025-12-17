<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard SuperAdmin - Teknologi dan Informasi</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>

    /* ============================
       X KATEGORI
    ============================= */
    .nav-item-category a{display:flex;align-items:center;gap:10px;}
    .category-remove{
      margin-left:auto;background:transparent;border:none;
      color:#2D2A6C;font-size:17px;cursor:pointer;padding:0 4px;line-height:1;
    }
    .category-remove:hover{color:#E74C3C;}
    .sidebar.collapsed .category-remove,
    .sidebar.collapsed .nav-item-category a span{display:none;}

    /* ============================
       PROFILE DROPDOWN
    ============================= */
    .profile-dropdown{position:relative;z-index:9999;}
    .dropdown-menu{
      position:absolute;top:48px;right:0;width:180px;
      background:#fff;border-radius:12px;
      box-shadow:0 4px 12px rgba(0,0,0,.12);
      display:none;flex-direction:column;padding:6px 0;
    }
    .dropdown-menu.show{display:flex;}
    .dropdown-item{
      padding:10px 18px;font-size:14px;font-weight:500;
      color:#2D2A6C;border:none;background:none;text-align:left;cursor:pointer;
    }
    .dropdown-item:hover{background:#f5f5f7;}
    .dropdown-item.logout{color:#d63031;}

    /* ============================
       EDIT ACCESS BUTTON (BLUE)
    ============================= */
    .btn-edit-access{
      background:#001BB7 !important;
      color:white;
      border:none;
      padding:8px 16px;
      border-radius:10px;
      font-weight:600;
      margin-bottom:15px;
      font-size:14px;
      cursor:pointer;
    }

    /* ============================
       ACTION BUTTONS — VIEW / EDIT
    ============================= */
    .btn-view{
      background:#001BB7;
      color:#fff;
      border:none;
      padding:6px 12px;
      border-radius:8px;
      font-size:13px;
      font-weight:600;
      cursor:pointer;
      margin-right:4px;
    }
    .btn-edit{
      background:#FF8040;
      color:#fff;
      border:none;
      padding:6px 12px;
      border-radius:8px;
      font-size:13px;
      font-weight:600;
      cursor:pointer;
    }
    .btn-view:hover,
    .btn-edit:hover{
      opacity:.9;
    }

    /* backup styling kalau tombol kedua di kolom Actions */
    .unit-table td button:nth-child(2),
    #tiTableBody td button:nth-child(2) {
      background:#FF8040 !important;
      color:white !important;
    }

    /* ============================
       MODAL KATEGORI
    ============================= */
    .modal-overlay{
      position:fixed;inset:0;background:rgba(0,0,0,.35);
      backdrop-filter:blur(3px);display:none;justify-content:center;
      align-items:center;z-index:9999;
    }
    .modal-overlay.show{display:flex;}

    .modal-box{
      width:380px;background:white;border-radius:15px;padding:25px;
      box-shadow:0 5px 25px rgba(0,0,0,.15);
    }
    .modal-title{
      font-size:19px;font-weight:700;color:#2D2A6C;margin-bottom:12px;
    }
    .modal-actions{
      display:flex;justify-content:flex-end;gap:10px;margin-top:18px;
    }
    .modal-cancel{
      background:#ccc;border:none;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;
    }
    .modal-apply{
      background:#2D2A6C;color:white;border:none;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;
    }

    /* ============================
       GENERIC MODAL UNTUK TI
    ============================= */
    .generic-modal .modal-card{
      width:480px;
      max-width:92%;
      background:#fff;
      border-radius:18px;
      padding:24px 28px;
      box-shadow:0 8px 30px rgba(0,0,0,.18);
      font-family:'Poppins',sans-serif;
    }
    .generic-modal-header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:16px;
    }
    .generic-modal-title{
      font-size:20px;
      font-weight:600;
      color:#2D2A6C;
    }
    .generic-modal-close{
      width:30px;
      height:30px;
      border-radius:999px;
      border:none;
      background:#f0f0f5;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      font-size:16px;
      color:#555;
    }
    .generic-modal-close:hover{
      background:#e2e2ff;
    }
    .generic-modal-body{
      max-height:60vh;
      overflow-y:auto;
      font-size:14px;
      color:#444;
    }
    .generic-modal-footer{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      margin-top:20px;
    }
    .btn-outline{
      background:#f6f6fb;
      border:none;
      padding:8px 16px;
      border-radius:10px;
      font-weight:500;
      font-size:14px;
      cursor:pointer;
      color:#2D2A6C;
    }
    .btn-outline:hover{
      background:#e7e7ff;
    }
    .btn-primary{
      background:#2D2A6C;
      border:none;
      padding:8px 16px;
      border-radius:10px;
      font-weight:500;
      font-size:14px;
      cursor:pointer;
      color:#fff;
    }
    .btn-primary:hover{
      background:#231f5a;
    }

    .detail-grid{
      display:grid;
      grid-template-columns:140px 1fr;
      column-gap:16px;
      row-gap:10px;
    }
    .detail-label{
      font-size:13px;
      font-weight:500;
      color:#777;
    }
    .detail-value{
      font-size:14px;
      font-weight:500;
      color:#333;
    }

    .form-group{
      margin-bottom:12px;
    }
    .form-label{
      display:block;
      font-size:13px;
      margin-bottom:4px;
      color:#555;
      font-weight:500;
    }
    .form-control,
    .form-select{
      width:100%;
      border-radius:10px;
      border:1px solid #ddd;
      padding:8px 10px;
      font-family:'Poppins',sans-serif;
      font-size:13px;
      outline:none;
    }
    .form-control:focus,
    .form-select:focus{
      border-color:#2D2A6C;
      box-shadow:0 0 0 2px rgba(45,42,108,.15);
    }

    .access-list{
      display:flex;
      flex-direction:column;
      gap:10px;
    }
    .access-row{
      display:grid;
      grid-template-columns:1.2fr 1.5fr 1fr;
      gap:10px;
      align-items:center;
      padding:8px 10px;
      background:#fafafa;
      border-radius:10px;
      font-size:13px;
    }

    /* ====== SEARCH HEADER TI ====== */
    .ti-table-header{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:12px;
      margin-bottom:10px;
    }

    .ti-table-header .btn-edit-access{
      margin-bottom:0;
    }

    .ti-search-container{
      position:relative;
      min-width:260px;
    }

    .ti-search-container i{
      position:absolute;
      left:10px;
      top:50%;
      transform:translateY(-50%);
      font-size:13px;
      color:#888;
    }

    #tiSearchInput{
      width:100%;
      padding:7px 10px 7px 28px;
      border-radius:999px;
      border:1px solid #ddd;
      font-size:13px;
      font-family:'Poppins',sans-serif;
      outline:none;
      background:#fff;
    }
    #tiSearchInput:focus{
      border-color:#2D2A6C;
      box-shadow:0 0 0 2px rgba(45,42,108,.15);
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
        <a href="{{ route('dashboard') }}">
          <img src="../img/cpfcLogoNoBG.png" class="logo">
        </a>
      </div>

      <button class="toggle-btn" id="toggleBtn">
        <i id="toggleIcon" class="fa-solid fa-arrow-left"></i>
      </button>
    </div>

    <nav class="navigation">
      <ul id="staticMenu">
        <li class="nav-item"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
        <li class="nav-item"><a href="{{ route ('dashboard.input') }}"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
        <li class="nav-item"><a href="{{ route('dashboard.user') }}"><i class="fa-solid fa-user"></i><span>User</span></a></li>
        <li class="nav-item"><a href="{{ route('dashboard.kpi') }}"><i class="fa-solid fa-chart-line"></i><span>KPI</span></a></li>
        <li class="nav-item"><a href="{{ route('dashboard.log-aktivitas') }}"><i class="fa-solid fa-person-walking"></i><span>Log Aktivitas</span></a></li>
      </ul>

      <ul id="categoryMenu"></ul>
    </nav>
  </aside>

  <!-- ============================
          CONTENT WRAPPER
  ============================= -->
  <div class="content-wrapper">

    <header class="header">
      <h1 class="header-title">Teknologi dan Informasi</h1>

      <div class="profile-dropdown">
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

    <!-- ============================
             MAIN CONTENT
    ============================= -->
    <main class="unit-sarana-page">

      <section class="unit-table-section">
        <h2>Daftar User</h2>

        <button class="btn-edit-access">Edit Access</button>

        <table class="unit-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Email</th>
              <th>Joined</th>
              <th>Access</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tiTableBody"></tbody>
        </table>
      </section>

    </main>
  </div>

  <!-- ============================
        MODAL KATEGORI
  ============================= -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <div class="category-list" id="categoryList"></div>
      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- ============================
        MODAL VIEW DETAIL TI
  ============================= -->
  <div id="tiViewModal" class="modal-overlay generic-modal">
    <div class="modal-card">
      <div class="generic-modal-header">
        <h3 class="generic-modal-title">Detail User</h3>
        <button class="generic-modal-close" data-close-modal="tiViewModal">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="generic-modal-body">
        <div class="detail-grid">
          <div class="detail-label">Nama</div>
          <div class="detail-value" id="tiViewName"></div>

          <div class="detail-label">Email</div>
          <div class="detail-value" id="tiViewEmail"></div>

          <div class="detail-label">Joined</div>
          <div class="detail-value" id="tiViewJoined"></div>

          <div class="detail-label">Access</div>
          <div class="detail-value" id="tiViewAccess"></div>
        </div>
        <p style="font-size:12px;color:#888;margin-top:10px;">
          Data ini hanya informasi ringkas user TI. Perubahan dapat dilakukan melalui tombol <b>Edit</b> atau <b>Edit Access</b>.
        </p>
      </div>
      <div class="generic-modal-footer">
        <button class="btn-outline" data-close-modal="tiViewModal">Tutup</button>
      </div>
    </div>
  </div>

  <!-- ============================
        MODAL EDIT SATU USER TI
  ============================= -->
  <div id="tiEditModal" class="modal-overlay generic-modal">
    <div class="modal-card">
      <div class="generic-modal-header">
        <h3 class="generic-modal-title">Edit User</h3>
        <button class="generic-modal-close" data-close-modal="tiEditModal">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="generic-modal-body">
        <form id="tiEditForm">
          <div class="form-group">
            <label class="form-label" for="tiEditName">Nama</label>
            <input type="text" id="tiEditName" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label" for="tiEditEmail">Email</label>
            <input type="email" id="tiEditEmail" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label" for="tiEditJoined">Joined</label>
            <input type="text" id="tiEditJoined" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label" for="tiEditAccess">Access</label>
            <select id="tiEditAccess" class="form-select">
              <option value="Allowed">Allowed</option>
              <option value="Pending">Pending</option>
              <option value="Disabled">Disabled</option>
            </select>
          </div>
        </form>
      </div>
      <div class="generic-modal-footer">
        <button class="btn-outline" data-close-modal="tiEditModal">Batal</button>
        <button class="btn-primary" id="tiSaveBtn">Simpan Perubahan</button>
      </div>
    </div>
  </div>

  <!-- ============================
        MODAL EDIT ACCESS MASSAL TI
  ============================= -->
  <div id="tiAccessModal" class="modal-overlay generic-modal">
    <div class="modal-card">
      <div class="generic-modal-header">
        <h3 class="generic-modal-title">Edit Access User</h3>
        <button class="generic-modal-close" data-close-modal="tiAccessModal">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="generic-modal-body">
        <p style="font-size:13px;color:#666;margin-bottom:12px;">
          Atur hak akses beberapa user Teknologi dan Informasi sekaligus.
        </p>
        <div class="access-list" id="tiAccessList"></div>
      </div>
      <div class="generic-modal-footer">
        <button class="btn-outline" data-close-modal="tiAccessModal">Batal</button>
        <button class="btn-primary" id="tiSaveAccessBtn">Simpan</button>
      </div>
    </div>
  </div>

  <!-- SCRIPTS -->
  <script src="../js/sidebar-categories.js"></script>
  <script src="../js/teknologi-informasi.js"></script>

  <script>
    // SIDEBAR
    toggleBtn.onclick = () => {
      sidebar.classList.toggle("collapsed");
      toggleIcon.classList.toggle("fa-arrow-right");
      toggleIcon.classList.toggle("fa-arrow-left");
    };

    // PROFILE DROPDOWN
    roleToggle.onclick = e =>{
      e.stopPropagation();
      roleMenu.classList.toggle("show");
    };
    window.onclick = ()=> roleMenu.classList.remove("show");

    // LOAD PROFILE
    window.addEventListener("DOMContentLoaded", ()=>{
      if(localStorage.getItem("profilePhoto")) navPhoto.src = localStorage.getItem("profilePhoto");
      if(localStorage.getItem("profileName")) roleName.textContent = localStorage.getItem("profileName");
    });

    function openProfile(){ window.location.href = "/dashboard/profile"; }
    function logoutUser(){ window.location.href = "{{ route('logout') }}"; }

  </script>

  <!-- ============================
       MODAL VIEW / EDIT / ACCESS TI
  ============================= -->
  <script>
    function openTiModal(id){
      const el = document.getElementById(id);
      if(el) el.classList.add('show');
    }
    function closeTiModal(id){
      const el = document.getElementById(id);
      if(el) el.classList.remove('show');
    }

    // close by data-close-modal
    document.addEventListener('click', function(e){
      const target = e.target;
      const attr = target.getAttribute('data-close-modal') ||
                  (target.parentElement && target.parentElement.getAttribute('data-close-modal'));
      if(attr){
        closeTiModal(attr);
      }
    });

    // close if click outside card
    document.querySelectorAll('.generic-modal').forEach(overlay=>{
      overlay.addEventListener('click', e=>{
        if(e.target === overlay){
          overlay.classList.remove('show');
        }
      });
    });

    // ========= VIEW / EDIT DARI BUTTON DI KOLOM ACTIONS =========
    let currentTiRow = null;

    document.addEventListener('click', function(e){
      const btn = e.target.closest('button');
      if(!btn) return;

      const row  = btn.closest('tr');
      if(!row) return;

      const cells = row.querySelectorAll('td');
      if(cells.length < 5) return;

      const actionsCell = cells[4];
      if(!actionsCell.contains(btn)) return; // pastikan di kolom Actions

      const allBtns = Array.from(actionsCell.querySelectorAll('button'));
      const label   = btn.textContent.trim().toLowerCase();

      let mode = null;

      // prioritas: class
      if(btn.classList.contains('btn-view')) mode = 'view';
      else if(btn.classList.contains('btn-edit')) mode = 'edit';
      // kedua: teks
      else if(label === 'view') mode = 'view';
      else if(label === 'edit') mode = 'edit';
      // terakhir: urutan tombol
      else if(allBtns[0] === btn) mode = 'view';
      else if(allBtns[1] === btn) mode = 'edit';

      if(mode === 'view'){
        document.getElementById('tiViewName').textContent   = (cells[0]?.textContent || '').trim();
        document.getElementById('tiViewEmail').textContent  = (cells[1]?.textContent || '').trim();
        document.getElementById('tiViewJoined').textContent = (cells[2]?.textContent || '').trim();
        document.getElementById('tiViewAccess').textContent = (cells[3]?.innerText   || '').trim();

        openTiModal('tiViewModal');
      }
      else if(mode === 'edit'){
        currentTiRow = row;

        document.getElementById('tiEditName').value   = (cells[0]?.textContent || '').trim();
        document.getElementById('tiEditEmail').value  = (cells[1]?.textContent || '').trim();
        document.getElementById('tiEditJoined').value = (cells[2]?.textContent || '').trim();
        document.getElementById('tiEditAccess').value = (cells[3]?.innerText   || '').trim();

        openTiModal('tiEditModal');
      }
    });

    // SIMPAN EDIT SATU USER
    document.getElementById('tiSaveBtn').addEventListener('click', function(){
      if(!currentTiRow){ closeTiModal('tiEditModal'); return; }

      const cells = currentTiRow.querySelectorAll('td');

      const newName   = document.getElementById('tiEditName').value;
      const newEmail  = document.getElementById('tiEditEmail').value;
      const newJoined = document.getElementById('tiEditJoined').value;
      const newAccess = document.getElementById('tiEditAccess').value;

      if(cells[0]) cells[0].textContent = newName;
      if(cells[1]) cells[1].textContent = newEmail;
      if(cells[2]) cells[2].textContent = newJoined;
      if(cells[3]) cells[3].textContent = newAccess;

      closeTiModal('tiEditModal');
    });

    // EDIT ACCESS MASSAL TI
    const tiEditAccessBtn = document.querySelector('.btn-edit-access');
    const tiAccessList    = document.getElementById('tiAccessList');
    let tiAccessSearchInitialized = false;

    if(tiEditAccessBtn){
      tiEditAccessBtn.addEventListener('click', () => {
        tiAccessList.innerHTML = '';

        const rows = document.querySelectorAll('#tiTableBody tr');
        rows.forEach((row, index) => {
          const cells = row.querySelectorAll('td');
          const name  = (cells[0]?.textContent || '').trim();
          const email = (cells[1]?.textContent || '').trim();
          const acc   = (cells[3]?.innerText   || '').trim();

          const wrapper = document.createElement('div');
          wrapper.className = 'access-row';
          wrapper.dataset.rowIndex = index;

          wrapper.innerHTML = `
            <span><strong>${name}</strong></span>
            <span>${email}</span>
            <select class="form-select access-select">
              <option value="Allowed" ${acc==='Allowed'?'selected':''}>Allowed</option>
              <option value="Pending" ${acc==='Pending'?'selected':''}>Pending</option>
              <option value="Disabled" ${acc==='Disabled'?'selected':''}>Disabled</option>
            </select>
          `;

          tiAccessList.appendChild(wrapper);
        });

        // search di dalam modal mass access (optional)
        const modalBody = document.querySelector('#tiAccessModal .generic-modal-body');
        if(modalBody && !tiAccessSearchInitialized){
          const searchWrap = document.createElement('div');
          searchWrap.style.position = 'relative';
          searchWrap.style.minWidth = '260px';
          searchWrap.style.marginBottom = '10px';
          searchWrap.innerHTML = `
            <i class="fa-solid fa-magnifying-glass" style="
              position:absolute;left:10px;top:50%;
              transform:translateY(-50%);font-size:13px;color:#888;
            "></i>
            <input type="text" id="tiAccessSearchInput" class="form-control" style="border-radius:999px;padding-left:28px;" placeholder="Cari user / email...">
          `;
          modalBody.insertBefore(searchWrap, tiAccessList);

          const input = document.getElementById('tiAccessSearchInput');
          input.addEventListener('input', function(){
            const term = this.value.toLowerCase().trim();
            tiAccessList.querySelectorAll('.access-row').forEach(r=>{
              const text = r.innerText.toLowerCase();
              r.style.display = text.includes(term) ? '' : 'none';
            });
          });

          tiAccessSearchInitialized = true;
        }else{
          const input = document.getElementById('tiAccessSearchInput');
          if(input) input.value = '';
          tiAccessList.querySelectorAll('.access-row').forEach(r=> r.style.display = '');
        }

        openTiModal('tiAccessModal');
      });
    }

    document.getElementById('tiSaveAccessBtn').addEventListener('click', () => {
      const rows = document.querySelectorAll('#tiTableBody tr');

      document.querySelectorAll('#tiAccessList .access-row').forEach(item => {
        const idx    = parseInt(item.dataset.rowIndex, 10);
        const select = item.querySelector('.access-select');
        const newAcc = select.value;
        const row    = rows[idx];
        if(!row) return;
        const cellAcc = row.querySelectorAll('td')[3];
        if(cellAcc) cellAcc.textContent = newAcc;
      });

      closeTiModal('tiAccessModal');
    });
  </script>

  <!-- ============================
       SEARCH BAR HEADER TI
  ============================= -->
  <script>
    (function(){
      const titleEl = document.querySelector(".unit-table-section h2");
      if(!titleEl) return;

      const header = document.createElement("div");
      header.className = "ti-table-header";

      const section = titleEl.parentElement;
      section.insertBefore(header, titleEl);
      header.appendChild(titleEl);

      const editBtn = section.querySelector(".btn-edit-access");

      const searchWrap = document.createElement("div");
      searchWrap.className = "ti-search-container";
      searchWrap.innerHTML = `
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="tiSearchInput" placeholder="Cari user / email..." />
      `;

      const right = document.createElement("div");
      right.style.display = "flex";
      right.style.alignItems = "center";
      right.style.gap = "8px";

      right.appendChild(searchWrap);
      if(editBtn) right.appendChild(editBtn);

      header.appendChild(right);

      const input = document.getElementById("tiSearchInput");
      input.addEventListener("input", function(){
        const term = this.value.toLowerCase().trim();
        document.querySelectorAll("#tiTableBody tr").forEach(tr =>{
          const text = tr.innerText.toLowerCase();
          tr.style.display = text.includes(term) ? "" : "none";
        });
      });
    })();
  </script>

</body>
</html>