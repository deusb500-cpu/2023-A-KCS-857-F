<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO students (name, age, course, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $name, $age, $course, $email);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ Student added successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
$conn->close();
?>

<h2>Add New Student</h2>
<form method="POST">
    <label>Full Name:</label>
    <input type="text" name="name" required><br>

    <label>Age:</label>
    <input type="number" name="age" required><br>

    <label>Course:</label>
    <input type="text" name="course" required><br>

    <label>Email:</label>
    <input type="email" name="email" required><br>

    <button type="submit">Add Student</button>
</form>
