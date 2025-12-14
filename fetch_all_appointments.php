<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "fitzone_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT id, username, service, trainer, date, time FROM gym_appointments ORDER BY date, time";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' width='100%' style='border-collapse: collapse; text-align: center;'>
            <tr>
                <th>Customer ID</th>
                <th>Username</th>
                <th>Service</th>
                <th>Trainer</th>
                <th>Date</th>
                <th>Time</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . htmlspecialchars($row["username"]) . "</td>
                <td>" . htmlspecialchars($row["service"]) . "</td>
                <td>" . htmlspecialchars($row["trainer"]) . "</td>
                <td>" . $row["date"] . "</td>
                <td>" . $row["time"] . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No appointments found.</p>";
}

$conn->close();
?>
