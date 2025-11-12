<?php
require('top.inc.php');

if (isset($_GET['type']) && $_GET['type'] != '') {
    $type = get_safe_value($con, $_GET['type']);
    if ($type == 'status') {
        $operation = get_safe_value($con, $_GET['operation']);
        $id = get_safe_value($con, $_GET['id']);
        $status = ($operation == 'active') ? '1' : '0';
        $update_status_sql = "UPDATE form SET status='$status' WHERE id='$id'";
        mysqli_query($con, $update_status_sql);
    }

    if ($type == 'delete') {
        $id = get_safe_value($con, $_GET['id']);
        $delete_sql = "DELETE FROM form WHERE id='$id'";
        mysqli_query($con, $delete_sql);
    }
}

$tableQuery = "SELECT form1.id, usertype.usertype AS usertype, feedtype.feedtype AS feedtype, form1.question, form1.options, form1.option_values 
               FROM form1
               JOIN usertype ON form1.usertype_id = usertype.id
               JOIN feedtype ON form1.feedtype_id = feedtype.id";
$tableResult = $con->query($tableQuery);
?>
<div class="content pb-0">
    <div class="orders">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="box-title">Add Questions & Options</h4>
                        <h4 class="box-link"><a href="manage_product.php">Add Questions & Options</a> </h4>
                    </div>
                    <div class="card-body--">
                        <div class="table-stats order-table ov-h">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="serial">#</th>
                                        <th>ID</th>
                                        <th>User Type</th>
                                        <th>Feedback Type</th>
                                        <th>Questions</th>
                                        <th>Options</th>
                                        <th>Option Values</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $i = 1;
                                    while ($row = mysqli_fetch_assoc($tableResult)) { ?>
                                    <tr>
                                        <td class="serial"><?php echo $i++; ?></td>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><?php echo $row['usertype']; ?></td>
                                        <td><?php echo $row['feedtype']; ?></td>
                                        <td><?php echo $row['question']; ?></td>
                                        <td>
                                            <?php 
                                            $options = unserialize($row['options']);
                                            foreach ($options as $option) {
                                                echo "<div>$option</div>";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $option_values = unserialize($row['option_values']);
                                            foreach ($option_values as $value) {
                                                echo "<div>$value</div>";
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <span class='badge badge-edit'><a href='manage_product.php?id=<?php echo $row['id']; ?>'>Edit</a></span>&nbsp;
                                            <span class='badge badge-delete'><a href='?type=delete&id=<?php echo $row['id']; ?>'>Delete</a></span>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
require('footer.inc.php');
?>
