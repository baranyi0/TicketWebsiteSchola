<!DOCTYPE html>
<html lang="en">

<?php
require "config.php";

if (!isset($_COOKIE["logged_in"])) { 
    header("Location: index.php");} #nincs bejelntkezve
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Esemény létrehozás</title>
</head>

<body>
    <div class="nav">
        <a href="index.php">
            <image src="https://uxwing.com/wp-content/themes/uxwing/download/web-app-development/home-page-white-icon.png" width="15">
        </a>
        <?php
        if (isset($_COOKIE["logged_in"])) {
            echo '<a href="profile.php?user_email=' . $_COOKIE["logged_in"] . '">Profilom</a>';
            echo '<a class="active" href="create_event.php">Esemény létrehozás</a>';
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
        <h1>Új esemény létrehozása</h1>
        <form action="create_event.php" method="post">
            <input type="text" name="event_name" placeholder="Esemény neve">

            <label for="event_date">Esemény időpontja:</label>
            <input type="date" id="event_date" name="event_date">

            <label for="event_image">Esemény képe:</label>
            <input type="file" id="event_image" accept="image/png, image/jpeg" name="event_image">

            <input type="submit" name="create" value="Létrehozás">
        </form>
    </div>
</body>

</html>

<?php
require "config.php";

if (isset($_POST["create"])) {
    $conn->query("INSERT INTO `rendezvenyek` VALUES ('0', '{$_POST["event_name"]}', '{$_POST["event_date"]}', '{$_POST["event_image"]}', '0', '0', '{$_COOKIE["logged_in"]}')");
    /*
    $file_name = $_FILES['event_image']['name'];
    $tmp_name = $_FILES['event_image']['tmp_name'];

    $mappa = getcwd();

    $eleresi_ut = $file_name;

    if(move_uploaded_file($tmp_name, $eleresi_ut)) {
        echo "Sikeres feltöltés";
    } else {
        echo "Sikertelen feltöltés";
    }*/
}
?>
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