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

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userType = $_POST["user-type"];
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // Prepare statement to fetch user details
    $stmt = $conn->prepare("SELECT password FROM customers WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hashed_password);
        $stmt->fetch();

        // Verify the password
        if (password_verify($password, $hashed_password)) {
            $_SESSION["username"] = $username;
            $_SESSION["user_type"] = $userType;

            if ($userType === "customer") {
                header("Location: CustomerDashboard.html"); // Redirect to customer dashboard
                exit();
            } elseif ($userType === "admin") {
                header("Location: AdminDashboard.html"); // Redirect to Admin dashboard
                exit();
            } elseif ($userType === "staff") {
                header("Location: StaffDashboard.html"); // Redirect to Staff dashboard
                exit();
            }
        } else {
            echo "<script>alert('Incorrect Password!'); window.location.href='LoginForm.html';</script>";
        }
    } else {
        echo "<script>alert('User not found!'); window.location.href='LoginForm.html';</script>";
    }
}

//Admin Login Check
if ($userType === "admin") {
    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the admin exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];

        // Verify password
        if (password_verify($password, $hashed_password)) {
            $_SESSION['admin_username'] = $username; // Store admin session
            header("Location: AdminDashboard.html"); // Redirect to Admin Dashboard
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.location.href='LoginForm.html';</script>";
        }
    } else {
        echo "<script>alert('Admin not found!'); window.location.href='LoginForm.html';</script>";
    }

    $stmt->close();
}


//Staff Login Check
if ($userType === "staff") {
    $sql = "SELECT * FROM staff WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the staff exists
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $hashed_password = $row['password'];

        // Verify password
        if (password_verify($password, $hashed_password)) {
            $_SESSION['staff_username'] = $username; // Store staff session
            header("Location: StaffDashboard.html"); // Redirect to Staff Dashboard
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.location.href='LoginForm.html';</script>";
        }
    } else {
        echo "<script>alert('Staff not found!'); window.location.href='LoginForm.html';</script>";
    }

    $stmt->close();
}

$conn->close();
?>
