<?php
session_start();

// zabrana keširanja
header("Cache-Control: no-cache, must-revalidate, no-store, max-age=0, private");
header("Pragma: no-cache");

if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

include "db.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM items WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];

    $conn->query("UPDATE items SET name='$name', description='$desc' WHERE id=$id");

    header("Location: index.php");
    exit;
}
?>

<form method="POST">
    <h2>Izmena zapisa</h2>
    Naziv: <input type="text" name="name" value="<?= $row['name'] ?>"><br><br>
    Opis: <textarea name="description"><?= $row['description'] ?></textarea><br><br>
    <button type="submit">Sačuvaj</button>
</form>

<script>
window.onpageshow = function(event) {
    if (event.persisted) {
        window.location.reload();
    }
};
</script>