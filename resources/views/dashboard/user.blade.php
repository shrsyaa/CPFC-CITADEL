<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User - Dashboard</title>

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>

    /* ======== FIX TOMBOL X KATEGORI — SAMA PERSIS DENGAN index.html ======== */
    .nav-item-category a {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .category-remove {
      margin-left: auto;
      background: transparent;
      border: none;
      color: #2D2A6C;
      font-size: 18px;
      cursor: pointer;
      padding: 0 4px;
      line-height: 1;
    }
    .category-remove:hover {
      color: #E74C3C;
    }
    .sidebar.collapsed .category-remove {
      display: none;
    }

    /* ========== PROFILE DROPDOWN FIX ========== */
    .profile-dropdown {
      position: relative;
      overflow: visible !important;
      z-index: 99999;
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      border-radius: 10px;
      transition: 0.2s;
      cursor: pointer;
    }

    .user-profile:hover {
      background: rgba(0,0,0,0.05);
    }

    .dropdown-arrow { font-size: 14px; }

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
      padding: 6px 0;
    }
    .dropdown-menu.show { display: flex; }

    .dropdown-item {
      padding: 12px 18px;
      background: none;
      border: none;
      text-align: left;
      font-size: 14px;
      cursor: pointer;
      color: #333;
      width: 100%;
    }
    .dropdown-item:hover {
      background: #f5f5f5;
    }
    .dropdown-item.logout {
      color: #d63031;
    }

    /* ===== ROLE BADGE (TEXT ONLY) ===== */
    .role-badge {
      padding: 0;
      font-size: 12px;
      border-radius: 0;
      display: inline-block;
      background: transparent;
      font-weight: 600;
    }
    .role-superadmin {
      color: #8e44ad;
    }
    .role-admin {
      color: #3498db;
    }

    /* ===== ACCESS BADGE (TEXT ONLY) ===== */
    .user-table .status {
      display: inline-block;
      padding: 0;
      border-radius: 0;
      background: transparent !important;
      font-weight: 600;
    }
    .user-table .status.allowed {
      color: #27ae60;
    }
    .user-table .status.pending {
      color: #e74c3c;
    }

    /* ====== GENERIC MODAL STYLE ====== */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.35);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 9999;
    }
    .modal-overlay.show {
      display: flex;
    }
    .modal-card {
      background: #ffffff;
      border-radius: 18px;
      padding: 24px 28px;
      max-width: 620px;
      width: 92%;
      box-shadow: 0 12px 40px rgba(0,0,0,0.18);
      font-family: 'Poppins', sans-serif;
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 18px;
    }
    .modal-title {
      font-size: 20px;
      font-weight: 600;
      color: #2D2A6C;
    }
    .modal-close {
      border: none;
      background: #f0f0f5;
      border-radius: 999px;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      font-size: 16px;
      color: #555;
    }
    .modal-close:hover {
      background: #e1e1f5;
    }
    .modal-body {
      max-height: 60vh;
      overflow-y: auto;
      font-size: 14px;
      color: #444;
    }
    .modal-footer {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 20px;
    }
    .btn-outline,
    .btn-primary {
      border-radius: 10px;
      padding: 8px 16px;
      font-size: 14px;
      border: none;
      cursor: pointer;
      font-weight: 500;
    }
    .btn-outline {
      background: #f7f7fb;
      color: #2D2A6C;
    }
    .btn-outline:hover {
      background: #ececff;
    }
    .btn-primary {
      background: #2D2A6C;
      color: #fff;
    }
    .btn-primary:hover {
      background: #231f5a;
    }

    /* ====== VIEW DETAIL LAYOUT ====== */
    .detail-grid {
      display: grid;
      grid-template-columns: 140px 1fr;
      row-gap: 10px;
      column-gap: 16px;
      margin-bottom: 8px;
    }
    .detail-label {
      font-weight: 500;
      color: #666;
      font-size: 13px;
    }
    .detail-value {
      font-weight: 500;
      color: #333;
    }

    /* ====== FORM STYLE UNTUK EDIT ====== */
    .form-group {
      margin-bottom: 12px;
    }
    .form-label {
      display: block;
      font-size: 13px;
      margin-bottom: 4px;
      color: #555;
      font-weight: 500;
    }
    .form-control,
    .form-select {
      width: 100%;
      border-radius: 10px;
      border: 1px solid #ddd;
      padding: 8px 10px;
      font-family: 'Poppins', sans-serif;
      font-size: 13px;
      outline: none;
    }
    .form-control:focus,
    .form-select:focus {
      border-color: #2D2A6C;
      box-shadow: 0 0 0 2px rgba(45,42,108,0.15);
    }

    /* ====== SEARCH BAR (HALAMAN & MODAL) ====== */
    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .table-search,
    .access-search {
      position: relative;
      min-width: 230px;
    }

    .table-search-icon,
    .access-search-icon {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      font-size: 13px;
      color: #888;
    }

    .search-input {
      width: 100%;
      padding: 7px 10px 7px 28px;
      border-radius: 999px;
      border: 1px solid #ddd;
      font-size: 13px;
      font-family: 'Poppins', sans-serif;
      outline: none;
      background: #fff;
    }

    .search-input:focus {
      border-color: #2D2A6C;
      box-shadow: 0 0 0 2px rgba(45,42,108,0.15);
    }

    .table-header--with-search {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 12px;
    }

    .table-header--with-search h2 {
      flex: 1 0 200px;
      margin-right: 16px;
    }

    .table-header-right {
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 8px;
    }

    .table-header-right .table-search {
      min-width: 260px;
    }

    .table-header--with-search .edit-btn {
      order: 0;
      margin-left: 0;
      margin-top: 0;
    }

    /* ===== SIDEBAR: PILIH KATEGORI (SAMA DENGAN index.html) ===== */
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

    /* list kategori di modal */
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

    .modal-box {
      width: 380px;
      background: #fff;
      border-radius: 15px;
      padding: 25px;
      box-shadow: 0 5px 25px rgba(0,0,0,.15);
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
    .form-control[readonly]{
      background:#f4f4f7;
      cursor:not-allowed;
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

      <ul id="staticMenu">
        <li class="nav-item"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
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

    <header class="header">
      <h1 class="header-title">User</h1>

      <div class="profile-dropdown" id="roleDropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder">
          <span id="roleName">{{ auth()->user()->full_name }}<</span>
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

    <main class="user-container">
      <div class="user-table-wrapper">
        <div class="table-header table-header--with-search">
          <h2>Daftar User</h2>

          <div class="table-header-right">
            <div class="table-search">
              <i class="fa-solid fa-magnifying-glass table-search-icon"></i>
              <input
                type="text"
                id="userSearchInput"
                class="search-input"
                placeholder="Cari user / email / role..."
              >
            </div>

            <!-- kalau nanti mau dipakai -->
            <!-- <button class="edit-btn">Edit Access</button> -->
          </div>
        </div>

        <table class="user-table">
          <thead>
            <tr>
              <th>User</th>
              <th>Email</th>
              <th>Joined</th>
              <th>Access</th>
              <th>Role</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
            @foreach($users as $user)
            <tr data-id="{{ $user->user_id }}">
                <td>{{ $user->full_name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d-M-Y') }}</td>
                <td>
                    <span class="status {{ $user->access_status === 'Allowed' ? 'allowed' : 'pending' }}">
                        {{ $user->access_status }}
                    </span>
                </td>
                <td data-role-id="{{ $user->role_name === 'superadmin' ? 1 : 2 }}">
                    <span class="role-badge {{ $user->role_name === 'superadmin' ? 'role-superadmin' : 'role-admin' }}">
                        {{ ucfirst($user->role_name) }}
                    </span>
                </td>
                <td>
                    <button class="view">View</button>
                    <button class="edit">Edit</button>
                </td>
            </tr>
            @endforeach
        </tbody>
        </table>
      </div>
    </main>

  </div>

  <!-- ========= MODAL VIEW DETAIL USER ========= -->
  <div class="modal-overlay" id="viewModal">
    <div class="modal-card">
      <div class="modal-header">
        <h3 class="modal-title">Detail User</h3>
        <button class="modal-close" data-close-modal="viewModal"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="modal-body">
        <div class="detail-grid">
          <div class="detail-label">Nama User</div>
          <div class="detail-value" id="viewName"></div>

          <div class="detail-label">Email</div>
          <div class="detail-value" id="viewEmail"></div>

          <div class="detail-label">Tanggal Bergabung</div>
          <div class="detail-value" id="viewJoined"></div>

          <div class="detail-label">Status Access</div>
          <div class="detail-value" id="viewAccess"></div>

          <div class="detail-label">Role</div>
          <div class="detail-value" id="viewRole"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn-outline" data-close-modal="viewModal">Tutup</button>
      </div>
    </div>
  </div>

  <!-- ========= MODAL EDIT USER ========= -->
  <div class="modal-overlay" id="editUserModal">
    <div class="modal-card">
      <div class="modal-header">
        <h3 class="modal-title">Edit User</h3>
        <button class="modal-close" data-close-modal="editUserModal"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="modal-body">
        <form id="editUserForm">
          <div class="form-group">
            <label class="form-label" for="editName">Nama User</label>
            <input type="text" id="editName" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label" for="editEmail">Email</label>
            <input type="email" id="editEmail" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label class="form-label" for="editJoined">Tanggal Bergabung</label>
            <input type="text" id="editJoined" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label class="form-label" for="editAccess">Access</label>
            <select id="editAccess" class="form-select">
              <option value="Allowed">Allowed</option>
              <option value="Pending">Pending</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" for="editRole">Role</label>
            <select id="editRole" class="form-select">
              <option value="1">SuperAdmin</option>
              <option value="2">Admin</option>
            </select>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn-outline" data-close-modal="editUserModal">Batal</button>
        <button class="btn-primary" id="saveUserBtn">Simpan Perubahan</button>
      </div>
    </div>
  </div>

  <!-- ========= MODAL EDIT ACCESS ========= -->
  <div class="modal-overlay" id="accessModal">
    <div class="modal-card">
      <div class="modal-header">
        <h3 class="modal-title">Edit Access User</h3>
        <button class="modal-close" data-close-modal="accessModal"><i class="fa-solid fa-xmark"></i></button>
      </div>
      <div class="modal-body">
        <p style="font-size:13px;color:#666;margin-bottom:12px;">
          Atur hak akses beberapa user sekaligus. Perubahan akan langsung tercermin pada tabel.
        </p>
        <div class="access-list" id="accessList">
          <!-- Diisi dinamis dari tabel user -->
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn-outline" data-close-modal="accessModal">Batal</button>
        <button class="btn-primary" id="saveAccessBtn">Simpan</button>
      </div>
    </div>
  </div>

  <!-- ========= MODAL KATEGORI SIDEBAR ========= -->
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

  <!-- ========== GLOBAL SIDEBAR ========= -->
  <script src="../js/sidebar-categories.js"></script>

  <script>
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
    const rn = document.getElementById("roleName");
    if (rn) rn.textContent = role;
  });

  function openProfile() {
    window.location.href = "/dashboard/profile";
  }

  function logoutUser() {
    localStorage.removeItem("userRole");
    window.location.href = "/login";
  }
  </script>

  <script>
  window.addEventListener("DOMContentLoaded", () => {
      const navPhoto = document.getElementById("navPhoto");
      const roleName = document.getElementById("roleName");

      const savedPhoto = localStorage.getItem("profilePhoto");
      const savedName  = localStorage.getItem("profileName");

      if (savedPhoto && navPhoto) navPhoto.src = savedPhoto;
      if (savedName && roleName)  roleName.textContent = savedName;
  });
  </script>

  <!-- ========= JS UNTUK MODAL VIEW / EDIT / EDIT ACCESS ========= -->
  <script>
    function openModal(id) {
      const el = document.getElementById(id);
      if (el) el.classList.add("show");
    }
    function closeModal(id) {
      const el = document.getElementById(id);
      if (el) el.classList.remove("show");
    }

    document.addEventListener("click", function(e) {
      const closeAttr = e.target.getAttribute("data-close-modal") ||
                        (e.target.parentElement && e.target.parentElement.getAttribute("data-close-modal"));
      if (closeAttr) {
        closeModal(closeAttr);
      }
    });

    document.querySelectorAll(".modal-overlay").forEach(overlay => {
      overlay.addEventListener("click", function(e) {
        if (e.target === overlay) {
          overlay.classList.remove("show");
        }
      });
    });

    // ===== VIEW DETAIL =====
    document.querySelectorAll(".user-table .view").forEach(btn => {
      btn.addEventListener("click", () => {
        const row = btn.closest("tr");
        const cells = row.querySelectorAll("td");

        const name   = cells[0].textContent.trim();
        const email  = cells[1].textContent.trim();
        const joined = cells[2].textContent.trim();
        const access = cells[3].innerText.trim();
        const role   = cells[4].innerText.trim();

        document.getElementById("viewName").textContent   = name;
        document.getElementById("viewEmail").textContent  = email;
        document.getElementById("viewJoined").textContent = joined;
        document.getElementById("viewAccess").textContent = access;
        document.getElementById("viewRole").textContent   = role;

        openModal("viewModal");
      });
    });

    // ===== EDIT USER =====
    let currentEditRow = null;

    document.querySelectorAll(".user-table .edit").forEach(btn => {
  btn.addEventListener("click", () => {
    const row = btn.closest("tr");
    currentEditRow = row;
    const cells = row.querySelectorAll("td");

    document.getElementById("editName").value   = cells[0].textContent.trim();
    document.getElementById("editEmail").value  = cells[1].textContent.trim();
    document.getElementById("editJoined").value = cells[2].textContent.trim();

    // Access
    document.getElementById("editAccess").value =
      cells[3].innerText.trim();

    // ✅ ROLE — AMBIL DARI data-role-id
    const roleId = cells[4].dataset.roleId;
    document.getElementById("editRole").value = roleId;

    openModal("editUserModal");
  });
});


document.getElementById("saveUserBtn").addEventListener("click", async function () {
  if (!currentEditRow) return;

  const userId = currentEditRow.dataset.id;

  const payload = {
    full_name: document.getElementById("editName").value,
    email: document.getElementById("editEmail").value,
    access_status: document.getElementById("editAccess").value,
    role_id: document.getElementById("editRole").value
};


  try {
    const res = await fetch(`/users/${userId}`, {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-TOKEN": document
          .querySelector('meta[name="csrf-token"]')
          .getAttribute("content")
      },
      body: JSON.stringify(payload)
    });

    const data = await res.json();

    if (!data.success) throw new Error("Update gagal");

    /* === UPDATE UI TANPA RELOAD === */
    const cells = currentEditRow.querySelectorAll("td");

// Nama
    cells[0].textContent = payload.full_name;

// Access
    const accessSpan = cells[3].querySelector(".status");
    accessSpan.textContent = payload.access_status;
    accessSpan.className = `status ${payload.access_status === "Allowed" ? "allowed" : "pending"}`;

// Role
    const roleBadge = cells[4].querySelector(".role-badge");
    const roleText = payload.role_id === "1" ? "Superadmin" : "Admin";

    roleBadge.textContent = roleText;
    roleBadge.className = `role-badge ${payload.role_id === "1" ? "role-superadmin" : "role-admin"}`;

    closeModal("editUserModal");

  } catch (err) {
    alert("Gagal update user");
    console.error(err);
  }
});


    // ===== EDIT ACCESS (SEMUA USER) =====
    const editAccessBtn = document.querySelector(".table-header .edit-btn");
    const accessListEl  = document.getElementById("accessList");

    if (editAccessBtn) {
      editAccessBtn.addEventListener("click", () => {
        accessListEl.innerHTML = "";

        document.querySelectorAll(".user-table tbody tr").forEach(row => {
          const cells = row.querySelectorAll("td");
          const name  = cells[0].textContent.trim();
          const email = cells[1].textContent.trim();
          const accessText = cells[3].innerText.trim();

          const wrapper = document.createElement("div");
          wrapper.className = "access-row";

          wrapper.innerHTML = `
            <span><strong>${name}</strong></span>
            <span>${email}</span>
            <select class="form-select access-select">
              <option value="Allowed" ${accessText==="Allowed"?"selected":""}>Allowed</option>
              <option value="Pending" ${accessText==="Pending"?"selected":""}>Pending</option>
            </select>
          `;

          wrapper.dataset.rowIndex = Array.from(row.parentElement.children).indexOf(row);

          accessListEl.appendChild(wrapper);
        });

        openModal("accessModal");
      });
    }

    document.getElementById("saveAccessBtn").addEventListener("click", () => {
      document.querySelectorAll("#accessList .access-row").forEach(rowItem => {
        const idx = parseInt(rowItem.dataset.rowIndex, 10);
        const select = rowItem.querySelector(".access-select");
        const newAccess = select.value;

        const tableRow = document.querySelectorAll(".user-table tbody tr")[idx];
        const cell = tableRow.querySelectorAll("td")[3];
        const span = cell.querySelector(".status");

        if (span) {
          span.textContent = newAccess;
          span.classList.remove("allowed","pending");
          if (newAccess === "Allowed") span.classList.add("allowed");
          else if (newAccess === "Pending") span.classList.add("pending");
        }
      });

      closeModal("accessModal");
    });
  </script>

  <!-- ========= JS UNTUK SEARCH ========= -->
  <script>
    // search utama di tabel user (live saat ketik)
    document.addEventListener("DOMContentLoaded", () => {
      const searchInput = document.getElementById("userSearchInput");
      if (!searchInput) return;

      searchInput.addEventListener("input", function () {
        const term = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll(".user-table tbody tr");

        rows.forEach(row => {
          const cells = row.querySelectorAll("td");
          if (cells.length === 0) return;

          // cuma cek kolom: User (0), Email (1), Role (4)
          const name  = cells[0].innerText.toLowerCase();
          const email = cells[1].innerText.toLowerCase();
          const role  = cells[4].innerText.toLowerCase();

          const text = `${name} ${email} ${role}`;

          row.style.display = text.includes(term) ? "" : "none";
        });
      });
    });

    // search di dalam modal Edit Access (kalau tombolnya nanti diaktifkan)
    (function(){
      const accessModal = document.getElementById("accessModal");
      const accessList  = document.getElementById("accessList");
      const editBtn2    = document.querySelector(".table-header .edit-btn");
      if(!accessModal || !accessList || !editBtn2) return;

      let initialized = false;

      editBtn2.addEventListener("click", function(){
        const modalBody = accessModal.querySelector(".modal-body");
        if(!modalBody) return;

        if(!initialized){
          const searchWrap = document.createElement("div");
          searchWrap.className = "access-search";
          searchWrap.style.marginBottom = "10px";
          searchWrap.innerHTML = `
            <i class="fa-solid fa-magnifying-glass access-search-icon"></i>
            <input type="text" id="accessSearchInput" class="search-input" placeholder="Cari user / email...">
          `;

          modalBody.insertBefore(searchWrap, accessList);

          const input = searchWrap.querySelector("#accessSearchInput");
          input.addEventListener("input", function(){
            const term = this.value.toLowerCase().trim();
            const rows = accessList.querySelectorAll(".access-row");

            rows.forEach(row => {
              const text = row.innerText.toLowerCase();
              row.style.display = text.includes(term) ? "" : "none";
            });
          });

          initialized = true;
        } else {
          const input = document.getElementById("accessSearchInput");
          if(input){
            input.value = "";
          }
          accessList.querySelectorAll(".access-row").forEach(row => {
            row.style.display = "";
          });
        }
      });
    })();
  </script>

  <!-- ========= SIDEBAR CATEGORY DROPDOWN TOGGLE ========= -->
  <script>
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
  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    requireRole(["superadmin"]);
    renderMenuByRole();
  </script>
</body>
</html>
