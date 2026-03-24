<?php
include_once 'db/connect.php';
session_start();

if (isset($_POST['btn_login'])) {

    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $select = $pdo->prepare("SELECT * FROM users WHERE username=:username AND password=:password");
    $select->bindParam(':username', $username);
    $select->bindParam(':password', $password);
    $select->execute();
    $row = $select->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role'];

        if ($row['role'] == "admin" || $row['role'] == "guard") {
            $message = 'success';
            header('location: dashboard.php');
            
        }
    } else {
        $errormsg = 'error';
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Strathmore Parking</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="plugins/iCheck/square/blue.css">
    <link rel="shortcut icon" href="img/logo1.jpg">
    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="plugins/iCheck/icheck.min.js"></script>
    <script src="bower_components/sweetalert/sweetalert.js"></script>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="index.php"><b>STRATHMORE PARKING</b></a>
        </div>
        <div class="login-box-body">
            <p class="login-box-msg" style="color:green; font-size:25px;"><b><i>Login</i></b></p>

            <form action="" method="post" autocomplete="off">
                <div class="form-group has-feedback">
                    <input type="text" class="form-control" placeholder="Username" name="username" required>
                    <span class="glyphicon glyphicon-user form-control-feedback"></span>
                </div>
                <div class="form-group has-feedback">
                    <input type="password" class="form-control" placeholder="Password" name="password" required>
                    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
                </div>
                <div class="row">
                    <div class="col-xs-4">
                        <button type="submit" class="text-muted text-center btn-block btn btn-primary btn-rect"
                            name="btn_login">Log In</button>
                    </div>
                </div><br>
                <p>Not yet Registered? <a href="register.php"><i> Register</i></a></P>
                <?php
        if(!empty($message)){
          echo'<script type="text/javascript">
              jQuery(function validation(){
              swal("Login Success", "Welcome '.$_SESSION['username'].'", "success", {
              button: "Continue",
                });
              });
              </script>';
            }else{}
        if(empty($errormsg)){
        }else{
          echo'<script type="text/javascript">
              jQuery(function validation(){
              swal("Login Fail", "Username and Password Mismatch!", "error", {
              button: "Continue",
                });
              });
          </script>';
        }
      ?>
            </form>
        </div>
    </div>
    <script>
        $(function () {
            $('input').iCheck({
                checkboxClass: 'icheckbox_square-blue',
                radioClass: 'iradio_square-blue',
                increaseArea: '20%' 
            });
        });
    </script>

</body>

</html>

