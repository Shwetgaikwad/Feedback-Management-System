<?php
require("top.inc.php");
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cards with View Button</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
     <style>
        .card-custom {
            border: 2px solid #c51c3d;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin: 10px 0;
            text-align: center;
            padding: 10px; /* Reduced padding */
        }
        .card-custom .card-header {
            background-color: #f7f7f7;
            border-bottom: 1px solid #ddd;
            padding: 10px 15px; /* Reduced padding */
        }
        .card-custom .card-body {
            padding: 15px; /* Reduced padding */
        }
        .btn-view {
            background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 5px 15px; /* Reduced padding */
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: background-color 0.3s ease;
        }
        .btn-view:hover {
            background: linear-gradient(to right, #6b1218, #c51c3d, #75141b);
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5 class="card-title">Curriculum</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">View Curriculum Feedback Report.</p>
                    <a href="aluminicurr.php" class="btn btn-view">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5 class="card-title">Academics</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">View Academics Feedback Report.</p>
                    <a href="aluminiacad.php" class="btn btn-view">View</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5 class="card-title">Institutional</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">View Institutional Feedback Report.</p>
                    <a href="#" class="btn btn-view">View</a>
                </div>
            </div>
        </div>
		<div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5 class="card-title">Curriculum</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">View Alumini Details Who Fill Curriculum Feedback.</p>
                    <a href="alumnicurrshow.php" class="btn btn-view">View</a>
                </div>
            </div>
        </div>
		<div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5 class="card-title">Academics</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">View Alumini Details Who Fill Academics Feedback.</p>
                    <a href="alumniacadshow.php" class="btn btn-view">View</a>
                </div>
            </div>
        </div>
		<div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header">
                    <h5 class="card-title">Institutional</h5>
                </div>
                <div class="card-body">
                    <p class="card-text">View Alumini Details Who Fill Institutional Feedback.</p>
                    <a href="#" class="btn btn-view">View</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
