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

$sql = "SELECT id, username, membership_type, price, purchased_at FROM customer_memberships ORDER BY purchased_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' width='100%' style='border-collapse: collapse; text-align: center;'>
            <tr>
                <th>Customer ID</th>
                <th>Username</th>
                <th>Membership Type</th>
                <th>Price (Rs.)</th>
                <th>Purchased At</th>
            </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row["id"] . "</td>
                <td>" . htmlspecialchars($row["username"]) . "</td>
                <td>" . htmlspecialchars($row["membership_type"]) . "</td>
                <td>" . number_format($row["price"], 2) . "</td>
                <td>" . $row["purchased_at"] . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>No memberships purchased yet.</p>";
}

$conn->close();
?>
