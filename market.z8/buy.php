<?php include 'db.php'; ?>

<?php
$id=$_GET['id'];

$conn->query("INSERT INTO orders(product_id,buyer_id) VALUES($id,$_SESSION[user])");
$conn->query("UPDATE products SET status='sold' WHERE id=$id");

header("Location: index.php");