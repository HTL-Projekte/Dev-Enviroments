<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>PHP Dev Container – Testseite</title>
</head>
<body>
    <h1>PHP Web-Stack Dev Container</h1>
    <p>Die Entwicklungsumgebung läuft!</p>

    <?php
    // Datenbankverbindung testen
    $host = 'db';
    $user = 'devuser';
    $pass = 'devpassword';
    $name = 'devdb';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color: green;'>&#10004; Datenbankverbindung erfolgreich!</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>&#10008; Datenbankverbindung fehlgeschlagen: " . $e->getMessage() . "</p>";
    }
    ?>
</body>
</html>
