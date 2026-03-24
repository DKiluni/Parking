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
    $select = $pdo->prepare("SELECT * FROM brand WHERE id = :id");
    $select->bindParam(':id', $id, PDO::PARAM_INT);
    $select->execute();
    $row = $select->fetch(PDO::FETCH_OBJ);

    if ($row) {
        $Brand = $row->Brand;
    } else {
        header('location:vehiclebrand.php');
        exit();
    }
} else {
    header('location:vehiclebrand.php');
    exit();
}

if (isset($_POST['btn_edit'])) {
    $Brand = $_POST['brand'];
    $update = $pdo->prepare("UPDATE brand SET Brand = :Brand WHERE id = :id");
    
   
    $update->bindParam(':Brand', $Brand);
    $update->bindParam(':id', $id, PDO::PARAM_INT);

  
    if ($update->execute()) {
        echo '<script type="text/javascript">
        jQuery(function validation() {
            swal("Success", "Brand Name Has Been Updated", "success", {
                button: "Continue",
            });
        });
        </script>';
    } else {
        echo '<script type="text/javascript">
        jQuery(function validation() {
            swal("Warning", "Brand Name already available", "warning", {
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
        Update Brand
      </h1>
      <hr>
    </section>

    <section class="content container-fluid">
      <div class="col-md-4">
            <div class="box box-warning">
                <form action="" method="POST">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="brand">Brand Name</label>
                      <input type="text" class="form-control" name="brand" placeholder="Enter Brand Name"
                      value="<?php echo $Brand; ?>" required>
                    </div>
                  </div>
                  <div class="box-footer">
                      <button type="submit" class="btn btn-primary" name="btn_edit">Update</button>
                      <a href="vehiclebrand.php" class="btn btn-warning">Back</a>
                  </div>
                </form>
            </div>
      </div>

      <div class="col-md-8">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Brands List</h3>
          </div>
          <div class="box-body">
          <table class="table table-striped">
              <thead>
                  <tr>
                      <th>No</th>
                      <th>Brand Name</th>
                  </tr>
              </thead>
              <tbody>
              <?php
			  $no = 1;
              $select = $pdo->prepare('SELECT * FROM brand');
              $select->execute();
              while($row=$select->fetch(PDO::FETCH_OBJ)){ ?>
                <tr>
                  <td><?php echo $no++; ?></td>
                  <td><?php echo $row->Brand; ?></td>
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
