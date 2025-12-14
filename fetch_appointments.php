<?php
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "fitzone_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION["username"])) {
    echo "<p>Please log in to view appointments.</p>";
    exit();
}

$username = $_SESSION["username"];
$sql = "SELECT service, trainer, date, time FROM gym_appointments WHERE username = ? ORDER BY date, time";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<table border='1' width='100%' style='border-collapse: collapse; text-align: center;'>
            <tr>
                <th>Service</th>
                <th>Trainer</th>
                <th>Date</th>
                <th>Time</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row["service"]) . "</td>
                <td>" . htmlspecialchars($row["trainer"]) . "</td>
                <td>" . $row["date"] . "</td>
                <td>" . $row["time"] . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No appointments booked yet.</p>";
}

$stmt->close();
$conn->close();
?>
