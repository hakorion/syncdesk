<?php
include 'config.php';

$id = $_GET['id'];

$conn->query("DELETE FROM products WHERE id=$id");

$conn->query("INSERT INTO logs (product_id, action)
VALUES ($id, 'Deleted product')");

header("Location: index.php");
?>