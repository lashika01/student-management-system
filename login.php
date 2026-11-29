
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | EduManage</title>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <!-- System Logo -->

        <div class="logo">&#127891;</div>

        <h1>EduManage</h1>

        <h2>Admin Login</h2>

        <p>Welcome to Student Management System</p>


        <!-- Login Form -->

        <form action="login.php" method="POST">


            <!-- Username -->

            <div class="form-group">

                <label for="username">Username</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required
                >

            </div>


            <!-- Password -->

            <div class="form-group">

                <label for="password">Password</label>

                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        id="togglePassword"
                        class="password-toggle"
                        aria-label="Show password"
                    >
                        Show
                    </button>

                </div>

            </div>


            <!-- Sign In Button -->

            <button type="submit">
                Sign In
            </button>

        </form>

    </div>


    <!-- JavaScript Connection -->

    <script src="assets/js/login.js"></script>

</body>

</html>
