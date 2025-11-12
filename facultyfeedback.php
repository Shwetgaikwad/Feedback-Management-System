<?php
require('connection.inc.php');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fetch feedback types based on usertype
if (isset($_GET['usertype'])) {
    $usertype = strtolower(mysqli_real_escape_string($con, $_GET['usertype']));
    
    if ($usertype === 'faculty') {
        // Fetch feedback types for the selected user type, only if they are active
        $current_date = date('Y-m-d');
        
        $sql = "SELECT feedtype.*, feedtype.id as feedtype_id 
                FROM feedtype 
                JOIN usertype ON feedtype.usertype_id = usertype.id 
                WHERE LOWER(usertype.usertype) = '$usertype' 
                AND feedtype.status = 'active'";
                
        $res = mysqli_query($con, $sql);
        if (!$res) {
            die("Error: " . mysqli_error($con));
        }

        include("header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Types</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman';
        }
        
        .logo {
            top: 50%;
        }
        img.logo-image {
            width: 90px; /* Adjust the size of the logo */
            height: 90px;
        }
        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin-top: 20px;
        }
        .feedback-card {
            background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
            border: 1px solid #ccc;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 1, 0.1);
            margin: 15px;
            border-radius: 10px;
            transition: transform 0.3s ease-in-out;
            max-width: 300px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .feedback-card:hover {
            transform: translateY(-5px);
        }
        .feedback-card img {
            width: 100%;
            height: auto;
            margin-bottom: 10px;
        }
        .feedback-card h3 {
            color: #fff;
            margin: 0 0 10px;
        }
        .feedback-card a.btn {
            padding: 10px 15px;
            background-color: #ffffff;
            color: #333;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }
        .feedback-card a.btn:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <div class="card-container">
        <?php 
        if (mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $is_available = ($row['status'] == 'active' && $row['start_date'] <= $current_date && $row['end_date'] >= $current_date);
                if ($is_available) {
                    $redirectUrl = (strtolower($row['feedtype']) === 'academics') ? 'display_different.php' : 'display_questions.php';
                    echo '<div class="feedback-card">
                            <h3>' . htmlspecialchars($row['feedtype']) . '</h3>
                            <a class="btn" href="' . $redirectUrl . '?feedtype_id=' . $row['feedtype_id'] . '&usertype=' . urlencode($usertype) . '">Select</a>
                          </div>';
                } else {
                    echo '<div class="feedback-card">
                            <h3>' . htmlspecialchars($row['feedtype']) . ' Feedback Form is Unavailable</h3>
                          </div>';
                }
            }
        } else {
            echo '<div>No feedback types available for this usertype</div>';
        }
        ?>
    </div>
</body>
</html>

<?php
        include("footer.php");
    } else {
        echo "Feedback types are only displayed for faculty.";
    }
} else {
    echo "No usertype specified.";
}

// Close database connection
mysqli_close($con);
?>
