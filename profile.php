<?php
require "config.php";

if (!isset($_COOKIE["logged_in"])) {
    header("Location: index.php");
}#nincs bejelntkezve

if (isset($_POST["add_tickets"])) {
    $event_name = $_POST["event_name"];
    $normal = $_POST["normal_ticket_quantity"];
    $vip = $_POST["vip_ticket_quantity"];

    $conn->query("UPDATE rendezvenyek SET normalJegyDb = normalJegyDb + $normal WHERE rendezveny_nev = '$event_name' AND email='" . $_COOKIE["logged_in"] . "'");
    $conn->query("UPDATE rendezvenyek SET vipJegyDb = vipJegyDb + $vip WHERE rendezveny_nev = '$event_name' AND email='" . $_COOKIE["logged_in"] . "'");
}
?>

<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
</head>

<body>
    <div class="nav">
        <a href="index.php">
            <img src="https://uxwing.com/wp-content/themes/uxwing/download/web-app-development/home-page-white-icon.png" width="15">
        </a>
        <?php
        if (isset($_COOKIE["logged_in"])) {
            echo '<a class="active" href="profile.php?user_email=' . $_COOKIE["logged_in"] . '">Profilom</a>';
            echo '<a href="create_event.php">Esemény létrehozás</a>';
            echo '<a href="index.php?kijel=1">Kijelentkezés</a>';
        }
        ?>
    </div>
    <div class="card">
        <h1>Profilom</h1>
        <?php
        $email = $_COOKIE["logged_in"];
        $events = $conn->query("SELECT * FROM rendezvenyek WHERE email='$email'");
        echo "<p><b>Email:</b> " . $_COOKIE["logged_in"] . "</p>";

        while ($event = $events->fetch_assoc()) {
            echo "<hr>";
            echo '<form method="post">';
            echo '<input type="text" name="event_name" value="' . $event["rendezveny_nev"] . '" readonly>';
            echo '<input type="number" name="normal_ticket_quantity" placeholder="Normál jegyek db száma">';
            echo '<input type="number" name="vip_ticket_quantity" placeholder="VIP jegyek db száma">';
            echo '<input type="submit" name="add_tickets" value="Jegyek hozzáadása">';
            echo '</form>';
        }
        ?>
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

    .nav a.active {
        background-color: #5f87b7ff;
        color: white;
    }

    .card {
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
        width: 400px;
        margin: 40px auto;
        padding: 24px;
        background: #fff;
        border-radius: 8px;
    }

    .card h1 {
        text-align: center;
    }

    .card input {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
</style>