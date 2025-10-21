<!-- ✅ Footer - Always at bottom -->
<footer class="bg-gray-900 text-gray-300 mt-auto py-10">
  <div class="container mx-auto py-8 px-6">
    <!-- Footer Content -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-6">
      
      <!-- About Section -->
      <div>
        <h3 class="text-white font-semibold text-lg mb-3">CarSahlal</h3>
        <p class="text-sm text-gray-400">
          Your trusted partner for premium car rentals in Morocco. Quality vehicles at affordable prices.
        </p>
      </div>

      <!-- Quick Links -->
      <div>
        <h3 class="text-white font-semibold text-lg mb-3">Quick Links</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="<?php echo $prefix ?? ''; ?>index.php" class="hover:text-primary transition">Home</a></li>
          <li><a href="<?php echo $prefix ?? ''; ?>pages/cars.php" class="hover:text-primary transition">Cars</a></li>
          <li><a href="<?php echo $prefix ?? ''; ?>pages/available_cars.php" class="hover:text-primary transition">Available Cars</a></li>
          <li><a href="#" class="hover:text-primary transition">Contact</a></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h3 class="text-white font-semibold text-lg mb-3">Contact Us</h3>
        <ul class="space-y-2 text-sm text-gray-400">
          <!-- Location Icon -->
          <li class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c1.656 0 3-1.344 3-3S13.656 5 12 5 9 6.344 9 8s1.344 3 3 3z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21s-6-6.373-6-10a6 6 0 1112 0c0 3.627-6 10-6 10z" />
            </svg>
            Agadir, Morocco
          </li>

          <!-- Phone Icon -->
          <li class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a2 2 0 011.894 1.447l1.05 4.2a2 2 0 01-.45 2.043l-2.2 2.2a16 16 0 006.586 6.586l2.2-2.2a2 2 0 012.043-.45l4.2 1.05A2 2 0 0121 17.72V21a2 2 0 01-2 2h-1C6.477 23 1 17.523 1 11V10a2 2 0 012-2h0z" />
            </svg>
            +212 6XX XXX XXX
          </li>

          <!-- Email Icon -->
          <li class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4-4m0 0l4 4m-4-4v12" />
            </svg>
            contact@carsahlal.com
          </li>
        </ul>
      </div>
    </div>

    <!-- Copyright -->
    <div class="border-t border-gray-700 pt-6 text-center">
      <p class="text-sm text-gray-400">
        © <?php echo date('Y'); ?> <span class="text-primary font-semibold">CarSahlal</span>. All Rights Reserved.
      </p>
    </div>
  </div>
</footer>

</body>
</html>
