// =============================
//  WARNA GRAFIK KURSI RODA
// =============================
const KURSI_COLOR_KEY = "kursiRodaChartColors";

let kursiColors = {
  topStasiun: "#ff6b6b",
  topKA: "#ff9f43",
  tahunan: "#4b7bec",
  prevLine: "#ff9f43",
  currLine: "#e74c3c"
};

(function loadKursiColors() {
  try {
    const saved = localStorage.getItem(KURSI_COLOR_KEY);
    if (saved) kursiColors = { ...kursiColors, ...JSON.parse(saved) };
  } catch (e) {
    console.warn("Gagal load warna kursi roda", e);
  }
})();

// =============================
//  FALLBACK PLUGIN: ANGKA DI TENGAH BAR
// =============================
const KursiCenterValuePlugin = {
  id: "kursiCenterValuePlugin",
  afterDatasetsDraw(chart, args, opts) {
    if (chart.config.type !== "bar") return;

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

        const p = el.getProps(["x", "y", "base"], true);
        let ty = (p.y + p.base) / 2;
        if (Math.abs(p.y - p.base) < 26) ty = p.y - 12;

        ctx.fillStyle = "#fff";
        ctx.fillText(String(v), p.x, ty);
      });
    });

    ctx.restore();
  }
};

if (window.Chart) Chart.register(KursiCenterValuePlugin);

// =============================
//  BASE OPTIONS
// =============================
const baseOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: {
      callbacks: {
        label: ctx => (ctx.raw ?? 0).toLocaleString("id-ID")
      }
    }
  },
  scales: {
    x: { grid: { display: false } },
    y: {
      grid: { color: "#eef0f7" },
      ticks: { callback: v => v.toLocaleString("id-ID") },
      title: {
        display: true,
        text: "Jumlah Permintaan"
      }
    }
  }
};

// =============================
//  API
// =============================
async function loadKursiRodaData() {
  const res = await fetch("/dashboard/kursi-roda/data");
  if (!res.ok) throw new Error("Gagal load data kursi roda");
  return res.json();
}

function renderLatestTable(rows) {
  const tbody = document.getElementById("kursiRodaLatestBody");
  if (!tbody) return;

  tbody.innerHTML = "";

  if (!rows.length) {
    tbody.innerHTML = `
      <tr>
        <td colspan="4" style="text-align:center;color:#999;">
          Tidak ada data
        </td>
      </tr>`;
    return;
  }

  rows.forEach(r => {
    tbody.innerHTML += `
      <tr>
        <td>${r.tanggal_kasus ?? "-"}</td>
        <td>${r.kereta_api ?? "-"}</td>
        <td>${r.stasiun ?? "-"}</td>
        <td>${r.kategori ?? "-"}</td>
      </tr>
    `;
  });
}

// =============================
//  CHART INSTANCES
// =============================
let chartTopStasiun = null;
let chartTopKA = null;
let chartKursiTahunan = null;
let chartKursiBulanan = null;

// =============================
//  INIT
// =============================
document.addEventListener("DOMContentLoaded", async () => {
  const api = await loadKursiRodaData();
  console.log("KURSI RODA API:", api);

  const barOpts = {
    ...baseOptions,
    plugins: { ...baseOptions.plugins, kursiCenterValuePlugin: {} }
  };

  // TOP STASIUN
  const stCtx = document.getElementById("chartTopStasiun");
  if (stCtx) {
    chartTopStasiun = new Chart(stCtx, {
      type: "bar",
      data: {
        labels: api.top_stasiun.map(i => i.stasiun),
        datasets: [{
          data: api.top_stasiun.map(i => Number(i.total)),
          backgroundColor: kursiColors.topStasiun,
          borderRadius: 6
        }]
      },
      options: barOpts
    });
  }

  // TOP KA
  const kaCtx = document.getElementById("chartTopKA");
  if (kaCtx) {
    chartTopKA = new Chart(kaCtx, {
      type: "bar",
      data: {
        labels: api.top_ka.map(i => i.kereta_api),
        datasets: [{
          data: api.top_ka.map(i => Number(i.total)),
          backgroundColor: kursiColors.topKA,
          borderRadius: 6
        }]
      },
      options: barOpts
    });
  }

  // TAHUNAN ✅ (TYPO SUDAH FIX)
  const thCtx = document.getElementById("chartKursiTahunan");
  if (thCtx) {
    chartKursiTahunan = new Chart(thCtx, {
      type: "bar",
      data: {
        labels: api.per_tahun.map(i => String(i.tahun)),
        datasets: [{
          data: api.per_tahun.map(i => Number(i.total)),
          backgroundColor: kursiColors.tahunan,
          borderRadius: 8
        }]
      },
      options: barOpts
    });
  }

  // BULANAN
  const months = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
  const norm = d => {
    const a = Array(12).fill(0);
    d.forEach(i => a[i.bulan - 1] = Number(i.total));
    return a;
  };

  const blCtx = document.getElementById("chartKursiBulanan");
  if (blCtx) {
    chartKursiBulanan = new Chart(blCtx, {
      type: "line",
      data: {
        labels: months,
        datasets: [
          {
            data: norm(api.trend.previous),
            borderColor: kursiColors.prevLine,
            tension: .35
          },
          {
            data: norm(api.trend.current),
            borderColor: kursiColors.currLine,
            tension: .35
          }
        ]
      },
      options: baseOptions
    });
  }

  initResizeHandles();
  setupKursiResizeObserver();
  renderLatestTable(api.latest || []);
});
