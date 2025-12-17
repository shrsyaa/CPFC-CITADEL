/* =======================================================
   GLOBAL CHART DEFAULT
======================================================= */
Chart.defaults.font.family = "Poppins, sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.font.weight = "500";
Chart.defaults.color = "#6B7280";

/* =======================================================
   COLOR CONFIG (LOAD FROM STORAGE)
======================================================= */
let userChartColors = {
  line2024: "#5BCB77",
  line2025: "#4F7BFF",
  yesColor:  "#5BCB77",
  noColor:   "#EF4444",
  pieColors: [
    "#6C5CE7","#0984E3","#00CEC9",
    "#55EFC4","#FAB1A0","#E17055",
    "#2ECC71","#FDCB6E","#E84393"
  ]
};

const savedColors = localStorage.getItem("chartColors");
if (savedColors) {
  try { userChartColors = JSON.parse(savedColors); } catch {}
}

/* =======================================================
   UTILS
======================================================= */
function hexToRgba(hex, a) {
  const r = parseInt(hex.slice(1,3),16);
  const g = parseInt(hex.slice(3,5),16);
  const b = parseInt(hex.slice(5,7),16);
  return `rgba(${r},${g},${b},${a})`;
}

function makeGradient(ctx, color) {
  const g = ctx.createLinearGradient(0,0,0,260);
  g.addColorStop(0, color + "FF");
  g.addColorStop(1, color + "33");
  return g;
}

/* =======================================================
   GLOBAL STATE
======================================================= */
let mainChart, topicChart, responseChart;
let topicLabels = [], topicValues = [];

/* =======================================================
   DOM READY
======================================================= */
document.addEventListener("DOMContentLoaded", () => {
  initRoleDropdown();
  initMainChart();
  initTopicChart();
  initResponseChart();
  initTopicDropdown();
  initColorButton();
  loadAllDashboardData();
});

/* =======================================================
   ROLE / SUPERADMIN DROPDOWN (FIXED)
======================================================= */
function initRoleDropdown() {
  const toggle = document.getElementById("roleToggle");
  const menu   = document.getElementById("roleMenu");
  if (!toggle || !menu) return;

  toggle.addEventListener("click", e => {
    e.stopPropagation();
    menu.classList.toggle("show");
  });

  menu.addEventListener("click", e => e.stopPropagation());

  document.addEventListener("click", e => {
    if (!menu.contains(e.target) && !toggle.contains(e.target)) {
      menu.classList.remove("show");
    }
  });
}

/* =======================================================
   API LOAD
======================================================= */
async function loadAllDashboardData(from="", to="") {
  let url = "/dashboard/data";
  const q = new URLSearchParams();
  if (from) q.append("start_date", from);
  if (to) q.append("end_date", to);
  if (q.toString()) url += "?" + q.toString();

  const res = await fetch(url);
  const data = await res.json();

  updateSummaryCards(data.summary);
  updateMainLineChart(data.line);
  updateUnitChart(data.unit);
  updateResponseChart(data.direspon);
}

/* =======================================================
   SUMMARY
======================================================= */
function updateSummaryCards(s) {
  const map = {
    total: "statLKP",
    diterima: "statAccepted",
    selesai: "statDone",
    verification: "statVerify",
    dalam_proses: "statProgress",
    ditunda: "statPending"
  };

  Object.entries(map).forEach(([k,id]) => {
    const el = document.getElementById(id);
    if (el) el.innerText = (s?.[k] ?? 0).toLocaleString("id-ID");
  });
}

/* =======================================================
   MAIN LINE CHART
======================================================= */
function initMainChart() {
  const canvas = document.getElementById("mainChart");
  if (!canvas) return;

  const ctx = canvas.getContext("2d");
  mainChart = new Chart(ctx,{
    type:"line",
    data:{
      labels:["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"],
      datasets:[
        {
          label:"2024",
          data:Array(12).fill(0),
          borderColor:userChartColors.line2024,
          backgroundColor:hexToRgba(userChartColors.line2024,0.2),
          tension:.35, fill:true, pointRadius:4
        },
        {
          label:"2025",
          data:Array(12).fill(0),
          borderColor:userChartColors.line2025,
          backgroundColor:hexToRgba(userChartColors.line2025,0.2),
          tension:.35, fill:true, pointRadius:4
        }
      ]
    },
    options:{
      responsive:true,
      maintainAspectRatio:false,
      plugins:{ legend:{ position:"bottom" }},
      scales:{
        x:{ title:{ display:true, text:"Bulan" }},
        y:{ title:{ display:true, text:"Jumlah Laporan" }}
      }
    }
  });
}

