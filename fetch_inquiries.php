<?php
$host = "localhost";
$user = "root";  
$pass = "";      
$dbname = "fitzone_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch inquiries from the database
$sql = "SELECT name, email, message, submitted_at FROM contact_messages ORDER BY submitted_at DESC";
$result = $conn->query($sql);

// Check if there are inquiries
if ($result && $result->num_rows > 0) {
    
    echo "<table border='1' width='100%' style='border-collapse: collapse; text-align: center;'>";
    echo "<tr><th>Name</th><th>Email</th><th>Message</th><th>Submitted At</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["message"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["submitted_at"]) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No inquiries found.";
}

$conn->close();
?>
