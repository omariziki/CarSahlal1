<?php
require_once('includes/header.php');
require_once('config/db.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CarSahlal - Luxury Cars on Rent</title>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Tailwind Config -->
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: '#dc2626',
          },
          fontFamily: {
            sans: ['Poppins', 'sans-serif'],
          },
        },
      },
    }
  </script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- Animations -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      scroll-behavior: smooth;
    }

    /* Fade-in animation */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-in {
      opacity: 0;
      animation: fadeInUp 1s ease forwards;
    }

    .fade-delay-1 { animation-delay: 0.2s; }
    .fade-delay-2 { animation-delay: 0.4s; }
    .fade-delay-3 { animation-delay: 0.6s; }
    .fade-delay-4 { animation-delay: 0.8s; }

    /* Smooth hover */
    .card-hover:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    /* Smooth image zoom */
    .zoom-img {
      transition: transform 0.6s ease;
    }

    .zoom-img:hover {
      transform: scale(1.05);
    }
  </style>
</head>
<body class="font-sans bg-white text-gray-800">

  <!-- Hero Section -->
  <section class="bg-gray-50 fade-in fade-delay-1">
    <div class="container mx-auto flex flex-col md:flex-row items-center py-12 px-6">
      <div class="flex-1 mb-8 md:mb-0">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 text-gray-900">Luxury Cars on Rent</h1>
        <p class="text-gray-600 mb-6">Find and rent your dream car easily with <span class="text-primary font-semibold">CarSahlal</span>.</p>
        <a href="#" class="px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-red-700 transition">Book Now</a>
      </div>
      <div class="flex-1">
        <img src="assets/images/opel-corsa.png" class="rounded-t-lg w-full h-66 object-cover zoom-img" alt="Opel Corsa 2023">
      </div>
    </div>
  </section>

  <!-- Featured Vehicles -->
  <section class="py-16 fade-in fade-delay-2">
    <div class="container mx-auto px-6 text-center">
      <h2 class="text-3xl font-semibold mb-10 text-gray-900">Featured Vehicles</h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        
        <!-- Car Card -->
        <div class="border rounded-lg shadow card-hover transition">
          <img src="assets/images/peugeot_208.png" class="rounded-t-lg w-full h-56 object-cover zoom-img" alt="Peugeot 208 2023">
          <div class="p-4">
            <h3 class="text-xl font-semibold">Peugeot 208</h3>
            <p class="text-gray-600 mb-2">From MAD249/day</p>
            <a href="#" class="text-primary font-medium hover:underline">View Details</a>
          </div>
        </div>

        <div class="border rounded-lg shadow card-hover transition">
          <img src="assets/images/renault_clio5.png" class="rounded-t-lg w-full h-56 object-cover zoom-img" alt="Renault Clio 5 2023">
          <div class="p-4">
            <h3 class="text-xl font-semibold">Renault Clio5</h3>
            <p class="text-gray-600 mb-2">From MAD299/day</p>
            <a href="#" class="text-primary font-medium hover:underline">View Details</a>
          </div>
        </div>

        <div class="border rounded-lg shadow card-hover transition">
          <img src="assets/images/dacia_logan.jpg" class="rounded-t-lg w-full h-56 object-cover zoom-img" alt="Dacia Logan 2023">
          <div class="p-4">
            <h3 class="text-xl font-semibold">Dacia Logan</h3>
            <p class="text-gray-600 mb-2">From MAD279/day</p>
            <a href="#" class="text-primary font-medium hover:underline">View Details</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- List Your Car Section -->
  <section class="bg-gray-50 py-16 fade-in fade-delay-3">
    <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
      <div class="flex-1">
        <h2 class="text-3xl md:text-4xl font-semibold mb-4 text-gray-900">Do You Own a Luxury Car?</h2>
        <p class="text-gray-600 mb-4">
          Monetize your vehicle effortlessly by listing it on <span class="text-primary font-medium">CarSahlal</span>.
        </p>
        <p class="text-gray-600 mb-6">
          We take care of insurance, driver verification, and secure payments — so you can earn passive income, stress-free.
        </p>
        <a href="#" class="px-6 py-3 bg-primary text-white font-semibold rounded-lg hover:bg-red-700 transition">
          List Your Car
        </a>
      </div>
      <div class="flex-1">
        <img src="assets/images/cupra.avif" class="rounded-t-lg w-full h-66 object-cover zoom-img" alt="CUPRA 2025"> 
      </div>
    </div>
  </section>

  <!-- What Our Customers Say -->
  <section class="bg-white py-20 text-center fade-in fade-delay-4">
    <h2 class="text-3xl font-bold text-gray-900 mb-4">What Our Customers Say</h2>
    <p class="text-gray-600 mb-12">
      Discover why travelers trust <span class="text-primary font-semibold">CarSahlal</span> for their car rentals.
    </p>

    <div class="flex justify-center gap-8 flex-wrap max-w-6xl mx-auto">
      <!-- Customer Card -->
      <div class="bg-gray-50 border rounded-2xl p-8 w-80 shadow-sm card-hover fade-in fade-delay-1">
        <img src="assets/images/girl1.jpg" class="w-16 h-16 rounded-full mx-auto mb-4 object-cover" alt="customer">
        <h4 class="font-semibold text-gray-900">Lamyaa Khatibi</h4>
        <p class="text-gray-500 text-sm mb-2">Agadir</p>
        <div class="text-primary mb-2 text-lg">★★★★★</div>
        <p class="text-gray-600 text-sm italic">“I've rented cars from various companies, but the experience with CarSahlal was exceptional.”</p>
      </div>

      <div class="bg-gray-50 border rounded-2xl p-8 w-80 shadow-sm card-hover fade-in fade-delay-2">
        <img src="assets/images/man1.jpg" class="w-16 h-16 rounded-full mx-auto mb-4 object-cover" alt="customer">
        <h4 class="font-semibold text-gray-900">Mhamed Boukous</h4>
        <p class="text-gray-500 text-sm mb-2">Agadir</p>
        <div class="text-primary mb-2 text-lg">★★★★★</div>
        <p class="text-gray-600 text-sm italic">“CarSahlal made my trip so much easier. The car was delivered to my door, and the service was fantastic!”</p>
      </div>

      <div class="bg-gray-50 border rounded-2xl p-8 w-80 shadow-sm card-hover fade-in fade-delay-3">
        <img src="assets/images/girl2.jpg" class="w-16 h-16 rounded-full mx-auto mb-4 object-cover" alt="customer">
        <h4 class="font-semibold text-gray-900">Hakima Qamari</h4>
        <p class="text-gray-500 text-sm mb-2">Casablanca</p>
        <div class="text-primary mb-2 text-lg">★★★★★</div>
        <p class="text-gray-600 text-sm italic">“I highly recommend CarSahlal! Great service and top-quality vehicles.”</p>
      </div>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>
</body>
</html>
