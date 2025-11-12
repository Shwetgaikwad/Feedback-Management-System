<?php
require('connection.inc.php');
require('functions.inc.php');

if (!isset($_SESSION['ADMIN_LOGIN']) || $_SESSION['ADMIN_LOGIN'] == '') {
    header('location:login.php');
    die();
}

$usertype_id = get_safe_value($con, $_POST['usertype_id']);
$sub_cat_id = get_safe_value($con, $_POST['sub_cat_id']);

$query = "SELECT * FROM feedtype WHERE usertype_id = '$usertype_id'";
$res = mysqli_query($con, $query);

if (mysqli_num_rows($res) > 0) {
    $html = '<option value="">Select Feedback Type</option>';
    while ($row = mysqli_fetch_assoc($res)) {
        $selected = ($sub_cat_id == $row['id']) ? 'selected' : '';
        $html .= "<option value='" . $row['id'] . "' $selected>" . $row['feedtype'] . "</option>";
    }
    echo $html;
} else {
    echo "<option value=''>No Feedback Type Found</option>";
}
?>
