<?php
@include 'config.php';

// Delete products that don't have images in flowers folder
$products_to_delete = ['pic-1', 'pic-2', 'pic-3', 'pic-4', 'pic-5', 'pic-6'];

$deleted_count = 0;

foreach($products_to_delete as $product_name) {
    // Delete from products
    $delete_product = mysqli_query($conn, "DELETE FROM `products` WHERE name = '$product_name'");
    
    // Delete from wishlist
    mysqli_query($conn, "DELETE FROM `wishlist` WHERE name = '$product_name'");
    
    // Delete from cart
    mysqli_query($conn, "DELETE FROM `cart` WHERE name = '$product_name'");
    
    if($delete_product) {
        $deleted_count++;
    }
}

// Get remaining products
$all = mysqli_query($conn, "SELECT * FROM `products`");
$total = mysqli_num_rows($all);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete Non-Existing Images</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Arial', sans-serif; 
            margin: 20px; 
            background: #f5f5f5;
        }
        .container { 
            max-width: 1000px; 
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
        .alert {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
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
            max-width: 60px;
            height: 60px;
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
        .deleted-list {
            background: #fff3cd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #ff9800;
        }
        .deleted-list strong { color: #ff6f00; }
    </style>
</head>
<body>
    <div class="container">
        <h2>✅ Cleanup Complete!</h2>
        
        <div class="alert">
            🗑️ <strong><?php echo $deleted_count; ?> Invalid Products Deleted</strong>
        </div>

        <div class="deleted-list">
            <strong>Deleted Products:</strong> pic-1, pic-2, pic-3, pic-4, pic-5, pic-6
        </div>

        <div class="stats">
            <div class="stat-box">
                <h3><?php echo $total; ?></h3>
                <p>Remaining Products</p>
            </div>
            <div class="stat-box">
                <h3><?php echo $deleted_count; ?></h3>
                <p>Deleted</p>
            </div>
        </div>

        <h3 style="margin: 20px 0; color: #333;">Remaining Products:</h3>
        
        <table>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Image</th>
                <th>Price</th>
                <th>Preview</th>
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
            </tr>
            <?php } ?>
        </table>

        <a href="home.php" class="btn">🏠 Go to Home Page</a>
    </div>
</body>
</html>
