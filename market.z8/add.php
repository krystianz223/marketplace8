<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<?php if(!isset($_SESSION['user'])) die("Zaloguj się"); ?>

<div class="form-wrapper">
<form method="POST" onsubmit="return validateProduct()">

<h2>➕ Dodaj produkt</h2>

<input id="name" name="name" placeholder="">
<small>Podaj nazwę produktu, który sprzedajesz</small>

<textarea id="description" name="description" placeholder=""></textarea>
<small>Krótki opis produktu (stan, dodatki itp.)</small>

<input id="price" type="number" name="price" placeholder="">
<small>Podaj cenę w zł</small>

<button>Dodaj</button>

<p id="error" style="color:red;text-align:center;"></p>

</form>
</div>

<?php
if($_POST){
    $conn->query("INSERT INTO products(name,description,price,user_id) 
    VALUES('$_POST[name]','$_POST[description]','$_POST[price]',$_SESSION[user])");

    header("Location: index.php");
    exit;
}
?>