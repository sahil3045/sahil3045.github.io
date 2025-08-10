<?php
// Start session and include the DB connection
session_start();
include('db.php');

// Check if the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form inputs
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $addressLine1 = $_POST['addressLine1'] ?? '';
    $addressLine2 = $_POST['addressLine2'] ?? '';
    $addressLine3 = $_POST['addressLine3'] ?? '';
    $city = $_POST['city'] ?? '';
    $zip = $_POST['zip'] ?? '';
    $paymentMethod = $_POST['paymentMethod'] ?? '';
    $promoCode = $_POST['promoCode'] ?? '';
    $basketJson = $_POST['basket'] ?? '';

    // Log the basket for debugging
    file_put_contents('log_basket.txt', $basketJson);

    // Decode basket JSON
    $basket = json_decode($basketJson, true);
    if (!$basket || !is_array($basket)) {
        echo "Invalid basket data.";
        exit();
    }

    // Calculate order totals
    $totalAmount = 0;
    foreach ($basket as $item) {
        $price = isset($item['price']) ? (float)$item['price'] : 0;
        $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 1;
        $totalAmount += $price * $quantity;
    }

    $gstAmount = $totalAmount * 0.05; // 5% GST
    $deliveryCharges = 50.00;
    $finalTotal = $totalAmount + $gstAmount + $deliveryCharges;

    try {
        // Begin transaction
        $pdo->beginTransaction();

        // Insert into orders table
        $stmt = $pdo->prepare("INSERT INTO orders 
            (name, email, phone, address_line1, address_line2, address_line3, city, postal_code, payment_method, promo_code, total_amount, gst_amount, delivery_charges) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $name, $email, $phone, $addressLine1, $addressLine2, $addressLine3,
            $city, $zip, $paymentMethod, $promoCode,
            $totalAmount, $gstAmount, $deliveryCharges
        ]);

        // Get the newly inserted order ID
        $orderId = $pdo->lastInsertId();

        // Insert each item into order_items table
        foreach ($basket as $item) {
            $itemName = $item['name'] ?? 'Unknown';
            $itemPrice = $item['price'] ?? 0;
            $quantity = $item['quantity'] ?? 1;

            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, item_name, item_price, quantity) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $itemName, $itemPrice, $quantity]);
        }

        // Update user credits if the email exists in users table
        if (!empty($email)) {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $stmt = $pdo->prepare("UPDATE users SET credits = credits + ? WHERE email = ?");
                $stmt->execute([$finalTotal, $email]);

                // Set session user_id if not already set
                if (!isset($_SESSION['user_id'])) {
                    $_SESSION['user_id'] = $user['id'];
                }
            }
        }

        // Commit the transaction
        $pdo->commit();

        // Redirect to order confirmation
        header("Location: order_confirmation.php?order_id=" . $orderId);
        exit();

    } catch (Exception $e) {
        // Rollback on error
        $pdo->rollBack();
        error_log("Order submission error: " . $e->getMessage());
        echo "❗ Failed to process your order. Please try again.";
        exit();
    }

} else {
    echo "Invalid request.";
}
?>
