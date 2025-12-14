<?php
include 'db_connection.php'; 

$sql = "SELECT id, title, image, created_at FROM blog_posts ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Title</th>
                <th>Image</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['title']}</td>
                <td><img src='uploads/{$row['image']}' width='100'></td>
                <td>{$row['created_at']}</td>
                <td><button onclick='deleteBlogPost({$row['id']})'>Delete</button></td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No blog posts found.</p>";
}

$conn->close();
?>
