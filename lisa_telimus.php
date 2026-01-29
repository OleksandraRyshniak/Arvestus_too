<?php
session_start();
if (!isset($_SESSION['kasutaja'])||(
 $_SESSION['kasutaja']!=='tavakasutaja' && $_SESSION['kasutaja']!=='admin')) {
    header('Location: login.php');
    exit();}
require('funktsioonid.php');
if (!empty($_REQUEST['algus']) && !empty($_REQUEST['ots'])
    && !empty($_REQUEST['aeg'])) {
    lisaTellimus($_REQUEST['algus'], $_REQUEST['ots'], $_REQUEST['aeg']);
    $param = urlencode($_REQUEST['algus'] . ' - ' . $_REQUEST['ots']);
    header('Location: ' . $_SERVER['PHP_SELF'] . '?lisatudtellimus=' . $param);
    exit();
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Lisa tellimus</title>
        <link rel="stylesheet" href="style.css">

    </head>
<body>
<?php
require ('header.php');
require ('nav.php');
?>
<h2>Lisa tellimus</h2>
<form action="" method="post">
    <label for="algus">Algus: </label>
    <input type="text" name="algus" id="algus" placeholder="Lähtekoht...">
    <br><br>
    <label for="ots">Ots: </label>
    <input type="text" name="ots" id="ots" placeholder="Sihtkoht...">
    <br><br>
    <label for="aeg">Aeg: </label>
    <input type="date" id="aeg" name="aeg" >
    <br><br>
    <input type="submit" value="Lisa tellimus">
    <br><br>
    <?php
    if(isSet($_REQUEST["lisatudtellimus"])){
        echo "Lisati tellimus: $_REQUEST[lisatudtellimus]";
    }
    ?>
</form>
<?php
require ('footer.php');?>
</body>
</html>
