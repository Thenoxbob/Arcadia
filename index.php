<?php
session_start();
require 'db.php';
$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">ARCADIA</h1>

    <div class="description-text">
        <h3>🚀 Hébergement de Serveurs Minecraft Haute Performance</h3>
        Bienvenue sur Arcadia, votre solution d'hébergement dédiée aux serveurs Minecraft rapides, stables et sécurisés.
        Que vous souhaitiez créer un serveur survie entre amis, un monde créatif, un Skyblock ou un serveur moddé,
        nous mettons à votre disposition une infrastructure puissante pour garantir une expérience de jeu fluide et sans lag.
    </div>

    <div class="description-text">
        <h3>⚡ Performance Optimale</h3>
        Nos serveurs utilisent des processeurs haute fréquence et des SSD NVMe pour assurer une latence minimale.
    </div>

    <div class="description-text">
        <h3>🔒 Sécurité &amp; Fiabilité</h3>
        Protection anti-DDoS incluse, sauvegardes automatiques et disponibilité 24/7.
    </div>

    <div class="description-text">
        <h3>🛠️ Gestion Simple</h3>
        Panneau de contrôle intuitif, accès FTP complet et support réactif.
    </div>
</main>
<?php include 'footer.php'; ?>
