<?php
session_start(); // Start session at the beginning

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $conn = new mysqli('localhost', 'root', '', 'ecom'); // Update with your database credentials

    if ($conn->connect_error) {
        die('Connection failed: ' . $conn->connect_error);
    }

    // Check in facultylogin table
    $stmt = $conn->prepare('SELECT * FROM facultylogin WHERE username = ? AND password = ?');
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['username'] = $username;

        // Fetch user type from the database or use a predefined method
        $user_type = 'faculty';  // Replace with the actual method to fetch user type

        $_SESSION['usertype'] = $user_type;

        // Redirect based on user type
        if ($user_type === 'faculty') {
            header('Location: facultyfeedback.php?usertype=faculty');
        } else {
            header('Location: facultyfeedback.php'); // Redirect to appropriate page for other user types
        }
        exit;
    } else {
        echo '<p style="color:red; text-align:center;">Invalid credentials</p>';
    }

    $stmt->close();
    $conn->close();
}
?>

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
        .back-arrow {
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 2rem;
            cursor: pointer;
            color: white;
        }
    </style>
</head>
<body>
    <i class="ri-arrow-left-line back-arrow" onclick="goBack()"></i>
    <div class="container">
        <div class="title">
            <div class="logo">
                <img class="logo-image" src="images/1.png" alt="Logo">
            </div>
            <h3><b>Yashoda Technical Campus, <br>Satara</b></h3>
        </div>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <div class="login__input-wrapper">
                <input type="password" name="password" id="password" placeholder="Password" required>
                <i class="ri-eye-off-line login__eye" id="password-eye"></i>
            </div>
            <button type="submit">Login</button>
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

        // Go back to the previous page
        function goBack() {
            window.history.back();
        }
    </script>
</body>
</html>
