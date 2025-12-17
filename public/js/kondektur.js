// =======================================================
// KONDEKTUR DASHBOARD – FINAL (REWRITE)
// (BAR: ADA JUDUL SUMBU X/Y + ANGKA DI TENGAH BAR)
// =======================================================

// Register datalabels
if (window.Chart && window.ChartDataLabels) {
  Chart.register(ChartDataLabels);
}

// ================== DATA DUMMY ==================
let kondekturData = [];
let apiData = null;

// ================== FILTER STATE ==================
const activeFilters = { statusTT:null, seri:null, daop:null, kategori:null, statusRespon:null };

const filterConfig = {
  statusTT:     { field:"statusTT",     chipId:"chipStatusTT",     dropdownId:"dropdownStatusTT",     title:"Status TT Dalyan" },
  seri:         { field:"seri",         chipId:"chipSeri",         dropdownId:"dropdownSeri",         title:"No. Seri Sarana" },
  daop:         { field:"daop",         chipId:"chipDaop",         dropdownId:"dropdownDaop",         title:"Daop/Divre" },
  kategori:     { field:"kategori",     chipId:"chipKategori",     dropdownId:"dropdownKategori",     title:"Kategori" },
  statusRespon: { field:"statusRespon", chipId:"chipStatusRespon", dropdownId:"dropdownStatusRespon", title:"Status Respon IT" }
};

let currentOpenDropdown = null;

// ================== TABEL ==================
function rowPassesFilter(row) {
  if (activeFilters.statusTT && row.statusTT !== activeFilters.statusTT) return false;
  if (activeFilters.seri && row.seri !== activeFilters.seri) return false;
  if (activeFilters.daop && row.daop !== activeFilters.daop) return false;
  if (activeFilters.kategori && row.kategori !== activeFilters.kategori) return false;
  if (activeFilters.statusRespon && row.statusRespon !== activeFilters.statusRespon) return false;
  return true;
}

