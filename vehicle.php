<?php
include_once 'db/connect.php';
session_start();
if($_SESSION['role']!=="admin"){
    header('location:index.php');
  }
  include_once'head/adminheader.php';

if (isset($_POST['submit'])) {
    $registration_plate = $_POST['registration_plate'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $colour = $_POST['colour'];
    $owner = $_POST['owner'];
    $contact = $_POST['contact'];
    $gender = $_POST['gender'];
	$roles = $_POST['roles'];

    $select = $pdo->prepare("SELECT * FROM vehicles WHERE registration_plate = :registration_plate");
    $select->bindParam(':registration_plate', $registration_plate);
    $select->execute();

     if($select->rowCount() > 0 ){
                echo'<script type="text/javascript">
                    jQuery(function validation(){
                    swal("Warning", "Registration Plate Already Exists", "warning", {
                    button: "Continue",
                        });
                    });
                    </script>';
            } else {
        $insert = $pdo->prepare("INSERT INTO vehicles (registration_plate, brand, model, colour, owner, contact, gender, roles) 
        VALUES (:registration_plate, :brand, :model, :colour, :owner, :contact, :gender, :roles)");

        $insert->bindParam(':registration_plate', $registration_plate);
        $insert->bindParam(':brand', $brand);
        $insert->bindParam(':model', $model);
        $insert->bindParam(':colour', $colour);
		$insert->bindParam(':owner', $owner);
        $insert->bindParam(':contact', $contact);
        $insert->bindParam(':gender', $gender);
		$insert->bindParam(':roles', $roles);

        if($insert->execute()){
                    echo'<script type="text/javascript">
                        jQuery(function validation(){
                        swal("Success", "Vehicle Registration Successful", "success", {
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
      <h1>
       Registered Vehicles
      </h1>
      <hr>
    </section>
    <section class="content container-fluid">
      <div class="col-md-4">
            <div class="box box-success">
                <form action="" method="POST">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="registration_plate">Registration Plate</label>
                      <input type="text" class="form-control" name="registration_plate" placeholder="Enter Registration Plate" required>
					  <label for="brand">Brand</label>
                      <select class="form-control" name="brand" required>
					  <option value="" disabled selected hidden>Select Vehicle Brand</option>
                                <?php
                                $select = $pdo->prepare("SELECT * FROM brand");
                                $select->execute();
                                while($row = $select->fetch(PDO::FETCH_ASSOC)){
                                    extract($row)
                                ?>
                                    <option><?php echo $row['Brand']; ?></option>
                                <?php
                                }
                                ?>
                            </select>
					  <label for="model">Model</label>
                      <input type="text" class="form-control" name="model" placeholder="Enter Vehicle Model" required>
					  <label for="colour">Colour</label>
                      <input type="text" class="form-control" name="colour" placeholder="Enter Vehicle Colour" required>
					  <label for="owner">Owner Name</label>
                      <input type="text" class="form-control" name="owner" placeholder="Enter Owner name" required>
					  <label for="contact">Contact</label>
                      <input type="tel" class="form-control" name="contact" placeholder="Enter Owner Contact" required>
					  <label>Gender </label>
                     <select id="gender" class="form-control" name="gender" required>
						<option value="" disabled selected hidden>Select Gender</option>
						<option>Male</option>
                        <option>Female</option>
						<option>Other</option>
                     </select>
					  <label>Role </label>
					  <select id="roles" class="form-control" name="roles" required>
						<option value="" disabled selected hidden>Select Role</option>
                        <option>Staff</option>
						<option>Student</option>
						<option>Visitor</option>
                     </select>
					  		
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
            <h3 class="box-title">Vehicles List</h3>
          </div>
          <div class="box-body" style="overflow-x:auto;">
            <table class="table table-striped" id="myCategory">
                <thead>
                    <tr>
                        <th>No</th> 
						<th>Reg-Plate</th>
                        <th>Brand</th>
						<th>Model</th>
                        <th>Colour</th>
						<th>Owner</th>
                        <th>Contact</th>
						<th>Gender</th>
						<th>Role</th>
						<th>Action_</th>
						
                    </tr>

                </thead>
                <tbody>
                <?php
				$no = 1;
                $select = $pdo->prepare('SELECT * FROM vehicles');
                $select->execute();
                while($row=$select->fetch(PDO::FETCH_OBJ)){ 
				?>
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
					<td>
                        <a href="updatevehicle.php?id=<?php echo $row->ID; ?>"
                        class="btn btn-info btn-sm" name="btn_edit"><i class="fa fa-pencil"></i></a>
                        <a href="deletevehicle.php?id=<?php echo $row->ID; ?>"
                        onclick="return confirm('Delete Vehicle?')"
                        class="btn btn-danger btn-sm" name="btn_delete"><i class="fa fa-trash"></i></a>
                    </td>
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
  <script>
  $(document).ready( function () {
      $('#myCategory').DataTable();
  } );
  </script>
<?php
  include_once'head/footer.php';
?>
