<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<?php
require "config.php";

$event = null;
if (isset($_GET['event_name'])) {
    $event_name = $conn->real_escape_string($_GET['event_name']);
    $sor = $conn->query("SELECT * FROM rendezvenyek WHERE rendezveny_nev='$event_name'");
    $event = $sor->fetch_assoc();
    if (isset($_POST["buy-normal"])) {
        $conn->query("UPDATE rendezvenyek SET normalJegyDb = normalJegyDb - 1 WHERE rendezveny_nev='$event_name'");
        header("Location: index.php");
    }
    if (isset($_POST["buy-vip"])) {
        $conn->query("UPDATE rendezvenyek SET vipJegyDb = vipJegyDb - 1 WHERE rendezveny_nev='$event_name'");
        header("Location: index.php");
    }
}


?>

<body>
    <div class="nav">
        <a href="index.php">
            <image src="https://uxwing.com/wp-content/themes/uxwing/download/web-app-development/home-page-white-icon.png" width="15">
        </a>

        <?php
        if (isset($_COOKIE["logged_in"])) {
            echo '<a href="profile.php?user_email=' . $_COOKIE["logged_in"] . '">Profilom</a>';
            echo '<a href="create_event.php">Esemény létrehozás</a>';
            echo '<a href="index.php?kijel=1">Kijelentkezés</a>';
        } else { ?>
            <div class="login-register">
                <form action="index.php" method="post">
                    <input type="email" placeholder="E-mail" name="email">
                    <input type="password" placeholder="Jelszó" name="pw">
                    <input type="submit" name="submit" value="Bejelentkezés">
                </form>
            </div>
        <?php } ?>
    </div>
    <div class="card">
        <h1><?= $event["rendezveny_nev"] ?></h1>
        <p><b>Időpont:</b> <?= $event["rendezveny_idopont"] ?></p>
        <div class="tickets">
            <?php if ($event["normalJegyDb"] > 0) {
            ?>
                <div>
                    <p>Elérhető: <?= $event["normalJegyDb"] ?> db</p>
                    <form method="post">
                        <button type="submit" name="buy-normal">Vásárlás</button>
                    </form>
                </div>
            <?php }
            ?>
            <?php if ($event["vipJegyDb"] > 0) {
            ?>
                <div>
                    <p>Elérhető: <?= $event["vipJegyDb"] ?> db</p>
                    <form method="post">
                        <button type="submit" name="buy-vip">Vásárlás</button>
                    </form>
                </div>
            <?php }
            ?>
        </div>
    </div>
</body>

</html>

<style>
    .nav {
        background-color: #333;
        overflow: hidden;
        display: flex;
        justify-content: center;
    }

    .nav a {
        color: #f2f2f2;
        text-align: center;
        padding: 14px 16px;
        text-decoration: none;
        font-size: 17px;
    }

    .nav a:hover {
        background-color: #ddd;
        color: black;
    }

    .card {
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
        width: 400px;
        margin: 40px auto;
        padding: 24px;
        background: #fff;
        border-radius: 8px;
        text-align: center;
    }

    .tickets {
        margin-top: 24px;
    }

    .buy-btn {
        background-color: #5f87b7ff;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 8px 16px;
        font-size: 15px;
        font-weight: bold;
    }
</style>