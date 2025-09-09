<?php
// Handle form submission for updating personal details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE users SET name = ?, email = ?, phone = ? WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $phone, $user_id);
    if ($stmt->execute()) {
        echo "<p>Your personal details have been updated successfully!</p>";
    } else {
        echo "<p>Failed to update your details. Please try again later.</p>";
    }
}
?>

<h2>Update Your Personal Details</h2>
<form method="POST">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" value="" required><br><br>

    <label for="email">Email:</label>
    <input type="email" name="email" id="email" value="" required><br><br>

    <label for="phone">Phone:</label>
    <input type="text" name="phone" id="phone" value="" required><br><br>

    <input type="submit" value="Update">
</form>
