<?php
session_start();
if (!isset($_SESSION['kasutaja'])|| $_SESSION['kasutaja']!=='admin') {
    header('Location: login.php');
    exit();}
require ('funktsioonid.php');
if (isset ($_REQUEST['juht'])){
    lisajuht($_REQUEST['id'], $_REQUEST['juht']);
    header ("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
    <title>Juhi määramile</title>
</head>
<body>
<?php
require ('header.php');
require ('nav.php');
?>
<h2>Juhi määramile</h2>
<?php
require ('config.php');
global $connect;
$paring = $connect->prepare("SELECT id, algus, ots, aeg,autonr FROM autoveod WHERE juht is NULL");
$paring->bind_result($id, $algus, $ots, $aeg, $autonr);
$paring->execute();
while($paring->fetch()){
echo "<table class='table'>";
    echo "<tr>
        <td>$algus</td>
        <td>$ots</td>
        <td>$aeg</td>
        <td>$autonr</td>
        <td>
            <form method='post' action=''>
                <input type='hidden' name='id' value='$id' />
                <input type='text' name='juht' />
                <input type='submit' value='Salvesta' />
            </form>
        </td>
    </tr>";
    echo "</table>";}
$paring->close();

require ('footer.php');
?>
</body>
</html>
