<?php
error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php';  // Assuming this manages logged-in user and session

$statusMsg = "";
$dateToday = date("Y-m-d");

// Fetch active session term
$sessionTerm = $conn->query("SELECT * FROM tblsessionterm WHERE isActive = '1' LIMIT 1")->fetch_assoc();

// POST handler: Save attendance
if (isset($_POST['save_attendance'])) {
    $course_id = intval($_POST['course']);
    $dateTaken = $dateToday;
    $attendance = $_POST['attendance'] ?? []; // array format: attendance[student_id] = status ('present', 'absent', 'permission')

    if (!$course_id) {
        $statusMsg = "<div class='alert alert-danger'>Please select a course.</div>";
    } else {
        // For each student attendance submitted, insert or update tblattendance
        foreach ($attendance as $stId => $attStatus) {
            $attend_status = ($attStatus === 'absent') ? '0' : '1'; // absent = 0, present or permission = 1
            
            // Check if record exists for this student/course/date
            $chk = $conn->query("SELECT attend_id FROM tblattendance WHERE st_Id = $stId AND c_id = $course_id AND dateTimeTaken = '$dateTaken'");
            if ($chk->num_rows > 0) {
                // Update
                $conn->query("UPDATE tblattendance SET attend_status = '$attend_status' WHERE st_Id = $stId AND c_id = $course_id AND dateTimeTaken = '$dateTaken'");
            } else {
                // Insert
                $conn->query("INSERT INTO tblattendance (st_Id, c_id, attend_status, dateTimeTaken) VALUES ($stId, $course_id, '$attend_status', '$dateTaken')");
            }
        }
        $statusMsg = "<div class='alert alert-success'>Attendance saved successfully.</div>";
    }
}

// POST handler: Delete attendance for a selected course and date
if (isset($_POST['delete_attendance'])) {
    $course_id = intval($_POST['course']);
    if ($course_id) {
        $conn->query("DELETE FROM tblattendance WHERE c_id = $course_id AND dateTimeTaken = '$dateToday'");
        $statusMsg = "<div class='alert alert-success'>Attendance deleted successfully for today.</div>";
    } else {
        $statusMsg = "<div class='alert alert-danger'>Select a course to delete attendance.</div>";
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

    // Fetch attendance records for today and this course, key by student id
    $attendanceRecords = [];
    $attRes = $conn->query("SELECT * FROM tblattendance WHERE c_id = $selectedCourseId AND dateTimeTaken = '$dateToday'");
    while ($att = $attRes->fetch_assoc()) {
        $attendanceRecords[$att['st_Id']] = $att['attend_status'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Attendance Management</title>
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
          <h1 class="h3 mb-4 text-gray-800">Take Attendance - <?php echo date("M d, Y"); ?></h1>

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
                      <th>Present</th>
                      <th>Absent</th>
                      <th>Permission</th>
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

                        // Determine attendance checkbox states for this student based on attendanceRecords
                        // attend_status = '0' means absent
                        // attend_status = '1' means present or permission - but we only have one status column, so permission or present treated as '1'
                        $attStatus = $attendanceRecords[$stId] ?? null;

                        $chkPresent = ($attStatus === '1') ? "checked" : "";
                        $chkAbsent = ($attStatus === '0') ? "checked" : "";
                        $chkPermission = ($attStatus === '1') ? "checked" : ""; // Permission treated same as present here

                        // To differentiate present and permission visually and logically, we need a better design.
                        // But since only one status col is there, permission and present stored as 1.
                        // So for the UI, if you want to distinguish permission from present, you must add another field in db.

                        // For now, let's default to Present checked if attendance = 1 and permission unchecked.

                        // If permission logic needed, use JavaScript to allow only one checkbox checked per student.

                        echo "<tr>
                            <td>$count</td>
                            <td>{$admissionNo}</td>
                            <td>{$fullName}</td>
                            <td class='text-center'>
                              <input type='radio' name='attendance[$stId]' value='present' " . ($attStatus === '1' && !isset($_POST['attendance'][$stId]) ? "checked" : "") . " required>
                            </td>
                            <td class='text-center'>
                              <input type='radio' name='attendance[$stId]' value='absent' " . ($attStatus === '0' ? "checked" : "") . " required>
                            </td>
                            <td class='text-center'>
                              <input type='radio' name='attendance[$stId]' value='permission' " . ($attStatus === '1' && isset($_POST['attendance'][$stId]) && $_POST['attendance'][$stId] === 'permission' ? "checked" : "") . " required>
                            </td>
                        </tr>";
                    }
                    ?>
                  </tbody>
                </table>
                <button type="submit" name="save_attendance" class="btn btn-primary">Save Attendance</button>
                <button type="submit" name="delete_attendance" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete today\'s attendance for this course?');">Delete Attendance</button>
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

  <script>
    // JavaScript to ensure only one checkbox is checked per student (using radio buttons here)
    // If you want to use checkboxes instead, then you need logic to uncheck others.
  </script>
</body>

</html>
