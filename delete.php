<?php
session_start();

// zabrana keširanja
header("Cache-Control: no-cache, must-revalidate, no-store, max-age=0, private");
header("Pragma: no-cache");

if (!isset($_SESSION['user'])) { header("Location: login.php"); exit; }

include "db.php";

$id = $_GET['id'];
$conn->query("DELETE FROM items WHERE id=$id");

header("Location: index.php");
exit;
?>

<script>
window.onpageshow = function(event) {
    if (event.persisted) {
        window.location.reload();
    }
};
</script>