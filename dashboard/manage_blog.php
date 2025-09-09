<?php
// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db_connect.php';

// Handle form submission for adding or updating a post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $image = trim($_POST['image']);
    $category = trim($_POST['category']);
    $post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : null;

    if (isset($_POST['action']) && $_POST['action'] === 'Add') {
        $stmt = $conn->prepare("INSERT INTO blog (title, content, image, category, published_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssss", $title, $content, $image, $category);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Blog post added successfully!";
        } else {
            $_SESSION['message'] = "Error adding blog post: " . $stmt->error;
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'Update' && $post_id) {
        $stmt = $conn->prepare("UPDATE blog SET title = ?, content = ?, image = ?, category = ? WHERE post_id = ?");
        $stmt->bind_param("ssssi", $title, $content, $image, $category, $post_id);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Blog post updated successfully!";
        } else {
            $_SESSION['message'] = "Error updating blog post: " . $stmt->error;
        }
    }
    header("Location: ../dashboard/admin.php?page=blog");
    exit();
}

// Handle deletion of a post
if (isset($_GET['delete'])) {
    $post_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM blog WHERE post_id = ?");
    $stmt->bind_param("i", $post_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Blog post deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting blog post: " . $stmt->error;
    }
    header("Location: ../dashboard/admin.php?page=blog");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog Posts</title>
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
    <h2>Manage Blog Posts</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="message"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></p>
    <?php endif; ?>

    <!-- Add Post Button -->
    <button onclick="openAddModal()">Add New Post</button>

    <!-- Add Post Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h3>Add New Post</h3>
            <form action="manage_blog.php" method="POST">
                <div class="form-group">
                    <label for="title">Title:</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label for="content">Content:</label>
                    <textarea name="content" required></textarea>
                </div>
                <div class="form-group">
                    <label for="image">Image URL:</label>
                    <input type="text" name="image">
                </div>
                <div class="form-group">
                    <label for="category">Category:</label>
                    <select name="category" required>
                        <option value="Workout Routines">Workout Routines</option>
                        <option value="Healthy Recipes">Healthy Recipes</option>
                        <option value="Success Stories">Success Stories</option>
                    </select>
                </div>
                <button type="submit" name="action" value="Add">Add Post</button>
            </form>
        </div>
    </div>

    <!-- Edit Post Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h3>Edit Post</h3>
            <form action="manage_blog.php" method="POST">
                <input type="hidden" name="post_id" id="edit_post_id">
                <div class="form-group">
                    <label for="edit_title">Title:</label>
                    <input type="text" name="title" id="edit_title" required>
                </div>
                <div class="form-group">
                    <label for="edit_content">Content:</label>
                    <textarea name="content" id="edit_content" required></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_image">Image URL:</label>
                    <input type="text" name="image" id="edit_image">
                </div>
                <div class="form-group">
                    <label for="edit_category">Category:</label>
                    <select name="category" id="edit_category" required>
                        <option value="Workout Routines">Workout Routines</option>
                        <option value="Healthy Recipes">Healthy Recipes</option>
                        <option value="Success Stories">Success Stories</option>
                    </select>
                </div>
                <button type="submit" name="action" value="Update">Update Post</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeDeleteModal()">&times;</span>
            <h3>Are you sure you want to delete this post?</h3>
            <form action="manage_blog.php" method="GET">
                <input type="hidden" name="delete" id="delete_post_id">
                <button type="submit">Yes, delete it</button>
                <button type="button" onclick="closeDeleteModal()">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Display Blog Posts -->
    <h3>Blog Posts</h3>
    <table>
        <thead>
            <tr>
                <th>Post ID</th>
                <th>Title</th>
                <th>Content</th>
                <th>Image</th>
                <th>Category</th>
                <th>Published At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $posts = $conn->query("SELECT * FROM blog");
            while ($post = $posts->fetch_assoc()) {
                echo "<tr>
                        <td>{$post['post_id']}</td>
                        <td>{$post['title']}</td>
                        <td>{$post['content']}</td>
                        <td><img src='{$post['image']}' alt='Image' style='width: 100px;'></td>
                        <td>{$post['category']}</td>
                        <td>{$post['published_at']}</td>
                        <td>
                            <button class='editBtn' onclick='openEditModal(" . json_encode($post) . ")'>Edit</button>
                            <button onclick='openDeleteModal({$post['post_id']})'>Delete</button>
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
        function openEditModal(postData) {
            document.getElementById('edit_post_id').value = postData.post_id;
            document.getElementById('edit_title').value = postData.title;
            document.getElementById('edit_content').value = postData.content;
            document.getElementById('edit_image').value = postData.image;
            document.getElementById('edit_category').value = postData.category;
            document.getElementById('editModal').style.display = 'block';
        }

        // Close the edit modal
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Open the delete confirmation modal
        function openDeleteModal(postId) {
            document.getElementById('delete_post_id').value = postId;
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
