<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Professeur – Accueil</title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <link rel="stylesheet" href="../../css/style.css">
    <style>
        h2 { text-align: center; color: #0078d7; margin: 20px 0; }
        .card { 
            width: 90%; max-width: 900px; 
            margin: 20px auto; 
            background: white; 
            padding: 25px; 
            border-radius: 12px; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1); 
        }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #333; padding: 10px; text-align: center; }
        th { background-color: #0078d7; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { 
            padding: 8px 15px; 
            background: #0078d7; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            text-decoration: none; 
            display: inline-block; 
        }
        .btn:hover { background: #005bb5; }
        @media (max-width: 600px) {
            table, th, td { font-size: 12px; }
        }
    </style>
</head>
<body>
<?php include '../includes/navbar.php'; ?>

<div class="card">
    <h2>Mes Cours</h2>
    <div id="loading" class="loading">Chargement des cours...</div>
    <table id="courses-table" style="display:none;">
        <thead>
            <tr>
                <th>Cours</th>
                <th>Groupe</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="courses-tbody">
        </tbody>
    </table>

    <a class="btn" href="summary.html">Voir résumé des présences</a>
</div>

<div id="toast" class="toast"></div>

<script src="../js/main.js"></script>
<script>
$(document).ready(function() {
    // Check for first login
    <?php
    session_start();
    if(isset($_SESSION['first_login']) && $_SESSION['first_login']) {
        echo "WelcomeModal.show('professor');";
        unset($_SESSION['first_login']); // Clear the flag after showing
    }
    ?>

    // Load courses via AJAX
    ajaxGet('../backend/get_courses.php', {}, function(data) {
        $('#loading').hide();
        $('#courses-table').show();
        let html = '';
        data.forEach(course => {
            html += `<tr>
                <td>${course.course_id}</td>
                <td>${course.group}</td>
                <td><a class='btn' href='session.html?course=${course.course_id}&group=${course.group}'>Ouvrir session</a></td>
            </tr>`;
        });
        $('#courses-tbody').html(html);
    });
});
</script>

</body>
</html>
