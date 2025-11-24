<?php 
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'Includes/dbcon.php';
session_start();

$msg = "";

if(isset($_POST['login']))
{
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $fetch_query = mysqli_query($conn, "SELECT * FROM tbladmin WHERE emailAddress = '$username' AND password = '$password'");
    $res = mysqli_num_rows($fetch_query);

    $fetch_query2 = mysqli_query($conn, "SELECT * FROM tblstaff WHERE semailAddress = '$username' AND spassword = '$password'");
    $res2 = mysqli_num_rows($fetch_query2);

    $fetch_query3 = mysqli_query($conn, "SELECT * FROM tblstudents WHERE email = '$username' AND password = '$password'");
    $res3 = mysqli_num_rows($fetch_query3);

    if($res > 0)
    {
        $data = mysqli_fetch_array($fetch_query);
        $_SESSION['name'] = $data['Id']; 
        header("Location: Admin/index.php");
        exit;
    }
    else if($res2 > 0)
    {
        $data2 = mysqli_fetch_array($fetch_query2);
        $_SESSION['name2'] = $data2['sf_Id']; 
        header("Location: staff/index.php");
        exit;
    }
    else if($res3 > 0)
    {
        $data3 = mysqli_fetch_array($fetch_query3);
        $_SESSION['name3'] = $data3['st_Id']; 
        header("Location: student/index.php");
        exit;
    }
    else
    {
        $msg = "Incorrect login details.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="logo.jpeg" rel="icon">
    <title>UGHE - Login</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="css/ruang-admin.min.css" rel="stylesheet">

</head>
 <style>
    :root{
      --ughe-red:#b41d1f;       /* brand red (hover for Home) */
      --bold-red:#e0001a;       /* default Login red */
      --bold-red-hover:#b30014; /* hover Login red */
    }

    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
    }
    header {
      background: #fff;
      color: #000;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #eee;
    }
    header img {
      height: 60px;
      margin-right: 15px;
    }
    header a {
      margin-right: 55px;
    }
    .brand {
      display: flex;
      align-items: center;
    }

    /* Header "Home" button: hover red */
    .header-btn{
      transition: background-color .2s ease, border-color .2s ease, color .2s ease;
    }
    .header-btn:hover,
    .header-btn:focus{
      background: var(--ughe-red) !important;
      border-color: var(--ughe-red) !important;
      color: #fff !important;
    }

    /* Login button: bold red + hover red */
    .btn-red{
      background: var(--bold-red) !important;
      border-color: var(--bold-red) !important;
      color: #fff !important;
      font-weight: 700;
      transition: background-color .2s ease, border-color .2s ease, color .2s ease;
    }
    .btn-red:hover,
    .btn-red:focus{
      background: var(--bold-red-hover) !important;
      border-color: var(--bold-red-hover) !important;
      color: #fff !important;
    }
  </style>
<body class="bg-gradient-login" style="background-image: url('bg.jpg'); background-size:cover; background-position:center;">
    <!-- HEADER -->
<header>
  <div class="brand">
    <img src="logo.jpeg" alt="Logo" />
    <h4 class="mb-0">MIS - UGHE</h4>
  </div>
  <div>
    <!-- Added header-btn for red hover -->
    <a href="index.php" class="btn btn-light btn-sm header-btn">Home</a>
  </div>
</header>

  <!-- MIDDLE SECTION -->
<div class="main-section"></div>

  <!-- Login Content -->
    <div class="container-login">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-12 col-md-9">
                <div class="card shadow-sm my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="login-form">
                                    <h5 align="center">MIS UGHE</h5>
                                    <div class="text-center">
                                        <img src="logo.jpeg" style="width:150px;height:60px" alt="UGHE">
                                        <br><br>
                                        <h1 class="h4 text-gray-900 mb-4">Login Form</h1>
                                    </div>

                                    <!-- Display error message here -->
                                    <?php if ($msg != ""): ?>
                                        <div class="alert alert-danger text-center"><?php echo $msg; ?></div>
                                    <?php endif; ?>

                                    <form class="user" method="post" action="">
                                        <div class="form-group">
                                            <input type="text" class="form-control" required name="username" id="exampleInputEmail" placeholder="Enter Email Address">
                                        </div>
                                        <div class="form-group">
                                            <input type="password" name="password" required class="form-control" id="exampleInputPassword" placeholder="Enter Password">
                                        </div>
                                        <div class="form-group">
                                            <div class="custom-control custom-checkbox small" style="line-height: 1.5rem;">
                                                <input type="checkbox" class="custom-control-input" id="customCheck">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <!-- Changed to bold red with red hover -->
                                            <input type="submit" class="btn btn-red w-100" value="Login" name="login" />
                                        </div>
                                    </form>

                                    <div class="text-center">
                                        <!-- additional links if needed -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Login Content -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/ruang-admin.min.js"></script>
</body>

</html>
