<?php

@include 'config.php';

// Available images in flowers folder
$flower_images = [
    'beach florist.jpg',
    'bloomnation.jpg',
    'cottage rose.jpg',
    'fun bloomnation.jpg',
    'lavendor rose.jpg',
    'pink bouquet.jpg',
    'pink queen rose.jpg',
    'pink roses.jpg',
    'red tulipa.jpg',
    'white bouquet.jpg',
    'yellow queen rose.jpg',
    'yellow tulipa.jpg'
];

// Sample products with names matching available images
$products = [
    ['name' => 'beach florist', 'price' => 35, 'details' => 'Beautiful beach themed flower arrangement', 'image' => 'beach florist.jpg'],
    ['name' => 'bloomnation', 'price' => 40, 'details' => 'Premium bloomnation collection', 'image' => 'bloomnation.jpg'],
    ['name' => 'cottage rose', 'price' => 28, 'details' => 'Classic cottage style rose bouquet', 'image' => 'cottage rose.jpg'],
    ['name' => 'fun bloomnation', 'price' => 45, 'details' => 'Colorful and fun bloomnation mix', 'image' => 'fun bloomnation.jpg'],
    ['name' => 'lavendor rose', 'price' => 32, 'details' => 'Lavender and rose combination', 'image' => 'lavendor rose.jpg'],
    ['name' => 'pink bouquet', 'price' => 30, 'details' => 'Beautiful pink flower bouquet', 'image' => 'pink bouquet.jpg'],
    ['name' => 'pink queen rose', 'price' => 38, 'details' => 'Premium pink queen roses', 'image' => 'pink queen rose.jpg'],
    ['name' => 'pink roses', 'price' => 25, 'details' => 'Fresh pink roses collection', 'image' => 'pink roses.jpg'],
    ['name' => 'red tulipa', 'price' => 22, 'details' => 'Stunning red tulips', 'image' => 'red tulipa.jpg'],
    ['name' => 'white bouquet', 'price' => 33, 'details' => 'Elegant white flower arrangement', 'image' => 'white bouquet.jpg'],
    ['name' => 'yellow queen rose', 'price' => 36, 'details' => 'Beautiful yellow queen roses', 'image' => 'yellow queen rose.jpg'],
    ['name' => 'yellow tulipa', 'price' => 20, 'details' => 'Bright yellow tulip flowers', 'image' => 'yellow tulipa.jpg'],
];

echo "<h2>Adding/Updating Products...</h2>";
echo "<hr>";

$added = 0;
$updated = 0;

// Add or update products in database
foreach($products as $product) {
    // Check if product already exists
    $check = mysqli_query($conn, "SELECT id FROM `products` WHERE name = '".$product['name']."'") or die('query failed');
    
    if(mysqli_num_rows($check) == 0) {
        // Insert new product
        $insert = mysqli_query($conn, "INSERT INTO `products`(name, details, price, image) VALUES('".$product['name']."', '".$product['details']."', '".$product['price']."', '".$product['image']."')") or die('query failed');
        
        if($insert) {
            echo "✅ Added: <b>" . $product['name'] . "</b> - Image: " . $product['image'] . "<br>";
            $added++;
        }
    } else {
        // Update existing product
        $update = mysqli_query($conn, "UPDATE `products` SET image = '".$product['image']."', details = '".$product['details']."', price = '".$product['price']."' WHERE name = '".$product['name']."'") or die('query failed');
        
        if($update) {
            echo "🔄 Updated: <b>" . $product['name'] . "</b> - Image: " . $product['image'] . "<br>";
            $updated++;
        }
    }
}

echo "<hr>";
echo "<h3 style='color: green;'>✨ Setup Complete!</h3>";
echo "<p>Added: <b>" . $added . "</b> products</p>";
echo "<p>Updated: <b>" . $updated . "</b> products</p>";
echo "<p><a href='home.php' style='padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px; display: inline-block;'>➡️ Go to Home Page</a></p>";

?>
