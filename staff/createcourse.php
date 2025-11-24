<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php';

$statusMsg = "";

//------------------------SAVE--------------------------------------------------
if(isset($_POST['save'])){
    $cname = $_POST['cname'];
    $class_Id = $_POST['class_Id'];
   
    $query = mysqli_query($conn,"SELECT * FROM course WHERE cname ='$cname' AND class_Id='$class_Id'");
    $ret = mysqli_fetch_array($query);

    if($ret > 0){ 
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>This Course for the selected Class Already Exists!</div>";
    }
    else{
        $query = mysqli_query($conn,"INSERT INTO course(cname, class_Id) VALUES('$cname', '$class_Id')");
        if ($query) {
            $statusMsg = "<div class='alert alert-success' style='margin-right:700px;'>Created Successfully!</div>";
        }
        else {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//---------------------------------------EDIT-------------------------------------------------------------
if (isset($_GET['c_id']) && isset($_GET['action']) && $_GET['action'] == "edit")
{
    $Id = $_GET['c_id'];
    $query = mysqli_query($conn,"SELECT * FROM course WHERE c_id ='$Id'");
    $row = mysqli_fetch_array($query);

    //------------UPDATE-----------------------------
    if(isset($_POST['update'])){
        $cname = $_POST['cname'];
        $class_Id = $_POST['class_Id'];

        $query = mysqli_query($conn,"UPDATE course SET cname='$cname', class_Id='$class_Id' WHERE c_id='$Id'");

        if ($query) {
            echo "<script type = \"text/javascript\">
            window.location = (\"createcourse.php\")
            </script>"; 
        }
        else {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//--------------------------------DELETE------------------------------------------------------------------
if (isset($_GET['c_id']) && isset($_GET['action']) && $_GET['action'] == "delete")
{
    $Id = $_GET['c_id'];

    $query = mysqli_query($conn,"DELETE FROM course WHERE c_id='$Id'");

    if ($query == TRUE) {
        echo "<script type = \"text/javascript\">
        window.location = (\"createcourse.php\")
        </script>";  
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
  <link href="../logo.jpeg" rel="icon">
  <?php include 'includes/title.php';?>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/ruang-admin.min.css" rel="stylesheet">
</head>

<body id="page-top">
  <div id="wrapper">
    <?php include "Includes/sidebar.php";?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include "Includes/topbar.php";?>
        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Create Course</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Create Course</li>
            </ol>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create Course</h6>
                  <?php echo $statusMsg; ?>
                </div>
                <div class="card-body">
                  <form method="post">
                    <div class="form-group row mb-3">
                        <div class="col-xl-6">
                            <label class="form-control-label">Course Name<span class="text-danger ml-2">*</span></label>
                            <input type="text" class="form-control" name="cname" value="<?php echo isset($row['cname']) ? $row['cname'] : ''; ?>" placeholder="Course Name">
                        </div>
                        <div class="col-xl-6">
                            <label class="form-control-label">Select Class<span class="text-danger ml-2">*</span></label>
                            <select class="form-control" name="class_Id" required>
                                <option value="">-- Select Class --</option>
                                <?php
                                $classQuery = mysqli_query($conn, "SELECT * FROM tblclass");
                                while ($classRow = mysqli_fetch_assoc($classQuery)) {
                                    $selected = (isset($row['class_Id']) && $row['class_Id'] == $classRow['class_Id']) ? 'selected' : '';
                                    echo "<option value='".$classRow['class_Id']."' $selected>".$classRow['className']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <?php
                    if (isset($Id) && isset($_GET['action']) && $_GET['action'] == "edit")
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

              <div class="row">
                <div class="col-lg-12">
                  <div class="card mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                      <h6 class="m-0 font-weight-bold text-primary">All Courses</h6>
                    </div>
                    <div class="table-responsive p-3">
                      <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                        <thead class="thead-light">
                          <tr>
                            <th>#</th>
                            <th>Course Name</th>
                            <th>Class Name</th>
                            <th>Edit</th>
                            <th>Delete</th>
                          </tr>
                        </thead>
                        <tbody>
                        <?php
                          $query = "SELECT course.*, tblclass.className 
                                    FROM course 
                                    INNER JOIN tblclass ON course.c_id = tblclass.class_Id";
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
                                  <td>".$rows['cname']."</td>
                                  <td>".$rows['className']."</td>
                                  <td><a href='?action=edit&c_id=".$rows['c_id']."'><i class='fas fa-fw fa-edit'></i>Edit</a></td>
                                  <td><a href='?action=delete&c_id=".$rows['c_id']."' onclick=\"return confirm('Are you sure you want to delete this course?');\"><i class='fas fa-fw fa-trash'></i>Delete</a></td>
                                </tr>";
                            }
                          }
                          else
                          {
                              echo "<tr><td colspan='5'><div class='alert alert-danger' role='alert'>No Record Found!</div></td></tr>";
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
      </div>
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
