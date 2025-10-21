<?php
session_start();
require_once('../config/db.php');

if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: ../login.php");
  exit();
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $model = trim($_POST['model']);
  $price = $_POST['price'];
  $description = trim($_POST['description']);
  $imagePath = null;

  // معالجة الصورة إذا تم رفعها
  if (!empty($_FILES['image']['name'])) {
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) {
      mkdir($uploadDir, 0777, true);
    }

    $imageName = time() . "_" . basename($_FILES['image']['name']);
    $targetFile = $uploadDir . $imageName;

    $imageType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];

    if (in_array($imageType, $allowedTypes)) {
      if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $imagePath = "uploads/" . $imageName;
      } else {
        $error = "❌ Error uploading image.";
      }
    } else {
      $error = "❌ Invalid image format. (Only JPG, PNG, WEBP)";
    }
  }

  if (empty($error)) {
    $stmt = $pdo->prepare("INSERT INTO cars (name, model, price_per_day, description, image) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $model, $price, $description, $imagePath])) {
      $success = "✅ Car added successfully!";
    } else {
      $error = "❌ Error adding car.";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Car | CarSahlal Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: { colors: { primary: '#dc2626' } }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>body{font-family:'Poppins',sans-serif}</style>
</head>

<body class="flex bg-gray-100">

  <!-- Sidebar -->
  <aside class="w-64 bg-white h-screen shadow-lg fixed left-0 top-0 p-6">
    <h1 class="text-2xl font-semibold text-primary mb-10">CarSahlal Admin</h1>
    <nav class="space-y-4">
      <a href="/carsahlal/admin/dashboard.php" class="block text-gray-700 font-medium hover:text-primary"> Dashboard</a>
      <a href="/carsahlal/admin/bookings.php" class="block text-gray-700 font-medium hover:text-primary"> Bookings</a>
      <a href="/carsahlal/admin/logout.php" class="block text-gray-700 font-medium hover:text-primary"> Logout</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <main class="ml-64 flex-1 p-8">
    <h2 class="text-3xl font-semibold mb-6 text-gray-800">+ Add New Car</h2>

    <?php if($error): ?>
      <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4"><?= htmlspecialchars($error) ?></div>
    <?php elseif($success): ?>
      <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-4"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="bg-white p-8 rounded-xl shadow max-w-2xl">
      <form method="POST" enctype="multipart/form-data" class="space-y-5">
        <div>
          <label class="block text-gray-700 font-medium mb-1">Car Name</label>
          <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-primary outline-none">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Model</label>
          <input type="text" name="model" required class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-primary outline-none">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Price per Day (MAD)</label>
          <input type="number" step="0.01" name="price" required class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-primary outline-none">
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Description</label>
          <textarea name="description" rows="4" placeholder="Short description about the car..." class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-primary outline-none"></textarea>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-1">Upload Image</label>
          <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 rounded-lg p-2.5 bg-gray-50">
        </div>

        <div class="flex justify-end gap-3 pt-4">
          <a href="/carsahlal/admin/dashboard.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">Cancel</a>
          <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-red-600 transition">Add Car</button>
        </div>
      </form>
    </div>
  </main>

</body>
</html>
