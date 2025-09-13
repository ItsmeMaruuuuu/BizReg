<!-- ✅ Scripts -->
<script>
  // Sidebar navigation
  const links = document.querySelectorAll('.sidebar-link');
  const sections = document.querySelectorAll('.page-section');
  links.forEach(link => {
    link.addEventListener('click', () => {
      links.forEach(l => l.classList.remove('bg-gray-800'));
      link.classList.add('bg-gray-800');
      sections.forEach(sec => sec.classList.add('hidden'));
      const target = link.getAttribute('data-target');
      document.getElementById(target).classList.remove('hidden');
    });
  });

  // Businesses from PHP
  const businesses = <?php echo json_encode($businesses); ?>;
  const tbody = document.getElementById("tbody");
  const search = document.getElementById("search");
  const filterBrgy = document.getElementById("filterBrgy");
  const filterStatus = document.getElementById("filterStatus");

  function renderTable(data) {
    tbody.innerHTML = "";
    if (data.length === 0) {
      tbody.innerHTML = `<tr><td colspan="6" class="text-center text-gray-500 py-4">❌ No results found</td></tr>`;
      return;
    }
    data.forEach(b => {
      tbody.innerHTML += `
        <tr>
          <td class="px-4 py-2">${b.permit_id ?? ""}</td>
          <td class="px-4 py-2">${b.business_name ?? ""}</td>
          <td class="px-4 py-2">${b.owner ?? ""}</td>
          <td class="px-4 py-2">${b.address ?? ""}</td>
          <td class="px-4 py-2">${b.status ?? ""}</td>
          <td class="px-4 py-2">${b.risk ?? ""}</td>
        </tr>`;
    });
  }

  function filterTable() {
    const keyword = search.value.toLowerCase();
    const brgy = filterBrgy.value;
    const status = filterStatus.value;

    const filtered = businesses.filter(b =>
      (b.permit_id?.toLowerCase().includes(keyword) ||
       b.business_name?.toLowerCase().includes(keyword) ||
       b.owner?.toLowerCase().includes(keyword) ||
       b.tin?.toLowerCase().includes(keyword)) &&
      (brgy === "all" || b.address === brgy) &&
      (status === "all" || b.status === status)
    );
    renderTable(filtered);
  }

  search.addEventListener("input", filterTable);
  filterBrgy.addEventListener("change", filterTable);
  filterStatus.addEventListener("change", filterTable);

  renderTable(businesses);

  // Renewals: Calculate "Days Left"
  document.querySelectorAll('#tbodyRenewals tr').forEach(row => {
    const expCell = row.querySelector('[data-expiration]');
    const daysCell = row.querySelector('.days-left');
    if (expCell && daysCell) {
      const expDate = new Date(expCell.dataset.expiration);
      const today = new Date();
      const diff = Math.ceil((expDate - today) / (1000*60*60*24));
      if (!isNaN(diff)) {
        daysCell.textContent = diff >= 0 ? `${diff} days` : `${Math.abs(diff)} days ago`;
        daysCell.classList.add(diff < 0 ? "text-red-600" : "text-green-600");
      }
    }
  });

  // Renewals: Search filter
  const searchRenewals = document.getElementById("searchRenewals");
  const tbodyRenewals = document.getElementById("tbodyRenewals");
  if (searchRenewals) {
    searchRenewals.addEventListener("input", () => {
      const keyword = searchRenewals.value.toLowerCase();
      tbodyRenewals.querySelectorAll("tr").forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
      });
    });
  }
</script>
