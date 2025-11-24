<?php
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session3.php';

$statusMsg = "";
$dateToday = date("Y-m-d");

// School info for header
$schoolName = "UGHE";
$schoolLogo = "../logo.jpeg"; // Adjust path as needed
$schoolEmail = "info@ughe.rw";
$schoolPhone = "+250 788 123 456";
$schoolAddress = "P.O. Box 1234, Kigali, Rwanda";

// Fetch active session term - not necessarily needed here, but for consistency
$sessionTerm = $conn->query("SELECT * FROM tblsessionterm WHERE isActive = '1' LIMIT 1")->fetch_assoc();

// Fetch courses list for filter dropdown
$coursesResult = $conn->query("SELECT c_id, cname FROM course ORDER BY cname ASC");

// Fetch students list for filter dropdown
$studentsResult = $conn->query("SELECT st_Id, firstName, lastName, admissionNumber FROM tblstudents ORDER BY lastName, firstName");

// Initialize filter inputs
$filterFrom = $_POST['from_date'] ?? '';
$filterTo = $_POST['to_date'] ?? '';
$filterStudent = isset($_POST['student']) ? intval($_POST['student']) : 0;
$filterCourse = isset($_POST['course']) ? intval($_POST['course']) : 0;

// Prepare WHERE conditions using OR logic
$whereClauses = [];
$params = [];  // to avoid SQL injection, use prepared statements
$types = '';

if ($filterFrom) {
    $whereClauses[] = "dateTimeTaken >= ?";
    $params[] = $filterFrom;
    $types .= 's';
}
if ($filterTo) {
    $whereClauses[] = "dateTimeTaken <= ?";
    $params[] = $filterTo;
    $types .= 's';
}
if ($filterStudent) {
    $whereClauses[] = "a.st_Id = ?";
    $params[] = $filterStudent;
    $types .= 'i';
}
if ($filterCourse) {
    $whereClauses[] = "a.c_id = ?";
    $params[] = $filterCourse;
    $types .= 'i';
}

// Because you want OR logic, join with OR if at least one filter
$whereSQL = '';
if (count($whereClauses) > 0) {
    $whereSQL = "WHERE " . implode(" OR ", $whereClauses);
}

// Query to fetch attendance records with student and course info
$sql = "
SELECT 
    a.st_Id, 
    s.firstName, s.lastName, s.admissionNumber,
    a.c_id,
    c.cname,
    COUNT(CASE WHEN a.attend_status = '1' THEN 1 END) AS present_days,
    COUNT(a.dateTimeTaken) AS total_days
FROM tblattendance a
LEFT JOIN tblstudents s ON s.st_Id = a.st_Id
LEFT JOIN course c ON c.c_id = a.c_id
$whereSQL
GROUP BY a.st_Id, a.c_id
ORDER BY c.cname, s.lastName, s.firstName
";

$stmt = $conn->prepare($sql);

if ($stmt) {
    if (count($params) > 0) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    die("SQL Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Attendance Report</title>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  <style>
    /* Print styles */
    @media print {
      body * {
        visibility: hidden;
      }

      #printableReport, #printableReport * {
        visibility: visible;
      }

      #printableReport {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
      }

      /* Hide buttons on print */
      #printButton, #filterForm, a.btn {
        display: none !important;
      }
    }

    /* Report header styles */
    #reportHeader {
      margin-bottom: 30px;
      border-bottom: 2px solid #333;
      padding-bottom: 10px;
      display: flex;
      align-items: center;
      gap: 20px;
    }
    #reportHeader img {
      max-height: 120px;
      max-width: 150px;
    }
    #reportHeader .school-info {
      line-height: 1.2;
    }
    #reportHeader .school-info h2 {
      margin: 0;
      font-weight: 700;
      font-size: 24px;
    }
    #reportHeader .school-info p {
      margin: 2px 0;
      font-size: 14px;
    }

    #reportTitle {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 700;
      font-size: 22px;
      text-transform: uppercase;
    }

    #reportCriteria {
      margin-bottom: 20px;
      font-size: 15px;
      font-style: italic;
    }

    #reportFooter {
      margin-top: 40px;
      border-top: 2px solid #333;
      padding-top: 10px;
      font-size: 14px;
      text-align: center;
      font-style: italic;
      color: #555;
    }
  </style>
</head>

