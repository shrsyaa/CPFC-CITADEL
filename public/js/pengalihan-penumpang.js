// pengalihan-penumpang.js

// Pastikan plugin datalabels ter-register
if (window.Chart && window.ChartDataLabels) {
  Chart.register(ChartDataLabels);
}

// ================================
// KONFIG WARNA + LOCALSTORAGE
// ================================
const PENGALIHAN_COLOR_KEY = "pengalihanChartColors_v3";

let pengalihanColors = {
  alasan: "#F15A29",      // Alasan Pengalihan
  stasiun: "#F15A29",     // Stasiun Terbanyak
  nomor: "#F15A29",       // Nomor KA Terbanyak
  line2024: "#A7C4FF",    // Tahun sebelumnya
  line2025: "#2F7CF7"     // Tahun ini
};

(function loadPengalihanColors() {
  try {
    const saved = localStorage.getItem(PENGALIHAN_COLOR_KEY);
    if (saved) {
      const parsed = JSON.parse(saved);
      pengalihanColors = { ...pengalihanColors, ...parsed };
    }
  } catch (e) {
    console.warn("Failed load pengalihan colors", e);
  }
})();

function hexToRgba(hex, alpha) {
  const clean = (hex || "").replace("#", "");
  if (clean.length !== 6) return hex;
  const r = parseInt(clean.slice(0, 2), 16);
  const g = parseInt(clean.slice(2, 4), 16);
  const b = parseInt(clean.slice(4, 6), 16);
  return `rgba(${r},${g},${b},${alpha})`;
}

// ================================
// VARIABEL CHART GLOBAL
// ================================
let chartAlasan, chartStasiun, chartNomor, chartKejadian;

// mode default grafik 4
let kejadianChartMode = "bar";

// ================================
// UI: sidebar + profile + kategori
// ================================
document.addEventListener("DOMContentLoaded", () => {
  // Sidebar collapse
  const sidebar = document.getElementById("sidebar");
  const toggleBtn = document.getElementById("toggleBtn");
  const toggleIcon = document.getElementById("toggleIcon");

  if (toggleBtn && sidebar && toggleIcon) {
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("collapsed");
      toggleIcon.classList.toggle("fa-arrow-right");
      toggleIcon.classList.toggle("fa-arrow-left");
    });
  }

  // Profile dropdown
  const roleToggle = document.getElementById("roleToggle");
  const roleMenu = document.getElementById("roleMenu");
  const navPhoto = document.getElementById("navPhoto");
  const roleName = document.getElementById("roleName");

  const savedPhoto = localStorage.getItem("profilePhoto");
  if (savedPhoto && navPhoto) navPhoto.src = savedPhoto;

  const savedName = localStorage.getItem("profileName");
  if (savedName && roleName) roleName.textContent = savedName;

  if (roleToggle && roleMenu) {
    roleToggle.addEventListener("click", (e) => {
      e.stopPropagation();
      roleMenu.classList.toggle("show");
    });
    window.addEventListener("click", () => roleMenu.classList.remove("show"));
  }

  // Dropdown "Pilih kategori"
  const sidebarCatToggle = document.getElementById("sidebarCategoryToggle");
  const sidebarCatDropdown = document.getElementById("sidebarCategoryDropdown");
  if (sidebarCatToggle && sidebarCatDropdown) {
    sidebarCatToggle.addEventListener("click", (e) => {
      e.stopPropagation();
      sidebarCatDropdown.classList.toggle("show");
    });
    sidebarCatDropdown.addEventListener("click", (e) => e.stopPropagation());
    window.addEventListener("click", () => sidebarCatDropdown.classList.remove("show"));
  }

  // init
  loadPengalihanData();
  initChartTypeDropdown();
  initColorModal();
  initResizeCards();
});

// global onclick
window.openProfile = function () {
  window.location.href = "/dashboard/profile";
};
window.logoutUser = function () {
  localStorage.removeItem("userRole");
  window.location.href = "../login.html";
};

