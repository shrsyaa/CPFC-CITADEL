<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - Dashboard</title>

   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body { font-family: 'Poppins','CircularStd',sans-serif; background:#f6f6f8; }
    .profile-container{ max-width:900px;margin:120px auto 50px;padding:40px;background:#fff;border-radius:20px;box-shadow:0 8px 20px rgba(0,0,0,.08);text-align:center;}
    .profile-photo-box{ position:relative; display:inline-block; }
    .profile-photo{ width:150px!important;height:150px!important;max-width:none!important;border-radius:50%;object-fit:cover;border:4px solid #ddd;display:block;}
    .edit-photo-btn{ display:none; position:absolute; bottom:0; right:0; background:#2D2A6C; color:#fff; padding:6px 10px; border-radius:50px; cursor:pointer; font-size:13px;}
    .profile-info{ margin:25px auto; text-align:left; max-width:550px; }
    .info-row{ margin-bottom:18px; }
    .info-row label{ font-size:14px; color:#666; font-weight:600; }
    .info-view{ padding:12px; background:#fafafa; border-radius:10px; margin-top:6px; border:1px solid #ddd; }
    .info-input{ width:100%; padding:12px; border:1px solid #bbb; border-radius:10px; margin-top:6px; display:none; }
    .profile-buttons{ display:flex; justify-content:center; gap:35px; margin-top:45px; padding-bottom:20px; }
    .profile-buttons button{ min-width:180px; padding:14px 24px; font-size:15px; border-radius:12px; }
    .btn-primary{ padding:12px 25px; background:#2D2A6C; color:#fff; border:none; border-radius:10px; cursor:pointer; font-weight:600; }
    .btn-orange{ padding:12px 25px; background:#E67E22; color:#fff; border:none; border-radius:10px; cursor:pointer; font-weight:600; }
    @media (max-width:600px){ .profile-container{padding:25px;} .profile-buttons{flex-direction:column;} .profile-buttons button{width:100%;} }
    .btn-small{ background:#E67E22;color:#fff;border:none;padding:8px 14px;font-size:13px;border-radius:8px;cursor:pointer;white-space:nowrap;}
    .btn-small:hover{ background:#cf6f1e; }
    .password-edit-container{ display:flex; align-items:center; gap:15px; }
    #viewPassword{ width:100%!important; }
    #passwordEditRow input{ width:100%; }

    .profile-dropdown{ position:relative; overflow:visible!important; z-index:999999; cursor:pointer; }
    .user-profile{ display:flex; align-items:center; gap:8px; padding:6px 12px; border-radius:10px; transition:.2s; }
    .user-profile:hover{ background:rgba(0,0,0,.05); }
    .avatar-img{ width:32px;height:32px;border-radius:50%;object-fit:cover; }
    .dropdown-menu{ position:absolute; top:120%; right:0; width:160px; background:#fff; border-radius:14px; box-shadow:0 5px 15px rgba(0,0,0,.15); display:none; padding:10px 0; }
    .dropdown-menu.show{ display:block; }
    .dropdown-item{ padding:12px 18px; background:none; border:none; width:100%; text-align:left; font-size:14px; cursor:pointer; }
    .dropdown-item:hover{ background:#f5f5f5; }
    .dropdown-item.logout{ color:#e74c3c; }

    .sidebar-category-wrapper{ margin-top:12px; }
    .nav-category-toggle{ display:flex; align-items:center; gap:10px; }
    .nav-category-toggle .caret{ margin-left:auto; font-size:11px; }
    .sidebar-category-dropdown{ margin-top:8px; background:#fff; border-radius:18px; box-shadow:0 6px 18px rgba(0,0,0,.18); padding:0; display:none; width:100%; overflow:hidden; }
    .sidebar-category-dropdown.show{ display:block; }
    .sidebar-category-dropdown ul{ list-style:none; margin:0; padding:0; }
    .sidebar-category-item{ width:100%; padding:10px 18px; background:none; border:none; text-align:left; font-size:13px; cursor:pointer; color:#2D2A6C; display:flex; align-items:center; gap:8px; box-sizing:border-box; }
    .sidebar-category-item i{ font-size:13px; }
    .sidebar-category-item span{ flex:1; }
    .sidebar-category-item:hover{ background:#EDEBFF; }
    .sidebar-category-manage{ border-bottom:1px solid #eee; }
    .sidebar-category-item.active{ background:#2D2A6C; color:#fff; }
    .navigation{ padding-bottom:40px; }

    .modal-overlay{ position:fixed; inset:0; background:rgba(0,0,0,.35); backdrop-filter:blur(3px); display:none; justify-content:center; align-items:center; z-index:9999; }
    .modal-overlay.show{ display:flex; }
    .modal-box{ width:380px; max-width:90%; background:#fff; border-radius:15px; padding:25px; box-shadow:0 5px 25px rgba(0,0,0,.15); font-size:14px; }
    .modal-title{ font-size:19px; font-weight:700; color:#2D2A6C; margin-bottom:12px; }
    .category-list{ margin-top:10px; border:1px solid #bbb; border-radius:10px; padding:8px 10px; max-height:260px; overflow-y:auto; background:#fafafa; }
    .modal-actions{ display:flex; justify-content:flex-end; gap:10px; margin-top:18px; }
    .modal-cancel{ background:#ccc; padding:8px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600; }
    .modal-apply{ background:#2D2A6C; color:#fff; padding:8px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:600; }
  </style>
</head>
<body>

  <!-- ============== SIDEBAR ============== -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="logo-container">
        <a href="index.html"><img src="../img/cpfcLogoNoBG.png" class="logo" alt="Logo"></a>
      </div>
      <button class="toggle-btn" id="toggleBtn"><i id="toggleIcon" class="fa-solid fa-arrow-left"></i></button>
    </div>

    <nav class="navigation">
      <ul id="staticMenu">
        <li class="nav-item"><a href="{{ route ('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
        <li class="nav-item"><a href="{{ route ('dashboard.input') }}"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
        <li class="nav-item" data-role="superadmin"><a href="{{ route ('dashboard.user') }}"><i class="fa-solid fa-user"></i><span>User</span></a></li>
        <!-- <li class="nav-item" data-role="superadmin"><a href="{{ route ('dashboard.kpi') }}"><i class="fa-solid fa-chart-line"></i><span>KPI</span></a></li> -->
        <li class="nav-item" data-role="superadmin"><a href="{{ route('dashboard.log-aktivitas') }}"><i class="fa-solid fa-person-walking"></i><span>Log Aktivitas</span></a></li>

        <li class="nav-item sidebar-category-wrapper">
          <a href="javascript:void(0)" class="nav-category-toggle" id="sidebarCategoryToggle">
            <i class="fa-solid fa-layer-group"></i><span>Pilih kategori</span><i class="fa-solid fa-caret-down caret"></i>
          </a>
          <div class="sidebar-category-dropdown" id="sidebarCategoryDropdown">
            <button type="button" class="sidebar-category-item sidebar-category-manage" onclick="openCategoryModal()">
              <i class="fa-solid fa-sliders"></i><span>Kelola kategori sidebar</span>
            </button>
            <ul id="categoryMenu"></ul>
          </div>
        </li>
      </ul>
    </nav>
  </aside>

  <!-- ============== CONTENT ============== -->
  <div class="content-wrapper">

    <header class="header">
      <h1 class="header-title">Profile</h1>

      <div class="profile-dropdown" id="roleDropdown">
        <div class="user-profile" id="roleToggle">
          <img src="../img/defaultpfp.png" id="navPhoto" class="avatar-img">
          <span id="roleName">{{ auth()->user()->full_name }}</span>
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
    <form id="profileForm"
      action="{{ route('dashboard.profile.update') }}"
      method="POST"
      enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <input type="hidden" name="full_name" id="fName">
      <input type="hidden" name="email" id="fEmail">
      <input type="hidden" name="phone" id="fPhone">
      <input type="file" name="photo" id="fPhoto" style="display:none;">


    <div class="profile-container">
      <div class="profile-photo-box">
        <img id="profilePhoto" class="profile-photo" src="../img/defaultpfp.png" alt="Foto profil">
        <input type="file" id="uploadPhoto" accept="image/*" style="display:none;">
        <div class="edit-photo-btn" onclick="document.getElementById('uploadPhoto').click()">Ubah Foto</div>
      </div>

      <h2 style="color:#2D2A6C; margin-top:15px;" id="profileTitle">Role</h2>

        <div class="profile-info">
        <div class="info-row">
          <label>Nama Lengkap</label>
          <div class="info-view" id="viewName">{{ auth()->user()->full_name }}</div>
          <input id="editName" class="info-input" value="{{ auth()->user()->full_name }}">
        </div>

        <div class="info-row">
          <label>Email</label>
          <div class="info-view" id="viewEmail">{{ auth()->user()->email }}</div>
          <input id="editEmail" class="info-input" value="{{ auth()->user()->email }}">
        </div>

        <div class="info-row">
          <label>No. WhatsApp / SMS</label>
          <div class="info-view" id="viewPhone">{{ auth()->user()->phone }}</div>
          <input id="editPhone" class="info-input" value="{{ auth()->user()->phone ?? '' }}">
        </div>

        <div class="info-row">
          <label>Password</label>
          <div class="info-view" id="viewPassword" style="width:100%;">********</div>
          <div id="passwordEditRow" class="password-edit" style="display:none;">
            <div class="password-edit-container">
              <input id="editPassword" class="info-input" value="********" disabled>
              <a href="{{ route('dashboard.password') }}" class="btn-small" style="text-decoration:none;">
                Ganti Password
              </a>


            </div>
          </div>
        </div>

        <div class="info-view" id="viewRole">
            {{ auth()->user()->role->role_name ?? '-' }}
        </div>   
        <input
            id="editRole"
            class="info-input"
            value="{{ auth()->user()->role->role_name ?? '-' }}"
            disabled>
      </div>

      <button type="button" class="btn-primary" id="editBtn"
        onclick="enterEditMode()">Edit Profil</button>

      <button type="button" class="btn-orange" id="cancelBtn"
          style="display:none;"
          onclick="exitEditMode()">Batal</button>

      <button type="button" class="btn-primary" id="saveBtn"
          style="display:none;"
          onclick="saveProfile()">Simpan</button>

      </div>
  </div>
</form>


  <!-- ============== MODAL KATEGORI SIDEBAR ============== -->
  <div id="categoryModal" class="modal-overlay">
    <div class="modal-box">
      <h2 class="modal-title">Pilih Kategori Sidebar</h2>
      <p style="font-size:13px; margin-top:-4px; margin-bottom:10px;">Pilih kategori yang ingin ditampilkan di sidebar. Bisa lebih dari satu.</p>
      <div class="category-list" id="categoryList"></div>
      <div class="modal-actions">
        <button class="modal-cancel" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <script src="../js/sidebar-categories.js"></script>

  <script>
    const toggleBtn  = document.getElementById("toggleBtn");
    const sidebar    = document.getElementById("sidebar");
    const toggleIcon = document.getElementById("toggleIcon");
    if (toggleBtn && sidebar && toggleIcon){
      toggleBtn.addEventListener("click", () => {
        sidebar.classList.toggle("collapsed");
        toggleIcon.classList.toggle("fa-arrow-right");
        toggleIcon.classList.toggle("fa-arrow-left");
      });
    }

    const roleToggle = document.getElementById("roleToggle");
    const roleMenu   = document.getElementById("roleMenu");
    if (roleToggle && roleMenu){
      roleToggle.addEventListener("click", e => { e.stopPropagation(); roleMenu.classList.toggle("show"); });
      window.addEventListener("click", () => roleMenu.classList.remove("show"));
    }

    function openProfile(){
        window.location.href = "/dashboard/profile";
    }

    function logoutUser(){
        document.getElementById("logoutForm").submit();
    }

    function prettyRole(role){ return (role === "superadmin") ? "SuperAdmin" : "Admin"; }

    function enterEditMode(){
      document.querySelectorAll(".info-view").forEach(el => el.style.display = "none");
      document.querySelectorAll(".info-input").forEach(el => el.style.display = "block");
      document.querySelector(".edit-photo-btn").style.display = "block";

      document.getElementById("viewPassword").style.display = "none";
      document.getElementById("passwordEditRow").style.display = "block";

      document.getElementById("editBtn").style.display   = "none";
      document.getElementById("saveBtn").style.display   = "inline-block";
      document.getElementById("cancelBtn").style.display = "inline-block";

      document.getElementById("editRole").disabled = true;  // role tidak boleh
      document.getElementById("editEmail").disabled = false; // ✅ email BOLEH diedit
    }

    function exitEditMode(){
      document.querySelectorAll(".info-view").forEach(el => el.style.display = "block");
      document.querySelectorAll(".info-input").forEach(el => el.style.display = "none");
      document.querySelector(".edit-photo-btn").style.display = "none";

      document.getElementById("viewPassword").style.display = "block";
      document.getElementById("passwordEditRow").style.display = "none";

      document.getElementById("editBtn").style.display   = "inline-block";
      document.getElementById("saveBtn").style.display   = "none";
      document.getElementById("cancelBtn").style.display = "none";
    }

    function saveProfile(){

  // ambil value dari input UI
    document.getElementById("fName").value  =
        document.getElementById("editName").value;

    document.getElementById("fEmail").value =
        document.getElementById("editEmail").value;

    document.getElementById("fPhone").value =
        document.getElementById("editPhone").value;

  // foto (kalau ada)
    const photoInput = document.getElementById("uploadPhoto");
    if (photoInput && photoInput.files.length > 0) {
        document.getElementById("fPhoto").files = photoInput.files;
    }

    // SUBMIT KE LARAVEL
    document.getElementById("profileForm").submit();
    }


      // email tidak berubah → update lokal aja
      const emailFinal = newEmail || oldEmail;

      document.getElementById("viewName").textContent  = name || (s ? (s.name || "User") : "User");
      document.getElementById("viewEmail").textContent = emailFinal || "-";
      document.getElementById("viewPhone").textContent = phone || "-";

      const roleText = prettyRole(s && s.role ? s.role : "admin");
      document.getElementById("profileTitle").textContent = roleText;
      document.getElementById("viewRole").textContent = roleText;
      document.getElementById("editRole").value = roleText;

      document.getElementById("roleName").textContent = name || (s ? (s.name || "User") : "User");

      localStorage.setItem("profileName", name);
      localStorage.setItem("profileEmail", emailFinal);
      localStorage.setItem("profilePhone", phone);

      exitEditMode();

    function goChangePassword(){
      window.location.href = "{{ route('dashboard.password') }}";
    }


    const uploadPhotoInput = document.getElementById("uploadPhoto");
    if (uploadPhotoInput){
      uploadPhotoInput.addEventListener("change", function(e){
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(){
          document.getElementById("profilePhoto").src = reader.result;
          document.getElementById("navPhoto").src     = reader.result;
          localStorage.setItem("profilePhoto", reader.result);
        }
        if (file) reader.readAsDataURL(file);
      });
    }

    // Sidebar category dropdown toggle
    document.addEventListener("DOMContentLoaded", () => {
      const sidebarCatToggle   = document.getElementById("sidebarCategoryToggle");
      const sidebarCatDropdown = document.getElementById("sidebarCategoryDropdown");

      if (sidebarCatToggle && sidebarCatDropdown) {
        sidebarCatToggle.addEventListener("click", (e) => { e.stopPropagation(); sidebarCatDropdown.classList.toggle("show"); });
        window.addEventListener("click", () => sidebarCatDropdown.classList.remove("show"));
        sidebarCatDropdown.addEventListener("click", (e) => e.stopPropagation());
      }
    });

    const categoryModalEl = document.getElementById("categoryModal");
    function openCategoryModal(){ if (categoryModalEl) categoryModalEl.classList.add("show"); }
    function closeCategoryModal(){ if (categoryModalEl) categoryModalEl.classList.remove("show"); }
    function applyCategorySelection(){ closeCategoryModal(); }

    function syncProfileFromSession(){
      const s = JSON.parse(localStorage.getItem("session") || "null");
      if(!s) return;

      const roleText = prettyRole(s.role);
      document.getElementById("profileTitle").textContent = roleText;
      document.getElementById("viewRole").textContent = roleText;
      document.getElementById("editRole").value = roleText;

      // Email default dari session, tapi tetap boleh diedit
      const emailFromSession = (s.email || "").toLowerCase();
      const emailStored = (localStorage.getItem("profileEmail") || "").toLowerCase();
      const finalEmail = emailStored || emailFromSession;

      document.getElementById("viewEmail").textContent = finalEmail || "-";
      document.getElementById("editEmail").value = finalEmail || "";
      document.getElementById("editEmail").disabled = false; // ✅ JANGAN KUNCI

      const storedName = localStorage.getItem("profileName");
      const finalName = storedName || s.name || (finalEmail ? finalEmail.split("@")[0] : "User");
      document.getElementById("viewName").textContent = finalName;
      document.getElementById("editName").value = finalName;

      const storedPhone = localStorage.getItem("profilePhone");
      if(storedPhone){
        document.getElementById("viewPhone").textContent = storedPhone;
        document.getElementById("editPhone").value = storedPhone;
      }

      // header kanan: nama
      document.getElementById("roleName").textContent = finalName;

      // foto
      const storedPhoto = localStorage.getItem("profilePhoto");
      if(storedPhoto){
        document.getElementById("profilePhoto").src = storedPhoto;
        document.getElementById("navPhoto").src = storedPhoto;
      }

      if (typeof loadSidebarCategories === "function") loadSidebarCategories();
    }

    window.onload = () => { syncProfileFromSession(); };
  </script>

  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
</body>
</html>
