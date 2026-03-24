<?php
include_once 'db/connect.php';
session_start();

if (empty($_SESSION['username'])) {
    header('Location: index.php');
    exit();
} else {
    if ($_SESSION['role'] == 'admin') {
        include_once 'head/adminheader.php';
    } else {
        include_once 'head/guardheader.php';
    }
}
error_reporting(0);
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Reports Page</h1>
        <hr>
    </section>
    <section class="content container-fluid">
        <div class="box box-success">
            <form action="" method="POST" autocomplete="off">
                <div class="box-header with-border">
                    <h3 class="box-title">Start Date: <?php echo htmlspecialchars($_POST['date_1'] ?? '') ?></h3>
                    <h3 class="box-title">End Date: <?php echo htmlspecialchars($_POST['date_2'] ?? '') ?></h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="form-group">
                                <div class="input-group date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" class="form-control pull-right" id="datepicker_1" name="date_1" data-date-format="yyyy-mm-dd" value="<?php echo htmlspecialchars($_POST['date_1'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <div class="input-group date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input type="text" class="form-control pull-right" id="datepicker_2" name="date_2" data-date-format="yyyy-mm-dd" value="<?php echo htmlspecialchars($_POST['date_2'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <input type="submit" name="date_filter" value="Search" class="btn btn-success btn-sm">
                        </div>
                        <br>
                    </div>
                    <?php
                    if (!empty($_POST['date_1']) && !empty($_POST['date_2'])) {
                        $select = $pdo->prepare("SELECT count(id) as report FROM report WHERE date BETWEEN :fromdate AND :todate");
                        $select->bindParam(':fromdate', $_POST['date_1']);
                        $select->bindParam(':todate', $_POST['date_2']);
                        $select->execute();

                        $row = $select->fetch(PDO::FETCH_OBJ);
                        $report = $row->report;
                    ?>
                        <div class="row">
                            <div class="col-md-offset-2 col-md-4 col-xs-12">
                                <div class="info-box">
                                    <span class="info-box-icon bg-green"><i class="fa fa-edit"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Allocations</span>
                                        <span class="info-box-number"><?php echo $report; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="overflow-x:auto;">
                            <table class="table table-striped" id="myReport">
                                <thead>
                                    <tr>
										<th>No</th>
                                        <th>User Name</th>
                                        <th>Date</th>
                                        <th>Registration Plates</th>
										<th>Brand</th>
										<th>Model</th>
										<th>Colour</th>
										<th>Owner</th>
										<th>Contact</th>
										<th>Role</th>
										<th>Print</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
									$no = 1;
                                    $select = $pdo->prepare("SELECT * FROM report WHERE date BETWEEN :fromdate AND :todate");
                                    $select->bindParam(':fromdate', $_POST['date_1']);
                                    $select->bindParam(':todate', $_POST['date_2']);
                                    $select->execute();
                                    while ($row = $select->fetch(PDO::FETCH_OBJ)) {
                                    ?>
                                        <tr>
											<td><?php echo $no++; ?></td>
                                            <td class="text-uppercase"><?php echo htmlspecialchars($row->served_by); ?></td>
                                            <td><?php echo htmlspecialchars($row->date); ?></td>
											<td><?php echo htmlspecialchars($row->registration_plate); ?></td>
											<td><?php echo htmlspecialchars($row->brand); ?></td>
											<td><?php echo htmlspecialchars($row->model); ?></td>
											<td><?php echo htmlspecialchars($row->colour); ?></td>
											<td><?php echo htmlspecialchars($row->owner); ?></td>
											<td><?php echo htmlspecialchars($row->contact); ?></td>
											<td><?php echo htmlspecialchars($row->roles); ?></td>
											<td>
											<a href="receipt.php?id=<?php echo $row->ID; ?>" 
									target="_blank" class="btn btn-info btn-sm">
									<i class="fa fa-print"></i></a>
											</td>
											
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                      
                        
                    <?php
                    }
                    ?>
                </div>
            </form>
        </div>
    </section>
</div>

<script>
    $('#datepicker_1').datepicker({
        autoclose: true
    });
    $('#datepicker_2').datepicker({
        autoclose: true
    });

    $(document).ready(function() {
        $('#myReport').DataTable();
    });

</script>

<style>
    .color {
        background-color: rgb(120, 102, 102);
    }
</style>

<?php
include_once 'head/footer.php';
?>
