// ===============================
// PIC KAI SERVICE DASHBOARD JS (FINAL - sesuai HTML)
// - Angka di tengah bar (fallback plugin + optional ChartDataLabels)
// - Sumbu Y title (tegak) dimatikan untuk chart tertentu biar gak nabrak
// ===============================

// Optional: kalau lo load ChartDataLabels di HTML, ini bakal kepake
if (window.Chart && window.ChartDataLabels) {
  Chart.register(ChartDataLabels);
}

let picApiData = null;

async function fetchPicData() {
  const res = await fetch("/dashboard/pic/data");
  if (!res.ok) throw new Error("Gagal load PIC data");
  picApiData = await res.json();
}

/**
 * FALLBACK: gambar angka di tengah bar tanpa ChartDataLabels
 * Jadi angka tetep muncul walau plugin datalabels gak ada / gak kebaca.
 */
const PicCenterValuePlugin = {
  id: "picCenterValuePlugin",
  afterDatasetsDraw(chart, args, opts) {
    if (chart.config.type !== "bar") return;

    const indexAxis = chart.options.indexAxis || "x";
    const { ctx } = chart;

    ctx.save();
    ctx.font = "bold 11px Poppins, sans-serif";
    ctx.textAlign = "center";
    ctx.textBaseline = "middle";

    chart.data.datasets.forEach((ds, di) => {
      const meta = chart.getDatasetMeta(di);
      if (!meta || meta.hidden) return;

      meta.data.forEach((el, i) => {
        const v = ds.data[i];
        if (v == null) return;

        const p = el.getProps(["x","y","base"], true);
        let color = opts?.color || "#fff";

        if (indexAxis === "y") {
          let tx = (p.x + p.base) / 2;
          if (Math.abs(p.x - p.base) < 26) {
            tx = p.x + 14;
            color = "#111";
          }
          ctx.fillStyle = color;
          ctx.fillText(v, tx, p.y);
        } else {
          let ty = (p.y + p.base) / 2;
          if (Math.abs(p.y - p.base) < 26) {
            ty = p.y - 12;
            color = "#111";
          }
          ctx.fillStyle = color;
          ctx.fillText(v, p.x, ty);
        }
      });
    });
    ctx.restore();
  }
};

if (window.Chart) Chart.register(PicCenterValuePlugin);

// ===============================
// COLORS
// ===============================
const PIC_COLOR_KEY = "picKaiChartColors";

let picColors = {
  daop: "#3498DB",
  kategori: "#2ECC71",
  namaKA: "#9B59B6",
  seriKereta: "#E67E22",
  ttNow: "#2980B9",
  ttPrev: "#8E44AD"
};

(function loadPicColors() {
  try {
    const saved = localStorage.getItem(PIC_COLOR_KEY);
    if (saved) picColors = { ...picColors, ...JSON.parse(saved) };
  } catch (e) {
    console.warn("Gagal load warna PIC:", e);
  }
})();


// ===============================
// CHART INSTANCES
// ===============================
let chartDaop = null;
let chartKategori = null;
let chartNamaKA = null;
let chartSeriKereta = null;
let chartBulanan = null;

function registerPicChart(canvas, chart) {
  canvas._picChartInstance = chart;
}

// ===============================
// HELPERS
// ===============================
function axisTitle(text, pad = 8) {
  return { display: true, text, font: { size: 12, weight: "600" }, padding: pad };
}
function barPlugins(color="#fff"){
  return {
    legend:{ display:false },
    datalabels:{
      display:true,
      anchor:"center",
      align:"center",
      color,
      font:{ size:11, weight:"bold" }
    },
    picCenterValuePlugin:{ color }
  };
}

function hScales(xTitle) {
  return {
    x: {
      beginAtZero: true,
      min: 50,
      max: 1500,              // ⬅️ FIXED 100
      ticks: {
        stepSize: 10,        // ⬅️ kelipatan 10
        precision: 0,
        callback: v => v
      },
      grid: { display: false },
      title: {
        display: true,
        text: xTitle
      }
    },
    y: {
      grid: { display: false },
      title: { display: false }
    }
  };
}





function vScales(xTitle,yTitle){
  return {
    x:{ title:{ display:true, text:xTitle }, grid:{ display:false }},
    y:{ beginAtZero:true, title:{ display:true, text:yTitle }}
  };
}

function dlCenterInsideBar(color = "#fff") {
  return {
    display: true,
    anchor: "center",
    align: "center",
    offset: 0,
    color,
    font: { size: 11, weight: "bold" },
    clamp: true,
    clip: false,
    formatter: (v) => v
  };
}

function barPluginsCenterLabel(labelColor = "#fff") {
  return {
    legend: { display: false },
    // kalau ChartDataLabels ada -> jalan
    datalabels: dlCenterInsideBar(labelColor),
    // fallback plugin -> selalu jalan
    picCenterValuePlugin: { color: labelColor }
  };
}

