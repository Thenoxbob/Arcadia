<?php
session_start();
require 'db.php';
$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main>
    <h1>Support</h1>

    <div class="description-text">
        <h3>Questions fréquentes</h3>
        Quelques questions que nos clients ont l'habitude de nous poser sur les offres d'hébergement Minecraft.
    </div>
    <div class="description-text">
        <h3>Pourquoi choisir Arcadia ?</h3>
        Arcadia se distingue en étant plus qu'un simple hébergeur. Nous sommes le partenaire de choix de milliers de projets Minecraft.
    </div>
    <div class="description-text">
        <h3>Puis-je changer mon offre sans réinstaller mon serveur ?</h3>
        Oui, vous pouvez changer d'offre à tout moment via votre espace client sans avoir besoin de réinstaller.
    </div>
    <div class="description-text">
        <h3>Quelle offre choisir pour mon projet ?</h3>
        Cela dépend du nombre de joueurs, des plugins/mods, et de la version du serveur. Pour les versions 1.16+, prenez au minimum 4 Go de RAM.
    </div>
    <div class="description-text">
        <h3>Puis-je résilier mon offre quand je veux ?</h3>
        Oui, vous pouvez résilier à tout moment depuis votre espace client.
    </div>

    <div class="description-text">
        <h3>Besoin d'aide ?</h3>
        <?php if (isset($_SESSION['id_client'])): ?>
            <a href="ticket-nouveau.php" class="back-button">Ouvrir un ticket</a>
        <?php else: ?>
            <a href="login.php" class="back-button">Connectez-vous</a> pour ouvrir un ticket.
        <?php endif; ?>
    </div>
</main>
<?php include 'footer.php'; ?>
