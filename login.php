<?php
session_start();
include('config.php'); ?>
<?php
global $connect;
if (isset($_SESSION['tuvastamine'])) {
    header('Location: index.php');
    exit();
}
//kontrollime kas väljad on täidetud
if (!empty($_POST['login']) && !empty($_POST['pass'])) {
    //eemaldame kasutaja sisestusest kahtlase pahna
    $login = htmlspecialchars(trim($_POST['login']));
    $pass = htmlspecialchars(trim($_POST['pass']));
    //SIIA UUS KONTROLL
    $sool = 'taiestisuvalinetekst';
    $kryp = crypt($pass, $sool);
    //kontrollime kas andmebaasis on selline kasutaja ja parool
    $paring = "SELECT * FROM kasutajad WHERE kasutaja='$login' AND parool='$kryp'";
    $valjund = mysqli_query($connect, $paring);
    //kui on, siis loome sessiooni ja suuname
    if (mysqli_num_rows($valjund)==1) {
        $rida= mysqli_fetch_assoc($valjund);
        $_SESSION['kasutaja'] = $rida['kasutaja'];
        header('Location: index.php');
    } else {
        echo "kasutaja või parool on vale";
    }
}
?>
<link rel="stylesheet" href="style.css">

<h1>AutoVeod Login</h1>
<div class="login-wrapper">
    <form action="" method="post" class="login-form">
        Login: <input type="text" name="login"><br>
        Password: <input type="password" name="pass">
        <div class="btn-group">
            <input type="submit" value="Logi sisse" class="btn">
        </div>
    </form>
</div>
<?php
require("footer.php");
?>