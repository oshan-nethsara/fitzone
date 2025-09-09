<?php
session_start();
include '../includes/db_connect.php'; // Adjust path as needed

// Check if the user is logged in and has the role of 'customer'
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user details from the database
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - FitZone</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <header>
        <h1>FitZone Customer Dashboard</h1>
        <a href="../logout.php" class="logout-button">Logout</a>
    </header>
    <main>
        <section id="dashboard-menu">
            <h2>Your Account</h2>
            <ul>
                <li><a href="?page=personal_details">Personal Details</a></li>
                <li><a href="?page=appointments">Make Appointments</a></li>
                <li><a href="?page=membership">Change Membership Plan</a></li>
                <li><a href="?page=classes">Pick Classes</a></li>
            </ul>
        </section>

        <section id="dashboard-content">
            <?php
            // Determine the page to display based on the selected menu
            if (isset($_GET['page'])) {
                switch ($_GET['page']) {
                    case 'personal_details':
                        include 'manage_personal_details.php';  // PHP file for updating personal details
                        break;
                    case 'appointments':
                        include 'make_appointments.php';  // PHP file for making appointments
                        break;
                    case 'membership':
                        include 'change_membership.php';  // PHP file for changing membership plan
                        break;
                    case 'classes':
                        include 'pick_classes.php';  // PHP file for selecting fitness classes
                        break;
                    default:
                        echo "<p>Welcome to your customer dashboard! Select an option from the menu.</p>";
                }
            } else {
                echo "<p>Welcome to your customer dashboard! Select an option from the menu.</p>";
            }
            ?>
        </section>
    </main>
</body>
</html>
