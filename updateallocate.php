<?php
   include_once'db/connect.php';
    session_start();
    if($_SESSION['username']==""){
      header('location:index.php');
    }else{
      if($_SESSION['role']=="admin"){
        include_once'head/adminheader.php';
      }else{
          include_once'head/guardheader.php';
      }
    }

date_default_timezone_set('Africa/Nairobi');
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select = $pdo->prepare("SELECT * FROM report WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();
    $row = $select->fetch(PDO::FETCH_OBJ);

    if ($row) {
        $slot_number = $row->slot_number;
    } else {
        header('location:allocate.php');
        exit();
    }
} else {
    header('location:allocate.php');
    exit();
}

if (isset($_POST['update'])) {
    $time_out = date("H:i", strtotime($_POST['time_out']));

    $update = $pdo->prepare("UPDATE report SET time_out = :time_out WHERE id = :id");
    $update->bindParam(':time_out', $time_out);
    $update->bindParam(':id', $id, PDO::PARAM_INT);

    if ($update->execute()) {
        $update_slot = $pdo->prepare("UPDATE slots SET is_occupied = 0 WHERE slot_number = :slot_number");
        $update_slot->bindParam(':slot_number', $slot_number);
        $update_slot->execute();

        echo '<script type="text/javascript">
        jQuery(function validation() {
            swal("Success", "Vehicle time out has been updated", "success", {
                button: "Continue",
            });
        });
        </script>';
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Update Time Out</h1>
        <hr>
    </section>

    <section class="content container-fluid">
        <div class="col-md-4">
            <div class="form-group">
                <form method="POST">
                    <label>Allocation Time</label>
                    <div class="input-group">
                        <div class="input-group-addon">
                            <i class="fa fa-clock-o"></i>
                        </div>
                        <input type="text" class="form-control pull-right" name="time_out" value="<?php echo date('H:i'); ?>" readonly>
                    </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="update">Update</button>
                        <a href="allocate.php" class="btn btn-warning">Back</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Allocations List</h3>
                </div>
                <div class="box-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width:20px;">No</th>
                                <th style="width:100px;">Registration Plate</th>
                                <th style="width:50px;">Brand</th>
                                <th style="width:50px;">Slot Allocated</th>
                                <th style="width:60px;">Served by</th>
                                <th style="width:50px;">Date</th>
                                <th style="width:50px;">Time in</th>
                                <th style="width:50px;">Time out</th>
								
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $select = $pdo->prepare("SELECT * FROM report ORDER BY id DESC");
                            $select->execute();
                            while ($row = $select->fetch(PDO::FETCH_OBJ)) {
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $row->registration_plate; ?></td>
                                    <td><?php echo $row->brand; ?></td>
                                    <td><?php echo $row->slot_number; ?></td>
                                    <td class="text-uppercase"><?php echo $row->served_by; ?></td>
                                    <td><?php echo $row->date; ?></td>
                                    <td><?php echo $row->time_in; ?></td>
                                    <td><?php echo $row->time_out; ?></td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
include_once 'head/footer.php';
?>
