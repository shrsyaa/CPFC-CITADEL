// =======================================================
// KESEHATAN.JS — FINAL CLEAN VERSION
// - Chart.js
// - Table kanan dari API
// - Toggle Line / Bar
// - TANPA ubah template
// =======================================================

/* ================= GLOBAL ================= */
window.kesehatanCharts = {};
let trendChart = null;
let yearChart  = null;
let currentTrendType = "line";

const STORAGE_KEY = "kesehatanColorConfig";

/* ================= API ================= */
async function fetchKesehatanData() {
  const res = await fetch("/dashboard/kesehatan/data");
  if (!res.ok) throw new Error("Gagal load data kesehatan");
  return res.json();
}

/* ================= COLOR ================= */
const defaultColorConfig = {
  topLeft: "#4B7BEC",
  topMiddle: "#20BF6B",
  trendPrev: "#9DB2FF",
  trendCurr: "#3366FF",
  yearPrev: "#9DB2FF",
  yearCurr: "#3366FF"
};

function getStoredColors() {
  try {
    return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
  } catch {
    return {};
  }
}

/* ================= HELPER ================= */
function getCtx(id) {
  const el = document.getElementById(id);
  return el ? el.getContext("2d") : null;
}

function formatTanggal(tgl) {
  return new Date(tgl).toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "short",
    year: "numeric"
  });
}

/* ================= PLUGIN ANGKA BAR ================= */
const CenterValuePlugin = {
  id: "centerValue",
  afterDatasetsDraw(chart) {
    const ctx = chart.ctx;
    const isHorizontal = chart.options.indexAxis === "y";

    ctx.save();
    ctx.font = "bold 11px Poppins";
    ctx.textBaseline = "middle";

    chart.data.datasets.forEach((ds, i) => {
      const meta = chart.getDatasetMeta(i);
      if (!meta || meta.hidden) return;

      meta.data.forEach((el, idx) => {
        const v = ds.data[idx];
        if (v == null) return;

        let x = el.x;
        let y = el.y;
        let color = "#fff";

        if (isHorizontal) {
          const barLength = Math.abs(el.x - el.base);

          if (barLength < 40) {
            // 🔥 BAR PENDEK → KELUAR + HITAM
            x = el.x + 8;
            ctx.textAlign = "left";
            color = "#111";
          } else {
            // BAR PANJANG → DALAM + PUTIH
            x = el.x - 16;
            ctx.textAlign = "right";
          }
        } else {
          // vertical bar
          y = el.y - 8;
          ctx.textAlign = "center";
        }

        ctx.fillStyle = color;
        ctx.fillText(v, x, y);
      });
    });

    ctx.restore();
  }
};


if (window.Chart) Chart.register(CenterValuePlugin);

/* =====================================================
   TOP LEFT – TOP STASIUN
===================================================== */
async function renderTopLeft(api) {
  const ctx = getCtx("chartTopLeft");
  if (!ctx) return;

  const colors = { ...defaultColorConfig, ...getStoredColors() };

  const labels = api.top_stasiun.map(i => i.stasiun);
  const values = api.top_stasiun.map(i => Number(i.total));

  if (window.kesehatanCharts.topLeft)
    window.kesehatanCharts.topLeft.destroy();

  window.kesehatanCharts.topLeft = new Chart(ctx, {
    type: "bar",
    data: {
      labels,
      datasets: [{ data: values, backgroundColor: colors.topLeft }]
    },
    options: {
      indexAxis: "y",
      responsive: true,
      plugins: { legend: { display: false }, centerValue: {} },
      scales: {
        x: { beginAtZero: true, title: { display: true, text: "Jumlah Laporan" } }
      }
    }
  });
}

/* =====================================================
   TOP MIDDLE – TOP KA
===================================================== */
async function renderTopMiddle(api) {
  const ctx = getCtx("chartTopMiddle");
  if (!ctx) return;

  const colors = { ...defaultColorConfig, ...getStoredColors() };

  const labels = api.top_ka.map(i => i.kereta_api);
  const values = api.top_ka.map(i => Number(i.total));

  if (window.kesehatanCharts.topMiddle)
    window.kesehatanCharts.topMiddle.destroy();

  window.kesehatanCharts.topMiddle = new Chart(ctx, {
    type: "bar",
    data: {
      labels,
      datasets: [{ data: values, backgroundColor: colors.topMiddle }]
    },
    options: {
      indexAxis: "y",
      responsive: true,
      plugins: { legend: { display: false }, centerValue: {} },
      scales: {
        x: { beginAtZero: true, title: { display: true, text: "Jumlah Laporan" } }
      }
    }
  });
}

