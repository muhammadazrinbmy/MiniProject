<?php
session_start();

// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "condo_booking"; // Make sure this matches your new DB name!

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form input
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Prepare & validate
    $sql = "SELECT * FROM management_users WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['manager'] = $user;
        header("Location: list.php");
        exit();
    } else {
        echo "<script>alert('Invalid username or password.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!-- HTML part to show sample login (for testing) -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Info</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            text-align: center;
            padding-top: 50px;
        }

        .sample-info {
            margin-top: 40px;
            background-color: #fff;
            border: 2px solid #007BFF;
            display: inline-block;
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }

        .sample-info h2 {
            color: #007BFF;
            margin-bottom: 10px;
        }

        .sample-info p {
            font-size: 18px;
            margin: 5px 0;
        }
    </style>
</head>
<body>

    <div class="sample-info">
        <h2>Sample Login Details</h2>
        <p><strong>Username:</strong> admin</p>
        <p><strong>Password:</strong> admin123</p>
    </div>

</body>
</html>