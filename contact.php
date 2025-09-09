<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/images/icon-1.png">
    <title>FitZone Fitness Center</title>
    <link rel="stylesheet" href="assets/css/styles.css" />
    <link rel="stylesheet" href="assets/css/contact.css" />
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
    <!-- Hero Section for Contact -->
    <section id="contact-hero">
        <div class="hero-content">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you! Reach out for any inquiries or assistance.</p>
        </div>
    </section>

    <!-- Contact Information Section -->
    <section id="contact-info">
        <div class="container">
            <div class="contact-details">
                <h2>Contact Information</h2>
                <p><strong>Address:</strong> 123 Fitness St, Kurunegala, Sri Lanka</p>
                <p><strong>Email:</strong> info@fitzone.com</p>
                <p><strong>Phone:</strong> +94 123 456 789</p>
            </div>
            <div class="map">
                <h2>Our Location</h2>
                <!-- Google Maps Embed (replace src with actual embed link if available) -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3955.9365048099025!2d80.3790361!3d7.4722643!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae3398ab06be8b9%3A0x1f90e4e71e885052!2sKurunegala!5e0!3m2!1sen!2slk!4v1745650991834!5m2!1sen!2slk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section id="contact-form-section">
        <div class="container">
            <h2>Send Us a Message</h2>
            <form action="submit_contact.php" method="POST" id="contact-form">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone:</label>
                    <input type="tel" id="phone" name="phone">
                </div>
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="submit-button">Submit</button>
            </form>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section id="signup-cta">
        <div class="container">
            <h2>Ready to Join FitZone?</h2>
            <p>Become part of our fitness community and achieve your goals with us.</p>
            <a href="register.php" class="cta-button">Get Started</a>
        </div>
    </section>
</main>


<footer>
        <p>© 2025 FitZone Fitness Center. All rights reserved.</p>
    </footer>
</body>
</html
