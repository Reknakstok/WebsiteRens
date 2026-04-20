<?php
$lang = $_GET['lang'] ?? 'nl';
?>

<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <title>Rens</title>
</head>
<body>
<div class="navbar">
    <div class="nav-left">
        <a href="/rens?lang=<?= $lang ?>">Rens Kwakkenbos</a>
    </div>

    <div class="nav-right">
        <?php if ($lang == 'en'): ?>
            <a href="kleding.php?lang=<?= $lang ?>">Clothing</a>
            <a href="projecten.php?lang=<?= $lang ?>">Projects</a>
            <a href="over.php?lang=<?= $lang ?>">About</a>
        <?php else: ?>
            <a href="kleding.php?lang=<?= $lang ?>">Kleding</a>
            <a href="projecten.php?lang=<?= $lang ?>">Projecten</a>
            <a href="over.php?lang=<?= $lang ?>">Over</a>
        <?php endif; ?>

        <div class="dropdown">
            <button class="dropbtn">🌍 Language ▼</button>

            <div class="dropdown-content">
                <a href="?lang=nl">Nederlands</a>
                <a href="?lang=en">English</a>
            </div>
        </div>
    </div>
</div>
<div class="content">