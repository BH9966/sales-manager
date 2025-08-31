<?php
 include "mycode/conns.php";
 session_start();
 $name="";
 
  if(isset($_POST['login'])){
    if($_POST['Email']=="hamisihussein999@gmail.com" && $_POST['pass']==2025){
       
          $_SESSION['Admin'] = "..Hamisi..";
        header("location:index1.php");

        exit();
    } else{
        $message = "<div class='alert alert-danger mt-3'>⚠️ Incorrent information</div>";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<meta name="description" content="POS - Bootstrap Admin Template">
<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
<meta name="author" content="Dreamguys - Bootstrap Admin Template">
<meta name="robots" content="noindex, nofollow">
<title>Sales Manager</title>

<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.jpg">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">

<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">
<style>
    .bg-page{
        background-color:rgba(38, 39, 39, 0.877);
    }
    .you_bg{
      margin-top: -33px;
    }
</style>
</head>
<body class="account-page">

<div class="main-wrapper bg-page">
<div class="account-content">
<div class="login-wrapper">
<div class="login-content">
<div class="login-userset">
<div class="login-logo ">
 <img src="assets/img/Gemini_Generated_Image_1xo6ck1xo6ck1xo6-removebg-preview.png" class="color-white" alt="img">
</div>
<div class="login-userheading ">
<h1 class="text-center mb-2 text-white you_bg">Sales Manager</h1>
<h4 class="color-white text-white">Please login to your Sale account</h4>
</div>
 <form action="" method="post">
<div class="form-login">
<label class="text-white">Email</label>
  <?php
  if(isset($_POST['login'])){
    echo "<font color=red>Wrong Email</font>";
 }


  ?>
<div class="form-addons">
<input type="email" placeholder="Enter your Email." name="Email" required>
<img src="assets/img/icons/mail.svg" alt="img">
</div>
</div>
<div class="form-login">
<label class="text-white">Password</label>
<?php
  if(isset($_POST['login'])){
    echo "<font color=red> wrong Password</font>";
 }


  ?>
<div class="pass-group">
<input type="password" class="pass-input" name="pass" placeholder="Enter your password" required>
<span class="fas toggle-password fa-eye-slash"></span>
</div>
</div>


<div class="form-login">
<button type="submit" class="btn btn-login" name="login">Login</button>
  <?php
 if(isset($_POST['login'])){
    echo $message;
 }
  ?>
</div>
</form>
<div class="form-setlogin">
<h4>&copy; <?php echo date ("Y");  ?> | New version</h4>
</div>
<div class="form-sociallink">
</div>
</div>
</div>
<div class="login-img">
<img src="assets/img/pexels-pixabay-264636.jpg" alt="img">
</div>
</div>
</div>
</div>


<script src="assets/js/jquery-3.6.0.min.js"></script>

<script src="assets/js/feather.min.js"></script>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/script.js"></script>
</body>
</html>