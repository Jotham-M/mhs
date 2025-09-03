<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "school");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$student_id = $_POST['student_id'];
$password = $_POST['password'];

// Validate credentials
$sql = "SELECT * FROM students WHERE student_id='$student_id' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
  echo "Login successful. Welcome!";
} else {
  echo "Invalid Student ID or Password.";
}

$conn->close();
?>