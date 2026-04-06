<?php
session_start();
require 'db.php';

if (isset($_SESSION['id_client'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
$pseudo = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['confirm-password'] ?? '';

    if (strlen($pseudo) < 3 || strlen($pseudo) > 50) {
        $errors[] = "Le pseudo doit faire entre 3 et 50 caractères.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'adresse email n'est pas valide.";
    }
    if (strlen($password) < 8) {
        $errors[] = "Le mot de passe doit faire au moins 8 caractères.";
    }
    if ($password !== $password_confirm) {
        $errors[] = "Les deux mots de passe ne correspondent pas.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id_client FROM client WHERE pseudo = :pseudo OR email = :email");
        $stmt->execute([':pseudo' => $pseudo, ':email' => $email]);
        if ($stmt->fetch()) {
            $errors[] = "Ce pseudo ou cet email est déjà utilisé.";
        }
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("INSERT INTO client (pseudo, email, mot_de_passe) VALUES (:pseudo, :email, :mdp)");
        $stmt->execute([':pseudo' => $pseudo, ':email' => $email, ':mdp' => $hash]);

        header('Location: login.php?registered=1');
        exit;
    }
}

$body_class = 'overworld-page';
?>
<?php include 'header.php'; ?>
<main class="page-content">
    <h1 class="pack-title minecraft-font overworld-title">CRÉER UN COMPTE</h1>

    <?php if ($errors): ?>
        <div class="error-box">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= h($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="login-form" method="POST" action="register.php">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" value="<?= h($pseudo) ?>" minlength="3" maxlength="50" required>

        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= h($email) ?>" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" minlength="8" required>

        <label for="confirm-password">Confirmez le mot de passe</label>
        <input type="password" id="confirm-password" name="confirm-password" minlength="8" required>

        <button type="submit">S'inscrire</button>
        <p class="signup-link">Déjà un compte ? <a href="login.php">Se connecter</a></p>
    </form>
</main>
<?php include 'footer.php'; ?>
