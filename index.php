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

    <div class="image-container">
        <img src="afbeeldingen/stoffige stef/product-banaandje.jpg" alt="photo">
        <h1>Rens Kwakkenbos</h1>
    </div>

    <?php if ($lang == 'en'): ?>
            <h2>My projects</h2>
        <?php else: ?>
            <h2>Mijn projecten</h2>
        <?php endif; ?>

    <div class="grid">
        <div class="card">
            <img src="afbeeldingen/2D design/foto tapijt process.jpg" alt="photo">
            <?php if ($lang == 'en'): ?>
                    <p>2D Design</p>
                <?php else: ?>
                    <p>2D Design</p>
                <?php endif; ?>
        </div>

        <div class="card">
            <img src="afbeeldingen/kleren van de keizer/full body.jpeg" alt="photo">
            <?php if ($lang == 'en'): ?>
                    <p>Clothes of the emperor</p>
                <?php else: ?>
                    <p>Kleren van de Keizer</p>
                <?php endif; ?>
        </div>

        <div class="card">
            <img src="afbeeldingen/shrimp helmet/close-up.jpg" alt="photo">
            <?php if ($lang == 'en'): ?>
                    <p>Shrimp Helmet</p>
                <?php else: ?>
                    <p>Shrimp Helmet</p>
                <?php endif; ?>
        </div>
    </div>

    <?php if ($lang == 'en'): ?>
                    <a class="btn" href="projecten.php?lang=<?= $lang ?>">More projects</a>
                <?php else: ?>
                    <a class="btn" href="projecten.php?lang=<?= $lang ?>">Meer projecten</a>
                <?php endif; ?>

    <div class="about">

        <div class="about-image">
            <img src="afbeeldingen/foto's van mezelf/rens_brommer2024_port-2.JPG" alt="photo">
        </div>

        <div class="about-text">
            <?php if ($lang == 'en'): ?>
                    <h2>About Rens Kwakkenbos</h2>

                    <?php include 'text/korte-over-text-en.php'; ?>

                    <a class="btn" href="over.php?lang=<?= $lang ?>">Read more</a>
                <?php else: ?>
                    <h2>Over Rens Kwakkenbos</h2>

                    <?php include 'text/korte-over-text.php'; ?>

                    <a class="btn" href="over.php?lang=<?= $lang ?>">Lees meer</a>
                <?php endif; ?>
        </div>

    </div>

    <?php include 'includes/footer.php'; ?>

</div>

</body>
</html>