<?php
$baseUrl = '/student-management-system/';
?>

<aside class="sidebar">

    <div class="brand">
        <span>🎓</span>
        <h2>EduManage</h2>
    </div>

    <p class="menu-title">MAIN MENU</p>

    <nav class="navigation">

        <a href="<?= $baseUrl ?>dashboard.php"
           class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
            🏠 Dashboard
        </a>

        <a href="<?= $baseUrl ?>pages/students.php"
           class="<?= $activePage === 'students' ? 'active' : '' ?>">
            👥 Students
        </a>

        <a href="#">👨‍🏫 Teachers</a>

        <a href="#">📚 Courses</a>

        <a href="#">📅 Attendance</a>

        <a href="#">📝 Marks</a>

        <a href="#">⚙️ Settings</a>

        <a href="<?= $baseUrl ?>login.php">
            🚪 Back to Login
        </a>

    </nav>

</aside>