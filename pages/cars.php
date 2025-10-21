<?php
require_once('../config/db.php');
require_once('../includes/header.php');
?>

<!-- ✅ Smooth Page Animation -->
<style>
  /* Smooth fade + slide-up animation */
  @keyframes smoothFadeUp {
    from {
      opacity: 0;
      transform: translateY(40px);
      filter: blur(4px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
      filter: blur(0);
    }
  }

  /* Apply to all fade elements */
  .fade-up {
    opacity: 0;
    animation: smoothFadeUp 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  /* Progressive delay for each element */
  .fade-delay-1 { animation-delay: 0.2s; }
  .fade-delay-2 { animation-delay: 0.4s; }
  .fade-delay-3 { animation-delay: 0.6s; }
  .fade-delay-4 { animation-delay: 0.8s; }
  .fade-delay-5 { animation-delay: 1s; }

  /* Smooth page entrance */
  body {
    animation: pageFade 0.8s ease-in-out;
  }
  @keyframes pageFade {
    from { opacity: 0; }
    to { opacity: 1; }
  }
</style>

<section class="bg-gray-50 py-16 min-h-screen overflow-hidden">
  <div class="container mx-auto px-6 text-center">
    <!-- Title -->
    <h2 class="text-4xl font-bold text-gray-900 mb-3 fade-up fade-delay-1">Available Cars</h2>
    <p class="text-gray-600 mb-10 fade-up fade-delay-2">
      Browse our collection of premium vehicles available now on
      <span class="text-primary font-semibold">CarSahlal</span>.
    </p>

    <!-- Search Bar -->
    <div class="max-w-2xl mx-auto mb-12 fade-up fade-delay-3">
      <form method="GET" class="flex items-center bg-white rounded-full shadow-md overflow-hidden">
        <input
          type="text"
          name="search"
          placeholder="Search by make, model, or features"
          value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
          class="flex-1 px-4 py-3 text-gray-700 focus:outline-none"
        />
        <button
          type="submit"
          class="bg-primary hover:bg-red-700 text-white px-6 py-3 rounded-r-full font-medium transition-all"
        >
          Search
        </button>
      </form>
    </div>

    <!-- Cars Grid -->
    <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

      <?php
      $query = "SELECT * FROM cars WHERE availability = 'available'";

      if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
          $search = '%' . trim($_GET['search']) . '%';
          $stmt = $pdo->prepare("$query AND (name LIKE ? OR type LIKE ? OR fuel_type LIKE ?)");
          $stmt->execute([$search, $search, $search]);
          $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
      } else {
          $stmt = $pdo->query($query . " ORDER BY id DESC");
          $cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
      }

      if (!empty($cars)):
        $delay = 0;
        foreach ($cars as $car):
          $delay++;
          if ($delay > 5) $delay = 5;
          
          $rawImage = trim($car['image'] ?? '');
          if ($rawImage === '') {
              $image = '../assets/images/default.png';
          } elseif (str_starts_with($rawImage, '../assets/') || str_starts_with($rawImage, 'assets/')) {
              $image = $rawImage;
          } else {
              $image = '../assets/images/' . $rawImage;
          }

          $name = htmlspecialchars($car['name'] ?? 'Unknown');
          $type = htmlspecialchars($car['type'] ?? 'N/A');
          $year = htmlspecialchars($car['year'] ?? '----');
          $seats = htmlspecialchars($car['seats'] ?? 'N/A');
          $transmission = htmlspecialchars($car['transmission'] ?? 'N/A');
          $fuel_type = htmlspecialchars($car['fuel_type'] ?? 'N/A');
          $location = htmlspecialchars($car['location'] ?? 'Unknown');
          $price = htmlspecialchars($car['price'] ?? '---');
      ?>
      <a href="car-details.php?id=<?= htmlspecialchars($car['id']) ?>"
         class="bg-white rounded-2xl shadow-lg overflow-hidden relative hover:scale-105 transition-transform block fade-up fade-delay-<?= $delay ?>">
        <div class="relative">
          <img src="<?= $image ?>" 
               alt="<?= $name ?>" 
               class="w-full h-52 object-cover">

          <span class="absolute top-3 left-3 bg-primary text-white text-xs font-semibold px-3 py-1 rounded-lg">
            Available Now
          </span>

          <span class="absolute bottom-3 right-3 bg-black/80 text-white text-sm font-bold px-3 py-1 rounded-md">
            MAD <?= $price ?>/day
          </span>
        </div>

        <div class="p-5 text-left">
          <h4 class="text-lg font-semibold text-gray-900"><?= $name ?></h4>
          <p class="text-sm text-gray-500 mb-3"><?= $type ?> · <?= $year ?></p>
          
          <div class="flex flex-wrap gap-4 text-sm text-gray-700 items-center">
            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13l2-5h14l2 5M5 13v6a1 1 0 001 1h12a1 1 0 001-1v-6M7 16h.01M17 16h.01" />
              </svg>
              <?= $seats ?> Seats
            </span>

            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 2v2m0 16v2m9-9h2M2 11H0m2.93 10.07l1.42-1.42M19.07 4.93l1.42-1.42M4.93 4.93L3.51 3.51M19.07 19.07l1.42 1.42M12 8a4 4 0 100 8 4 4 0 000-8z" />
              </svg>
              <?= $transmission ?>
            </span>

            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 3h4a1 1 0 011 1v16a1 1 0 01-1 1h-4M8 21H4a1 1 0 01-1-1V4a1 1 0 011-1h4m4 18V3m0 18h4m-4-9h4" />
              </svg>
              <?= $fuel_type ?>
            </span>

            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.656 0 3-1.344 3-3S13.656 5 12 5 9 6.344 9 8s1.344 3 3 3z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-6-6.373-6-10a6 6 0 1112 0c0 3.627-6 10-6 10z" />
              </svg>
              <?= $location ?>
            </span>
          </div>
        </div>
      </a>
      <?php endforeach; else: ?>
        <p class="text-gray-500 text-center col-span-full fade-up fade-delay-4">
          No cars available at the moment.
        </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once('../includes/footer.php'); ?>
