<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session3.php';

$statusMsg = "";
$st_Id = null;
$row = [
    'firstName' => '',
    'lastName' => '',
    'otherName' => '',
    'admissionNumber' => '',
    'email' => '',
    'password' => ''
];

//------------------------FUNCTION TO GENERATE ADMISSION NUMBER----------------------------------
function generateAdmissionNumber($conn) {
    $year = date("Y");
    $query = mysqli_query($conn, "SELECT admissionNumber FROM tblstudents WHERE admissionNumber LIKE '$year%' ORDER BY admissionNumber DESC LIMIT 1");
    if(mysqli_num_rows($query) > 0) {
        $last = mysqli_fetch_assoc($query)['admissionNumber'];
        $lastSerial = intval(substr($last, 4)); // Get last 4 digits
        $newSerial = str_pad($lastSerial + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $newSerial = "0001";
    }
    return $year . $newSerial;
}

// Pre-generate admission number for "create" mode
if (!isset($_GET['action']) || $_GET['action'] != "edit") {
    $row['admissionNumber'] = generateAdmissionNumber($conn);
}

//------------------------SAVE--------------------------------------------------
if(isset($_POST['save'])){
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $otherName = mysqli_real_escape_string($conn, $_POST['otherName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $dateCreated = date("Y-m-d");

    $admissionNumber = mysqli_real_escape_string($conn, $_POST['admissionNumber']);
   
    $query = mysqli_query($conn,"INSERT INTO tblstudents(firstName,lastName,otherName,admissionNumber,email,password,dateCreated) 
        VALUES('$firstName','$lastName','$otherName','$admissionNumber','$email','$password','$dateCreated')");

    if ($query) {
        $statusMsg = "<div class='alert alert-success' style='margin-right:700px;'>Created Successfully! Admission No: $admissionNumber</div>";
    }
    else{
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
    }
}

//--------------------EDIT------------------------------------------------------------
if (isset($_GET['st_Id']) && isset($_GET['action']) && $_GET['action'] == "edit")
{
    $st_Id = mysqli_real_escape_string($conn, $_GET['st_Id']);

    $query = mysqli_query($conn,"SELECT * FROM tblstudents WHERE st_Id ='$st_Id'");
    $fetched = mysqli_fetch_array($query);

    if($fetched){
        $row = [
            'firstName' => $fetched['firstName'],
            'lastName' => $fetched['lastName'],
            'otherName' => $fetched['otherName'],
            'admissionNumber' => $fetched['admissionNumber'],
            'email' => $fetched['email'],
            'password' => $fetched['password']
        ];
    }

    //------------UPDATE-----------------------------
    if(isset($_POST['update'])){
        $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
        $otherName = mysqli_real_escape_string($conn, $_POST['otherName']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $query = mysqli_query($conn,"UPDATE tblstudents 
            SET firstName='$firstName', lastName='$lastName', otherName='$otherName', 
                email='$email', password='$password'
            WHERE st_Id='$st_Id'");

        if ($query) {
            echo "<script type = \"text/javascript\">
            window.location = (\"createStudents.php\")
            </script>"; 
            exit;
        }
        else{
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//--------------------------------DELETE------------------------------------------------------------------
if (isset($_GET['st_Id']) && isset($_GET['action']) && $_GET['action'] == "delete")
{
    $st_Id = mysqli_real_escape_string($conn, $_GET['st_Id']);

    $query = mysqli_query($conn,"DELETE FROM tblstudents WHERE st_Id='$st_Id'");

    if ($query == TRUE) {
        echo "<script type = \"text/javascript\">
        window.location = (\"createStudents.php\")
        </script>";
        exit;
    }
    else{
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>"; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="img/logo/attnlg.jpg" rel="icon">
<?php include 'includes/title.php';?>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/ruang-admin.min.css" rel="stylesheet">
</head>

<body id="page-top">
  <div id="wrapper">
    <!-- Sidebar -->
      <?php include "Includes/sidebar.php";?>
    <!-- Sidebar -->
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
       <?php include "Includes/topbar.php";?>
        <!-- Topbar -->

        <!-- Container Fluid-->
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Create Students</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Create Students</li>
            </ol>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create Students</h6>
                    <?php echo $statusMsg; ?>
                </div>
                <div class="card-body">
                  <form method="post">
                   <div class="form-group row mb-3">
                        <div class="col-xl-6">
                        <label class="form-control-label">Firstname<span class="text-danger ml-2">*</span></label>
                        <input type="text" class="form-control" name="firstName" value="<?php echo htmlspecialchars($row['firstName']);?>" required>
                        </div>
                        <div class="col-xl-6">
                        <label class="form-control-label">Lastname<span class="text-danger ml-2">*</span></label>
                        <input type="text" class="form-control" name="lastName" value="<?php echo htmlspecialchars($row['lastName']);?>" required>
                        </div>
                    </div>
                     <div class="form-group row mb-3">
                        <div class="col-xl-6">
                        <label class="form-control-label">Other Name</label>
                        <input type="text" class="form-control" name="otherName" value="<?php echo htmlspecialchars($row['otherName']);?>">
                        </div>
                        <div class="col-xl-6">
                        <label class="form-control-label">Email<span class="text-danger ml-2">*</span></label>
                        <input type="email" class="form-control" required name="email" value="<?php echo htmlspecialchars($row['email']);?>">
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        <div class="col-xl-6">
                        <label class="form-control-label">Admission Number</label>
                        <input type="text" class="form-control" name="admissionNumber" value="<?php echo htmlspecialchars($row['admissionNumber']);?>" readonly>
                        </div>
                        <div class="col-xl-6">
                        <label class="form-control-label">Password<span class="text-danger ml-2">*</span></label>
                        <input type="password" class="form-control" required name="password" value="<?php echo htmlspecialchars($row['password']);?>">
                        </div>
                    </div>
                      <?php
                    if (!empty($st_Id)){
                    ?>
                    <button type="submit" name="update" class="btn btn-warning">Update</button>
                    <?php
                    } else {           
                    ?>
                    <button type="submit" name="save" class="btn btn-primary">Save</button>
                    <?php
                    }         
                    ?>
                  </form>
                </div>
              </div>

              <!-- Table -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">All Students</h6>
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Other Name</th>
                        <th>Admission No</th>
                        <th>Email</th>
                        <th>Date Created</th>
                        <th>Edit</th>
                        <th>Delete</th>
                      </tr>
                    </thead>
                    <tbody>
                  <?php
                      $query = "SELECT st_Id,firstName,lastName,otherName,admissionNumber,email,dateCreated FROM tblstudents";
                      $rs = $conn->query($query);
                      $sn=0;
                      if($rs->num_rows > 0){ 
                        while ($rows = $rs->fetch_assoc()){
                            $sn++;
                            echo"
                              <tr>
                                <td>".$sn."</td>
                                <td>".htmlspecialchars($rows['firstName'])."</td>
                                <td>".htmlspecialchars($rows['lastName'])."</td>
                                <td>".htmlspecialchars($rows['otherName'])."</td>
                                <td>".htmlspecialchars($rows['admissionNumber'])."</td>
                                <td>".htmlspecialchars($rows['email'])."</td>
                                <td>".htmlspecialchars($rows['dateCreated'])."</td>
                                <td><a href='?action=edit&st_Id=".$rows['st_Id']."'><i class='fas fa-fw fa-edit'></i></a></td>
                                <td><a href='?action=delete&st_Id=".$rows['st_Id']."' onclick=\"return confirm('Are you sure you want to delete this student?');\"><i class='fas fa-fw fa-trash'></i></a></td>
                              </tr>";
                        }
                      }
                      else{
                           echo "<tr><td colspan='9' class='text-center'>No Record Found!</td></tr>";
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
      <!-- Footer -->
       <?php include "Includes/footer.php";?>
    </div>
  </div>

  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
  <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>

  <script>
    $(document).ready(function () {
      $('#dataTableHover').DataTable();
    });
  </script>
</body>
</html>
