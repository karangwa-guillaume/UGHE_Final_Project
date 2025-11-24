<?php
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php';

$statusMsg = "";
$dateToday = date("Y-m-d");

// School info for header
$schoolName = "UGHE";
$schoolLogo = "../logo.jpeg"; // Adjust path as needed
$schoolEmail = "info@ughe.rw";
$schoolPhone = "+250 788 123 456";
$schoolAddress = "P.O. Box 1234, Kigali, Rwanda";

// Fetch active session term
$sessionTerm = $conn->query("SELECT * FROM tblsessionterm WHERE isActive = '1' LIMIT 1")->fetch_assoc();

// Fetch students list for filter dropdown
$studentsResult = $conn->query("SELECT st_Id, firstName, lastName, admissionNumber FROM tblstudents ORDER BY lastName, firstName");

// Initialize filter inputs
$filterFrom = $_POST['from_date'] ?? '';
$filterTo = $_POST['to_date'] ?? '';
$filterStudent = isset($_POST['student']) ? intval($_POST['student']) : 0;

// Prepare WHERE conditions
$whereClauses = [];
$params = [];
$types = '';

if ($filterFrom) {
    $whereClauses[] = "dr.request_date >= ?";
    $params[] = $filterFrom;
    $types .= 's';
}
if ($filterTo) {
    $whereClauses[] = "dr.request_date <= ?";
    $params[] = $filterTo;
    $types .= 's';
}
if ($filterStudent) {
    $whereClauses[] = "dr.student_id = ?";
    $params[] = $filterStudent;
    $types .= 'i';
}

$whereSQL = '';
if (count($whereClauses) > 0) {
    $whereSQL = "WHERE " . implode(" AND ", $whereClauses);
}

// Query to fetch document requests
$sql = "
SELECT 
    dr.id,
    s.firstName, s.lastName, s.admissionNumber,
    dr.title, dr.description, dr.document_needed, dr.request_date, dr.status
FROM document_request dr
LEFT JOIN tblstudents s ON s.st_Id = dr.student_id
$whereSQL
ORDER BY dr.request_date DESC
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
  <title>Documents Request Report</title>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  <style>
    @media print {
      body * { visibility: hidden; }
      #printableReport, #printableReport * { visibility: visible; }
      #printableReport { position: absolute; left: 0; top: 0; width: 100%; }
      #printButton, #filterForm, a.btn { display: none !important; }
    }
    #reportHeader {
      margin-bottom: 30px;
      border-bottom: 2px solid #333;
      padding-bottom: 10px;
      display: flex;
      align-items: center;
    }
    #reportHeader .logo img {
      max-height: 100px;
      margin-right: 15px;
    }
    #reportHeader .school-info h2 {
      margin: 0;
      font-weight: 700;
      font-size: 22px;
    }
    #reportHeader .school-info p {
      margin: 2px 0;
      font-size: 14px;
    }
    #reportTitle { text-align: center; margin-bottom: 20px; font-weight: 700; font-size: 22px; text-transform: uppercase; }
    #reportCriteria { margin-bottom: 20px; font-size: 15px; font-style: italic; }
    #reportFooter { margin-top: 40px; border-top: 2px solid #333; padding-top: 10px; font-size: 14px; text-align: center; font-style: italic; color: #555; }
  </style>
</head>
<body id="page-top">
  <div id="wrapper">
    <?php include "Includes/sidebar.php"; ?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include "Includes/topbar.php"; ?>

        <div class="container-fluid" id="container-wrapper">
          <h1 class="h3 mb-4 text-gray-800">Document Request Report</h1>

          <!-- Filter form -->
          <form method="post" class="mb-4" id="filterForm">
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="from_date">From Date</label>
                <input type="date" name="from_date" id="from_date" value="<?php echo htmlspecialchars($filterFrom); ?>" class="form-control" />
              </div>
              <div class="form-group col-md-4">
                <label for="to_date">To Date</label>
                <input type="date" name="to_date" id="to_date" value="<?php echo htmlspecialchars($filterTo); ?>" class="form-control" />
              </div>
              <div class="form-group col-md-4">
                <label for="student">Select Student</label>
                <select name="student" id="student" class="form-control">
                  <option value="">-- All Students --</option>
                  <?php
                  $studentsResult->data_seek(0);
                  while ($stu = $studentsResult->fetch_assoc()) {
                      $selected = ($stu['st_Id'] == $filterStudent) ? "selected" : "";
                      $fullName = $stu['lastName'] . " " . $stu['firstName'] . " (" . $stu['admissionNumber'] . ")";
                      echo "<option value='{$stu['st_Id']}' $selected>$fullName</option>";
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
              <div class="logo">
                <img src="<?php echo $schoolLogo; ?>" alt="School Logo" />
              </div>
              <div class="school-info">
                <h2><?php echo htmlspecialchars($schoolName); ?></h2>
                <p>Email: <?php echo htmlspecialchars($schoolEmail); ?></p>
                <p>Phone: <?php echo htmlspecialchars($schoolPhone); ?></p>
                <p>Address: <?php echo htmlspecialchars($schoolAddress); ?></p>
              </div>
            </div>

            <div id="reportTitle">Document Request Report</div>

            <div id="reportCriteria">
              <strong>Report Criteria:</strong>
              <ul>
                <li>From Date: <?php echo $filterFrom ?: 'All'; ?></li>
                <li>To Date: <?php echo $filterTo ?: 'All'; ?></li>
                <li>Student: 
                  <?php 
                  if ($filterStudent) {
                    $stmtStu = $conn->prepare("SELECT lastName, firstName, admissionNumber FROM tblstudents WHERE st_Id = ?");
                    $stmtStu->bind_param('i', $filterStudent);
                    $stmtStu->execute();
                    $resStu = $stmtStu->get_result()->fetch_assoc();
                    echo $resStu ? htmlspecialchars($resStu['lastName'] . " " . $resStu['firstName'] . " (" . $resStu['admissionNumber'] . ")") : "Unknown Student";
                    $stmtStu->close();
                  } else {
                    echo "All Students";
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
                      <th>Title</th>
                      <th>Description</th>
                      <th>Document Needed</th>
                      <th>Request Date</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $count = 0;
                    while ($row = $result->fetch_assoc()) {
                        $count++;
                        echo "<tr>
                                <td>$count</td>
                                <td>".htmlspecialchars($row['lastName']." ".$row['firstName'])."</td>
                                <td>".htmlspecialchars($row['admissionNumber'])."</td>
                                <td>".htmlspecialchars($row['title'])."</td>
                                <td>".htmlspecialchars($row['description'])."</td>
                                <td>".htmlspecialchars($row['document_needed'])."</td>
                                <td>".htmlspecialchars($row['request_date'])."</td>
                                <td>".htmlspecialchars($row['status'])."</td>
                              </tr>";
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="alert alert-info">No document requests found.</div>
            <?php endif; ?>

            <div id="reportFooter">
              Prepared by: Administrator<br>
              Done at: <?php echo date("Y-m-d"); ?> <br><br>
              Official Report generated by UGHE MIS
            </div>
          </div>

        </div>
      </div>
      <?php include "Includes/footer.php"; ?>
    </div>
  </div>

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
</body>
</html>
