<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Inventory - SyncDesk</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">

<h2>Inventory</h2>

<a href="add.php"><button>Add Product</button></a>

<br><br>

<form method="GET">
<input type="text" name="search" placeholder="Search SKU or ID">
<button>Search</button>
</form>

<br>

<table>
<tr>
<th>SKU</th>
<th>Name</th>
<th>Category</th>
<th>Warehouse</th>
<th>Stock</th>
<th>Supplier</th>
<th>Action</th>
</tr>

<?php
$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM products WHERE sku LIKE '%$search%' OR id LIKE '%$search%'";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()):
?>

<tr>
<td><?= $row['sku'] ?></td>
<td><?= $row['product_name'] ?></td>
<td><?= $row['category'] ?></td>
<td><?= $row['warehouse_location'] ?></td>

<td style="color: <?= $row['stock'] < 50 ? 'red' : 'black' ?>">
<?= $row['stock'] ?>
</td>

<td><?= $row['supplier'] ?></td>

<td>
<a href="delete.php?id=<?= $row['id'] ?>">Delete</a>
</td>
</tr>

<?php endwhile; ?>

</table>

</div>
</body>
</html>