function updateMainLineChart(rows) {
  const y24 = Array(12).fill(0);
  const y25 = Array(12).fill(0);

  rows?.forEach(r=>{
    const bulan = Number(r.bulan);
    const tahun = Number(r.tahun);
    if (bulan>=1 && bulan<=12) {
      const i = bulan-1;
      if (tahun===2024) y24[i] = r.total;
      if (tahun===2025) y25[i] = r.total;
    }
  });

  mainChart.data.datasets[0].data = y24;
  mainChart.data.datasets[1].data = y25;
  mainChart.update();
}

/* =======================================================
   TOPIC CHART
======================================================= */
function initTopicChart() {
  const canvas = document.getElementById("topicChart");
  if (!canvas) return;

  topicChart = new Chart(canvas.getContext("2d"),{
    type:"bar",
    data:{ labels:[], datasets:[{ data:[] }]},
    options:{ indexAxis:"y" }
  });
}

function updateUnitChart(rows) {
  topicLabels = rows?.map(r=>r.unit_pic) || [];
  topicValues = rows?.map(r=>Number(r.total)) || [];
  buildTopicChart("bar");
}

function buildTopicChart(type) {
  topicChart.destroy();
  const ctx = document.getElementById("topicChart").getContext("2d");

  topicChart = new Chart(ctx,{
    type,
    data:{
      labels:topicLabels,
      datasets:[{
        data:topicValues,
        backgroundColor:userChartColors.pieColors,
        borderColor:userChartColors.line2025,
        fill:true
      }]
    },
    options:{ indexAxis:type==="bar"?"y":"x" }
  });
}

/* =======================================================
   TOPIC DROPDOWN (FIXED)
======================================================= */
function initTopicDropdown() {
  const btn = document.getElementById("topicToggleBtn");
  const menu = document.getElementById("topicToggleMenu");
  const label = document.getElementById("topicToggleLabel");
  if (!btn || !menu) return;

  btn.addEventListener("click", e=>{
    e.stopPropagation();
    menu.classList.toggle("show");
  });

  menu.addEventListener("click", e=>{
    const item = e.target.closest(".chart-toggle-item");
    if (!item) return;

    buildTopicChart(item.dataset.type);
    label.innerText = item.innerText;
    menu.classList.remove("show");
  });

  document.addEventListener("click", e=>{
    if (!menu.contains(e.target) && !btn.contains(e.target)) {
      menu.classList.remove("show");
    }
  });
}

/* =======================================================
   RESPONSE DONUT
======================================================= */
function initResponseChart() {
  const canvas = document.getElementById("responseChart");
  if (!canvas) return;

  const ctx = canvas.getContext("2d");
  responseChart = new Chart(ctx,{
    type:"doughnut",
    data:{
      labels:["Ya","Tidak"],
      datasets:[{
        data:[0,0],
        backgroundColor:[
          makeGradient(ctx,userChartColors.yesColor),
          makeGradient(ctx,userChartColors.noColor)
        ]
      }]
    },
    options:{ cutout:"65%", plugins:{ legend:{ display:false }}}
  });
}

function updateResponseChart(rows) {
  let yes = 0, no = 0;

  rows?.forEach(r => {
    const label = String(r.direspon ?? "").trim().toLowerCase();
    const total = Number(r.total ?? 0);

    if (["ya", "y", "yes", "1", "true"].includes(label)) yes = total;
    if (["tidak", "t", "no", "0", "false"].includes(label)) no = total;
  });

  responseChart.data.datasets[0].data = [yes, no];
  responseChart.update();
}


/* =======================================================
   COLOR MODAL
======================================================= */
function initColorButton() {
  const btn = document.getElementById("btnChangeColor");
  const modal = document.getElementById("colorModal");
  if (!btn || !modal) return;

  btn.addEventListener("click",()=>modal.classList.add("show"));
}

function closeColorModal() {
  document.getElementById("colorModal")?.classList.remove("show");
}

function saveColorChanges() {
  userChartColors.line2024 = document.getElementById("color2024").value;
  userChartColors.line2025 = document.getElementById("color2025").value;
  userChartColors.yesColor = document.getElementById("colorYes").value;
  userChartColors.noColor  = document.getElementById("colorNo").value;

  localStorage.setItem("chartColors", JSON.stringify(userChartColors));
  location.reload();
}