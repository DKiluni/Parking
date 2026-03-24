<?php
  include_once'db/connect.php';
  session_start();
  if($_SESSION['role']!=="admin"){
    header('location:index.php');
  }
  include_once'head/adminheader.php';

  if(isset($_POST['submit'])){

    $Brand = $_POST['Brand'];
    if(isset($_POST['Brand'])){

      $select = $pdo->prepare("SELECT * FROM brand WHERE Brand='$Brand'");
      $select->execute();

      if($select->rowCount() > 0 ){
          echo'<script type="text/javascript">
              jQuery(function validation(){
              swal("Warning", "Brand Already Exists", "warning", {
              button: "Continue",
                  });
              });
              </script>';
          }else{
            $insert = $pdo->prepare("INSERT INTO brand(Brand) VALUES(:Brand)");

            $insert->bindParam(':Brand', $Brand);

            if($insert->execute()){
              echo '<script type="text/javascript">
              jQuery(function validation(){
              swal("Success", "New Brand Created", "success", {
              button: "Continue",
                  });
              });
              </script>';
            }
          }
    }
  }
?>
  <div class="content-wrapper">
  <section class="content-header">
      <h1>
       Vehicle Brands
      </h1>
      <hr>
    </section>
    <section class="content container-fluid">
      <div class="col-md-4">
            <div class="box box-success">
                <form action="" method="POST">
                  <div class="box-body">
                    <div class="form-group">
                      <label for="Brand">Brand Name</label>
                      <input type="text" class="form-control" name="Brand" placeholder="Enter Brand Name" required>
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
            <h3 class="box-title">Brands List</h3>
          </div>
          <div class="box-body" style="overflow-x:auto;">
            <table class="table table-striped" id="myCategory">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Brand Name</th>
                        <th>Action</th>
                    </tr>

                </thead>
                <tbody>
                <?php
				$no = 1;
                $select = $pdo->prepare('SELECT * FROM brand');
                $select->execute();
                while($row=$select->fetch(PDO::FETCH_OBJ)){ 
				?>
                  <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $row->Brand; ?></td>
                    <td>
                        <a href="updatebrand.php?id=<?php echo $row->ID; ?>"
                        class="btn btn-info btn-sm" name="btn_edit"><i class="fa fa-pencil"></i></a>
                        <a href="deletebrand.php?id=<?php echo $row->ID; ?>"
                        onclick="return confirm('Delete Brand?')"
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
