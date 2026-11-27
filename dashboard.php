
<?php
$activePage = 'dashboard';
$pageTitle = 'Dashboard';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | EduManage</title>

    <link rel="stylesheet"
          href="assets/css/dashboard.css">

</head>

<body>

    <div class="dashboard-layout">

        <!-- Sidebar -->

        <?php include __DIR__ . '/includes/sidebar.php'; ?>


        <!-- Main Content -->

        <main class="main-content">

            <!-- Header -->

            <?php include __DIR__ . '/includes/header.php'; ?>


            <!-- Welcome Section -->

            <section class="welcome-section">

                <h1>Welcome, Admin!</h1>

                <p>
                    Here is your academic overview.
                </p>

                <!-- <small>Frontend preview - Sample data</small> -->

            </section>


            <!-- Dashboard Cards -->

            <section class="stats-grid">

                <div class="stat-card students-card">

                    <div class="stat-icon">👥</div>

                    <h2>150</h2>

                    <p>Total Students</p>

                </div>


                <div class="stat-card teachers-card">

                    <div class="stat-icon">👨‍🏫</div>

                    <h2>12</h2>

                    <p>Total Teachers</p>

                </div>


                <div class="stat-card courses-card">

                    <div class="stat-icon">📚</div>

                    <h2>8</h2>

                    <p>Total Courses</p>

                </div>


                <div class="stat-card attendance-card">

                    <div class="stat-icon">📅</div>

                    <h2>95%</h2>

                    <p>Attendance Rate</p>

                </div>

            </section>


            <!-- Recent Students Table -->

            <section class="table-section">

                <h2>Recent Students</h2>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>Registration No.</th>
                                <th>Full Name</th>
                                <th>Course</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <tr>
                                <td>STU001</td>
                                <td>Nimal Silva</td>
                                <td>Information Technology</td>
                                <td>
                                    <span class="status">
                                        Active
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>STU002</td>
                                <td>Amali Perera</td>
                                <td>Software Engineering</td>
                                <td>
                                    <span class="status">
                                        Active
                                    </span>
                                </td>
                            </tr>

                            <tr>
                                <td>STU003</td>
                                <td>Kamal Fernando</td>
                                <td>Computer Science</td>
                                <td>
                                    <span class="status">
                                        Active
                                    </span>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- Footer -->

            <footer class="footer">

                &copy; 2026 EduManage.
                All rights reserved.

            </footer>

        </main>

    </div>

</body>

</html>
