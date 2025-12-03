<?php
session_start();

// zabrana keširanja
header("Cache-Control: no-cache, must-revalidate, no-store, max-age=0, private");
header("Pragma: no-cache");

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE username='$username' AND password='$password'");

    if ($result->num_rows == 1) {
        $_SESSION['user'] = $username;
        header("Location: index.php");
        exit;
    } else {
        echo "Pogrešan username ili password!";
    }
}
?>

<form method="POST">
    <h2>Prijava</h2>
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Prijavi se</button>
</form>

<a href="register.php">Nemaš nalog? Registruj se</a>
