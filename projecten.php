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
            <h1>My work</h1>

            <h2>Grade 2</h2>
        <?php else: ?>
            <h1>Mijn werk</h1>

            <h2>Leerjaar 2</h2>
        <?php endif; ?>

    <div class="grid">
        <div class="card">
            <img src="afbeeldingen/kleren van de keizer/full body.jpeg" alt="photo">
            <?php if ($lang == 'en'): ?>
            <p>Clothes of the emperor</p>
        <?php else: ?>
            <p>Kleren van de Keizer</p>
        <?php endif; ?>
        </div>

        <div class="card">
            <img src="afbeeldingen/what the phub!/ShameOnYou.png" alt="photo">
            <?php if ($lang == 'en'): ?>
            <p>What the Phub!?</p>
        <?php else: ?>
            <p>What the Phub!?</p>
        <?php endif; ?>
        </div>

        <div class="card">
            <img src="afbeeldingen/tapijt-tuin/tafeltje top down vieuw.jpg" alt="photo">
            <?php if ($lang == 'en'): ?>
            <p>Carpet-garden</p>
        <?php else: ?>
            <p>Tapijt-tuin</p>
        <?php endif; ?>
        </div>

        <div class="card">
            <img src="afbeeldingen/Gamedisign - Ascaperoom/aapje_geenachtergrond.png" alt="photo">
            <?php if ($lang == 'en'): ?>
            <p>Gamedesign escaperoom</p>
        <?php else: ?>
            <p>Gamedesign escaperoom</p>
        <?php endif; ?>
        </div>
    </div>

    <?php if ($lang == 'en'): ?>
             <h2>Grade 1</h2>
        <?php else: ?>
             <h2>Leerjaar 1</h2>
        <?php endif; ?>

    <div class="grid">
        <div class="card">
            <img src="afbeeldingen/shrimp helmet/close-up.jpg" alt="photo">
            <?php if ($lang == 'en'): ?>
            <p>Shrimp Helmet</p>
        <?php else: ?>
            <p>Shrimp Helmet</p>
        <?php endif; ?>
        </div>

        <div class="card">
            <img src="afbeeldingen/stoffige stef/product-banaandje.jpg" alt="photo">
            <?php if ($lang == 'en'): ?>
            <p>Dusty Stef</p>
        <?php else: ?>
            <p>Stoffige Stef</p>
        <?php endif; ?>
        </div>

        <div class="card">
            <img src="afbeeldingen/2D design/foto tapijt process.jpg" alt="photo">
            <?php if ($lang == 'en'): ?>
            <p>2D Design</p>
        <?php else: ?>
            <p>2D Design</p>
        <?php endif; ?>
        </div>
    </div>
    <?php include 'includes/footer.php'; ?>
</div>

</body>
</html>