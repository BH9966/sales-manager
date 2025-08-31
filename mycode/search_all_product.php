<?php
require_once 'conns.php';

header('Content-Type: application/json');

if(isset($_POST['search'])) {
    $search = mysqli_real_escape_string($connect, $_POST['search']);
    
    // First check if the products table exists
    $check_table = mysqli_query($connect, "SHOW TABLES LIKE 'addproduct'");
    if(mysqli_num_rows($check_table) == 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Products table does not exist'
        ]);
        exit;
    }

    // Search in addproduct table
    $sql = "SELECT id, product_name, Barcode as product_code, selling_price as price, 
                   image, category, COALESCE(stock_quantity, 0) as stock_quantity
            FROM addproduct 
            WHERE product_name LIKE '%$search%' 
            OR Barcode LIKE '%$search%'
            OR category LIKE '%$search%'
            LIMIT 10";
            
    $result = mysqli_query($connect, $sql);
    
    if($result) {
        $products = [];
        while($row = mysqli_fetch_assoc($result)) {
            // Format the data
            $products[] = [
                'id' => $row['id'],
                'product_name' => htmlspecialchars($row['product_name']),
                'product_code' => htmlspecialchars($row['product_code']),
                'price' => number_format($row['price'], 2, '.', ''),
                'image' => $row['image'] ? htmlspecialchars($row['image']) : 'assets/img/product/product1.jpg',
                'category_name' => htmlspecialchars($row['category']),
                'stock_quantity' => (int)$row['stock_quantity']
            ];
        }
        
        if(count($products) > 0) {
            echo json_encode([
                'status' => 'success',
                'data' => $products
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No products found'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database query failed: ' . mysqli_error($connect)
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'No search query provided'
    ]);
}
?>
