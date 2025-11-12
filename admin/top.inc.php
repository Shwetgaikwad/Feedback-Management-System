<?php
require('connection.inc.php');
require('functions.inc.php');
if(isset($_SESSION['ADMIN_LOGIN']) && $_SESSION['ADMIN_LOGIN']!=''){

}else{
	header('location:login.php');
	die();
}
?>
<!doctype html>
<html class="no-js" lang="">
   <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <title>Admin Dashboard</title>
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
	  <style>
        /* Hide sub-menu by default */
        .nav.sub-menu {
            display: none;
            list-style: none;
            padding-left: 0;
            margin: 0;
        }
        /* Style sub-menu items */
        .sub-menu li {
            margin: 0;
        }
        .sub-menu a {
            display: block;
            padding: 10px 20px;
            text-decoration: none;
            color: #333;
        }
        .sub-menu a:hover {
            background-color: #ddd;
        }
        .menu-item-has-children.active .sub-menu {
            display: block;
        }
    </style>
   </head>
   <body>
      <aside id="left-panel" class="left-panel">
         <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
               <ul class="nav navbar-nav">
                  <li class="menu-title">Menu</li>
     
               
				   
				
				   <li class="menu-item-has-children dropdown">
                        <a href="#" id="reports-toggle">Manage</a>
                        <ul class="nav sub-menu" id="reports-menu">
                            <li><a href="categories.php">Stakeholder</a></li>
                            <li><a href="sub_categories.php">Feedback Type</a></li>
                            <li><a href="note.php">Note</a></li>
                            <li><a href="credentials.php">Departments</a></li>
							 <li><a href="managefaculty.php">Faculty</a></li>
                        </ul>
                    </li>
					 <li class="menu-item-has-children dropdown">
                        <a href="#" id="reports-toggle">Add Feedback Question & Option</a>
                        <ul class="nav sub-menu" id="reports-menu">
                            <li><a href="sameparadisplay.php">Questions of Same Options</a></li>
                            <li><a href="product.php">Questions of Different Options</a></li>
                            
                        </ul>
                    </li>
					 <li class="menu-item-has-children dropdown">
                        <a href="#" id="reports-toggle">View Form</a>
                        <ul class="nav sub-menu" id="reports-menu">
                            <li><a href="sameparaview.php">Questions of Same Options</a></li>
                            <li><a href="diifferentparaview.php">Questions for Different Options</a></li>
                            
                        </ul>
                    </li>
				    <li class="menu-item-has-children dropdown">
                        <a href="#" id="reports-toggle">Reports</a>
                        <ul class="nav sub-menu" id="reports-menu">
                            <li><a href="aluminicard.php">Alumni</a></li>
                            <li><a href="empcard.php">Employer</a></li>
                            <li><a href="parentcard.php">Parent</a></li>
                            <li><a href="feedback_summary.php">Faculty</a></li>
							 <li><a href="feedback_summary.php">Student</a></li>
                        </ul>
                    </li>
               </ul>
            </div>
         </nav>
      </aside>
      <div id="right-panel" class="right-panel">
         <header id="header" class="header">
            <div class="top-left">
               <div class="navbar-header">
                  <a class="navbar-brand" href="index.php"><b>YTC Feedback System</b></a>
                  <a class="navbar-brand hidden" href="index.php"><img src="images/logo.png" alt="Logo"></a>
                  <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
               </div>
            </div>
            <div class="top-right">
               <div class="header-menu">
                  <div class="user-area dropdown float-right">
                     <a href="#" class="dropdown-toggle active" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Welcome Admin</a>
                     <div class="user-menu dropdown-menu">
                        <a class="nav-link" href="logout.php"><i class="fa fa-power-off"></i>Logout</a>
                     </div>
                  </div>
               </div>
            </div>
         </header>
		  <script src="assets/js/jquery.min.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
              document.addEventListener('DOMContentLoaded', function() {
                  const toggleElements = document.querySelectorAll('.menu-item-has-children > a');
                  
                  toggleElements.forEach(toggle => {
                      toggle.addEventListener('click', function(e) {
                          e.preventDefault();
                          const parent = toggle.parentElement;
                          parent.classList.toggle('active');
                      });
                  });

                  // Optional: Close the menu if clicking outside of it
                  document.addEventListener('click', function(e) {
                      toggleElements.forEach(toggle => {
                          const parent = toggle.parentElement;
                          if (!parent.contains(e.target)) {
                              parent.classList.remove('active');
                          }
                      });
                  });
              });
          </script>