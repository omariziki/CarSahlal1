<?php
require_once('../config/db.php');
require_once('../includes/header.php');
?>

<section class="bg-gray-50 py-16">
  <div class="container mx-auto px-6 text-center">
    <h1 class="text-4xl font-bold text-gray-900 mb-4 animate-fade-up">About <span class="text-primary">CarSahlal</span></h1>
    <p class="text-gray-600 mb-12 text-lg animate-fade-up animate-delay-200">
      We are dedicated to providing luxury cars for rent with ease and reliability. Your journey, our passion!
    </p>

    <!-- Our Mission, Vision, Values -->
    <div class="grid md:grid-cols-3 gap-10 text-left">
      <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition animate-fade-up animate-delay-400">
        <div class="text-4xl mb-4 text-primary">
          <!-- Rocket Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-5l3-3 3 3v5m4-4a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h2 class="text-xl font-semibold mb-2">Our Mission</h2>
        <p class="text-gray-600">
          To make luxury car rentals simple, accessible, and trustworthy for every traveler.
        </p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition animate-fade-up animate-delay-600">
        <div class="text-4xl mb-4 text-primary">
          <!-- Diamond Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l7 10-7 10-7-10 7-10z" />
          </svg>
        </div>
        <h2 class="text-xl font-semibold mb-2">Our Vision</h2>
        <p class="text-gray-600">
          To be the top platform for premium car rentals across Morocco, delivering seamless experiences.
        </p>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition animate-fade-up animate-delay-800">
        <div class="text-4xl mb-4 text-primary">
          <!-- Handshake Icon -->
          <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7l6 6m0 0l6-6M9 13l0 8m0 0l6-6m0 0l6 6" />
          </svg>
        </div>
        <h2 class="text-xl font-semibold mb-2">Our Values</h2>
        <p class="text-gray-600">
          Trust, Transparency, and Excellence. Your satisfaction drives us forward.
        </p>
      </div>
    </div>

    <!-- Team Section -->
    <div class="mt-16 animate-fade-up animate-delay-1000">
      <h2 class="text-3xl font-bold text-gray-900 mb-8">Meet Our Team</h2>
      <div class="flex flex-wrap justify-center gap-8">
        <!-- Team Member Example -->
        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition w-72 text-center animate-fade-up animate-delay-1200">
          <img src="../assets/images/team1.png" alt="Team Member" class="w-24 h-24 mx-auto rounded-full object-cover mb-4">
          <h3 class="font-semibold text-lg mb-1">Omar-Iziki</h3>
          <p class="text-gray-500 text-sm mb-2">Founder & CEO</p>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow hover:shadow-lg transition w-72 text-center animate-fade-up animate-delay-1400">
          <img src="../assets/images/team2.webp" alt="Team Member" class="w-24 h-24 mx-auto rounded-full object-cover mb-4">
          <h3 class="font-semibold text-lg mb-1">Mehdi Sekoutti</h3>
          <p class="text-gray-500 text-sm mb-2">Operations Manager</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once('../includes/footer.php'); ?>

<!-- ✅ Tailwind Custom Animations -->
<style>
  .animate-fade-up {
    opacity: 0;
    transform: translateY(20px);
    animation: fadeUp 0.8s forwards;
  }
  .animate-delay-200 { animation-delay: 0.2s; }
  .animate-delay-400 { animation-delay: 0.4s; }
  .animate-delay-600 { animation-delay: 0.6s; }
  .animate-delay-800 { animation-delay: 0.8s; }
  .animate-delay-1000 { animation-delay: 1s; }
  .animate-delay-1200 { animation-delay: 1.2s; }
  .animate-delay-1400 { animation-delay: 1.4s; }

  @keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
  }
</style>
