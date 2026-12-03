<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Mon Portfolio';
};
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="../src/page-flip.browser.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Asul:wght@400;700&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Merienda:wght@700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Yrsa:wght@300..700&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="images/Logo-portfolio-petit.png" type="image/x-icon">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/projets.css">
    <link rel="stylesheet" href="../css/projet.css">
    <link rel="stylesheet" href="../css/contact.css">

</head>

<body>

<header class="site-header">

    <div class="container">

        <a href="/portfolio/" class="logo">
            <img src="images/Logo-portfolio.svg" alt=""><!--Mettre la flamme tout court ou la flamme entourée des initiales. -->
        </a>

        <nav>
            <a class="lien asul-bold" href="index.php">Accueil</a>
            <a class="lien asul-bold" href="projets.php">Projets</a>
            <a class="lien asul-bold" href="contact.php">Contact</a>
        </nav>

    </div>

</header>

<main>
