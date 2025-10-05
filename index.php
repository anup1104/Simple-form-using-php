<?php
$success = false;
if($_SERVER["REQUEST_METHOD"] == "POST"){
$server = "localhost";
$username = "root";
$password = "";
$database = "trip";

$con = mysqli_connect($server, $username, $password, $database);
if (!$con) {
    die("Failed to connect database") . "$con->connect_error";
}
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$description = $_POST['desc'];
$dt = date('y-m-d');

$query = "INSERT INTO `user`(`name`,`age`,`gender`,`email`,`phone`,`description`,`dt`) VALUES('$name','$age','$gender','$email','$phone','$description','$dt')";
if($con->query($query)){
  $success = true;
}
else{
    $success = false;
}
$con->close();}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trip Form</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <img src="Nirma-Uni.jpg" alt="">
    <div class="container">
        <div class="main">
            <h1>Welcome to fill the form</h1>
            <?php
            if($success){
                echo "<p style = 'background-color:green'>Registered Succesfully!<p>";
            }
            ?>
            <form action="index.php" method="post">
                <input type="text" name="name" id="name" placeholder="Enter your name">
                <input type="number" name="age" id="age" placeholder="Enter your age">
                <input type="text" name="gender" id="gender" placeholder="Enter your gender">
                <input type="email" name="email" id="email" placeholder="Enter your email">
                <input type="number" name="phone" id="phone" placeholder="Enter your phone">
                <textarea type="desc" name="desc" id="desc" placeholder="Enter your description"></textarea>
                <div class="buttons">
                    <button class="btn">Submit</button>
                    <button class="btn">Reset</button>
                </div>
            </form>
        </div>
    </div>





    
    </body>

</html>