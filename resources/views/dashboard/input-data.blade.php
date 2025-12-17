<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Input Data - Dashboard</title>

  <!-- ✅ CSRF TOKEN untuk fetch POST -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    /* ================== ROLE DROPDOWN FIX ================== */
    .profile-dropdown{
      position:relative;
      overflow:visible !important;
      z-index:999999;
      cursor:pointer;
    }
    .user-profile{
      display:flex;
      align-items:center;
      gap:8px;
      padding:6px 12px;
      border-radius:10px;
      transition:.2s;
    }
    .user-profile:hover{ background:rgba(0,0,0,.05); }
    .dropdown-arrow{ font-size:14px; }

    .dropdown-menu{
      position:absolute;
      top:115%;
      right:0;
      width:160px;
      background:#fff;
      border-radius:12px;
      box-shadow:0 4px 14px rgba(0,0,0,.15);
      display:none;
      flex-direction:column;
      overflow:hidden;
    }
    .dropdown-menu.show{ display:flex; }

    .dropdown-item{
      padding:12px 16px;
      text-align:left;
      background:none;
      border:none;
      font-size:14px;
      cursor:pointer;
    }
    .dropdown-item.logout{ color:#d63031; }
    .dropdown-item:hover{ background:#f0f0f0; }

    /* =========================================
       CATEGORY OPTIONS / SIDEBAR (MODAL) — SAMA DENGAN index.html
    ========================================= */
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
    .category-option:hover{ background:#EDEBFF; }
    .category-option input[type="checkbox"]{ width:16px; height:16px; }

    /* MODAL GENERIC (dipakai kategori) */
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
      background:#fff;
      border-radius:15px;
      padding:25px;
      box-shadow:0 5px 25px rgba(0,0,0,.15);
    }
    .modal-title{
      font-size:19px;
      font-weight:700;
      margin-bottom:12px;
      color:#2D2A6C;
    }
    .modal-actions{
      display:flex;
      justify-content:flex-end;
      margin-top:18px;
      gap:10px;
    }
    .modal-cancel{
      background:#ccc;
      padding:8px 16px;
      border-radius:8px;
      font-weight:600;
      border:none;
      cursor:pointer;
    }
    .modal-apply{
      background:#2D2A6C;
      color:#fff;
      padding:8px 16px;
      border-radius:8px;
      font-weight:600;
      border:none;
      cursor:pointer;
    }

    /* =========================================
       SIDEBAR: PILIH KATEGORI DROPDOWN — SAMA DENGAN index.html
    ========================================= */
    .sidebar-category-wrapper{ margin-top:12px; }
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

    .sidebar-category-manage{ border-bottom:1px solid #eee; }
    .sidebar-category-item.active{ background:#2D2A6C; color:#fff; }
    .sidebar-category-item.active .sidebar-category-remove{ color:#fff; }
  </style>
</head>

<body>

  <!-- ====================== SIDEBAR ======================= -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-top">
      <div class="logo-container">
        <a href="index.html">
          <img src="../img/cpfcLogoNoBG.png" class="logo" alt="Logo" />
        </a>
      </div>

      <button class="toggle-btn" id="toggleBtn" type="button">
        <i id="toggleIcon" class="fa-solid fa-arrow-left"></i>
      </button>
    </div>

    <nav class="navigation">
    <ul id="staticMenu">
        <li class="nav-item"><a href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Home</span></a></li>
        <li class="nav-item active"><a href="{{ route('dashboard.input') }}"><i class="fa-solid fa-download"></i><span>Input Data</span></a></li>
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

  <!-- ====================== CONTENT WRAPPER ======================= -->
  <div class="content-wrapper">

    <header class="header">
      <h1 class="header-title">Input Data</h1>

      <div class="profile-dropdown" id="roleDropdown">
        <div class="user-profile" id="roleToggle">
          <img id="navPhoto" src="../img/defaultpfp.png" class="avatar-placeholder" />
          <span id="roleName">{{ auth()->user()->full_name }}</span>
          <i class="fa-solid fa-caret-down dropdown-arrow"></i>
        </div>

        <div class="dropdown-menu" id="roleMenu">
          <button class="dropdown-item" type="button" onclick="openProfile()">Profile</button>
          <form id="logoutForm" action="{{ route('logout') }}" method="POST">
            @csrf
          </form>
          <button class="dropdown-item logout" type="button" onclick="document.getElementById('logoutForm').submit()">
            Logout
          </button>
        </div>
      </div>
    </header>

    <main class="main-container input-data-page">
      <div class="upload-container">
        <h2>Upload file</h2>
        <p>Format: .xlsx, .xls, .csv • Maks 20 MB</p>

        <div class="file-url-wrapper">
          <input type="file" id="fileUpload" />
        </div>

        <p class="separator">Or</p>

        <div class="drop-zone" id="dropZone">
          <p>Drag file here</p>
        </div>

        <button class="upload-btn" id="uploadBtn" type="button">UPLOAD</button>
      </div>
    </main>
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
        <button class="modal-cancel" type="button" onclick="closeCategoryModal()">Batal</button>
        <button class="modal-apply" type="button" onclick="applyCategorySelection()">Simpan</button>
      </div>
    </div>
  </div>

  <!-- GLOBAL SIDEBAR LOGIC -->
  <script src="../js/sidebar-categories.js"></script>

  <!-- SIDEBAR COLLAPSE & PROFILE DROPDOWN -->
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
        roleToggle.addEventListener("click", (e) => {
          e.stopPropagation();
          roleMenu.classList.toggle("show");
        });
        window.addEventListener("click", () => roleMenu.classList.remove("show"));
      }

      const role = localStorage.getItem("userRole") || "SuperAdmin";
      const rn = document.getElementById("roleName");
      if (rn) rn.textContent = role;
    });
  </script>

  <!-- FILE UPLOAD SYSTEM (VALIDASI EXT + SIZE + CSV HEADER + ✅ UPLOAD KE BACKEND) -->
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const dropZone  = document.getElementById("dropZone");
      const fileInput = document.getElementById("fileUpload");
      const uploadBtn = document.getElementById("uploadBtn");

      if (!dropZone || !fileInput || !uploadBtn) return;

      // ====== RULES ======
      const MAX_SIZE_MB = 20;
      const ALLOWED_EXT = ["xlsx", "xls", "csv"];

      // WAJIB ADA (contoh untuk CSV; silakan sesuaikan)
      const REQUIRED_HEADERS = [
        "NO TIKET",        // atau NO. TIKET (kita normalize)
        "TANGGAL KASUS",
        "STATUS",
        "DIRESPON",
        "TOPIK/KATEGORI",
        "UNIT PIC",
        "DAOP-DIVRE"
      ];

      // ====== PREVIEW ======
      const preview = document.createElement("div");
      preview.className = "preview-file";
      preview.style.display = "none";
      dropZone.insertAdjacentElement("afterend", preview);

      function showPreview(name){
        preview.style.display = "block";
        preview.textContent = name;
      }
      function clearPreview(){
        preview.style.display = "none";
        preview.textContent = "";
      }
      function resetInput(){
        fileInput.value = "";
        clearPreview();
      }

      function getExt(filename=""){
        const parts = filename.toLowerCase().split(".");
        return parts.length > 1 ? parts.pop() : "";
      }

      function normalizeHeader(h){
        return String(h || "")
          .trim()
          .toUpperCase()
          .replace(/[^\p{L}\p{N}]+/gu, " ") // hapus titik, slash, dash -> spasi
          .replace(/\s+/g, " ")
          .trim();
      }

      function headersMatch(foundHeaders){
        const set = new Set(foundHeaders.map(normalizeHeader));
        return REQUIRED_HEADERS.every((h) => set.has(normalizeHeader(h)));
      }

      function validateBasic(file){
        if (!file) return false;

        const ext = getExt(file.name);
        if (!ALLOWED_EXT.includes(ext)){
          alert("Format file ditolak. Hanya boleh: .xlsx, .xls, .csv");
          return false;
        }

        const sizeMB = file.size / (1024 * 1024);
        if (sizeMB > MAX_SIZE_MB){
          alert(`File terlalu besar. Maksimal ${MAX_SIZE_MB} MB`);
          return false;
        }

        return true;
      }

      async function validateContent(file){
        const ext = getExt(file.name);

        // CSV: validasi header baris pertama
        if (ext === "csv"){
          const text = await file.text();
          const firstLine = text.split(/\r?\n/).find(line => line.trim().length > 0) || "";
          if (!firstLine){
            alert("File CSV kosong / tidak ada header.");
            return false;
          }

          const headers = firstLine.split(",").map(h => h.replace(/^"|"$/g, "").trim());

          if (!headersMatch(headers)){
            alert(
              "Format file tidak sesuai.\n" +
              "Header wajib ada: " + REQUIRED_HEADERS.join(", ") + "\n" +
              "Header yang terbaca: " + headers.join(", ")
            );
            return false;
          }
        }

        // XLSX/XLS: (tanpa parser) hanya cek ext + size
        return true;
      }

      async function acceptFile(file){
        if (!validateBasic(file)){
          resetInput();
          return false;
        }

        const ok = await validateContent(file);
        if (!ok){
          resetInput();
          return false;
        }

        showPreview(file.name);
        return true;
      }

      // ====== DRAG & DROP ======
      dropZone.addEventListener("dragover", (e) => {
        e.preventDefault();
        dropZone.classList.add("dragover");
      });

      dropZone.addEventListener("dragleave", () => {
        dropZone.classList.remove("dragover");
      });

      dropZone.addEventListener("drop", async (e) => {
        e.preventDefault();
        dropZone.classList.remove("dragover");

        const files = e.dataTransfer.files;
        if (!files.length) return;

        fileInput.files = files;

        const f = files[0];
        await acceptFile(f);
      });

      // ====== INPUT CHANGE ======
      fileInput.addEventListener("change", async () => {
        if (!fileInput.files.length){
          clearPreview();
          return;
        }
        const f = fileInput.files[0];
        await acceptFile(f);
      });

      // ====== ✅ UPLOAD CLICK ======
      uploadBtn.addEventListener("click", async () => {
        const f = fileInput.files[0];
        if (!f) return alert("Pilih file dulu");

        // validate lagi biar aman
        const ok = await acceptFile(f);
        if (!ok) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";
        if (!csrf) return alert("CSRF token tidak ditemukan.");

        const fd = new FormData();
        fd.append("file", f);

        uploadBtn.disabled = true;
        const oldText = uploadBtn.textContent;
        uploadBtn.textContent = "UPLOADING...";

        try {
          const res = await fetch("{{ route('dashboard.input.upload') }}", {
            method: "POST",
            headers: {
              "X-CSRF-TOKEN": csrf,
              "Accept": "application/json"
            },
            body: fd
          });

          const raw = await res.text();
          let out = {};
          try { out = JSON.parse(raw); } catch { out = { message: raw }; }

          if (!res.ok || !out.ok) {
            throw new Error(out.message || "Upload gagal.");
          }

          alert(
            `Upload berhasil.\n` +
            `Data masuk / update: ${out.inserted_or_updated}\n` +
            `Data dilewati: ${out.skipped}`
          );

          // ✅ Redirect ke dashboard agar chart re-fetch data
          window.location.href = "{{ route('dashboard') }}";

        } catch (err) {
          alert(err.message || "Terjadi kesalahan saat upload.");
        } finally {
          uploadBtn.disabled = false;
          uploadBtn.textContent = oldText;
        }
      });
    });
  </script>

  <script>
    function openProfile(){
      window.location.href = "{{ route('dashboard.profile') }}";
    }

    function logoutUser(){
      localStorage.removeItem("userRole");
      location.href = "../login.html";
    }
  </script>

  <script>
    /* LOAD PROFILE NAVBAR */
    window.addEventListener("DOMContentLoaded", () => {
      const navPhoto = document.getElementById("navPhoto");
      const roleName = document.getElementById("roleName");

      const savedPhoto = localStorage.getItem("profilePhoto");
      const savedName  = localStorage.getItem("profileName");

      if (savedPhoto && navPhoto) navPhoto.src = savedPhoto;
      if (savedName && roleName) roleName.textContent = savedName;
    });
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

        sidebarCatDropdown.addEventListener("click", (e) => e.stopPropagation());

        window.addEventListener("click", () => {
          sidebarCatDropdown.classList.remove("show");
        });
      }
    });
  </script>

  <script src="../js/auth.js"></script>
  <script>
    requireAllowed();
    renderMenuByRole();
  </script>
</body>
</html>