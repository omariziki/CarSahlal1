<?php
// ✅ Detect if we're in pages folder or root
$in_pages = strpos($_SERVER['PHP_SELF'], '/pages/') !== false;
$prefix = $in_pages ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CarSahlal</title>

  <!-- ✅ Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- ✅ Tailwind Config -->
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

  <!-- ✅ Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/212619657342?text=Bonjour%20CarSahlal%2C%20est-ce%20que%20cette%20voiture%20est%20disponible%20%3F"
   target="_blank"
   class="fixed bottom-6 right-6 z-50 flex items-center justify-center bg-green-500 text-white rounded-full shadow-lg transition-all duration-300 animate-bounce-slow hover:scale-110 hover:bg-green-600">

  <!-- WhatsApp Icon -->
  <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="w-10 h-10 md:w-14 md:h-14">
    <path d="M12.04 2C6.53 2 2 6.48 2 11.99c0 2.11.56 4.07 1.62 5.82L2 22l4.35-1.6A9.97 9.97 0 0 0 12.04 22C17.55 22 22 17.52 22 12S17.55 2 12.04 2zm.02 18c-1.76 0-3.46-.48-4.94-1.38l-.35-.21-2.58.94.9-2.51-.23-.36A7.96 7.96 0 0 1 4 11.98c0-4.41 3.6-8 8.06-8s8.06 3.59 8.06 8-3.6 8.02-8.06 8.02zm4.42-5.77c-.24-.12-1.44-.71-1.66-.8-.22-.08-.38-.12-.54.12-.16.24-.62.8-.76.96-.14.16-.28.18-.52.06-.24-.12-1.01-.37-1.92-1.19-.71-.63-1.19-1.41-1.33-1.65-.14-.24-.02-.38.1-.5.1-.1.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.28-.74-1.76-.2-.48-.4-.4-.54-.4h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2.01 0 1.18.86 2.32.98 2.48.12.16 1.7 2.72 4.1 3.82 2.4 1.1 2.4.74 2.84.7.44-.04 1.4-.56 1.6-1.1.2-.54.2-1 .14-1.1-.06-.1-.22-.16-.46-.28z"/>
  </svg>
</a>

<!-- Custom Animation -->
<style>
  @keyframes bounce-slow {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-8px); }
  }
  .animate-bounce-slow {
    animation: bounce-slow 2.5s infinite ease-in-out;
  }

  /* Responsive Positioning and Size */
  @media (max-width: 768px) {
    a[href*="wa.me"] svg {
      width: 2.5rem; /* smaller icon */
      height: 2.5rem;
    }
    a[href*="wa.me"] {
      bottom: 4rem;
      right: 1rem;
      padding: 0.75rem;
    }
  }
</style>



<body class="flex flex-col min-h-screen font-sans">

<!-- ✅ Navbar -->
<header class="shadow-sm bg-white">
  <nav class="container mx-auto flex justify-between items-center py-4 px-6">
    <!-- Logo -->
    <a href="<?php echo $prefix; ?>index.php" class="flex items-center space-x-2">
      <img src="<?php echo $prefix; ?>assets/images/logo.png" alt="CarSahlal Logo" class="h-10 w-auto">
      <span class="text-2xl font-bold text-primary hidden sm:inline"></span>
    </a>

    <!-- Desktop Menu -->
    <ul class="hidden md:flex space-x-10 text-gray-800 font-medium text-lg">
      <li><a href="<?php echo $prefix; ?>index.php" class="hover:text-primary transition">Home</a></li>
      <li><a href="<?php echo $prefix; ?>pages/cars.php" class="hover:text-primary transition">Cars</a></li>
      <li><a href="<?php echo $prefix; ?>pages/about.php" class="hover:text-primary transition">About</a></li>
      <li><a href="<?php echo $prefix; ?>pages/contact.php" class="hover:text-primary transition">Contact</a></li>
    </ul>

    <!-- Mobile Hamburger -->
    <div class="md:hidden">
      <button id="menuBtn" class="text-gray-800 focus:outline-none">
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
            d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </nav>
</header>

<!-- Mobile Menu (Slide from Right) -->
<div id="mobileMenu" class="fixed top-0 right-0 h-full w-64 bg-white shadow-lg transform translate-x-full transition-transform duration-300 z-50">
  <ul class="flex flex-col items-start p-6 space-y-6 text-gray-800 font-medium text-lg">
    <li><a href="<?php echo $prefix; ?>index.php" class="flex items-center gap-2 hover:text-primary transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0l-7 7-7-7" />
      </svg>
      Home
    </a></li>
    <li><a href="<?php echo $prefix; ?>pages/cars.php" class="flex items-center gap-2 hover:text-primary transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13l2-5h14l2 5M5 13v6a1 1 0 001 1h12a1 1 0 001-1v-6M7 16h.01M17 16h.01" />
      </svg>
      Cars
    </a></li>
    <li><a href="<?php echo $prefix; ?>pages/my-bookings.php" class="flex items-center gap-2 hover:text-primary transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 0h.01M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
      </svg>
      My Bookings
    </a></li>
    <li><a href="#" class="flex items-center gap-2 hover:text-primary transition">
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-9 12V12" />
      </svg>
      Contact
    </a></li>
  </ul>
</div>

<script>
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');

menuBtn.addEventListener('click', () => {
  mobileMenu.classList.toggle('translate-x-full'); // slide in/out from right
});
</script>
