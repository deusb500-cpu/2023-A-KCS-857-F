<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM students WHERE id=$id";
    $result = $conn->query($sql);
    $student = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE students SET name=?, age=?, course=?, email=? WHERE id=?");
    $stmt->bind_param("sissi", $name, $age, $course, $email, $id);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ Student updated successfully!</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $stmt->error . "</p>";
    }
}
$conn->close();
?>

<h2>Update Student</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

    <label>Full Name:</label>
    <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br>

    <label>Age:</label>
    <input type="number" name="age" value="<?php echo $student['age']; ?>" required><br>

    <label>Course:</label>
    <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br>

    <button type="submit">Update</button>
</form>
