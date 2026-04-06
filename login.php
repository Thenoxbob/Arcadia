<?php
session_start();
require 'db.php';

if (isset($_SESSION['id_client'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$pseudo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($pseudo === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT id_client, pseudo, mot_de_passe FROM client WHERE pseudo = :pseudo");
        $stmt->execute([':pseudo' => $pseudo]);
        $client = $stmt->fetch();

        if ($client && password_verify($password, $client['mot_de_passe'])) {
            $_SESSION['id_client'] = $client['id_client'];
            $_SESSION['pseudo'] = $client['pseudo'];
            header('Location: index.php');
            exit;
        }
        $error = "Pseudo ou mot de passe incorrect.";
    }
}

$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">LOGIN</h1>

    <?php if (isset($_GET['registered'])): ?>
        <div class="success-box">Votre compte a été créé. Vous pouvez maintenant vous connecter.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error-box"><?= h($error) ?></div>
    <?php endif; ?>

    <form class="login-form" method="POST" action="login.php">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" value="<?= h($pseudo) ?>" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>
        <p class="signup-link">Pas encore de compte ? <a href="register.php">Créez-en un</a></p>
    </form>
</main>
<?php include 'footer.php'; ?>
