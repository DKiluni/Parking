<?php
include_once 'db/connect.php';
session_start();
if($_SESSION['role']!=="admin"){
    header('location:index.php');
  }
  include_once'head/adminheader.php';

if (isset($_POST['submit'])) {
    $slot_number = $_POST['slot_number'];
    $location = $_POST['location'];

    $select = $pdo->prepare("SELECT * FROM slots WHERE slot_number = :slot_number");
    $select->bindParam(':slot_number', $slot_number);
    $select->execute();

     if($select->rowCount() > 0 ){
                echo'<script type="text/javascript">
                    jQuery(function validation(){
                    swal("Warning", "Slot Already Exists", "warning", {
                    button: "Continue",
                        });
                    });
                    </script>';
            } else {
        $insert = $pdo->prepare("INSERT INTO slots (slot_number, location) 
        VALUES (:slot_number, :location)");

        $insert->bindParam(':slot_number', $slot_number);
        $insert->bindParam(':location', $location);
        

        if($insert->execute()){
                    echo'<script type="text/javascript">
                        jQuery(function validation(){
                        swal("Success", "Slot Created Successful", "success", {
                        button: "Continue",
                            });
                        });
                        </script>';
                } 
    }
}
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Parking Slots List</h1>
        <hr>
    </section>
    <section class="content container-fluid">
        <div class="col-md-4">
            <div class="box box-success">
                <form action="" method="POST">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="slot_number">Slot Number</label>
                            <input type="text" class="form-control" name="slot_number" placeholder="Enter Slot Number" required>
                            
                            <label for="location">Location</label>
                            <input type="text" class="form-control" name="location" placeholder="Enter Location" required>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Slots List</h3>
                </div>
                <div class="box-body" style="overflow-x:auto;">
                    <table class="table table-striped" id="myCategory">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Slot Number</th>
                                <th>Location</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        try {
                            $select = $pdo->prepare('SELECT * FROM slots');
                            $select->execute();
                            while ($row = $select->fetch(PDO::FETCH_OBJ)) {
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row->slot_number); ?></td>
                                    <td><?php echo htmlspecialchars($row->location); ?></td>
                                    <td>
                                        <a href="updateslot.php?id=<?php echo $row->ID; ?>" class="btn btn-info btn-sm" name="btn_edit">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <a href="deleteslot.php?id=<?php echo $row->ID; ?>" onclick="return confirm('Delete Slot?')" class="btn btn-danger btn-sm" name="btn_delete">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } catch (PDOException $e) {
                            echo '<tr><td colspan="4">Database Error: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(document).ready(function () {
    $('#myCategory').DataTable();
});
</script>

<?php
include_once 'head/footer.php';
?>