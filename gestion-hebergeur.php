<?php
session_start();
require 'db.php';

if (!isset($_SESSION['id_client'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT s.*, p.nom_pack
    FROM serveur s
    JOIN pack p ON p.id_pack = s.id_pack
    WHERE s.id_client = :id
    ORDER BY s.date_creation DESC
");
$stmt->execute([':id' => $_SESSION['id_client']]);
$serveurs = $stmt->fetchAll();

$body_class = 'hebergeur-page';
?>
<?php include 'header.php'; ?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<main class="page-content">
    <?php if (empty($serveurs)): ?>
        <div class="description-text">
            <h3>Aucun serveur</h3>
            Vous n'avez pas encore de serveur. <a href="catalogue.php">Voir le catalogue</a>.
        </div>
    <?php else: ?>
        <div class="dashboard-header">
            <h2>Mes serveurs Minecraft</h2>
            <div class="dashboard-actions">
                <button class="btn-start">Start</button>
                <button class="btn-restart">Restart</button>
                <button class="btn-stop">Stop</button>
            </div>
        </div>

        <div class="description-text">
            <ul>
                <?php foreach ($serveurs as $s): ?>
                    <li><?= h($s['nom_serveur']) ?> — <?= h($s['nom_pack']) ?> (<?= h($s['statut_serveur']) ?>)</li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="dashboard-content">
            <div class="console-container">
                <div class="console-window" id="console-output"></div>
            </div>

            <div class="stats-container">
                <div class="stat-card">
                    <i class="fa-solid fa-wifi"></i>
                    <div class="stat-info">
                        <span class="stat-label">Address</span>
                        <span class="stat-value" id="server-address">—</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fa-solid fa-clock"></i>
                    <div class="stat-info">
                        <span class="stat-label">Uptime</span>
                        <span class="stat-value" id="uptime">—</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fa-solid fa-microchip"></i>
                    <div class="stat-info">
                        <span class="stat-label">CPU Load</span>
                        <span class="stat-value"><span id="cpu">—</span>%</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fa-solid fa-memory"></i>
                    <div class="stat-info">
                        <span class="stat-label">Memory</span>
                        <span class="stat-value"><span id="memory">—</span> MiB</span>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fa-solid fa-hard-drive"></i>
                    <div class="stat-info">
                        <span class="stat-label">Disk</span>
                        <span class="stat-value" id="disk">—</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="charts-container">
            <div class="chart-card">
                <div class="chart-header">
                    <span>CPU Load</span>
                    <span class="chart-value" id="cpu-chart-val">—</span>
                </div>
                <div class="chart-body"><canvas id="cpuChart"></canvas></div>
            </div>
            <div class="chart-card">
                <div class="chart-header">
                    <span>Memory</span>
                    <span class="chart-value" id="mem-chart-val">—</span>
                </div>
                <div class="chart-body"><canvas id="memoryChart"></canvas></div>
            </div>
            <div class="chart-card">
                <div class="chart-header">
                    <span>Network</span>
                    <div class="network-legends">
                        <i class="fa-solid fa-arrow-up" style="color: #ffcc00"></i>
                        <i class="fa-solid fa-arrow-down" style="color: #00e6e6"></i>
                    </div>
                </div>
                <div class="chart-body"><canvas id="networkChart"></canvas></div>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php include 'footer.php'; ?>
