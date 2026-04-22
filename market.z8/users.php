<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="wrapper">
<h2>👥 Użytkownicy</h2>

<div class="grid">

<?php
$res = $conn->query("SELECT * FROM users");

while($u = $res->fetch_assoc()):

// ile produktów
$total = $conn->query("SELECT COUNT(*) as c FROM products WHERE user_id=".$u['id'])->fetch_assoc()['c'];

// ile sprzedanych
$sold = $conn->query("SELECT COUNT(*) as c FROM products WHERE user_id=".$u['id']." AND status='sold'")->fetch_assoc()['c'];

// ile dostępnych
$active = $conn->query("SELECT COUNT(*) as c FROM products WHERE user_id=".$u['id']." AND status='available'")->fetch_assoc()['c'];
?>

<div class="card">

<h3><?= $u['login'] ?></h3>

<p>📦 Produkty: <?= $total ?></p>
<p>✅ Sprzedane: <?= $sold ?></p>
<p>🟢 Aktywne: <?= $active ?></p>

</div>

<?php endwhile; ?>

</div>
</div>