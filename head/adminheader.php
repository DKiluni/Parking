<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>Strathmore Parking</title>
      <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="shortcut icon" href="img/logo1.jpg">
  <script src="bower_components/sweetalert/sweetalert.js"></script>
  <script src="dist/js/adminlte.min.js"></script>
  <script src="bower_components/jquery/dist/jquery.min.js"></script>
  <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="plugins/timepicker/bootstrap-timepicker.min.css">
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">

  <link rel="stylesheet" href="dist/css/skins/skin-green.min.css">

  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

  <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  <script src="bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
  <script src="bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <link rel="stylesheet" href="plugins/iCheck/all.css">
  <script src="plugins/iCheck/icheck.min.js"></script>
  <script src="plugins/timepicker/bootstrap-timepicker.min.js"></script>

  <script src="chartjs/dist/Chart.min.js"></script>

</head>
<body class="hold-transition skin-green sidebar-mini">
  <div class="wrapper">
    <header class="main-header">
	<a class="logo">
        <span class="logo-mini"><b>s</b>park</span>
        <span class="logo-lg"><b>S-PARK</b></span>
      </a>
      <nav class="navbar navbar-static-top" role="navigation">
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Toggle navigation</span>
        </a>
        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <li class="dropdown user user-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <img src="img/logo1.jpg" class="user-image" alt="User Image">
                <span class="hidden-xs text-uppercase"><?php echo $_SESSION['username']; ?></span>
              </a>
              <ul class="dropdown-menu">
                <li class="user-header">
                  <img src="img/logo1.jpg" class="img-circle" alt="User Image">
                  <p class="text-uppercase">
                    <?php echo $_SESSION['username']; ?> - <?php echo $_SESSION['role']; ?>
                    <small class="text-capitalize"><?php echo $_SESSION['email']; ?></small>
                  </p>
                </li>
                <li class="user-footer">
                  <div class="pull-left">
                    <a href="profile.php" class="btn btn-default btn-flat">Profile</a>
                  </div>
                  <div class="pull-right">
                    <a href="execute/logout.php" class="btn btn-default btn-flat"
                    onclick="return confirm('You are now logging out !!!')" 
					class="btn btn-danger">Sign out</a>
                  </div>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>
    </header>
    <aside class="main-sidebar">
      <section class="sidebar">
        <ul class="sidebar-menu" data-widget="tree">
          <li class="header" style="font-size:20px; color:yellowgreen;">Menu</li>
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
          <li><a href="users.php"><i class="fa fa-users"></i> <span>Users</span></a></li>
          <li><a href="vehiclebrand.php"><i class="fa fa-car"></i> <span>Vehicle Brand</span></a></li>
          <li><a href="vehicle.php"><i class="fa fa-car"></i> <span>Add Vehicle</span></a></li>  
          <li><a href="slots.php"><i class="fa fa-wrench"></i> <span>Parking Slots</span></a></li>
		  <li><a href="allocate.php"><i class="fa fa-edit"></i> <span>Slot Allocation</span></a></li>
          <li><a href="report.php"><i class="fa fa-balance-scale"></i> <span>Reports</span></a></li>
        </ul>
      </section>
    </aside>
