# Arcadia — Hébergement Minecraft

Site PHP/MySQL d'hébergement de serveurs Minecraft.

## Installation

1. Démarrer Apache + MySQL (XAMPP).
2. Importer `arcadia.sql` dans phpMyAdmin.
3. Placer le projet dans `htdocs/Arcadia` et ouvrir `http://localhost/Arcadia/`.

## Les fichiers

### Fichiers communs (inclus dans toutes les pages)

| Fichier | Rôle |
|---|---|
| `db.php` | Connexion à la base + fonction `h()` pour échapper le HTML |
| `header.php` | En-tête HTML + barre de navigation |
| `footer.php` | Pied de page + lecteur audio |

### Pages publiques

| Page | Description |
|---|---|
| `index.php` | Accueil |
| `catalogue.php` | Les 3 catégories de packs |
| `categorie.php?id=X` | Liste des packs d'une catégorie |
| `pack.php?id=X` | Détail d'un pack + bouton "Commander" |
| `support.php` | FAQ |

### Authentification

| Page | Description |
|---|---|
| `register.php` | Inscription |
| `login.php` | Connexion |
| `logout.php` | Déconnexion |

### Achat

| Page | Description |
|---|---|
| `panier.php` | Voir / ajouter / retirer des packs (gère l'ajout via POST) |
| `commander.php` | Crée la commande, le paiement, la facture et les serveurs |

### Espace client (connexion requise)

| Page | Description |
|---|---|
| `compte.php` | Profil + serveurs + commandes + tickets |
| `facture.php?id=X` | Détail d'une facture |
| `gestion-hebergeur.php` | Dashboard temps réel des serveurs |
| `ticket-nouveau.php` | Ouvrir un ticket de support |
| `ticket.php?id=X` | Voir un ticket et y répondre |

## Comment chaque page est structurée

Chaque page commence pareil :

```php
<?php
session_start();   // Pour gérer la connexion
require 'db.php';  // Pour avoir accès à $pdo et h()

// ... la logique de la page (récupérer des données, traiter un formulaire...)

$body_class = '...'; // Classe CSS à appliquer au <body>
?>
<?php include 'header.php'; ?>

<!-- Le HTML de la page -->

<?php include 'footer.php'; ?>
```

## Tables utilisées

- `client` : utilisateurs (pseudo, email, mot de passe haché)
- `categorie` : Overworld, Nether, End
- `pack` : les 6 offres d'hébergement
- `commande` + `ligne_commande` : les achats
- `paiement` + `facture` : les paiements et factures
- `serveur` : les serveurs Minecraft provisionnés
- `ticket` + `message` : le support

## Notes

- Les mots de passe sont hachés avec `password_hash` (bcrypt).
- Toutes les requêtes SQL utilisent des requêtes préparées PDO.
- Le HTML qui vient de la base est échappé avec la fonction `h()` (anti-XSS).
- Le paiement est simulé : `commander.php` crée directement un paiement réussi.
