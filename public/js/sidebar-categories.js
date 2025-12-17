/* ============================================================
   SIDEBAR CATEGORIES SYSTEM — DROPDOWN VERSION + X
   ============================================================
   - Menyimpan kategori di localStorage
   - Render ke <ul id="categoryMenu"></ul> di dalam dropdown
   - Modal (pilih kategori) opsional:
       * kalau ada #categoryModal & #categoryList → aktif
       * kalau tidak ada → sidebar tetap jalan
   - Dropdown menampilkan SEMUA kategori yang dipilih
     (termasuk halaman yang sedang dibuka), dan tiap kategori
     punya tombol X untuk menghapus.
   ============================================================ */

/* 1) PETA KATEGORI → FILE HTML */
const kategoriLinkMap = {
  "Pengalihan Penumpang": "/dashboard/pengalihan-penumpang",
  "Unit Sarana":          "/dashboard/unit-sarana",
  "Recovery":             "/dashboard/recovery",
  "Kondektur":            "/dashboard/kondektur",
  "PIC KAI Service":      "/dashboard/pic",
  "Kursi Roda":           "/dashboard/kursi-roda",
  "Lost and Found":       "/dashboard/lost-and-found",
  "Kesehatan":            "/dashboard/kesehatan",
};

  /* "Teknologi dan Informasi": "teknologi-informasi.html" */
;

/* 2) DAFTAR KATEGORI TERSEDIA */
const AVAILABLE_CATEGORIES = [
  { id: "Pengalihan Penumpang", label: "Pengalihan Penumpang", icon: "fa-people-arrows" },
  { id: "Unit Sarana",          label: "Unit Sarana",          icon: "fa-train" },
  { id: "Recovery",             label: "Recovery",             icon: "fa-screwdriver-wrench" },
  { id: "Kondektur",            label: "Kondektur",            icon: "fa-user-tie" },
  { id: "PIC KAI Service",      label: "PIC KAI Service",      icon: "fa-bell-concierge" },
  { id: "Kursi Roda",           label: "Kursi Roda",           icon: "fa-wheelchair" },
  { id: "Lost and Found",       label: "Lost and Found",       icon: "fa-bag-shopping" },
  { id: "Kesehatan",            label: "Kesehatan",            icon: "fa-stethoscope" },
  /* { id: "Teknologi dan Informasi", label: "Teknologi dan Informasi", icon: "fa-laptop-code" } */
];

/* 3) LOCAL STORAGE KEY */
const CATEGORY_STORAGE_KEY = "sidebarCategories";

document.addEventListener("DOMContentLoaded", () => {
  const categoryMenu   = document.getElementById("categoryMenu");

  if (!categoryMenu) {
    console.warn("sidebar-categories.js: #categoryMenu tidak ditemukan di halaman ini.");
    return;
  }

  const categoryModal  = document.getElementById("categoryModal");
  const categoryListEl = document.getElementById("categoryList");
  const hasModal       = !!(categoryModal && categoryListEl);

  /* 4) HELPER — LOAD & SAVE LOCAL STORAGE */
  function loadSavedCategories() {
    try {
      return JSON.parse(localStorage.getItem(CATEGORY_STORAGE_KEY)) || [];
    } catch {
      return [];
    }
  }

  function saveCategories(ids) {
    localStorage.setItem(CATEGORY_STORAGE_KEY, JSON.stringify(ids));
  }

  /* 5) HAPUS KATEGORI (dipakai X & modal) */
  function removeCategory(id){
    const updated = loadSavedCategories().filter(x => x !== id);
    saveCategories(updated);
    renderSidebarCategories();
    if (hasModal) renderCategoryOptions();
  }

  /* 6) RENDER KATEGORI KE DROPDOWN */
  function renderSidebarCategories() {
    categoryMenu.innerHTML = "";

    const selected    = loadSavedCategories();
    const currentPath = window.location.pathname.toLowerCase();

    selected.forEach(id => {
      const cat = AVAILABLE_CATEGORIES.find(c => c.id === id);
      if (!cat) return;

      const href = kategoriLinkMap[id] || "#";
      const file = href.split("/").pop().toLowerCase();

      const li = document.createElement("li");

      // tombol utama: klik → pindah halaman
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "sidebar-category-item";
      btn.setAttribute("data-href", href);

      const icon = document.createElement("i");
      icon.className = `fa-solid ${cat.icon}`;

      const label = document.createElement("span");
      label.textContent = cat.label;

      // X kecil di kanan
      const close = document.createElement("button");
      close.type = "button";
      close.className = "sidebar-category-remove";
      close.innerHTML = "&times;";

      close.addEventListener("click", (e)=>{
        e.stopPropagation();   // jangan trigger pindah halaman
        removeCategory(id);
      });

      btn.appendChild(icon);
      btn.appendChild(label);
      btn.appendChild(close);

      // highlight kalau ini halaman aktif
      if (file === currentPath) {
        btn.classList.add("active");
      }

      btn.addEventListener("click", () => {
        if (href && href !== "#") {
          window.location.href = href;
        }
      });

      li.appendChild(btn);
      categoryMenu.appendChild(li);
    });
  }

  /* 7) RENDER CHECKBOX DI MODAL (KALAU ADA) */
  function renderCategoryOptions() {
    if (!hasModal) return;

    categoryListEl.innerHTML = "";
    const selectedIds = new Set(loadSavedCategories());

    AVAILABLE_CATEGORIES.forEach(cat => {
      const wrap = document.createElement("label");
      wrap.className = "category-option";

      const checkbox = document.createElement("input");
      checkbox.type = "checkbox";
      checkbox.value = cat.id;
      checkbox.checked = selectedIds.has(cat.id);

      const span = document.createElement("span");
      span.textContent = cat.label;

      wrap.appendChild(checkbox);
      wrap.appendChild(span);
      categoryListEl.appendChild(wrap);
    });
  }

  /* 8) SIMPAN HASIL PILIHAN MODAL */
  function applyCategorySelection() {
    if (!hasModal) return;

    const checked = categoryListEl.querySelectorAll("input[type='checkbox']:checked");
    const ids = Array.from(checked).map(el => el.value);

    saveCategories(ids);
    renderSidebarCategories();
    closeCategoryModal();
  }

  /* 9) MODAL HANDLER */
  function openCategoryModal() {
    if (!hasModal) {
      console.warn("sidebar-categories.js: Modal kategori tidak tersedia di halaman ini.");
      return;
    }
    renderCategoryOptions();
    categoryModal.classList.add("show");
  }

  function closeCategoryModal() {
    if (!hasModal) return;
    categoryModal.classList.remove("show");
  }

  /* 10) EXPOSE KE GLOBAL */
  window.openCategoryModal      = openCategoryModal;
  window.closeCategoryModal     = closeCategoryModal;
  window.applyCategorySelection = applyCategorySelection;

  /* 11) AUTO-RENDER SAAT HALAMAN DIBUKA */
  renderSidebarCategories();
  if (hasModal) {
    renderCategoryOptions();
  }
});
