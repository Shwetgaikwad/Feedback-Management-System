<?php
require('top.inc.php');
$usertype = '';
$msg = '';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = get_safe_value($con, $_GET['id']);
    $res = mysqli_query($con, "SELECT * FROM usertype WHERE id='$id'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        $row = mysqli_fetch_assoc($res);
        $usertype = $row['usertype'];
    } else {
        header('location:categories.php');
        die();
    }
}

if (isset($_POST['submit'])) {
    $usertype = get_safe_value($con, $_POST['usertype']);
    $res = mysqli_query($con, "SELECT * FROM usertype WHERE usertype='$usertype'");
    $check = mysqli_num_rows($res);
    if ($check > 0) {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            $getData = mysqli_fetch_assoc($res);
            if ($id == $getData['id']) {
                // No action needed
            } else {
                $msg = "User Type Already Exists";
            }
        } else {
            $msg = "User Type Already Exists";
        }
    }

    if ($msg == '') {
        if (isset($_GET['id']) && $_GET['id'] != '') {
            mysqli_query($con, "UPDATE usertype SET usertype='$usertype' WHERE id='$id'");
        } else {
            mysqli_query($con, "INSERT INTO usertype(usertype, status) VALUES('$usertype', '1')");
        }
        echo "<script>
                alert('User Type Successfully Added!');
                window.location.href='categories.php';
              </script>";
        die();
    }
}
?>

<div class="content pb-0">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><strong>User Type Form</strong></div>
                    <form method="post">
                        <div class="card-body card-block">
                            <div class="form-group">
                                <label for="usertype" class="form-control-label">User Type</label>
                                <input type="text" name="usertype" placeholder="Enter User Type Name" class="form-control" required value="<?php echo $usertype ?>">
                            </div>
                            <button id="payment-button" name="submit" type="submit" class="btn btn-lg btn-info btn-block">
                                <span id="payment-button-amount">Submit</span>
                            </button>
                            <div class="field_error"><?php echo $msg ?></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require('footer.inc.php');
?>
