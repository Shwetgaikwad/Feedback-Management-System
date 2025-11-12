<?php
require('top.inc.php');

// Initialize variables
$error_msg = '';
$success_msg = '';
$notes_res = null;

// Handle form submission to add note
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'add_note') {
        // Sanitize input
        $usertype_id = mysqli_real_escape_string($con, $_POST['usertype_id']);
        $feedtype_id = mysqli_real_escape_string($con, $_POST['feedtype_id']);
        $note = mysqli_real_escape_string($con, $_POST['note']);
        
        // Check if any input is empty
        if (empty($usertype_id) || empty($feedtype_id) || empty($note)) {
            $error_msg = "All fields are required!";
        } else {
            // Insert note into the database
            $insert_sql = "INSERT INTO notes (usertype_id, feedtype_id, note) VALUES ('$usertype_id', '$feedtype_id', '$note')";
            if (mysqli_query($con, $insert_sql)) {
                $success_msg = "Note added successfully!";
            } else {
                $error_msg = "Error: " . mysqli_error($con);
            }
        }
    }

    // Handle edit note request
    if (isset($_POST['action']) && $_POST['action'] == 'edit_note') {
        $note_id = mysqli_real_escape_string($con, $_POST['note_id']);
        $usertype_id = mysqli_real_escape_string($con, $_POST['usertype_id']);
        $feedtype_id = mysqli_real_escape_string($con, $_POST['feedtype_id']);
        $note = mysqli_real_escape_string($con, $_POST['note']);
        
        if (empty($usertype_id) || empty($feedtype_id) || empty($note)) {
            $error_msg = "All fields are required!";
        } else {
            $update_sql = "UPDATE notes SET usertype_id='$usertype_id', feedtype_id='$feedtype_id', note='$note' WHERE id='$note_id'";
            if (mysqli_query($con, $update_sql)) {
                $success_msg = "Note updated successfully!";
            } else {
                $error_msg = "Error: " . mysqli_error($con);
            }
        }
    }

    // Handle delete note request
    if (isset($_POST['action']) && $_POST['action'] == 'delete_note') {
        $note_id = mysqli_real_escape_string($con, $_POST['note_id']);
        
        $delete_sql = "DELETE FROM notes WHERE id='$note_id'";
        if (mysqli_query($con, $delete_sql)) {
            $success_msg = "Note deleted successfully!";
        } else {
            $error_msg = "Error: " . mysqli_error($con);
        }
    }
}

// Retrieve notes from the database
$notes_sql = "SELECT n.id, u.usertype, f.feedtype, n.note 
              FROM notes n
              INNER JOIN usertype u ON n.usertype_id = u.id
              INNER JOIN feedtype f ON n.feedtype_id = f.id";
$notes_res = mysqli_query($con, $notes_sql);
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Note Management</title>
    <style>
        /* Your existing CSS styles */
        /* Adjust as needed */
        .btn-view { margin-top: 3px; }
        .alert {
            margin-bottom: 15px;
            padding: 15px;
            border: 1px solid transparent;
            border-radius: 4px;
        }
        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }
        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
        }
    </style>
</head>
<body>
    <div class="content pb-0">
        <div class="animated fadeIn">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header"><strong>Add Note On Feedback Form</strong></div>
                        <form method="post" enctype="multipart/form-data" id="question-form">
                            <input type="hidden" name="action" value="add_note">
                            <div class="card-body card-block">
                                <!-- Your existing form fields -->
                                <div class="form-group">
                                    <label for="usertype_id" class="form-control-label">User Type</label>
                                    <select class="form-control" name="usertype_id" id="usertype_id" onchange="get_sub_cat('')" required>
                                        <option value="">Select User Type</option>
                                        <?php
                                        $res = mysqli_query($con, "SELECT id, usertype FROM usertype ORDER BY usertype ASC");
                                        while ($row = mysqli_fetch_assoc($res)) {
                                            echo "<option value=\"" . $row['id'] . "\">" . $row['usertype'] . "</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="feedtype_id" class="form-control-label">Feedback Type</label>
                                    <select class="form-control" name="feedtype_id" id="feedtype_id">
                                        <option value="">Select Feedback Type</option>
                                        <!-- This should be populated dynamically based on user type selection -->
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="note" class="form-control-label">Note</label>
                                    <textarea class="form-control" name="note" id="note" rows="4" cols="50"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>

                        <?php if (!empty($success_msg)): ?>
                            <div class="alert alert-success">
                                <?php echo $success_msg; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error_msg)): ?>
                            <div class="alert alert-danger">
                                <?php echo $error_msg; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($notes_res && mysqli_num_rows($notes_res) > 0): ?>
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>User Type</th>
                                            <th>Feedback Type</th>
                                            <th>Note</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($notes_res)): ?>
                                        <tr>
                                            <td><?php echo $row['usertype']; ?></td>
                                            <td><?php echo $row['feedtype']; ?></td>
                                            <td><?php echo $row['note']; ?></td>
                                            <td>
                                                <form method="post" style="display:inline;">
                                                    <a href="manage_notes.php?note_id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                                                </form>
                                                <form method="post" style="display:inline;">
                                                    <input type="hidden" name="action" value="delete_note">
                                                    <input type="hidden" name="note_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function get_sub_cat(sub_cat_id) {
        var usertype_id = jQuery('#usertype_id').val();
        console.log('Selected usertype_id:', usertype_id); // Debugging line
        jQuery.ajax({
            url: 'get_sub_cat.php',
            type: 'post',
            data: 'usertype_id=' + usertype_id + '&sub_cat_id=' + sub_cat_id,
            success: function(result) {
                console.log('Sub categories:', result); // Debugging line
                jQuery('#feedtype_id').html(result);
            }
        });
    }
    </script>
</body>
</html>

<?php
require('footer.inc.php');
?>