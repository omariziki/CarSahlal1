<?php
session_start();
require_once('../config/db.php');
if(!isset($_SESSION['admin_logged_in'])){ header("Location: login.php"); exit(); }

$bookings = $pdo->query("SELECT * FROM bookings ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bookings | CarSahlal Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{primary:'#dc2626'}}}}</script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>body{font-family:'Poppins',sans-serif}</style>
</head>
<body class="flex bg-gray-100">

  <!-- Sidebar -->
  <aside class="w-64 bg-white h-screen shadow-lg fixed top-0 left-0 p-6 flex flex-col justify-between">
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
    <h2 class="text-3xl font-semibold mb-6 text-gray-800">All Bookings</h2>
    <div class="bg-white p-6 rounded-xl shadow">
      <div class="overflow-x-auto">
        <table class="min-w-full text-left border-t">
          <thead class="bg-gray-100 text-gray-600 uppercase text-sm">
            <tr>
              <th class="py-3 px-4">ID</th>
              <th class="py-3 px-4">Full Name</th>
              <th class="py-3 px-4">Email</th>
              <th class="py-3 px-4">Phone</th>
              <th class="py-3 px-4">Car</th>
              <th class="py-3 px-4">Pickup</th>
              <th class="py-3 px-4">Return</th>
              <th class="py-3 px-4">Days</th>
              <th class="py-3 px-4">Total (MAD)</th>
              <th class="py-3 px-4">Booking Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($bookings as $b): ?>
            <tr class="border-b hover:bg-gray-50">
              <td class="py-3 px-4"><?= $b['id'] ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($b['full_name']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($b['email']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($b['phone']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($b['car_name']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($b['pickup_date']) ?></td>
              <td class="py-3 px-4"><?= htmlspecialchars($b['return_date']) ?></td>
              <td class="py-3 px-4"><?= round((strtotime($b['return_date']) - strtotime($b['pickup_date'])) / (60*60*24)) ?></td>
              <td class="py-3 px-4 font-semibold"><?= $b['total_price'] ?> MAD</td>
              <td class="py-3 px-4"><?= htmlspecialchars($b['booking_date']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</body>
</html>
