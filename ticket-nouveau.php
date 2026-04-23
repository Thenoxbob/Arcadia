<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_client'])) {
    header('Location: login.php');
    exit;
}

$errors = [];
$sujet = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($sujet) < 3) {
        $errors[] = "Le sujet doit faire au moins 3 caractères.";
    }
    if (strlen($message) < 5) {
        $errors[] = "Le message doit faire au moins 5 caractères.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO ticket (id_client, sujet) VALUES (:c, :s)");
        $stmt->execute([':c' => $_SESSION['id_client'], ':s' => $sujet]);
        $id_ticket = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO message (id_ticket, id_client, contenu, auteur_type) VALUES (:t, :c, :m, 'client')");
        $stmt->execute([':t' => $id_ticket, ':c' => $_SESSION['id_client'], ':m' => $message]);

        header("Location: ticket.php?id=$id_ticket");
        exit;
    }
}

$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">NOUVEAU TICKET</h1>

    <?php if ($errors): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= h($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="login-form" method="POST" action="ticket-nouveau.php">
        <label for="sujet">Sujet</label>
        <input type="text" id="sujet" name="sujet" value="<?= h($sujet) ?>" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" required><?= h($message) ?></textarea>

        <button type="submit">Ouvrir le ticket</button>
        <p class="signup-link"><a href="compte.php">Retour à mon espace</a></p>
    </form>
</main>
<?php include 'footer.php'; ?>
