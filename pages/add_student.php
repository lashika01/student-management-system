<?php
$activePage = 'students';
$pageTitle = 'Add Student';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Student | EduManage</title>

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

            <section class="welcome-section">

                <h1>Register New Student</h1>

                <p>Enter student information below.</p>

            </section>

            <section class="student-form-card">

                <h2>Student Information</h2>

                <form action="add_student.php" method="POST">

                    <div class="form-grid">


                        <!-- Registration Number -->

                        <div class="form-group">

                            <label for="registration_number">
                                Registration Number *
                            </label>

                            <input
                                type="text"
                                id="registration_number"
                                name="registration_number"
                                placeholder="STU004"
                                maxlength="30"
                                required
                            >

                        </div>


                        <!-- Full Name -->

                        <div class="form-group">

                            <label for="full_name">
                                Full Name *
                            </label>

                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                placeholder="Enter full name"
                                maxlength="100"
                                required
                            >

                        </div>


                        <!-- Email -->

                        <div class="form-group">

                            <label for="email">Email *</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="student@example.com"
                                maxlength="150"
                                required
                            >

                        </div>


                        <!-- Phone -->

                        <div class="form-group">

                            <label for="phone">Phone Number</label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="0770000000"
                                maxlength="20"
                            >

                        </div>


                        <!-- Date of Birth -->

                        <div class="form-group">

                            <label for="date_of_birth">
                                Date of Birth
                            </label>

                            <input
                                type="date"
                                id="date_of_birth"
                                name="date_of_birth"
                            >

                        </div>


                        <!-- Gender -->

                        <div class="form-group">

                            <label for="gender">Gender</label>

                            <select id="gender" name="gender">

                                <option value="">
                                    Select Gender
                                </option>

                                <option value="Male">Male</option>

                                <option value="Female">Female</option>

                                <option value="Other">Other</option>

                            </select>

                        </div>


                        <!-- Course -->

                        <div class="form-group full-width">

                            <label for="course_id">
                                Course
                            </label>

                            <select id="course_id" name="course_id">

                                <option value="">
                                    Select Course
                                </option>

                                <option value="1">
                                    Information Technology
                                </option>

                            </select>

                        </div>


                        <!-- Address -->

                        <div class="form-group full-width">

                            <label for="address">Address</label>

                            <textarea
                                id="address"
                                name="address"
                                placeholder="Enter student address"
                                rows="4"
                            ></textarea>

                        </div>

                    </div>


                    <!-- Buttons -->

                    <div class="form-buttons">

                        <button type="submit"
                                class="primary-btn"
                                disabled>

                            Save Student

                        </button>

                        <button type="reset"
                                class="secondary-btn">

                            Reset

                        </button>

                        <a href="students.php"
                           class="secondary-btn">

                            Cancel

                        </a>

                    </div>

                    <p class="preview-note">
                        Frontend preview only.
                        Database saving is not enabled yet.
                    </p>

                </form>

            </section>

            <footer class="footer">
                &copy; 2026 EduManage.
                All rights reserved.
            </footer>

        </main>

    </div>

</body>

</html>