<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "pastryworld_db";

// Connect to DB
$conn = new mysqli($host, $user, $password, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Grab data
$date = $_POST['date'];
$time = $_POST['time'];
$email = $_POST['email'];
$phone = $_POST['phone'];

// Insert booking
$sql = "INSERT INTO bookings (date, time, email, phone) VALUES ('$date', '$time', '$email', '$phone')";
if ($conn->query($sql) === TRUE) {
  echo "Booking saved!";
} else {
  echo "Error: " . $conn->error;
}
$conn->close();
?>