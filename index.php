<!DOCTYPE html>
<html lang="en">

<?php
require "config.php";

if (isset($_GET["kijel"]) == 1) {
    setcookie("logged_in", "", time() - 3600, "/");
    header("Location: index.php");
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Főoldal</title>
</head>
<!-- JQUery -->
<script src="http://code.jquery.com/jquery-latest.js"></script>

<body>
    <div class="nav">
        <a class="active" href="index.php">
            <image src="https://uxwing.com/wp-content/themes/uxwing/download/web-app-development/home-page-white-icon.png" width="15">
        </a>

        <?php
        if (isset($_COOKIE["logged_in"])) {
            echo '<a href="profile.php?user_email='.$_COOKIE["logged_in"].'">Profilom</a>';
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

    <?php
    $exists = False;

    if (isset($_POST["submit"])) {
        $users = $conn->query("SELECT * FROM users");
        while ($user = $users->fetch_assoc()) {
            if ($user["email"] == $_POST["email"]) {
                $exists = true;
                if ($user["password"] == $_POST["pw"]) {
                    setcookie("logged_in", $user["email"], time() + 3600, "/");
                    header("Location: index.php");
                }
            }
        }
        if ($exists == false) {
            $conn->query("INSERT INTO `users` VALUES ('0', '{$_POST["email"]}', '{$_POST["pw"]}')");
        }
    }
    ?>

    <div class="events">
        <?php
        $events = $conn->query("SELECT * FROM rendezvenyek");
        while ($event = $events->fetch_assoc()) {
        ?>
            <div class="card">
                <img src=<?= $event['rendezveny_kep'] ?> style="width:100%">
                <div class="container">
                    <center>
                        <h2><b><?= $event['rendezveny_nev'] ?></b></h2>
                        <p><?= $event['rendezveny_idopont'] ?></p>
                    </center>
                    <a class="event-btn" href="event.php?event_name=<?= $event['rendezveny_nev'] ?>">Ugrás az eseményhez!</a>
                </div>
            </div>
        <?php
        }
        ?>
    </div>
</body>

</html>

<style>
    .events {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        justify-content: center;
        align-items: flex-start;
        padding: 24px 0;
    }

    .login-register {
        padding: 6px;
        margin-top: 8px;
        margin-right: 0px;
        font-size: 17px;
        overflow: hidden;
        display: flex;
        justify-content: right;
    }

    .login-register input {
        border: 1px solid #ccc;
        border-radius: 4px;
    }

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

    a {
        background-color: #333;
        color: #f2f2f2;
        text-align: center;
        padding: 14px 10px;
        text-decoration: none;
        font-size: 17px;
    }


    .nav a:hover {
        background-color: #ddd;
        color: black;
    }

    .nav a.active {
        background-color: #5f87b7ff;
        color: white;
    }

    .card {
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
        width: 300px;
        height: 400px;
        margin-bottom: 24px;
    }

    .container {
        padding: 2px 16px;
    }

    .event-btn {
        display: block;
        width: 90%;
        margin: 10px auto;
        padding: 10px 0;
        background-color: #5f87b7ff;
        color: white;
        text-align: center;
        text-decoration: none;
        font-weight: bold;
    }

    .event-btn:hover {
        background-color: #333;
        color: #fff;
    }
</style>