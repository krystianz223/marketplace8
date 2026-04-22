<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-wrapper">
<form method="POST" onsubmit="return validateForm()">

<h2>📝 Rejestracja</h2>

<input name="login" id="login" placeholder="Login (np. jan123)">
<small>Min. 3 znaki, bez spacji</small>

<input name="email" id="email" placeholder="Email (np. jan@gmail.com)">
<small>Podaj poprawny email</small>

<input type="password" name="password" id="password" placeholder="Hasło">
<small>Min. 6 znaków</small>

<button>Zarejestruj</button>

<p id="error" style="color:red;text-align:center;"></p>

</form>
</div>

<?php
if($_POST){
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users(login,email,password) VALUES('$_POST[login]','$_POST[email]','$pass')");

    header("Location: login.php");
    exit;
}
?>