
<?php
header("Content-Type: application/json");

include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (
    !$data ||
    empty(trim($data['name'] ?? '')) ||
    empty(trim($data['phone'] ?? '')) ||
    empty($data['cart']) ||
    !is_array($data['cart'])
) {
    echo json_encode([
        "success" => false,
        "message" => "Please enter your details and add medicines to cart."
    ]);
    exit;
}

$name = trim($data['name']);
$phone = trim($data['phone']);

try {
    mysqli_begin_transaction($conn);

    $total = 0;
    $items = [];

    foreach ($data['cart'] as $item) {
        $medicineName = $item['name'] ?? '';
        $quantity = filter_var(
            $item['quantity'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($medicineName === '' || $quantity === false || $quantity < 1) {
            throw new Exception("Invalid medicine or quantity.");
        }

        $stmt = mysqli_prepare(
            $conn,
            "SELECT price, stock FROM medicines WHERE name = ?"
        );
        mysqli_stmt_bind_param($stmt, "s", $medicineName);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $medicine = mysqli_fetch_assoc($result);

        if (!$medicine) {
            throw new Exception("Medicine not found: " . $medicineName);
        }

        if ($medicine['stock'] < $quantity) {
            throw new Exception("Not enough stock for " . $medicineName);
        }

        $price = (float) $medicine['price'];
        $total += $price * $quantity;

        $items[] = [
            "name" => $medicineName,
            "price" => $price,
            "quantity" => $quantity
        ];

        mysqli_stmt_close($stmt);
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO orders (customer_name, phone, total)
         VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "ssd", $name, $phone, $total);
    mysqli_stmt_execute($stmt);

    $orderId = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    foreach ($items as $item) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO order_items
             (order_id, medicine_name, quantity, price)
             VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isid",
            $orderId,
            $item['name'],
            $item['quantity'],
            $item['price']
        );
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE medicines SET stock = stock - ?
             WHERE name = ? AND stock >= ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "isi",
            $item['quantity'],
            $item['name'],
            $item['quantity']
        );
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) !== 1) {
            throw new Exception("Stock update failed. Please try again.");
        }

        mysqli_stmt_close($stmt);
    }

    mysqli_commit($conn);

    echo json_encode([
        "success" => true,
        "message" => "Order placed successfully! Order ID: " . $orderId
    ]);

} catch (Throwable $e) {
    mysqli_rollback($conn);

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}
?>
