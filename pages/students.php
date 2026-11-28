<?php
$activePage = 'students';
$pageTitle = 'Student Management';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Students | EduManage</title>

    <link rel="stylesheet"
          href="../assets/css/dashboard.css">

    <link rel="stylesheet"
          href="../assets/css/students.css">

</head>

<body>

    <div class="dashboard-layout">

        <?php include __DIR__ . '/../includes/sidebar.php'; ?>

        <main class="main-content">

            <?php include __DIR__ . '/../includes/header.php'; ?>


            <!-- Page Heading -->

            <section class="welcome-section">

                <h1>All Students</h1>

                <p>
                    Manage student information and
                    academic records.
                </p>

                <small>
                    Frontend preview - Sample data
                </small>

            </section>


            <!-- Student Toolbar -->

            <section class="student-toolbar">

                <div class="filter-group">

                    <input
                        type="search"
                        id="searchInput"
                        placeholder="Search students..."
                        aria-label="Search students"
                    >

                    <select id="courseFilter"
                            aria-label="Filter by course">

                        <option value="">All Courses</option>

                        <option value="IT">
                            Information Technology
                        </option>

                        <option value="SE">
                            Software Engineering
                        </option>

                        <option value="CS">
                            Computer Science
                        </option>

                    </select>

                </div>

                <a href="add_student.php"
                   class="primary-btn">

                    + Add Student

                </a>

            </section>


            <!-- Students Table -->

            <section class="table-section">

                <h2>Student Records</h2>
                <p id="studentCount" class="student-count">
    Showing 3 of 3 students
</p>

                <div class="table-wrapper">

                    <table id="studentTable">

                        <thead>

                            <tr>
                                <th>Registration No.</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                            <tr data-course="IT">

                                <td>STU001</td>

                                <td>Nimal Silva</td>

                                <td>nimal@example.com</td>

                                <td>Information Technology</td>

                                <td>

                                    <div class="action-buttons">

                                        <button class="view-btn"
                                                disabled>
                                            View
                                        </button>

                                        <button class="edit-btn"
                                                disabled>
                                            Edit
                                        </button>

                                        <button class="delete-btn"
                                                disabled>
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <tr data-course="SE">

                                <td>STU002</td>

                                <td>Amali Perera</td>

                                <td>amali@example.com</td>

                                <td>Software Engineering</td>

                                <td>

                                    <div class="action-buttons">

                                        <button class="view-btn"
                                                disabled>
                                            View
                                        </button>

                                        <button class="edit-btn"
                                                disabled>
                                            Edit
                                        </button>

                                        <button class="delete-btn"
                                                disabled>
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>


                            <tr data-course="CS">

                                <td>STU003</td>

                                <td>Kamal Fernando</td>

                                <td>kamal@example.com</td>

                                <td>Computer Science</td>

                                <td>

                                    <div class="action-buttons">

                                        <button class="view-btn"
                                                disabled>
                                            View
                                        </button>

                                        <button class="edit-btn"
                                                disabled>
                                            Edit
                                        </button>

                                        <button class="delete-btn"
                                                disabled>
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>
                <p id="noResults" class="no-results" hidden>
    No students found. Try another name or course.
</p>

                <p class="preview-note">
                    Search, filters and record actions
                    will be enabled in upcoming lessons.
                </p>

            </section>

            <footer class="footer">
                &copy; 2026 EduManage.
                All rights reserved.
            </footer>

        </main>

    </div>
    <script src="../assets/js/students.js"></script>

</body>

</html>