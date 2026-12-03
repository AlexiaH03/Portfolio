<?php

require_once __DIR__ . '/config/database.php';

$pageTitle = 'Mes projets';

require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("
    SELECT *
    FROM projets
    ORDER BY date_creation DESC
");

$projets = $stmt->fetchAll();

/* ------------------------------------------------------------------
   NOUVEAU : fonction qui calcule la taille d'un livre selon son titre.
   Elle renvoie la hauteur et la largeur en POURCENTAGES, pour que les
   livres restent proportionnels à l'étagère quand l'écran change.
------------------------------------------------------------------- */
function dimensionsLivre(string $titre): array
{
    // Réglages : modifiez ces valeurs pour ajuster le rendu.
    $maxCaracteresParLigne = 26;   // au-delà, le titre passe sur 2 lignes (livre plus large)
    $maxLignes             = 3;    // on ne dépasse jamais 3 lignes sur la tranche
    $hauteurMin            = 40;   // hauteur minimale d'un livre (% de la zone au-dessus de la planche)
    $hauteurMax            = 95;   // hauteur maximale d'un livre (%)
    $largeurDeBase         = 2.0;  // largeur fixe de la tranche (% de la largeur de l'étagère)
    $largeurParLigne       = 2.4;  // largeur ajoutée pour chaque ligne de texte (%)

    // Nombre de caractères (mb_strlen gère correctement é, è, à, etc.).
    $longueur = mb_strlen(trim($titre));

    // Nombre de lignes nécessaires, borné entre 1 et $maxLignes.
    $lignes = min($maxLignes, max(1, (int) ceil($longueur / $maxCaracteresParLigne)));

    // Caractères sur la ligne la plus longue (le texte est réparti équitablement).
    $caracteresParLigne = (int) ceil($longueur / $lignes);

    // Plus la ligne est longue, plus le livre est haut, mais toujours entre min et max.
    $hauteur = min($hauteurMax, max($hauteurMin, 30 + 2.6 * $caracteresParLigne));

    // Plus il y a de lignes, plus la tranche est large.
    $largeur = $largeurDeBase + $largeurParLigne * $lignes;

    // number_format force le point comme séparateur décimal (valide en CSS).
    return [
        'hauteur' => number_format($hauteur, 1, '.', ''),
        'largeur' => number_format($largeur, 1, '.', ''),
    ];
}

// NOUVEAU : palette de couleurs de tranches, répétée en boucle.
$couleursLivres = ['#7b2d26', '#2f4b3a', '#2c3e66', '#8a5a1f', '#4a2f55', '#1f5560', '#6b3b2a'];

?>

<section class="projets">

    <div class="container">

        <h1 class="asul-bold">Mes projets</h1>

        <div class="etagere-wrap-projets">
        <img class="etagere-img-projets" src="images/Etagere-portfolio.svg" alt="">

        <div class="projets-grid">


            <?php /* ANCIEN CODE (conservé en commentaire) : cartes de projets
            <?php foreach ($projets as $projet): ?>

                <article class="projet-card">

                    <?php if (!empty($projet['image'])): ?>

                        <img
                            src="images/<?= htmlspecialchars($projet['image']) ?>"
                            alt="<?= htmlspecialchars($projet['titre']) ?>"
                        >

                    <?php endif; ?>

                    <div class="projet-content">

                        <h2>
                            <?= htmlspecialchars($projet['titre']) ?>
                        </h2>

                        <p>
                            <?= htmlspecialchars($projet['description']) ?>
                        </p>

                        <a class="voir-projet" href="projet.php?id=<?= $projet['id'] ?>">
                            Voir le projet
                        </a>

                    </div>

                </article>

            <?php endforeach; ?>
            FIN DE L'ANCIEN CODE */ ?>


            <?php /* NOUVEAU CODE : un livre par projet */ ?>

            <?php foreach ($projets as $index => $projet): ?>

                <?php
                // Calcule hauteur et largeur du livre à partir du titre.
                $dim = dimensionsLivre($projet['titre']);

                // Choisit une couleur ; le modulo % revient au début quand la palette est épuisée.
                $couleur = $couleursLivres[$index % count($couleursLivres)];
                ?>

                <a
                    class="livre-projets"
                    href="projet.php?id=<?= (int) $projet['id'] ?>"
                    title="<?= htmlspecialchars($projet['titre']) ?>"
                    style="--hauteur: <?= $dim['hauteur'] ?>%; --largeur: <?= $dim['largeur'] ?>%; --couleur: <?= $couleur ?>;"
                >
                    <span class="livre-titre merienda-H2">
                        <?= htmlspecialchars($projet['titre']) ?>
                    </span>
                </a>

            <?php endforeach; ?>

        </div>
        </div>

    </div>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
