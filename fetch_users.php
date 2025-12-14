<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "fitzone_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Customers
echo "<h2>Customers</h2>";
$customer_query = "SELECT id, username FROM customers";
$customers_result = $conn->query($customer_query);

if ($customers_result) {
    if ($customers_result->num_rows > 0) {
        echo "<table border='1'>
                <tr><th>ID</th><th>Username</th><th>Action</th></tr>";
        while ($row = $customers_result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['username']}</td>
                    <td><a href='delete_user.php?type=customer&id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this customer?');\">
                        <button style='color: white; background-color: #d00; border: none; padding: 5px 10px;'>Delete</button>
                    </a></td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "No customers found.";
    }
} else {
    echo "Query failed: " . $conn->error;
}

// Fetch Staff
echo "<h2>Staff Members</h2>";
$staff_query = "SELECT id, username FROM staff";
$staff_result = $conn->query($staff_query);

if ($staff_result) {
    if ($staff_result->num_rows > 0) {
        echo "<table border='1'>
                <tr><th>ID</th><th>Username</th><th>Action</th></tr>";
        while ($row = $staff_result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['username']}</td>
                    <td><a href='delete_user.php?type=staff&id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this staff member?');\">
                        <button style='color: white; background-color: #d00; border: none; padding: 5px 10px;'>Delete</button>
                    </a></td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "No staff members found.";
    }
} else {
    echo "Query failed: " . $conn->error;
}

$conn->close();
?>