// ================================
// MODAL SYNC (DUMMY)
// ================================
window.openSyncModal = function () {
  const modal = document.getElementById("syncModal");
  const loading = document.getElementById("syncLoading");
  const done = document.getElementById("syncDone");
  if (!modal) return;

  if (loading) loading.style.display = "flex";
  if (done) done.style.display = "none";

  modal.classList.add("show");

  setTimeout(() => {
    if (loading) loading.style.display = "none";
    if (done) done.style.display = "block";
  }, 1500);
};

window.closeSyncModal = function () {
  document.getElementById("syncModal")?.classList.remove("show");
};

// ================================
// INIT CHARTS
// ================================
let apiPengalihan = {
  alasan: [],
  stasiun: [],
  kereta: [],
  bulanan_now: [],
  bulanan_prev: []
};
async function loadPengalihanData() {
  try {
    const res = await fetch("/dashboard/pengalihan-penumpang/data");
    const data = await res.json();

    console.log("API PENGALIHAN:", data);

    apiPengalihan.alasan  = data.alasan || [];
    apiPengalihan.stasiun = data.stasiun || [];
    apiPengalihan.kereta  = data.kereta || [];
    apiPengalihan.bulanan_now  = data.bulanan_now  || [];
    apiPengalihan.bulanan_prev = data.bulanan_prev || [];


    initPengalihanCharts(); // rebuild chart pakai data DB
  } catch (e) {
    console.error("GAGAL LOAD DATA PENGALIHAN", e);
  }
}

function initPengalihanCharts() {
  if (!window.Chart) return;

  const cAlasan = document.getElementById("pengalihanPie");
  const cStasiun = document.getElementById("stasiunBar");
  const cNomor = document.getElementById("nomorBar");
  const cKejadian = document.getElementById("kejadianLine");

  // ---------- DATALABELS (3 bar atas wajib tampil) ----------
  const topBarLabelsCfg = {
    formatter: (v) => v,

    color: (ctx) => {
      const v = ctx.raw;
      return v < 20 ? "#2D2A6C" : "#ffffff"; // kecil gelap, besar putih
    },

    anchor: (ctx) => {
      const v = ctx.raw;
      return v < 20 ? "end" : "center";
    },

    align: (ctx) => {
      const v = ctx.raw;
      return v < 20 ? "right" : "center";
    },

    offset: (ctx) => {
      const v = ctx.raw;
      return v < 20 ? 6 : 0;
    },

    font: { weight: "700", size: 11 },
    clamp: true,
    clip: false
  };

  // ---------- GRAFIK 1: Alasan ----------
  const alasanLabels = apiPengalihan.alasan.map(i => i.alasan);
  const alasanData   = apiPengalihan.alasan.map(i => Number(i.total));

  if (cAlasan) {
    if (chartAlasan) chartAlasan.destroy();
    chartAlasan = new Chart(cAlasan.getContext("2d"), {
      type: "bar",
      data: {
        labels: alasanLabels,
        datasets: [{
        data: alasanData,
        backgroundColor: pengalihanColors.alasan,
        borderRadius: 4,
        maxBarThickness: 24
        }]

      },
      options: {
        indexAxis: "y",
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: { grid: { display: false }, ticks: { display: false } },
          y: { grid: { display: false }, ticks: { font: { size: 11 } } }
        },
        plugins: {
          legend: { display: false },
          datalabels: topBarLabelsCfg
        },
        layout: { padding: { right: 40 } }
      }
    });
  }

  // ---------- GRAFIK 2: Stasiun ----------
  const stasiunLabels = apiPengalihan.stasiun.map(i => i.stasiun);
  const stasiunData   = apiPengalihan.stasiun.map(i => Number(i.total));

  if (cStasiun) {
    if (chartStasiun) chartStasiun.destroy();
    chartStasiun = new Chart(cStasiun.getContext("2d"), {
      type: "bar",
      data: {
        labels: stasiunLabels,
        datasets: [{
            data: stasiunData,
            backgroundColor: pengalihanColors.stasiun,
            borderRadius: 4,
            maxBarThickness: 22
        }]
      },

      options: {
        indexAxis: "y",
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: { grid: { display: false }, ticks: { display: false } },
          y: { grid: { display: false }, ticks: { font: { size: 11 } } }
        },
        plugins: {
          legend: { display: false },
          datalabels: topBarLabelsCfg
        },
        layout: { padding: { right: 40 } }
      }
    });
  }

  // ---------- GRAFIK 3: Nomor KA ----------
  const nomorLabels = apiPengalihan.kereta.map(i => i.kereta_api);
