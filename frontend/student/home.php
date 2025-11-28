<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil Étudiant — PAW Attendance System</title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f8fafc;
            margin: 0;
            padding: 0;
        }
        header {
            background: linear-gradient(135deg, #0078d7, #00a8ff);
            color: white;
            text-align: center;
            padding: 20px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        h2 { margin: 20px 0; text-align: center; color: #0078d7; }
        .card {
            width: 90%;
            max-width: 500px;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card button {
            display: block;
            width: 80%;
            margin: 12px auto;
            padding: 12px;
            background: #0078d7;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .card button:hover { background: #005bb5; }
        #content { width: 90%; max-width: 900px; margin: 20px auto; }
    </style>
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<header>
    <h1>Bienvenue Étudiant</h1>
</header>

<h2>Accueil Étudiant</h2>

<div class="card">
    <h3>Mes Actions</h3>
    <button id="btn_attendance">Prendre Présence</button>
    <button id="btn_history" style="background: #00b894;">Historique des Présences</button>
</div>

<div id="content"></div>

<script>
$(document).ready(function() {
    $("#btn_attendance").click(function() {
        $("#content").load("attendance.html");
    });

    $("#btn_history").click(function() {
        $("#content").load("history.html");
    });
});
</script>

<div id="toast" class="toast"></div>

</body>
</html>
