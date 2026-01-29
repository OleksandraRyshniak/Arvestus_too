<?php
session_start();
if (!isset($_SESSION['kasutaja'])|| $_SESSION['kasutaja']!=='admin') {
    header('Location: login.php');
    exit();}
require ('funktsioonid.php');
if (isset ($_REQUEST['autonr'])){
    lisasoiduk($_REQUEST['id'], $_REQUEST['autonr']);
    header ("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
    <!DOCTYPE html>
    <html>
    <head>
    <link rel="stylesheet" href="style.css">

        <title>Sõiduki määramile</title>
    </head>
    <body>
    <?php
    require ('header.php');
    require ('nav.php');
    ?>
    <h2>Sõiduki määramile</h2>
    <?php
    require ('config.php');
    global $connect;
    $paring = $connect->prepare("SELECT id, algus, ots, aeg FROM autoveod WHERE autonr is NULL");
    $paring->bind_result($id, $algus, $ots, $aeg);
    $paring->execute();
    while($paring->fetch()){
        echo "<table class='table'>";
        echo "<tr>
        <td>$algus</td>
        <td>$ots</td>
        <td>$aeg</td>
        <td>
            <form method='post' action=''>
                <input type='hidden' name='id' value='$id' />
                <input type='text' name='autonr' />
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
<?php
