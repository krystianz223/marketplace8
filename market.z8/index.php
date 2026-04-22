<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="nav">
<div class="nav-inner">

<div>🛒 Market nunu</div>

<div>
<?php if(isset($_SESSION['user'])): ?>
<a href="index.php">Produkty</a>
<a href="add.php">Dodaj</a>
<a href="users.php">Użytkownicy</a>
<a href="logout.php">Wyloguj</a>
<?php else: ?>
<a href="login.php">Login</a>
<a href="register.php">Rejestracja</a>
<?php endif; ?>
</div>

</div>
</div>

<div class="wrapper">
<h2>Produkty</h2>

<div class="grid">

<?php
$res = $conn->query("SELECT products.*, users.login FROM products JOIN users ON users.id = products.user_id");

while($p = $res->fetch_assoc()):
?>

<div class="card">

<span class="badge <?= $p['status']=='sold'?'sold':'available' ?>">
<?= $p['status']=='sold' ? : 'Dostępny' ?>
</span>

<h3><?= $p['name'] ?></h3>
<p><?= $p['description'] ?></p>

<div class="price"><?= $p['price'] ?> zł</div>

<small><?= $p['login'] ?></small>

<span class="badge <?= $p['status']=='sold'?'sold':'available' ?>">
<?= $p['status'] ?>
</span>

<?php if(isset($_SESSION['user']) && $p['status']=="available" && $p['user_id'] != $_SESSION['user']): ?>
<br>
<a class="btn" href="buy.php?id=<?= $p['id'] ?>">Kup</a>
<?php endif; ?>

</div>

<?php endwhile; ?>

</div>
</div>