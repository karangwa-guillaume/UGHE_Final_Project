<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php'; // student session

// Get logged-in student ID from session
$student_id = $_SESSION['name2']; 

// Fetch only resolved wellness requests with program info
$requestsResult = mysqli_query($conn, "
    SELECT wr.*, wp.program_name 
    FROM wellness_request wr
    INNER JOIN wellness_program wp ON wr.program_id = wp.program_id
    WHERE wr.student_id='$student_id' AND wr.outcome='Resolved'
    ORDER BY wr.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Wellness Report - UGHE</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  <style>
    .report-header {
      text-align: center;
      margin-bottom: 20px;
    }
    .report-header img {
      max-height: 80px;
      margin-bottom: 10px;
    }
    .report-header h2 {
      margin: 0;
      font-weight: bold;
    }
    .report-header p {
      margin: 0;
      font-size: 14px;
    }
  </style>
</head>
<body id="page-top">
  <div id="wrapper">
    <?php include "Includes/sidebar.php"; ?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include "Includes/topbar.php"; ?>

        <div class="container-fluid" id="container-wrapper">
          
          <!-- Report Header -->
          <div class="report-header">
            <img src="logo.jpeg" alt="UGHE Logo">
            <h2>Wellness Support </h2>
            <p>Date: <?php echo date("F j, Y"); ?></p>
          </div>

          <!-- Report Table -->
          <div class="card mb-4">
            <div class="card-header py-3">
            <center>  <h6 class="m-0 font-weight-bold text-primary">Resolved Wellness Requests</h6></center><br><br>
            </div>
            <div class="table-responsive p-3">
              <table class="table table-hover" id="dataTableHover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Program</th>
                    <th>Session Date</th>
                    <th>Type</th>
                    <th>Concern</th>
                    <th>Notes</th>
                    <th>Outcome</th>
                    <th>Created At</th>
                  </tr>
                </thead>
                <tbody>
                <?php 
                $sn = 1;
                if (mysqli_num_rows($requestsResult) > 0) {
                  while ($row = mysqli_fetch_assoc($requestsResult)) {
                    echo "<tr>
                            <td>{$sn}</td>
                            <td>".htmlspecialchars($row['program_name'])."</td>
                            <td>".$row['session_date']."</td>
                            <td>".$row['session_type']."</td>
                            <td>".htmlspecialchars($row['concern'])."</td>
                            <td>".htmlspecialchars($row['notes'])."</td>
                            <td>".$row['outcome']."</td>
                            <td>".$row['created_at']."</td>
                          </tr>";
                    $sn++;
                  }
                } else {
                  echo "<tr><td colspan='8' class='text-center'>No resolved wellness requests found.</td></tr>";
                }
                ?>
                </tbody>
              </table>
            </div>
          </div>

        </div>

      </div>
      <?php include "Includes/footer.php"; ?>
    </div>
  </div>

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>
  <script>
    $(document).ready(function () {
      $('#dataTableHover').DataTable();
    });
  </script>
</body>
</html>
