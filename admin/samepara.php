<?php
require('top.inc.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usertype_id = get_safe_value($con, $_POST['usertype_id']);
    $feedtype_id = get_safe_value($con, $_POST['feedtype_id']);
    $questionCount = (int)$_POST['question-count'];
    $optionCount = (int)$_POST['option-count'];
    $success = true;

    for ($i = 1; $i <= $questionCount; $i++) {
        $question = get_safe_value($con, $_POST['question' . $i]);
        $options = array();

        for ($j = 1; $j <= $optionCount; $j++) {
            $options[] = $j; // Replace with your logic to capture options
        }

        // Serialize options
        $optionsSerialized = serialize($options);

        $stmt = $con->prepare("INSERT INTO sameoption (usertype_id, feedtype_id, question, options) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $usertype_id, $feedtype_id, $question, $optionsSerialized);

        if (!$stmt->execute()) {
            echo "Error: " . $stmt->error;
            $success = false;
            break;
        }
    }

    $stmt->close();

    if ($success) {
        echo "<script>alert('Data successfully submitted!'); window.location.href='sameparadisplay.php';</script>";
        die();
    }
}

if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);
    if ($type == 'status') {
        $operation = get_safe_value($con, $_GET['operation']);
        $id = get_safe_value($con, $_GET['id']);
        $status = $operation == 'active' ? '1' : '0';
        $update_status_sql = "UPDATE form SET status='$status' WHERE id='$id'";
        mysqli_query($con, $update_status_sql);
    }

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);
        $delete_sql = "DELETE FROM form WHERE id='$id'";
        mysqli_query($con, $delete_sql);
    }
}
?>

<style>
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; }
    input[type="text"], input[type="number"], select, textarea {
        width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid black;
    }
    button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
    button:hover { background-color: #45a049; }
    #question-container { margin-top: 20px; }
    #question-container .form-group { display: flex; align-items: center; }
    #question-container label { margin: 0 10px 0 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    table, th, td { border: 1px solid black; }
    th, td { padding: 8px; text-align: left; }
    .btn { margin-top: 10px; }
    .preview-modal {
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4);
    }
    .preview-modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }
    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none; cursor: pointer;
    }
</style>

<div class="content pb-0">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><strong>Add Question Form</strong></div>
                    <form method="post" enctype="multipart/form-data" id="question-form">
                        <div class="card-body card-block">
                            <div class="form-group">
                                <label for="usertype" class="form-control-label">User Type</label>
                                <select class="form-control" name="usertype_id" id="usertype_id" onchange="get_sub_cat('')" required>
                                    <option>Select User Type</option>
                                    <?php
                                    $res = mysqli_query($con, "select id, usertype from usertype order by usertype asc");
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo "<option value=" . $row['id'] . ">" . $row['usertype'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="feedtype_id" class="form-control-label">Feedback Type</label>
                                <select class="form-control" name="feedtype_id" id="feedtype_id">
                                    <option>Select Feedback Type</option>
                                    <!-- This should be populated dynamically based on user type selection -->
                                </select>
                            </div>
                            <div id="question-count-group" class="form-group">
                                <label for="question-count">How many questions do you want to add?</label>
                                <input type="number" id="question-count" name="question-count" min="1" value="1">
                                <button type="button" id="generate-questions">Generate Questions</button>
                            </div>
                            <div id="question-container"></div>
                            <div id="option-count-group" class="form-group">
                                <label for="option-count">How many parameters do you want to add for each question?</label>
                                <input type="number" id="option-count" name="option-count" min="1" value="1">
                            </div>

                            <button id="submit-btn" name="submit" type="submit" class="btn btn-lg btn-info">
                                <span>Submit</span>
                            </button>
                            <button id="preview-btn" type="button" class="btn btn-lg btn-warning">
                                <span>Preview</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="preview-modal" class="preview-modal">
    <div class="preview-modal-content">
        <span class="close">&times;</span>
        <h2>Form Preview</h2>
        <div id="preview-content"></div>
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

    document.getElementById('generate-questions').addEventListener('click', function() {
        var questionCount = parseInt(document.getElementById('question-count').value);
        var questionContainer = document.getElementById('question-container');
        var existingQuestions = questionContainer.getElementsByClassName('form-group').length;

        for (var i = existingQuestions + 1; i <= existingQuestions + questionCount; i++) {
            var questionHtml = '<div class="form-group">' +
                '<label for="question' + i + '">Question ' + i + ':</label>' +
                '<input type="text" id="question' + i + '" name="question' + i + '">' +
                '</div>';
            questionContainer.innerHTML += questionHtml;
        }
    });

    document.getElementById('preview-btn').addEventListener('click', function() {
        var usertype = document.querySelector('#usertype_id option:checked').textContent;
        var feedbackType = document.querySelector('#feedtype_id option:checked').textContent;
        var questionCount = document.getElementById('question-count').value;
        var optionCount = document.getElementById('option-count').value;

        var previewContent = `
            <p><strong>User Type:</strong> ${usertype}</p>
            <p><strong>Feedback Type:</strong> ${feedbackType}</p>
            <p><strong>Number of Questions:</strong> ${questionCount}</p>
            <p><strong>Parameters per Question:</strong> ${optionCount}</p>
        `;

        for (var i = 1; i <= questionCount; i++) {
            var question = document.getElementById('question' + i).value;
            previewContent += `<p><strong>Question ${i}:</strong> ${question}</p>`;
        }

        document.getElementById('preview-content').innerHTML = previewContent;
        document.getElementById('preview-modal').style.display = "block";
    });

    document.querySelector('.close').addEventListener('click', function() {
        document.getElementById('preview-modal').style.display = "none";
    });

    window.addEventListener('click', function(event) {
        if (event.target == document.getElementById('preview-modal')) {
            document.getElementById('preview-modal').style.display = "none";
        }
    });
</script>

<?php
require('footer.inc.php');
?>
<script>
<?php
if (isset($_GET['id'])) {
?>
get_sub_cat('<?php echo $feedtype?>');
<?php } ?>
</script>
