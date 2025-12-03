<?php
session_start();

// zabrana keširanja
header("Cache-Control: no-cache, must-revalidate, no-store, max-age=0, private");
header("Pragma: no-cache");

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

$result = $conn->query("SELECT * FROM items");
?>

<h2>Dobrodošao, <?php echo $_SESSION['user']; ?>!</h2>
<a href="logout.php">Logout</a>
<br><br>

<a href="create.php">Dodaj novi zapis</a>
<hr>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th><th>Naziv</th><th>Opis</th><th>Akcije</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['name'] ?></td>
        <td><?= $row['description'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Izmeni</a> |
            <a href="delete.php?id=<?= $row['id'] ?>">Obriši</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
window.onpageshow = function(event) {
    if (event.persisted) {
        window.location.reload();
    }
};
</script>