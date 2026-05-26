<?php
$insert = false;
if(isset($_POST['name'])){
$server = "localhost";
$username = "root";
$password = "";
$database = "trip";


$con = mysqli_connect($server,$username,$password,$database);

if(!$con){
    die("Connection failed due to ". mysqli_connect_error());


}

//echo "Success Granted";



$name = $_POST['name'];
$gender= $_POST['gender'];
$age= $_POST['age'];
$email= $_POST['email'];
$phone= $_POST['phone'];
$desc= $_POST['other'];

$sql =  "INSERT INTO `trip` ( `name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES ( '$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp());";
//echo $sql;


if($con->query($sql)== true){
    //echo "Success granted";
    $insert=true;
}
else {
    echo "ERROR : $sql   <br> $con->error";

}

$con->close();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>first Php Project</title>
    <link rel="stylesheet" href="1backendproject.css">
</head>
<body>
    
<!--<img  class="bg" src="https://myunigate.com/wp-content/uploads/2025/04/Main-Superior-University-1.png" alt="" srcset="">-->
    <div class="container">
        <h1>Welcome to our Login form </h1>
        <p>Enter your details to submit this form to confirm your Participation in it </p>
        <p class="msg">Thanks for submitting your form </p>
    

    <form action="project.php" method="post">
        <input type="text" name="name" id="name" placeholder="Enter your name">
        <input type="text" name="age" id="age" placeholder="Enter your Age">
        <input type="text" name="gender" id="gender" placeholder="Enter your Gender">
        <input type="email" name="email" id="email" placeholder="Enter your Email">
        <input type="email" name="phone" id="phone"placeholder="Enter your Phone:">
        <textarea name="other" id="desc" placeholder="Write your Problem here"></textarea>
        <button class="btn">Submit</button>
    </form>
</div>

    <script src="1backendproject.js"></script>
   <!--INSERT INTO `trip` (`sno`, `name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES ('1', 'laiba', '19', 'female', 'laiba@gmail.com', '03139999', 'kdkjiugcishuh', current_timestamp());-->
</html>