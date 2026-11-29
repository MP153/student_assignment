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

$fname = $_POST["firstName"];
$sname = $_POST["middleName"];
$lname = $_POST["lastName"];

$address = $_POST["streetAddress"];
$city = $_POST["city"];
$state = $_POST["state"]; 

$country = $_POST["country"];
$zip = $_POST["zipCode"];

$email = $_POST["email"];
$phone = $_POST["phoneNumber"];

$sql="INSERT INTO student (`firstName`,`secondName`, `lastName`,`streetAddress`,`city`,`state`,`country`,`zipCode`  ,`email`,`phoneNumber`)
VALUES ('$fname','$sname','$lname','$address','$city','$state','$country','$zip','$email','$phone')
";

if($conn->query($sql) === TRUE){
    echo "New Record Successfully Recorded";
}else{
    echo "Error: " . $sql . "<br>" . $conn->error;
}


$conn->close();
?>