<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>
<link rel="stylesheet" href="style.css">

<style>
.form-container {
    background: white;
    padding: 30px;
    width: 500px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.form-container h2 {
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.form-buttons {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.btn-primary {
    background: #14b8a6;
    color: white;
}

.btn-secondary {
    background: #64748b;
    color: white;
}
</style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main">

<div class="form-container">
<h2>➕ Add Product</h2>

<form method="POST">

<div class="form-group">
<label>SKU</label>
<input type="text" name="sku" required>
</div>

<div class="form-group">
<label>Product Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Category</label>
<input type="text" name="category">
</div>

<div class="form-group">
<label>Warehouse Location</label>
<input type="text" name="warehouse">
</div>

<div class="form-group">
<label>Stock</label>
<input type="number" name="stock" required>
</div>

<div class="form-group">
<label>Supplier</label>
<input type="text" name="supplier">
</div>

<div class="form-buttons">
<button class="btn btn-primary" name="submit">Save</button>
<a href="index.php"><button type="button" class="btn btn-secondary">Cancel</button></a>
</div>

</form>
</div>

</div>

</body>
</html>

<?php
if(isset($_POST['submit'])){
$conn->query("INSERT INTO products 
(sku, product_name, category, warehouse_location, stock, supplier)
VALUES (
'{$_POST['sku']}',
'{$_POST['name']}',
'{$_POST['category']}',
'{$_POST['warehouse']}',
{$_POST['stock']},
'{$_POST['supplier']}'
)");

$conn->query("INSERT INTO logs (product_id, action)
VALUES (LAST_INSERT_ID(), 'Added product')");

header("Location: index.php");
}
?>