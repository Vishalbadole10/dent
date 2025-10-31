<?php
$conn = new mysqli("localhost", "root", "", "dental_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$date = $_POST['date'];
$message = $_POST['message'];

$sql = "INSERT INTO appointments (name, email, phone, date, message)
VALUES ('$name', '$email', '$phone', '$date', '$message')";

if ($conn->query($sql) === TRUE) {
  echo "Appointment booked successfully!";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
