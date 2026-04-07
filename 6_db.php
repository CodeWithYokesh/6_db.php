<?php
/*
Program: MySQL Connectivity
Description: Connects PHP with MySQL and displays student records.
*/

$conn = new mysqli("localhost", "root", "", "college");

if ($conn->connect_error) {
    die("Connection failed");
}

// Insert (runs once)
$conn->query("INSERT INTO students (name, email, course) 
VALUES ('Yokesh', 'yokesh@gmail.com', 'CSE')");

// Fetch data
$result = $conn->query("SELECT * FROM students");

echo "<h3>Student Records</h3>";

while ($row = $result->fetch_assoc()) {
    echo $row['id']." | ".$row['name']." | ".$row['email']." | ".$row['course']."<br>";
}
?>