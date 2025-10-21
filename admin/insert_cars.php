<?php
require_once('../config/db.php'); // ← المسار الصحيح نحو ملف الاتصال

$cars = [
  [
    'name' => 'Dacia Logan',
    'type' => 'SUV',
    'year' => 2023,
    'price' => 300,
    'image' => '../assets/images/dacia_logan.jpg',
    'seats' => 4,
    'fuel' => 'Hybrid',
    'transmission' => 'Semi-Automatic',
    'location' => 'New York',
    'description' => 'The Dacia Logan is a practical and efficient SUV perfect for city and travel use.',
    'features' => ['Bluetooth', 'GPS', 'Rear View Mirror', 'Heated Seats']
  ],
  [
    'name' => 'Toyota Corolla',
    'type' => 'Sedan',
    'year' => 2021,
    'price' => 180,
    'image' => '../assets/images/renault_clio5.png',
    'seats' => 4,
    'fuel' => 'Diesel',
    'transmission' => 'Automatic',
    'location' => 'Casablanca',
    'description' => 'Reliable and fuel-efficient, the Toyota Corolla is perfect for daily commutes and long trips.',
    'features' => ['Air Conditioning', 'Bluetooth', 'USB Ports', 'Safety Airbags']
  ],
  [
    'name' => 'Peugeot 208',
    'type' => 'Hatchback',
    'year' => 2022,
    'price' => 249,
    'image' => '../assets/images/peugeot_208.png',
    'seats' => 5,
    'fuel' => 'Gasoline',
    'transmission' => 'Manual',
    'location' => 'Agadir',
    'description' => 'The Peugeot 208 offers comfort, agility, and modern design — perfect for city driving.',
    'features' => ['Air Conditioning', 'Bluetooth', 'Cruise Control', 'Parking Sensors']
  ],
  [
    'name' => 'Opel Corsa',
    'type' => 'Sedan',
    'year' => 2021,
    'price' => 180,
    'image' => '../assets/images/opel-corsa.png',
    'seats' => 4,
    'fuel' => 'Diesel',
    'transmission' => 'Automatic',
    'location' => 'Casablanca',
    'description' => 'The Opel Corsa is a compact and efficient car, ideal for city driving with modern features.',
    'features' => ['Touchscreen Display', 'Parking Assist', 'Climate Control', 'LED Lights']
  ],
  [
    'name' => 'CUPRA',
    'type' => 'Sports',
    'year' => 2023,
    'price' => 180,
    'image' => '../assets/images/cupra.avif',
    'seats' => 4,
    'fuel' => 'Gasoline',
    'transmission' => 'Automatic',
    'location' => 'Casablanca',
    'description' => 'The CUPRA delivers sporty performance with bold design and cutting-edge technology.',
    'features' => ['Sport Mode', 'Digital Cockpit', 'Adaptive Cruise Control', 'Premium Audio']
  ],
  [
    'name' => 'Audi Q8',
    'type' => 'SUV',
    'year' => 2024,
    'price' => 500,
    'image' => '../assets/images/Audi-Q8.png',
    'seats' => 5,
    'fuel' => 'Hybrid',
    'transmission' => 'Automatic',
    'location' => 'Marrakech',
    'description' => 'The Audi Q8 combines luxury, technology, and performance in a stunning SUV package.',
    'features' => ['Virtual Cockpit', 'Matrix LED Lights', 'Quattro AWD', 'Bang & Olufsen Sound']
  ],
  [
    'name' => 'Hyundai Accent',
    'type' => 'Luxury',
    'year' => 2023,
    'price' => 400,
    'image' => '../assets/images/hyundai_accent.png',
    'seats' => 5,
    'fuel' => 'Hybrid',
    'transmission' => 'Automatic',
    'location' => 'Rabat',
    'description' => 'The Hyundai Accent offers exceptional comfort and reliability with modern luxury features.',
    'features' => ['SmartSense Safety', 'Apple CarPlay', 'Android Auto', 'Lane Keep Assist']
  ],
  [
    'name' => 'Hyundai Tucson',
    'type' => 'SUV',
    'year' => 2024,
    'price' => 600,
    'image' => '../assets/images/hyundai-tucson.avif',
    'seats' => 5,
    'fuel' => 'Gasoline',
    'transmission' => 'Automatic',
    'location' => 'Casablanca',
    'description' => 'The Hyundai Tucson redefines the modern SUV with bold styling and advanced technology.',
    'features' => ['Panoramic Sunroof', 'Wireless Charging', '360° Camera', 'Premium Interior']
  ],
  [
    'name' => 'Porsche Macan',
    'type' => 'Crossover',
    'year' => 2022,
    'price' => 270,
    'image' => '../assets/images/Porsche-Macan.png',
    'seats' => 5,
    'fuel' => 'Diesel',
    'transmission' => 'Automatic',
    'location' => 'Tangier',
    'description' => 'The Porsche Macan delivers exhilarating performance with the practicality of an SUV.',
    'features' => ['Sport Chrono Package', 'PCM Navigation', 'Bose Sound', 'Porsche Active Suspension']
  ]
];

$sql = "INSERT INTO cars (name, type, year, price, image, seats, fuel, transmission, location, description, features)
        VALUES (:name, :type, :year, :price, :image, :seats, :fuel, :transmission, :location, :description, :features)";

$stmt = $pdo->prepare($sql);

foreach ($cars as $car) {
    $stmt->execute([
        ':name' => $car['name'],
        ':type' => $car['type'],
        ':year' => $car['year'],
        ':price' => $car['price'],
        ':image' => $car['image'],
        ':seats' => $car['seats'],
        ':fuel' => $car['fuel'],
        ':transmission' => $car['transmission'],
        ':location' => $car['location'],
        ':description' => $car['description'],
        ':features' => json_encode($car['features'])
    ]);
    echo "✅ Inserted: {$car['name']} <br>";
}
?>
