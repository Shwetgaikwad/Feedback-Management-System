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

function create_dynamic_table($con, $usertype, $feedtype, $questions) {
    $table_name = $usertype . '_' . $feedtype;

    // Check if the table already exists
    $check_table_sql = "SHOW TABLES LIKE '$table_name'";
    $check_result = mysqli_query($con, $check_table_sql);

    if (mysqli_num_rows($check_result) == 0) {
        // Create table with user-specific fields first
        $create_table_sql = "
            CREATE TABLE $table_name (
                id INT AUTO_INCREMENT PRIMARY KEY,
                usertype VARCHAR(255) NOT NULL,
                feedtype VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                name VARCHAR(255) DEFAULT NULL,
                department VARCHAR(255) DEFAULT NULL,
                graduation_year VARCHAR(255) DEFAULT NULL,
                designation VARCHAR(255) DEFAULT NULL,
                organization VARCHAR(255) DEFAULT NULL,
                email VARCHAR(255) DEFAULT NULL,
                parent_name VARCHAR(255) DEFAULT NULL,
                child_name VARCHAR(255) DEFAULT NULL,
                batch VARCHAR(255) DEFAULT NULL,
                roll_number VARCHAR(255) DEFAULT NULL,
                semester VARCHAR(255) DEFAULT NULL,
        ";

        // Adding dynamic question columns
        foreach ($questions as $question) {
            $create_table_sql .= "question_" . $question['id'] . " TEXT DEFAULT NULL, ";
        }

        $create_table_sql = rtrim($create_table_sql, ', ') . ")";
        if (!mysqli_query($con, $create_table_sql)) {
            die("Error creating table: " . mysqli_error($con));
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usertype = mysqli_real_escape_string($con, $_POST['usertype']);
    $feedtype_id = mysqli_real_escape_string($con, $_POST['feedtype_id']);
    $feedtype = mysqli_real_escape_string($con, $_POST['feedtype']);

    // Fetch questions for the given feedback type
    $questions = [];
    $questions_sql = "SELECT id FROM sameoption WHERE feedtype_id = '$feedtype_id'";
    $questions_result = mysqli_query($con, $questions_sql);

    if (mysqli_num_rows($questions_result) > 0) {
        while ($row = mysqli_fetch_assoc($questions_result)) {
            $questions[] = $row;
        }
    }

    // Create dynamic table
    create_dynamic_table($con, $usertype, $feedtype, $questions);

    $table_name = $usertype . '_' . $feedtype;

    // Prepare columns and values for the insert query
    $columns = "usertype, feedtype";
    $values = "'$usertype', '$feedtype'";

    // Insert user-specific data based on usertype
    switch ($usertype) {
        case 'alumni':
            $name = mysqli_real_escape_string($con, $_POST['name']);
            $department = mysqli_real_escape_string($con, $_POST['department']);
            $graduation_year = mysqli_real_escape_string($con, $_POST['graduation_year']);
            $designation = mysqli_real_escape_string($con, $_POST['designation']);
            $columns .= ", name, department, graduation_year, designation";
            $values .= ", '$name', '$department', '$graduation_year', '$designation'";
            break;
        case 'employer':
            $name = mysqli_real_escape_string($con, $_POST['name']);
			$department = mysqli_real_escape_string($con, $_POST['department']);
            $organization = mysqli_real_escape_string($con, $_POST['organization']);
            $designation = mysqli_real_escape_string($con, $_POST['designation']);
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $columns .= ", name,department,organization, designation, email";
            $values .= ", '$name','$department','$organization', '$designation', '$email'";
            break;
        case 'parent':
            $parent_name = mysqli_real_escape_string($con, $_POST['parent_name']);
            $child_name = mysqli_real_escape_string($con, $_POST['child_name']);
			$department = mysqli_real_escape_string($con, $_POST['department']);
            $batch = mysqli_real_escape_string($con, $_POST['batch']);
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $columns .= ", parent_name, child_name,department,batch, email";
            $values .= ", '$parent_name', '$child_name','$department', '$batch', '$email'";
            break;
        case 'student':
            $name = mysqli_real_escape_string($con, $_POST['name']);
            $roll_number = mysqli_real_escape_string($con, $_POST['roll_number']);
            $semester = mysqli_real_escape_string($con, $_POST['semester']);
            $department = mysqli_real_escape_string($con, $_POST['department']);
            $email = mysqli_real_escape_string($con, $_POST['email']);
            $columns .= ", name, roll_number, semester, department, email";
            $values .= ", '$name', '$roll_number', '$semester', '$department', '$email'";
            break;
    }

    // Add responses to columns and values
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'question') === 0) {
            $question_id = str_replace('question', '', $key);
            $response = mysqli_real_escape_string($con, $value);
            $columns .= ", question_$question_id";
            $values .= ", '$response'";
        }
    }

    // Insert responses into dynamic table
    $insert_sql = "INSERT INTO $table_name ($columns) VALUES ($values)";
    if (!mysqli_query($con, $insert_sql)) {
        die("Error inserting data: " . mysqli_error($con));
    } else {
        echo "Feedback submitted successfully!";
    }
}

mysqli_close($con);
?>
