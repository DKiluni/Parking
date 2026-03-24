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


    if(isset($_POST['btn_update'])){

        $oldpass = $_POST['oldpass'];
        $newpass = $_POST['newpass'];
        $confpass = $_POST['confpass'];

        $email = $_SESSION['email'];

        $select = $pdo->prepare("SELECT * FROM users where email='$email'");

        $select->execute();

        $row = $select->fetch(PDO::FETCH_ASSOC);

        $useremail_db = $row['email'];
        $password_db = $row['password'];

       
        if($oldpass == $password_db){

          if($newpass == $confpass){

       
           $update = $pdo->prepare("UPDATE users SET password=:pass WHERE email=:email");

           $update->bindParam(':pass', $confpass);
           $update->bindParam(':email', $email);

          
           if($update->execute()){
              echo'<script type="text/javascript">
              jQuery(function validation(){
                swal("Success", "Password Updated", "success", {
                  button: "Continue",
                });
              });
              </script>';
           }else{
              echo'<script type="text/javascript">
              jQuery(function validation(){
                swal("Oops", "Password Not Updated", "error", {
                  button: "Continue",
                });
              });
              </script>';
           }
          }else{
            echo'<script type="text/javascript">
            jQuery(function validation(){
              swal("Warning", "Password Mismatch", "warning", {
                button: "Continue",
              });
            });
            </script>';
          }
        }else{
          echo'<script type="text/javascript">
          jQuery(function validation(){
            swal("Warning", "Your Password Is Wrong", "warning", {
              button: "Continue",
            });
          });
          </script>';
        }
    }

?>


  <div class="content-wrapper">

    <section class="content-header">
      <h1 class="text-capitalize">
        <?php echo $_SESSION['role']; ?> Profile
      </h1>
      <hr>
    </section>

    
    <section class="content container-fluid">
      <div class="col-md-4">
          
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Change Password</h3>
            </div>
            
            <form action="" method="POST">
              <div class="box-body">
                <div class="form-group">
                  <label for="oldpassword">Old Password</label>
                  <input type="text" class="form-control" id="oldpassword" name="oldpass" required>
                </div>
                <div class="form-group">
                  <label for="newpassword">New Password</label>
                  <input type="password" class="form-control" id="newpassword" name="newpass" required>
                </div>
                <div class="form-group">
                  <label for="confirmpassword">Confirm Password</label>
                  <input type="password" class="form-control" id="confirmpassword" name="confpass" required>
                </div>
              </div>
              

              <div class="box-footer">
                <button type="submit" class="btn btn-primary" name="btn_update">Submit</button>
              </div>
            </form>
          </div>
        </div>
          
      <div class="col-md-8">
        <div class="box box-success">
            <div class="box-header with-border">
              <h3 class="box-title">Profile Details</h3>
            </div>
            
            <?php
                $id = $_SESSION['id'];
                $select = $pdo->prepare("select * from users where id='$id'");
                $select->execute();
                $row=$select->fetch(PDO::FETCH_OBJ) ?>
            <div class="box-body">
              <div class='detail-text'>
				  <label for="name"><strong>First Name:</strong></label>
                  <span class='text-data'> <?php echo $row->fname; ?></span><br>
				  <label for="name"><strong>Last Name:</strong></label>
                  <span class='text-data'> <?php echo $row->lname; ?></span><br>
				  <label for="name"><strong>Username:</strong></label>
                  <span class='text-data'> <?php echo $row->username; ?></span><br>
                  <label for="name"><strong>Email Address:</strong></label>
                  <span class='text-data'> <?php echo $row->email; ?></span><br>
				  <label for="name"><strong>Contact:</strong></label>
                  <span class='text-data'> <?php echo $row->contact; ?></span><br>
				  <label for="name"><strong>Date of Birth:</strong></label>
                  <span class='text-data'> <?php echo $row->dob; ?></span><br>
				  <label for="name"><strong>Country:</strong></label>
                  <span class='text-data'> <?php echo $row->country; ?></span><br>
				  <label for="name"><strong>Password:</strong></label>
                  <span class='text-data'> <?php echo $row->password; ?></span><br>
                  <label for="name"><strong>Role:</strong></label>
                  <span class='text-data'> <?php echo $row->role; ?></span><br>
                  
              </div>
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