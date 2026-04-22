<?php 
include 'db.php';

if($_POST){
    $login = $_POST['login'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE login='$login'");
    $u = $res->fetch_assoc();

    if($u && password_verify($pass, $u['password'])){
        $_SESSION['user'] = $u['id'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Błędny login lub hasło";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-wrapper">
<form method="POST" onsubmit="return validateLogin()">

<h2>🔐 Logowanie</h2>

<input id="login" name="login" placeholder="Login lub email">
<small></small>

<input id="password" type="password" name="password" placeholder="Hasło">
<small></small>

<button>Zaloguj</button>

<p id="error" style="color:red;text-align:center;">
<?= $error ?? '' ?>
</p>

</form>
</div>

<script>
function validateLogin(){
    let login = document.getElementById("login").value;
    let pass = document.getElementById("password").value;
    let error = document.getElementById("error");

    if(login.length < 3){
        error.innerText = "Podaj login lub email";
        return false;
    }

    if(pass.length < 1){
        error.innerText = "Podaj hasło";
        return false;
    }

    return true;
}
</script>