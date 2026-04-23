<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_client'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM ticket WHERE id_ticket = :id");
$stmt->execute([':id' => $id]);
$ticket = $stmt->fetch();

if (!$ticket || $ticket['id_client'] != $_SESSION['id_client']) {
    header('Location: compte.php');
    exit;
}

if (isset($_POST['contenu']) && $ticket['statut_ticket'] !== 'ferme') {
    $contenu = trim($_POST['contenu']);
    if ($contenu !== '') {
        $stmt = $pdo->prepare("INSERT INTO message (id_ticket, id_client, contenu, auteur_type) VALUES (:t, :c, :m, 'client')");
        $stmt->execute([':t' => $id, ':c' => $_SESSION['id_client'], ':m' => $contenu]);
    }
    header("Location: ticket.php?id=$id");
    exit;
}

if (isset($_POST['fermer'])) {
    $stmt = $pdo->prepare("UPDATE ticket SET statut_ticket = 'ferme', date_cloture = NOW() WHERE id_ticket = :id");
    $stmt->execute([':id' => $id]);
    header("Location: ticket.php?id=$id");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM message WHERE id_ticket = :id ORDER BY date_envoi");
$stmt->execute([':id' => $id]);
$messages = $stmt->fetchAll();

$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">TICKET #<?= $ticket['id_ticket'] ?></h1>

    <div class="description-text">
        <h3><?= h($ticket['sujet']) ?></h3>
        Statut : <strong><?= h($ticket['statut_ticket']) ?></strong> &middot;
        Ouvert le <?= h($ticket['date_creation_ticket']) ?>
    </div>

    <?php foreach ($messages as $m): ?>
        <div class="description-text">
            <strong><?= $m['auteur_type'] === 'support' ? 'Support' : 'Client' ?></strong>
            — <?= h($m['date_envoi']) ?>
            <p><?= nl2br(h($m['contenu'])) ?></p>
        </div>
    <?php endforeach; ?>

    <?php if ($ticket['statut_ticket'] !== 'ferme'): ?>
        <form method="POST" action="ticket.php?id=<?= $id ?>" class="login-form">
            <label for="contenu">Répondre</label>
            <textarea id="contenu" name="contenu" rows="4" required></textarea>
            <button type="submit">Envoyer</button>
        </form>

        <form method="POST" action="ticket.php?id=<?= $id ?>" style="margin-top:1rem">
            <button type="submit" name="fermer" value="1" class="back-button">Fermer le ticket</button>
        </form>
    <?php endif; ?>

    <p><a href="compte.php" class="back-button">Retour</a></p>
</main>
<?php include 'footer.php'; ?>
