<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Page</title>
    <link rel="icon" type="image/png" href="C:/xampp/htdocs/MyProject/Pictures/WebIcon1.jpeg">
    <link rel="stylesheet" href="Home.css">
</head>
<body>
    <div class="container">
    <h1>OUR BLOG</h1>
    <div class="image-gallery">
    <?php
    $conn = new mysqli("localhost", "root", "", "fitzone_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM blog_posts ORDER BY created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='image-item'>";
            echo "<img src='" . $row["image"] . "' alt='" . $row["title"] . "'>";
            echo "<h3>" . $row["title"] . "</h3>";
            echo "</div>";
        }
    } else {
        echo "<p>No blog posts yet.</p>";
    }
    $conn->close();
    ?>
    </div>
</div>
    
</body>
</html>