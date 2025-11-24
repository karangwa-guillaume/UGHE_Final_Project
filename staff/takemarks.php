
<?php
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php';  // Assuming this manages logged-in user and session

$statusMsg = "";
$dateToday = date("Y-m-d");

// Fetch active session term (not used currently but kept for consistency)
$sessionTerm = $conn->query("SELECT * FROM tblsessionterm WHERE isActive = '1' LIMIT 1")->fetch_assoc();

// POST handler: Save marks
if (isset($_POST['save_marks'])) {
    $course_id = intval($_POST['course']);
    $marksInput = $_POST['marks'] ?? []; // array format: marks[student_id] = mark_value

    if (!$course_id) {
        $statusMsg = "<div class='alert alert-danger'>Please select a course.</div>";
    } else {
        foreach ($marksInput as $stId => $markValue) {
            $markValue = trim($markValue);
            if ($markValue === '') {
                // Optionally skip empty marks (or you can store as 0 or NULL)
                continue;
            }

            // Sanitize markValue - allow numbers and possibly decimal points only
            if (!preg_match('/^\d+(\.\d+)?$/', $markValue)) {
                // Invalid mark input - skip or handle error
                continue;
            }

            // Check if record exists for this student/course/date
            $chk = $conn->query("SELECT mark_id FROM marks WHERE st_Id = $stId AND c_id = $course_id AND dateTimeTaken = '$dateToday'");
            if ($chk->num_rows > 0) {
                // Update existing
                $conn->query("UPDATE marks SET marks = '$markValue' WHERE st_Id = $stId AND c_id = $course_id AND dateTimeTaken = '$dateToday'");
            } else {
                // Insert new
                $conn->query("INSERT INTO marks (st_Id, c_id, marks, dateTimeTaken) VALUES ($stId, $course_id, '$markValue', '$dateToday')");
            }
        }
        $statusMsg = "<div class='alert alert-success'>Marks saved successfully.</div>";
    }
}

// POST handler: Delete marks for a selected course and date
if (isset($_POST['delete_marks'])) {
    $course_id = intval($_POST['course']);
    if ($course_id) {
        $conn->query("DELETE FROM marks WHERE c_id = $course_id AND dateTimeTaken = '$dateToday'");
        $statusMsg = "<div class='alert alert-success'>Marks deleted successfully for today.</div>";
    } else {
        $statusMsg = "<div class='alert alert-danger'>Select a course to delete marks.</div>";
    }
}

