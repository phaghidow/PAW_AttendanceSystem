<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.html');
    exit;
}
$role = $_SESSION['role'];
$current_page = basename($_SERVER['REQUEST_URI'], '.html');
if (strpos($current_page, '.php') !== false) {
    $current_page = basename($_SERVER['REQUEST_URI'], '.php');
}
?>
<nav class="navbar">
    <div class="navbar-container">
        <div class="navbar-brand">
            <a href="#"><span class="logo">PAW</span> Attendance System</a>
        </div>
        <div class="breadcrumb">
            <span id="breadcrumb-home">Home</span>
            <span id="breadcrumb-current"></span>
        </div>
        <ul class="navbar-menu">
            <?php if ($role === 'admin'): ?>
                <li><a href="home.php" class="<?php echo ($current_page === 'home') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="add_student.html" class="<?php echo ($current_page === 'add_student') ? 'active' : ''; ?>">Add Student</a></li>
                <li><a href="student_list.html" class="<?php echo ($current_page === 'student_list') ? 'active' : ''; ?>">Student List</a></li>
                <li><a href="justifications.html" class="<?php echo ($current_page === 'justifications') ? 'active' : ''; ?>">Justifications</a></li>
                <li><a href="reporting.html" class="<?php echo ($current_page === 'reporting') ? 'active' : ''; ?>">Reports</a></li>
                <li><a href="statistics.html" class="<?php echo ($current_page === 'statistics') ? 'active' : ''; ?>">Statistics</a></li>
            <?php elseif ($role === 'professor'): ?>
                <li><a href="home.php" class="<?php echo ($current_page === 'home') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="session.html" class="<?php echo ($current_page === 'session') ? 'active' : ''; ?>">Session</a></li>
                <li><a href="summary.php" class="<?php echo ($current_page === 'summary') ? 'active' : ''; ?>">Summary</a></li>
            <?php elseif ($role === 'student'): ?>
                <li><a href="home.php" class="<?php echo ($current_page === 'home') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="attendance.html" class="<?php echo ($current_page === 'attendance') ? 'active' : ''; ?>">My Attendance</a></li>
                <li><a href="justify.html" class="<?php echo ($current_page === 'justify') ? 'active' : ''; ?>">Justify</a></li>
            <?php endif; ?>
            <li><a href="../../backend/logout.php">Logout</a></li>
        </ul>
        <div class="navbar-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.querySelector('.navbar-toggle');
    const menu = document.querySelector('.navbar-menu');
    toggle.addEventListener('click', function() {
        menu.classList.toggle('active');
    });
});
</script>
