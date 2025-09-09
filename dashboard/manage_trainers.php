<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../includes/db_connect.php';

// Handle form submission for adding and updating trainers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trainer_name = trim($_POST['trainer_name']);
    $specialization = trim($_POST['specialization']);
    $bio = trim($_POST['bio']);
    $profile_image = '';

    // Handle profile image upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $profile_image = 'assets/images/' . basename($_FILES['profile_image']['name']);
        move_uploaded_file($_FILES['profile_image']['tmp_name'], '../' . $profile_image);
    }

    if ($_POST['action'] === 'Add') {
        $stmt = $conn->prepare("INSERT INTO trainers (name, specialization, bio, profile_image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $trainer_name, $specialization, $bio, $profile_image);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Trainer added successfully!";
        } else {
            $_SESSION['message'] = "Error adding trainer: " . $stmt->error;
        }
    } elseif ($_POST['action'] === 'Update' && isset($_POST['trainer_id'])) {
        $trainer_id = intval($_POST['trainer_id']);
        $stmt = $conn->prepare("UPDATE trainers SET name = ?, specialization = ?, bio = ?, profile_image = ? WHERE trainer_id = ?");
        $stmt->bind_param("ssssi", $trainer_name, $specialization, $bio, $profile_image, $trainer_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Trainer updated successfully!";
        } else {
            $_SESSION['message'] = "Error updating trainer: " . $stmt->error;
        }
    }
    header("Location: ../dashboard/admin.php?page=trainers");
    exit();
}

// Handle trainer deletion
if (isset($_GET['delete'])) {
    $trainer_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM trainers WHERE trainer_id = ?");
    $stmt->bind_param("i", $trainer_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Trainer deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting trainer: " . $stmt->error;
    }
    header("Location: ../dashboard/admin.php?page=trainers");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Trainers</title>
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
            color:rgb(99, 0, 0);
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
    <h2>Manage Trainers</h2>
    <?php if (isset($_SESSION['message'])): ?>
        <p class="message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>
    <button id="addTrainerBtn" class="action-button">Add Trainer</button>

    <!-- Modal for Add/Edit -->
    <div id="trainerModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h3 id="modalTitle">Add Trainer</h3>
            <form action="manage_trainers.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="trainer_id" id="trainer_id">
                <div class="form-group">
                    <label for="trainer_name">Trainer Name:</label>
                    <input type="text" name="trainer_name" id="trainer_name" required>
                </div>
                <div class="form-group">
                    <label for="specialization">Specialization:</label>
                    <input type="text" name="specialization" id="specialization" required>
                </div>
                <div class="form-group">
                    <label for="bio">Bio:</label>
                    <textarea name="bio" id="bio" required></textarea>
                </div>
                <div class="form-group">
                    <label for="profile_image">Profile Image:</label>
                    <input type="file" name="profile_image" id="profile_image">
                    <div id="imagePreview" style="margin-top: 10px;"></div>
                </div>
                <button type="submit" name="action" value="Add" id="formSubmitButton">Add Trainer</button>
            </form>
        </div>
    </div>

    <!-- Modal for Delete Confirmation -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h3>Are you sure you want to delete this trainer?</h3>
            <form id="deleteForm" method="GET" action="manage_trainers.php">
                <input type="hidden" name="delete" id="deleteTrainerId">
                <button type="submit" class="action-button delete">Yes, Delete</button>
                <button type="button" id="cancelDelete" class="action-button cancel">Cancel</button>
            </form>
        </div>
    </div>

    <h3>Existing Trainers</h3>
    <table>
        <thead>
            <tr>
                <th>Trainer ID</th>
                <th>Name</th>
                <th>Specialization</th>
                <th>Bio</th>
                <th>Profile Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM trainers");
        while ($trainer = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $trainer['trainer_id']; ?></td>
                <td><?php echo $trainer['name']; ?></td>
                <td><?php echo $trainer['specialization']; ?></td>
                <td><?php echo $trainer['bio']; ?></td>
                <td><img src="../<?php echo $trainer['profile_image']; ?>" alt="Trainer Image" width="80"></td>
                <td>
                    <button class="editBtn" data-id="<?php echo $trainer['trainer_id']; ?>" data-name="<?php echo $trainer['name']; ?>" data-specialization="<?php echo $trainer['specialization']; ?>" data-bio="<?php echo $trainer['bio']; ?>" data-image="<?php echo $trainer['profile_image']; ?>">Edit</button>
                    <button class="deleteBtn" data-id="<?php echo $trainer['trainer_id']; ?>">Delete</button>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <script>
        // Add Trainer Modal
        document.getElementById('addTrainerBtn').onclick = function() {
            document.getElementById('trainerModal').style.display = 'block';
            document.getElementById('modalTitle').textContent = 'Add Trainer';
            document.getElementById('formSubmitButton').value = 'Add';
        };

        // Close Trainer Modal
        document.getElementById('closeModal').onclick = function() {
            document.getElementById('trainerModal').style.display = 'none';
        };

        // Open Edit Modal
        document.querySelectorAll('.editBtn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('trainerModal').style.display = 'block';
                document.getElementById('modalTitle').textContent = 'Edit Trainer';
                document.getElementById('trainer_id').value = this.getAttribute('data-id');
                document.getElementById('trainer_name').value = this.getAttribute('data-name');
                document.getElementById('specialization').value = this.getAttribute('data-specialization');
                document.getElementById('bio').value = this.getAttribute('data-bio');
                document.getElementById('imagePreview').innerHTML = `<img src="../${this.getAttribute('data-image')}" width="100">`;
                document.getElementById('formSubmitButton').value = 'Update';
            });
        });

        // Open Delete Modal
        document.querySelectorAll('.deleteBtn').forEach(button => {
            button.addEventListener('click', function() {
                const trainerId = this.getAttribute('data-id');
                document.getElementById('deleteTrainerId').value = trainerId;
                document.getElementById('deleteModal').style.display = 'block';
            });
        });

        // Cancel Delete Modal
        document.getElementById('cancelDelete').onclick = function() {
            document.getElementById('deleteModal').style.display = 'none';
        };
    </script>
</body>
</html>
