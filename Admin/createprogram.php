<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session.php';

//------------------------SAVE--------------------------------------------------

if(isset($_POST['save'])){
    
    $program_name = $_POST['program_name'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $staff_id = $_POST['staff_id'];
   
    $query = mysqli_query($conn,"SELECT * FROM wellness_program WHERE program_name ='$program_name' AND staff_id='$staff_id'");
    $ret = mysqli_fetch_array($query);

    if($ret > 0){ 
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>This Wellness Program Already Exists!</div>";
    }
    else{
        $query = mysqli_query($conn,"INSERT INTO wellness_program(program_name, description, start_date, end_date, staff_id) 
                                     VALUES('$program_name', '$description', '$start_date', '$end_date', '$staff_id')");
        if ($query) {
            $statusMsg = "<div class='alert alert-success'  style='margin-right:700px;'>Created Successfully!</div>";
        }
        else {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//---------------------------------------EDIT-------------------------------------------------------------

if (isset($_GET['program_id']) && isset($_GET['action']) && $_GET['action'] == "edit")
{
    $Id = $_GET['program_id'];

    $query = mysqli_query($conn,"SELECT * FROM wellness_program WHERE program_id ='$Id'");
    $row = mysqli_fetch_array($query);

    //------------UPDATE-----------------------------

    if(isset($_POST['update'])){
    
        $program_name = $_POST['program_name'];
        $description = $_POST['description'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $staff_id = $_POST['staff_id'];
    
        $query = mysqli_query($conn,"UPDATE wellness_program 
                                     SET program_name='$program_name', description='$description', start_date='$start_date', end_date='$end_date', staff_id='$staff_id' 
                                     WHERE program_id='$Id'");

        if ($query) {
            echo "<script type = \"text/javascript\">
            window.location = (\"createwellness.php\")
            </script>"; 
        }
        else {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//--------------------------------DELETE------------------------------------------------------------------

if (isset($_GET['program_id']) && isset($_GET['action']) && $_GET['action'] == "delete")
{
    $Id= $_GET['program_id'];

    $query = mysqli_query($conn,"DELETE FROM wellness_program WHERE program_id='$Id'");

    if ($query == TRUE) {
        echo "<script type = \"text/javascript\">
        window.location = (\"createwellness.php\")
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
            <h1 class="h3 mb-0 text-gray-800">Create Wellness Program</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Create Wellness Program</li>
            </ol>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create Wellness Program</h6>
                    <?php echo $statusMsg; ?>
                </div>
                <div class="card-body">
                  <form method="post">
                    <div class="form-group row mb-3">
                        <div class="col-xl-6">
                            <label class="form-control-label">Program Name<span class="text-danger ml-2">*</span></label>
                            <input type="text" class="form-control" name="program_name" value="<?php echo $row['program_name'];?>" placeholder="Program Name" required>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-control-label">Description</label>
                            <input type="text" class="form-control" name="description" value="<?php echo $row['description'];?>" placeholder="Program Description">
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        <div class="col-xl-6">
                            <label class="form-control-label">Start Date<span class="text-danger ml-2">*</span></label>
                            <input type="date" class="form-control" name="start_date" value="<?php echo $row['start_date'];?>" required>
                        </div>
                        <div class="col-xl-6">
                            <label class="form-control-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" value="<?php echo $row['end_date'];?>">
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        <div class="col-xl-12">
                            <label class="form-control-label">Facilitator (Staff)<span class="text-danger ml-2">*</span></label>
                            <select class="form-control" name="staff_id" required>
                                <option value="">-- Select Staff --</option>
                                <?php
                                $staffQuery = mysqli_query($conn, "SELECT * FROM tblstaff");
                                while($staffRow = mysqli_fetch_assoc($staffQuery)){
                                    $selected = ($staffRow['sf_Id'] == $row['staff_id']) ? 'selected' : '';
                                    echo "<option value='".$staffRow['sf_Id']."' $selected>".$staffRow['sfirstName']." ".$staffRow['slastName']." (".$staffRow['role'].")</option>";
                                }
                                ?>
                            </select>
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
                      <h6 class="m-0 font-weight-bold text-primary">All Wellness Programs</h6>
                    </div>
                    <div class="table-responsive p-3">
                      <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                          <tr>
                            <th>#</th>
                            <th>Program Name</th>
                            <th>Description</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Facilitator</th>
                            <th>Edit</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                          $query = "SELECT wp.program_id, wp.program_name, wp.description, wp.start_date, wp.end_date, 
                                           CONCAT(ts.sfirstName,' ',ts.slastName) AS staffName, ts.role 
                                    FROM wellness_program wp 
                                    INNER JOIN tblstaff ts ON wp.staff_id = ts.sf_Id";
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
                                  <td>".$rows['program_name']."</td>
                                  <td>".$rows['description']."</td>
                                  <td>".$rows['start_date']."</td>
                                  <td>".$rows['end_date']."</td>
                                  <td>".$rows['staffName']." (".$rows['role'].")</td>
                                  <td><a href='?action=edit&program_id=".$rows['program_id']."'><i class='fas fa-fw fa-edit'></i>Edit</a></td>
                                  <td><a href='?action=delete&program_id=".$rows['program_id']."' onclick=\"return confirm('Are you sure?');\"><i class='fas fa-fw fa-trash'></i>Delete</a></td>
                                </tr>";
                            }
                          }
                          else {
                            echo "<tr><td colspan='8'><div class='alert alert-danger'>No Record Found!</div></td></tr>";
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
