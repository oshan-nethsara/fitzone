<?php
// Start session if it's not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db_connect.php';

// Handle form submission for adding and updating classes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_name = trim($_POST['class_name']);
    $description = trim($_POST['description']);
    $schedule = trim($_POST['schedule']);
    $trainer_id = intval($_POST['trainer_id']);
    $class_id = isset($_POST['class_id']) ? intval($_POST['class_id']) : null;

    if (isset($_POST['action']) && $_POST['action'] === 'Add') {
        $stmt = $conn->prepare("INSERT INTO classes (class_name, description, schedule, trainer_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $class_name, $description, $schedule, $trainer_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Class added successfully!";
        } else {
            $_SESSION['message'] = "Error adding class: " . $stmt->error;
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'Update' && $class_id) {
        $stmt = $conn->prepare("UPDATE classes SET class_name = ?, description = ?, schedule = ?, trainer_id = ? WHERE class_id = ?");
        $stmt->bind_param("sssii", $class_name, $description, $schedule, $trainer_id, $class_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Class updated successfully!";
        } else {
            $_SESSION['message'] = "Error updating class: " . $stmt->error;
        }
    }
    header("Location: ../dashboard/admin.php?page=classes");
    exit();
}

// Handle deletion of a class
if (isset($_GET['delete'])) {
    $class_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM classes WHERE class_id = ?");
    $stmt->bind_param("i", $class_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Class deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting class: " . $stmt->error;
    }
    header("Location: ../dashboard/admin.php?page=classes");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Classes</title>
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
            background-color: #9e9e9e;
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
    <h2>Manage Classes</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>

    <!-- Add Class Button -->
    <button onclick="openAddModal()">Add Class</button>

    <!-- Add Class Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h3>Add New Class</h3>
            <form action="manage_classes.php" method="POST">
                <div class="form-group">
                    <label for="class_name">Class Name:</label>
                    <input type="text" name="class_name" required>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label for="schedule">Schedule:</label>
                    <input type="text" name="schedule" required>
                </div>
                <div class="form-group">
                    <label for="trainer_id">Trainer:</label>
                    <select name="trainer_id" required>
                        <?php
                        $result = $conn->query("SELECT trainer_id, name FROM trainers");
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['trainer_id']}'>{$row['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="action" value="Add">Add Class</button>
            </form>
        </div>
    </div>

    <!-- Edit Class Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>Edit Class</h3>
            <form action="manage_classes.php" method="POST">
                <input type="hidden" name="class_id" id="edit_class_id">
                <div class="form-group">
                    <label for="edit_class_name">Class Name:</label>
                    <input type="text" name="class_name" id="edit_class_name" required>
                </div>
                <div class="form-group">
                    <label for="edit_description">Description:</label>
                    <textarea name="description" id="edit_description" required></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_schedule">Schedule:</label>
                    <input type="text" name="schedule" id="edit_schedule" required>
                </div>
                <div class="form-group">
                    <label for="edit_trainer_id">Trainer:</label>
                    <select name="trainer_id" id="edit_trainer_id" required>
                        <?php
                        $result = $conn->query("SELECT trainer_id, name FROM trainers");
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='{$row['trainer_id']}'>{$row['name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="action" value="Update">Update Class</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDeleteModal()">&times;</span>
            <h3>Are you sure you want to delete this class?</h3>
            <form action="manage_classes.php" method="GET">
                <input type="hidden" name="delete" id="delete_class_id">
                <button type="submit">Yes, delete it</button>
                <button type="button" onclick="closeDeleteModal()">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Display Classes Table -->
    <h3>Existing Classes</h3>
    <table>
        <thead>
            <tr>
                <th>Class ID</th>
                <th>Class Name</th>
                <th>Description</th>
                <th>Schedule</th>
                <th>Trainer</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $classes = $conn->query("SELECT classes.class_id, classes.class_name, classes.description, classes.schedule, trainers.name AS trainer_name FROM classes JOIN trainers ON classes.trainer_id = trainers.trainer_id");
            while ($class = $classes->fetch_assoc()) {
                echo "<tr>
                        <td>{$class['class_id']}</td>
                        <td>{$class['class_name']}</td>
                        <td>{$class['description']}</td>
                        <td>{$class['schedule']}</td>
                        <td>{$class['trainer_name']}</td>
                        <td>
                            <button class='editBtn' onclick='openEditModal(" . json_encode($class) . ")'>Edit</button>
                            <button onclick='openDeleteModal({$class['class_id']})'>Delete</button>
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
        function openEditModal(classData) {
            document.getElementById('edit_class_id').value = classData.class_id;
            document.getElementById('edit_class_name').value = classData.class_name;
            document.getElementById('edit_description').value = classData.description;
            document.getElementById('edit_schedule').value = classData.schedule;
            document.getElementById('edit_trainer_id').value = classData.trainer_id;
            document.getElementById('editModal').style.display = 'block';
        }

        // Close the edit modal
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Open the delete confirmation modal
        function openDeleteModal(classId) {
            document.getElementById('delete_class_id').value = classId;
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
