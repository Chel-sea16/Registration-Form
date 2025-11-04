<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        $name = $_POST["name"];
        $email = $_POST["email"];

    if (empty($name) || empty($email)) {
         echo "<p style='color:red;'> Please fill in both fields before submitting.</p>";
     } elseif (!filter_var( $email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:red;'> Please enter a valid email address.</p>";
    } else {
        echo "<h3>Form Submitted</h3>";
        echo "Name: " . htmlspecialchars($name) . "<br>";
        echo "Email: " . htmlspecialchars($email);
        }
}    
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form">
    <h2>Registration Form</h2>

    <form method="POST" action="">
    <label for="name">Name:</label><br>
    <input type="text" name="name" id="name" placeholder="Enter your name"><br><br>
    
    <label for="email">Email:</label><br>
    <input type="email" name="email" id="email" placeholder="Enter your Email"><br><br>

    <input type="submit" value="Submit">
</form>
</div>
</body>
</html>