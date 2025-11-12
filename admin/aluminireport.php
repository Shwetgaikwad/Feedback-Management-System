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

// Retrieve department and year from URL
$selectedDepartment = isset($_GET['department']) ? $_GET['department'] : '';
$selectedYear = isset($_GET['year']) ? $_GET['year'] : '';

// Get the questions, options, and IDs
$sql = "SELECT id, question, options FROM sameoption WHERE usertype_id = 1 AND feedtype_id = 1";
$result = $conn->query($sql);

if ($result === false) {
    die("Error in SQL query: " . $conn->error);
}

// Fetch notes from the 'notes' table
$sqlNotes = "SELECT note FROM notes WHERE feedtype_id = 1 AND usertype_id = 1";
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
            justify-content: center; /* Center align horizontally */
            margin-bottom: 20px;
            text-align: center; /* Center align text */
        }

        .logo {
            display: flex;
            align-items: center;
            margin-right: 20px; /* Space between logo and text */
        }

        img.logo-image {
            width: 100px;
            height: 100px;
        }

        .header-text h3, .header-text h5 {
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            line-height: 1.2; /* Adjust line height to reduce spacing */
        }

        .notes {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
            text-align: justify; /* Justify text alignment */
            width: 80%; /* Match the table width */
            margin-left: auto; /* Center align the container */
            margin-right: auto; /* Center align the container */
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
            width: 80%; /* Decrease the width of the table */
            margin: 0 auto;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 5px; /* Decrease padding for smaller cells */
            text-align: left; /* Align questions to the left */
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        /* Specific styles for option cells */
        td.option-cell {
            width: 50px; /* Adjust width of option cells as needed */
            text-align: center; /* Center align text in option cells */
        }

        /* Print styles */
        @media print {
            .print-button {
                display: none; /* Hide the print button */
            }

            /* Hide other elements you don't want to print */
            @page {
                margin: 0; /* Adjust page margins as needed */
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
        <h5><u>FEEDBACK ON CURRICULUM FOR ALUMNI</u></h5>
        <h3>Faculty of <?= htmlspecialchars($selectedDepartment) ?> (Year: <?= htmlspecialchars($selectedYear) ?>)</h3>
    </div>
</div>
</center>
<?php
if ($selectedDepartment && $selectedYear && $result->num_rows > 0) {
    // Initialize an array to keep track of the maximum number of options
    $maxOptions = 0;
    $questions = [];

    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
        $options = unserialize($row["options"]); // Unserialize the options
        if (count($options) > $maxOptions) {
            $maxOptions = count($options);
        }
    }

    // Calculate total question count
    $totalQuestionCount = count($questions);

    // Show the content and the table
    echo "<form method='post' action=''>
            <table border='2'>
                <tr>
                    <th>Sr.No</th>
                    <th>Feedback Criteria</th>";

    for ($i = 1; $i <= $maxOptions; $i++) {
        echo "<th>$i</th>";
    }

    echo "</tr>";

    // Initialize an array to keep track of total ticks for each option column
    $totalTicks = array_fill(0, $maxOptions, 0);

    // Generate the table rows for questions
    $serialNumber = 1;
    foreach ($questions as $index => $question) {
        echo "<tr>
                <td>" . $serialNumber . "</td>
                <td>" . htmlspecialchars($question["question"]) . "</td>";

        $options = unserialize($question["options"]);
        $questionId = $question["id"]; // Get the question ID

        foreach ($options as $optionIndex => $option) {
            $optionCount = 0;
            if ($selectedDepartment && $selectedYear) {
                // Count responses for each option in the selected department and year
                $sqlOptionCount = "SELECT COUNT(*) as option_count FROM alumni_curriculum WHERE department = '$selectedDepartment' AND YEAR(created_at) = '$selectedYear' AND ";
                $sqlOptionCount .= "question_" . $questionId . " = '" . $conn->real_escape_string($option) . "'";
                $resultOptionCount = $conn->query($sqlOptionCount);

                if ($resultOptionCount !== false && $resultOptionCount->num_rows > 0) {
                    $rowOptionCount = $resultOptionCount->fetch_assoc();
                    $optionCount = $rowOptionCount['option_count'];
                }
            }

            // Center-align the option count and apply the option-cell class
            echo "<td class='option-cell'>" . ($optionCount > 0 ? $optionCount : '') . "</td>";

            // Add the option count to the total ticks for the respective column
            $totalTicks[$optionIndex] += $optionCount;
        }

        // Fill remaining columns if options are fewer than maxOptions
        for ($i = count($options); $i < $maxOptions; $i++) {
            echo "<td class='option-cell'></td>";
        }

        echo "</tr>";
        $serialNumber++;
    }

    // Add rows for Total Tick, Multiplying Factor, Sum, and Total in the existing Serial Number and Question columns
    echo "<tr>
            <td></td>
            <td>Total Tick</td>";

    for ($i = 0; $i < $maxOptions; $i++) {
        echo "<td><input type='text' name='total_tick_$i' value='" . $totalTicks[$i] . "' style='width: 80%; text-align: center;' readonly></td>";
    }

    echo "</tr>";

    echo "<tr>
            <td></td>
            <td>Multiplying Factor</td>";

    for ($i = 0; $i < $maxOptions; $i++) {
        $factor = $i + 1; // Assign multiplying factors sequentially starting from 1
        echo "<td><input type='number' step='any' name='multiplying_factor_$i' value='$factor' style='width: 80%; text-align: center;' readonly></td>";
    }

    echo "</tr>";

    echo "<tr>
            <td></td>
            <td>Sum</td>";

    for ($i = 0; $i < $maxOptions; $i++) {
        $sum = $totalTicks[$i] * ($i + 1);
        echo "<td><input type='text' name='sum_$i' value='" . ($sum > 0 ? $sum : '') . "' style='width: 80%; text-align: center;' readonly></td>";
    }

    echo "</tr>";

    // Calculate total responses
    $totalResponses = 0; // Initialize variable
    $sqlTotalResponses = "SELECT COUNT(*) as total_responses FROM alumni_curriculum WHERE department = '$selectedDepartment' AND YEAR(created_at) = '$selectedYear'";
    $resultTotalResponses = $conn->query($sqlTotalResponses);

    if ($resultTotalResponses !== false && $resultTotalResponses->num_rows > 0) {
        $rowTotalResponses = $resultTotalResponses->fetch_assoc();
        $totalResponses = $rowTotalResponses['total_responses'];
    }

    // Calculate total sum from the sum row
    $totalSum = 0;
    for ($i = 0; $i < $maxOptions; $i++) {
        $sum = $totalTicks[$i] * ($i + 1);
        $totalSum += $sum;
    }

    // Calculate the total using the formula
    $totalFormula = ($totalQuestionCount > 0 && $totalResponses > 0) ? ($totalSum / ($totalQuestionCount * $totalResponses)) : 0;

    // Add the total row with the alumni count and remark
    echo "<tr>
            <td></td>
            <td>Total (Total Alumni = $totalResponses Remark = $totalQuestionCount)</td>
            <td colspan='" . ($maxOptions) . "' style='text-align: center;'><b>Total Percentage = " . number_format($totalFormula, 2) . "</b></td>
          </tr>";

    echo "</table>
    </form>";

} elseif ($selectedDepartment) {
    echo "No results found for the selected department.";
} else {
    echo "No results";
}

// Display notes below the table
echo "<div class='notes'>";

if ($resultNotes->num_rows > 0) {
    while ($rowNotes = $resultNotes->fetch_assoc()) {
        echo "<p>" . htmlspecialchars($rowNotes['note']) . "</p>";
    }
} else {
    echo "<p>No notes available.</p>";
}

// Determine the remark based on the total percentage
if ($totalFormula >= 4.5) {
    $remark = "Excellent";
} elseif ($totalFormula >= 3.5) {
    $remark = "Very Good";
} elseif ($totalFormula >= 2.5) {
    $remark = "Good";
} elseif ($totalFormula >= 1.5) {
    $remark = "Satisfactory";
} else {
    $remark = "Poor";
}

// Add additional paragraphs
echo "<p><b>Analysis Remark:</b> Received Percentage: " . number_format($totalFormula, 2) . " - hence overall response received from Alumni are $remark.</p>";
echo "<p><b>Analysis Summary:</b> Alumni felt that the curriculum provides necessary knowledge to students as well as laboratory enables students to apply the learnt theory knowledge and laboratory concepts improved students concept understanding. It also improves the personality, communication, leadership skills amongst students understanding on ethical and environmental issues and also focused on the recent advances in technology.</p>";

echo "</div>";

$conn->close();
?>

<div class="print-button">
    <button onclick="printReport()">Print Report</button>
</div>

</body>
</html>
