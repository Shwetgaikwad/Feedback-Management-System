<?php
require('top.inc.php');

// Initialize variables
$error_msg = '';
$success_msg = '';

// Handle form submission to update note
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_note') {
    // Sanitize input
    $note_id = mysqli_real_escape_string($con, $_POST['note_id']);
    $note = mysqli_real_escape_string($con, $_POST['note']);
    
    // Check if note is empty
    if (empty($note)) {
        $error_msg = "Note cannot be empty!";
    } else {
        // Update note in the database
        $update_sql = "UPDATE notes SET note='$note' WHERE id='$note_id'";
        if (mysqli_query($con, $update_sql)) {
            $success_msg = "Note updated successfully!";
            // Redirect to notes.php after successful update
            echo "<script>
                    alert('Note updated successfully!');
                    window.location.href = 'note.php';
                  </script>";
        } else {
            $error_msg = "Error: " . mysqli_error($con);
        }
    }
}

// Retrieve note details for editing
if (isset($_GET['note_id'])) {
    $note_id = mysqli_real_escape_string($con, $_GET['note_id']);
    $note_sql = "SELECT * FROM notes WHERE id='$note_id'";
    $note_res = mysqli_query($con, $note_sql);
    $note_data = mysqli_fetch_assoc($note_res);
    
    if (!$note_data) {
        $error_msg = "Note not found!";
    }
} else {
    $error_msg = "Invalid request!";
}
?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Note</title>
    <style>
        /* Your existing CSS styles */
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
        .form-control-static {
            display: block;
            padding: 0.5rem;
            margin-bottom: 0;
            font-size: 1rem;
            font-weight: 400;
            color: #495057;
            background-color: #e9ecef;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="content pb-0">
        <div class="animated fadeIn">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header"><strong>Edit Note</strong></div>
                        <form method="post" id="edit-form">
                            <input type="hidden" name="action" value="update_note">
                            <input type="hidden" name="note_id" value="<?php echo $note_id; ?>">
                            <div class="card-body card-block">
                                <?php if (!empty($error_msg)): ?>
                                    <div class="alert alert-danger">
                                        <?php echo $error_msg; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($success_msg)): ?>
                                    <div class="alert alert-success">
                                        <?php echo $success_msg; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="form-group">
                                    <label for="usertype_id" class="form-control-label">User Type</label>
                                    <p class="form-control-static">
                                        <?php
                                        $usertype_id = $note_data['usertype_id'];
                                        $usertype_res = mysqli_query($con, "SELECT usertype FROM usertype WHERE id='$usertype_id'");
                                        $usertype_row = mysqli_fetch_assoc($usertype_res);
                                        echo $usertype_row['usertype'];
                                        ?>
                                    </p>
                                </div>

                                <div class="form-group">
                                    <label for="feedtype_id" class="form-control-label">Feedback Type</label>
                                    <p class="form-control-static">
                                        <?php
                                        $feedtype_id = $note_data['feedtype_id'];
                                        $feedtype_res = mysqli_query($con, "SELECT feedtype FROM feedtype WHERE id='$feedtype_id'");
                                        $feedtype_row = mysqli_fetch_assoc($feedtype_res);
                                        echo $feedtype_row['feedtype'];
                                        ?>
                                    </p>
                                </div>

                                <div class="form-group">
                                    <label for="note" class="form-control-label">Note</label>
                                    <textarea class="form-control" name="note" id="note" rows="4" cols="50"><?php echo htmlspecialchars($note_data['note']); ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // AJAX function to populate feedback types based on user type selection
    document.getElementById('usertype_id').addEventListener('change', function() {
        var usertype_id = this.value;
        fetch('get_sub_cat.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: new URLSearchParams({ 'usertype_id': usertype_id })
        })
        .then(response => response.text())
        .then(result => document.getElementById('feedtype_id').innerHTML = result);
    });

    // Trigger change event to pre-select the appropriate feedback types
    document.addEventListener('DOMContentLoaded', function() {
        var usertype_id = document.getElementById('usertype_id').value;
        if (usertype_id) {
            document.getElementById('usertype_id').dispatchEvent(new Event('change'));
        }
    });
    </script>
</body>
</html>

<?php
require('footer.inc.php');
?>