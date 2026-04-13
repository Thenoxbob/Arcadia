<?php
session_start();
require 'db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM categorie WHERE id_categorie = :id");
$stmt->execute([':id' => $id]);
$cat = $stmt->fetch();

if (!$cat) {
    header('Location: catalogue.php');
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM pack WHERE id_categorie = :id ORDER BY prix_mensuel");
$stmt->execute([':id' => $id]);
$packs = $stmt->fetchAll();

$classe = strtolower($cat['nom_categorie']);
$body_class = $classe . '-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font <?= $classe ?>-title">PACK <?= h(strtoupper($cat['nom_categorie'])) ?></h1>

    <div class="pack-boxes">
        <?php foreach ($packs as $p): ?>
            <a href="pack.php?id=<?= $p['id_pack'] ?>" class="host-pack-card <?= $classe ?>-box">
                <?= h($p['nom_pack']) ?><br><br>
                <?= $p['prix_mensuel'] ?>€
            </a>
        <?php endforeach; ?>
    </div>

    <a href="catalogue.php" class="back-button">Retour au catalogue</a>
</main>
<?php include 'footer.php'; ?>
