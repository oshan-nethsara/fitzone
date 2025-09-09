<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/images/icon-1.png">
    <title>FitZone Fitness Center</title>
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/login.css" />
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="classes.html">Classes</a></li>
                <li><a href="membership.html">Membership</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="login.php">Log in</a></li>
            </ul>
        </nav>
    </header>


<main>
    <!-- Login Form Section -->
    <section id="login-section">
        <div class="container">
            <h2>Login</h2>
            <form action="process_login.php" method="POST" id="login-form">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="submit-button">Login</button>
            </form>
            <p>Don’t have an account? <a href="register.php">Register here</a></p>
        </div>
    </section><br><br><br><br><br><br>

    <!-- Error Modal -->
    <div id="errorModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="errorMessage"></p>
        </div>
    </div>

    <?php
    session_start();
    if (isset($_SESSION['error']) || isset($_SESSION['success'])) {
        $message = isset($_SESSION['error']) ? $_SESSION['error'] : $_SESSION['success'];
        echo "
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = document.getElementById('errorModal');
            var errorMessage = document.getElementById('errorMessage');
            var closeBtn = document.getElementsByClassName('close')[0];
            
            errorMessage.textContent = '$message';
            modal.style.display = 'block';

            closeBtn.onclick = function() {
                modal.style.display = 'none';
            }

            window.onclick = function(event) {
                if (event.target == modal) {
                    modal.style.display = 'none';
                }
            }
        });
        </script>
        ";
        unset($_SESSION['error']);
        unset($_SESSION['success']);
    }
    ?>
</main>

<footer>
    <p>© 2025 FitZone Fitness Center. All rights reserved.</p>
</footer>
</body>
</html>
