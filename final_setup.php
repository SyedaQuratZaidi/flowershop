<?php
@include 'config.php';

// Clear existing products (optional - comment out if you want to keep them)
// mysqli_query($conn, "DELETE FROM `products`");

// Products matching available images in flowers folder
$products = [
    ['name' => 'beach florist', 'image' => 'beach florist.jpg', 'price' => 35, 'details' => 'Beautiful beach themed flower arrangement'],
    ['name' => 'bloomnation', 'image' => 'bloomnation.jpg', 'price' => 40, 'details' => 'Premium bloomnation collection'],
    ['name' => 'cottage rose', 'image' => 'cottage rose.jpg', 'price' => 28, 'details' => 'Classic cottage style rose bouquet'],
    ['name' => 'fun bloomnation', 'image' => 'fun bloomnation.jpg', 'price' => 45, 'details' => 'Colorful and fun bloomnation mix'],
    ['name' => 'lavendor rose', 'image' => 'lavendor rose.jpg', 'price' => 32, 'details' => 'Lavender and rose combination'],
    ['name' => 'pink bouquet', 'image' => 'pink bouquet.jpg', 'price' => 30, 'details' => 'Beautiful pink flower bouquet'],
    ['name' => 'pink queen rose', 'image' => 'pink queen rose.jpg', 'price' => 38, 'details' => 'Premium pink queen roses'],
    ['name' => 'pink roses', 'image' => 'pink roses.jpg', 'price' => 25, 'details' => 'Fresh pink roses collection'],
    ['name' => 'red tulipa', 'image' => 'red tulipa.jpg', 'price' => 22, 'details' => 'Stunning red tulips'],
    ['name' => 'white bouquet', 'image' => 'white bouquet.jpg', 'price' => 33, 'details' => 'Elegant white flower arrangement'],
    ['name' => 'yellow queen rose', 'image' => 'yellow queen rose.jpg', 'price' => 36, 'details' => 'Beautiful yellow queen roses'],
    ['name' => 'yellow tulipa', 'image' => 'yellow tulipa.jpg', 'price' => 20, 'details' => 'Bright yellow tulip flowers'],
];

$added = 0;
$updated = 0;

foreach($products as $product) {
    $name = $product['name'];
    $image = $product['image'];
    $price = $product['price'];
    $details = $product['details'];
    
    // Check if exists
    $check = mysqli_query($conn, "SELECT id FROM `products` WHERE name = '$name'");
    
    if(mysqli_num_rows($check) > 0) {
        // Update
        mysqli_query($conn, "UPDATE `products` SET image = '$image', price = '$price', details = '$details' WHERE name = '$name'");
        $updated++;
    } else {
        // Insert
        mysqli_query($conn, "INSERT INTO `products`(name, image, price, details) VALUES('$name', '$image', '$price', '$details')");
        $added++;
    }
}

// Get all products
$all = mysqli_query($conn, "SELECT * FROM `products` ORDER BY id DESC");
$total = mysqli_num_rows($all);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Products Setup</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            margin: 20px; 
            background: #f5f5f5;
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 { 
            color: #667eea; 
            margin-bottom: 20px;
            text-align: center;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        .stat-box h3 { font-size: 2.5rem; }
        .stat-box p { opacity: 0.9; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        tr:hover { background: #f9f9f9; }
        .image-preview {
            max-width: 80px;
            height: 80px;
            border-radius: 5px;
            object-fit: cover;
            border: 2px solid #667eea;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            text-align: center;
        }
        .btn:hover { background: #764ba2; }
    </style>
</head>
<body>
    <div class="container">
        <h2>✅ Products Setup Complete!</h2>
        
        <div class="stats">
            <div class="stat-box">
                <h3><?php echo $total; ?></h3>
                <p>Total Products</p>
            </div>
            <div class="stat-box">
                <h3><?php echo $added; ?></h3>
                <p>Added New</p>
            </div>
            <div class="stat-box">
                <h3><?php echo $updated; ?></h3>
                <p>Updated</p>
            </div>
        </div>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Image</th>
                <th>Price</th>
                <th>Preview</th>
                <th>Details</th>
            </tr>
            <?php 
            $all = mysqli_query($conn, "SELECT * FROM `products` ORDER BY id ASC");
            while($row = mysqli_fetch_assoc($all)) { 
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><strong><?php echo $row['name']; ?></strong></td>
                <td><?php echo $row['image']; ?></td>
                <td>$<?php echo $row['price']; ?>/-</td>
                <td>
                    <img src="flowers/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" class="image-preview">
                </td>
                <td><?php echo substr($row['details'], 0, 30) . '...'; ?></td>
            </tr>
            <?php } ?>
        </table>
        
        <a href="home.php" class="btn">🏠 Go to Home Page</a>
    </div>
</body>
</html>
