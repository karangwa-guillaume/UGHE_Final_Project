<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session.php';

//------------------------SAVE--------------------------------------------------

if(isset($_POST['save'])){
    
    $fId = $_POST['f_Id'];
    $fName = $_POST['fName'];
   
    $query = mysqli_query($conn,"SELECT * FROM department WHERE fName ='$fName' AND f_Id='$fId'");
    $ret = mysqli_fetch_array($query);

    if($ret > 0){ 
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>This Department Already Exists!</div>";
    }
    else{
        $query = mysqli_query($conn,"INSERT INTO department(f_Id, fName) VALUES('$fId', '$fName')");
        if ($query) {
            $statusMsg = "<div class='alert alert-success'  style='margin-right:700px;'>Created Successfully!</div>";
        }
        else {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//---------------------------------------EDIT-------------------------------------------------------------

if (isset($_GET['d_Id']) && isset($_GET['action']) && $_GET['action'] == "edit")
{
    $Id = $_GET['d_Id'];

    $query = mysqli_query($conn,"SELECT * FROM department WHERE d_Id ='$Id'");
    $row = mysqli_fetch_array($query);

    //------------UPDATE-----------------------------

    if(isset($_POST['update'])){
    
        $fId = $_POST['f_Id'];
        $fName = $_POST['fName'];
    
        $query = mysqli_query($conn,"UPDATE department SET f_Id='$fId', fName='$fName' WHERE d_Id='$Id'");

        if ($query) {
            echo "<script type = \"text/javascript\">
            window.location = (\"createdepartment.php\")
            </script>"; 
        }
        else {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//--------------------------------DELETE------------------------------------------------------------------

if (isset($_GET['d_Id']) && isset($_GET['action']) && $_GET['action'] == "delete")
{
    $Id= $_GET['d_Id'];

    $query = mysqli_query($conn,"DELETE FROM department WHERE d_Id='$Id'");

    if ($query == TRUE) {
        echo "<script type = \"text/javascript\">
        window.location = (\"createdepartment.php\")
        </script>";  
    }
    else {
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
  <link href="../logo.jpeg" rel="icon">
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
            <h1 class="h3 mb-0 text-gray-800">Create Department</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Create Department</li>
            </ol>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create Department</h6>
                    <?php echo $statusMsg; ?>
                </div>
                <div class="card-body">
                  <form method="post">
                    <div class="form-group row mb-3">
                        <div class="col-xl-6">
                            <label class="form-control-label">Faculty<span class="text-danger ml-2">*</span></label>
                            <select class="form-control" name="f_Id" required>
                                <option value="">-- Select Faculty --</option>
                                <?php
                                $facQuery = mysqli_query($conn, "SELECT * FROM faculty");
                                while($facRow = mysqli_fetch_assoc($facQuery)){
                                    $selected = ($facRow['f_Id'] == $row['f_Id']) ? 'selected' : '';
                                    echo "<option value='".$facRow['f_Id']."' $selected>".$facRow['fName']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-control-label">Department<span class="text-danger ml-2">*</span></label>
                            <input type="text" class="form-control" name="fName" value="<?php echo $row['fName'];?>" placeholder="Department Name" required>
                        </div>
                    </div>
                      <?php
                    if (isset($Id))
                    {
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
              <div class="row">
                <div class="col-lg-12">
                  <div class="card mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                      <h6 class="m-0 font-weight-bold text-primary">All Departments</h6>
                    </div>
                    <div class="table-responsive p-3">
                      <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                          <tr>
                            <th>#</th>
                            <th>Faculty Name</th>
                            <th>Department Name</th>
                            <th>Edit</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                          $query = "SELECT department.d_Id, faculty.fName AS facultyName, department.fName AS deptName 
                                    FROM department 
                                    INNER JOIN faculty ON department.f_Id = faculty.f_Id";
                          $rs = $conn->query($query);
                          $sn=0;
                          if($rs->num_rows > 0)
                          { 
                            while ($rows = $rs->fetch_assoc())
                            {
                              $sn++;
                              echo"
                                <tr>
                                  <td>".$sn."</td>
                                  <td>".$rows['facultyName']."</td>
                                  <td>".$rows['deptName']."</td>
                                  <td><a href='?action=edit&d_Id=".$rows['d_Id']."'><i class='fas fa-fw fa-edit'></i>Edit</a></td>
                                  <td><a href='?action=delete&d_Id=".$rows['d_Id']."' onclick=\"return confirm('Are you sure?');\"><i class='fas fa-fw fa-trash'></i>Delete</a></td>
                                </tr>";
                            }
                          }
                          else {
                            echo "<tr><td colspan='5'><div class='alert alert-danger'>No Record Found!</div></td></tr>";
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
        </div>
        <!---Container Fluid-->
      </div>
      <!-- Footer -->
       <?php include "Includes/footer.php";?>
      <!-- Footer -->
    </div>
  </div>

  <!-- Scroll to top -->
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
