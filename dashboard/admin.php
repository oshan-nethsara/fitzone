<?php
session_start();
include '../includes/db_connect.php'; // Adjust path as needed

// // // Check if the user is logged in and has the role of 'admin'
// if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
//     header("Location: ../login.php");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FitZone</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <header>
        <h1>FitZone Admin Dashboard</h1>
        <a href="../logout.php" class="logout-button">Logout</a>
    </header>
    <main>
        <section id="dashboard-menu">
            <h2>Manage FitZone</h2>
            <ul>
                <li><a href="?page=classes">Classes</a></li>
                <li><a href="?page=trainers">Trainers</a></li>
                <li><a href="?page=users">Users</a></li>
                <li><a href="?page=membership">Membership Plans</a></li>
                <li><a href="?page=blog">Blog Posts</a></li>
            </ul>
        </section>

        <section id="dashboard-content">
            <?php
            // Determine the page to display based on the selected menu
            if (isset($_GET['page'])) {
                switch ($_GET['page']) {
                    case 'classes':
                        include '../dashboard/manage_classes.php';
                        break;
                    case 'trainers':
                        include '../dashboard/manage_trainers.php';
                        break;
                    case 'users':
                        include '../dashboard/manage_users.php';
                        break;
                    case 'membership':
                        include '../dashboard/manage_membership.php';
                        break;
                    case 'blog':
                        include '../dashboard/manage_blog.php';
                        break;
                    default:
                        echo "<p>Welcome to the Admin Dashboard! Select an option from the menu.</p>";
                }
            } else {
                echo "<p>Welcome to the Admin Dashboard! Select an option from the menu.</p>";
            }
            ?>
        </section>
    </main>
</body>
</html>
