<?php
// Include the database connection file
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Collect and sanitize form data
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $addressLine1 = trim($_POST['addressLine1'] ?? '');
        $addressLine2 = trim($_POST['addressLine2'] ?? '');
        $addressLine3 = trim($_POST['addressLine3'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $zip = trim($_POST['zip'] ?? '');
        $paymentMethod = trim($_POST['paymentMethod'] ?? '');
        $promoCode = trim($_POST['promoCode'] ?? '');

        // Validate essential fields
        if (!$name || !$email || !$phone || !$addressLine1 || !$city || !$zip || !$paymentMethod) {
            throw new Exception("Missing required fields.");
        }

        // Decode basket data
        $basketJson = $_POST['basket'] ?? '';
        $basket = json_decode($basketJson, true);

        if (!is_array($basket) || empty($basket)) {
            throw new Exception("Invalid or empty basket data.");
        }

        // Calculate total, GST, delivery
        $totalAmount = 0;
        foreach ($basket as $item) {
            $price = isset($item['price']) ? (float)$item['price'] : 0;
            $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 1;
            $totalAmount += $price * $quantity;
        }

        $gstAmount = round($totalAmount * 0.05, 2); // 5% GST
        $deliveryCharges = 50.00;
        $finalTotal = $totalAmount + $gstAmount + $deliveryCharges;

        // Begin transaction
        $pdo->beginTransaction();

        // Insert into orders table
        $stmt = $pdo->prepare("INSERT INTO orders 
            (name, email, phone, address_line1, address_line2, address_line3, city, postal_code, payment_method, promo_code, total_amount, gst_amount, delivery_charges) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $name, $email, $phone, $addressLine1, $addressLine2, $addressLine3, $city,
            $zip, $paymentMethod, $promoCode, $totalAmount, $gstAmount, $deliveryCharges
        ]);

        $orderId = $pdo->lastInsertId();

        // Insert items into order_items
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, item_name, item_price, quantity) VALUES (?, ?, ?, ?)");

        foreach ($basket as $item) {
            $itemName = $item['name'] ?? 'Unknown';
            $itemPrice = $item['price'] ?? 0;
            $quantity = $item['quantity'] ?? 1;
            $stmt->execute([$orderId, $itemName, $itemPrice, $quantity]);
        }

        // Optional: update credits if email exists
        if (!empty($email)) {
            $stmt = $pdo->prepare("UPDATE users SET credits = credits + ? WHERE email = ?");
            $stmt->execute([$finalTotal, $email]);
        }

        // Commit transaction
        $pdo->commit();

        // Redirect to confirmation
        header('Location: order_confirmation.php?order_id=' . $orderId);
        exit();

    } catch (Exception $e) {
        // Rollback transaction in case of error
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "Error: " . $e->getMessage();
    }

} else {
    echo "Invalid request.";
}
?>
