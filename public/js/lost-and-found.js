// lost-and-found.js
// ================================
// LOST & FOUND DASHBOARD JS
// - angka di tengah bar (tanpa ChartDataLabels)
// - judul sumbu Y aja (X gak ada judul)
// - tetap support modal, resize, save warna
// ================================

/* =======================
   STATE GLOBAL WARNA
======================= */
const LF_COLOR_KEY = "lostFoundChartColors";

let lfColors = {
  temuan:      "#2D7FF9",
  kehilangan:  "#13B76B",
  kereta:      "#A55BFF",
  tertinggal:  "#F4C542",
  prevLine:    "#EB6A74",
  currLine:    "#C0392B"
};

(function loadColors(){
  try {
    const saved = localStorage.getItem(LF_COLOR_KEY);
    if (saved) lfColors = { ...lfColors, ...JSON.parse(saved) };
  } catch(e){ console.warn("Gagal load warna L&F", e); }
})();

/* =======================
   FALLBACK PLUGIN
   ANGKA DI TENGAH BAR
   (tanpa ChartDataLabels)
======================= */
const LFCenterValuePlugin = {
  id: "lfCenterValuePlugin",
  afterDatasetsDraw(chart, args, opts) {
    if (chart.config.type !== "bar") return;

    const indexAxis = chart?.options?.indexAxis || "x";
    const { ctx } = chart;

    ctx.save();
    ctx.font = "bold 11px Poppins, sans-serif";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";

    chart.data.datasets.forEach((ds, di) => {
      const meta = chart.getDatasetMeta(di);
      if (!meta || meta.hidden) return;

      meta.data.forEach((el, i) => {
        const v = ds.data?.[i];
        if (v === null || v === undefined) return;

        const p = el.getProps(["x", "y", "base"], true);
        let color = (opts && opts.color) || "#fff";

        if (indexAxis === "y") {
          // horizontal bar
          const len = Math.abs(p.x - p.base);
          let tx = (p.x + p.base) / 2;
          let ty = p.y;

          if (len < 26) { tx = p.x + 14; color = "#111"; }
          ctx.fillStyle = color;
          ctx.fillText(String(v), tx, ty);
        } else {
          // vertical bar
          const len = Math.abs(p.y - p.base);
          let tx = p.x;
          let ty = (p.y + p.base) / 2;

          if (len < 26) { ty = p.y - 12; color = "#111"; }
          ctx.fillStyle = color;
          ctx.fillText(String(v), tx, ty);
        }
      });
    });

    ctx.restore();
  }
};

if (window.Chart) Chart.register(LFCenterValuePlugin);

/* =======================
   CHART INSTANCES
======================= */
let lfChartTahunan = null;
let lfChartHarian  = null;
let lfChartKA      = null;
let lfChartBulanan = null;
let lfChartKAFound = null;

/* =======================
   MODAL CACHE
======================= */
let categoryModal, filterModal, syncModal, colorModal;

document.addEventListener("DOMContentLoaded", () => {
  // Sidebar collapse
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

    window.addEventListener("click", ()=>{
      sidebarCatDropdown.classList.remove("show");
    });

    sidebarCatDropdown.addEventListener("click", (e)=>{
      e.stopPropagation();
    });
  }

  // Profile dropdown + nama / foto
  const roleToggle = document.getElementById("roleToggle");
  const roleMenu   = document.getElementById("roleMenu");
  const navPhoto   = document.getElementById("navPhoto");
  const roleName   = document.getElementById("roleName");

  const savedPhoto = localStorage.getItem("profilePhoto");
  if(savedPhoto && navPhoto) navPhoto.src = savedPhoto;

  const savedName  = localStorage.getItem("profileName");
  if(savedName && roleName) roleName.textContent = savedName;

  if(roleToggle && roleMenu){
    roleToggle.addEventListener("click", e=>{
      e.stopPropagation();
      roleMenu.classList.toggle("show");
    });
    window.addEventListener("click", ()=> roleMenu.classList.remove("show"));
  }

  // cache modal element
  categoryModal = document.getElementById("categoryModal");
  filterModal   = document.getElementById("filterModal");
  syncModal     = document.getElementById("syncModal");
  colorModal    = document.getElementById("colorModal");

  initLostFoundCharts();
  initResizableCards();
  setupLfResizeObserver();
});

/* =======================
   HELPERS: AXIS TITLE
======================= */
function axisTitleY(text) {
  return {
    display: true,
    text,
    font: { size: 12, weight: "600" },
    padding: { top: 0, bottom: 6 }
  };
}

