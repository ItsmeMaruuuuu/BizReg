<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "lgu3");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$user_id = $_SESSION['user_id'];

// ✅ Handle renewal request
if (isset($_POST['renew_id'])) {
    $renew_id = intval($_POST['renew_id']);
    $user_id = $_SESSION['user_id'];
    $conn->query("UPDATE permits SET status='For Renewal' WHERE id='$renew_id' AND user_id='$user_id'");
    header("Location: userpage.php?renewed=1#renew");
    exit();
}
// Get user info
$userResult = $conn->query("SELECT * FROM users WHERE id = '$user_id' LIMIT 1");
$user = $userResult ? $userResult->fetch_assoc() : null;

// Fetch businesses for this user
$sql = "SELECT * FROM permits WHERE user_id = '$user_id'";
$result = $conn->query($sql);
$appRows = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) $appRows[] = $row;
}

$totalBusinesses = count($appRows);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Portal – BizReg</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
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
        <button class="sidebar-link block w-full text-left px-3 py-2 rounded bg-indigo-800" data-target="dashboard">📊 Dashboard</button>
        <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-indigo-800" data-target="register">➕ Register Business</button>
        <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-indigo-800" data-target="renew">📝 Renew Business</button>
        <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-indigo-800" data-target="applications">📂 My Applications</button>
        <button class="sidebar-link block w-full text-left px-3 py-2 rounded hover:bg-indigo-800" data-target="profile">👤 Profile</button>

      </nav>
      <div class="p-4 border-t border-indigo-800">
        <a href="logout.php" class="block text-center bg-red-600 hover:bg-red-700 rounded px-3 py-2">Logout</a>
      </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-6 space-y-6">
      <!-- Dashboard -->
      <section id="dashboard" class="page-section">
        <h2 class="text-2xl font-semibold mb-4">Dashboard</h2>
        <?php if (isset($_GET['success'])): ?>
          <div class="p-3 mb-4 text-green-700 bg-green-100 border border-green-300 rounded">
            ✅ Business registered successfully!
          </div>
        <?php endif; ?>
        <div class="grid gap-4 md:grid-cols-3">
          <div class="p-4 bg-white rounded shadow">🏢 Total Businesses: <b><?php echo $totalBusinesses; ?></b></div>
          <div class="p-4 bg-white rounded shadow">📝 Pending: <b><?php echo count(array_filter($appRows, fn($a) => $a['status']==='Pending')); ?></b></div>
          <div class="p-4 bg-white rounded shadow">✅ Approved: <b><?php echo count(array_filter($appRows, fn($a) => $a['status']==='Approved')); ?></b></div>
        </div>
      </section>

      <!-- Register Business -->
      <section id="register" class="page-section hidden">
        <h2 class="text-xl font-semibold mb-4">Register Business</h2>
        <div class="bg-white p-6 rounded-lg shadow max-w-3xl">
          <form action="save_business.php" method="POST" class="space-y-4">
            <label class="block">
              <span class="font-semibold">Business Name</span>
              <input type="text" name="business_name" required class="w-full border rounded px-3 py-2">
            </label>
            <label class="block">
              <span class="font-semibold">Owner Name</span>
              <input type="text" name="owner_name" required class="w-full border rounded px-3 py-2">
            </label>
            <label class="block">
              <span class="font-semibold">Address</span>
              <textarea name="address" required class="w-full border rounded px-3 py-2"></textarea>
            </label>
            <label class="block">
              <span class="font-semibold">Nature of Business</span>
              <select name="nature_of_business" required class="w-full border rounded px-3 py-2">
                <option value="">-- Select --</option>
                <option>Services</option>
                <option>Retail</option>
                <option>Food & Beverage</option>
                <option>Manufacturing</option>
              </select>
            </label>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded">Submit</button>
          </form>
        </div>
      </section>
      <!-- Renew Business -->
<section id="renew" class="page-section hidden">
    <h2 class="text-2xl font-bold mb-4">📋 My Businesses (Renew)</h2>

    <?php if (isset($_GET['renewed'])): ?>
        <p class="bg-green-100 text-green-700 p-2 rounded mb-3">Business renewal request submitted!</p>
    <?php endif; ?>

    <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2">Business Name</th>
                <th class="px-4 py-2">Owner</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $user_id = $_SESSION['user_id'];
            $renewResult = $conn->query("SELECT * FROM permits WHERE user_id = '$user_id'");
            while ($row = $renewResult->fetch_assoc()):
            ?>
            <tr class="border-t">
                <td class="px-4 py-2"><?= htmlspecialchars($row['business_name']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['owner']) ?></td>
                <td class="px-4 py-2"><?= htmlspecialchars($row['status']) ?></td>
                <td class="px-4 py-2">
                    <?php if ($row['status'] === 'Approved'): ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="renew_id" value="<?= $row['id'] ?>">
                            <button type="submit" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                                🔄 Renew
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="text-gray-500">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>


      <!-- Applications -->
      <section id="applications" class="page-section hidden">
        <h2 class="text-xl font-semibold mb-4">My Applications</h2>
        <table class="w-full bg-white rounded shadow text-sm">
          <thead class="bg-gray-200">
            <tr><th class="px-3 py-2">Business</th><th>Nature</th><th>Status</th><th>Submitted</th></tr>
          </thead>
          <tbody>
            <?php if ($appRows): foreach ($appRows as $a): ?>
              <tr class="border-t">
                <td class="px-3 py-2"><?php echo htmlspecialchars($a['business_name']); ?></td>
                <td><?php echo htmlspecialchars($a['nature_of_business']); ?></td>
                <td><?php echo htmlspecialchars($a['status']); ?></td>
                <td><?php echo htmlspecialchars($a['created_at']); ?></td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="4" class="text-center p-3">No applications yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>

      <!-- Profile -->
      <section id="profile" class="page-section hidden">
        <h2 class="text-xl font-semibold mb-4">Profile</h2>
        <div class="bg-white p-4 rounded shadow space-y-4">
          <div>
            <p><b>Name:</b> <?php echo htmlspecialchars($user['full_name']); ?></p>
            <p><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>
          </div>
          <form method="post" action="update_profile.php" class="space-y-3">
            <label class="block">
              <span class="text-sm">Change Password</span>
              <input type="password" name="new_password" placeholder="New Password" class="w-full border rounded px-3 py-2" />
            </label>
            <button class="bg-indigo-600 text-white rounded px-4 py-2">Update</button>
          </form>
        </div>
      </section>
        </div>
      </section>
    </main>
  </div>
  <script>
    const links=document.querySelectorAll('.sidebar-link');
    const sections=document.querySelectorAll('.page-section');
    links.forEach(link=>{
      link.addEventListener('click',()=>{
        links.forEach(l=>l.classList.remove('bg-indigo-800'));
        link.classList.add('bg-indigo-800');
        sections.forEach(s=>s.classList.add('hidden'));
        document.getElementById(link.dataset.target).classList.remove('hidden');
      });
    });
  </script>
</body>
</html>
