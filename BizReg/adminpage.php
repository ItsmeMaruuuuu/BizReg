
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "lgu3");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch businesses
$sql = "SELECT * FROM permits";
$result = $conn->query($sql);
$businesses = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $businesses[] = $row;
    }
}

// Fetch users (needed for Users tab)
$sqlUsers = "SELECT * FROM users";
$resultUsers = $conn->query($sqlUsers);
$users = [];
if ($resultUsers && $resultUsers->num_rows > 0) {
    while ($row = $resultUsers->fetch_assoc()) {
        $users[] = $row;
    }
}
// ✅ Handle Approve / Reject actions
if (isset($_POST['action'], $_POST['permit_id'])) {
    $permit_id = intval($_POST['permit_id']);
    $action = $_POST['action'];

    if ($action === 'approve') {
        $conn->query("UPDATE permits SET status='Approved' WHERE id='$permit_id'");
    } elseif ($action === 'reject') {
        $conn->query("UPDATE permits SET status='Rejected' WHERE id='$permit_id'");
    }

    // reload page with success message
    header("Location: adminpage.php?updated=1#dashboard");
    exit();
}
// --- Handle Renewal Request ---
if (isset($_POST['permit_id'])) {
    $id = intval($_POST['permit_id']);
    $sql = "UPDATE permits 
            SET expiration_date = DATE_ADD(CURDATE(), INTERVAL 1 YEAR), status='Valid' 
            WHERE permit_id='$id'";
    $conn->query($sql);
    header("Location: adminpage.php#renewals");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LGU3 – Business Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
<div class="flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-gray-900 text-white flex flex-col">
    <div class="px-6 py-5 border-b border-gray-800 flex items-center gap-3">
      <img src="Bizreg.png" alt="Logo" class="w-10 h-10 rounded">
      <div>
        <h1 class="text-xl font-semibold">LGU3: BizReg</h1>
        <p class="text-xs text-gray-400">Business Registration & Renewal</p>
      </div>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-1">
      <button class="sidebar-link block w-full text-left px-3 py-2 rounded bg-gray-800" data-target="dashboard">📊 Dashboard</button>
      <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-gray-800" data-target="businesses">🏢 Businesses</button>
      <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-gray-800" data-target="renewals">📝 Renewals</button>
      <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-gray-800" data-target="alerts">⚠️ Alerts</button>
      <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-gray-800" data-target="users">👤 Users</button>
    </nav>
    <div class="p-4 border-t border-gray-800">
      <a href="logout.php" class="block text-center bg-red-600 hover:bg-red-700 rounded px-3 py-2">Logout</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6 space-y-6">

    <!-- Dashboard -->
<section id="dashboard" class="page-section">
  <header class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
    <div>
        
      <h2 class="text-2xl font-semibold">Business Registration & Renewal</h2>
      <p class="text-sm text-gray-500">AI-Enhanced Monitoring • Detect duplicate or invalid business permits</p>
    </div>
    <div class="flex gap-2 mb-4">
      <button id="btnScan" class="bg-white rounded px-4 py-2 border border-gray-300">
        Run AI Scan
      </button>
      <button id="btnExport" class="bg-white rounded px-4 py-2 border border-gray-300">
        Export File
      </button>
    </div>
  </header>
  
  <!-- Filters -->
  <div class="card p-4 bg-white rounded shadow mt-4">
    <div class="grid gap-3 md:grid-cols-3">
      <div class="relative">
        <input id="search" class="w-full border rounded px-10 py-2" placeholder="Search permit ID, business, owner…">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">🔎</span>
      </div>
      <select id="filterBrgy" class="border rounded px-3 py-2">
        <option value="all">All Barangays</option>
        <option value="Batasan Hills">Batasan Hills</option>
      </select>
      <select id="filterStatus" class="border rounded px-3 py-2">
        <option value="all">All Status</option>
        <option value="Valid">Valid</option>
        <option value="Pending">Pending</option>
        <option value="Expired">Expired</option>
        <option value="Revoked">Revoked</option>
      </select>
    </div>
  </div>

  <!-- Businesses Table -->
  <div class="overflow-x-auto bg-white rounded shadow mt-4">
    <table class="w-full text-sm border border-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left">Permit ID</th>
          <th class="px-4 py-2 text-left">Owner</th>
        <th class="px-4 py-2 text-left">Business</th>
          <th class="px-4 py-2 text-left">Address</th>
          <th class="px-4 py-2 text-left">Status</th>
          <th class="px-4 py-2 text-left">Actions</th>
        </tr>
      </thead>
      <tbody id="tbody" class="divide-y"></tbody>
    </table>
  </div>
</section>

    <!-- Businesses -->
    <section id="businesses" class="page-section hidden">
      <div class="overflow-x-auto bg-white p-4 rounded shadow">
        <table class="w-full border-collapse border text-sm">
          <thead>
            <tr class="bg-gray-100">
              <th class="border px-4 py-2">Business Name</th>
              <th class="border px-4 py-2">Owner</th>
              <th class="border px-4 py-2">Address</th>
              <th class="border px-4 py-2">Nature</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($businesses)) {
              foreach ($businesses as $b) { ?>
              <tr>
                <td class="border px-4 py-2"><?= htmlspecialchars($b['business_name']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($b['owner']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($b['address']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($b['nature_of_business']) ?></td>
              </tr>
            <?php } } else { ?>
              <tr><td colspan="4" class="text-center py-4 text-gray-500">No businesses found.</td></tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </section>
<!-- ✅ Renewal Table -->
 <section id="renewals" class="page-section hidden">
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-lg font-semibold mb-4">Business Renewals</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-200 rounded-lg">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Business Name</th>
                    <th class="px-4 py-2 text-left">Expiration Date</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Days Left</th>
                    <th class="px-4 py-2 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                $sqlRenewals = "SELECT permit_id, business_name, expiration_date, status 
                                FROM permits 
                                WHERE expiration_date IS NOT NULL 
                                ORDER BY expiration_date ASC";
                $resultRenewals = $conn->query($sqlRenewals);

                $today = new DateTime();

                if ($resultRenewals && $resultRenewals->num_rows > 0) {
                    while ($r = $resultRenewals->fetch_assoc()) {
                        $expDate = new DateTime($r['expiration_date']);
                        $diff = $today->diff($expDate);
                        $daysLeft = ($expDate >= $today) ? $diff->days : -$diff->days;

                        // Status label
                        if ($daysLeft < 0) {
                            $statusLabel = "<span class='px-2 py-1 rounded bg-red-500 text-white text-xs'>Expired</span>";
                            $daysText = "Expired " . abs($daysLeft) . " days ago";
                        } elseif ($daysLeft <= 30) {
                            $statusLabel = "<span class='px-2 py-1 rounded bg-yellow-400 text-black text-xs'>Expiring Soon</span>";
                            $daysText = "$daysLeft days left";
                        } else {
                            $statusLabel = "<span class='px-2 py-1 rounded bg-green-500 text-white text-xs'>Active</span>";
                            $daysText = "$daysLeft days left";
                        }

                        echo "<tr>
                            <td class='px-4 py-2'>".htmlspecialchars($r['business_name'])."</td>
                            <td class='px-4 py-2'>".$expDate->format('Y-m-d')."</td>
                            <td class='px-4 py-2'>$statusLabel</td>
                            <td class='px-4 py-2'>".$daysText."</td>
                            <td class='px-4 py-2 text-right'>
                                <form method='post' class='inline'>
                                    <input type='hidden' name='permit_id' value='".htmlspecialchars($r['permit_id'])."'>
                                    <button type='submit' class='bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm'>
                                        Renew
                                    </button>
                                </form>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center py-4 text-gray-500'>No renewals found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</section>

    <!-- Alerts --> 
<section id="alerts" class="page-section hidden">
  <h2 class="text-xl font-bold mb-4">⚠ Alerts</h2>
  <ul id="listAlerts" class="divide-y divide-gray-100">
    <?php
    $sqlAlerts = "SELECT business_name, expiration_date 
                  FROM permits 
                  WHERE expiration_date IS NOT NULL";
    $resultAlerts = $conn->query($sqlAlerts);

    $today = new DateTime();
    $hasAlerts = false;

    if ($resultAlerts && $resultAlerts->num_rows > 0) {
        while ($a = $resultAlerts->fetch_assoc()) {
            $expDate = new DateTime($a['expiration_date']);
            $diff = $today->diff($expDate);
            $daysLeft = ($expDate >= $today) ? $diff->days : -$diff->days;

            if ($daysLeft < 0) {
                $hasAlerts = true;
                echo "<li class='p-4 flex items-start gap-3'>
                        <span class='badge bg-red-500 text-white'>Urgent</span>
                        <div>
                          <p class='font-medium'>".htmlspecialchars($a['business_name'])." permit expired ".abs($daysLeft)." days ago.</p>
                          <p class='text-xs text-gray-500'>System auto-check</p>
                        </div>
                      </li>";
            } elseif ($daysLeft <= 30) {
                $hasAlerts = true;
                echo "<li class='p-4 flex items-start gap-3'>
                        <span class='badge bg-yellow-400 text-black'>Warning</span>
                        <div>
                          <p class='font-medium'>".htmlspecialchars($a['business_name'])." will expire in $daysLeft days.</p>
                          <p class='text-xs text-gray-500'>System auto-check</p>
                        </div>
                      </li>";
            }
        }
    }

    if (!$hasAlerts) {
        echo "<li class='p-4 text-gray-500'>No critical alerts at the moment.</li>";
    }
    ?>
  </ul>
</section>

    <!-- Users -->
    <section id="users" class="page-section hidden">
      <h2 class="text-xl font-semibold mb-4">Users</h2>
      <div class="overflow-x-auto bg-white p-4 rounded shadow">
        <table class="w-full border-collapse border text-sm">
          <thead class="bg-gray-100">
            <tr>
              <th class="px-4 py-2">ID</th>
              <th class="px-4 py-2">Name</th>
              <th class="px-4 py-2">Role</th>
              <th class="px-4 py-2">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($users)) {
              foreach ($users as $u) { ?>
              <tr>
                <td class="px-4 py-2"><?= htmlspecialchars($u['id']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($u['name']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($u['role']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($u['status']) ?></td>
              </tr>
            <?php } } else { ?>
              <tr><td colspan="4" class="text-center py-4 text-gray-500">No users found.</td></tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </section>

  </main>
</div>

<script>
// ------------------------
// Sidebar Navigation
// ------------------------
document.querySelectorAll('.sidebar-link').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.page-section').forEach(sec => sec.classList.add('hidden'));
        document.getElementById(btn.dataset.target).classList.remove('hidden');
        document.querySelectorAll('.sidebar-link').forEach(b => b.classList.remove('bg-gray-800'));
        btn.classList.add('bg-gray-800');
    });
});

// ------------------------
// Businesses Data
// ------------------------
let businesses = <?php echo json_encode($businesses); ?>;
const tbody = document.getElementById("tbody");

// ------------------------
// Render Table Function
// ------------------------
function renderTable(data) {
    tbody.innerHTML = "";
    if (!data || data.length === 0) {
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
            <td class="px-4 py-2" id="status-${b.permit_id}">${b.status ?? ""}</td>
            <td class="px-4 py-2 text-center">
                ${b.status !== 'Valid'
                  ? `<button class="btn-approve bg-green-500 text-white px-2 py-1 rounded mr-1" data-id="${b.permit_id}">Approve</button>
                     <button class="btn-deny bg-red-500 text-white px-2 py-1 rounded mr-1" data-id="${b.permit_id}">Deny</button>
                     <button class="btn-renew bg-blue-500 text-white px-2 py-1 rounded" data-id="${b.permit_id}">Renew</button>`
                  : `<span class="text-green-600 font-bold">Approved</span>`}
            </td>
        </tr>`;
    });
}

// ------------------------
// Approve / Deny / Renew Actions
// ------------------------
document.addEventListener('click', async (e) => {
    const btn = e.target;
    const permit_id = btn.dataset.id;
    if (!permit_id) return;

    let action = null;
    if (btn.classList.contains('btn-approve')) action = 'approve';
    if (btn.classList.contains('btn-deny')) action = 'deny';
    if (btn.classList.contains('btn-renew')) action = 'renew';
    if (!action) return;

    btn.disabled = true;
    btn.textContent = action === 'approve' ? 'Approving…' : action === 'deny' ? 'Denying…' : 'Renewing…';

    try {
        const formData = new URLSearchParams();
        formData.append('permit_id', permit_id);
        formData.append('action', action);

        const res = await fetch('permit_action.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData.toString()
        });

        const data = await res.json();

        if (data.success) {
            const statusCell = document.getElementById(`status-${permit_id}`);
            if (action === 'approve' || action === 'renew') {
                statusCell.innerHTML = `<span class="text-green-600 font-bold">${data.status}</span>`;
            } else if (action === 'deny') {
                statusCell.innerHTML = `<span class="text-red-600 font-bold">${data.status}</span>`;
            }

            // Remove buttons for approve/deny
            if (action === 'approve' || action === 'deny') {
                btn.parentElement.innerHTML = `<span class="${action === 'approve' ? 'text-green-600' : 'text-red-600'} font-bold">${data.status}</span>`;
            } else if (action === 'renew') {
                btn.textContent = 'Renewed';
                btn.disabled = true;
            }
        } else {
            throw new Error(data.error || 'Failed');
        }
    } catch (err) {
        alert('Error: ' + err.message);
        btn.disabled = false;
        btn.textContent = action === 'approve' ? 'Approve' : action === 'deny' ? 'Deny' : 'Renew';
    }
});

// ------------------------
// AI Scan for Duplicates
// ------------------------
document.getElementById("btnScan").addEventListener("click", async () => {
    const btn = document.getElementById("btnScan");
    btn.disabled = true;
    btn.textContent = "Scanning for duplicates…";

    try {
        const res = await fetch("scan.php?mode=all");
        const data = await res.json();

        if (data.error) {
            alert("❌ Scan error: " + data.error);
        } else {
            const seenPermit = {};
            const seenOwnerAddress = {};
            const scannedResults = [];

            data.forEach(p => {
                let duplicateFlag = false;

                // Check duplicate Permit ID
                if (seenPermit[p.permit_id]) {
                    duplicateFlag = true;
                    p.status = "Duplicate Permit ID";
                } else seenPermit[p.permit_id] = true;

                // Check duplicate Owner + Address
                const key = (p.owner + "_" + p.address).toLowerCase();
                if (seenOwnerAddress[key]) {
                    duplicateFlag = true;
                    p.status = "Duplicate Owner/Address";
                } else seenOwnerAddress[key] = true;

                scannedResults.push(p);

                if (duplicateFlag) console.warn(`Duplicate detected: Permit ${p.permit_id}, Owner ${p.owner}, Address ${p.address}`);
            });

            renderTable(scannedResults);

            const totalDupes = scannedResults.filter(p => p.status.includes("Duplicate")).length;
            if (totalDupes > 0) {
                alert(`⚠ Found ${totalDupes} duplicates (Permit ID or Owner+Address).`);
            } else {
                alert("✅ No duplicates found.");
            }
        }
    } catch (e) {
        alert("❌ Scan failed: " + e.message);
    }

    btn.disabled = false;
    btn.textContent = "Run AI Scan";
});

// ------------------------
// Export CSV
// ------------------------
document.getElementById("btnExport").addEventListener("click", () => {
    let csv = "Permit ID,Business,Owner,Address,Status\n";
    businesses.forEach(b => {
        csv += `${b.permit_id},${b.business_name},${b.owner},${b.address},${b.status ?? ""}\n`;
    });

    const blob = new Blob([csv], { type: 'text/csv' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'businesses.csv';
    a.click();
    URL.revokeObjectURL(url);
});

// ------------------------
// Initial Render
// ------------------------
renderTable(businesses);
</script>
</body>
</html>