<?php

// require_once __DIR__ . '/config/database.php';

$pageTitle = 'Accueil';

require_once __DIR__ . '/includes/header.php';

?>

<section class="hero">

    <div class="container">

        <img src="images/Logo-portfolio.svg" alt="">
    </div>

</section>

<section class="mur">
    <!-- Garde les propostions et sert de repère de position -->
    <div class="etagere-wrap">

        <img class="etagere-img" src="images/Etagere-portfolio.svg" alt="">

        <nav class="etagere" aria-label="Menu principal">

    <!-- Bougie : même taille de canevas que les autres calques, donc plus de width="60" -->
            <img class="deco bougie" src="images/Bougie-portfolio.svg" alt=""> <!-- alt vide : image purement décorative -->

            <img class="deco" src="images/EpeeG-portfolio.svg" alt="">

    <!-- Chaque livre garde son <a> d'origine ; on ajoute une 2e classe (livre-xxx) pour sa position, un aria-label et un alt vide -->
            <a class="livre livre-moi" href="#livre" aria-label="Moi"><img src="images/Livre-moi-portfolio.svg" alt=""></a>

            <a class="livre livre-realisations" href="projets.php" aria-label="Réalisations"><img src="images/Livre-realisations-portfolio.svg" alt=""></a>

            <a class="livre livre-contact" href="contact.php" aria-label="Contact"><img src="images/Livre-contact-portfolio.svg" alt=""></a>

            <a class="livre livre-cv" href="cv/cv.pdf" target="_blank" aria-label="CV"><img src="images/Livre-CV-portfolio.svg" alt=""></a>

            <img class="deco" src="images/EpeeD-portfolio.svg" alt="">

        </nav>
    </div>
</section>

