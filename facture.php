<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_client'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT f.numero_facture, f.date_emission, f.montant_ttc,
           pa.methode_paiement,
           c.id_commande, c.id_client, c.date_commande,
           cli.pseudo, cli.email
    FROM facture f
    JOIN paiement pa ON pa.id_paiement = f.id_paiement
    JOIN commande c ON c.id_commande = pa.id_commande
    JOIN client cli ON cli.id_client = c.id_client
    WHERE f.id_facture = :id
");
$stmt->execute([':id' => $id]);
$facture = $stmt->fetch();

if (!$facture || $facture['id_client'] != $_SESSION['id_client']) {
    header('Location: compte.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT lc.quantite, lc.prix_unitaire, p.nom_pack
    FROM ligne_commande lc
    JOIN pack p ON p.id_pack = lc.id_pack
    WHERE lc.id_commande = :cmd
");
$stmt->execute([':cmd' => $facture['id_commande']]);
$lignes = $stmt->fetchAll();

$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">FACTURE <?= h($facture['numero_facture']) ?></h1>

    <div class="description-text">
        <strong>Émise le :</strong> <?= h($facture['date_emission']) ?><br>
        <strong>Client :</strong> <?= h($facture['pseudo']) ?> (<?= h($facture['email']) ?>)<br>
        <strong>Commande :</strong> #<?= $facture['id_commande'] ?><br>
        <strong>Méthode de paiement :</strong> <?= h($facture['methode_paiement']) ?>
    </div>

    <div class="description-text">
        <table style="width:100%">
            <tr><th>Pack</th><th>Prix unitaire</th><th>Quantité</th><th>Total</th></tr>
            <?php foreach ($lignes as $l): ?>
                <tr>
                    <td><?= h($l['nom_pack']) ?></td>
                    <td><?= $l['prix_unitaire'] ?> €</td>
                    <td><?= $l['quantite'] ?></td>
                    <td><?= $l['prix_unitaire'] * $l['quantite'] ?> €</td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3"><strong>Total TTC</strong></td>
                <td><strong><?= $facture['montant_ttc'] ?> €</strong></td>
            </tr>
        </table>
    </div>

    <a href="compte.php" class="back-button">Retour à mon espace</a>
</main>
<?php include 'footer.php'; ?>
