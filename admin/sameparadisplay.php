<?php
require('top.inc.php');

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

$tableQuery = "SELECT sameoption.id, usertype.usertype AS category, feedtype.feedtype AS subcategory, sameoption.question, sameoption.options 
               FROM sameoption
               JOIN usertype ON sameoption.usertype_id = usertype.id
               JOIN feedtype ON sameoption.feedtype_id = feedtype.id";
$tableResult = $con->query($tableQuery);
?>
<div class="content pb-0">
    <div class="orders">
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="box-title">Add Questions & Options</h4>
                        <h4 class="box-link"><a href="samepara.php">Add Questions & Options</a></h4>
                    </div>
                    <div class="card-body--">
                        <div class="table-stats order-table ov-h">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="10%">User Type</th>
                                        <th width="10%">Feedback Type</th>
                                        <th width="8%">Questions</th>
                                        <th width="5%">Number of Options</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($tableResult->num_rows > 0) {
                                        while ($row = $tableResult->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $row["category"] . "</td>";
                                            echo "<td>" . $row["subcategory"] . "</td>";
                                            echo "<td>" . $row["question"] . "</td>";

                                            // Unserialize options and display the count
                                            $options = unserialize($row["options"]);
                                            echo "<td>" . count($options) . "</td>";

                                            echo "<td>";
                                            echo "<span class='badge badge-edit'><a href='edit_question.php?id=" . $row['id'] . "'>Edit</a></span>&nbsp;";
                                            echo "<span class='badge badge-delete'><a href='?type=delete&id=" . $row['id'] . "'>Delete</a></span>";
                                            echo "</td>";

                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='5'>No data available</td></tr>";
                                    }
                                    ?>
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