/* =======================
   BASE OPTIONS
   - X title OFF
   - Y title ON
======================= */
function baseScales(yTitleText = "Jumlah") {
  return {
    x: {
      ticks: { font: { size: 11 }, padding: 6 },
      grid: { display: false },
      title: { display: false } // ✅ X gak ada judul
    },
    y: {
      beginAtZero: true,
      ticks: { font: { size: 11 }, padding: 6 },
      grid: { color: "rgba(0,0,0,.05)" },
      title: axisTitleY(yTitleText) // ✅ Y ada judul
    }
  };
}

function barOpts(extra = {}, yTitleText = "Jumlah") {
  return {
    responsive: true,
    maintainAspectRatio: false,
    layout: { padding: { top: 10, right: 18, bottom: 18, left: 10 } },
    plugins: {
      legend: { position: "top", labels: { font: { size: 12 } } },
      tooltip: {
        callbacks: {
          label: (ctx) => (ctx.raw ?? 0).toLocaleString("id-ID")
        }
      },
      lfCenterValuePlugin: { color: "#fff" } // ✅ angka tengah
    },
    scales: baseScales(yTitleText),
    ...extra
  };
}

function lineOpts(extra = {}, yTitleText = "Jumlah") {
  return {
    responsive: true,
    maintainAspectRatio: false,
    layout: { padding: { top: 10, right: 20, bottom: 26, left: 10 } },
    plugins: {
      legend: { position: "top", labels: { font: { size: 12 } } },
      tooltip: {
        callbacks: {
          label: (ctx) => (ctx.raw ?? 0).toLocaleString("id-ID")
        }
      }
    },
    scales: baseScales(yTitleText),
    ...extra
  };
}
async function loadLostFoundData() {
  const res = await fetch("/dashboard/lost-and-found/data");
  if (!res.ok) throw new Error("Gagal load data Lost & Found");
  return res.json();
}

