<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Avaleht</title>
</head>
<body>
<?php
require ('header.php');
require ('nav.php');
?>
<h2>Usaldusväärsed autoveod kogu Eestis ja väljaspool seda</h2>
<div>
    <strong>Oma autopark:</strong> kaasaegsed veokid ja sõidukid, valmis igasugusteks vedudeks
    <br><strong>Professionaalsed juhid:</strong> pikaajalise kogemusega spetsialistid
    <br><strong>Kiirus ja täpsus:</strong> õigeaegne kohaletoimetamine on meie peamine eesmärk
    <br><strong>Turvalisus:</strong> kauba kindel kinnitamine ja veokindlustus
    <br><strong>Läbipaistev </strong>hinnakujundus: ausad hinnad ilma varjatud lisatasudeta
    <br><strong>Paindlikkus:</strong> vedame kaupa alates väikestest saadetest kuni suurte tellimisteni
<br><br>
<?php

if (isset($_SESSION['kasutaja'])) {

    echo 'Tere, '.htmlspecialchars($_SESSION['kasutaja']).'. Sa oled sisse logitud.'.
        '<br>'.'<a href="logout.php" class="btn2" id="login">Logi välja</a>';}
else{

    echo  'Sa ei ole sisse logitud.'.'<br>'.'<a href="login.php" class="btn2" id="login">Logi sisse</a>';
}
?>
</div>
</body>
</html>