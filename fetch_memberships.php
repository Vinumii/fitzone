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

if (isset($_SESSION["username"])) {
    $username = $_SESSION["username"];

    $stmt = $conn->prepare("SELECT membership_type, price, purchased_at FROM customer_memberships WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<table border='1' width='100%' style='border-collapse: collapse; text-align: center;'>
                <tr><th>Membership</th><th>Price</th><th>Purchased At</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>" . htmlspecialchars($row["membership_type"]) . "</td>
                      <td>Rs. " . number_format($row["price"], 2) . "</td>
                      <td>" . $row["purchased_at"] . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No memberships purchased yet.</p>";
    }

    $stmt->close();
}

$conn->close();
?>
