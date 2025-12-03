<?php
session_start();

// zabrana keširanja
header("Cache-Control: no-cache, must-revalidate, no-store, max-age=0, private");
header("Pragma: no-cache");

session_destroy();
header("Location: login.php");
?>
