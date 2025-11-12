<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>YTC Feedback System</title>
  
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Custom styles can still be used here */
    body {
      font-family: 'Times New Roman', Times, serif; /* Apply Times New Roman to the whole document */
    }

    .header {
      background-color: #F9FDB5;
      color: red;
      text-align: center;
      padding: 20px;
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .logo {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
    }

    .container1 {
      text-align: center;
    }

    img.logo-image {
      width: 150px; /* Adjust the size of the logo */
      height: 150px;
    }

    h1, h3, h4, h5 {
      margin: 5px 0;
    }

    h1 {
      font-size: 45px;
    }

    h3 {
      font-size: 20px;
      color: blue;
    }

    h4, h5 {
      font-size: 16px;
      color: black;
    }

    h5 {
      font-size: 15px;
      color: black;
    }

    .marquee-container {
      overflow: hidden; /* Hide overflowing content */
      white-space: nowrap; /* Prevent wrapping */
      text-align: center;
      position: relative;
    }

    .marquee-content {
      display: inline-block; /* Ensure content stays inline */
      animation: marquee 20s linear infinite; /* Animation for scrolling */
    }

    .marquee-content img {
      width: 700px; /* Adjust width of each image */
      height: 400px; /* Adjust height of each image */
      margin: 0 20px; /* Adjust margin between images */
      vertical-align: middle;
    }

    @keyframes marquee {
      0% {
        transform: translateX(0); /* Start position */
      }
      100% {
        transform: translateX(-100%); /* End position (scrolling left) */
      }
    }

    @media screen and (max-width: 768px) {
      .header {
        padding: 10px;
        flex-direction: column; /* Change flex direction to column */
        align-items: center;
      }

      .logo {
        position: relative;
        top: 0;
        left: 0;
        transform: none;
        margin-bottom: 10px; /* Add space between logo and header content */
      }

      img.logo-image {
        width: 100px;
        height: 100px;
      }

      h1 {
        font-size: 30px;
      }

      h3 {
        font-size: 16px;
      }

      h4, h5 {
        font-size: 14px;
      }

      .marquee-content img {
        width: 150px;
        height: 250px; 
      }
    }

    @media screen and (max-width: 480px) {
      img.logo-image {
        width: 80px;
        height: 80px;
      }

      .header {
        padding: 5px;
      }

      h1 {
        font-size: 24px;
      }

      h3 {
        font-size: 14px;
      }

      h4, h5 {
        font-size: 12px;
      }

      .marquee-content img {
        width: 100px;
        height: 150px; 
      }
    }

    .navbar {
      background: linear-gradient(to right, #75141b, #c51c3d, #6b1218) !important; 
    }

    .navbar-nav .nav-link {
      color: white !important;
      font-size: 18px; 
    }

  </style>
</head>
<body>
  
  <div class="header">
    <div class="logo">
      <img class="logo-image" src="images/1.png" alt="Logo">
    </div>
    <div class="container1">
      <h1><b>Yashoda Technical Campus, Satara</b></h1>
      <h3>Yashoda Shikshan Prasarak Mandal's</h3>
      <h4>Approved By AICTE, PCI, New Delhi & Govt. of Maharashtra(DTE Mumbai)</h4>
      <h5>Affiliated to Shivaji University, Kolhapur, DBATU, Lonere / MSBTE Mumbai, Accredited by NAAC 'B+' Grade, Bangalore</h5>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item">
          <a class="nav-link" href="sample 3.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About Us</a>
        </li>
        
      </ul>
    </div>
  </nav>

  

  <!-- Bootstrap JS and dependencies (jQuery, Popper.js) -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

