
<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$query = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Orders - MediCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>MediCare Pharmacy</h1>
    <h2>Customer Order History</h2>
</header>

<section>
    <h2>All Customer Orders</h2>

    <table border="1" cellpadding="10" align="center">
        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Total Bill</th>
            <th>Order Date</th>
            <th>Details</th>
        </tr>

        <?php while ($order = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $order['id']; ?></td>
            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($order['phone']); ?></td>
            <td>Rs. <?php echo $order['total']; ?></td>
            <td><?php echo $order['order_date']; ?></td>
            <td>
    <a href="order_details.php?id=<?php echo $order['id']; ?>">
        <button type="button">View Details</button>
    </a>
</td>
        </tr>
        <?php } ?>

    </table>

    <br>
    <a href="admin.php">Back to Admin Panel</a>
</section>

</body>
</html>
