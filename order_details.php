
<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId < 1) {
    die("Invalid Order ID.");
}

$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $orderId);
mysqli_stmt_execute($stmt);

$orderResult = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($orderResult);

if (!$order) {
    die("Order not found.");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM order_items WHERE order_id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $orderId);
mysqli_stmt_execute($stmt);

$items = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details - MediCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>MediCare Pharmacy</h1>
    <h2>Order Details</h2>
</header>

<section>
    <h2>Order ID: <?php echo $order['id']; ?></h2>

    <p>Customer: <?php echo htmlspecialchars($order['customer_name']); ?></p>
    <p>Phone: <?php echo htmlspecialchars($order['phone']); ?></p>
    <p>Date: <?php echo $order['order_date']; ?></p>

    <h2>Purchased Medicines</h2>

    <table border="1" cellpadding="10" align="center">
        <tr>
            <th>Medicine</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>

        <?php while ($item = mysqli_fetch_assoc($items)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($item['medicine_name']); ?></td>
            <td>Rs. <?php echo $item['price']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td>Rs. <?php echo $item['price'] * $item['quantity']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h3>Total Bill: Rs. <?php echo $order['total']; ?></h3>

    <a href="orders.php">Back to Orders</a>
</section>

</body>
</html>
