<?php
session_start();
require 'db.php';

$categories = $pdo->query("SELECT * FROM categorie ORDER BY id_categorie")->fetchAll();

$body_class = 'catalogue-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font">Catalogue</h1>

    <div class="category-grid">
        <?php foreach ($categories as $cat):
        
            $stmt = $pdo->prepare("SELECT MIN(prix_mensuel) AS min, MAX(prix_mensuel) AS max FROM pack WHERE id_categorie = :id");
            $stmt->execute([':id' => $cat['id_categorie']]);
            $prix = $stmt->fetch();
            $classe = strtolower($cat['nom_categorie']);
        ?>
            <a href="categorie.php?id=<?= $cat['id_categorie'] ?>" class="category-card <?= $classe ?>-box">
                Pack <?= h($cat['nom_categorie']) ?><br><br>
                <?= $prix['min'] ?>€ - <?= $prix['max'] ?>€
            </a>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'footer.php'; ?>
