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
    $select = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();
    $row = $select->fetch(PDO::FETCH_OBJ);

    if ($row) {
        $email = $row->email;
        $contact = $row->contact;
        $password = $row->password;
        $role = $row->role;
    } else {
        header('location:users.php');
        exit();
    }
} else {
    header('location:users.php');
    exit();
}

if (isset($_POST['btn_edit'])) {
    $email = $_POST['email'];
    $contact = $_POST['contact'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    $update = $pdo->prepare("UPDATE users SET email = :email, contact = :contact, password = :password, role = :role WHERE id = :id");
    $update->bindParam(':email', $email);
    $update->bindParam(':contact', $contact);
    $update->bindParam(':password', $password);
    $update->bindParam(':role', $role);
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
        Update User
      </h1>
      <hr>
    </section>

    <section class="content container-fluid">
      <div class="col-md-4">
            <div class="box box-warning">
                <form action="" method="POST">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="email">Email</label>
                      <input type="text" class="form-control" name="email" placeholder="Enter Email"
                      value="<?php echo $email; ?>" required>
					  <label for="contact">Contact</label>
                      <input type="text" class="form-control" name="contact" placeholder="Enter Contact"
                      value="<?php echo $contact; ?>" required>
					  <label for="password">Password</label>
                      <input type="text" class="form-control" name="password" placeholder="Enter Password"
                      value="<?php echo $password; ?>" required>
					  <label for="brand">Role</label>
					  <select id="role" class="form-control" name="role" required>
						<option>admin</option>
                        <option>guard</option>
                     </select>
                    </div>
                  </div>
                  <div class="box-footer">
                      <button type="submit" class="btn btn-primary" name="btn_edit">Update</button>
                      <a href="users.php" class="btn btn-warning">Back</a>
                  </div>
                </form>
            </div>
      </div>

      <div class="col-md-8">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Users List</h3>
          </div>
          <div class="box-body">
          <table class="table table-striped">
              <thead>
                  <tr>
                      <th>No</th>
                      <th>First Name</th>
					  <th>Sir Name</th>
                      <th>Username</th>
					  <th>Email</th>
                      <th>Contact</th>
					  <th>Password</th>
                      <th>Role</th>
					  
                  </tr>
              </thead>
              <tbody>
              <?php
			  $no = 1;
              $select = $pdo->prepare('SELECT * FROM users');
              $select->execute();
              while($row=$select->fetch(PDO::FETCH_OBJ)){ ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $row->fname; ?></td>
				  <td><?php echo $row->lname; ?></td>
                  <td><?php echo $row->username; ?></td>
				  <td><?php echo $row->email; ?></td>
                  <td><?php echo $row->contact; ?></td>
				  <td><?php echo $row->password; ?></td>
                  <td><?php echo $row->role; ?></td>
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
