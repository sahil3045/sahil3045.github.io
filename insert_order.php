<?php
session_start();
include('db.php');

// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address1 = $_POST['address_line1'];
$address2 = $_POST['address_line2'];
$address3 = $_POST['address_line3'];
$city = $_POST['city'];
$postalCode = $_POST['postal_code'];
$paymentMethod = $_POST['payment_method'];
$totalAmount = $_POST['total_amount'];
$gstAmount = $_POST['gst_amount'];
$deliveryCharges = $_POST['delivery_charges'];
$promoCode = !empty($_POST['promo_code']) ? $_POST['promo_code'] : null;

// Insert order
$stmt = $pdo->prepare("
    INSERT INTO orders (
        name, email, phone, address_line1, address_line2, address_line3,
        city, postal_code, payment_method, total_amount,
        gst_amount, delivery_charges, promo_code
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $name, $email, $phone, $address1, $address2, $address3,
    $city, $postalCode, $paymentMethod, $totalAmount,
    $gstAmount, $deliveryCharges, $promoCode
]);

$orderId = $pdo->lastInsertId();

// (Optional) Insert order items if applicable
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $stmt = $pdo->prepare("
        INSERT INTO order_items (order_id, item_name, item_price, quantity)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($_SESSION['cart'] as $item) {
        $stmt->execute([
            $orderId,
            $item['name'],
            $item['price'],
            $item['quantity']
        ]);
    }

    // Optionally clear the cart
    unset($_SESSION['cart']);
}

// (Optional) Deduct credits if needed
if (isset($_SESSION['user_id'])) {
    // Example: apply 10% of total as credit deduction
    $creditToDeduct = $totalAmount * 0.1;

    $stmt = $pdo->prepare("UPDATE users SET credits = credits - ? WHERE id = ?");
    $stmt->execute([$creditToDeduct, $_SESSION['user_id']]);
}

// Redirect to confirmation
header("Location: order_confirmation.php?order_id=" . $orderId);
exit();
?>
