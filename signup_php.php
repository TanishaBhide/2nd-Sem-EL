<?php
session_start();
$servername = "localhost";
$username = "root";  // Replace with actual DB username
$password = "";  // Replace with actual DB password
$dbname = "user_details";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashing password
    $device_id = $_POST['device-id'];

    // Insert into database
    $sql = "INSERT INTO users (name, email, password, device_id) VALUES ('$name', '$email', '$password', '$device_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>