const nomorData   = apiPengalihan.kereta.map(i => Number(i.total));

  if (cNomor) {
    if (chartNomor) chartNomor.destroy();
    chartNomor = new Chart(cNomor.getContext("2d"), {
      type: "bar",
      data: {
  labels: nomorLabels,
  datasets: [{
    data: nomorData,
    backgroundColor: pengalihanColors.nomor,
    borderRadius: 4,
    maxBarThickness: 22
  }]
},
      options: {
        indexAxis: "y",
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          x: { grid: { display: false }, ticks: { display: false } },
          y: { grid: { display: false }, ticks: { font: { size: 11 } } }
        },
        plugins: {
          legend: { display: false },
          datalabels: topBarLabelsCfg
        },
        layout: { padding: { right: 40 } }
      }
    });
  }

  // ---------- GRAFIK 4: Kejadian per Bulan (BAR/LINE) ----------
  if (cKejadian) {
    chartKejadian?.destroy();

        const now  = apiPengalihan.bulanan_now  || [];
        const prev = apiPengalihan.bulanan_prev || [];
        const labels = [
        "Jan","Feb","Mar","Apr","Mei","Jun",
        "Jul","Agu","Sep","Okt","Nov","Des"
    ];
    const mapTo12 = (arr) => {
        const result = Array(12).fill(0);
        arr.forEach(i => {
        const idx = Number(i.bulan) - 1;
        if (idx >= 0 && idx < 12) result[idx] = Number(i.total);
        });
        return result;
    };
    const dataNow  = mapTo12(now);
    const dataPrev = mapTo12(prev);

    const isBar = kejadianChartMode === "bar";

    chartKejadian = new Chart(cKejadian, {
      type: kejadianChartMode,
      data: {
        labels,
        datasets: [
          {
            label: "Jumlah Kejadian (Tahun Ini)",
            data: dataNow,
            backgroundColor: isBar
              ? pengalihanColors.line2025
              : hexToRgba(pengalihanColors.line2025, 0.25),
            borderColor: pengalihanColors.line2025,
            borderWidth: 2,
            fill: !isBar,
            tension: 0.35
          },
          {
            label: "Jumlah Kejadian (Tahun Lalu)",
            data: dataPrev,
            backgroundColor: isBar
              ? pengalihanColors.line2024
              : hexToRgba(pengalihanColors.line2024, 0.25),
            borderColor: pengalihanColors.line2024,
            borderWidth: 2,
            fill: !isBar,
            tension: 0.35
          }
        ],
      },
      
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            datalabels: isBar ? topBarLabelsCfg : false
        },

        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, grid: { display: false } }
        }
      }
    });
  }
}