/* =====================================================
   TREND BULANAN – LINE / BAR
===================================================== */
function buildTrendChart(api, type = "line") {
  const ctx = getCtx("chartTrendKesehatan");
  if (!ctx) return;

  currentTrendType = type;

  const colors = { ...defaultColorConfig, ...getStoredColors() };

  const data2024 = Array(12).fill(0);
  const data2025 = Array(12).fill(0);

  api.bulanan.forEach(r => {
    const i = Number(r.bulan) - 1;
    if (r.tahun == 2024) data2024[i] = Number(r.total);
    if (r.tahun == 2025) data2025[i] = Number(r.total);
  });

  if (trendChart) trendChart.destroy();

  trendChart = new Chart(ctx, {
    type,
    data: {
      labels: ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"],
      datasets: type === "bar"
        ? [
            { label:"2024", data:data2024, backgroundColor:colors.trendPrev },
            { label:"2025", data:data2025, backgroundColor:colors.trendCurr }
          ]
        : [
            {
              label:"2024",
              data:data2024,
              borderColor:colors.trendPrev,
              backgroundColor:colors.trendPrev+"33",
              fill:true,
              tension:.3
            },
            {
              label:"2025",
              data:data2025,
              borderColor:colors.trendCurr,
              backgroundColor:colors.trendCurr+"33",
              fill:true,
              tension:.3
            }
          ]
    },
    options: {
      responsive:true,
      plugins:{
        legend:{ position:"bottom" },
        ...(type==="bar" ? { centerValue:{} } : {})
      },
      scales:{
        y:{ beginAtZero:true, title:{ display:true, text:"Jumlah Laporan" } }
      }
    }
  });
}

/* =====================================================
   TAHUNAN
===================================================== */
function buildYearChart(api) {
  const ctx = getCtx("chartYearKesehatan");
  if (!ctx) return;

  const colors = { ...defaultColorConfig, ...getStoredColors() };

  if (yearChart) yearChart.destroy();

  yearChart = new Chart(ctx, {
    type:"bar",
    data:{
      labels: api.tahunan.map(i => i.tahun),
      datasets:[{
        label:"Total Laporan",
        data: api.tahunan.map(i => Number(i.total)),
        backgroundColor:[colors.yearPrev, colors.yearCurr]
      }]
    },
    options:{
        responsive:true,
        plugins:{ 
            legend:{ display:false }, // ✅ HILANGKAN "Total Laporan"
            centerValue:{} 
        },
        scales:{
            y:{ beginAtZero:true, title:{ display:true, text:"Jumlah Laporan" } }
        }
    }
  });
}

