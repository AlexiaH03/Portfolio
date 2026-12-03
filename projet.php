<?php

require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: projets.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT *
    FROM projets
    WHERE id = ?
");

$stmt->execute([$id]);

$projet = $stmt->fetch();

if (!$projet) {
    http_response_code(404);
    die('Projet introuvable.');
}

function dimensionsLivre(string $titre): array
{
    // Réglages : modifiez ces valeurs pour ajuster le rendu.
    $maxCaracteresParLigne = 26;   // au-delà, le titre passe sur 2 lignes (livre plus large)
    $maxLignes             = 3;    // on ne dépasse jamais 3 lignes sur la tranche
    $hauteurMin            = 100;   // hauteur minimale d'un livre (% de la zone au-dessus de la planche) Valeur initiale donnée par Claude : 40
    $hauteurMax            = 190;   // hauteur maximale d'un livre (%) Valeur initiale donnée par Claude : 95
    $largeurDeBase         = 0.70;  // largeur fixe de la tranche (% de la largeur de l'étagère) Valeur initiale donnée par Claude : 2.0
    $largeurParLigne       = 2.4;  // largeur ajoutée pour chaque ligne de texte (%) Valeur initiale donnée par Claude : 2.4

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

$pageTitle = $projet['titre'];
$couleursLivres = ["Photoshop" => "#001E36",
                    "Illustrator" => '#2f4b3a',
                    "InDesign" => '#2c3e66',
                    "Programmation" => '#001E36',
                    "A definir j'ai plus d'idées" => '#4a2f55',
                    "A définir j'ai plus d'idées" => '#1f5560',
                    "A dEfinir j'ai plus d'idées" => '#6b3b2a'];

$couleursTextes = ["Photoshop" => "#31A8FF",
                    "Illustrator" => '#2f4b3a',
                    "InDesign" => '#2c3e66',
                    "Programmation" => '#001E36',
                    "A definir j'ai plus d'idées" => '#4a2f55',
                    "A définir j'ai plus d'idées" => '#1f5560',
                    "A dEfinir j'ai plus d'idées" => '#6b3b2a'];

require_once __DIR__ . '/includes/header.php';

?>

<section class="projet">

    <div class="container-projet">
        <div class="etagere-wrap-projets">
            <img class="etagere-img-projet" src="images/Etagere-portfolio.svg" alt="">
            <div class="projets-grid">
                <?php 
                // Calcule hauteur et largeur du livre à partir du titre.
                $dim = dimensionsLivre($projet["appli"]);

                // Choisit une couleur ; le modulo % revient au début quand la palette est épuisée.
                $couleur_fond = $couleursLivres[$projet["appli"]];
                $couleur = $couleursTextes[$projet["appli"]];
                 ?>
                <a
                    class="livre-filAriane livre-projet"
                    href="projet.php#Photoshop"
                    style="--hauteur: <?= $dim['hauteur'] ?>%; --largeur: <?= $dim['largeur'] ?>%; --couleur: <?= $couleur ?>; --couleur_fond: <?= $couleur_fond ?>"
                >
                    <span class="livre-titre merienda-H2">
                        <?= htmlspecialchars($projet['appli']) ?>
                    </span>
                </a>
            </div>
        </div>

        <!-- Le livre entier : sert de repère pour la reliure et l'ombre -->
        <article class="livre-ouvert" id="livre">

            <div class="couverture page">
                <div class="feuille-content">
                    <h1 class="asul-bold"><?= htmlspecialchars($projet['titre']) ?></h1>
                    <?php if (!empty($projet['image'])): ?>
                        <img
                            src="images/<?= htmlspecialchars($projet['image']) ?>"
                            alt="<?= htmlspecialchars($projet['titre']) ?>"
                        >
                        <p>✦<?= htmlspecialchars($projet["date_creation"]) ?>✦</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- PAGE GAUCHE -->
            <div class="page page-gauche">
                <h2 class="merienda-H2">Description :</h2>
                    <div class="description">
                        <?= nl2br(htmlspecialchars($projet['description'])) ?>
                    </div>
                

            </div>

            <!-- PAGE DROITE : description + lien -->
            <div class="page page-droite">
                <h2 class="merienda-H2">Consignes :</h2>
                <div class="consignes">
                    <?= nl2br(htmlspecialchars($projet['consignes'])) ?>
                </div>

                <?php if (!empty($projet['lien'])): ?>

                    <a
                        class="lien-projet"
                        href="<?= htmlspecialchars($projet['lien']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Visiter le projet
                    </a>

                <?php endif; ?>

            </div>

            <div class="page page-gauche">
                <div class="avantages">
                    <?= nl2br(htmlspecialchars($projet['description'])) ?>
                </div>
                <div class="inconvenients">
                    <?= nl2br(htmlspecialchars($projet['description'])) ?>
                </div>

            </div>

            <div class="page page-droite">

            </div>

            <div class="page couverture">
                <div class="feuille-content">
                    <h2 class="merienda-H2">Merci !</h2>
                        <!-- Lien de retour vers l'étagère -->
                    <a class="retour" href="projets.php">&larr; Retour aux projets</a>
                </div>
            </div>

        </article>
        <!-- Boutons de navigation -->
    <div class="navigation">
      <button class="submit-btn" onclick="pageFlip.flipPrev()">❮ Précédent</button>

      <button class="submit-btn" onclick="pageFlip.flipNext()">Suivant ❯</button>
    </div>

    </div>

</section>

<script>
      // Création du livre
      const elementLivre = document.getElementById("livre");

      const pageFlip = new St.PageFlip(elementLivre, {
        width: 100, /*Initialement 400*/
        height: 150,/*Initialement 550*/

        size: "stretch",

        minWidth: 100, /*Initialement 300*/
        maxWidth: 500, /*Initialement 800*/

        minHeight: 100, /*Initialement 400*/
        maxHeight: 800, /*Initialement 1100*/

        showCover: true,

        drawShadow: true,
        flippingTime: 1000,

        usePortrait: true,

        startPage: 0,

        mobileScrollSupport: false,
      });

      // Chargement des pages HTML
      pageFlip.loadFromHTML(document.querySelectorAll(".page"));
    </script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>