/**
 * Horizontal bar scales
 * yTitle OPTIONAL: kalau null -> judul Y OFF (biar gak ada teks tegak lurus)
 */
function baseHBarScales(xTitle, yTitle, xTickSize = 11, yTickSize = 11) {
  return {
    x: {
      beginAtZero: true,
      ticks: { font: { size: xTickSize }, padding: 6 },
      grid: { display: false },
      title: axisTitle(xTitle, 8)
    },
    y: {
      ticks: { font: { size: yTickSize }, padding: 8 },
      grid: { display: false },
      title: yTitle ? axisTitle(yTitle, 14) : { display: false }
    }
  };
}

function baseVBarScales(xTitle, yTitle, xTickSize = 11, yTickSize = 11) {
  return {
    x: {
      ticks: { font: { size: xTickSize }, padding: 6 },
      grid: { display: false },
      title: axisTitle(xTitle, 8)
    },
    y: {
      beginAtZero: true,
      ticks: { font: { size: yTickSize }, padding: 6 },
      grid: { color: "rgba(0,0,0,0.06)" },
      title: axisTitle(yTitle, 10)
    }
  };
}

// ===============================
// INIT
// ===============================
document.addEventListener("DOMContentLoaded", async () => {
  await fetchPicData();
  initPicCharts();
  initPicFilterChips();
  initPicResizeCards();
  initPicColorModal();

  // biar pas klik "Change chart colors" input warnanya auto sync
  const btnColor = document.getElementById("btnColorTheme");
  if (btnColor) {
    btnColor.addEventListener("click", () => {
      // modal dibuka oleh script di HTML, jadi kita sync setelah itu
      setTimeout(syncInputsFromColors, 0);
    });
  }
});

// ===============================
// CHARTS
// ===============================
function initPicCharts() {
  if (!window.Chart) return;

  // ----- TT per Daop / Divre (HORIZONTAL) -----
  new Chart(document.getElementById("picChartDaop"), {
    type:"bar",
    data:{
      labels: picApiData.daop.map(i=>i.daop),
      datasets:[{ data: picApiData.daop.map(i=>+i.total), backgroundColor: picColors.daop }]
    },
    options:{ indexAxis:"y", plugins:barPlugins(), scales:hScales("Jumlah TT") }
  });

  // ----- Kategori TT (HORIZONTAL) -----
  new Chart(document.getElementById("picChartKategori"), {
    type:"bar",
    data:{
      labels: picApiData.kategori.map(i => {
  const words = i.kategori.split(" ");
  return words.slice(-2).join(" ");
}),

      datasets:[{ data: picApiData.kategori.map(i=>+i.total), backgroundColor: picColors.kategori }]
    },
    options:{ indexAxis:"y", plugins:barPlugins(), scales:hScales("Jumlah TT") }
  });

  // ----- Nama KA (Top) (HORIZONTAL) -----
  new Chart(document.getElementById("picChartNamaKA"), {
    type:"bar",
    data:{
      labels: picApiData.nama_ka.map(i=>i.kereta_api),
      datasets:[{ data: picApiData.nama_ka.map(i=>+i.total), backgroundColor: picColors.namaKA }]
    },
    options:{ indexAxis:"y", plugins:barPlugins(), scales:hScales("Jumlah TT") }
  });

  // ----- Seri Kereta (Top) (HORIZONTAL) -----
  new Chart(document.getElementById("picChartSeriKereta"), {
    type:"bar",
    data:{
      labels: picApiData.seri_kereta.map(i=>i.stasiun),
      datasets:[{ data: picApiData.seri_kereta.map(i=>+i.total), backgroundColor: picColors.seriKereta }]
    },
    options:{ indexAxis:"y", plugins:barPlugins(), scales:hScales("Jumlah TT") }
  });

  // ----- TT Bulanan (VERTICAL) -----
  const nowYear = new Date().getFullYear();
  const prevYear = nowYear - 1;
  const now = Array(12).fill(0);
  const prev = Array(12).fill(0);

  picApiData.bulanan.forEach(r=>{
    const i = r.bulan - 1;
    if (r.tahun == nowYear) now[i] = +r.total;
    if (r.tahun == prevYear) prev[i] = +r.total;
  });

  new Chart(document.getElementById("picChartBulanan"), {
    type:"bar",
    data:{
      labels:["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"],
      datasets:[
        { label:String(nowYear), data:now, backgroundColor:picColors.ttNow },
        { label:String(prevYear), data:prev, backgroundColor:picColors.ttPrev }
      ]
    },
    options:{ plugins:barPlugins(), scales:vScales("Bulan","Jumlah TT") }
  });

  // legend warna bulanan (dot)
  const legendNow  = document.querySelector(".pic-legend-tt-now");
  const legendPrev = document.querySelector(".pic-legend-tt-prev");
  if (legendNow)  legendNow.style.backgroundColor  = picColors.ttNow;
  if (legendPrev) legendPrev.style.backgroundColor = picColors.ttPrev;
}