/* =====================================================
   TABLE KANAN (INI YANG KAMU TANYA 🔥)
===================================================== */
function renderKesehatanTable(rows) {
  const tbody = document.querySelector(".khealth-table tbody");
  if (!tbody) return;

  tbody.innerHTML = "";

  rows.forEach(r => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${formatTanggal(r.tanggal_kasus)}</td>
      <td>${r.kereta_api ?? "-"}</td>
      <td>${r.stasiun ?? "-"}</td>
    `;
    tbody.appendChild(tr);
  });
}

/* =====================================================
   INIT (INI JAWABAN PERTANYAAN “INIT YANG MANA?”)
===================================================== */
document.addEventListener("DOMContentLoaded", async () => {
  const api = await fetchKesehatanData();

  renderTopLeft(api);
  renderTopMiddle(api);
  buildTrendChart(api, currentTrendType);
  buildYearChart(api);
  renderKesehatanTable(api.list);

  // toggle line / bar
  const toggle = document.getElementById("trendToggle");
  if (toggle) {
    toggle.querySelectorAll(".k-toggle-btn").forEach(btn => {
      btn.addEventListener("click", () => {
        toggle.querySelectorAll(".k-toggle-btn")
          .forEach(b => b.classList.remove("k-toggle-active"));
        btn.classList.add("k-toggle-active");

        buildTrendChart(api, btn.dataset.type);
      });
    });
  }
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

  // Sidebar kategori dropdown
  const sidebarCatToggle   = document.getElementById("sidebarCategoryToggle");
  const sidebarCatDropdown = document.getElementById("sidebarCategoryDropdown");
  if (sidebarCatToggle && sidebarCatDropdown){
    sidebarCatToggle.addEventListener("click", (e)=>{
      e.stopPropagation();
      sidebarCatDropdown.classList.toggle("show");
    });
    window.addEventListener("click", ()=> sidebarCatDropdown.classList.remove("show"));
    sidebarCatDropdown.addEventListener("click", (e)=> e.stopPropagation());
  }

  // Profile dropdown + load nama/foto
  const roleToggle = document.getElementById("roleToggle");
  const roleMenu   = document.getElementById("roleMenu");
  const navPhoto   = document.getElementById("navPhoto");
  const roleName   = document.getElementById("roleName");

  const savedPhoto = localStorage.getItem("profilePhoto");
  const savedName  = localStorage.getItem("profileName");
  if (savedPhoto && navPhoto) navPhoto.src = savedPhoto;
  if (savedName && roleName) roleName.textContent = savedName;

  if (roleToggle && roleMenu){
    roleToggle.addEventListener("click", (e)=>{
      e.stopPropagation();
      roleMenu.classList.toggle("show");
    });
    window.addEventListener("click", ()=> roleMenu.classList.remove("show"));
  }

  // modal close (us-modal-overlay)
  document.querySelectorAll(".us-btn-close").forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.close;
      if (target) {
        const el = document.getElementById(target);
        if (el) el.classList.remove("show");
      } else {
        btn.closest(".us-modal-overlay")?.classList.remove("show");
      }
    });
  });

  // cache sync modal element
  kSyncModalEl   = document.getElementById("kSyncModal");
  kSyncLoadingEl = document.getElementById("kSyncLoading");
  kSyncDoneEl    = document.getElementById("kSyncDone");

  // Tombol 4 action
  const btnFilter = document.getElementById("btnFilterData");
  const btnSync   = document.getElementById("btnSyncData");
  const btnColor  = document.getElementById("btnColorTheme");

  if (btnFilter) btnFilter.addEventListener("click", () => {
    document.getElementById("kFilterModal")?.classList.add("show");
  });

  if (btnSync) btnSync.addEventListener("click", () => {
    openSyncModal();
  });

  if (btnColor) btnColor.addEventListener("click", () => {
    // isi warna dari storage / default sebelum show
    const stored = getStoredColors();
    const config = { ...defaultColorConfig, ...stored };

    const map = {
      colorTopLeft:   "topLeft",
      colorTopMiddle: "topMiddle",
      colorTrendPrev: "trendPrev",
      colorTrendCurr: "trendCurr",
      colorYearPrev:  "yearPrev",
      colorYearCurr:  "yearCurr"
    };
    Object.keys(map).forEach(id => {
      const el = document.getElementById(id);
      if (el) el.value = config[map[id]];
    });

    document.getElementById("kColorModal")?.classList.add("show");
  });

  // Resize cards (✅ tetap sama)
  initResizeCards();

  // Charts
  makeTopLeftChart();
makeTopMiddleChart();
buildTrendChart(currentTrendType);
buildYearChart();


  // Toggle tipe chart trend (line / bar)
  setupTrendTypeToggle();

  // Expose helpers
  window.openProfile       = openProfile;
  window.logoutUser        = logoutUser;
  window.openCategoryModal = openCategoryModal;
  window.closeCategoryModal= closeCategoryModal;
});

// ============================================
//  SIDEBAR CATEGORY MODAL
// ============================================
function openCategoryModal(){
  const m = document.getElementById("categoryModal");
  if (m) m.classList.add("show");
}
function closeCategoryModal(){
  const m = document.getElementById("categoryModal");
  if (m) m.classList.remove("show");
}

// ============================================
//  PROFILE NAV
// ============================================
function openProfile(){ window.location.href = "/dashboard/profile"; }
function logoutUser(){
  localStorage.removeItem("userRole");
  window.location.href = "../login.html";
}

// ============================================
//  SYNC MODAL (DENGAN LOADING)
// ============================================
function openSyncModal(){
  if (!kSyncModalEl) return;
  if (kSyncLoadingEl) kSyncLoadingEl.style.display = "flex";
  if (kSyncDoneEl)    kSyncDoneEl.style.display    = "none";
  kSyncModalEl.classList.add("show");

  setTimeout(() => {
    if (kSyncLoadingEl) kSyncLoadingEl.style.display = "none";
    if (kSyncDoneEl)    kSyncDoneEl.style.display    = "block";
  }, 1500);
}


// ============================================
//  RESIZE CARD (✅ TIDAK DIUBAH)
// ============================================
function initResizeCards(){
  const MIN_W = 260;
  const MIN_H = 220;
  const cards = document.querySelectorAll(".k-resizable-card");

  cards.forEach(card => {
    const handle = card.querySelector(".k-resize-handle");
    if (!handle) return;

    let startX, startY, startW, startH;

    handle.addEventListener("mousedown", e => {
      e.preventDefault();
      e.stopPropagation();

      const rect = card.getBoundingClientRect();
      startX = e.clientX;
      startY = e.clientY;
      startW = rect.width;
      startH = rect.height;

      function onMove(ev){
        const dx = ev.clientX - startX;
        const dy = ev.clientY - startY;

        let newW = startW + dx;
        let newH = startH + dy;

        newW = Math.max(MIN_W, newW);
        newH = Math.max(MIN_H, newH);

        const parent = card.parentElement;
        if (parent){
          const maxW = parent.clientWidth;
          newW = Math.min(maxW, newW);
        }

        card.style.flex  = "0 0 " + newW + "px";
        card.style.width = newW + "px";
        card.style.height= newH + "px";

        const canvas = card.querySelector("canvas");
        if (canvas && window.Chart){
          const chart = Chart.getChart(canvas);
          if (chart) chart.resize();
        }
      }

      function onUp(){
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

// ============================================
//  MODAL WARNA – UPDATE SEMUA CHART
// ============================================
(function setupColorModal(){
  const inputTopLeft   = document.getElementById("colorTopLeft");
  const inputTopMiddle = document.getElementById("colorTopMiddle");
  const inputTrendPrev = document.getElementById("colorTrendPrev");
  const inputTrendCurr = document.getElementById("colorTrendCurr");
  const inputYearPrev  = document.getElementById("colorYearPrev");
  const inputYearCurr  = document.getElementById("colorYearCurr");
  const btnSave        = document.getElementById("kSaveColors");

  if (!btnSave) return;

  btnSave.addEventListener("click", () => {
    const newConfig = {
      topLeft:   (inputTopLeft   && inputTopLeft.value)   || defaultColorConfig.topLeft,
      topMiddle: (inputTopMiddle && inputTopMiddle.value) || defaultColorConfig.topMiddle,
      trendPrev: (inputTrendPrev && inputTrendPrev.value) || defaultColorConfig.trendPrev,
      trendCurr: (inputTrendCurr && inputTrendCurr.value) || defaultColorConfig.trendCurr,
      yearPrev:  (inputYearPrev  && inputYearPrev.value)  || defaultColorConfig.yearPrev,
      yearCurr:  (inputYearCurr  && inputYearCurr.value)  || defaultColorConfig.yearCurr
    };

    saveColors(newConfig);

    // update top-left & top-middle langsung
    const left = window.kesehatanCharts.topLeft;
    if (left && left.data.datasets[0]) {
      left.data.datasets[0].backgroundColor = newConfig.topLeft;
      left.update();
    }
    const mid = window.kesehatanCharts.topMiddle;
    if (mid && mid.data.datasets[0]) {
      mid.data.datasets[0].backgroundColor = newConfig.topMiddle;
      mid.update();
    }

    // rebuild trend & year supaya warna baru dipakai
    // buildTrendChart(currentTrendType);
    // buildYearChart();

    const modal = document.getElementById("kColorModal");
    if (modal) modal.classList.remove("show");
  });

  // kalau sudah ada config tersimpan sebelumnya, apply ke chart awal
  const stored = getStoredColors();
  if (stored && Object.keys(stored).length > 0) {
    buildTrendChart(currentTrendType);
    buildYearChart();
  }
})();

