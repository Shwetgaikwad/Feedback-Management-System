<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'ecom';

$con = mysqli_connect($host, $user, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['feedtype_id'])) {
    $feedtype_id = mysqli_real_escape_string($con, $_GET['feedtype_id']);
    
    // Fetch the feedback type
    $sql = "SELECT feedtype FROM feedtype WHERE id = '$feedtype_id'";
    $result = mysqli_query($con, $sql);
    $feedtype = '';
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $feedtype = $row['feedtype'];
    }

    // Generate table name dynamically
    $tableName = 'feedback_' . strtolower(str_replace(' ', '_', $feedtype));
    
    // Check if the table exists
    $checkTable = "SHOW TABLES LIKE '$tableName'";
    $tableExists = mysqli_query($con, $checkTable);
    
    if (mysqli_num_rows($tableExists) == 0) {
        // Table does not exist, create the table
        $createTable = "CREATE TABLE $tableName (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            usertype VARCHAR(255),
            user_id INT(11), ";

        // Fetch questions for this feedback type
        $questionSql = "SELECT * FROM sameoption WHERE feedtype_id = '$feedtype_id'";
        $questionResult = mysqli_query($con, $questionSql);
        $columns = [];
        if (mysqli_num_rows($questionResult) > 0) {
            while ($questionRow = mysqli_fetch_assoc($questionResult)) {
                $questionId = $questionRow['id'];
                $questionText = strtolower(str_replace(' ', '_', $questionRow['question']));
                $columns[] = "question_$questionId VARCHAR(255)";
            }
        }
        $createTable .= implode(", ", $columns) . ")";
        
        mysqli_query($con, $createTable);
    }
}


$questions = [];
$maxOptions = 0;

$feedtype = '';
if (isset($_GET['feedtype_id'])) {
    $feedtype_id = mysqli_real_escape_string($con, $_GET['feedtype_id']);
    $sql = "SELECT * FROM sameoption WHERE feedtype_id = '$feedtype_id'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['options'] = unserialize($row['options']);
            $questions[] = $row;
            $maxOptions = max($maxOptions, count($row['options']));
        }
    }

    $sql = "SELECT feedtype FROM feedtype WHERE id = '$feedtype_id'";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $feedtype = $row['feedtype'];
    }
}

$usertype = '';
if (isset($_GET['usertype'])) {
    $usertype = strtolower(mysqli_real_escape_string($con, $_GET['usertype']));
}

// Fetch departments
$departments = [];
$sql = "SELECT * FROM studentdepartment";
$result = mysqli_query($con, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $departments[] = $row['name'];
    }
}

// Retrieve notes
$notes = [];
$notes_sql = "SELECT n.id, u.usertype, f.feedtype, n.note 
              FROM notes n
              INNER JOIN usertype u ON n.usertype_id = u.id
              INNER JOIN feedtype f ON n.feedtype_id = f.id
              WHERE n.feedtype_id = '$feedtype_id'";
$notes_res = mysqli_query($con, $notes_sql);
if (mysqli_num_rows($notes_res) > 0) {
    while ($note_row = mysqli_fetch_assoc($notes_res)) {
        $notes[] = $note_row;
    }
}

mysqli_close($con);
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Feedback Form</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f9f9f9;
            color: #333;
        }
        .container {
            width: 80%;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #000;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        #topHeader {
            text-align: center;
            margin: 20px;
            font-size: 24px;
            font-weight: bold;
            color: #fff;
            background-color: #A62C2B;
            padding: 10px;
            border-radius: 5px;
        }
        .tag {
            font-size: 18px;
            color: #fff;
        }
        .SubHead {
            font-size: 30px;
            font-weight: bold;
            color: #000;
            text-align: center;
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
        input[type="text"],
        input[type="email"] {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
            margin-bottom: 10px;
        }
        select {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
            margin-bottom: 10px;
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            color: #000;
            background-color: #bbbbbb;
            border: 1px solid #000;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #808080;
            color: #000;
        }
        .buttons {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    <div id="topHeader">
        <?php if ($usertype && $feedtype): ?>
            <?php echo htmlspecialchars(ucfirst($usertype)); ?> <?php echo htmlspecialchars($feedtype); ?> Feedback
        <?php else: ?>
            Feedback Form
        <?php endif; ?>
    </div>
 
    <div class="container">
        <form method="POST" action="submit_feedback.php">
    <input type="hidden" name="usertype" value="<?php echo htmlspecialchars($usertype); ?>">
    <input type="hidden" name="feedtype_id" value="<?php echo htmlspecialchars($feedtype_id); ?>">
    <input type="hidden" name="feedtype" value="<?php echo htmlspecialchars($feedtype); ?>"> <!-- Add this line -->
    
            <!-- Dynamic fields for different usertypes -->
            <?php if ($usertype == 'alumni'): ?>
                <label>Name:</label> <input type="text" name="name"><br>
                <label>Select Department: 
                    <select name="department">
                        <option value="">Department Name</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department); ?>"><?php echo htmlspecialchars($department); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label><br>
                <label>Year of Graduation: <input type="text" name="graduation_year"></label><br>
                <label>Designation: <input type="text" name="designation"></label><br>
            <?php elseif ($usertype == 'employer'): ?>
                <label>Name:</label> <input type="text" name="name"><br>
				<label>Select Student Department: 
                    <select name="department">
                        <option value="">Department Name</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department); ?>"><?php echo htmlspecialchars($department); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label><br>
                <label>Organization: <input type="text" name="organization"></label><br>
                <label>Designation: <input type="text" name="designation"></label><br>
                <label>Email: <input type="email" name="email"></label><br>
            <?php elseif ($usertype == 'parent'): ?>
                <label>Parent Name: <input type="text" name="parent_name"></label><br>
                <label>Parent of: <input type="text" name="child_name"></label><br>
				<label>Select Department: 
                    <select name="department">
                        <option value="">Department Name</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department); ?>"><?php echo htmlspecialchars($department); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label><br>
                <label>Batch: <input type="text" name="batch"></label><br>
                <label>Email: <input type="email" name="email"></label><br>
            <?php elseif ($usertype == 'student'): ?>
                <label>Name: <input type="text" name="name"></label><br>
                <label>Roll Number: <input type="text" name="roll_number"></label><br>
                <label>Semester: <input type="text" name="semester"></label><br>
                <label>Select Department: 
                    <select name="department">
                        <option value="">Department Name</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department); ?>"><?php echo htmlspecialchars($department); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label><br>
                <label>Email: <input type="email" name="email"></label><br>
            <?php endif; ?>
<h1><center>Feedback Form</center></h1>
               <?php if (!empty($notes)): ?>
        <div class="notes-section">
            <?php foreach ($notes as $note): ?>
                <div class="note">
                    <div class="note-header"><b>Note:</b>&nbsp<?php echo htmlspecialchars($note['note']); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<br><br>
            <table>
                <thead>
                    <tr>
                        <th class="right-align">Sr.No</th>
                        <th class="right-align">Questions</th>
                        <?php for ($i = 0; $i < $maxOptions; $i++): ?>
                            <th class="right-align"> <?php echo $i + 1; ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($questions as $index => $question): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td class="right-align"><?php echo htmlspecialchars($question['question']); ?></td>
                            <?php foreach ($question['options'] as $option): ?>
                                <td>
                                    <input type="radio" name="question<?php echo $question['id']; ?>" value="<?php echo htmlspecialchars($option); ?>">
                                    
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
<br><br>
            <div class="buttons">
 <button type="reset">Reset</button>
                <button type="submit">Submit</button>
               
            </div>
        </form>
    </div>
</body>
</html>
