<?php
// Prevent any output before our JSON response
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

session_start();
require_once 'mycode/conns.php';

// Set default user_id (you may want to get this from session)
$user_id = 1; // Replace with actual user ID from session if available

// Get sales data from POST request
$sales_data = isset($_POST['sales']) ? json_decode($_POST['sales'], true) : null;

// Log received data for debugging
error_log('Received sales data: ' . print_r($_POST, true));

if (!$sales_data) {
    echo json_encode(['success' => false, 'message' => 'No sales data provided']);
    exit;
}

// Start transaction
mysqli_begin_transaction($connect);

try {
    foreach ($sales_data as $sale) {
        $product_id = (int)$sale['product_id'];
        $quantity = (int)$sale['quantity'];
        $price = (float)$sale['price'];
        $subtotal = (float)$sale['subtotal'];

        // Validate data
        if ($quantity <= 0 || $price <= 0) {
            throw new Exception('Invalid quantity or price');
        }

        // Insert sale record
        $query = "INSERT INTO sales (user_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";        
        $stmt = mysqli_prepare($connect, $query);
        
        if (!$stmt) {
            throw new Exception(mysqli_error($connect));
        }
        
        if (!mysqli_stmt_bind_param($stmt, "iidd", $user_id, $product_id, $quantity, $price)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }
        
        mysqli_stmt_close($stmt);
    }

    // If we get here, commit the transaction
    mysqli_commit($connect);
    echo json_encode(['success' => true, 'message' => 'Sale processed successfully']);

} catch (Exception $e) {
    // Something went wrong, rollback the transaction
    mysqli_rollback($connect);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

// Close connection
mysqli_close($connect);
?>
