<?php
session_start();

// Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['product_id']); // Make sure ID is a number
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $found_index = -1;

    // 1. SEARCH: Find if product exists (Using Indexes, NOT References)
    // This prevents the "Ghost Bug" where items get overwritten
    foreach ($_SESSION['cart'] as $index => $item) {
        if ($item['id'] == $id) {
            $found_index = $index;
            break;
        }
    }

    // 2. ACTION: Update or Add
    if ($found_index > -1) {
        // Product exists: Increase quantity directly at the index
        $_SESSION['cart'][$found_index]['quantity']++;
    } else {
        // New Product: Add safely to the end of the array
        $_SESSION['cart'][] = [
            'id' => $id,
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'quantity' => 1
        ];
    }

    // 3. COUNT: Calculate Total Items
    $total_items = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
    }

    // 4. IMPORTANT: Save and close session immediately
    // This prevents "Race Conditions" if you click buttons too fast
    session_write_close();

    // 5. Send Response
    echo json_encode(['status' => 'success', 'cart_count' => $total_items]);
    exit();
}
?>