// Get courses for dropdown
$coursesResult = $conn->query("SELECT course.c_id, course.cname, tblclass.className, tblstaff.sfirstName, tblstaff.slastName, department.fName AS deptName
    FROM course
    LEFT JOIN tblclass ON course.class_Id = tblclass.class_Id
    LEFT JOIN schedule ON schedule.c_id = course.c_id
    LEFT JOIN tblstaff ON tblstaff.sf_Id = schedule.staff_id
    LEFT JOIN department ON department.d_Id = tblclass.d_id
    GROUP BY course.c_id");

// If a course is selected (either via POST or GET), load students linked via schedule
$selectedCourseId = isset($_POST['course']) ? intval($_POST['course']) : 0;
$students = [];
$courseInfo = null;
$lecturerName = "";
$className = "";
$deptName = "";

// If course selected, fetch info and students
if ($selectedCourseId) {
    // Fetch course info with class, lecturer, department
    $courseInfoSql = "SELECT course.cname, tblclass.className, tblstaff.sfirstName, tblstaff.slastName, department.fName AS deptName
        FROM course
        LEFT JOIN tblclass ON course.class_Id = tblclass.class_Id
        LEFT JOIN schedule ON schedule.c_id = course.c_id
        LEFT JOIN tblstaff ON tblstaff.sf_Id = schedule.staff_id
        LEFT JOIN department ON department.d_Id = tblclass.d_id
        WHERE course.c_id = $selectedCourseId
        LIMIT 1";
    $courseInfo = $conn->query($courseInfoSql)->fetch_assoc();

    if ($courseInfo) {
        $className = $courseInfo['className'];
        $lecturerName = trim($courseInfo['sfirstName'] . ' ' . $courseInfo['slastName']);
        $deptName = $courseInfo['deptName'];
    }

    // Fetch students assigned to this course via schedule table
    $studentSql = "SELECT DISTINCT tblstudents.st_Id, tblstudents.firstName, tblstudents.lastName, tblstudents.otherName, tblstudents.admissionNumber
        FROM schedule
        INNER JOIN tblstudents ON tblstudents.st_Id = schedule.student_id
        WHERE schedule.c_id = $selectedCourseId
        ORDER BY tblstudents.lastName, tblstudents.firstName";
    $studentResult = $conn->query($studentSql);

    while ($row = $studentResult->fetch_assoc()) {
        $students[] = $row;
    }

    // Fetch marks records for today and this course, keyed by student id
    $marksRecords = [];
    $markRes = $conn->query("SELECT * FROM marks WHERE c_id = $selectedCourseId AND dateTimeTaken = '$dateToday'");
    while ($mark = $markRes->fetch_assoc()) {
        $marksRecords[$mark['st_Id']] = $mark['marks'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Marks Entry Management</title>
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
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
          <h1 class="h3 mb-4 text-gray-800">Enter Marks - <?php echo date("M d, Y"); ?></h1>

          <?php echo $statusMsg; ?>

          <form method="post" id="courseSelectionForm" class="mb-4">
            <div class="form-group row">
              <label for="course" class="col-sm-2 col-form-label font-weight-bold">Select Course</label>
              <div class="col-sm-6">
                <select name="course" id="course" class="form-control" onchange="document.getElementById('courseSelectionForm').submit();" required>
                  <option value="">-- Select Course --</option>
                  <?php
                  while ($course = $coursesResult->fetch_assoc()) {
                      $selected = ($course['c_id'] == $selectedCourseId) ? "selected" : "";
                      echo "<option value='{$course['c_id']}' $selected>{$course['cname']} | Class: {$course['className']} | Lecturer: {$course['sfirstName']} {$course['slastName']} | Dept: {$course['deptName']}</option>";
                  }
                  ?>
                </select>
              </div>
            </div>
          </form>

          <?php if ($selectedCourseId && count($students) > 0): ?>
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h5 class="m-0 font-weight-bold text-primary">
                Course: <?php echo htmlspecialchars($courseInfo['cname']); ?> |
                Class: <?php echo htmlspecialchars($className); ?> |
                Lecturer: <?php echo htmlspecialchars($lecturerName); ?> |
                Department: <?php echo htmlspecialchars($deptName); ?>
              </h5>
            </div>
            <div class="card-body">
              <form method="post">
                <input type="hidden" name="course" value="<?php echo $selectedCourseId; ?>">
                <table class="table table-bordered table-hover">
                  <thead class="thead-light">
                    <tr>
                      <th>#</th>
                      <th>Admission No</th>
                      <th>Full Name</th>
                      <th>Marks</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $count = 0;
                    foreach ($students as $student) {
                        $count++;
                        $stId = $student['st_Id'];
                        $fullName = trim($student['firstName'] . " " . $student['lastName'] . " " . $student['otherName']);
                        $admissionNo = $student['admissionNumber'];

                        // Pre-fill mark if exists
                        $markValue = isset($marksRecords[$stId]) ? htmlspecialchars($marksRecords[$stId]) : '';
                        
                        echo "<tr>
                            <td>$count</td>
                            <td>{$admissionNo}</td>
                            <td>{$fullName}</td>
                            <td>
                              <input type='text' name='marks[$stId]' value='$markValue' class='form-control' placeholder='Enter marks' pattern='\\d+(\\.\\d+)?' title='Please enter a valid number' required>
                            </td>
                        </tr>";
                    }
                    ?>
                  </tbody>
                </table>
                <button type="submit" name="save_marks" class="btn btn-primary">Save Marks</button>
                <button type="submit" name="delete_marks" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete today\'s marks for this course?');">Delete Marks</button>
              </form>
            </div>
          </div>
          <?php elseif ($selectedCourseId): ?>
          <div class="alert alert-warning">No students found for this course.</div>
          <?php endif; ?>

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

  <!-- Scripts -->
  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>

</body>

</html>
