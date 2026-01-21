<?php
session_start();
include 'config/db.php';

/* Only doctor can access */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'doctor') {
    header("Location: login.php");
    exit();
}

/* Add new medicine */
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $qty = $_POST['quantity'];

    mysqli_query($conn,
        "INSERT INTO supplies (supply_name, quantity)
         VALUES ('$name', '$qty')"
    );
}

/* Update stock */
if (isset($_POST['update'])) {
    $id = $_POST['supply_id'];
    $qty = $_POST['quantity'];

    mysqli_query($conn,
        "UPDATE supplies SET quantity = $qty WHERE supply_id = $id"
    );
}

/* Get all medicines */
$result = mysqli_query($conn,"SELECT * FROM supplies");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medicine Inventory</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="sidebar">
    <h3>Doctor Panel</h3>
    <a href="dashboard.php">Dashboard</a>
    <a href="patients.php">Patients</a>
    <a href="inventory.php">Inventory</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

<div class="welcome-card">
    <h1>Medicine Inventory 💊</h1>
    <p>Manage hospital medicine stock</p>
</div>

<div class="container">

<h3>Add New Medicine</h3>

<form method="post">
    <input name="name" placeholder="Medicine Name" required>
    <input name="quantity" type="number" placeholder="Stock Quantity" required>
    <button name="add">Add Medicine</button>
</form>

</div>

<div class="table-container">

<h3>Medicine List</h3>

<table>
<tr>
    <th>Name</th>
    <th>Stock</th>
    <th>Status</th>
    <th>Update</th>
</tr>

<?php while($m = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $m['supply_name'] ?></td>
    <td><?= $m['quantity'] ?></td>
    <td>
        <?php if ($m['quantity'] > 0): ?>
            <span class="badge badge-admitted">In Stock</span>
        <?php else: ?>
            <span class="badge badge-not">Out of Stock</span>
        <?php endif; ?>
    </td>
    <td>
        <form method="post" style="display:flex;gap:5px;">
            <input type="hidden" name="supply_id" value="<?= $m['supply_id'] ?>">
            <input type="number" name="quantity" value="<?= $m['quantity'] ?>" style="width:80px;">
            <button name="update">Update</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>
