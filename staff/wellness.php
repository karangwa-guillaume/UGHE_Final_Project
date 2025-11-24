<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php'; // staff session

// Get logged-in staff ID
$staff_id = $_SESSION['name2']; 

// Check if staff owns any program
$ownProgramCheck = mysqli_query($conn, "SELECT program_id FROM wellness_program WHERE staff_id='$staff_id'");
$ownsProgram = mysqli_num_rows($ownProgramCheck) > 0;

// Handle update request
if (isset($_POST['update_request'])) {
    $request_id = mysqli_real_escape_string($conn, $_POST['request_id']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    $outcome = mysqli_real_escape_string($conn, $_POST['outcome']);

    $updateQuery = "UPDATE wellness_request 
                    SET notes='$notes',outcome='$outcome' 
                    WHERE session_id='$request_id'";
    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Request updated successfully!'); window.location.href='wellness.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error updating request: " . mysqli_error($conn) . "');</script>";
    }
}

// Fetch resolved + ongoing requests linked to staff programs
$requestsResult = mysqli_query($conn, "
    SELECT wr.*, wp.program_name, wp.staff_id as program_staff 
    FROM wellness_request wr
    INNER JOIN wellness_program wp ON wr.program_id = wp.program_id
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
            <h2>Wellness Support Requests</h2>
            <p>Date: <?php echo date("F j, Y"); ?></p>
          </div>

          <!-- Report Table -->
          <div class="card mb-4">
            <div class="card-header py-3">
              <center><h6 class="m-0 font-weight-bold text-primary">Wellness Requests</h6></center><br>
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
                    <?php if ($ownsProgram) echo "<th>Action</th>"; ?>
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
                            <td>".$row['created_at']."</td>";
                    
                    // Show manage button only if staff owns this program
                    if ($row['program_staff'] == $staff_id) {
                      echo "<td>
                              <button class='btn btn-sm btn-primary' data-toggle='modal' data-target='#manageModal{$row['session_id']}'>Manage</button>
                            </td>";
                    } elseif ($ownsProgram) {
                      echo "<td>-</td>";
                    }

                    echo "</tr>";

                    // Modal for this request
                    if ($row['program_staff'] == $staff_id) {
                      ?>
                      <div class="modal fade" id="manageModal<?php echo $row['session_id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <form method="post">
                              <div class="modal-header">
                                <h5 class="modal-title">Manage Wellness Request</h5>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                              </div>
                              <div class="modal-body">
                                <input type="hidden" name="request_id" value="<?php echo $row['session_id']; ?>">
                                <div class="form-group">
                                  <label>Notes</label>
                                  <textarea class="form-control" name="notes" rows="3"><?php echo htmlspecialchars($row['notes']); ?></textarea>
                                </div>
                                <div class="form-group">
                                  <label>Outcome</label>
                                  <select class="form-control" name="outcome">
                                    <option value="Ongoing" <?php if($row['outcome']=="Ongoing") echo "selected"; ?>>Ongoing</option>
                                    <option value="Resolved" <?php if($row['outcome']=="Resolved") echo "selected"; ?>>Resolved</option>
                                  </select>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="submit" name="update_request" class="btn btn-success">Save</button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                      <?php
                    }

                    $sn++;
                  }
                } else {
                  echo "<tr><td colspan='9' class='text-center'>No wellness requests found.</td></tr>";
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
