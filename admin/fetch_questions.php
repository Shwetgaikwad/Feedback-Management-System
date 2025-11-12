<?php
require('top.inc.php'); // Include your database connection
if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);
    $id = get_safe_value($con, $_GET['id']);
    
    if ($type == 'status') {
        $operation = get_safe_value($con, $_GET['operation']);
        $status = $operation == 'active' ? '1' : '0';
        $update_status_sql = "UPDATE sameoption SET status='$status' WHERE id='$id'";
        mysqli_query($con, $update_status_sql);
    }

    if ($type == 'delete') {
        $delete_sql = "DELETE FROM sameoption WHERE id='$id'";
        mysqli_query($con, $delete_sql);
    }
}
if (isset($_POST['usertype_id']) && isset($_POST['feedtype_id'])) {
    $usertype_id = get_safe_value($con, $_POST['usertype_id']);
    $feedtype_id = get_safe_value($con, $_POST['feedtype_id']);

    $sql = "SELECT id, usertype_id, feedtype_id, question, options FROM sameoption WHERE usertype_id='$usertype_id' AND feedtype_id='$feedtype_id'";
    $res = mysqli_query($con, $sql);

    if (mysqli_num_rows($res) > 0) {
        // First, determine the maximum number of options
        $max_options = 0;
        $questions = [];
        
        while ($row = mysqli_fetch_assoc($res)) {
            $questions[] = $row;
            $options = unserialize($row['options']);
            if (count($options) > $max_options) {
                $max_options = count($options);
            }
        }

        // Generate the table header

		echo '<table>';
        echo '<tr><th>Sr. No.</th><th>Question</th>';
        for ($i = 1; $i <= $max_options; $i++) {
            echo '<th> ' . $i . '</th>';
        }
        echo '<th>Actions</th>';
        echo '</tr>';

        // Generate the table rows
        $serial_no = 1;
        foreach ($questions as $index => $question) {
            echo '<tr>';
            echo '<td>' . $serial_no . '</td>';
            echo '<td>' . htmlspecialchars($question['question']) . '</td>';
            $options = unserialize($question['options']);
            for ($i = 1; $i <= $max_options; $i++) {
                echo '<td>';
                if (isset($options[$i-1])) {
                    echo '<label><input type="radio" name="max_options_' . $index . '_question_' . htmlspecialchars($question['question']) . '" value="' . htmlspecialchars($options[$i-1]) . '"></label>';
                }
                echo '</td>';
            }
            echo "<td>";
            echo "<span class='badge badge-edit'><a href='edit_question.php?id=" . $question['id'] . "' style='color: blue;'>Edit</a></span>&nbsp;";
            echo "<span class='badge badge-delete'><a href='?type=delete&id=" . $question['id'] . "' style='color: red;'>Delete</a></span>";
            echo "</td>";
            echo '</tr>';
            $serial_no++;
        }
        echo '</table>';
    } else {
        echo 'No data found';
    }
}
?>
