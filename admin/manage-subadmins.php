<?php 
session_start();
error_reporting(0);
// Database Connection
include('includes/config.php');

// Validating Session
if(strlen($_SESSION['aid'])==0) { 
  header('location:index.php');
} else {
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
  <title>Boat Booking System | Manage Sub Admins</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  
  <style>
    /* General Styling */
    body {
      font-family: 'Source Sans Pro', sans-serif;
    }

    .table-responsive {
      overflow-x: auto;
    }

    .table th, .table td {
      vertical-align: middle;
      text-align: center;
    }

    .card-body {
      padding: 20px;
    }

    .breadcrumb {
      background-color: transparent;
      padding: 0;
    }

    /* Card Styling */
    .card-header {
      background-color: #1089ff;
      color: white;
      font-weight: bold;
      text-align: center;
      font-size: 1.25rem;
    }

    /* Tabel Styling */
    .table {
      margin-top: 20px;
      border-collapse: collapse;
    }

    .table th, .table td {
      padding: 12px;
      border: 1px solid #ddd;
    }

    .table-hover tbody tr:hover {
      background-color: #f1f1f1;
    }

    /* Styling for Buttons */
    .btn-sm {
      font-size: 1rem; /* Larger font size */
      padding: 10px 15px;
      text-align: center;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .btn-sm:hover {
      background-color: #0b6ad0;
      transform: scale(1.05);
    }

    /* Button Text */
    .btn-edit {
      background-color: #ffc107;
      color: white;
      border-radius: 5px;
    }

    .btn-delete {
      background-color: #dc3545;
      color: white;
      border-radius: 5px;
    }

    .btn-reset {
      background-color: #28a745;
      color: white;
      border-radius: 5px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .breadcrumb {
        font-size: 0.8rem;
      }

      .table {
        font-size: 0.9rem;
      }

      .card-body {
        padding: 15px;
      }

      .btn-sm {
        font-size: 0.9rem;
      }

      /* Adjust column width for smaller screens */
      .table th, .table td {
        padding: 8px;
      }
    }

  </style>

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <?php include_once("includes/navbar.php"); ?>
  
  <!-- Sidebar -->
  <?php include_once("includes/sidebar.php"); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manage Sub Admins</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Manage Sub Admins</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Sub Admin Details</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="table-responsive">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email ID</th>
                        <th>Mobile Number</th>
                        <th>Reg. Date</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      $query = mysqli_query($con, "SELECT * FROM tbladmin WHERE UserType=0");
                      $cnt = 1;
                      while($result = mysqli_fetch_array($query)) {
                      ?>
                        <tr>
                          <td><?php echo $cnt; ?></td>
                          <td><?php echo $result['AdminuserName']; ?></td>
                          <td><?php echo $result['AdminName']; ?></td>
                          <td><?php echo $result['Email']; ?></td>
                          <td><?php echo $result['MobileNumber']; ?></td>
                          <td><?php echo $result['AdminRegdate']; ?></td>
                          <td>
                            <div class="btn-group">
                              <a href="edit-subadmin.php?said=<?php echo $result['ID']; ?>" class="btn btn-edit btn-sm" title="Edit Sub Admin Details"> Edit </a>
                              <a href="manage-subadmins.php?action=delete&&said=<?php echo $result['ID']; ?>" class="btn btn-delete btn-sm" title="Delete this record" onclick="return confirm('Do you really want to delete this record?');"> Delete </a>
                              <a href="reset-subadmin-pwd.php?said=<?php echo $result['ID']; ?>" class="btn btn-reset btn-sm" title="Reset Sub Admin Password"> Reset Password </a>
                            </div>
                          </td>
                        </tr>
                      <?php $cnt++; } ?>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email ID</th>
                        <th>Mobile Number</th>
                        <th>Reg. Date</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include_once('includes/footer.php'); ?>

</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables  & Plugins -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="plugins/jszip/jszip.min.js"></script>
<script src="plugins/pdfmake/pdfmake.min.js"></script>
<script src="plugins/pdfmake/vfs_fonts.js"></script>
<script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page specific script -->
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
  });
</script>
</body>
</html>

<?php } ?>
