<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arcadia</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="<?= isset($body_class) ? h($body_class) : '' ?>">
    <header>
        <nav class="blurry-nav">
            <div class="logo">
                <a href="index.php">
                    <img src="image/logo.jpg" alt="Logo Arcadia" class="logo-img">
                </a>
            </div>
            <ul>
                <li><a href="index.php">Accueil</a></li>
                <li><a href="catalogue.php">Catalogue</a></li>
                <li><a href="gestion-hebergeur.php">Gestion hébergeur</a></li>
                <li><a href="support.php">Support</a></li>
                <li><a href="panier.php">Panier</a></li>
                <?php if (isset($_SESSION['id_client'])): ?>
                    <li><a href="compte.php"><?= h($_SESSION['pseudo']) ?></a></li>
                    <li><a href="logout.php">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
            <button id="music-toggle" aria-label="Couper la musique">🔊</button>
        </nav>
    </header>
