<?php
require_once('../config/db.php');
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: ../admin/login.php");
  exit();
}

// ✅ جلب بيانات السيارة من الـ ID
if (!isset($_GET['id'])) {
  die("❌ No car ID provided.");
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
  die("❌ Car not found!");
}

// ✅ تحديث بيانات السيارة
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $type = $_POST['type'];
  $year = $_POST['year'];
  $price = $_POST['price'];
  $fuel = $_POST['fuel'];
  $transmission = $_POST['transmission'];
  $location = $_POST['location'];
  $availability = $_POST['availability'];

  $update = $pdo->prepare("
    UPDATE cars 
    SET name=?, type=?, year=?, price=?, fuel=?, transmission=?, location=?, availability=? 
    WHERE id=?
  ");
  $update->execute([$name, $type, $year, $price, $fuel, $transmission, $location, $availability, $id]);

  header("Location: ../admin/dashboard.php?updated=1");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Car | Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={theme:{extend:{colors:{primary:'#dc2626'}}}}</script>
  <style>body{font-family:'Poppins',sans-serif}</style>
</head>
<body class="bg-gray-100 p-8">
  <div class="max-w-lg mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Edit Car: <?= htmlspecialchars($car['name']) ?></h2>

    <form method="POST">
      <label class="block mb-2 font-medium">Name</label>
      <input type="text" name="name" value="<?= htmlspecialchars($car['name']) ?>" class="w-full border px-3 py-2 rounded mb-4" required>

      <label class="block mb-2 font-medium">Type</label>
      <input type="text" name="type" value="<?= htmlspecialchars($car['type']) ?>" class="w-full border px-3 py-2 rounded mb-4">

      <label class="block mb-2 font-medium">Year</label>
      <input type="number" name="year" value="<?= htmlspecialchars($car['year']) ?>" class="w-full border px-3 py-2 rounded mb-4">

      <label class="block mb-2 font-medium">Price (MAD)</label>
      <input type="number" name="price" value="<?= htmlspecialchars($car['price']) ?>" class="w-full border px-3 py-2 rounded mb-4">

      <label class="block mb-2 font-medium">Fuel</label>
      <input type="text" name="fuel" value="<?= htmlspecialchars($car['fuel']) ?>" class="w-full border px-3 py-2 rounded mb-4">

      <label class="block mb-2 font-medium">Transmission</label>
      <input type="text" name="transmission" value="<?= htmlspecialchars($car['transmission']) ?>" class="w-full border px-3 py-2 rounded mb-4">

      <label class="block mb-2 font-medium">Location</label>
      <input type="text" name="location" value="<?= htmlspecialchars($car['location']) ?>" class="w-full border px-3 py-2 rounded mb-4">

      <label class="block mb-2 font-medium">Availability</label>
      <select name="availability" class="w-full border px-3 py-2 rounded mb-4">
        <option value="Available" <?= $car['availability'] == 'Available' ? 'selected' : '' ?>>Available</option>
        <option value="Not Available" <?= $car['availability'] == 'Not Available' ? 'selected' : '' ?>>Not Available</option>
      </select>

      <button type="submit" class="bg-primary text-white px-4 py-2 rounded hover:bg-red-600 transition">Save Changes</button>
      <a href="../admin/dashboard.php" class="ml-3 text-gray-500 hover:underline">Cancel</a>
    </form>
  </div>
</body>
</html>
