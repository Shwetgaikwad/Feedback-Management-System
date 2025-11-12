<?php
require('top.inc.php');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecom";

// Initialize connection variable
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch distinct departments
$sqlDepartments = "SELECT DISTINCT department FROM alumni_curriculum";
$resultDepartments = $conn->query($sqlDepartments);

if ($resultDepartments === false) {
    die("Error in SQL query: " . $conn->error);
}

$departments = [];
if ($resultDepartments->num_rows > 0) {
    while ($row = $resultDepartments->fetch_assoc()) {
        $departments[] = $row['department'];
    }
}

// Fetch distinct years
$sqlYears = "SELECT DISTINCT YEAR(created_at) as year FROM alumni_curriculum ORDER BY year DESC";
$resultYears = $conn->query($sqlYears);

if ($resultYears === false) {
    die("Error in SQL query: " . $conn->error);
}

$years = [];
if ($resultYears->num_rows > 0) {
    while ($row = $resultYears->fetch_assoc()) {
        $years[] = $row['year'];
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Report</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border: 2px solid #c51c3d;
            border-radius: 8px;
        }
        h4 {
            margin-bottom: 25px;
            color: #333;
            font-size: 24px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #555;
            font-size: 16px;
        }
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            color: #333;
        }
        input[type="submit"] {
            background: linear-gradient(to right, #75141b, #c51c3d, #6b1218);
            color: white;
            border: none;
            padding: 12px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        input[type="submit"]:hover {
            background: linear-gradient(to right, #6b1218, #c51c3d, #75141b);
        }
    </style>
    <script>
        function validateForm() {
            var department = document.getElementById('department').value;
            var year = document.getElementById('year').value;
            if (department === "" || year === "") {
                alert("Please select both a department and a year.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<div class="form-container">
    <h4>Feedback Report on Curriculum for Alumni</h4>
    <form method="get" action="aluminireport.php" onsubmit="return validateForm()">
        <label for="department">Select Department:</label>
        <select name="department" id="department">
            <option value="">--Select Department--</option>
            <?php foreach ($departments as $department): ?>
                <option value="<?= htmlspecialchars($department) ?>">
                    <?= htmlspecialchars($department) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="year">Select Year:</label>
        <select name="year" id="year">
            <option value="">--Select Year--</option>
            <?php foreach ($years as $year): ?>
                <option value="<?= htmlspecialchars($year) ?>">
                    <?= htmlspecialchars($year) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="Filter">
    </form>
</div>

</body>
</html>
