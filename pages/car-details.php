<?php
require_once('../config/db.php');
require_once('../includes/header.php');

// Get car ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<p class='text-center text-gray-600 mt-20'>Car not found.</p>";
    require_once('../includes/footer.php');
    exit;
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    echo "<p class='text-center text-gray-600 mt-20'>Car not found.</p>";
    require_once('../includes/footer.php');
    exit;
}

// Fix image path
$rawImage = trim($car['image'] ?? '');
if ($rawImage === '') {
    $image = '../assets/images/default.png';
} elseif (str_starts_with($rawImage, '../assets/') || str_starts_with($rawImage, 'assets/')) {
    $image = $rawImage;
} else {
    $image = '../assets/images/' . $rawImage;
}
?>

<section class="bg-gray-50 py-16" id="carDetailsSection">
  <div class="container mx-auto px-6">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden grid md:grid-cols-2 gap-10 p-6">

      <!-- Left: Car Image -->
      <div class="relative">
        <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($car['name']) ?>" class="w-full h-96 object-cover rounded-xl">
        <span class="absolute top-4 left-4 bg-primary text-white text-xs font-semibold px-3 py-1 rounded-lg">Available Now</span>
        <span class="absolute bottom-4 right-4 bg-black/80 text-white text-sm font-bold px-3 py-1 rounded-md">
          MAD <?= htmlspecialchars($car['price']) ?>/day
        </span>
      </div>


      <!-- Right: Car Details -->
      <div class="text-left flex flex-col justify-between">
        <div>
          <h2 class="text-3xl font-bold text-gray-900 mb-2"><?= htmlspecialchars($car['name']) ?></h2>
          <p class="text-gray-500 text-sm mb-4"><?= htmlspecialchars($car['type']) ?> · <?= htmlspecialchars($car['year']) ?></p>

          <div class="flex flex-wrap gap-4 text-sm text-gray-700 items-center mb-6">

          
            <!-- Seats -->
            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13l2-5h14l2 5M5 13v6a1 1 0 001 1h12a1 1 0 001-1v-6M7 16h.01M17 16h.01" />
              </svg>
              <?= htmlspecialchars($car['seats']) ?> Seats
            </span>

            <!-- Transmission -->
            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 2v2m0 16v2m9-9h2M2 11H0m2.93 10.07l1.42-1.42M19.07 4.93l1.42-1.42M4.93 4.93L3.51 3.51M19.07 19.07l1.42 1.42M12 8a4 4 0 100 8 4 4 0 000-8z" />
              </svg>
              <?= htmlspecialchars($car['transmission']) ?>
            </span>

            <!-- Fuel Type -->
            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 3h4a1 1 0 011 1v16a1 1 0 01-1 1h-4M8 21H4a1 1 0 01-1-1V4a1 1 0 011-1h4m4 18V3m0 18h4m-4-9h4" />
              </svg>
              <?= htmlspecialchars($car['fuel_type'] ?? 'N/A') ?>
            </span>

            <!-- Location -->
            <span class="flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.656 0 3-1.344 3-3S13.656 5 12 5 9 6.344 9 8s1.344 3 3 3z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-6-6.373-6-10a6 6 0 1112 0c0 3.627-6 10-6 10z" />
              </svg>
              <?= htmlspecialchars($car['location']) ?>
            </span>
          </div>

          <p class="text-gray-600 leading-relaxed mb-6"><?= nl2br(htmlspecialchars($car['description'] ?? 'No description available.')) ?></p>

          <!-- Features -->
          <?php
          $features = json_decode($car['features'] ?? '[]', true);
          if (!empty($features)): ?>
            <h3 class="text-lg font-semibold text-gray-900 mb-3">Features</h3>
            <ul class="grid grid-cols-2 gap-2 text-gray-700">
              <?php foreach ($features as $feature): ?>
                <li class="flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <?= htmlspecialchars($feature) ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <!-- Booking Button -->
        <div class="mt-6">
          <button onclick="showBookingForm()" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-full transition-all">
            Book Now
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Booking Modal -->
<section id="bookingFormSection" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 hidden p-6">
  <div class="bg-white rounded-2xl shadow-xl max-w-3xl w-full overflow-y-auto max-h-[90vh]">
    <div class="p-8 relative">
      <button onclick="showCarDetails()" class="absolute top-4 right-4 text-gray-600 hover:text-gray-900">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>

      <h2 class="text-3xl font-bold text-gray-900 mb-4">Booking Information</h2>

      <form action="process_booking.php" method="POST" class="space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label class="block text-gray-700 font-medium mb-2">Car Name</label>
            <input type="text" name="car_name" value="<?= htmlspecialchars($car['name']) ?>" readonly class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100 cursor-not-allowed">
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-2">Daily Rate (MAD)</label>
            <input type="text" name="price" value="<?= htmlspecialchars($car['price']) ?>" readonly class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100 cursor-not-allowed">
          </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label class="block text-gray-700 font-medium mb-2">Full Name</label>
            <input type="text" name="full_name" required placeholder="Enter your full name" class="w-full border border-gray-300 rounded-lg px-4 py-3">
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-2">Email Address</label>
            <input type="email" name="email" required placeholder="Enter your email" class="w-full border border-gray-300 rounded-lg px-4 py-3">
          </div>
        </div>

        <div>
          <label class="block text-gray-700 font-medium mb-2">Phone Number</label>
          <input type="tel" name="phone" required placeholder="+212 6XX XXX XXX" class="w-full border border-gray-300 rounded-lg px-4 py-3">
        </div>

        <!-- New Pickup Location -->
        <div>
          <label class="block text-gray-700 font-medium mb-2">Pickup Location</label>
          <select name="pickup_location" required class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white">
            <option value="">Select pickup location</option>
            <option value="Agadir">Agadir</option>
            <option value="Taghazout">Taghazout</option>
            <option value="Tamraght">Tamraght</option>
            <option value="Awrir">Awrir</option>
          </select>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
          <div>
            <label class="block text-gray-700 font-medium mb-2">Pickup Date</label>
            <input type="date" name="pickup_date" id="pickupDate" required class="w-full border border-gray-300 rounded-lg px-4 py-3">
          </div>
          <div>
            <label class="block text-gray-700 font-medium mb-2">Return Date</label>
            <input type="date" name="return_date" id="returnDate" required class="w-full border border-gray-300 rounded-lg px-4 py-3">
            <p class="text-sm text-red-500 mt-1" id="dateWarning"></p>
          </div>
        </div>

        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
          <h4 class="font-bold text-gray-900 mb-4">Booking Summary</h4>
          <div class="space-y-2">
            <div class="flex justify-between">
              <span class="text-gray-600">Number of Days:</span>
              <span class="font-semibold text-gray-900" id="totalDays">-</span>
            </div>
            <div class="flex justify-between text-lg font-bold mt-2">
              <span>Total Price:</span>
              <span class="text-primary" id="totalPrice">MAD -</span>
            </div>
          </div>
        </div>

        <div class="flex gap-4">
          <button type="button" onclick="showCarDetails()" class="flex-1 border-2 border-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-50">Cancel</button>
          <button type="submit" class="flex-1 bg-primary text-white py-3 rounded-lg hover:bg-red-700">Confirm Booking</button>
        </div>
      </form>
    </div>
  </div>
</section>


<script>
function showBookingForm() {
  document.getElementById('bookingFormSection').classList.remove('hidden');
  calculateTotal();
}

function showCarDetails() {
  document.getElementById('bookingFormSection').classList.add('hidden');
}

function calculateTotal() {
  const pickupDate = document.getElementById('pickupDate');
  const returnDate = document.getElementById('returnDate');
  const totalDays = document.getElementById('totalDays');
  const totalPrice = document.getElementById('totalPrice');
  const pricePerDay = <?= $car['price'] ?>;
  
  function updateTotal() {
    if (pickupDate.value && returnDate.value) {
      const start = new Date(pickupDate.value);
      const end = new Date(returnDate.value);
      const diff = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
      if (diff > 0) {
        totalDays.textContent = diff;
        totalPrice.textContent = 'MAD ' + diff * pricePerDay;
      } else {
        totalDays.textContent = '-';
        totalPrice.textContent = 'MAD -';
      }
    }
  }

  pickupDate.addEventListener('change', updateTotal);
  returnDate.addEventListener('change', updateTotal);
}
</script>

<?php require_once('../includes/footer.php'); ?>
