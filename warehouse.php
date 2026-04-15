<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Warehouses</h2>

<table>
<tr>
<th>Location</th>
<th>Total Products</th>
</tr>

<?php
$result = $conn->query("
SELECT warehouse_location, COUNT(*) as total 
FROM products 
GROUP BY warehouse_location
");

while($row = $result->fetch_assoc()):
?>

<tr>
<td><?= $row['warehouse_location'] ?></td>
<td><?= $row['total'] ?></td>
</tr>

<?php endwhile; ?>
</table>

</div>