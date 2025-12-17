// recovery.js
document.addEventListener("DOMContentLoaded", () => {

  // ===== REGISTER DATALABELS =====
  if (window.Chart && window.ChartDataLabels) {
    Chart.register(ChartDataLabels);
  }

  // =============================
  // FETCH DATA DARI BACKEND
  // =============================
  fetch("/dashboard/recovery/data")
    .then(res => res.json())
    .then(data => {
      renderMainTable(data.table || []);
      renderSummaryTable(data.latest || []);
      renderPieChart(data.summary || {});
      renderBarChart(data.top_ka || {});
    })
    .catch(err => {
      console.error("RECOVERY LOAD FAILED", err);
    });

  // =============================
  // TABLE UTAMA
  // =============================
  function renderMainTable(rows) {
    const body = document.getElementById("recoveryMainBody");
    if (!body) return;

    body.innerHTML = rows.map(r => {
      const statusClass =
        r.status?.toLowerCase() === "proses"
          ? "status-proses"
          : "status-realisasi";

      return `
        <tr>
          <td>${r.tanggal_kasus ?? "-"}</td>
          <td>${r.ticket ?? "-"}</td>
          <td>${r.unit_pic ?? "-"}</td>
          <td>${r.stasiun ?? "-"}</td>
          <td>${r.kereta_api ?? "-"}</td>
          <td>${r.jenis ?? "-"}</td>
          <td>${r.kompensasi ?? "-"}</td>
          <td>
            <span class="status-pill ${statusClass}">
              ${r.status ?? "-"}
            </span>
          </td>
        </tr>`;
    }).join("");
  }

  // =============================
  // MINI TABLE (LATEST)
  // =============================
  function renderSummaryTable(rows) {
    const body = document.getElementById("recoverySummaryBody");
    if (!body) return;

    body.innerHTML = rows.map(r => `
      <tr>
        <td>${r.tanggal_kasus ?? "-"}</td>
        <td>${r.ticket ?? "-"}</td>
        <td>${r.jenis ?? "-"}</td>
        <td>${r.kompensasi ?? "-"}</td>
        <td>1</td>
        <td>${r.unit_pic ?? "-"}</td>
        <td>-</td>
      </tr>
    `).join("");
  }

  // =============================
  // PIE CHART – STATUS
  // =============================
  function renderPieChart(summary) {
  const el = document.getElementById("recoveryPie");
  if (!el) return;

  const labelMap = {
    CLOSED: "realisasi",
    OPEN: "proses",
    ESKALASI: "eskalasi",
    TUNGGU: "tunggu eskalasi"
  };

  const labels = Object.keys(summary).map(
    k => labelMap[k] || k.toLowerCase()
  );
  const values = Object.values(summary);

  if (pieChart) pieChart.destroy();

  pieChart = new Chart(el, {
    type: "pie",
    data: {
      labels,
      datasets: [{
        data: values,
        backgroundColor: ["#2980B9","#E74C3C","#9B59B6","#F1C40F"]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { position: "top" },
        datalabels: {
          color: "#fff",
          font: { weight: "bold" },
          formatter: v => v
        }
      }
    }
  });
}



  // =============================
  // BAR CHART – TOP 5 KA
  // =============================
  function renderBarChart(topKa) {
  const el = document.getElementById("recoveryBar");
  if (!el) return;

  const labels = Object.keys(topKa);
  const values = Object.values(topKa);

  if (barChart) barChart.destroy();

  barChart = new Chart(el, {
    type: "bar",
    data: {
      labels,
      datasets: [{
        label: "Jumlah SR",
        data: values,
        backgroundColor: "#2980B9",
        borderRadius: 4,
        maxBarThickness: 24
      }]
    },
    options: {
      indexAxis: "y",
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        datalabels: {
          anchor: "center",
          align: "center",
          color: "#fff",
          font: { size: 11, weight: "bold" },
          formatter: v => v
        }
      },
      scales: {
        x: {
          grid: { display: false },
          title: { display: true, text: "Jumlah SR" }
        },
        y: {
          grid: { display: false },
          title: { display: true, text: "Nama KA" }
        }
      }
    }
  });
}

  // =============================
  // RESIZE HANDLER (TETAP)
  // =============================
  function fixCanvasSize() {
    document.querySelectorAll(".chart-wrapper").forEach(wrap => {
      const canvas = wrap.querySelector("canvas");
      if (!canvas) return;
      canvas.style.width = wrap.clientWidth + "px";
      canvas.style.height = wrap.clientHeight + "px";
    });
    window.pieChart?.resize();
    window.barChart?.resize();
  }

  const resizeObs = new ResizeObserver(fixCanvasSize);
  document.querySelectorAll(".recovery-card.resizable")
    .forEach(card => resizeObs.observe(card));

});
