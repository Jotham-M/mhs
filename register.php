<?php
// Connect to MySQL database
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$database = "school";

$conn = new mysqli($servername, $username, $password, $database);

// Check for connection error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from form
$name = $_POST['fname'];
$email = $_POST['lname'];
$course = $_POST['dob'];
$course = $_POST['gender'];
$course = $_POST['bgroup'];
$course = $_POST['mobile'];
$course = $_POST['email'];
$course = $_POST['class'];
$course = $_POST['p_address'];
$course = $_POST['department'];



// Prepare and bind
$stmt = $conn->prepare("INSERT INTO students (fname, lname, dob, gender, bgroup, mobile, email, class, p_address, department) VALUES (?, ?, ?,  ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sss", $fname, $lname, $dob, $gender, $bgroup, $mobile, $email, $class, $p_address,$department, $course);

// Execute and confirm
if ($stmt->execute()) {
    echo "✅ Registration saved successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();
?>