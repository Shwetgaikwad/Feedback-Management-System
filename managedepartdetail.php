<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ecom';

// Establish a database connection
$con = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $department = isset($_POST['department']) ? $_POST['department'] : '';
    $divisionCount = isset($_POST['divisionCount']) ? intval($_POST['divisionCount']) : 0;
    $semesterCount = isset($_POST['semesterCount']) ? intval($_POST['semesterCount']) : 0;

    // Insert divisions and semesters
    if (!empty($_POST['divisionFields'])) {
        foreach ($_POST['divisionFields'] as $division) {
            if (!empty($_POST['semesterFields'])) {
                foreach ($_POST['semesterFields'] as $index => $semesterName) {
                    $subjectCount = isset($_POST["semester" . ($index + 1) . "SubjectCount"]) ? intval($_POST["semester" . ($index + 1) . "SubjectCount"]) : 0;
                    if (isset($_POST["semester" . ($index + 1) . "Subjects"])) {
                        $subjects = $_POST["semester" . ($index + 1) . "Subjects"];
                    } else {
                        $subjects = [];
                    }

                    foreach ($subjects as $subjectName) {
                        // Insert data into the table
                        $query = "INSERT INTO stud_acaddetails (department, division, semester, subject) 
                                  VALUES ('$department', '$division', '$semesterName', '$subjectName')";
                        if (mysqli_query($con, $query)) {
                            echo "New record added successfully.<br>";
                        } else {
                            echo "Error: " . $query . "<br>" . mysqli_error($con);
                        }
                    }
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Student Academics</title>
    <style>
        body {
            font-family: Times New Roman;
        }
        .form-container {
            width: 50%;
            margin: auto;
            border: 1px solid black;
            padding: 20px;
            box-shadow: 2px 2px 12px #aaa;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        .semester-group {
            margin-bottom: 15px;
            border: 1px solid #ccc;
            padding: 10px;
            background: #f9f9f9;
        }
    </style>
    <script>
        function generateInputFields(fieldId, count, labelPrefix = '') {
    const container = document.getElementById(fieldId);
    container.innerHTML = '';
    for (let i = 0; i < count; i++) {
        const div = document.createElement('div');
        div.classList.add('form-group');
        
        const label = document.createElement('label');
        label.innerText = `${labelPrefix} ${i + 1}`;
        div.appendChild(label);
        
        const input = document.createElement('input');
        input.type = 'text';
        input.name = fieldId + '[]';
        input.placeholder = `Enter ${labelPrefix} ${i + 1}`;
        div.appendChild(input);
        
        container.appendChild(div);
    }
}

function onDivisionCountChange() {
    const divisionCount = document.getElementById('divisionCount').value;
    generateInputFields('divisionFields', divisionCount, 'Division');
}

function onSemesterCountChange() {
    const semesterCount = document.getElementById('semesterCount').value;
    const container = document.getElementById('semesterFields');
    container.innerHTML = '';
    for (let i = 0; i < semesterCount; i++) {
        const div = document.createElement('div');
        div.classList.add('semester-group');

        const label = document.createElement('label');
        label.innerText = `Semester ${i + 1}`;
        div.appendChild(label);

        const subjectCountInput = document.createElement('input');
        subjectCountInput.type = 'number';
        subjectCountInput.name = `semester${i + 1}SubjectCount`;
        subjectCountInput.placeholder = 'Enter number of subjects';
        subjectCountInput.onchange = function() {
            generateInputFields(`semester${i + 1}Subjects`, subjectCountInput.value, 'Subject');
        };
        div.appendChild(subjectCountInput);

        const subjectFieldsContainer = document.createElement('div');
        subjectFieldsContainer.id = `semester${i + 1}Subjects`;
        div.appendChild(subjectFieldsContainer);

        container.appendChild(div);
    }
}

    </script>
</head>
<body>
    <div class="form-container">
        <h2>Manage Student Academics</h2>
        <form action="" method="POST">
            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <?php
                    // Fetch department names from the studentdepartment table
                    $sql = "SELECT name FROM studentdepartment";
                    $result = $con->query($sql);
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<option value='" . $row['name'] . "'>" . $row['name'] . "</option>";
                        }
                    } else {
                        echo "<option value=''>No departments available</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="divisionCount">Number of Divisions</label>
                <input type="number" id="divisionCount" name="divisionCount" min="1" max="10" onchange="onDivisionCountChange()" required>
                <div id="divisionFields"></div>
            </div>
            <div class="form-group">
                <label for="semesterCount">Number of Semesters</label>
                <input type="number" id="semesterCount" name="semesterCount" min="1" max="10" onchange="onSemesterCountChange()" required>
                <div id="semesterFields"></div>
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
