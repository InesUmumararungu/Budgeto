<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=connexion");
    exit();
}
$prenom = $_SESSION['user']['prenom'];

// INCLUSION DU FICHIER QUI PRÉPARE LES DONNÉES
include('controller/dashboard/dashboardController.php');
?>

<link rel="stylesheet" href="public/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="dashboard-container">
    <h1 class="welcome-text">Bienvenue sur votre tableau de bord, <?= htmlspecialchars($prenom) ?> !</h1>

    <div class="summary-row">
        <div class="summary-card">
            <h3>Total Revenus (Ce mois)</h3>
            <div class="amount text-green">+ <?= number_format($totalRevenus, 2, ',', ' ') ?> €</div>
        </div>
        <div class="summary-card">
            <h3>Total Dépenses (Ce mois)</h3>
            <div class="amount text-red">- <?= number_format($totalDepenses, 2, ',', ' ') ?> €</div>
        </div>
        <div class="summary-card" style="background: #f0f8ff;">
            <h3>Reste à vivre</h3>
            <div class="amount text-blue">= <?= number_format($resteAVivre, 2, ',', ' ') ?> €</div>
        </div>
    </div>

    <div class="charts-row">
        <div class="chart-container">
            <h2>Total Dépenses <?= $nomMoisAffiche ?></h2>
            <div class="canvas-wrapper">
                <canvas id="depensesChart"></canvas>
            </div>
        </div>

        <div class="chart-container">
            <h2>Total Revenus (<?= $nomMoisAffiche ?>)</h2>
            <div class="canvas-wrapper">
                <canvas id="revenusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // --- Graphique des Dépenses ---
    const ctxDepenses = document.getElementById('depensesChart').getContext('2d');
    new Chart(ctxDepenses, {
        type: 'doughnut',
        data: {
            labels: <?= $depensesLabels ?>, 
            datasets: [{
                data: <?= $depensesMontants ?>, 
                backgroundColor: ['#e74c3c', '#f39c12', '#3498db', '#9b59b6', '#34495e'],
                borderWidth: 2, borderColor: '#ffffff', hoverOffset: 5
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // --- Graphique des Revenus ---
    const ctxRevenus = document.getElementById('revenusChart').getContext('2d');
    new Chart(ctxRevenus, {
        type: 'doughnut',
        data: {
            labels: <?= $revenusLabels ?>, 
            datasets: [{
                data: <?= $revenusMontants ?>, 
                backgroundColor: ['#2ecc71', '#1abc9c', '#f1c40f'],
                borderWidth: 2, borderColor: '#ffffff', hoverOffset: 5
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '65%',
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>