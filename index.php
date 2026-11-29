<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="head">
        <div>
            <h1>Student Registration form</h1>
            <p>Fill out the form to apply for the school. You can consider your application accepted after you recieve a conformation email.</p>

        </div>
    </section>

    <section class="body">
        <form method="post" action="storeDB.php">
            Student Information <br>
            <input placeholder="First Name" name="firstName"><input placeholder="Middle Name" name="middleName"><input placeholder="Last Name" name="lastName"><br>
            Address<br>
            <input placeholder="Street Address" name="streetAddress"><br>
            <input placeholder="City" name="city"><input placeholder="State/Province" name="state"><br>
            <input placeholder="Country" name="country"><input placeholder="ZIP Code" name="zipCode"><br>
            Contact Information<br>
            <input placeholder="Email" name="email"><input placeholder="Phone Number" name="phoneNumber"><br>
            <input type="submit">
        </form>
    </section>

    <a href="output.php" target="_blank"><button class="vtr" >View the records</button></a>
</body>
</html>