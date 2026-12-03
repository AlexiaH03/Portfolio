<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
$nom = $_POST["nom"];
$email = $_POST["email"];
$message = $_POST["message"];
$date = date("Y-m-d");

str_replace("\n", " ", $nom);
str_replace("\n", " ", $email);
str_replace("\n", " ", $message);

strip_tags($nom);
strip_tags($email);
strip_tags($message);

$stmt = $pdo->prepare("
    INSERT INTO contact(nom, email, message, date) VALUES (:nom, :email, :message, :date)
");
$stmt->bindParam(":nom", $nom);
$stmt->bindParam(":email", $email);
$stmt->bindParam(":message", $message);
$stmt->bindParam(":date", $date);
$stmt->execute();
?>

<div class="container-carte">
    <section class="carte">
        <h2 class="merienda-H2 titre-form">Merci !</h2>
        <p>Redirection en cours</p>
    </section>
</div>

<?php
header("Location: index.php");
?>