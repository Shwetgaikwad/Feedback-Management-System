<?php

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

// Retrieve department from URL
$selectedDepartment = isset($_GET['department']) ? $_GET['department'] : '';

// Fetch details from the 'employer_curriculum' table
$sqlDetails = "SELECT name, designation,email, organization FROM employer_curriculum WHERE department = '$selectedDepartment'";
$resultDetails = $conn->query($sqlDetails);

if ($resultDetails === false) {
    die("Error in SQL query: " . $conn->error);
}

// Fetch notes from the 'notes' table
$sqlNotes = "SELECT note FROM notes WHERE feedtype_id = 2 AND usertype_id = 2";
$resultNotes = $conn->query($sqlNotes);

if ($resultNotes === false) {
    die("Error in SQL query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Report</title>
    <style>
        .header-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            text-align: center;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-right: 20px;
        }

        img.logo-image {
            width: 100px;
            height: 100px;
        }
        
        .header-text h3, .header-text h5 {
            margin: 0;
            padding: 0;
            line-height: 1.2;
        }

        .notes {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
            text-align: justify;
            width: 80%;
            margin-left: auto;
            margin-right: auto;
        }

        .print-button {
            margin: 20px;
            display: flex;
            justify-content: center;
        }

        .print-button button {
            background: linear-gradient(to right, #75141b, #c51c3d, #6b1218); /* Add linear gradient */
            border: none;
            color: white;
            padding: 15px 30px; /* Increase padding */
            font-size: 16px; /* Increase font size */
            cursor: pointer;
            border-radius: 5px; /* Add border radius */
            height: 50px; /* Increase height */
            width: 200px; /* Increase width */
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 5px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        @media print {
            .print-button {
                display: none;
            }

            @page {
                margin: 0;
            }
        }
    </style>

    <script>
        function printReport() {
            window.print();
        }
    </script>
</head>
<body>
<center>
<div class='header-container'>
    <div class='logo'>
        <img class='logo-image' src='images/1.png' alt='Logo'>
    </div>
    <div class='header-text'>
        <h5>Yashoda Shikshan Prasarak Mandal's</h5>
        <h3><b>YASHODA TECHNICAL CAMPUS, SATARA</b></h3>
        <h5><u>EMPLOYER CURRICULUM FEEDBACK DETAILS</u></h5>
        <h3>Faculty of <?= htmlspecialchars($selectedDepartment) ?> (A Y - 2024)</h3>
    </div>
</div>
</center>
<?php
if ($selectedDepartment && $resultDetails->num_rows > 0) {
    echo "<form method='post' action=''>
            <table border='2'>
                <tr>
                    <th>Sr.No</th>
                    <th>Name</th>
                    <th>Designation</th>
					<th>Email</th>
                    <th>Organization</th>
                </tr>";

    // Generate the table rows for details
    $serialNumber = 1;
    while ($row = $resultDetails->fetch_assoc()) {
        echo "<tr>
                <td>" . $serialNumber . "</td>
                <td>" . htmlspecialchars($row["name"]) . "</td>
                <td>" . htmlspecialchars($row["designation"]) . "</td>
				<td>" . htmlspecialchars($row["email"]) . "</td>
                <td>" . htmlspecialchars($row["organization"]) . "</td>
              </tr>";
        $serialNumber++;
    }

    echo "</table>
    </form>";

} elseif ($selectedDepartment) {
    echo "No results found for the selected department.";
} else {
    echo "No results";
}

$conn->close();
?>

<div class="print-button">
    <button onclick="printReport()">Print Report</button>
</div>

</body>
</html>
