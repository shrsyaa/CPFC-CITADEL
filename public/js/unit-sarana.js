// unit-sarana.js

// ===== REGISTER DATALABELS PLUGIN =====
if (window.Chart && window.ChartDataLabels) {
  Chart.register(ChartDataLabels);
}

// ===== WARNA CHART (LOCALSTORAGE) =====
const UNIT_SARANA_COLOR_KEY = "unitSaranaChartColors";

let usColors = {
  tungguPusdal:   "#3498DB",
  tungguDipo:     "#9B59B6",
  tungguVerif:    "#E67E22",
  openTT:         "#2ECC71",

  respYes:        "#2ECC71",
  respNo:         "#E74C3C",

  troubleOpen:    "#9B59B6",
  troubleClosed:  "#2ECC71",

  barKA:          "#3498DB",
  barKategori:    "#9B59B6",
  barDaop:        "#F1C40F"
};

(function loadUsColors(){
  try{
    const saved = localStorage.getItem(UNIT_SARANA_COLOR_KEY);
    if(saved){
      const parsed = JSON.parse(saved);
      usColors = { ...usColors, ...parsed };
    }
  }catch(e){
    console.warn("Failed load Unit Sarana colors", e);
  }
})();

// ===== DUMMY DATA TABEL =====
const troubleData = [
  { tgl:"20-Okt-2025", tiket:"123abc456qwerty", ka:"Gunungjati (118)", stasiun:"Solobalapan (SLO)", status:"Open",   respon:"Tidak", ringkasan:"Kondektur Mobile · Kursi" },
  { tgl:"20-Okt-2025", tiket:"123abc456qwerty", ka:"Gunungjati (118)", stasiun:"Solobalapan (SLO)", status:"Closed", respon:"Tidak", ringkasan:"Kondektur Mobile · Kursi" },
  { tgl:"20-Okt-2025", tiket:"123abc456qwerty", ka:"Gunungjati (118)", stasiun:"Solobalapan (SLO)", status:"Open",   respon:"Tidak", ringkasan:"Kondektur Mobile · Kursi" },
  { tgl:"20-Okt-2025", tiket:"123abc456qwerty", ka:"Gunungjati (118)", stasiun:"Solobalapan (SLO)", status:"Open",   respon:"Tidak", ringkasan:"Kondektur Mobile · Kursi" }
];

let currentPage = 1;
const rowsPerPage = 10;

// chart instances
let openChart,
    dipoChart,
    kategoriChart,
    kaChart,
    daopChart,
    statusResponChart,
    statusTroubleChart;

// ===== ON LOAD =====
document.addEventListener("DOMContentLoaded", () => {
  // SIDEBAR COLLAPSE
  const sidebar    = document.getElementById("sidebar");
  const toggleBtn  = document.getElementById("toggleBtn");
  const toggleIcon = document.getElementById("toggleIcon");

  if (toggleBtn && sidebar && toggleIcon){
    toggleBtn.addEventListener("click", () => {
      sidebar.classList.toggle("collapsed");
      toggleIcon.classList.toggle("fa-arrow-right");
      toggleIcon.classList.toggle("fa-arrow-left");
    });
  }

  async function loadUnitSaranaData(){
  try{
    const res = await fetch("/dashboard/unit-sarana/data");
    const api = await res.json();
    

    console.log("UNIT SARANA API:", api);

    /* ======================
       TABLE (replace dummy)
    ====================== */
    troubleData.length = 0;
    api.table.forEach(r=>{
      troubleData.push({
        tgl: r.tanggal_kasus ?? "-",
        tiket: r.ticket ?? "-",
        ka: r.kereta_api ?? "-",
        stasiun: r.stasiun ?? "-",
        status: r.status === "OPEN" ? "Open" : "Closed",
        respon: r.direspon ?? "-",
        ringkasan: r.deskripsi ?? "-"
      });
    });

    renderTroubleTable();
    renderPagination();

    /* ======================
       UPDATE CHART DATA
    ====================== */
    updateSummaryCards(api.summary);
    updateChartsFromAPI(api);

  }catch(e){
    console.error("FAILED LOAD UNIT SARANA", e);
  }
}


  // DROPDOWN PILIH KATEGORI DI SIDEBAR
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

  // PROFILE DROPDOWN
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

  // INIT
  // INIT
  loadUnitSaranaData(); // ✅ AMBIL DATA BACKEND
  initResizeCards();    // ✅ JANGAN DIHAPUS

});

