<?php
session_start();
require 'db.php';

if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if (isset($_POST['ajouter'])) {
    $id = (int)$_POST['ajouter'];
    if (isset($_SESSION['panier'][$id])) {
        $_SESSION['panier'][$id]++;
    } else {
        $_SESSION['panier'][$id] = 1;
    }
    header('Location: panier.php');
    exit;
}

if (isset($_POST['retirer'])) {
    $id = (int)$_POST['retirer'];
    unset($_SESSION['panier'][$id]);
    header('Location: panier.php');
    exit;
}

$lignes = [];
$total = 0;
foreach ($_SESSION['panier'] as $id_pack => $quantite) {
    $stmt = $pdo->prepare("SELECT * FROM pack WHERE id_pack = :id");
    $stmt->execute([':id' => $id_pack]);
    $pack = $stmt->fetch();
    if ($pack) {
        $sous_total = $pack['prix_mensuel'] * $quantite;
        $total += $sous_total;
        $lignes[] = [
            'pack' => $pack,
            'quantite' => $quantite,
            'sous_total' => $sous_total,
        ];
    }
}

$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">PANIER</h1>

    <?php if (empty($lignes)): ?>
        <div class="description-text">
            <h3>Votre panier est vide</h3>
            <a href="catalogue.php" class="back-button">Voir le catalogue</a>
        </div>
    <?php else: ?>
        <div class="description-text">
            <table style="width:100%">
                <tr>
                    <th>Pack</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th></th>
                </tr>
                <?php foreach ($lignes as $l): ?>
                    <tr>
                        <td><?= h($l['pack']['nom_pack']) ?></td>
                        <td><?= $l['pack']['prix_mensuel'] ?> €</td>
                        <td><?= $l['quantite'] ?></td>
                        <td><?= $l['sous_total'] ?> €</td>
                        <td>
                            <form method="POST" action="panier.php">
                                <button type="submit" name="retirer" value="<?= $l['pack']['id_pack'] ?>" class="back-button">Retirer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td><strong><?= $total ?> €</strong></td>
                    <td></td>
                </tr>
            </table>

            <form method="POST" action="commander.php">
                <button type="submit" class="buy-button">Procéder au paiement</button>
            </form>
        </div>
    <?php endif; ?>
</main>
<?php include 'footer.php'; ?>
