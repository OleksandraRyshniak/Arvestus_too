<nav class="menu">
    <ul>
        <li><a href="index.php">Avaleht</a></li>

        <?php
        if (isset($_SESSION['kasutaja']) && $_SESSION['kasutaja'] == "admin") {
            echo "
                <li><a href='lisa_telimus.php'>Lisa tellimus</a></li>
                <li><a href='soiduki_maaramine.php'>Sõiduki määramine</a></li>
                <li><a href='juht_maaramine.php'>Juht määramine</a></li>
                <li><a href='tellimus.php'>Tellimus</a></li>
            ";
        }

        if (isset($_SESSION['kasutaja']) && $_SESSION['kasutaja'] != "admin") {
            echo "
                <li><a href='lisa_telimus.php'>Lisa tellimus</a></li>
                <li><a href='tellimus.php'>Tellimus</a></li>
            ";
        }

        if (isset($_SESSION['kasutaja'])) {
            echo "
                <li>
                    <p class='username'>
                        Tere, ".htmlspecialchars($_SESSION['kasutaja'])."
                    </p>
                </li>
            ";
        }
        ?>
    </ul>
</nav>
