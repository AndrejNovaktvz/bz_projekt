<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BZ News Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="top-line"></div>
    <div class="logo">BZ</div>
    <nav class="nav">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="kategorija.php?id=sport">Berlin-Sport</a></li>
            <li><a href="kategorija.php?id=kultura">Kultur und Show</a></li>
            <li><a href="administrator.php">Administracija</a></li>
        </ul>
    </nav>
</header>
<div class="page-bg">
