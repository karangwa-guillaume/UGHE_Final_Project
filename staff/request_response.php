<?php
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php'; // Assuming admin session check here

$statusMsg = "";

// Handle status update + file upload
if (isset($_POST['update_status'])) {
    $request_id = intval($_POST['request_id']);
    $status = $_POST['status'];

    if ($status == 'Accepted' && isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        // Upload file
        $uploadDir = '../student/docs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = basename($_FILES['file']['name']);
        $targetFilePath = $uploadDir . $fileName;

        // Move uploaded file
        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)) {
            // Update status and file name in DB
            $updateQuery = "UPDATE document_request SET status='$status', file='$fileName' WHERE id='$request_id'";
        } else {
            $statusMsg = "<div class='alert alert-danger'>Error uploading file.</div>";
        }
    } else {
        // Just update status and clear file if rejected
        if ($status == 'Rejected') {
            $updateQuery = "UPDATE document_request SET status='$status' WHERE id='$request_id'";
        } else {
            $statusMsg = "<div class='alert alert-danger'>Please upload a file when accepting a request.</div>";
        }
    }

    if (isset($updateQuery)) {
        if (mysqli_query($conn, $updateQuery)) {
            $statusMsg = "<div class='alert alert-success'>Request updated successfully.</div>";
        } else {
            $statusMsg = "<div class='alert alert-danger'>Error updating request: " . mysqli_error($conn) . "</div>";
        }
    }
}

// Fetch all requests with student info (adjust student table join if needed)
$query = "SELECT dr.*, s.firstName, s.lastName FROM document_request dr 
          INNER JOIN tblstudents s ON dr.student_id = s.st_Id ORDER BY dr.request_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Document Requests - Admin UGHE</title>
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
            <h1 class="h3 mb-0 text-gray-800">Document Requests Management</h1>
          </div>

          <?php echo $statusMsg; ?>

          <div class="card mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">All Document Requests</h6>
            </div>
            <div class="table-responsive p-3">
              <table class="table table-hover" id="dataTableHover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Document Needed</th>
                    <th>Request Date</th>
                    <th>Status</th>
                    <th>File</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php
                $sn = 1;
                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    $fileLink = $row['file'] ? "<a href='student/docs/" . htmlspecialchars($row['file']) . "' target='_blank'>Download</a>" : "N/A";

                    echo "<tr>
                            <td>$sn</td>
                            <td>".htmlspecialchars($row['firstName'] . " " . $row['lastName'])."</td>
                            <td>".htmlspecialchars($row['title'])."</td>
                            <td>".htmlspecialchars($row['description'])."</td>
                            <td>".htmlspecialchars($row['document_needed'])."</td>
                            <td>".$row['request_date']."</td>
                            <td>".$row['status']."</td>
                            <td>$fileLink</td>
                            <td>
                              <button class='btn btn-sm btn-primary' data-toggle='modal' data-target='#updateModal".$row['id']."'>Process request</button>

                              <!-- Modal -->
                              <div class='modal fade' id='updateModal".$row['id']."' tabindex='-1' role='dialog' aria-labelledby='updateModalLabel".$row['id']."' aria-hidden='true'>
                                <div class='modal-dialog' role='document'>
                                  <div class='modal-content'>
                                    <form method='post' enctype='multipart/form-data'>
                                      <div class='modal-header'>
                                        <h5 class='modal-title' id='updateModalLabel".$row['id']."'>Update Request Status</h5>
                                        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
                                          <span aria-hidden='true'>&times;</span>
                                        </button>
                                      </div>
                                      <div class='modal-body'>
                                        <input type='hidden' name='request_id' value='".$row['id']."' />
                                        <div class='form-group'>
                                          <label>Status</label>
                                          <select name='status' class='form-control' required>
                                            <option value='Pending' ".($row['status'] == 'Pending' ? 'selected' : '').">Pending</option>
                                            <option value='Accepted' ".($row['status'] == 'Accepted' ? 'selected' : '').">Accepted</option>
                                            <option value='Rejected' ".($row['status'] == 'Rejected' ? 'selected' : '').">Rejected</option>
                                          </select>
                                        </div>
                                        <div class='form-group'>
                                          <label>Upload Document (required if Accepted)</label>
                                          <input type='file' name='file' class='form-control-file' />
                                        </div>
                                      </div>
                                      <div class='modal-footer'>
                                        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
                                        <button type='submit' name='update_status' class='btn btn-primary'>Save changes</button>
                                      </div>
                                    </form>
                                  </div>
                                </div>
                              </div>
                            </td>
                          </tr>";
                    $sn++;
                  }
                } else {
                  echo "<tr><td colspan='9' class='text-center'>No document requests found.</td></tr>";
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
      $('.modal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
      });
    });
  </script>
</body>
</html>
