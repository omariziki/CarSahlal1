<?php
require_once('../config/db.php'); // الاتصال بقاعدة البيانات

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // استرجاع المعطيات من الفورم
    $full_name       = trim($_POST['full_name']);
    $email           = trim($_POST['email']);
    $phone           = trim($_POST['phone']);
    $pickup_location = trim($_POST['pickup_location']);
    $pickup_date     = trim($_POST['pickup_date']);
    $return_date     = trim($_POST['return_date']);
    $car_name        = trim($_POST['car_name']);
    $daily_rate      = (float) $_POST['price'];
    $booking_date    = date('Y-m-d');

    // حساب عدد الأيام
    $days = (strtotime($return_date) - strtotime($pickup_date)) / (60 * 60 * 24);
    if ($days <= 0) {
        echo "<script>alert('⚠️ Return date must be after pickup date'); window.history.back();</script>";
        exit;
    }

    // المجموع الكلي
    $total_price = $days * $daily_rate;

    try {
        // إدخال البيانات في قاعدة البيانات
        $sql = "INSERT INTO bookings 
                (full_name, email, phone, pickup_location, pickup_date, return_date, car_name, daily_rate, total_price, booking_date)
                VALUES 
                (:full_name, :email, :phone, :pickup_location, :pickup_date, :return_date, :car_name, :daily_rate, :total_price, :booking_date)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':full_name' => $full_name,
            ':email' => $email,
            ':phone' => $phone,
            ':pickup_location' => $pickup_location,
            ':pickup_date' => $pickup_date,
            ':return_date' => $return_date,
            ':car_name' => $car_name,
            ':daily_rate' => $daily_rate,
            ':total_price' => $total_price,
            ':booking_date' => $booking_date
        ]);

        // عرض صفحة النجاح مع animation
        echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Booking Confirmed</title>
            <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
            <script src="https://cdn.jsdelivr.net/npm/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
        </head>
        <body class="bg-gray-50 flex flex-col items-center justify-center min-h-screen text-center p-6">

            <div class="bg-white p-10 rounded-2xl shadow-xl max-w-md w-full">
                <lottie-player src="https://assets9.lottiefiles.com/packages/lf20_jbrw3hcz.json" 
                               background="transparent" 
                               speed="1" 
                               style="width: 150px; height: 150px; margin: 0 auto;" 
                               autoplay>
                </lottie-player>

                <h1 class="text-3xl font-bold text-green-600 mt-4">Booking Confirmed!</h1>
                <p class="text-gray-600 mt-2">Thank you, ' . htmlspecialchars($full_name) . '. Your booking has been successfully registered.</p>
                <p class="text-gray-500 mt-4 text-sm">You will be redirected to the homepage shortly...</p>

                <div class="mt-6">
                    <a href="../index.php" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-full transition">
                        Back to Home
                    </a>
                </div>
            </div>

            <script>
                // إعادة التوجيه بعد 3 ثواني
                setTimeout(function() {
                    window.location.href = "../index.php";
                }, 3000);
            </script>

        </body>
        </html>
        ';
        exit;

    } catch (PDOException $e) {
        echo "<h3 style='color:red; text-align:center; margin-top:50px;'>❌ Database Error:</h3>";
        echo "<p style='text-align:center; color:#555;'>" . htmlspecialchars($e->getMessage()) . "</p>";
        exit;
    }

} else {
    echo "Invalid request method.";
}
?>
