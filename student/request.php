<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session3.php'; // Assuming session2 has student info

$statusMsg = "";

// Get logged-in student ID from session (adjust this as per your session)
$student_id = $_SESSION['name3']; 

if (isset($_POST['save'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $document_needed = mysqli_real_escape_string($conn, $_POST['document_needed']);
    $request_date = date("Y-m-d");

    if (empty($title) || empty($description) || empty($document_needed)) {
        $statusMsg = "<div class='alert alert-danger'>Please fill all required fields!</div>";
    } else {
        $insertQuery = "INSERT INTO document_request (student_id, title, description, document_needed, request_date, status, file)
                        VALUES ('$student_id', '$title', '$description', '$document_needed', '$request_date', 'Pending', NULL)";
        if (mysqli_query($conn, $insertQuery)) {
            $statusMsg = "<div class='alert alert-success'>Document request submitted successfully!</div>";
        } else {
            $statusMsg = "<div class='alert alert-danger'>Error submitting request: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Fetch student requests to display
$requestsResult = mysqli_query($conn, "SELECT * FROM document_request WHERE student_id='$student_id' ORDER BY request_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Document Request - UGHE</title>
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
            <h1 class="h3 mb-0 text-gray-800">Request Document</h1>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">New Document Request</h6>
                  <?php echo $statusMsg; ?>
                </div>
                <div class="card-body">
                  <form method="post" autocomplete="off">
                    <div class="form-group">
                      <label>Subject<span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="title" required />
                    </div>
                    <div class="form-group">
                      <label>Description <span class="text-danger">*</span></label>
                      <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                      <label>Document Needed <span class="text-danger">*</span></label>
                      <input type="text" class="form-control" name="document_needed" required />
                    </div>
                    <button type="submit" name="save" class="btn btn-primary">Submit Request</button>
                  </form>
                </div>
              </div>

              <div class="card mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Your Requests</h6>
                </div>
                <div class="table-responsive p-3">
                  <table class="table table-hover" id="dataTableHover">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Document Needed</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>File</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php 
                    $sn = 1;
                    if (mysqli_num_rows($requestsResult) > 0) {
                      while ($row = mysqli_fetch_assoc($requestsResult)) {
                        $fileLink = $row['file'] ? "<a href='docs/" . htmlspecialchars($row['file']) . "' target='_blank'>Download</a>" : "N/A";
                        echo "<tr>
                                <td>{$sn}</td>
                                <td>".htmlspecialchars($row['title'])."</td>
                                <td>".htmlspecialchars($row['description'])."</td>
                                <td>".htmlspecialchars($row['document_needed'])."</td>
                                <td>".$row['request_date']."</td>
                                <td>".$row['status']."</td>
                                <td>$fileLink</td>
                              </tr>";
                        $sn++;
                      }
                    } else {
                      echo "<tr><td colspan='7' class='text-center'>No document requests found.</td></tr>";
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
