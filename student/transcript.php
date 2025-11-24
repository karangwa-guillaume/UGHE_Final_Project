<?php
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session3.php';

// School info
$schoolName = "UGHE";
$schoolLogo = "../logo.jpeg"; 
$schoolEmail = "info@ughe.rw";
$schoolPhone = "+250 788 123 456";
$schoolAddress = "P.O. Box 1234, Kigali, Rwanda";

// Get logged-in student ID
$student_id = isset($_SESSION['name3']) ? intval($_SESSION['name3']) : 0;

if ($student_id === 0) {
    die("No student is logged in. Please log in first.");
}

// Fetch student info with Class, Department, Faculty
$studentQuery = $conn->prepare("
    SELECT s.st_Id, s.firstName, s.lastName, s.admissionNumber,
           c.className, d.fName AS departmentName, f.fName AS facultyName
    FROM tblstudents s
    LEFT JOIN schedule sch ON sch.student_id = s.st_Id
    LEFT JOIN course co ON co.c_id = sch.c_id
    LEFT JOIN tblclass c ON c.class_Id = co.class_Id
    LEFT JOIN department d ON d.d_Id = c.d_id
    LEFT JOIN faculty f ON f.f_Id = d.f_Id
    WHERE s.st_Id = ?
    LIMIT 1
");
$studentQuery->bind_param("i", $student_id);
$studentQuery->execute();
$studentData = $studentQuery->get_result()->fetch_assoc();
$studentQuery->close();

if (!$studentData) {
    die("Student record not found.");
}

// Get filter for class
$filterClass = isset($_POST['class']) ? intval($_POST['class']) : 0;

// Fetch available classes for dropdown
$classResult = $conn->query("SELECT * FROM tblclass ORDER BY className ASC");

// Build transcript query
$sql = "
    SELECT c.cname, m.marks
    FROM marks m
    INNER JOIN course c ON c.c_id = m.c_id
    INNER JOIN tblclass cl ON cl.class_Id = c.class_Id
    WHERE m.st_Id = ?
";
$params = [$student_id];
$types = "i";

if ($filterClass) {
    $sql .= " AND cl.class_Id = ?";
    $params[] = $filterClass;
    $types .= "i";
}

$sql .= " ORDER BY c.cname ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Transcript</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  
<link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="../css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
  <div id="wrapper">
    <?php include "Includes/sidebar.php"; ?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include "Includes/topbar.php"; ?>

        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Transcript</h1>
          </div>

<style>
body { background: #f9f9f9; }
.transcript-container {
    background: #fff;
    padding: 30px;
    position: relative;
}
.watermark {
    position: absolute;
    top: 40%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    font-size: 60px;
    color: rgba(200, 200, 200, 0.3);
    font-weight: bold;
    white-space: nowrap;
    pointer-events: none;
    z-index: 0;
}
.transcript-header {
    display: flex;
    align-items: center;
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
    margin-bottom: 20px;
}
.transcript-header img {
    height: 100px;
    margin-right: 20px;
}
.transcript-footer {
    border-top: 2px solid #000;
    margin-top: 20px;
    padding-top: 10px;
    text-align: center;
    font-style: italic;
    font-size: 14px;
}
@media print {
    body * { visibility: hidden; }
    #printableTranscript, #printableTranscript * { visibility: visible; }
    #printableTranscript { position: absolute; left: 0; top: 0; width: 100%; }
    #printBtn, #filterForm, .sidebar, .topbar { display: none !important; }
}
</style>
</head>
<body id="page-top">

<!-- Page Wrapper -->
<div id="wrapper">

    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

        
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                  
                </div>

                <!-- Filter -->
                <form method="post" id="filterForm" class="form-inline mb-3">
                    <label for="class" class="mr-2">Class:</label>
                    <select name="class" id="class" class="form-control mr-2">
                        <option value="">-- All Classes --</option>
                        <?php while ($cl = $classResult->fetch_assoc()): ?>
                            <option value="<?php echo $cl['class_Id']; ?>" <?php if($filterClass == $cl['class_Id']) echo "selected"; ?>>
                                <?php echo htmlspecialchars($cl['className']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>

                <!-- Print Button -->
                <button id="printBtn" class="btn btn-success mb-3" onclick="window.print()">Print Transcript</button>

                <!-- Transcript -->
                <div id="printableTranscript" class="transcript-container shadow">
                    <div class="watermark">UNOFFICIAL TRANSCRIPT</div>
                    <div class="transcript-header">
                        <img src="<?php echo $schoolLogo; ?>" alt="Logo">
                        <div>
                            <h2><?php echo $schoolName; ?></h2>
                            <p><?php echo $schoolEmail; ?> | <?php echo $schoolPhone; ?></p>
                            <p><?php echo $schoolAddress; ?></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Date Issued:</strong> <?php echo date("Y-m-d"); ?></p>
                            <p><strong>Student Name:</strong> <?php echo htmlspecialchars($studentData['lastName'] . " " . $studentData['firstName']); ?></p>
                            <p><strong>Admission No:</strong> <?php echo htmlspecialchars($studentData['admissionNumber']); ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Class:</strong> <?php echo htmlspecialchars($studentData['className'] ?? 'N/A'); ?></p>
                            <p><strong>Department:</strong> <?php echo htmlspecialchars($studentData['departmentName'] ?? 'N/A'); ?></p>
                            <p><strong>Faculty:</strong> <?php echo htmlspecialchars($studentData['facultyName'] ?? 'N/A'); ?></p>
                        </div>
                    </div>

                    <?php if ($result->num_rows > 0): ?>
                    <table class="table table-bordered mt-4">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Course</th>
                                <th>Marks</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $count = 1; while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $count++; ?></td>
                                <td><?php echo htmlspecialchars($row['cname']); ?></td>
                                <td><?php echo htmlspecialchars($row['marks']); ?></td>
                                <td><?php echo ($row['marks'] < 50) ? 'Fail' : 'Pass'; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <?php else: ?>
                        <div class="alert alert-info mt-4">No transcript records found.</div>
                    <?php endif; ?>

                    <div class="transcript-footer">
                        This is an unofficial transcript generated by the UGHE MIS System.
                    </div>
                </div>
            </div>
            <!-- End Page Content -->

        </div>
        <!-- End Main Content -->

        <!-- Footer -->
        <?php include "Includes/footer.php"; ?>
        <!-- End Footer -->

    </div>
    <!-- End Content Wrapper -->

</div>
<!-- End Page Wrapper -->

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../js/sb-admin-2.min.js"></script>
</body>
</html>
