<?php
$lang = $_GET['lang'] ?? 'nl';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rens Portfolio</title>
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/layout.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/grid.css">
    <link rel="stylesheet" href="css/buttons.css">
    <link rel="stylesheet" href="css/dropdown.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>

<div class="container">
    <?php include 'includes/header.php'; ?>

    <?php if ($lang == 'en'): ?>
            <h1 class="about-title">This is me</h1>
        <?php else: ?>
            <h1 class="about-title">Dit ben ik</h1>
        <?php endif; ?>

<div class="about">
    <div class="about-text">
        <?php if ($lang == 'en'): ?>
            <?php include 'text/over-text-en.php'; ?>
        <?php else: ?>
            <?php include 'text/over-text.php'; ?>
        <?php endif; ?>
    </div>

    <div class="about-image">
        <img src="afbeeldingen/foto's van mezelf/rens_brommer2024_port-2-2.JPG" alt="photo">
    </div>
</div>

    <?php include 'includes/footer.php'; ?>
</div>

</body>
</html>