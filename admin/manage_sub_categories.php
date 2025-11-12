<?php
ob_start(); // Start output buffering
require('top.inc.php');

$feedtype = '';
$usertype_id = '';
$start_date = '';
$end_date = '';

if(isset($_GET['id']) && $_GET['id']!=''){
    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "SELECT * FROM feedtype WHERE id='$id'");
    $row = mysqli_fetch_assoc($res);
    $feedtype = $row['feedtype'];
    $usertype_id = $row['usertype_id'];
    $start_date = $row['start_date'];
    $end_date = $row['end_date'];
}

if(isset($_POST['submit'])){
    $feedtype = get_safe_value($con, $_POST['feedtype']);
    $usertype_id = get_safe_value($con, $_POST['usertype_id']);
    $start_date = get_safe_value($con, $_POST['start_date']);
    $end_date = get_safe_value($con, $_POST['end_date']);

    if(isset($_GET['id']) && $_GET['id']!=''){
        $id = get_safe_value($con, $_GET['id']);
        $sql = "UPDATE feedtype SET feedtype='$feedtype', usertype_id='$usertype_id', start_date='$start_date', end_date='$end_date' WHERE id='$id'";
    } else {
        $sql = "INSERT INTO feedtype(feedtype, usertype_id, start_date, end_date) VALUES('$feedtype', '$usertype_id', '$start_date', '$end_date')";
    }

    mysqli_query($con, $sql);
    header('location:sub_categories.php');
    ob_end_flush(); // Flush output buffer
    die();
}
?>

<div class="content pb-0">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="box-title">Manage Feedback Types</h4>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="form-group">
                                <label for="usertype" class="form-control-label">User Type</label>
                                <select name="usertype_id" required class="form-control">
                                    <option value="">Select User Type</option>
                                    <?php
                                    $res = mysqli_query($con, "SELECT id, usertype FROM usertype");
                                    while($row = mysqli_fetch_assoc($res)){
                                        if($row['id'] == $usertype_id){
                                            echo "<option value=".$row['id']." selected>".$row['usertype']."</option>";
                                        } else {
                                            echo "<option value=".$row['id'].">".$row['usertype']."</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="feedtype" class="form-control-label">Feedback Type</label>
                                <input type="text" name="feedtype" required value="<?php echo $feedtype ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="start_date" class="form-control-label">Start Date</label>
                                <input type="date" name="start_date" value="<?php echo $start_date ?>" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="end_date" class="form-control-label">End Date</label>
                                <input type="date" name="end_date" value="<?php echo $end_date ?>" class="form-control">
                            </div>
                            <button type="submit" name="submit" class="btn btn-lg btn-info btn-block">
                                <span id="payment-button-amount">Submit</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require('footer.inc.php');
?>
