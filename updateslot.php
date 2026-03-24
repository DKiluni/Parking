<?php
include_once 'db/connect.php';
session_start();
if ($_SESSION['role'] !== "admin") {
    header('location:index.php');
    exit();
}

include_once 'head/adminheader.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $select = $pdo->prepare("SELECT * FROM slots WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();
    $row = $select->fetch(PDO::FETCH_OBJ);

    if ($row) {
        $slot_number = $row->slot_number;
		$location = $row->location;
    } else {
        header('location:vehiclebrand.php');
        exit();
    }
} else {
    header('location:vehiclebrand.php');
    exit();
}

if (isset($_POST['btn_edit'])) {
    $slot_number = $_POST['slot_number'];
	$location = $_POST['location'];
    $update = $pdo->prepare("UPDATE slots SET slot_number = :slot_number, location = :location WHERE id = :id");
    
   
    $update->bindParam(':slot_number', $slot_number);
	$update->bindParam(':location', $location);
    $update->bindParam(':id', $id, PDO::PARAM_INT);

  
    if ($update->execute()) {
        echo '<script type="text/javascript">
        jQuery(function validation() {
            swal("Success", "Slot details Have Been Updated", "success", {
                button: "Continue",
            });
        });
        </script>';
    } else {
        echo '<script type="text/javascript">
        jQuery(function validation() {
            swal("Warning", "Slot Number already Exists", "warning", {
                button: "Continue",
            });
        });
        </script>';
    }
}
?>

 
  <div class="content-wrapper">
    <section class="content-header">
      <h1>
       Update Slot
      </h1>
      <hr>
    </section>

    <section class="content container-fluid">
      <div class="col-md-4">
            <div class="box box-warning">
                <form action="" method="POST">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="slot_number">Slot Number</label>
                      <input type="text" class="form-control" name="slot_number" placeholder="Enter Slot Number"
                      value="<?php echo $slot_number; ?>" required>
					  <label for="location">Location</label>
                      <input type="text" class="form-control" name="location" placeholder="Enter Slot Location"
                      value="<?php echo $location; ?>" required>
                    </div>
                  </div>
                  <div class="box-footer">
                      <button type="submit" class="btn btn-primary" name="btn_edit">Update</button>
                      <a href="slots.php" class="btn btn-warning">Back</a>
                  </div>
                </form>
            </div>
      </div>

      <div class="col-md-8">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Slots List</h3>
          </div>
          <div class="box-body">
          <table class="table table-striped">
              <thead>
                  <tr>
                      <th>No</th>
                      <th>Slot Number</th>
					  <th>Location</th>
                  </tr>
              </thead>
              <tbody>
              <?php
			  $no = 1;
              $select = $pdo->prepare('SELECT * FROM slots');
              $select->execute();
              while($row=$select->fetch(PDO::FETCH_OBJ)){ ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $row->slot_number; ?></td>
				  <td><?php echo $row->location; ?></td>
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
    include_once'head/footer.php';
?>