/* =======================
   INIT CHARTS
======================= */
  async function initLostFoundCharts(){
  if(!window.Chart) return;

  let api;
  try {
    api = await loadLostFoundData();
    console.log("LOST & FOUND API:", api);
  } catch (e) {
    console.error(e);
    return;
  }

  const tahunanCtx = document.getElementById("chartTahunan")?.getContext("2d");
  const harianCtx  = document.getElementById("chartHarian")?.getContext("2d");
  const kaCtx      = document.getElementById("chartKA")?.getContext("2d");
  const kaFoundCtx = document.getElementById("chartKAFound")?.getContext("2d");
  const bulananCtx = document.getElementById("chartBulanan")?.getContext("2d");


  // CHART 1 — Tahunan (stack/group)
  const tahunLabels = api.rekap_tahunan.map(i => String(i.tahun));

const dataTemuan     = api.rekap_tahunan.map(i => Number(i.temuan));
const dataKehilangan = api.rekap_tahunan.map(i => Number(i.kehilangan));
const dataKereta     = api.rekap_tahunan.map(i => Number(i.di_kereta));
const dataTertinggal = api.rekap_tahunan.map(i => Number(i.tertinggal));

  if(tahunanCtx){
    if(lfChartTahunan) lfChartTahunan.destroy();
    lfChartTahunan = new Chart(tahunanCtx, {
  type:"bar",
  data:{
    labels: tahunLabels,
    datasets:[
      { label:"Temuan barang", data: dataTemuan, backgroundColor: lfColors.temuan },
      { label:"Kehilangan barang", data: dataKehilangan, backgroundColor: lfColors.kehilangan },
      { label:"Penemuan barang di kereta", data: dataKereta, backgroundColor: lfColors.kereta },
      { label:"Barang tertinggal", data: dataTertinggal, backgroundColor: lfColors.tertinggal }
    ]
  },
  options: barOpts({}, "Jumlah Record")
});

  }

  // CHART 2 — Harian
  const harianLabels = api.trend_harian.map(i =>
  new Date(i.tanggal).toLocaleDateString("id-ID", { day:"numeric", month:"short" })
);
const harianData = api.trend_harian.map(i => Number(i.total));

  if(harianCtx){
    lfChartHarian = new Chart(harianCtx,{
  type:"bar",
  data:{
    labels: harianLabels,
    datasets:[{
      label:"Temuan",
      data: harianData,
      backgroundColor: lfColors.temuan
    }]
  },
  options: barOpts({}, "Jumlah Temuan")
});


  // CHART 3 — Top KA
  const kaLabels = api.top_ka.map(i => i.kereta_api);
const kaData   = api.top_ka.map(i => Number(i.total));

  if(kaCtx){
    if(lfChartKA) lfChartKA.destroy();
    llfChartKA = new Chart(kaCtx,{
  type:"bar",
  data:{
    labels: kaLabels,
    datasets:[{
      label:"Penemuan",
      data: kaData,
      backgroundColor: lfColors.temuan
    }]
  },
  options: barOpts({}, "Jumlah Temuan")
});

  }

  // CHART 4 — Penemuan Barang di Atas KA (single bar)
  if(kaFoundCtx){
    if(lfChartKAFound) lfChartKAFound.destroy();
    lfChartKAFound = new Chart(kaFoundCtx,{
  type:"bar",
  data:{
    labels:["Penemuan Barang Di Atas KA"],
    datasets:[{
      label:"Jumlah",
      data:[ Number(api.penemuan_di_ka) ],
      backgroundColor: lfColors.kereta,
      borderRadius: 6,
      maxBarThickness: 40
    }]
  },
  options: barOpts(
    { plugins:{ legend:{ display:false } } },
    "Jumlah"
  )
});

  }

  // CHART 5 — Bulanan (line)
  function normalizeMonthly(data){
  const arr = Array(12).fill(0);
  data.forEach(i => {
    const idx = Number(i.bulan) - 1;
    if (idx >= 0 && idx < 12) arr[idx] = Number(i.total);
  });
  return arr;
}
const bulananPrev = normalizeMonthly(api.trend_bulanan.previous);
const bulananCurr = normalizeMonthly(api.trend_bulanan.current);

  if(bulananCtx){
    if(lfChartBulanan) lfChartBulanan.destroy();
    lfChartBulanan = new Chart(bulananCtx,{
  type:"line",
  data:{
    labels:["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"],
    datasets:[
      {
        label:"Record Count (tahun sebelumnya)",
        data: bulananPrev,
        borderColor: lfColors.prevLine,
        backgroundColor: lfColors.prevLine,
        borderWidth:3,
        pointRadius:4,
        fill:false,
        tension:0.3
      },
      {
        label:"Record Count",
        data: bulananCurr,
        borderColor: lfColors.currLine,
        backgroundColor: lfColors.currLine,
        borderWidth:3,
        pointRadius:4,
        fill:false,
        tension:0.3
      }
    ]
  },
  options: lineOpts({}, "Record Count")
});

  }
}

/* =======================
   MODAL HANDLER
======================= */
window.openCategoryModal = function(){ if(categoryModal) categoryModal.classList.add("show"); };
window.closeCategoryModal = function(){ if(categoryModal) categoryModal.classList.remove("show"); };
window.applyCategorySelection = function(){ window.closeCategoryModal(); };

window.openFilterModal = function(){ if(filterModal) filterModal.classList.add("show"); };
window.closeFilterModal = function(){ if(filterModal) filterModal.classList.remove("show"); };
window.applyFilterData = function(){
  window.closeFilterModal();
  alert("Filter data diterapkan (dummy).");
};

window.openSyncModal = function(){
  if(!syncModal) return;
  const loading = document.getElementById("syncLoading");
  const done    = document.getElementById("syncDone");
  if(loading) loading.style.display = "flex";
  if(done)    done.style.display = "none";
  syncModal.classList.add("show");

  setTimeout(()=>{
    if(loading) loading.style.display = "none";
    if(done)    done.style.display = "block";
  },1500);
};
window.closeSyncModal = function(){ if(syncModal) syncModal.classList.remove("show"); };

window.openColorModal = function(){
  document.getElementById("colorTemuan").value     = lfColors.temuan;
  document.getElementById("colorKehilangan").value = lfColors.kehilangan;
  document.getElementById("colorKereta").value     = lfColors.kereta;
  document.getElementById("colorTertinggal").value = lfColors.tertinggal;
  document.getElementById("colorPrev").value       = lfColors.prevLine;
  document.getElementById("colorCurr").value       = lfColors.currLine;
  if(colorModal) colorModal.classList.add("show");
};
window.closeColorModal = function(){ if(colorModal) colorModal.classList.remove("show"); };

window.resetColorSettings = function(){
  document.getElementById("colorTemuan").value     = "#2D7FF9";
  document.getElementById("colorKehilangan").value = "#13B76B";
  document.getElementById("colorKereta").value     = "#A55BFF";
  document.getElementById("colorTertinggal").value = "#F4C542";
  document.getElementById("colorPrev").value       = "#EB6A74";
  document.getElementById("colorCurr").value       = "#C0392B";
};

window.saveColorSettings = function(){
  lfColors.temuan     = document.getElementById("colorTemuan").value;
  lfColors.kehilangan = document.getElementById("colorKehilangan").value;
  lfColors.kereta     = document.getElementById("colorKereta").value;
  lfColors.tertinggal = document.getElementById("colorTertinggal").value;
  lfColors.prevLine   = document.getElementById("colorPrev").value;
  lfColors.currLine   = document.getElementById("colorCurr").value;

  localStorage.setItem(LF_COLOR_KEY, JSON.stringify(lfColors));

  // Tahunan
  if (lfChartTahunan){
    lfChartTahunan.data.datasets[0].backgroundColor = lfColors.temuan;
    lfChartTahunan.data.datasets[1].backgroundColor = lfColors.kehilangan;
    lfChartTahunan.data.datasets[2].backgroundColor = lfColors.kereta;
    lfChartTahunan.data.datasets[3].backgroundColor = lfColors.tertinggal;
    lfChartTahunan.update();
  }

  // Harian
  if (lfChartHarian){
    lfChartHarian.data.datasets[0].backgroundColor = lfColors.temuan;
    lfChartHarian.update();
  }

  // Top KA
  if (lfChartKA){
    lfChartKA.data.datasets[0].backgroundColor = lfColors.temuan;
    lfChartKA.update();
  }

  // KA Found
  if (lfChartKAFound){
    lfChartKAFound.data.datasets[0].backgroundColor = lfColors.kereta;
    lfChartKAFound.update();
  }

  // Bulanan
  if (lfChartBulanan){
    lfChartBulanan.data.datasets[0].borderColor     = lfColors.prevLine;
    lfChartBulanan.data.datasets[0].backgroundColor = lfColors.prevLine;
    lfChartBulanan.data.datasets[1].borderColor     = lfColors.currLine;
    lfChartBulanan.data.datasets[1].backgroundColor = lfColors.currLine;
    lfChartBulanan.update();
  }

  window.closeColorModal();
};

/* =======================
   RESIZE CARD
======================= */
function initResizableCards(){
  const cards = document.querySelectorAll(".chart-card.resizable");
  cards.forEach(card => {
    const handle = card.querySelector(".resize-handle");
    if(!handle) return;

    let startX, startY, startW, startH;

    handle.addEventListener("mousedown", e => {
      e.preventDefault();
      const rect = card.getBoundingClientRect();
      startX = e.clientX;
      startY = e.clientY;
      startW = rect.width;
      startH = rect.height;

      function onMove(ev){
        let newW = startW + (ev.clientX - startX);
        let newH = startH + (ev.clientY - startY);

        if(newW < 260) newW = 260;
        if(newH < 240) newH = 240;

        card.style.flex  = "0 0 auto";
        card.style.width = newW + "px";
        card.style.height= newH + "px";

        const canvas = card.querySelector("canvas");
        if(canvas && window.Chart){
          const chart = Chart.getChart(canvas);
          if(chart) chart.resize();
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

/* =======================
   PATCH: jaga canvas ikut wrapper
   (biar gak "merosot")
======================= */
function fixLfCanvasSize() {
  document.querySelectorAll(".chart-card").forEach(card => {
    const canvas = card.querySelector("canvas");
    if (!canvas) return;

    // kalau canvas ada di .chart-fixed, ukur parent itu
    const fixed = canvas.closest(".chart-fixed");
    const box = fixed || canvas.parentElement;
    if (!box) return;

    canvas.style.width = box.clientWidth + "px";
    canvas.style.height = box.clientHeight + "px";

    if (window.Chart) {
      const ch = Chart.getChart(canvas);
      if (ch) ch.resize();
    }
  });
}

function setupLfResizeObserver() {
  if (!("ResizeObserver" in window)) {
    setTimeout(fixLfCanvasSize, 250);
    return;
  }
  const ro = new ResizeObserver(() => fixLfCanvasSize());
  document.querySelectorAll(".chart-card.resizable").forEach(card => ro.observe(card));
  setTimeout(fixLfCanvasSize, 250);
}

/* =======================
   PROFILE NAV
======================= */
window.openProfile = function(){ window.location.href = "/dashboard/profile"; };
window.logoutUser = function(){
  localStorage.removeItem("userRole");
  window.location.href = "../login.html";
};
  }
