document.addEventListener("DOMContentLoaded", () => {
  // === DUMMY DATA TEKNOLOGI INFORMASI ===
  const dummyTI = [
    { user: "Staff1", email: "staff1@gmail.com", joined: "25-okt-2025", access: "Allowed" },
    { user: "Staff2", email: "staff2@gmail.com", joined: "25-okt-2025", access: "Pending" },
    { user: "Staff3", email: "staff3@gmail.com", joined: "25-okt-2025", access: "Allowed" },
    { user: "Staff4", email: "staff4@gmail.com", joined: "25-okt-2025", access: "Pending" },
    { user: "Staff5", email: "staff5@gmail.com", joined: "25-okt-2025", access: "Allowed" },
    { user: "Staff6", email: "staff6@gmail.com", joined: "25-okt-2025", access: "Pending" },
    { user: "Staff7", email: "staff7@gmail.com", joined: "25-okt-2025", access: "Allowed" },
    { user: "Staff8", email: "staff8@gmail.com", joined: "25-okt-2025", access: "Pending" }
  ];

  const tableBody = document.getElementById("tiTableBody");

  function renderTable(data) {
    tableBody.innerHTML = "";
    data.forEach(row => {
      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>${row.user}</td>
        <td>${row.email}</td>
        <td>${row.joined}</td>
        <td><span class="access ${row.access.toLowerCase()}">${row.access}</span></td>
        <td>
          <button class="action-btn">View</button>
          <button class="action-btn">Edit</button>
        </td>
      `;
      tableBody.appendChild(tr);
    });
  }

  renderTable(dummyTI);

  // === BACKEND HOOK ===
  window.updateTITable = function(newData) {
    renderTable(newData);
  };
});
