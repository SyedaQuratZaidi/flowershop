<?php
@include 'config.php';

// Direct insert into database
$sql_queries = [
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('beach florist', 'Beautiful beach themed flower arrangement', 35, 'beach florist.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('bloomnation', 'Premium bloomnation collection', 40, 'bloomnation.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('cottage rose', 'Classic cottage style rose bouquet', 28, 'cottage rose.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('fun bloomnation', 'Colorful and fun bloomnation mix', 45, 'fun bloomnation.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('lavendor rose', 'Lavender and rose combination', 32, 'lavendor rose.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('pink bouquet', 'Beautiful pink flower bouquet', 30, 'pink bouquet.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('pink queen rose', 'Premium pink queen roses', 38, 'pink queen rose.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('pink roses', 'Fresh pink roses collection', 25, 'pink roses.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('red tulipa', 'Stunning red tulips', 22, 'red tulipa.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('white bouquet', 'Elegant white flower arrangement', 33, 'white bouquet.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('yellow queen rose', 'Beautiful yellow queen roses', 36, 'yellow queen rose.jpg')",
    "INSERT IGNORE INTO `products`(name, details, price, image) VALUES('yellow tulipa', 'Bright yellow tulip flowers', 20, 'yellow tulipa.jpg')",
];

$count = 0;
foreach($sql_queries as $query) {
    if(mysqli_query($conn, $query)) {
        $count++;
    }
}

// Show all products
$result = mysqli_query($conn, "SELECT id, name, image, price FROM `products`");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Products Added</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #667eea; color: white; }
        img { max-width: 100px; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h2 class="success">✅ Products Added: <?php echo mysqli_num_rows($result); ?></h2>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Image File</th>
            <th>Price</th>
            <th>Image Preview</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['image']; ?></td>
            <td>$<?php echo $row['price']; ?>/-</td>
            <td><img src="flowers/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>"></td>
        </tr>
        <?php } ?>
    </table>
    
    <p style="margin-top: 20px;">
        <a href="home.php" style="padding: 10px 20px; background: #667eea; color: white; text-decoration: none; border-radius: 5px;">Go to Home</a>
    </p>
</body>
</html>
