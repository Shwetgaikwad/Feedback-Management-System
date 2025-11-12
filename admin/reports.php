<?php
require('top.inc.php');

if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);
    $id = get_safe_value($con, $_GET['id']);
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
?>

<style>
    .form-group { margin-bottom: 15px; }
    label { display: block; margin-bottom: 5px; }
    input[type="text"], input[type="number"], select, textarea {
        width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid black;
    }
    button { padding: 10px 20px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
    button:hover { background-color: #45a049; }
    #question-container { margin-top: 0px; }
    #question-container .form-group { display: flex; align-items: center; }
    #question-container label { margin: 0 0px 0 0; }
    table { width: 10%; border-collapse: collapse; margin:0px;}
    table, th, td { border: 1px solid black; }
    th, td { padding: 8px; text-align: left; }
    .btn { margin-top: 10px; }
</style>

<div class="content pb-0">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><strong>View Feedback Form</strong></div>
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
                                <select class="form-control" name="feedtype_id" id="feedtype_id" onchange="fetch_data()">
                                    <option>Select Feedback Type</option>
                                    <!-- This should be populated dynamically based on user type selection -->
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Department: 
                    <select name="department">
                        <option value="">Select Department Name</option>
                        <?php foreach ($departments as $department): ?>
                            <option value="<?php echo htmlspecialchars($department); ?>"><?php echo htmlspecialchars($department); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label><br>
                            </div>
                        
                        </div>
                    </form>

                    <div id="data-table"></div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function get_sub_cat(sub_cat_id) {
        var usertype_id = jQuery('#usertype_id').val();
        jQuery.ajax({
            url: 'get_sub_cat.php',
            type: 'post',
            data: 'usertype_id=' + usertype_id + '&sub_cat_id=' + sub_cat_id,
            success: function(result) {
                jQuery('#feedtype_id').html(result);
            }
        });
    }
function fetch_data() {
        var usertype_id = jQuery('#usertype_id').val();
        var feedtype_id = jQuery('#feedtype_id').val();
        if (usertype_id != '' && feedtype_id != '') {
            jQuery.ajax({
                url: 'fetch_reports.php',
                type: 'post',
                data: {
                    usertype_id: usertype_id,
                    feedtype_id: feedtype_id
                },
                success: function(result) {
                    jQuery('#data-table').html(result);
                }
            });
        }
    }

    // Fetch data when feedback type is changed
    jQuery('#feedtype_id').change(function() {
        fetch_data();
    });
</script>

<?php
require('footer.inc.php');
?>