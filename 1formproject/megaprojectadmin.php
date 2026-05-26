<?php

session_start();

// 1. Prevent Browser Caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// 2. Check Session
if(!isset($_SESSION['admin'])){
    header("location:../form/login.php");
    exit(); // Always use exit after a redirect
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin-Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">



</head>
<script type="text/javascript">
   
    window.onpageshow = function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    };
</script>

<body>
   
   <nav class="navbar navbar-light bg-dark">
  <div class="container-fluid text-white">
    <a class="navbar-brand text-white"><h1>BookLy</h1></a>

    <span>
        <i class="fa-brands fa-black-tie  text-white"></i>
        Hello 
        

        <i class="fas fa-sign-out-alt text-white"></i>

        <a href="../form/logout.php" class="text-decoration-none text-white">LogOut |</a>
        <a href=""class="text-decoration-none text-white">UserPanel</a>
    </span>
   
  </div>
</nav>
    
<div>
    <h2 class="text-center mt-3">Dashboard</h2>
</div>

<div class=" col-md-6 bg-warning text-center m-auto mt-3 py-2">
    
    <a href="..\1formproject\Megaproductpage.php" class="text-decoration-none text-black fs-4 fw-bold px-5 ">Add Post </a>
    <a href="../Megawebsite/Megaproductpage.php"class="text-decoration-none text-black fs-4 fw-bold px-5">Users</a>
</div>

</body>
</html>