// ===== PROFILE & AUTH =====
function openProfile(){ window.location.href = "/dashboard/profile"; }
function logoutUser(){
  localStorage.removeItem("userRole");
  window.location.href = "../login.html";
}
window.openProfile = openProfile;
window.logoutUser  = logoutUser;

function ringkasTeks(teks, maxLength = 120){
  if (!teks) return "-";

  // bersihkan enter & spasi berlebih
  let clean = teks
    .replace(/={3,}/g, " ")
    .replace(/\s+/g, " ")
    .trim();

  if (clean.length <= maxLength) return clean;

  return clean.slice(0, maxLength) + "...";
}

// ===== TABLE & PAGINATION =====
function renderTroubleTable(){
  const body = document.getElementById("usTableBody");
  if (!body) return;
  body.innerHTML = "";

  const start = (currentPage - 1) * rowsPerPage;
  const end   = start + rowsPerPage;

  const pageData = [];
  for(let i=start; i<end; i++){
    const r = troubleData[i % troubleData.length];
    pageData.push(r);
  }

  pageData.forEach(r=>{
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${r.tgl}</td>
      <td>${r.tiket}</td>
      <td>${r.ka}</td>
      <td>${r.stasiun}</td>
      <td class="${r.status === "Open" ? "status-open" : "status-closed"}">${r.status}</td>
      <td>${r.respon}</td>
      <td>${r.ringkasan}</td>
    `;
    body.appendChild(tr);
  });
}

function renderPagination(){
  const wrap = document.getElementById("usPagination");
  if (!wrap) return;
  wrap.innerHTML = "";

  const totalPages = 60; // dummy sesuai desain

  function addBtn(label, page, disabled=false, active=false){
    const btn = document.createElement("button");
    btn.textContent = label;
    btn.className = "page-btn";
    if (disabled) btn.classList.add("disabled");
    if (active)   btn.classList.add("active");
    if (!disabled){
      btn.addEventListener("click", ()=>{
        currentPage = page;
        renderTroubleTable();
        renderPagination();
      });
    }
    wrap.appendChild(btn);
  }

  addBtn("<", Math.max(1, currentPage-1), currentPage === 1);

  const maxShown = 6;

  if (totalPages <= maxShown){
    for (let p=1;p<=totalPages;p++){
      addBtn(p, p, false, p===currentPage);
    }
  } else {
    let start = Math.max(1, currentPage-2);
    let end   = Math.min(totalPages, start+maxShown-1);
    if (end - start < maxShown-1) start = Math.max(1, end-maxShown+1);

    if (start > 1){
      addBtn(1,1,false,currentPage===1);
      if (start > 2){
        const dots = document.createElement("span");
        dots.textContent = "...";
        dots.style.alignSelf = "center";
        wrap.appendChild(dots);
      }
    }

    for(let p=start;p<=end;p++){
      addBtn(p,p,false,p===currentPage);
    }

    if (end < totalPages){
      if (end < totalPages-1){
        const dots = document.createElement("span");
        dots.textContent = "...";
        dots.style.alignSelf = "center";
        wrap.appendChild(dots);
      }
      addBtn(totalPages,totalPages,false,currentPage===totalPages);
    }
  }

  addBtn(">", Math.min(totalPages, currentPage+1), currentPage === totalPages);
}

// =====================================================
// CHART HELPERS
// =====================================================
function dlCenterInsideBar(){
  // angka di tengah bar (horizontal/vertical)
  return {
    anchor: "center",
    align: "center",
    offset: 0,
    color: "#fff",
    font: { size: 11, weight: "bold" },
    clamp: true,
    clip: false,
    formatter: (v)=> v
  };
}

function makeAxisTitle(text){
  return { display: true, text, font: { size: 12, weight: "600" } };
}

function baseHBarOptions(tickSize=10, xTitle="", yTitle=""){
  return {
    indexAxis: "y",
    responsive: true,
    maintainAspectRatio: false,
    scales: {
      x: {
        grid: { display:false },
        ticks: { font: { size: tickSize } },
        title: xTitle ? makeAxisTitle(xTitle) : { display:false }
      },
      y: {
        grid: { display:false },
        ticks: { font: { size: tickSize } },
        title: yTitle ? makeAxisTitle(yTitle) : { display:false }
      }
    },
    plugins: {
      legend: { display:false },
      datalabels: dlCenterInsideBar()
    },
    layout: { padding: { top: 10, right: 14, bottom: 10, left: 10 } }
  };
}

function createHBarChart(ctx, labels, data, color, maxBarThickness=20, tickSize=10, xTitle="", yTitle=""){
  return new Chart(ctx, {
    type: "bar",
    data: {
      labels,
      datasets: [{
        label: "Jumlah TT",
        data,
        backgroundColor: color,
        borderRadius: 4,
        maxBarThickness
      }]
    },
    options: baseHBarOptions(tickSize, xTitle, yTitle)
  });
}

function createVBarChart(ctx, labels, data, color, maxBarThickness=26, tickSize=11, xTitle="", yTitle=""){
  return new Chart(ctx,{
    type:"bar",
    data:{
      labels,
      datasets:[{
        label:"Jumlah TT",
        data,
        backgroundColor: color,
        borderRadius: 4,
        maxBarThickness
      }]
    },
    options:{
      responsive:true,
      maintainAspectRatio:false,
      scales:{
        x:{
          grid:{display:false},
          ticks:{font:{size:tickSize}},
          title: xTitle ? makeAxisTitle(xTitle) : { display:false }
        },
        y:{
          grid:{display:false},
          ticks:{font:{size:tickSize}},
          title: yTitle ? makeAxisTitle(yTitle) : { display:false }
        }
      },
      plugins:{
        legend:{display:false},
        datalabels: dlCenterInsideBar()
      },
      layout:{ padding:{ top: 10, right: 12, bottom: 10, left: 10 } }
    }
  });
}

function createDoughnut(ctx, labels, data, colors){
  return new Chart(ctx,{
    type:"doughnut",
    data:{
      labels,
      datasets:[{
        data,
        backgroundColor: colors,
        borderWidth: 1
      }]
    },
    options:{
      cutout:"65%",
      responsive:true,
      maintainAspectRatio:false,
      plugins:{
        legend:{
          position:"bottom",
          labels:{ font:{ size:12 } }
        },
        datalabels:{
          color:"#fff",
          font:{ size:11, weight:"bold" },
          formatter:(v,ctx)=>{
            const arr = ctx.chart.data.datasets[0].data;
            const total = arr.reduce((a,b)=>a+b,0);
            const pct = total ? Math.round((v/total)*100) : 0;
            return pct + "%";
          }
        }
      }
    }
  });
}
// ==============================
// UPDATE CHART FROM BACKEND
// ==============================
function updateChartsFromAPI(api){

  // 1. OPEN – NO SARANA
  if (openChart) openChart.destroy();
  openChart = createHBarChart(
    document.getElementById("openChart").getContext("2d"),
    api.charts.no_sarana.map(i => i.no_sarana),
    api.charts.no_sarana.map(i => i.total),
    usColors.openTT,
    20, 10, "Jumlah TT", "Nomor Sarana"
  );

  // 2. DIPO / STASIUN
  if (dipoChart) dipoChart.destroy();
  dipoChart = createHBarChart(
    document.getElementById("dipoChart").getContext("2d"),
    api.charts.stasiun.map(i => i.stasiun),
    api.charts.stasiun.map(i => i.total),
    usColors.openTT,
    20, 10, "Jumlah TT", "Dipo / Stasiun Induk"
  );

  // 3. KATEGORI
  if (kategoriChart) kategoriChart.destroy();
  kategoriChart = createHBarChart(
    document.getElementById("kategoriChart").getContext("2d"),
    api.charts.kategori.map(i => i.kategori),
    api.charts.kategori.map(i => i.total),
    usColors.barKategori,
    24, 11, "Jumlah TT", "Kategori"
  );

  // 4. KA
  if (kaChart) kaChart.destroy();
  kaChart = createHBarChart(
    document.getElementById("kaChart").getContext("2d"),
    api.charts.ka.map(i => i.kereta_api),
    api.charts.ka.map(i => i.total),
    usColors.barKA,
    24, 11, "Jumlah TT", "Nama KA"
  );

  // 5. DAOP / DRIVE
  if (daopChart) daopChart.destroy();
  daopChart = createVBarChart(
    document.getElementById("daopChart").getContext("2d"),
    api.charts.daop.map(i => i.daop_drive),
    api.charts.daop.map(i => i.total),
    usColors.barDaop,
    26, 11, "DAOP / DRIVE", "Jumlah TT"
  );

  // 6. STATUS RESPON (DONUT)
  const yes = api.donut.respon.find(i => i.direspon === "Ya")?.total ?? 0;
  const no  = api.donut.respon.find(i => i.direspon === "Tidak")?.total ?? 0;

  if (statusResponChart) statusResponChart.destroy();
  statusResponChart = createDoughnut(
    document.getElementById("statusResponChart").getContext("2d"),
    ["Direspon","Tidak"],
    [yes, no],
    [usColors.respYes, usColors.respNo]
  );

  // 7. STATUS TROUBLE
  const open  = api.donut.status.find(i => i.status === "OPEN")?.total ?? 0;
  const close = api.donut.status.find(i => i.status === "CLOSED")?.total ?? 0;

  if (statusTroubleChart) statusTroubleChart.destroy();
  statusTroubleChart = createDoughnut(
    document.getElementById("statusTroubleChart").getContext("2d"),
    ["Open","Close"],
    [open, close],
    [usColors.troubleOpen, usColors.troubleClosed]
  );
}

function updateSummaryCards(summary){
  if (!summary) {
    console.warn("SUMMARY KOSONG");
    return;
  }

  const map = {
    summaryNoTT: summary.no_tt,
    summaryKereta: summary.jumlah_kereta,
    summaryClose: summary.close,
    summaryOpen: summary.open,
    summaryTungguPusdal: summary.tunggu_pusdal,
    summaryTungguDipo: summary.tunggu_dipo,
    summaryTungguVerif: summary.tunggu_verif
  };

  Object.keys(map).forEach(id => {
    const el = document.getElementById(id);
    if (!el) {
      console.error("SUMMARY ELEMENT TIDAK DITEMUKAN:", id);
      return;
    }
    el.textContent = map[id] ?? 0;
  });
}





// ===== CHARTS =====
function initUnitSaranaCharts(){
  if (!window.Chart) return;

  const openEl     = document.getElementById("openChart");
  const dipoEl     = document.getElementById("dipoChart");
  const kategoriEl = document.getElementById("kategoriChart");
  const kaEl       = document.getElementById("kaChart");
  const daopEl     = document.getElementById("daopChart");
  const respEl     = document.getElementById("statusResponChart");
  const troubleEl  = document.getElementById("statusTroubleChart");

  const openCtx     = openEl?.getContext("2d");
  const dipoCtx     = dipoEl?.getContext("2d");
  const kategoriCtx = kategoriEl?.getContext("2d");
  const kaCtx       = kaEl?.getContext("2d");
  const daopCtx     = daopEl?.getContext("2d");
  const respCtx     = respEl?.getContext("2d");
  const troubleCtx  = troubleEl?.getContext("2d");

  // --- 1. Open (No TT) ---
  if (openCtx){
    if (openChart) openChart.destroy();
    openChart = createHBarChart(
      openCtx,
      ["K102824","K102852","K102814","K102877","K102837","K102857","K102885","K102589","K102518","K102545"],
      [3,3,2,2,2,2,2,1,1,1],
      usColors.openTT,
      20,
      10,
      "Jumlah TT",
      "Nomor Sarana"
    );
  }

  // --- 2. Dipo / Stasiun Induk ---
  if (dipoCtx){
    if (dipoChart) dipoChart.destroy();
    dipoChart = createHBarChart(
      dipoCtx,
      ["SLO","JANK","ML","SR","SRT","KTS","CN","PWT","BF"],
      [10,7,6,6,5,4,3,2,1],
      usColors.openTT,
      20,
      10,
      "Jumlah TT",
      "Dipo / Stasiun Induk"
    );
  }

  // --- 3. Kategori ---
  if (kategoriCtx){
    if (kategoriChart) kategoriChart.destroy();
    kategoriChart = createHBarChart(
      kategoriCtx,
      [
        "Kursi Penumpang Berderit",
        "Kerusakan AC",
        "Tegangan TV Tidak Normal",
        "Pintu Kabin Macet",
        "Pintu Retak",
        "Instalasi Listrik",
        "AC Panas",
        "Flushing Tidak Berfungsi",
        "Closet Macet"
      ],
      [25,21,19,17,15,13,11,9,7],
      usColors.barKategori,
      24,
      11,
      "Jumlah TT",
      "Kategori"
    );
  }

  // --- 4. KA ---
  if (kaCtx){
    if (kaChart) kaChart.destroy();
    kaChart = createHBarChart(
      kaCtx,
      [
        "KA 16 Argo Dwipangga",
        "KA 99 Gajayana Malam Selatan",
        "KA 6 Argo Bromo",
        "KA 27 Matarmaja",
        "KA 71 Bengawan",
        "KA 149 Mataram",
        "KA 144 Jatinegara"
      ],
      [11,10,9,8,7,6,5],
      usColors.barKA,
      24,
      11,
      "Jumlah TT",
      "Nama KA"
    );
  }

  // --- 5. DAOP / DRIVE (vertical bar) ---
  if (daopCtx){
    if (daopChart) daopChart.destroy();
    daopChart = createVBarChart(
      daopCtx,
      ["DAOP 1","DAOP 2","DAOP 3","DAOP 4","DRIVE 1","DRIVE 2","DRIVE 3"],
      [77,60,48,30,22,16,9],
      usColors.barDaop,
      26,
      11,
      "DAOP / DRIVE",
      "Jumlah TT"
    );
  }

  // --- 6. Status Respon (Donut) ---
  if (respCtx){
    if (statusResponChart) statusResponChart.destroy();
    statusResponChart = createDoughnut(
      respCtx,
      ["Direspon","Tidak"],
      [90,10],
      [usColors.respYes, usColors.respNo]
    );
  }

  // --- 7. Status Trouble Tiket (Donut) ---
  if (troubleCtx){
    if (statusTroubleChart) statusTroubleChart.destroy();
    statusTroubleChart = createDoughnut(
      troubleCtx,
      ["Open","Close"],
      [60,40],
      [usColors.troubleOpen, usColors.troubleClosed]
    );
  }
}

// ===== MODALS: FILTER / SYNC / COLOR =====
function openFilterModal(){
  const m = document.getElementById("filterModal");
  if (m) m.classList.add("show");
}
function closeFilterModal(){
  const m = document.getElementById("filterModal");
  if (m) m.classList.remove("show");
}
function applyFilterData(){
  closeFilterModal();
  alert("Filter data diterapkan (dummy).");
}

function openSyncModal(){
  const modal   = document.getElementById("syncModal");
  const loading = document.getElementById("syncLoading");
  const done    = document.getElementById("syncDone");
  if (!modal || !loading || !done) return;

  loading.style.display = "flex";
  done.style.display    = "none";
  modal.classList.add("show");

  setTimeout(()=>{
    loading.style.display = "none";
    done.style.display    = "block";
  }, 1500);
}
function closeSyncModal(){
  const modal = document.getElementById("syncModal");
  if (modal) modal.classList.remove("show");
}

function openColorModal(){
  document.getElementById("colorTungguPusdal").value   = usColors.tungguPusdal;
  document.getElementById("colorTungguDipo").value     = usColors.tungguDipo;
  document.getElementById("colorTungguVerif").value    = usColors.tungguVerif;
  document.getElementById("colorOpenTT").value         = usColors.openTT;

  document.getElementById("colorRespYes").value        = usColors.respYes;
  document.getElementById("colorRespNo").value         = usColors.respNo;

  document.getElementById("colorTroubleOpen").value    = usColors.troubleOpen;
  document.getElementById("colorTroubleClosed").value  = usColors.troubleClosed;

  document.getElementById("colorBarKA").value          = usColors.barKA;
  document.getElementById("colorBarKategori").value    = usColors.barKategori;
  document.getElementById("colorBarDaop").value        = usColors.barDaop;

  const m = document.getElementById("colorModal");
  if (m) m.classList.add("show");
}
function closeColorModal(){
  const m = document.getElementById("colorModal");
  if (m) m.classList.remove("show");
}

function saveColorSettings(){
  usColors.tungguPusdal  = document.getElementById("colorTungguPusdal").value;
  usColors.tungguDipo    = document.getElementById("colorTungguDipo").value;
  usColors.tungguVerif   = document.getElementById("colorTungguVerif").value;
  usColors.openTT        = document.getElementById("colorOpenTT").value;

  usColors.respYes       = document.getElementById("colorRespYes").value;
  usColors.respNo        = document.getElementById("colorRespNo").value;

  usColors.troubleOpen   = document.getElementById("colorTroubleOpen").value;
  usColors.troubleClosed = document.getElementById("colorTroubleClosed").value;

  usColors.barKA         = document.getElementById("colorBarKA").value;
  usColors.barKategori   = document.getElementById("colorBarKategori").value;
  usColors.barDaop       = document.getElementById("colorBarDaop").value;

  localStorage.setItem(UNIT_SARANA_COLOR_KEY, JSON.stringify(usColors));

  if (openChart){
    openChart.data.datasets[0].backgroundColor = usColors.openTT;
    openChart.update();
  }
  if (dipoChart){
    dipoChart.data.datasets[0].backgroundColor = usColors.openTT;
    dipoChart.update();
  }
  if (kategoriChart){
    kategoriChart.data.datasets[0].backgroundColor = usColors.barKategori;
    kategoriChart.update();
  }
  if (kaChart){
    kaChart.data.datasets[0].backgroundColor = usColors.barKA;
    kaChart.update();
  }
  if (daopChart){
    daopChart.data.datasets[0].backgroundColor = usColors.barDaop;
    daopChart.update();
  }
  if (statusResponChart){
    statusResponChart.data.datasets[0].backgroundColor = [ usColors.respYes, usColors.respNo ];
    statusResponChart.update();
  }
  if (statusTroubleChart){
    statusTroubleChart.data.datasets[0].backgroundColor = [ usColors.troubleOpen, usColors.troubleClosed ];
    statusTroubleChart.update();
  }

  closeColorModal();
}

// expose ke global untuk onclick HTML
window.openFilterModal   = openFilterModal;
window.closeFilterModal  = closeFilterModal;
window.applyFilterData   = applyFilterData;
window.openSyncModal     = openSyncModal;
window.closeSyncModal    = closeSyncModal;
window.openColorModal    = openColorModal;
window.closeColorModal   = closeColorModal;
window.saveColorSettings = saveColorSettings;

// ===== RESIZE KARTU CHART =====
function initResizeCards(){
  const cards = document.querySelectorAll(".us-card.resizable");
  cards.forEach(card=>{
    const handle = card.querySelector(".resize-handle");
    if (!handle) return;

    let startX, startY, startW, startH;

    handle.addEventListener("mousedown", e=>{
      e.preventDefault();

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

        if (newW < 260) newW = 260;
        if (newH < 240) newH = 240;

        card.style.flex = "0 0 auto";
        card.style.maxWidth = "none";
        card.style.width  = newW + "px";
        card.style.height = newH + "px";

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
