<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="../../css/style.css">

    <style>
        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .report-btn {
            padding: 10px 15px;
            background-color: #2980b9;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
<?php include '../includes/navbar.php'; ?>

<!-- Welcome Modal for First-Time Users -->
<div id="welcomeModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Bienvenue dans le Système de Présence PAW !</h2>
        <p>Comme administrateur, vous pouvez :</p>
        <ul>
            <li><strong>Gérer les étudiants :</strong> Ajouter, modifier ou supprimer des étudiants</li>
            <li><strong>Consulter les rapports :</strong> Voir les statistiques de présence et exporter les données</li>
            <li><strong>Gérer les justifications :</strong> Approuver ou refuser les demandes de justification</li>
            <li><strong>Importer/Exporter :</strong> Utiliser les formats Excel pour la gestion des étudiants</li>
        </ul>
        <p>Commencez par explorer le dashboard ci-dessous !</p>
        <button id="startTourBtn" class="btn">Commencer la visite guidée</button>
    </div>
</div>

<style>
.modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}
.modal-content {
    background-color: #fff;
    margin: 10% auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 600px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}
.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}
.close:hover { color: #000; }
#startTourBtn {
    background-color: #0078d7;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}
#startTourBtn:hover { background-color: #005bb5; }
</style>

<h2>Dashboard Admin</h2>

<div style="margin-bottom: 20px;">
    <a href="../../backend/export_attendance.php" class="btn report-btn">Exporter Présences</a>
    <a href="reporting.html" class="btn report-btn" style="background-color: #27ae60;">📊 Voir les Rapports</a>
    <button id="refreshStats" class="btn report-btn" style="background-color: #f39c12;">🔄 Actualiser Stats</button>
</div>

<div id="stats"></div>

<script>
$(document).ready(function () {
    loadDashboardStats();

    $('#refreshStats').click(function() {
        loadDashboardStats();
        if(window.showToast) showToast("Statistiques actualisées ✅");
    });

    function loadDashboardStats() {
        $.ajax({
            url: "../../backend/admin/get_dashboard_stats.php",
            method: "GET",
            dataType: "json",
            success: function (s) {
                $("#stats").html(`
                    <div class="card">
                        <h3>👥 Utilisateurs</h3>
                        <p>Étudiants: <strong>${s.students}</strong></p>
                        <p>Professeurs: <strong>${s.teachers}</strong></p>
                    </div>
                    <div class="card">
                        <h3>📅 Activité Aujourd'hui</h3>
                        <p>Sessions: <strong>${s.sessions_today}</strong></p>
                    </div>
                `);
            },
            error: function () {
                if(window.showToast) showToast("Erreur lors du chargement du dashboard ❌", false);
                else alert("Erreur lors du chargement du dashboard");
            }
        });
    }
});
</script>

</body>
</html>
