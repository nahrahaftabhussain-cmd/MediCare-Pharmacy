<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit;
}

include 'db.php';
// Delete medicine
if (isset($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = mysqli_prepare($conn, "DELETE FROM medicines WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: admin.php");
    exit;
}
// Add new medicine
if (isset($_POST['add_medicine'])) {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO medicines (name, price, stock) VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($stmt, "sdi", $name, $price, $stock);
    mysqli_stmt_execute($stmt);

    header("Location: admin.php");
    exit;
}
// Update medicine
if (isset($_POST['update_medicine'])) {

    $id = (int) $_POST['id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE medicines SET price = ?, stock = ? WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "dii", $price, $stock, $id);
    mysqli_stmt_execute($stmt);

    header("Location: admin.php");
    exit;
}
// Get all medicines
$result = mysqli_query($conn, "SELECT * FROM medicines");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - MediCare</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>MediCare Pharmacy</h1>
    <h2>Admin Dashboard</h2>
    <a href="logout.php">
    <button type="button">Logout</button>
</a>
</header>

<section>
    <h2>Add New Medicine</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Medicine Name" required>
        <input type="number" name="price" placeholder="Price" min="0.01" step="0.01" required>
        <input type="number" name="stock" placeholder="Stock Quantity" min="0" required>

        <button type="submit" name="add_medicine">
            Add Medicine
        </button>
    </form>
</section>

<section>
    <h2>All Medicines</h2>

    <div class="medicine-container">

        <?php while ($medicine = mysqli_fetch_assoc($result)) { ?>

            <div class="medicine-card">
                <h3><?php echo htmlspecialchars($medicine['name']); ?></h3>

                <p>Price: Rs. <?php echo $medicine['price']; ?></p>

                <p>Stock: <?php echo $medicine['stock']; ?></p>
                <form method="POST">
    <input type="hidden" name="id"
           value="<?php echo $medicine['id']; ?>">

    <input type="number" name="price"
           value="<?php echo $medicine['price']; ?>"
           min="0.01" step="0.01" required>

    <input type="number" name="stock"
           value="<?php echo $medicine['stock']; ?>"
           min="0" required>

    <button type="submit" name="update_medicine">
        Update Medicine
    </button>
</form>
                <a href="admin.php?delete=<?php echo $medicine['id']; ?>"
   onclick="return confirm('Are you sure you want to delete this medicine?');">
    <button type="button">Delete</button>
</a>
            </div>

        <?php } ?>

    </div>
</section>

</body>
</html>