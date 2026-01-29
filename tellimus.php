<?php
session_start();
if (!isset($_SESSION['kasutaja'])||(
        $_SESSION['kasutaja']!=='tavakasutaja' && $_SESSION['kasutaja']!=='admin')) {
    header('Location: login.php');
    exit();}
require("funktsioonid.php");
require("config.php");
global $connect;
if(!empty($_REQUEST['valmis_id'])){
    valmis($_REQUEST['valmis_id']);
    header("Location:". $_SERVER['PHP_SELF']);
    exit;
}
$kask=$connect->prepare(
    "SELECT id, algus, ots, aeg,  
 autonr, juht, valmis FROM autoveod
  ORDER BY valmis, aeg;");
$kask->bind_result($id, $algus, $ots, $aeg, $autonr, $juht, $valmis);
$kask->execute();
?>
<!doctype html>
<html>
<head>
    <title>Tellimus</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
include("header.php");
include("nav.php");
?><main>
    <h2>Tellimus</h2>
    <table>
        <tr>
            <th>Algus</th>
            <th>Ots</th>
            <th>Aeg</th>
            <th>Autonr</th>
            <th>Juht</th>
            <th>Valmis</th>
        </tr>

        <?php
        while ($kask->fetch()) {
        if ($valmis == 0) {
            $rowClass = "ootel";
        } else {
            $rowClass = "valmis";
        }

        echo "<tr class='$rowClass'>
            <td>$algus</td>
            <td>$ots</td>
            <td>$aeg</td>
            <td>$autonr</td>
            <td>$juht</td>";

            if ($valmis == 0 && $_SESSION['kasutaja'] == 'admin') {
                $valmis_text = "<a href='?valmis_id=$id'>Märgi valmis</a>";
            } else if ($valmis == 1) {
                $valmis_text = "Lõpetatud";
            } else {
                $valmis_text = "Ootel";
            }
            echo "<td>$valmis_text</td>";
            

            echo "</tr>";}
        ?>
    </table>
<?php
include("footer.php");
?>
</body>
</html>
