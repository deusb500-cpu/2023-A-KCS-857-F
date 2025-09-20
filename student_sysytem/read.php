<?php
include 'db.php';

$sql = "SELECT * FROM students ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<h2>📋 Student List</h2>
<a href="create.php"><button>➕ Add Student</button></a>
<a href="index.php"><button>🏠 Home</button></a>

<?php
if ($result->num_rows > 0) {
    echo "<table>
            <tr><th>ID</th><th>Name</th><th>Age</th><th>Course</th><th>Email</th><th>Actions</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['age']."</td>
                <td>".$row['course']."</td>
                <td>".$row['email']."</td>
                <td>
                    <a href='update.php?id=".$row['id']."'><button>✏️ Edit</button></a>
                    <a href='delete.php?id=".$row['id']."'><button style='background:red;'>🗑 Delete</button></a>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No students found.</p>";
}
$conn->close();
?>