function renderKondekturTable() {
  const tbody = document.querySelector(".kondektur-table tbody");
  if (!tbody) return;
  tbody.innerHTML = "";

  const filtered = kondekturData.filter(rowPassesFilter);

  filtered.forEach(r => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${r.tanggal}</td>
      <td>${r.tiket}</td>
      <td>${r.kategori}</td>
      <td>${r.status}</td>
      <td>${r.statusTT}</td>
      <td>${r.seri}</td>
    `;
    tbody.appendChild(tr);
  });

  updateChipLabels();
}

// ================== FILTER CHIP ==================
function setupFilterChips() {
  Object.keys(filterConfig).forEach(key => {
    const cfg = filterConfig[key];
    const chip = document.getElementById(cfg.chipId);
    const dropdown = document.getElementById(cfg.dropdownId);
    if (!chip || !dropdown) return;

    const clearBtn = chip.querySelector(".chip-clear");
    if (clearBtn) {
      clearBtn.addEventListener("click", e => {
        e.stopPropagation();
        activeFilters[key] = null;
        renderKondekturTable();
        closeAllChipDropdowns();
      });
    }

    chip.addEventListener("click", e => {
      e.stopPropagation();
      toggleChipDropdown(key);
    });

    dropdown.addEventListener("click", e => e.stopPropagation());
  });

  window.addEventListener("click", closeAllChipDropdowns);
}

function closeAllChipDropdowns() {
  Object.keys(filterConfig).forEach(key => {
    const dropdown = document.getElementById(filterConfig[key].dropdownId);
    if (dropdown) dropdown.classList.remove("show");
  });
  currentOpenDropdown = null;
}

function toggleChipDropdown(typeKey) {
  const cfg = filterConfig[typeKey];
  if (!cfg) return;

  const dropdown = document.getElementById(cfg.dropdownId);
  if (!dropdown) return;

  if (currentOpenDropdown === typeKey && dropdown.classList.contains("show")) {
    dropdown.classList.remove("show");
    currentOpenDropdown = null;
    return;
  }

  closeAllChipDropdowns();
  currentOpenDropdown = typeKey;

  buildChipDropdownContent(typeKey);
  dropdown.classList.add("show");
}

function buildChipDropdownContent(typeKey) {
  const cfg = filterConfig[typeKey];
  if (!cfg) return;

  const dropdown = document.getElementById(cfg.dropdownId);
  if (!dropdown) return;

  const field = cfg.field;
  const values = [...new Set(kondekturData.map(r => r[field]))]
    .filter(Boolean)
    .sort((a, b) => a.localeCompare(b, "id", { sensitivity: "base" }));

  dropdown.innerHTML = `
    <div class="chip-dropdown-title">Pilih ${cfg.title}</div>
    <input type="text" class="chip-search-input" placeholder="Cari ${cfg.title.toLowerCase()}">
    <div class="chip-dropdown-option chip-dropdown-option-all" data-value="">
      Semua ${cfg.title.toLowerCase()}
    </div>
    ${values.map(v => `<div class="chip-dropdown-option" data-value="${v}">${v}</div>`).join("")}
  `;

  const searchInput = dropdown.querySelector(".chip-search-input");
  const options = Array.from(dropdown.querySelectorAll(".chip-dropdown-option"))
    .filter(el => !el.classList.contains("chip-dropdown-option-all"));

  if (searchInput) {
    searchInput.addEventListener("input", function () {
      const q = this.value.toLowerCase();
      options.forEach(opt => {
        opt.style.display = opt.textContent.toLowerCase().includes(q) ? "block" : "none";
      });
    });
  }

  const allOpt = dropdown.querySelector(".chip-dropdown-option-all");
  if (allOpt) {
    allOpt.addEventListener("click", () => {
      activeFilters[typeKey] = null;
      renderKondekturTable();
      closeAllChipDropdowns();
    });
  }

  dropdown.querySelectorAll(".chip-dropdown-option").forEach(opt => {
    if (opt.classList.contains("chip-dropdown-option-all")) return;
    opt.addEventListener("click", function () {
      activeFilters[typeKey] = this.getAttribute("data-value") || null;
      renderKondekturTable();
      closeAllChipDropdowns();
    });
  });
}

function updateChipLabels() {
  Object.keys(filterConfig).forEach(key => {
    const cfg = filterConfig[key];
    const chip = document.getElementById(cfg.chipId);
    if (!chip) return;

    const textEl = chip.querySelector(".chip-text");
    const val = activeFilters[key];
    if (textEl) {
      const def = textEl.dataset.default || cfg.title;
      textEl.textContent = val ? `${def}: ${val}` : def;
    }
    chip.classList.toggle("chip-active", !!val);
  });
}

function updateSummaryCards(s) {
  if (!s) return;

  // UTAMA
  q("cardTotalTiket") && (q("cardTotalTiket").innerText = s.no_tiket ?? 0);
  q("cardCloseTT")    && (q("cardCloseTT").innerText    = s.close_tt ?? 0);
  q("cardOpenTT")     && (q("cardOpenTT").innerText     = s.open_tt ?? 0);

  // RESPON
  q("cardTungguRespon") && (q("cardTungguRespon").innerText = s.tunggu_respon_tt ?? 0);
  q("cardJumlahRespon") && (q("cardJumlahRespon").innerText = s.jml_respon_tt ?? 0);

  // STATUS
  q("cardAssign")   && (q("cardAssign").innerText   = s.assign ?? 0);
  q("cardPending")  && (q("cardPending").innerText  = s.pending ?? 0);
  q("cardProgress") && (q("cardProgress").innerText = s.progress ?? 0);

  // DALYAN
  q("cardTungguUpdate") && (q("cardTungguUpdate").innerText = s.tunggu_update ?? 0);
  q("cardClosedDalyan") && (q("cardClosedDalyan").innerText = s.closed_dalyan ?? 0);
}




// ================== COLOR THEME (PER-ELEMEN GRAFIK) ==================
const KONDEKTUR_COLOR_KEY = "kondekturChartColors";

let kColors = {
  closeVsOpen_close: "#3498DB",
  closeVsOpen_open:  "#E74C3C",

  status_progres:    "#F4A023",
  status_unresponed: "#C77D34",
  status_pending:    "#E74C3C",
  status_assign:     "#2ECC71",
  status_close:      "#3498DB",

  openTTBar: "#E74C3C",

  top_pids:       "#2ECC71",
  top_cctv:       "#C77D34",
  top_informasi:  "#E74C3C",
  top_komunikasi: "#F4A023",
  top_sinyal:     "#3498DB",

  trend_progres:    "#F4A023",
  trend_unresponed: "#C77D34",
  trend_pending:    "#E74C3C",
  trend_assign:     "#2ECC71",
  trend_close:      "#3498DB"
};

(function loadKondekturColors(){
  try{
    const saved = localStorage.getItem(KONDEKTUR_COLOR_KEY);
    if (saved) kColors = { ...kColors, ...JSON.parse(saved) };
  }catch(e){
    console.warn("Failed load Kondektur colors", e);
  }
})();

function q(id){ return document.getElementById(id); }

// ================== HELPERS (BAR) ==================
function axisTitle(text){
  return { display:true, text, font:{ size:12, weight:"600" } };
}
function dlCenterInside(){
  return {
    anchor:"center",
    align:"center",
    offset:0,
    color:"#fff",
    font:{ size:11, weight:"bold" },
    clamp:true,
    clip:false,
    formatter:(v)=> v
  };
}

// ================== CHART INSTANCES ==================
let chartCloseOpen = null;
let chartStatusDistrib = null;
let chartOpenDaop = null;
let chartTopProblem = null;
let chartTrend = null;

// ================== CHARTS ==================
function createChartCloseOpen(){
  const ctx = q("chartCloseOpen");
  if (!ctx) return;
  chartCloseOpen = new Chart(ctx, {
    type: "pie",
    data: {
      labels: [],
      datasets: [{
        data: [],
        backgroundColor: [
          kColors.closeVsOpen_close,
          kColors.closeVsOpen_open
        ]
      }]
    },
    options: { responsive:true, maintainAspectRatio:false }
  });
}


function createChartStatusDistrib(){
  const ctx = q("chartStatusDistrib");
  if (!ctx) return;
  chartStatusDistrib = new Chart(ctx, {
    type: "pie",
    data: {
      labels: [],
      datasets: [{
        data: [],
        backgroundColor: [
          kColors.status_progres,
          kColors.status_unresponed,
          kColors.status_pending,
          kColors.status_assign,
          kColors.status_close
        ]
      }]
    },
    options: { responsive:true, maintainAspectRatio:false }
  });
}

// ✅ BAR 1: Open TT per Daop (vertical) — ada judul sumbu X/Y + angka tengah
function createOpenTTChart(){
  const ctx = q("chartOpenDaop");
  if (!ctx) return;
  chartOpenDaop = new Chart(ctx, {
    type: "bar",
    data: { labels: [], datasets: [{ data: [], backgroundColor: kColors.openTTBar }]},
    options: { responsive:true, maintainAspectRatio:false }
  });
}

// ✅ BAR 2: Top Problem (vertical) — judul sumbu beda + angka tengah
function createTopProblemChart(){
  const ctx = q("chartTopProblem");
  if (!ctx) return;

  chartTopProblem = new Chart(ctx, {
    type: "bar",
    data: {
      labels: [],
      datasets: [{
        data: [],
        backgroundColor: [
          kColors.top_pids,
          kColors.top_cctv,
          kColors.top_informasi,
          kColors.top_komunikasi,
          kColors.top_sinyal
        ]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        x: {
          ticks: {
            callback: function(value) {
              const label = this.getLabelForValue(value);
              if (!label) return "";

              // ambil 2 kata terakhir
              const words = label.split(/[\s\/]+/); // pisah spasi & /
              return words.slice(-2).join(" ");
            }
          }
        }
      }
    }
  });
}

function createTrendChart(){
  const ctx = q("chartTrend");
  if (!ctx) return;

  chartTrend = new Chart(ctx, {
    type: "line",
    data: {
      labels: [],
      datasets: [
        { label:"progress",    data:[], borderColor:kColors.trend_progres,    backgroundColor:kColors.trend_progres+"33", fill:true },
        { label:"unresponded", data:[], borderColor:kColors.trend_unresponed, backgroundColor:kColors.trend_unresponed+"33", fill:true },
        { label:"pending",     data:[], borderColor:kColors.trend_pending,    backgroundColor:kColors.trend_pending+"33", fill:true },
        { label:"assign",      data:[], borderColor:kColors.trend_assign,     backgroundColor:kColors.trend_assign+"33", fill:true },
        { label:"close",       data:[], borderColor:kColors.trend_close,      backgroundColor:kColors.trend_close+"33", fill:true }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });
}

function updateChartsFromApi(data){
  updateChartCloseOpen(data.pie_close_open);
  updateChartStatusDistrib(data.status_detail);
  updateOpenDaopChart(data.open_per_daop);
  updateTopProblemChart(data.kategori_gangguan);
  updateTrendChart(data.trend);
}


// ================== CHARTS ==================
function updateChartCloseOpen(d){
  chartCloseOpen.data.labels = ["Close","Open"];
  chartCloseOpen.data.datasets[0].data = [
    d.close ?? 0,
    d.open ?? 0
  ];
  chartCloseOpen.update();
}
function updateChartStatusDistrib(d){
  chartStatusDistrib.data.labels =
    ["Progress","Unresponded","Pending","Assign","Close"];
  chartStatusDistrib.data.datasets[0].data = [
    d.progress ?? 0,
    d.unresponded ?? 0,
    d.pending ?? 0,
    d.assign ?? 0,
    d.close ?? 0
  ];
  chartStatusDistrib.update();
}


// ✅ BAR 1: Open TT per Daop (vertical) — ada judul sumbu X/Y + angka tengah
function updateOpenDaopChart(rows){
  chartOpenDaop.data.labels = rows.map(r => r.daop_divre ?? "-");
  chartOpenDaop.data.datasets[0].data = rows.map(r => r.total);
  chartOpenDaop.update();
}

// ✅ BAR 2: Top Problem (vertical) — judul sumbu beda + angka tengah
function updateTopProblemChart(rows){
  // ambil TOP 10 berdasarkan total terbesar
  const top10 = [...rows]
    .sort((a, b) => (b.total ?? 0) - (a.total ?? 0))
    .slice(0, 10);

  chartTopProblem.data.labels = top10.map(r => r.kategori ?? "-");
  chartTopProblem.data.datasets[0].data = top10.map(r => r.total ?? 0);
  chartTopProblem.update();
}


function updateTrendChart(rows){
  chartTrend.data.labels = rows.map(r => r.bulan);
  chartTrend.data.datasets[0].data = rows.map(r => r.progress);
  chartTrend.data.datasets[1].data = rows.map(r => r.unresponded);
  chartTrend.data.datasets[2].data = rows.map(r => r.pending);
  chartTrend.data.datasets[3].data = rows.map(r => r.assign);
  chartTrend.data.datasets[4].data = rows.map(r => r.close);
  chartTrend.update();
}

// ================== MODAL FILTER / SYNC / COLOR ==================
function openFilterModal(){ const m = q("filterModal"); if (m) m.classList.add("show"); }
function closeFilterModal(){ const m = q("filterModal"); if (m) m.classList.remove("show"); }
function applyFilterData(){ closeFilterModal(); alert("Filter date diterapkan (dummy)."); }

function openSyncModal(){
  const modal = q("syncModal"), loading = q("syncLoading"), done = q("syncDone");
  if (!modal || !loading || !done) return;
  loading.style.display = "flex";
  done.style.display    = "none";
  modal.classList.add("show");
  setTimeout(()=>{ loading.style.display="none"; done.style.display="block"; }, 1500);
}
function closeSyncModal(){ const modal = q("syncModal"); if (modal) modal.classList.remove("show"); }

// --------- COLOR MODAL ----------
function openColorModal(){
  const m = q("colorModal");
  if (!m) return;

  if (q("colorCloseVsOpenClose")) q("colorCloseVsOpenClose").value = kColors.closeVsOpen_close;
  if (q("colorCloseVsOpenOpen"))  q("colorCloseVsOpenOpen").value  = kColors.closeVsOpen_open;

  if (q("colorStatusProgres"))    q("colorStatusProgres").value    = kColors.status_progres;
  if (q("colorStatusUnresponed")) q("colorStatusUnresponed").value = kColors.status_unresponed;
  if (q("colorStatusPending"))    q("colorStatusPending").value    = kColors.status_pending;
  if (q("colorStatusAssign"))     q("colorStatusAssign").value     = kColors.status_assign;
  if (q("colorStatusClose"))      q("colorStatusClose").value      = kColors.status_close;

  if (q("colorOpenTTBar")) q("colorOpenTTBar").value = kColors.openTTBar;

  if (q("colorTopPids"))        q("colorTopPids").value        = kColors.top_pids;
  if (q("colorTopCctv"))        q("colorTopCctv").value        = kColors.top_cctv;
  if (q("colorTopInformasi"))   q("colorTopInformasi").value   = kColors.top_informasi;
  if (q("colorTopKomunikasi"))  q("colorTopKomunikasi").value  = kColors.top_komunikasi;
  if (q("colorTopSinyal"))      q("colorTopSinyal").value      = kColors.top_sinyal;

  if (q("colorTrendProgres"))    q("colorTrendProgres").value    = kColors.trend_progres;
  if (q("colorTrendUnresponed")) q("colorTrendUnresponed").value = kColors.trend_unresponed;
  if (q("colorTrendPending"))    q("colorTrendPending").value    = kColors.trend_pending;
  if (q("colorTrendAssign"))     q("colorTrendAssign").value     = kColors.trend_assign;
  if (q("colorTrendClose"))      q("colorTrendClose").value      = kColors.trend_close;

  m.classList.add("show");
}

function closeColorModal(){ const m = q("colorModal"); if (m) m.classList.remove("show"); }

function saveColorSettings(){
  if (q("colorCloseVsOpenClose")) kColors.closeVsOpen_close = q("colorCloseVsOpenClose").value;
  if (q("colorCloseVsOpenOpen"))  kColors.closeVsOpen_open  = q("colorCloseVsOpenOpen").value;

  if (q("colorStatusProgres"))    kColors.status_progres    = q("colorStatusProgres").value;
  if (q("colorStatusUnresponed")) kColors.status_unresponed = q("colorStatusUnresponed").value;
  if (q("colorStatusPending"))    kColors.status_pending    = q("colorStatusPending").value;
  if (q("colorStatusAssign"))     kColors.status_assign     = q("colorStatusAssign").value;
  if (q("colorStatusClose"))      kColors.status_close      = q("colorStatusClose").value;

  if (q("colorOpenTTBar")) kColors.openTTBar = q("colorOpenTTBar").value;

  if (q("colorTopPids"))        kColors.top_pids       = q("colorTopPids").value;
  if (q("colorTopCctv"))        kColors.top_cctv       = q("colorTopCctv").value;
  if (q("colorTopInformasi"))   kColors.top_informasi  = q("colorTopInformasi").value;
  if (q("colorTopKomunikasi"))  kColors.top_komunikasi = q("colorTopKomunikasi").value;
  if (q("colorTopSinyal"))      kColors.top_sinyal     = q("colorTopSinyal").value;

  if (q("colorTrendProgres"))    kColors.trend_progres    = q("colorTrendProgres").value;
  if (q("colorTrendUnresponed")) kColors.trend_unresponed = q("colorTrendUnresponed").value;
  if (q("colorTrendPending"))    kColors.trend_pending    = q("colorTrendPending").value;
  if (q("colorTrendAssign"))     kColors.trend_assign     = q("colorTrendAssign").value;
  if (q("colorTrendClose"))      kColors.trend_close      = q("colorTrendClose").value;

  localStorage.setItem(KONDEKTUR_COLOR_KEY, JSON.stringify(kColors));

  if (chartCloseOpen){
    chartCloseOpen.data.datasets[0].backgroundColor = [kColors.closeVsOpen_close, kColors.closeVsOpen_open];
    chartCloseOpen.update();
  }
  if (chartStatusDistrib){
    chartStatusDistrib.data.datasets[0].backgroundColor = [
      kColors.status_progres, kColors.status_unresponed, kColors.status_pending, kColors.status_assign, kColors.status_close
    ];
    chartStatusDistrib.update();
  }
  if (chartOpenDaop){
    chartOpenDaop.data.datasets[0].backgroundColor = kColors.openTTBar;
    chartOpenDaop.update();
  }
  if (chartTopProblem){
    chartTopProblem.data.datasets[0].backgroundColor = [
      kColors.top_pids, kColors.top_cctv, kColors.top_informasi, kColors.top_komunikasi, kColors.top_sinyal
    ];
    chartTopProblem.update();
  }
  if (chartTrend){
    const ds = chartTrend.data.datasets;
    if (ds[0]) { ds[0].borderColor = kColors.trend_progres;    ds[0].backgroundColor = kColors.trend_progres + "33"; }
    if (ds[1]) { ds[1].borderColor = kColors.trend_unresponed; ds[1].backgroundColor = kColors.trend_unresponed + "33"; }
    if (ds[2]) { ds[2].borderColor = kColors.trend_pending;    ds[2].backgroundColor = kColors.trend_pending + "33"; }
    if (ds[3]) { ds[3].borderColor = kColors.trend_assign;     ds[3].backgroundColor = kColors.trend_assign + "33"; }
    if (ds[4]) { ds[4].borderColor = kColors.trend_close;      ds[4].backgroundColor = kColors.trend_close + "33"; }
    chartTrend.update();
  }

  closeColorModal();
}

// ================== SIDEBAR & PROFILE ==================
function openProfile(){ window.location.href = "/dashboard/profile"; }
function logoutUser(){
  localStorage.removeItem("userRole");
  window.location.href = "../login.html";
}
window.openProfile = openProfile;
window.logoutUser  = logoutUser;

window.openFilterModal   = openFilterModal;
window.closeFilterModal  = closeFilterModal;
window.applyFilterData   = applyFilterData;
window.openSyncModal     = openSyncModal;
window.closeSyncModal    = closeSyncModal;
window.openColorModal    = openColorModal;
window.closeColorModal   = closeColorModal;
window.saveColorSettings = saveColorSettings;

function openCategoryModal(){ const m = q("categoryModal"); if (m) m.classList.add("show"); }
function closeCategoryModal(){ const m = q("categoryModal"); if (m) m.classList.remove("show"); }
window.openCategoryModal  = openCategoryModal;
window.closeCategoryModal = closeCategoryModal;

// ================== RESIZE CARD ==================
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

        let newW = Math.max(MIN_W, startW + dx);
        let newH = Math.max(MIN_H, startH + dy);

        const parent = card.parentElement;
        if (parent){
          newW = Math.min(parent.clientWidth, newW);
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

// ================== INIT ==================
document.addEventListener("DOMContentLoaded", () => {
  // Sidebar collapse
  
   createChartCloseOpen();
  createChartStatusDistrib();
  createOpenTTChart();
  createTopProblemChart();
  createTrendChart();

  fetch("/dashboard/kondektur/data")
    .then(res => res.json())
    .then(data => {
      apiData = data;

      kondekturData = data.table.map(r => ({
        tanggal: r.tanggal_kasus,
        tiket: r.ticket,
        kategori: r.kategori,
        status: r.status,
        statusTT: r.status,
        seri: r.no_sarana,
        daop: r.daop_divre ?? "-",
        statusRespon: r.direspon === "Ya" ? "Respon" : "Belum Respon"
      }));

      renderKondekturTable();
      updateChartsFromApi(data);
      renderRecoveryCategoryList();
      renderRecoveryTables();
      updateSummaryCards(data.summary);
     

    })
    .catch(err => console.error("KONDEKTUR API ERROR", err));

  const sidebar   = q("sidebar");
  const toggleBtn = q("toggleBtn");
  const toggleIcon= q("toggleIcon");

  if (toggleBtn && sidebar && toggleIcon){
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("collapsed");
      toggleIcon.classList.toggle("fa-arrow-right");
      toggleIcon.classList.toggle("fa-arrow-left");
    });
  }

  // Sidebar kategori dropdown
  const sidebarCatToggle   = q("sidebarCategoryToggle");
  const sidebarCatDropdown = q("sidebarCategoryDropdown");
  if (sidebarCatToggle && sidebarCatDropdown){
    sidebarCatToggle.addEventListener("click", (e)=>{
      e.stopPropagation();
      sidebarCatDropdown.classList.toggle("show");
    });

    window.addEventListener("click", ()=> sidebarCatDropdown.classList.remove("show"));
    sidebarCatDropdown.addEventListener("click", (e)=> e.stopPropagation());
  }

  // Profile dropdown + load nama/foto
  const roleToggle = q("roleToggle");
  const roleMenu   = q("roleMenu");
  const navPhoto   = q("navPhoto");
  const roleName   = q("roleName");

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

  // Table & filter chip
  renderKondekturTable();
  setupFilterChips();



  // Resize
  initResizeCards();
});
