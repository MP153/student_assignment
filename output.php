<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_form";

// Create the connection
$conn = new mysqli($servername, $username, $password, $dbname);

// check the connection
if ($conn->connect_error) {
    die("". $conn->connect_error);
}


$sql = "SELECT firstName,secondName, lastName,streetAddress,city,`state`,country,zipCode,email,phoneNumber
FROM student
";

$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "First Name: " . $row["firstName"] . " | Second Name: " . $row["secondName"] . " | Email: " . $row["email"] . " | Phone Number: " . $row["phoneNumber"] . "<br>"
        ;
    }
}else {
        echo "0 Results were found.";
    }

$conn->close();

?>