<!-- Conteneur du livre -->
    <div id="livre">
      <!-- Couverture -->
      <div class="feuille couverture" data-density="hard">
        <div class="feuille-content">
            <h1 class="asul-bold">Alexia HOUCHOT,<br>en bref</h1>
            <p>Etudiante en deuxième année de BUT MMI</p>
            <p>✦ 2026 ✦</p>
        </div>
      </div>

      <!-- Page 1 -->
      <div class="feuille page-gauche">
        <div class="feuille-content">
            <!-- <h2 class="merienda-H2">Bienvenue</h2>
            <p>Découvrez mon univers créatif à travers ce livre numérique.</p>
            <div class="numero">1</div> -->
        </div>
      </div>

      <!-- Page 2 -->
      <div class="feuille page-droite">
        <div class="feuille-content">
            <h2 class="merienda-H2">Qui suis-je ?</h2>
            <p>Salut, moi c'est Alexia. Je suis fan de poney, j'adore regarder la télé, lire et j'aime bien jouer aux jeux vidéos avec mes amis. 
              J'ai atteri dans le domaine de l'informatique un peu par hasard et j'ai continué uniquement parce que j'aimais beaucoup ce que je faisais.
              <br>
              J'aime beaucoup travailler en équipe, je trouve ça toujours intéressant de partager et fusionner les idées de chacun pour créer 
              quelque chose d'unique. Je suis aussi capable de me débrouiller toute seule si nécessaire. Je suis toujours heureuse d'apprendre 
              de nouvelles choses.
            </p>
            <img src="images/Ghost.jpg" alt="Alexia à cru sur Ghost dans la carrière de Montgeron">
            <div class="numero">2</div>
        </div>
      </div>

      <!-- Page 3 -->
      <div class="feuille page-gauche">
        <div class="feuille-content">
            <h2 class="merienda-H2">Mes hobbies</h2>
            <p>
              L'équitation fait et a toujours fait partie de ma vie. Je pense qu'il est impossible de me décrire sans en parler.
               Je monte à cheval depuis plus de 10 ans maintenant. Même si je pratique moins qu'avant, c'est toujours mon activité
               favorite le week-end.
               <br>
               J'aime aussi énormément la musique. Passer des heures et des heures à fixer les mêmes lignes de codes pour régler un problème 
               me paraît bien moins insupportable avec mes écouteurs et ma playlist.
               <br>
               Même si ça ne m'arrive plus aussi souvent qu'avant, je peux disparaître pendant plusieurs heures si je lis un bon livre. Je préfère 
               les lire en format broché (vous ne me verrez jamais acheter un format poche pour moi) ou sur mon téléphone. Je suis capable de m'arrêter 
               au milieu d'un chapitre puis de revenir sans avoir oublié un détail.
               <br>
               Comme beaucoup de gens aujourd'hui, j'aime jouer aux jeux vidéos. Loin d'être une tireuse d'élite, 
               je préfère les jeux solos à histoire du même genre que Detroit Become Human. Parfois, il m'arrive de lancer un jeu PvP 
               quand je veux me défouler un peu mais je me lasse vite et préfère arrêter avant d'être trop énervée.
            </p>
            <!-- <img src="https://picsum.photos/300/200" alt="Image de moi à cheval" /> -->
            <div class="numero">3</div>
        </div>
      </div>

      <!-- Page 4 -->
      <div class="feuille page-droite">
        <div class="feuille-content">
            <h2 class="merienda-H2">Mon parcours</h2>
            <section class="etude">
              <div>
                <h3>Brevet des collèges - Admise mention Très Bien</h3>
                <p>Collège Pierre Aguiton - 50370 Brécey, France</p>
              </div>
              <h3 class="annee">2022</h3>
            </section>
            <img src="" alt="">
            <section class="etude">
              <div>
                <h3>Bac général - Admise mention Très Bien</h3>
                <p class="sous-titre">Spécialités : Maths - Numérique et Sciences Informatique - Physique-Chimie (abandonnée en 1ère)</p>
                <p>Lycée polyvalent Edouard Branly - 94000 Créteil, France</p>
              </div>
              <h3 class="annee">2025</h3>
            </section>
            <img src="" alt="">
            <section class="etude">
              <div>
                <h3>Session d'échange au Canada</h3>
                <p class="sous-titre">Troisième session du diplôme Système d'Intégration Multimédia</p>
                <p>Cégep de Jonquière - G7X XXX, Québec - Canada</p>
              </div>
              <h3 class="annee">2026</h3>
            </section>
            <div class="numero">4</div>
        </div>
      </div>

      <!-- Page 5 -->
      <div class="feuille page-gauche">
        <div class="feuille-content">
            <h2 class="merienda-H2">Les logiciels que j'utilise</h2>
            <!-- <img src="" alt=""> -->
            <div class="numero">5</div>
        </div>
      </div>

      <!-- Page 6 -->
      <div class="feuille page-droite">
        <div class="feuille-content">
            <h2 class="merienda-H2">Les languages que je parle</h2>
            <div class="informatique">
              <h3>Languages informatiques</h3>
              <ul>
                <li>HTML</li>
                <li>CSS</li>
                <li>PHP</li>
                <li>SQL</li>
                <li>Java Script</li>
                <li>JSON</li>
                <li>Python</li>
              </ul>
            </div>
            <img src="" alt="">
            <div>
              <h3>Languages parlés</h3>
              <div class="langues">
                <ul>
                  <li>Français</li>
                  <li>Anglais</li>
                  <li>Espagnol</li>
                </ul>
                <ul class="droit">
                  <li>Langue Maternelle</li>
                  <li>B2</li>
                  <li>B1</li>
                </ul>
              </div>
            </div>
            <div class="numero">6</div>
        </div>
      </div>

      <!-- Dernière couverture -->
      <div class="feuille couverture" data-density="hard">
        <div class="feuille-content">
            <h2 class="merienda-H2">To be continued...</h2>
            <p>À bientôt !</p>
        </div>
      </div>
    </div>

<!-- Boutons de navigation -->
    <div class="navigation">
      <button class="submit-btn" onclick="pageFlip.flipPrev()">❮ Précédent</button>

      <button class="submit-btn" onclick="pageFlip.flipNext()">Suivant ❯</button>
    </div>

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
      pageFlip.loadFromHTML(document.querySelectorAll(".feuille"));
    </script>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
