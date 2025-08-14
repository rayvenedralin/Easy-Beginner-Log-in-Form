<?php
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "simple_login";

// Connect
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user = $_POST['username'];
$pass = $_POST['password'];

// Simple query (pang-practice lang)
$sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "<h1>Welcome, " . htmlspecialchars($user) . "!</h1>";
} else {
    echo "<h1>Login failed. Try again.</h1>";
}

$conn->close();
?>
