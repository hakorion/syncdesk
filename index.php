<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard - SyncDesk</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main" style="max-width:1100px;">

<h2>Dashboard</h2>

<?php
$total = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$low = $conn->query("SELECT COUNT(*) as count FROM products WHERE stock < 50")->fetch_assoc()['count'];
?>

<!-- TOP STATS -->
<div style="display:flex; gap:20px; margin-bottom:20px;">
    <div style="background:white; padding:20px; width:200px;">
        <h3>Total Products</h3>
        <h2><?= $total ?></h2>
    </div>

    <div style="background:white; padding:20px; width:200px;">
        <h3>Low Stock</h3>
        <h2 style="color:red;"><?= $low ?></h2>
    </div>
</div>

<!-- LOW STOCK PRODUCTS -->
<h3>Low Stock Products</h3>
<div style="background:white; padding:15px; margin-bottom:20px;">
<table width="100%">
<tr>
<th>Product</th>
<th>Stock</th>
</tr>

<?php
$result = $conn->query("SELECT product_name, stock FROM products WHERE stock < 50 LIMIT 5");
while($row = $result->fetch_assoc()):
?>

<tr>
<td><?= $row['product_name'] ?></td>
<td style="color:red;"><?= $row['stock'] ?></td>
</tr>

<?php endwhile; ?>

</table>
</div>

<!-- CATEGORY SUMMARY -->
<h3>Products per Category</h3>
<div style="background:white; padding:15px; margin-bottom:20px;">
<table width="100%">
<tr>
<th>Category</th>
<th>Total</th>
</tr>

<?php
$result = $conn->query("SELECT category, COUNT(*) as total FROM products GROUP BY category");
while($row = $result->fetch_assoc()):
?>

<tr>
<td><?= $row['category'] ?></td>
<td><?= $row['total'] ?></td>
</tr>

<?php endwhile; ?>

</table>
</div>

<!-- RECENT LOGS -->
<h3>Recent Activity</h3>
<div style="background:white; padding:15px;">
<table width="100%">
<tr>
<th>Product ID</th>
<th>Action</th>
<th>Date</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM logs ORDER BY id DESC LIMIT 5");
while($row = $result->fetch_assoc()):
?>

<tr>
<td><?= $row['product_id'] ?></td>
<td><?= $row['action'] ?></td>
<td><?= $row['created_at'] ?></td>
</tr>

<?php endwhile; ?>

</table>
</div>

</div>
</body>
</html>