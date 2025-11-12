<?php

// connection.inc.php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ecom';

$con = mysqli_connect($host, $user, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$questions = [];
$maxOptions = 0;

if (isset($_GET['feedtype_id'])) {
    $feedtype_id = mysqli_real_escape_string($con, $_GET['feedtype_id']);
    $sql = "SELECT * FROM form1 WHERE feedtype_id = '$feedtype_id' AND usertype_id = (SELECT id FROM usertype WHERE LOWER(usertype) = 'student')";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['options'] = unserialize($row['options']);
            $row['option_values'] = unserialize($row['option_values']);
            $questions[] = $row;
            $maxOptions = max($maxOptions, count($row['options']));
        }
    }
}
include("header.php");

mysqli_close($con);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Questions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        /* body {
            /* display: flex;
            align-items: center;
            justify-content: center;
            width: 100%; 
            background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
        } */
        .container {
            width: 80%;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        h3 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #000;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
        }
        th {
            background-color: #bbbbbb;
            color: #000;
            text-align: center;
        }
        td {
            text-align: center;
        }
        .right-align {
            text-align: left;
        }
        input[type="radio"] {
            margin: 5px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #4CAF50;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3>Feedback Questions for Academics</h3>
        <form method="post" action="submit_feedback.php">
            <table>
                <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Question</th>
                        <?php for ($i = 1; $i <= $maxOptions; $i++): ?>
                            <th><?php echo $i; ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($questions)): ?>
                        <?php $srNo = 1; ?>
                        <?php foreach ($questions as $question): ?>
                            <tr>
                                <td><?php echo $srNo++; ?></td>
                                <td class="right-align"><?php echo htmlspecialchars($question['question']); ?></td>
                                <?php for ($i = 0; $i < $maxOptions; $i++): ?>
                                    <td>
                                        <?php if (isset($question['options'][$i])): ?>
                                            <input type="radio" name="question<?php echo $question['id']; ?>" value="<?php echo htmlspecialchars($question['option_values'][$i]); ?>">
                                            <?php echo htmlspecialchars($question['options'][$i]); ?>
                                        <?php endif; ?>
                                    </td>
                                <?php endfor; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="<?php echo $maxOptions + 2; ?>">No questions available for this feedback type.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="buttons">
                <button type="button" onclick="window.history.back()">Back</button>
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>
