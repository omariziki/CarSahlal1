<?php
require_once('../config/db.php');
require_once('../includes/header.php');

$success = '';

if(isset($_POST['send_message'])) {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name  = htmlspecialchars($_POST['last_name']);
    $email      = htmlspecialchars($_POST['email']);
    $phone      = htmlspecialchars($_POST['phone']);
    $message    = htmlspecialchars($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO contacts (first_name, last_name, email, phone, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$first_name, $last_name, $email, $phone, $message]);

    $success = "Your message has been sent successfully!";
}
?>

<!-- ✅ AOS CSS CDN -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<section class="bg-gray-50 py-16">
  <div class="container mx-auto px-6">
    
    <!-- Header -->
    <div class="text-center mb-12" data-aos="fade-up">
      <h1 class="text-4xl font-bold text-gray-900 mb-3">Contact <span class="text-primary">Us</span></h1>
      <p class="text-gray-600 text-lg">We'll get back to you within 24 hours</p>
    </div>

    <div class="grid md:grid-cols-2 gap-12">
      
      <!-- Contact Form -->
      <div class="bg-white p-8 rounded-2xl shadow hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6">Send us a message</h2>

        <form action="" method="POST" class="space-y-5">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
              <input type="text" name="first_name" placeholder="Enter your first name" required
                     class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
              <input type="text" name="last_name" placeholder="Enter your last name" required
                     class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" placeholder="Enter your email address" required
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (Optional)</label>
            <input type="text" name="phone" placeholder="+212 6XX XXX XXX"
                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
            <textarea name="message" rows="4" placeholder="Tell us about your rental needs..."
                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-primary outline-none" required></textarea>
          </div>

          <button type="submit" name="send_message"
                  class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition">
            Send Message
          </button>

          <!-- ✅ Success Message -->
          <?php if($success): ?>
            <p class="text-green-600 font-semibold mt-3"><?= $success ?></p>
          <?php endif; ?>
        </form>
      </div>

      <!-- Contact Info -->
      <div class="space-y-8" data-aos="fade-up" data-aos-delay="200">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Get in Touch</h2>

        <div class="flex items-start space-x-4 bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3l2 5-2 1a11 11 0 005 5l1-2 5 2v3a2 2 0 01-2 2h-1C8.268 21 3 15.732 3 9V8a2 2 0 012-2z" />
          </svg>
          <div>
            <h3 class="font-semibold text-gray-900">Call Us</h3>
            <p class="text-primary font-medium">+212 6XX XXX XXX</p>
            <p class="text-gray-500 text-sm">Available 24/7 for bookings and support</p>
          </div>
        </div>

        <div class="flex items-start space-x-4 bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12h.01M12 12h.01M8 12h.01M3 8l9 6 9-6M21 8v10a2 2 0 01-2 2H5a2 2 0 01-2-2V8" />
          </svg>
          <div>
            <h3 class="font-semibold text-gray-900">Email Us</h3>
            <p class="text-primary font-medium">contact@carsahlal.com</p>
            <p class="text-gray-500 text-sm">Quick response within a few hours</p>
          </div>
        </div>

        <div class="flex items-start space-x-4 bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 22s8-7.58 8-13a8 8 0 10-16 0c0 5.42 8 13 8 13z" />
          </svg>
          <div>
            <h3 class="font-semibold text-gray-900">Visit Us</h3>
            <p class="text-primary font-medium">Tamraght</p>
            <p class="text-gray-500 text-sm">Agadir, Morocco</p>
            <p class="text-gray-500 text-sm">Open daily from 8:00 AM to 8:00 PM</p>
          </div>
        </div>

        <div class="flex items-start space-x-4 bg-white p-5 rounded-2xl shadow hover:shadow-lg transition">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <div>
            <h3 class="font-semibold text-gray-900">Business Hours</h3>
            <p class="text-primary font-medium">Monday - Sunday</p>
            <p class="text-gray-500 text-sm">8:00 AM - 8:00 PM</p>
            <p class="text-gray-500 text-sm">Emergency Assistance: 24/7 Available</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ✅ AOS JS CDN -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 800,
    once: true,
  });
</script>

<?php require_once('../includes/footer.php'); ?>