// ================================
// DROPDOWN TIPE CHART (GRAFIK 4)
// ================================
function initChartTypeDropdown() {
  const btn = document.getElementById("chartTypeButton");
  const menu = document.getElementById("chartTypeMenu");
  const label = document.getElementById("chartTypeLabel");
  if (!btn || !menu || !label) return;

  const items = menu.querySelectorAll(".chart-type-item");

  function setMode(type, rebuild) {
    kejadianChartMode = type;
    label.textContent = type === "line" ? "Line" : "Bar";
    items.forEach(it => it.classList.toggle("active", it.dataset.type === type));
    if (rebuild) initPengalihanCharts();
  }

  btn.addEventListener("click", (e) => {
    e.stopPropagation();
    menu.classList.toggle("show");
  });

  items.forEach(it => {
    it.addEventListener("click", (e) => {
      e.stopPropagation();
      const type = it.dataset.type || "bar";
      setMode(type, true);
      menu.classList.remove("show");
    });
  });

  window.addEventListener("click", () => menu.classList.remove("show"));
  setMode(kejadianChartMode, false);
}

// ================================
// MODAL WARNA (SIMPEL)
// ================================
function initColorModal() {
  const modal = document.getElementById("colorModal");
  const btnOpen = document.getElementById("btnChangeColors");
  const btnCancel = document.getElementById("btnColorCancel");
  const btnSave = document.getElementById("btnColorSave");

  const inpAlasan = document.getElementById("colorAlasan");
  const inpStasiun = document.getElementById("colorStasiun");
  const inpNomor = document.getElementById("colorNomor");
  const inpLine2024 = document.getElementById("colorLine2024");
  const inpLine2025 = document.getElementById("colorLine2025");

  if (!modal || !btnOpen) return;

  function fillInputs() {
    if (inpAlasan) inpAlasan.value = pengalihanColors.alasan;
    if (inpStasiun) inpStasiun.value = pengalihanColors.stasiun;
    if (inpNomor) inpNomor.value = pengalihanColors.nomor;
    if (inpLine2024) inpLine2024.value = pengalihanColors.line2024;
    if (inpLine2025) inpLine2025.value = pengalihanColors.line2025;
  }

  btnOpen.addEventListener("click", () => {
    fillInputs();
    modal.classList.add("show");
  });

  btnCancel?.addEventListener("click", () => modal.classList.remove("show"));

  btnSave?.addEventListener("click", () => {
    if (inpAlasan) pengalihanColors.alasan = inpAlasan.value;
    if (inpStasiun) pengalihanColors.stasiun = inpStasiun.value;
    if (inpNomor) pengalihanColors.nomor = inpNomor.value;
    if (inpLine2024) pengalihanColors.line2024 = inpLine2024.value;
    if (inpLine2025) pengalihanColors.line2025 = inpLine2025.value;

    localStorage.setItem(PENGALIHAN_COLOR_KEY, JSON.stringify(pengalihanColors));
    initPengalihanCharts();
    modal.classList.remove("show");
  });
}

// ================================
// RESIZE CARD (BALIK KE LAMA + CLAMP BIAR GA NABRAK SIDEBAR)
// ================================
function initResizeCards() {
  const cards = document.querySelectorAll(".pengalihan-card.resizable");
  const content = document.querySelector(".content-wrapper");

  cards.forEach((card) => {
    const handle = card.querySelector(".resize-handle");
    if (!handle) return;

    let startX, startY, startW, startH;

    handle.addEventListener("mousedown", (e) => {
      e.preventDefault();
      e.stopPropagation();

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

        // === CLAMP MAX WIDTH: jangan sampai masuk sidebar ===
        if (content) {
          const contentRect = content.getBoundingClientRect();
          const cardRectNow = card.getBoundingClientRect();

          // posisi kiri card di dalam content
          const leftInside = cardRectNow.left - contentRect.left;

          // kasih safety biar ga mepet tepi kanan
          const safety = 24;

          const maxW = Math.max(260, contentRect.width - leftInside - safety);
          if (newW > maxW) newW = maxW;
        }

        // cara lama: lepas dari flex default
        card.style.flex = "0 0 auto";
        card.style.maxWidth = "none";
        card.style.width = newW + "px";
        card.style.height = newH + "px";

        // resize chart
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
