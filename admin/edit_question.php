<?php
require('top.inc.php');

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $query = "SELECT * FROM sameoption WHERE id='$id'";
    $result = mysqli_query($con, $query);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $question = $row['question'];
        $options = unserialize($row['options']);
    } else {
        header('location: sameparadisplay.php');
        die();
    }
}

if (isset($_POST['submit'])) {
    $question = get_safe_value($con, $_POST['question']);
    $options = serialize($_POST['options']);
    $update_sql = "UPDATE sameoption SET question='$question', options='$options' WHERE id='$id'";
    mysqli_query($con, $update_sql);
    header('location: sameparadisplay.php');
    die();
}
?>
<div class="content pb-0">
    <div class="orders">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="box-title">Edit Question & Options</h4>
                    </div>
                    <div class="card-body--">
                        <form method="post">
                            <div class="form-group">
                                <label for="question">Question</label>
                                <input type="text" class="form-control" id="question" name="question" value="<?php echo $question; ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="options">Options</label>
                                <?php
                                foreach ($options as $index => $option) {
                                    echo "<input type='text' class='form-control' name='options[]' value='$option' required>";
                                }
                                ?>
                                <button type="button" class="btn btn-primary" onclick="addOption()">Add Option</button>
                            </div>
                            <button type="submit" name="submit" class="btn btn-success">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function addOption() {
    var div = document.createElement('div');
    div.innerHTML = "<input type='text' class='form-control' name='options[]' required>";
    document.querySelector('.form-group').appendChild(div);
}
</script>
<?php
require('footer.inc.php');
?>