// ===============================
// FILTER CHIPS (sesuai HTML id chipKategoriData dll)
// ===============================
function initPicFilterChips() {
  const chipConfigs = [
    { key:"kategoriData", chipId:"chipKategoriData", dropdownId:"dropdownKategoriData", placeholder:"Cari kategori...", allLabel:"Semua kategori", values:["Delay","Kebersihan","Kenyamanan","Informasi","Fasilitas"] },
    { key:"namaKA",       chipId:"chipNamaKA",       dropdownId:"dropdownNamaKA",       placeholder:"Cari nama KA...",  allLabel:"Semua KA",      values:["KA 271 Argo","KA 176 Menoreh","KA 175 Menoreh","KA 78 Tawang Jaya"] },
    { key:"seriKereta",   chipId:"chipSeriKereta",   dropdownId:"dropdownSeriKereta",   placeholder:"Cari seri kereta...", allLabel:"Semua seri", values:["K146578","K318454","K306547","K134876","K181454"] },
    { key:"lokasi",       chipId:"chipLokasi",       dropdownId:"dropdownLokasi",       placeholder:"Cari lokasi...", allLabel:"Semua lokasi", values:["On Board","Stasiun","Lounge"] },
    { key:"daopDivre",    chipId:"chipDaopDivre",    dropdownId:"dropdownDaopDivre",    placeholder:"Cari DAOP / DIVRE...", allLabel:"Semua DAOP / DIVRE", values:["Daop 1","Daop 2","Daop 3","Daop 4","Daop 5","Daop 6","Daop 7","Daop 8","Daop 9","Divre II"] }
  ];

  const picActiveFilters = window.picActiveFilters || (window.picActiveFilters = {});
  let openDropdown = null;

  chipConfigs.forEach(cfg => {
    const chip     = document.getElementById(cfg.chipId);
    const dropdown = document.getElementById(cfg.dropdownId);
    if (!chip || !dropdown) return;

    const textEl  = chip.querySelector(".chip-text");
    const clearEl = chip.querySelector(".chip-clear");
    const defText = textEl?.dataset?.default || "";

    // isi dropdown
    dropdown.innerHTML = `
      <div class="chip-dropdown-title">Pilih ${defText}</div>
      <input type="text" class="chip-search-input" placeholder="${cfg.placeholder}">
      <div class="chip-dropdown-option chip-dropdown-option-all" data-value="">
        ${cfg.allLabel}
      </div>
      <div class="chip-options-container">
        ${cfg.values.map(v => `<div class="chip-dropdown-option" data-value="${v}">${v}</div>`).join("")}
      </div>
    `;

    // open/close dropdown
    chip.addEventListener("click", e => {
      e.stopPropagation();

      if (openDropdown && openDropdown.dropdown === dropdown) {
        dropdown.classList.remove("show");
        openDropdown = null;
        return;
      }

      if (openDropdown) openDropdown.dropdown.classList.remove("show");

      dropdown.classList.add("show");
      openDropdown = { dropdown };
    });

    // klik item dropdown
    dropdown.addEventListener("click", e => {
      e.stopPropagation();
      const opt = e.target.closest(".chip-dropdown-option");
      if (!opt) return;

      const value = opt.dataset.value || null;
      picActiveFilters[cfg.key] = value;

      if (textEl) {
        if (value) {
          textEl.textContent = `${defText}: ${value}`;
          chip.classList.add("chip-active");
        } else {
          textEl.textContent = defText;
          chip.classList.remove("chip-active");
        }
      }

      dropdown.classList.remove("show");
      openDropdown = null;

      // kalau nanti mau update chart berdasar filter, panggil di sini
      // updatePicDashboard();
    });

    // tombol X di chip
    if (clearEl) {
      clearEl.addEventListener("click", e => {
        e.stopPropagation();
        picActiveFilters[cfg.key] = null;
        if (textEl) textEl.textContent = defText;
        chip.classList.remove("chip-active");
        dropdown.classList.remove("show");
        openDropdown = null;
      });
    }

    // search
    const searchInput = dropdown.querySelector(".chip-search-input");
    const optionsBox  = dropdown.querySelector(".chip-options-container");
    if (searchInput && optionsBox) {
      searchInput.addEventListener("click", e => e.stopPropagation());
      searchInput.addEventListener("input", function () {
        const term = this.value.toLowerCase();
        optionsBox.querySelectorAll(".chip-dropdown-option").forEach(opt => {
          const txt = opt.textContent.toLowerCase();
          opt.style.display = txt.includes(term) ? "" : "none";
        });
      });
    }
  });

  window.addEventListener("click", () => {
    if (!openDropdown) return;
    openDropdown.dropdown.classList.remove("show");
    openDropdown = null;
  });
}

