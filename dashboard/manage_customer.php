<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db_connect.php';

// Handle form submission for adding and updating users
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;

    // Handle Add User
    if (isset($_POST['action']) && $_POST['action'] === 'Add' && $role === 'customer') {  // Ensure only 'customer' role is added
        $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Customer added successfully!";
        } else {
            $_SESSION['message'] = "Error adding customer: " . $stmt->error;
        }
    }
    // Handle Update User
    elseif (isset($_POST['action']) && $_POST['action'] === 'Update' && $id && $role === 'customer') {  // Ensure only 'customer' role is updated
        $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
        $stmt->bind_param("sssi", $name, $email, $role, $id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Customer updated successfully!";
        } else {
            $_SESSION['message'] = "Error updating customer: " . $stmt->error;
        }
    }
    header("Location: ../dashboard/admin.php?page=users");
    exit();
}

// Handle deletion of a customer user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'");  // Only allow deletion of 'customer' role
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Customer deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting customer: " . $stmt->error;
    }
    header("Location: ../dashboard/admin.php?page=users");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers</title>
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
            color:rgb(104, 9, 9);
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
            background-color:#9e9e9e;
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
            background-color:#9e9e9e;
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
    <h2>Manage Customers</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>

    <!-- Add Customer Button -->
    <button onclick="openAddModal()">Add Customer</button>

    <!-- Add Customer Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h3>Add New Customer</h3>
            <form action="manage_users.php" method="POST">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="role">Role:</label>
                    <select name="role" required>
                        <option value="customer">Customer</option>
                    </select>
                </div>
                <button type="submit" name="action" value="Add">Add Customer</button>
            </form>
        </div>
    </div>

    <!-- Edit Customer Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>Edit Customer</h3>
            <form action="manage_users.php" method="POST">
                <input type="hidden" name="id" id="edit_id">
                <div class="form-group">
                    <label for="edit_name">Name:</label>
                    <input type="text" name="name" id="edit_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_email">Email:</label>
                    <input type="email" name="email" id="edit_email" required>
                </div>
                <div class="form-group">
                    <label for="edit_role">Role:</label>
                    <select name="role" id="edit_role" required>
                        <option value="customer">Customer</option>
                    </select>
                </div>
                <button type="submit" name="action" value="Update">Update Customer</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDeleteModal()">&times;</span>
            <h3>Are you sure you want to delete this customer?</h3>
            <form action="manage_users.php" method="GET">
                <input type="hidden" name="delete" id="delete_id">
                <button type="submit">Yes, delete it</button>
                <button type="button" onclick="closeDeleteModal()">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Display Customers Table -->
    <h3>Existing Customers</h3>
    <table>
        <thead>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $users = $conn->query("SELECT id, name, email, role FROM users WHERE role = 'customer'");
            while ($user = $users->fetch_assoc()) {
                echo "<tr>
                        <td>{$user['id']}</td>
                        <td>{$user['name']}</td>
                        <td>{$user['email']}</td>
                        <td>{$user['role']}</td>
                        <td>
                            <button class='editBtn' onclick='openEditModal(" . json_encode($user) . ")'>Edit</button>
                            <button onclick='openDeleteModal({$user['id']})'>Delete</button>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

    <script>
        // JavaScript functions for modals
        function openAddModal() {
            document.getElementById('addModal').style.display = 'block';
        }
        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }
        function openEditModal(userData) {
            document.getElementById('edit_id').value = userData.id;
            document.getElementById('edit_name').value = userData.name;
            document.getElementById('edit_email').value = userData.email;
            document.getElementById('edit_role').value = userData.role;
            document.getElementById('editModal').style.display = 'block';
        }
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        function openDeleteModal(userId) {
            document.getElementById('delete_id').value = userId;
            document.getElementById('deleteModal').style.display = 'block';
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
        window.onclick = function(event) {
            if (event.target == document.getElementById('addModal')) closeAddModal();
            else if (event.target == document.getElementById('editModal')) closeEditModal();
            else if (event.target == document.getElementById('deleteModal')) closeDeleteModal();
        }
    </script>
</body>
</html>
