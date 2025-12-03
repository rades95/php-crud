<?php
session_start();

// zabrana keširanja
header("Cache-Control: no-cache, must-revalidate, no-store, max-age=0, private");
header("Pragma: no-cache");

if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

include "db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];

    $sql = "INSERT INTO items (name, description) VALUES ('$name', '$desc')";
    $conn->query($sql);

    header("Location: index.php");
    exit;
}
?>

<form method="POST">
    <h2>Novi zapis</h2>
    Naziv: <input type="text" name="name"><br><br>
    Opis: <textarea name="description"></textarea><br><br>
    <button type="submit">Sačuvaj</button>
</form>

<script>
window.onpageshow = function(event) {
    if (event.persisted) {
        window.location.reload();
    }
};
</script>