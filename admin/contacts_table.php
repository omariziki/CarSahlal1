<?php
session_start();
require_once('../config/db.php');
if(!isset($_SESSION['admin_logged_in'])){ header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contacts | CarSahlal Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{primary:'#dc2626'}}}}</script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>body{font-family:'Poppins',sans-serif}</style>
</head>
<body class="flex bg-gray-100 min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-lg fixed left-0 top-0 h-full p-6 flex flex-col justify-between">
    <div>
      <h1 class="text-2xl font-semibold text-primary mb-10">CarSahlal Admin</h1>
      <nav class="space-y-4">
        <a href="dashboard.php" class="flex items-center gap-2 text-gray-700 font-medium hover:text-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18v18H3V3z" />
          </svg> Dashboard
        </a>
        <a href="bookings.php" class="flex items-center gap-2 text-gray-700 font-medium hover:text-primary">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 11v10a1 1 0 001 1h12a1 1 0 001-1V11M9 16h6" />
          </svg> Bookings
        </a>
        <a href="contacts_table.php" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-primary text-white">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M21 8v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8" />
          </svg> Contacts
        </a>
      </nav>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 ml-64 p-8">
    <h2 class="text-3xl font-semibold mb-6 text-gray-800">Contact Messages</h2>

    <div class="overflow-x-auto bg-white shadow rounded-2xl">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Message</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sent At</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php
          $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
          while ($row = $stmt->fetch(PDO::FETCH_ASSOC)):
          ?>
          <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4 whitespace-nowrap flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 0112 14a4 4 0 016.879 3.804M12 14a4 4 0 100-8 4 4 0 000 8z" />
              </svg>
              <?= htmlspecialchars($row['first_name'].' '.$row['last_name']) ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l9 6 9-6M21 8v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8" />
              </svg>
              <?= htmlspecialchars($row['email']) ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap flex items-center gap-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3l2 5-2 1a11 11 0 005 5l1-2 5 2v3a2 2 0 01-2 2h-1C8.268 21 3 15.732 3 9V8a2 2 0 012-2z" />
              </svg>
              <?= htmlspecialchars($row['phone'] ?: '-') ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-gray-700"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td class="px-6 py-4 whitespace-nowrap text-gray-500"><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