<body id="page-top">
  <div id="wrapper">
    <!-- Sidebar -->
    <?php include "Includes/sidebar.php"; ?>
    <!-- Sidebar -->

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
        <?php include "Includes/topbar.php"; ?>
        <!-- Topbar -->

        <div class="container-fluid" id="container-wrapper">
          <h1 class="h3 mb-4 text-gray-800">Attendance Report</h1>

          <!-- Filter form -->
          <form method="post" class="mb-4" id="filterForm">
            <div class="form-row">
              <div class="form-group col-md-3">
                <label for="from_date">From Date</label>
                <input type="date" name="from_date" id="from_date" value="<?php echo htmlspecialchars($filterFrom); ?>" class="form-control" />
              </div>
              <div class="form-group col-md-3">
                <label for="to_date">To Date</label>
                <input type="date" name="to_date" id="to_date" value="<?php echo htmlspecialchars($filterTo); ?>" class="form-control" />
              </div>
              <div class="form-group col-md-3">
                <label for="student">Select Student</label>
                <select name="student" id="student" class="form-control">
                  <option value="">-- All Students --</option>
                  <?php
                  while ($stu = $studentsResult->fetch_assoc()) {
                      $selected = ($stu['st_Id'] == $filterStudent) ? "selected" : "";
                      $fullName = $stu['lastName'] . " " . $stu['firstName'] . " (" . $stu['admissionNumber'] . ")";
                      echo "<option value='{$stu['st_Id']}' $selected>$fullName</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="form-group col-md-3">
                <label for="course">Select Course</label>
                <select name="course" id="course" class="form-control">
                  <option value="">-- All Courses --</option>
                  <?php
                  $coursesResult->data_seek(0);
                  while ($course = $coursesResult->fetch_assoc()) {
                      $selected = ($course['c_id'] == $filterCourse) ? "selected" : "";
                      echo "<option value='{$course['c_id']}' $selected>" . htmlspecialchars($course['cname']) . "</option>";
                  }
                  ?>
                </select>
              </div>
            </div>

            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary">Reset</a>
          </form>

          <!-- Print button -->
          <button id="printButton" class="btn btn-success mb-3" onclick="window.print();">
            <i class="fas fa-print"></i> Print Report
          </button>

          <!-- Printable report -->
          <div id="printableReport">
            <div id="reportHeader">
              <img src="<?php echo $schoolLogo; ?>" alt="School Logo" />
              <div class="school-info">
                <h2><?php echo htmlspecialchars($schoolName); ?></h2>
                <p>Email: <?php echo htmlspecialchars($schoolEmail); ?></p>
                <p>Phone: <?php echo htmlspecialchars($schoolPhone); ?></p>
                <p>Address: <?php echo htmlspecialchars($schoolAddress); ?></p>
              </div>
            </div>

            <div id="reportTitle">Attendance Report</div>

            <div id="reportCriteria">
              <strong>Report Criteria:</strong>
              <ul>
                <li>From Date: <?php echo $filterFrom ?: 'All'; ?></li>
                <li>To Date: <?php echo $filterTo ?: 'All'; ?></li>
                <li>Student: 
                  <?php 
                  if ($filterStudent) {
                    // Fetch student name for display
                    $stmtStu = $conn->prepare("SELECT lastName, firstName, admissionNumber FROM tblstudents WHERE st_Id = ?");
                    $stmtStu->bind_param('i', $filterStudent);
                    $stmtStu->execute();
                    $resStu = $stmtStu->get_result()->fetch_assoc();
                    if ($resStu) {
                      echo htmlspecialchars($resStu['lastName'] . " " . $resStu['firstName'] . " (" . $resStu['admissionNumber'] . ")");
                    } else {
                      echo "Unknown Student";
                    }
                    $stmtStu->close();
                  } else {
                    echo "All Students";
                  }
                  ?>
                </li>
                <li>Course: 
                  <?php
                  if ($filterCourse) {
                    $stmtCourse = $conn->prepare("SELECT cname FROM course WHERE c_id = ?");
                    $stmtCourse->bind_param('i', $filterCourse);
                    $stmtCourse->execute();
                    $resCourse = $stmtCourse->get_result()->fetch_assoc();
                    if ($resCourse) {
                      echo htmlspecialchars($resCourse['cname']);
                    } else {
                      echo "Unknown Course";
                    }
                    $stmtCourse->close();
                  } else {
                    echo "All Courses";
                  }
                  ?>
                </li>
                <li>Report Date: <?php echo date("Y-m-d H:i:s"); ?></li>
              </ul>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead class="thead-light">
                    <tr>
                      <th>#</th>
                      <th>Student Name</th>
                      <th>Admission No</th>
                      <th>Course</th>
                      <th>Attendance</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $count = 0;
                    while ($row = $result->fetch_assoc()) {
                        $count++;
                        $studentName = htmlspecialchars($row['lastName'] . " " . $row['firstName']);
                        $admissionNo = htmlspecialchars($row['admissionNumber']);
                        $courseName = htmlspecialchars($row['cname']);
                        $present = intval($row['present_days']);
                        $total = intval($row['total_days']);

                        echo "<tr>
                                <td>$count</td>
                                <td>$studentName</td>
                                <td>$admissionNo</td>
                                <td>$courseName</td>
                                <td>$present / $total</td>
                              </tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="alert alert-info">No attendance records found.</div>
            <?php endif; ?>

            <div id="reportFooter">
              Official Report generated by UGHE MIS
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->
      </div>
      <!-- End of Main Content -->

      <!-- Footer -->
      <?php include "Includes/footer.php"; ?>
      <!-- End of Footer -->
    </div>
    <!-- End of Content Wrapper -->
  </div>
  <!-- End of Page Wrapper -->

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>

</body>

</html>
