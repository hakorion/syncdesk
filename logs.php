<?php include 'config.php'; ?>
<link rel="stylesheet" href="style.css">

<?php include 'sidebar.php'; ?>

<div class="main">
<h2>Logs</h2>

<table>
<tr>
<th>Product ID</th>
<th>Action</th>
<th>Date</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM logs ORDER BY id DESC");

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