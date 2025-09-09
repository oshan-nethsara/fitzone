<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/images/icon-1.png">
    <title>FitZone Fitness Center</title>
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/register.css" />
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

    <!-- Registration Form Section -->
    <section id="register-section">
        <div class="container">
            <h2>Register</h2>
            <form action="process_registration.php" method="POST" id="register-form">
                <div class="form-group">
                    <label for="name">Username:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="submit-button">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </section>
    <!-- Error Modal -->
    <div id="errorModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <p id="errorMessage"></p>
        </div>
    </div>

    <!-- Display Error Modal -->
    <?php
    session_start();
    if (isset($_SESSION['error'])) {
        echo "
        <script>
        document.getElementById('errorMessage').textContent = '".$_SESSION['error']."';
        var modal = document.getElementById('errorModal');
        var span = document.getElementsByClassName('close')[0];

        // Display the modal
        modal.style.display = 'block';

        // Close the modal when the user clicks the close button
        span.onclick = function() {
            modal.style.display = 'none';
        }

        // Close the modal if the user clicks anywhere outside of it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        </script>
        ";
        unset($_SESSION['error']);  // Clear the error message after displaying
    }

    if (isset($_SESSION['success'])) {
        echo "
        <script>
        document.getElementById('errorMessage').textContent = '".$_SESSION['success']."';
        var modal = document.getElementById('errorModal');
        var span = document.getElementsByClassName('close')[0];

        // Display the modal
        modal.style.display = 'block';

        // Close the modal when the user clicks the close button
        span.onclick = function() {
            modal.style.display = 'none';
        }

        // Close the modal if the user clicks anywhere outside of it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
        </script>
        ";
        unset($_SESSION['success']);  // Clear the error message after displaying
    }
    ?>
</main>

<footer>
    <p>© 2025 FitZone Fitness Center. All rights reserved.</p>
</footer>
</body>
</html>
