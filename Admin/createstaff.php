<?php 
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session.php';

//------------------------SAVE STAFF--------------------------------------------------

if(isset($_POST['save'])){
    
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $emailAddress = $_POST['emailAddress'];
    $phoneNo = $_POST['phoneNo'];
    $role = $_POST['role'];
    $dateCreated = date("Y-m-d");
   
    $query = mysqli_query($conn,"SELECT * FROM tblstaff WHERE semailAddress ='$emailAddress'");
    $ret = mysqli_fetch_array($query);

    $defaultPass = "12345";
   

    if($ret > 0){ 
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>This Email Address Already Exists!</div>";
    }
    else{
        $query = mysqli_query($conn,"INSERT INTO tblstaff(sfirstName,slastName,semailAddress,spassword,sphoneNo,role,dateCreated) 
        VALUES('$firstName','$lastName','$emailAddress','$defaultPass','$phoneNo','$role','$dateCreated')");

        if ($query) {
            $statusMsg = "<div class='alert alert-success'  style='margin-right:700px;'>Staff Created Successfully!</div>";
        }
        else{
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//---------------------------------------EDIT STAFF-------------------------------------------------------------

if (isset($_GET['sf_Id']) && isset($_GET['action']) && $_GET['action'] == "edit")
{
    $sf_Id= $_GET['sf_Id'];
    $query=mysqli_query($conn,"SELECT * FROM tblstaff WHERE sf_Id ='$sf_Id'");
    $row=mysqli_fetch_array($query);

    if(isset($_POST['update'])){
    
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $emailAddress = $_POST['emailAddress'];
        $phoneNo = $_POST['phoneNo'];
        $role = $_POST['role'];

        $query=mysqli_query($conn,"UPDATE tblstaff SET sfirstName='$firstName', slastName='$lastName',
        semailAddress='$emailAddress', sphoneNo='$phoneNo', role='$role'
        WHERE sf_Id='$sf_Id'");
        
        if ($query) {
            echo "<script type = \"text/javascript\">
            window.location = (\"createstaff.php\")
            </script>"; 
        }
        else{
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>An error Occurred!</div>";
        }
    }
}

//--------------------------------DELETE STAFF------------------------------------------------------------------

if (isset($_GET['sf_Id']) && isset($_GET['action']) && $_GET['action'] == "delete")
{
    $sf_Id= $_GET['sf_Id'];

    $query = mysqli_query($conn,"DELETE FROM tblstaff WHERE sf_Id='$sf_Id'");

    if ($query == TRUE) {
        echo "<script type = \"text/javascript\">
        window.location = (\"createstaff.php\")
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
            <h1 class="h3 mb-0 text-gray-800">Create Staff</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Create Staff</li>
            </ol>
          </div>

          <div class="row">
            <div class="col-lg-12">
              <!-- Form Basic -->
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Create Staff</h6>
                    <?php echo $statusMsg; ?>
                </div>
                <div class="card-body">
                  <form method="post">
                   <div class="form-group row mb-3">
                        <div class="col-xl-6">
                        <label>Firstname<span class="text-danger ml-2">*</span></label>
                        <input type="text" class="form-control" required name="firstName" value="<?php echo $row['sfirstName'];?>" >
                        </div>
                        <div class="col-xl-6">
                        <label>Lastname<span class="text-danger ml-2">*</span></label>
                        <input type="text" class="form-control" required name="lastName" value="<?php echo $row['slastName'];?>" >
                        </div>
                    </div>
                     <div class="form-group row mb-3">
                        <div class="col-xl-6">
                        <label>Email Address<span class="text-danger ml-2">*</span></label>
                        <input type="email" class="form-control" required name="emailAddress" value="<?php echo $row['semailAddress'];?>" >
                        </div>
                        <div class="col-xl-6">
                        <label>Phone No<span class="text-danger ml-2">*</span></label>
                        <input type="text" class="form-control" name="phoneNo" value="<?php echo $row['sphoneNo'];?>" >
                        </div>
                    </div>
                    <div class="form-group row mb-3">
                        <div class="col-xl-6">
                        <label>Role<span class="text-danger ml-2">*</span></label>
                        <select name="role" class="form-control" required>
                          <option value="">--Select Role--</option>
                          <option value="Lecturer" <?php if($row['role']=="Lecturer") echo "selected"; ?>>Lecturer</option>
                          <option value="HOD" <?php if($row['role']=="HOD") echo "selected"; ?>>HOD</option>
                          <option value="Wellness" <?php if($row['role']=="Wellness") echo "selected"; ?>>Wellness</option>
                           <option value="Finance" <?php if($row['role']=="Finance") echo "selected"; ?>>Finance</option>
                            <option value="Register" <?php if($row['role']=="Register") echo "selected"; ?>>Register</option>
                        </select>
                        </div>
                    </div>

                    <?php
                    if (isset($sf_Id)){
                        echo '<button type="submit" name="update" class="btn btn-warning">Update</button>';
                    } else {           
                        echo '<button type="submit" name="save" class="btn btn-primary">Save</button>';
                    }         
                    ?>
                  </form>
                </div>
              </div>

              <!-- Staff Table -->
              <div class="card mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">All Staff</h6>
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone No</th>
                        <th>Role</th>
                        <th>Date Created</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                      $query = "SELECT * FROM tblstaff ORDER BY sf_Id DESC";
                      $rs = $conn->query($query);
                      $sn=0;
                      if($rs->num_rows > 0){
                        while ($rows = $rs->fetch_assoc()){
                            $sn++;
                            echo"
                              <tr>
                                <td>".$sn."</td>
                                <td>".$rows['sfirstName']."</td>
                                <td>".$rows['slastName']."</td>
                                <td>".$rows['semailAddress']."</td>
                                <td>".$rows['sphoneNo']."</td>
                                <td>".$rows['role']."</td>
                                <td>".$rows['dateCreated']."</td>
                                <td>
                                  <a href='?action=edit&sf_Id=".$rows['sf_Id']."'><i class='fas fa-fw fa-edit'></i></a> |
                                  <a href='?action=delete&sf_Id=".$rows['sf_Id']."' onclick=\"return confirm('Are you sure?')\"><i class='fas fa-fw fa-trash'></i></a>
                                </td>
                              </tr>";
                        }
                      } else {
                        echo "<tr><td colspan='8' class='text-center'>No Staff Found</td></tr>";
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
