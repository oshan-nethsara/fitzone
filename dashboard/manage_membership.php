<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db_connect.php';

// Handle form submission for adding and updating membership plans
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $plan_name = trim($_POST['plan_name']);
    $price = trim($_POST['price']);
    $benefits = trim($_POST['benefits']);
    $duration = intval($_POST['duration']);
    $plan_id = isset($_POST['plan_id']) ? intval($_POST['plan_id']) : null;

    if (isset($_POST['action']) && $_POST['action'] === 'Add') {
        $stmt = $conn->prepare("INSERT INTO membership_plans (plan_name, price, benefits, duration) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $plan_name, $price, $benefits, $duration);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Membership plan added successfully!";
        } else {
            $_SESSION['message'] = "Error adding plan: " . $stmt->error;
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'Update' && $plan_id) {
        $stmt = $conn->prepare("UPDATE membership_plans SET plan_name = ?, price = ?, benefits = ?, duration = ? WHERE plan_id = ?");
        $stmt->bind_param("sssii", $plan_name, $price, $benefits, $duration, $plan_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Membership plan updated successfully!";
        } else {
            $_SESSION['message'] = "Error updating plan: " . $stmt->error;
        }
    }
    header("Location: ../dashboard/admin.php?page=membership");
    exit();
}

// Handle deletion of a membership plan
if (isset($_GET['delete'])) {
    $plan_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM membership_plans WHERE plan_id = ?");
    $stmt->bind_param("i", $plan_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Membership plan deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting plan: " . $stmt->error;
    }
    header("Location: ../dashboard/admin.php?page=membership");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Membership Plans</title>
    <link rel="stylesheet" href="admin.css">
    <style>
        /* Add Styles similar to admin.css */
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        h2, h3 {
            color: #000;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .message {
            background-color: #d4edda;
            color:#9e9e9e;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        button {
            background-color: #9e9e9e;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #9e9e9e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th {
            background-color: #9e9e9e;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            text-align: left;
        }

        td button {
            background-color: #9e9e9e;
            font-size: 14px;
        }

        td button:hover {
            background-color: #9e9e9e;
        }

        td .editBtn{
            background-color: green;
        }

        td .editBtn:hover{
            background-color:9e9e9e;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input, .form-group textarea, .form-group select {
            font-family: "Poppins", sans-serif;
            width: 96%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            border-radius: 5px;
        }

        .close {
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            float: right;
        }

        .close:hover,
        .close:focus {
            color: black;
        }
    </style>
</head>
<body>
    <h2>Manage Membership Plans</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>

    <button onclick="openAddModal()">Add Membership Plan</button>

    <!-- Add Plan Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h3>Add New Membership Plan</h3>
            <form action="manage_membership.php" method="POST">
                <div class="form-group">
                    <label for="plan_name">Plan Name:</label>
                    <input type="text" name="plan_name" required>
                </div>
                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="text" name="price" required>
                </div>
                <div class="form-group">
                    <label for="benefits">Benefits:</label>
                    <textarea name="benefits" required></textarea>
                </div>
                <div class="form-group">
                    <label for="duration">Duration (in days):</label>
                    <input type="number" name="duration" required>
                </div>
                <button type="submit" name="action" value="Add">Add Plan</button>
            </form>
        </div>
    </div>

    <!-- Edit Plan Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>Edit Membership Plan</h3>
            <form action="manage_membership.php" method="POST">
                <input type="hidden" name="plan_id" id="edit_plan_id">
                <div class="form-group">
                    <label for="edit_plan_name">Plan Name:</label>
                    <input type="text" name="plan_name" id="edit_plan_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_price">Price:</label>
                    <input type="text" name="price" id="edit_price" required>
                </div>
                <div class="form-group">
                    <label for="edit_benefits">Benefits:</label>
                    <textarea name="benefits" id="edit_benefits" required></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_duration">Duration (in days):</label>
                    <input type="number" name="duration" id="edit_duration" required>
                </div>
                <button type="submit" name="action" value="Update">Update Plan</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDeleteModal()">&times;</span>
            <h3>Are you sure you want to delete this plan?</h3>
            <form action="manage_membership.php" method="GET">
                <input type="hidden" name="delete" id="delete_plan_id">
                <button type="submit">Yes, delete it</button>
                <button type="button" onclick="closeDeleteModal()">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Display Membership Plans -->
    <h3>Existing Membership Plans</h3>
    <table>
        <thead>
            <tr>
                <th>Plan ID</th>
                <th>Plan Name</th>
                <th>Price</th>
                <th>Benefits</th>
                <th>Duration</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $plans = $conn->query("SELECT * FROM membership_plans");
            while ($plan = $plans->fetch_assoc()) {
                echo "<tr>
                        <td>{$plan['plan_id']}</td>
                        <td>{$plan['plan_name']}</td>
                        <td>{$plan['price']}</td>
                        <td>{$plan['benefits']}</td>
                        <td>{$plan['duration']}</td>
                        <td>
                            <button class='editBtn' onclick='openEditModal(" . json_encode($plan) . ")'>Edit</button>
                            <button onclick='openDeleteModal({$plan['plan_id']})'>Delete</button>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

    <script>
        // Open the add modal
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }

        // Close the add modal
        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        // Open the edit modal with class data
        function openEditModal(planData) {
            document.getElementById('edit_plan_id').value = planData.plan_id;
            document.getElementById('edit_plan_name').value = planData.plan_name;
            document.getElementById('edit_price').value = planData.price;
            document.getElementById('edit_benefits').value = planData.benefits;
            document.getElementById('edit_duration').value = planData.duration;
            document.getElementById('editModal').style.display = 'block';
        }

        // Close the edit modal
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Open the delete confirmation modal
        function openDeleteModal(planId) {
            document.getElementById('delete_plan_id').value = planId;
            document.getElementById('deleteModal').style.display = 'block';
        }

        // Close the delete modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close modals when clicking outside of them
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) {
                closeAddModal();
            } else if (event.target == document.getElementById('editModal')) {
                closeEditModal();
            } else if (event.target == document.getElementById('deleteModal')) {
                closeDeleteModal();
            }
        }
    </script>
</body>
</html>
