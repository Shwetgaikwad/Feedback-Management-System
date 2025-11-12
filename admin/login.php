<?php
require('connection.inc.php');
require('functions.inc.php');
$msg='';
if(isset($_POST['submit'])){
	$username=get_safe_value($con,$_POST['username']);
	$password=get_safe_value($con,$_POST['password']);
	$sql="select * from admin_users where username='$username' and password='$password'";
	$res=mysqli_query($con,$sql);
	$count=mysqli_num_rows($res);
	if($count>0){
		$_SESSION['ADMIN_LOGIN']='yes';
		$_SESSION['ADMIN_USERNAME']=$username;
		header('location:categories.php');
		die();
	}else{
		$msg="Please enter correct login details";	
	}
	
}
?>
<!--<!doctype html>
<html class="no-js" lang="">
   <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title>Login Page</title>
      <style>
        .logo {
            top: 50%;
        }
        img.logo-image {
            width: 90px; /* Adjust the size of the logo */
            height: 90px;
        }
        .container {
            padding-top: 10px;
            width: 70px;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .container .title {
            text-align: center;
            margin-bottom: 10px;
            background: white;
        }
        .container .title h2 {
            font-size: 30px;
        }</style>
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <link rel="stylesheet" href="assets/css/normalize.css">
      <link rel="stylesheet" href="assets/css/bootstrap.min.css">
      <link rel="stylesheet" href="assets/css/font-awesome.min.css">
      <link rel="stylesheet" href="assets/css/themify-icons.css">
      <link rel="stylesheet" href="assets/css/pe-icon-7-filled.css">
      <link rel="stylesheet" href="assets/css/flag-icon.min.css">
      <link rel="stylesheet" href="assets/css/cs-skin-elastic.css">
      <link rel="stylesheet" href="assets/css/style.css">
      <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
   </head>
   <body class="bg-dark">
      <div class="sufee-login d-flex align-content-center flex-wrap">
         <div class="container">
            <div class="login-content">
               <div class="login-form mt-150">
               <div class="title">
            <div class="logo">
                <img class="logo-image" src="images/1.png" alt="Logo">
            </div>
            <h3><b>Yashoda Technical Campus, <br>Satara</b></h3>
        </div>
                  <form method="post">
                     <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                     </div>
                     <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                     </div>
                     <button type="submit" name="submit" class="btn btn-success btn-flat m-b-30 m-t-30">Sign in</button>
					</form>
					<div class="field_error"><?php //echo //$msg?></div>
               </div>
            </div>
         </div>
      </div>
      <script src="assets/js/vendor/jquery-2.1.4.min.js" type="text/javascript"></script>
      <script src="assets/js/popper.min.js" type="text/javascript"></script>
      <script src="assets/js/plugins.js" type="text/javascript"></script>
      <script src="assets/js/main.js" type="text/javascript"></script>
   </body>
</html>-->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
            color: #333;
            display: flex;
            justify-content: center;
               align-items: center;
               height: 100vh;
            margin: 0;
        }

        .logo {
            top: 50%;
        }
        img.logo-image {
            width: 90px; /* Adjust the size of the logo */
            height: 90px;
        }
        .container {
            padding-top: 10px;
            width: 370px;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .container .title {
            text-align: center;
            margin-bottom: 10px;
            background: white;
        }
        .container .title h2 {
            font-size: 30px;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: relative;
        }
        form input, form button, form select {
            padding: 10px;
            align-content:center;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        form button {
            background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
            color: white;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        form button:hover {
            background: linear-gradient(to right, #6b1218, #c51c3d, #75141b);
        }
        .login__input-wrapper {
            position: relative;
        }
        .login__input-wrapper input {
            width: 100%;
            box-sizing: border-box;
        }
        .login__eye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 1.25rem;
            color: black;
            background: none;
            border: none;
            line-height: normal;
        }
    </style>
</head>
<body>
    <div class="container">
    <div class="title">
            <div class="logo">
                <img class="logo-image" src="images/1.png" alt="Logo">
            </div>
            <h3><b>Yashoda Technical Campus, <br>Satara</b></h3>
        </div>
                  <form method="post">
                     <div class="form-group">
                     <div class="login__input-wrapper">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                     </div></div>
                     <div class="form-group">
                     <div class="login__input-wrapper">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                     </div></div>
                     <button type="submit" name="submit" class="btn btn-success btn-flat m-b-30 m-t-30">Sign in</button>
					</form>
					<div class="field_error"><?php //echo //$msg?></div>
               </div>
        </form>
    </div>

    <script>
        // Show/hide password functionality
        const showHiddenPass = (inputId, eyeId) => {
            const input = document.getElementById(inputId),
                  iconEye = document.getElementById(eyeId);

            iconEye.addEventListener('click', () => {
                // Change password to text
                if (input.type === 'password') {
                    // Switch to text
                    input.type = 'text';

                    // Icon change
                    iconEye.classList.add('ri-eye-line');
                    iconEye.classList.remove('ri-eye-off-line');
                } else {
                    // Change to password
                    input.type = 'password';

                    // Icon change
                    iconEye.classList.remove('ri-eye-line');
                    iconEye.classList.add('ri-eye-off-line');
                }
            });
        }

        showHiddenPass('password', 'password-eye');
    </script>
</body>
</html>
