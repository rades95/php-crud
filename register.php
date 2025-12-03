<?php
session_start();

// zabrana keširanja
header("Cache-Control: no-cache, must-revalidate, no-store, max-age=0, private");
header("Pragma: no-cache");

include "db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // PRIVREMENO BEZ HASH — kasnije dodajemo password_hash
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if ($conn->query($sql)) {
        echo "Uspešna registracija! <a href='login.php'>Prijava</a>";
    } else {
        echo "Greška: " . $conn->error;
    }
}
?>

<form method="POST">
    <h2>Registracija</h2>
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Registruj se</button>
</form>
