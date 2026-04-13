<?php
session_start();
require 'db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT p.*, c.nom_categorie
    FROM pack p
    JOIN categorie c ON c.id_categorie = p.id_categorie
    WHERE p.id_pack = :id
");
$stmt->execute([':id' => $id]);
$pack = $stmt->fetch();

if (!$pack) {
    header('Location: catalogue.php');
    exit;
}

$nom_image = strtolower(str_replace('Pack ', '', $pack['nom_pack']));
$nom_image = str_replace(' ', '-', $nom_image);
if ($nom_image === 'villageois') $nom_image = 'villager'; // exception
$image = "image/$nom_image.gif";

$classe = strtolower($pack['nom_categorie']);
$body_class = $classe . '-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font <?= $classe ?>-title"><?= h($pack['nom_pack']) ?></h1>

    <div class="pack-container">
        <div class="perfpack-<?= $classe ?>-text">
            <h3>
                🔲CPU <?= $pack['cpu_vcores'] ?> vCores<br>
                📟RAM <?= $pack['ram_go'] ?> Go<br>
                🖴 Stockage <?= $pack['stockage_go'] ?> Go<br>
                🗪 Support <?= h($pack['type_support']) ?><br><br>
                Recommandé pour <?= $pack['joueurs_recommandes'] ?> joueurs<br>
                <?= $pack['prix_mensuel'] ?> € /mois
            </h3>
            <form method="POST" action="panier.php">
                <input type="hidden" name="ajouter" value="<?= $pack['id_pack'] ?>">
                <button type="submit" class="buy-button">Commander</button>
            </form>
        </div>
        <img src="<?= $image ?>" alt="<?= h($pack['nom_pack']) ?>" class="pack-image">
    </div>

    <a href="categorie.php?id=<?= $pack['id_categorie'] ?>" class="back-button">Retour</a>
</main>
<?php include 'footer.php'; ?>
