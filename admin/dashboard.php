<?php
session_start();
require_once('../config/db.php');

// 🔒 التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// ✅ من هنا الكود ديال الـ Toggle
if (isset($_GET['toggle_id'])) {
    $car_id = $_GET['toggle_id'];

    // جلب الحالة الحالية من قاعدة البيانات
    $stmt = $pdo->prepare("SELECT availability FROM cars WHERE id = ?");
    $stmt->execute([$car_id]);
    $car = $stmt->fetch();

    if ($car) {
        // تبديل الحالة
        $new_status = ($car['availability'] === 'available') ? 'not available' : 'available';
        $update = $pdo->prepare("UPDATE cars SET availability = ? WHERE id = ?");
        $update->execute([$new_status, $car_id]);
    }

    // إعادة التوجيه لتحديث الجدول
    header("Location: dashboard.php");
    exit();
}

// 📊 جلب البيانات الخاصة باللوحة
$bookingsCount = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$carsCount = $pdo->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total_price) FROM bookings")->fetchColumn();
$cars = $pdo->query("SELECT * FROM cars ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | CarSahlal Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = { theme: { extend: { colors: { primary: '#dc2626' } } } }
</script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>body { font-family: 'Poppins', sans-serif }</style>
</head>
<body class="bg-gray-100 flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-lg min-h-screen fixed top-0 left-0 p-6 flex flex-col justify-between">
    <div>
      <h1 class="text-2xl font-semibold text-primary mb-10">CarSahlal Admin</h1>
      <nav class="space-y-4">
        <a href="dashboard.php" class="flex items-center gap-2 text-gray-700 font-medium hover:text-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3z" />
          </svg>
          Dashboard
        </a>
        <a href="bookings.php" class="flex items-center gap-2 text-gray-700 font-medium hover:text-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 11v10a1 1 0 001 1h12a1 1 0 001-1V11" />
          </svg>
          Bookings
        </a>
        <a href="contacts_table.php" class="flex items-center gap-2 text-gray-700 font-medium hover:text-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M21 8v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8" />
          </svg>
          Contacts
        </a>
        <a href="logout.php" class="flex items-center gap-2 text-gray-700 font-medium hover:text-primary">
          Logout
        </a>
      </nav>
    </div>
  </aside>

  <!-- Main content -->
  <main class="flex-1 ml-64 p-8">
    <h2 class="text-3xl font-semibold mb-6 text-gray-800">Dashboard Overview</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white p-6 rounded-xl shadow text-center">
        <p class="text-gray-500 mb-2">Total Bookings</p>
        <h3 class="text-3xl font-bold text-primary"><?= $bookingsCount ?></h3>
      </div>
      <div class="bg-white p-6 rounded-xl shadow text-center">
        <p class="text-gray-500 mb-2">Total Cars</p>
        <h3 class="text-3xl font-bold text-primary"><?= $carsCount ?></h3>
      </div>
      <div class="bg-white p-6 rounded-xl shadow text-center">
        <p class="text-gray-500 mb-2">Total Revenue</p>
        <h3 class="text-3xl font-bold text-primary"><?= $totalRevenue ?: 0 ?> MAD</h3>
      </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold text-gray-700">Car List</h3>
        <a href="../cars/add.php" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">+ Add New Car</a>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full text-left border-t">
          <thead>
            <tr class="bg-gray-100 text-gray-600 uppercase text-sm">
              <th class="py-3 px-4">ID</th>
              <th class="py-3 px-4">Name</th>
              <th class="py-3 px-4">Type</th>
              <th class="py-3 px-4">Price/Day</th>
              <th class="py-3 px-4">Availability</th>
              <th class="py-3 px-4">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cars as $car): ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="py-3 px-4"><?= $car['id'] ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($car['name']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($car['type']) ?></td>
              <td class="py-3 px-4"><?= $car['price'] ?> MAD</td>
              <td class="py-3 px-4">
                <?php if ($car['availability'] === 'available'): ?>
                  <span class="bg-green-100 text-green-600 text-xs font-semibold px-3 py-1 rounded-full">Available</span>
                <?php else: ?>
                  <span class="bg-red-100 text-red-600 text-xs font-semibold px-3 py-1 rounded-full">Not Available</span>
                <?php endif; ?>
              </td>
              <td class="py-3 px-4 space-x-2">
                <a href="dashboard.php?toggle_id=<?= $car['id'] ?>" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition">Toggle</a>
                <a href="cars/edit.php?id=<?= $car['id'] ?>" class="bg-yellow-400 text-white px-3 py-1 rounded">Edit</a>
                <a href="cars/delete.php?id=<?= $car['id'] ?>" onclick="return confirm('Are you sure?')" class="bg-red-500 text-white px-3 py-1 rounded">Delete</a>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

</body>
</html>
