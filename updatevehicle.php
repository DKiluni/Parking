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
    $select = $pdo->prepare("SELECT * FROM vehicles WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();
    $row = $select->fetch(PDO::FETCH_OBJ);

    if ($row) {
        $owner = $row->owner;
        $contact = $row->contact;
        $gender = $row->gender;
    } else {
        header('location:vehicle.php');
        exit();
    }
} else {
    header('location:vehicle.php');
    exit();
}

if (isset($_POST['btn_edit'])) {
    $owner = $_POST['owner'];
    $contact = $_POST['contact'];
    $gender = $_POST['gender'];

    $update = $pdo->prepare("UPDATE vehicles SET owner = :owner, contact = :contact, gender = :gender WHERE id = :id");
    $update->bindParam(':owner', $owner);
    $update->bindParam(':contact', $contact);
    $update->bindParam(':gender', $gender);
    $update->bindParam(':id', $id, PDO::PARAM_INT);

    if ($update->execute()) {
        echo '<script type="text/javascript">
        jQuery(function validation() {
            swal("Warning", "Changes made may not be undone", "warning", {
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
        Update Vehicle
      </h1>
      <hr>
    </section>

    <section class="content container-fluid">
      <div class="col-md-4">
            <div class="box box-warning">
                <form action="" method="POST">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="owner">Owner Name</label>
                      <input type="text" class="form-control" name="owner" placeholder="Enter Name"
                      value="<?php echo $owner; ?>" required>
					  <label for="contact">Contact</label>
                      <input type="text" class="form-control" name="contact" placeholder="Enter Contact"
                      value="<?php echo $contact; ?>" required>
					  <label for="gender">Gender</label>
					  <select id="gender" class="form-control" name="gender" required>
						<option value="" disabled selected hidden>Select Gender</option>
						<option>Male</option>
                        <option>Female</option>
						<option>Other</option>
                     </select>
                    </div>
                  </div>
                  <div class="box-footer">
                      <button type="submit" class="btn btn-primary" name="btn_edit">Update</button>
                      <a href="vehicle.php" class="btn btn-warning">Back</a>
                  </div>
                </form>
            </div>
      </div>

      <div class="col-md-8">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Vehicles List</h3>
          </div>
          <div class="box-body">
          <table class="table table-striped">
              <thead>
                  <tr>
                      <th>No</th>
                      <th>Registration Plate</th>
					  <th>Brand</th>
                      <th>Model</th>
					  <th>Colour</th>
                      <th>Owner</th>
					  <th>Contact</th>
                      <th>Gender</th>
					  <th>Role</th>
					  
                  </tr>
              </thead>
              <tbody>
              <?php
			  $no = 1;
              $select = $pdo->prepare('SELECT * FROM vehicles');
              $select->execute();
              while($row=$select->fetch(PDO::FETCH_OBJ)){ ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $row->registration_plate; ?></td>
				  <td><?php echo $row->brand; ?></td>
				  <td><?php echo $row->model; ?></td>
                  <td><?php echo $row->colour; ?></td>
				  <td><?php echo $row->owner; ?></td>
                  <td><?php echo $row->contact; ?></td>
				  <td><?php echo $row->gender; ?></td>
				  <td><?php echo $row->roles; ?></td>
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
