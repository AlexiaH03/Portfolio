<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
?>
<div class="container-carte">
<section class="carte">
    <form action="message.php" method="post">
    <h2 class="merienda-H2 titre-form">Formulaire de contact</h2>
        <div class="input-box">
            <input type="text" name="nom" id="nom" placeholder="" required>
            <span>Nom</span>
        </div>
        <div class="input-box">
            <input type="email" name="email" id="email" placeholder="" required>
            <span>Email</span>
        </div>
        <div class="input-box">
        <textarea name="message" id="message" placeholder=""></textarea>
        <span>Entrez votre message ici</span>
        </div>
        <button class="submit-btn" type="submit">Envoyer</button>
    </form>
</section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>