// ===============================
// RESIZE CARD (sesuai .pic-resizable-card)
// ===============================
function initPicResizeCards() {
  const MIN_W = 260;
  const MIN_H = 220;
  const cards = document.querySelectorAll(".pic-resizable-card");
  if (!cards.length) return;

  function getChartFromCard(card) {
    const canvas = card.querySelector("canvas");
    if (!canvas) return null;
    if (canvas._picChartInstance) return canvas._picChartInstance;
    try { return Chart.getChart(canvas); } catch { return null; }
  }

  cards.forEach(card => {
    const handle = card.querySelector(".pic-resize-handle");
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

      function onMove(ev) {
        const dx = ev.clientX - startX;
        const dy = ev.clientY - startY;

        let newW = Math.max(MIN_W, startW + dx);
        let newH = Math.max(MIN_H, startH + dy);

        const parent = card.parentElement;
        if (parent) newW = Math.min(parent.clientWidth, newW);

        card.style.flex = "0 0 " + newW + "px";
        card.style.width = newW + "px";
        card.style.height = newH + "px";

        const chart = getChartFromCard(card);
        if (chart) chart.resize();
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

// ===============================
// COLOR MODAL (sesuai id input di HTML)
// ===============================
function initPicColorModal() {
  const btnSave = document.getElementById("picSaveColors");
  if (!btnSave) return;

  // sync juga tiap kali modal kebuka (kalau dibuka dari script HTML)
  const modal = document.getElementById("picColorModal");
  if (modal) {
    // waktu class "show" ditambah, kita sync
    const obs = new MutationObserver(() => {
      if (modal.classList.contains("show")) syncInputsFromColors();
    });
    obs.observe(modal, { attributes: true, attributeFilter: ["class"] });
  }

  btnSave.addEventListener("click", () => {
    const cDaop = document.getElementById("colorDaop");
    const cKat  = document.getElementById("colorKategori");
    const cNama = document.getElementById("colorNamaKA");
    const cSeri = document.getElementById("colorSeriKereta");
    const cNow  = document.getElementById("colorTTNow");
    const cPrev = document.getElementById("colorTTPrev");

    if (cDaop) picColors.daop = cDaop.value;
    if (cKat)  picColors.kategori = cKat.value;
    if (cNama) picColors.namaKA = cNama.value;
    if (cSeri) picColors.seriKereta = cSeri.value;
    if (cNow)  picColors.ttNow = cNow.value;
    if (cPrev) picColors.ttPrev = cPrev.value;

    localStorage.setItem(PIC_COLOR_KEY, JSON.stringify(picColors));

    // update chart colors
    if (chartDaop)       { chartDaop.data.datasets[0].backgroundColor       = picColors.daop;       chartDaop.update(); }
    if (chartKategori)   { chartKategori.data.datasets[0].backgroundColor   = picColors.kategori;   chartKategori.update(); }
    if (chartNamaKA)     { chartNamaKA.data.datasets[0].backgroundColor     = picColors.namaKA;     chartNamaKA.update(); }
    if (chartSeriKereta) { chartSeriKereta.data.datasets[0].backgroundColor = picColors.seriKereta; chartSeriKereta.update(); }
    if (chartBulanan) {
      chartBulanan.data.datasets[0].backgroundColor = picColors.ttNow;
      chartBulanan.data.datasets[1].backgroundColor = picColors.ttPrev;
      chartBulanan.update();
    }

    // update legend dots
    const legendNow  = document.querySelector(".pic-legend-tt-now");
    const legendPrev = document.querySelector(".pic-legend-tt-prev");
    if (legendNow)  legendNow.style.backgroundColor  = picColors.ttNow;
    if (legendPrev) legendPrev.style.backgroundColor = picColors.ttPrev;

    // tutup modal
    const m = document.getElementById("picColorModal");
    if (m) m.classList.remove("show");
  });
}

function syncInputsFromColors() {
  const cDaop = document.getElementById("colorDaop");
  const cKat  = document.getElementById("colorKategori");
  const cNama = document.getElementById("colorNamaKA");
  const cSeri = document.getElementById("colorSeriKereta");
  const cNow  = document.getElementById("colorTTNow");
  const cPrev = document.getElementById("colorTTPrev");

  if (cDaop) cDaop.value = picColors.daop;
  if (cKat)  cKat.value  = picColors.kategori;
  if (cNama) cNama.value = picColors.namaKA;
  if (cSeri) cSeri.value = picColors.seriKereta;
  if (cNow)  cNow.value  = picColors.ttNow;
  if (cPrev) cPrev.value = picColors.ttPrev;
}
