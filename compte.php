<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_client'])) {
    header('Location: login.php');
    exit;
}

$id_client = $_SESSION['id_client'];

$stmt = $pdo->prepare("SELECT pseudo, email, date_inscription FROM client WHERE id_client = :id");
$stmt->execute([':id' => $id_client]);
$client = $stmt->fetch();

$stmt = $pdo->prepare("
    SELECT s.*, p.nom_pack
    FROM serveur s
    JOIN pack p ON p.id_pack = s.id_pack
    WHERE s.id_client = :id
    ORDER BY s.date_creation DESC
");
$stmt->execute([':id' => $id_client]);
$serveurs = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT c.id_commande, c.date_commande, c.statut_commande, c.montant_total,
           f.id_facture, f.numero_facture
    FROM commande c
    LEFT JOIN paiement pa ON pa.id_commande = c.id_commande
    LEFT JOIN facture f ON f.id_paiement = pa.id_paiement
    WHERE c.id_client = :id
    ORDER BY c.date_commande DESC
");
$stmt->execute([':id' => $id_client]);
$commandes = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM ticket WHERE id_client = :id ORDER BY date_creation_ticket DESC");
$stmt->execute([':id' => $id_client]);
$tickets = $stmt->fetchAll();

$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">MON ESPACE</h1>

    <div class="description-text">
        <h3>Profil</h3>
        Pseudo : <strong><?= h($client['pseudo']) ?></strong><br>
        Email : <?= h($client['email']) ?><br>
        Inscrit le : <?= h($client['date_inscription']) ?>
    </div>

    <div class="description-text">
        <h3>Mes serveurs</h3>
        <?php if (empty($serveurs)): ?>
            Aucun serveur. <a href="catalogue.php">Voir le catalogue</a>.
        <?php else: ?>
            <table style="width:100%">
                <tr><th>Nom</th><th>Pack</th><th>Statut</th><th>Expire le</th></tr>
                <?php foreach ($serveurs as $s): ?>
                    <tr>
                        <td><?= h($s['nom_serveur']) ?></td>
                        <td><?= h($s['nom_pack']) ?></td>
                        <td><?= h($s['statut_serveur']) ?></td>
                        <td><?= h($s['date_expiration']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <div class="description-text">
        <h3>Mes commandes</h3>
        <?php if (empty($commandes)): ?>
            Aucune commande.
        <?php else: ?>
            <table style="width:100%">
                <tr><th>N°</th><th>Date</th><th>Statut</th><th>Montant</th><th>Facture</th></tr>
                <?php foreach ($commandes as $c): ?>
                    <tr>
                        <td>#<?= $c['id_commande'] ?></td>
                        <td><?= h($c['date_commande']) ?></td>
                        <td><?= h($c['statut_commande']) ?></td>
                        <td><?= $c['montant_total'] ?> €</td>
                        <td>
                            <?php if ($c['numero_facture']): ?>
                                <a href="facture.php?id=<?= $c['id_facture'] ?>"><?= h($c['numero_facture']) ?></a>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <div class="description-text">
        <h3>Mes tickets</h3>
        <a href="ticket-nouveau.php" class="back-button">Ouvrir un ticket</a><br><br>
        <?php if (empty($tickets)): ?>
            Aucun ticket.
        <?php else: ?>
            <table style="width:100%">
                <tr><th>Sujet</th><th>Statut</th><th>Date</th><th></th></tr>
                <?php foreach ($tickets as $t): ?>
                    <tr>
                        <td><?= h($t['sujet']) ?></td>
                        <td><?= h($t['statut_ticket']) ?></td>
                        <td><?= h($t['date_creation_ticket']) ?></td>
                        <td><a href="ticket.php?id=<?= $t['id_ticket'] ?>">Ouvrir</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</main>
<?php include 'footer.php'; ?>
