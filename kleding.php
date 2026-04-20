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
            <h1>My designs</h1>
        <?php else: ?>
            <h1>Mijn designs</h1>
        <?php endif; ?>

    <div class="grid">
        <div class="card">
            <img src="afbeeldingen/shirt/260331-fotoshoot-shirt6213.jpg" alt="photo">
        </div>
    </div>

    <?php if ($lang == 'en'): ?>
            <h2>The first shirt</h2>

            <h1 class="machines-title">Machines that I can use</h1>
        <?php else: ?>
            <h2>Het eerste shirt</h2>

            <h1 class="machines-title">Machines die ik kan gebruiken</h1>
        <?php endif; ?>

    <div class="grid">
        <div class="card">
            <img src="afbeeldingen/shirt/260331-fotoshoot-shirt6213.jpg">
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>

</body>
</html>