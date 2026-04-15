<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Categories & Suppliers</h2>

<table>
<tr>
<th>Category</th>
<th>Supplier</th>
</tr>

<?php
$result = $conn->query("SELECT DISTINCT category, supplier FROM products");

while($row = $result->fetch_assoc()):
?>

<tr>
<td><?= $row['category'] ?></td>
<td><?= $row['supplier'] ?></td>
</tr>

<?php endwhile; ?>

</table>
</div>