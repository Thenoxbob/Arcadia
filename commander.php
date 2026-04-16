<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_client'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit;
}

$id_client = $_SESSION['id_client'];

$packs = [];
$total = 0;
foreach ($_SESSION['panier'] as $id_pack => $quantite) {
    $stmt = $pdo->prepare("SELECT * FROM pack WHERE id_pack = :id");
    $stmt->execute([':id' => $id_pack]);
    $p = $stmt->fetch();
    if ($p) {
        $packs[] = ['pack' => $p, 'quantite' => $quantite];
        $total += $p['prix_mensuel'] * $quantite;
    }
}

$stmt = $pdo->prepare("INSERT INTO commande (id_client, statut_commande, montant_total) VALUES (:c, 'payee', :t)");
$stmt->execute([':c' => $id_client, ':t' => $total]);
$id_commande = $pdo->lastInsertId();

foreach ($packs as $item) {
    $stmt = $pdo->prepare("INSERT INTO ligne_commande (id_commande, id_pack, quantite, prix_unitaire) VALUES (:cmd, :pack, :q, :prix)");
    $stmt->execute([
        ':cmd' => $id_commande,
        ':pack' => $item['pack']['id_pack'],
        ':q' => $item['quantite'],
        ':prix' => $item['pack']['prix_mensuel'],
    ]);
}

$stmt = $pdo->prepare("INSERT INTO paiement (id_commande, montant_paye, statut_paiement, methode_paiement) VALUES (:cmd, :m, 'reussi', 'simulation')");
$stmt->execute([':cmd' => $id_commande, ':m' => $total]);
$id_paiement = $pdo->lastInsertId();

$numero = 'F' . date('Y') . '-' . str_pad($id_paiement, 6, '0', STR_PAD_LEFT);
$stmt = $pdo->prepare("INSERT INTO facture (id_paiement, numero_facture, date_emission, montant_ttc) VALUES (:p, :n, CURDATE(), :m)");
$stmt->execute([':p' => $id_paiement, ':n' => $numero, ':m' => $total]);

foreach ($packs as $item) {
    for ($i = 0; $i < $item['quantite']; $i++) {
        $nom = $item['pack']['nom_pack'] . ' #' . $id_commande . '-' . ($i + 1);
        $stmt = $pdo->prepare("
            INSERT INTO serveur (id_client, id_pack, id_commande, nom_serveur, date_expiration)
            VALUES (:cli, :pack, :cmd, :nom, DATE_ADD(NOW(), INTERVAL 1 MONTH))
        ");
        $stmt->execute([
            ':cli' => $id_client,
            ':pack' => $item['pack']['id_pack'],
            ':cmd' => $id_commande,
            ':nom' => $nom,
        ]);
    }
}

$_SESSION['panier'] = [];
header('Location: compte.php');
exit;
