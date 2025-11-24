<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session3.php'; // student session

$statusMsg = "";

// Get logged-in student ID from session
$student_id = $_SESSION['name3']; 

// Save new request
if (isset($_POST['save'])) {
    $program_id = mysqli_real_escape_string($conn, $_POST['program_id']);
    $session_date = mysqli_real_escape_string($conn, $_POST['session_date']);
    $session_type = mysqli_real_escape_string($conn, $_POST['session_type']);
    $concern = mysqli_real_escape_string($conn, $_POST['concern']);

    if (empty($program_id) || empty($session_date) || empty($concern)) {
        $statusMsg = "<div class='alert alert-danger'>Please fill all required fields!</div>";
    } else {
        $insertQuery = "INSERT INTO wellness_request (student_id, program_id, session_date, session_type, concern, outcome)
                        VALUES ('$student_id', '$program_id', '$session_date', '$session_type', '$concern', 'Ongoing')";
        if (mysqli_query($conn, $insertQuery)) {
            $statusMsg = "<div class='alert alert-success'>Wellness request submitted successfully!</div>";
        } else {
            $statusMsg = "<div class='alert alert-danger'>Error submitting request: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Fetch student requests
$requestsResult = mysqli_query($conn, "
    SELECT wr.*, wp.program_name 
    FROM wellness_request wr
    INNER JOIN wellness_program wp ON wr.program_id = wp.program_id
    WHERE wr.student_id='$student_id' 
    ORDER BY wr.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Wellness Support Request - UGHE</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
</head>
<body id="page-top">
  <div id="wrapper">
    <?php include "Includes/sidebar.php"; ?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include "Includes/topbar.php"; ?>

        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Request Wellness Support</h1>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">New Wellness Support Request</h6>
                  <?php echo $statusMsg; ?>
                </div>
                <div class="card-body">
                  <form method="post" autocomplete="off">
                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>Wellness Program <span class="text-danger">*</span></label>
                        <select class="form-control" name="program_id" required>
                          <option value="">-- Select Program --</option>
                          <?php
                          $programs = mysqli_query($conn, "SELECT * FROM wellness_program ORDER BY program_name ASC");
                          while($p = mysqli_fetch_assoc($programs)){
                            echo "<option value='".$p['program_id']."'>".$p['program_name']."</option>";
                          }
                          ?>
                        </select>
                      </div>
                      <div class="form-group col-md-6">
                        <label>Session Date <span class="text-danger">*</span></label>
                        <input type="datetime-local" class="form-control" name="session_date" required />
                      </div>
                    </div>

                    <div class="form-row">
                      <div class="form-group col-md-6">
                        <label>Session Type</label>
                        <select class="form-control" name="session_type">
                          <option value="Individual">Individual</option>
                          <option value="Group">Group</option>
                        </select>
                      </div>
                      <div class="form-group col-md-6">
                        <label>Concern <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="concern" rows="3" required></textarea>
                      </div>
                    </div>

                    <button type="submit" name="save" class="btn btn-primary">Submit Request</button>
                  </form>
                </div>
              </div>

              <div class="card mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Your Wellness Requests</h6>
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
                                <td>".$row['outcome']."</td>
                                <td>".$row['created_at']."</td>
                              </tr>";
                        $sn++;
                      }
                    } else {
                      echo "<tr><td colspan='7' class='text-center'>No wellness requests found.</td></tr>";
                    }
                    ?>
                    </tbody>
                  </table>
                </div>
              </div>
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
