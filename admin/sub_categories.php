<?php
require('top.inc.php');

if(isset($_GET['type']) && $_GET['type']!=''){
    $type = get_safe_value($con, $_GET['type']);
    if($type == 'delete'){
        $id = get_safe_value($con, $_GET['id']);
        $delete_sql = "DELETE FROM usertype WHERE id='$id'";
        mysqli_query($con, $delete_sql);

        // Delete related feedtype entries
        $delete_feedtype_sql = "DELETE FROM feedtype WHERE usertype_id='$id'";
        mysqli_query($con, $delete_feedtype_sql);
    } elseif($type == 'toggle_status') {
        $id = get_safe_value($con, $_GET['id']);
        $current_status = get_safe_value($con, $_GET['status']);
        
        // Toggle status
        $new_status = ($current_status == 'active') ? 'inactive' : 'active';
        $update_status_sql = "UPDATE feedtype SET status='$new_status' WHERE id='$id'";
        mysqli_query($con, $update_status_sql);
    }
}

// Fetch feedtypes with usertype and current status
$current_date = date('Y-m-d');
$sql = "SELECT feedtype.*, usertype.usertype, usertype.status AS usertype_status,
        (CASE
            WHEN feedtype.start_date <= '$current_date' AND feedtype.end_date >= '$current_date' THEN 'active'
            ELSE 'inactive'
        END) AS current_status
        FROM feedtype
        JOIN usertype ON usertype.id = feedtype.usertype_id
        ORDER BY feedtype.feedtype ASC";
$res = mysqli_query($con, $sql);
?>

<div class="content pb-0">
    <div class="orders">
       <div class="row">
          <div class="col-xl-12">
             <div class="card">
                <div class="card-body">
                   <h4 class="box-title">Feedback Types</h4>
                   <h4 class="box-link"><a href="manage_sub_categories.php">Add Feedback Types</a> </h4>
                </div>
                <div class="card-body--">
                   <div class="table-stats order-table ov-h">
                      <table class="table ">
                         <thead>
                            <tr>
                               <th class="serial">#</th>
                               <th>ID</th>
                               <th>User Type</th>
                               <th>Feedback Type</th>
                               <th>Start Date</th>
                               <th>End Date</th>
                               <th>Status</th>
                               <th>Actions</th>
                            </tr>
                         </thead>
                         <tbody>
                            <?php 
                            $i = 1;
                            while($row = mysqli_fetch_assoc($res)){?>
                            <tr>
                               <td class="serial"><?php echo $i?></td>
                               <td><?php echo $row['id']?></td>
                               <td><?php echo $row['usertype']?></td>
                               <td><?php echo $row['feedtype']?></td>
                               <td><?php echo $row['start_date']?></td>
                               <td><?php echo $row['end_date']?></td>
                               <td>
                                   <?php
                                   if ($row['current_status'] == 'active') {
                                       echo "<span class='badge badge-success'>Active</span>";
                                   } else {
                                       echo "<span class='badge badge-danger'>Inactive</span>";
                                   }
                                   ?>
                               </td>
                               <td>
                                <?php
                                echo "<span class='badge badge-edit'><a href='manage_sub_categories.php?id=".$row['id']."'>Edit</a></span>&nbsp;";
                                
                                echo "<span class='badge badge-delete'><a href='?type=delete&id=".$row['id']."'>Delete</a></span>&nbsp;";

                                $status_action = ($row['current_status'] == 'active') ? 'Deactivate' : 'Activate';
                                $status_color = ($row['current_status'] == 'active') ? 'badge-warning' : 'badge-info';
                                echo "<span class='badge $status_color'><a href='?type=toggle_status&id=".$row['id']."&status=".$row['current_status']."'>$status_action</a></span>";
                                ?>
                               </td>
                            </tr>
                            <?php $i++; } ?>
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