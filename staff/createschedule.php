<?php
// Optional during setup:
// ini_set('display_errors',1); ini_set('display_startup_errors',1); error_reporting(E_ALL);

error_reporting(0);
include '../Includes/dbcon.php';
include '../Includes/session2.php';  // staff session

$statusMsg = "";

/** helpers */
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function validate_day($d){
  static $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
  return in_array($d, $days, true) ? $d : '';
}
function is_valid_time($t){
  return preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $t) === 1;
}

/* ------------------------ SAVE NEW SCHEDULE ------------------------ */
if (isset($_POST['save'])) {
    $staff_id   = intval($_POST['staff_id'] ?? 0);
    $c_id       = intval($_POST['c_id'] ?? 0);
    $day_of_week= validate_day($_POST['day_of_week'] ?? '');
    $start_time = $_POST['start_time'] ?? '';
    $end_time   = $_POST['end_time'] ?? '';
    $room       = trim($_POST['room'] ?? '');
    $students   = isset($_POST['students']) ? array_map('intval', (array)$_POST['students']) : [];

    if (!$staff_id || !$c_id || !$day_of_week || !is_valid_time($start_time) || !is_valid_time($end_time)) {
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>Please fill Lecturer, Course, Day, Start and End time correctly.</div>";
    } elseif (strtotime($start_time) >= strtotime($end_time)) {
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>Start time must be before End time.</div>";
    } elseif (empty($students)) {
        $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>Please select at least one student!</div>";
    } else {
        // Delete existing duplicates for the same slot (optional, keeps clean)
        $del = $conn->prepare("DELETE FROM schedule 
                               WHERE staff_id=? AND c_id=? AND day_of_week=? AND start_time=? AND end_time=? AND room=?");
        $del->bind_param('iissss', $staff_id, $c_id, $day_of_week, $start_time, $end_time, $room);
        $del->execute();
        $del->close();

        $ins = $conn->prepare("INSERT INTO schedule (staff_id, student_id, c_id, day_of_week, start_time, end_time, room) 
                               VALUES (?,?,?,?,?,?,?)");
        foreach ($students as $student_id) {
            $ins->bind_param('iiissss', $staff_id, $student_id, $c_id, $day_of_week, $start_time, $end_time, $room);
            $ins->execute();
        }
        $ins->close();

        $statusMsg = "<div class='alert alert-success' style='margin-right:700px;'>Schedule created successfully!</div>";
    }
}

/* ------------------------ EDIT SCHEDULE ------------------------ */
$edit_id = isset($_GET['schedule_id'], $_GET['action']) && $_GET['action']==='edit' ? intval($_GET['schedule_id']) : 0;
$editing = false;
$staff_id_edit = $c_id_edit = 0; $day_edit = $start_edit = $end_edit = $room_edit = '';
$students_in_schedule = [];

if ($edit_id) {
    // fetch the original row to get the grouping keys
    $row_edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM schedule WHERE schedule_id={$edit_id}"));
    if ($row_edit) {
        $editing      = true;
        $staff_id_edit= intval($row_edit['staff_id']);
        $c_id_edit    = intval($row_edit['c_id']);
        $day_edit     = $row_edit['day_of_week'];
        $start_edit   = $row_edit['start_time'];
        $end_edit     = $row_edit['end_time'];
        $room_edit    = $row_edit['room'];

        // all students that belong to this exact schedule block
        $res = mysqli_query($conn, "SELECT student_id FROM schedule 
                                    WHERE staff_id={$staff_id_edit} 
                                      AND c_id={$c_id_edit}
                                      AND day_of_week='".mysqli_real_escape_string($conn,$day_edit)."'
                                      AND start_time='".mysqli_real_escape_string($conn,$start_edit)."'
                                      AND end_time='".mysqli_real_escape_string($conn,$end_edit)."'
                                      AND room='".mysqli_real_escape_string($conn,$room_edit)."'");
        while ($r = mysqli_fetch_assoc($res)) { $students_in_schedule[] = intval($r['student_id']); }
    }

    // ------------ UPDATE block ------------
    if (isset($_POST['update'])) {
        $staff_id   = intval($_POST['staff_id'] ?? 0);
        $c_id       = intval($_POST['c_id'] ?? 0);
        $day_of_week= validate_day($_POST['day_of_week'] ?? '');
        $start_time = $_POST['start_time'] ?? '';
        $end_time   = $_POST['end_time'] ?? '';
        $room       = trim($_POST['room'] ?? '');
        $students   = isset($_POST['students']) ? array_map('intval', (array)$_POST['students']) : [];

        if (!$staff_id || !$c_id || !$day_of_week || !is_valid_time($start_time) || !is_valid_time($end_time)) {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>Please fill Lecturer, Course, Day, Start and End time correctly.</div>";
        } elseif (strtotime($start_time) >= strtotime($end_time)) {
            $statusMsg = "<div class='alert alert-danger' style='margin-right:700px;'>Start time must be before End time.</div>";
        } else {
            // delete the old block
            $del = $conn->prepare("DELETE FROM schedule 
                                   WHERE staff_id=? AND c_id=? AND day_of_week=? AND start_time=? AND end_time=? AND room=?");
            $del->bind_param('iissss', $staff_id_edit, $c_id_edit, $day_edit, $start_edit, $end_edit, $room_edit);
            $del->execute();
            $del->close();

            // insert new block
            if (!empty($students)) {
                $ins = $conn->prepare("INSERT INTO schedule (staff_id, student_id, c_id, day_of_week, start_time, end_time, room) 
                                       VALUES (?,?,?,?,?,?,?)");
                foreach ($students as $student_id) {
                    $ins->bind_param('iiissss', $staff_id, $student_id, $c_id, $day_of_week, $start_time, $end_time, $room);
                    $ins->execute();
                }
                $ins->close();
            }

            echo "<script>window.location='createSchedule.php';</script>";
            exit;
        }
    }
}

/* ------------------------ DELETE SCHEDULE ------------------------ */
if (isset($_GET['schedule_id']) && isset($_GET['action']) && $_GET['action'] == "delete") {
    $delete_id = intval($_GET['schedule_id']);
    $row_del = mysqli_fetch_assoc(mysqli_query($conn, "SELECT staff_id, c_id, day_of_week, start_time, end_time, room FROM schedule WHERE schedule_id={$delete_id}"));
    if ($row_del) {
        $del = $conn->prepare("DELETE FROM schedule 
                               WHERE staff_id=? AND c_id=? AND day_of_week=? AND start_time=? AND end_time=? AND room=?");
        $del->bind_param('iissss', $row_del['staff_id'], $row_del['c_id'], $row_del['day_of_week'], $row_del['start_time'], $row_del['end_time'], $row_del['room']);
        $del->execute();
        $del->close();
    }
    echo "<script>window.location='createSchedule.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Create Class Schedule</title>
  <link href="../logo.jpeg" rel="icon" />
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  <style>
    .student-list{max-height:260px; overflow-y:auto; border:1px solid #ccc; padding:10px;}
    form select.form-control, form input.form-control{width:50%;}
    .w-50p{width:50%;}
  </style>
</head>
<body id="page-top">
  <div id="wrapper">
    <?php include "Includes/sidebar.php"; ?>
    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <?php include "Includes/topbar.php"; ?>

        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Create Class Schedule</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Create Schedule</li>
            </ol>
          </div>

          <?php echo $statusMsg; ?>

          <div class="row">
            <div class="col-lg-12">
              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary"><?php echo $editing ? 'Edit Schedule' : 'Schedule Details'; ?></h6>
                </div>
                <div class="card-body">
                  <form method="post">
                    <div class="form-group">
                      <label>Lecturer</label>
                      <select name="staff_id" class="form-control" required>
                        <option value="">--Select Lecturer--</option>
                        <?php
                        $staff_q = mysqli_query($conn, "SELECT sf_Id, sfirstName, slastName FROM tblstaff WHERE role='Lecturer' ORDER BY slastName, sfirstName");
                        while ($staff = mysqli_fetch_assoc($staff_q)) {
                          $selVal = $editing ? $staff_id_edit : ($_POST['staff_id'] ?? '');
                          $sel = ($selVal == $staff['sf_Id']) ? 'selected' : '';
                          echo "<option value='{$staff['sf_Id']}' $sel>".h($staff['sfirstName'].' '.$staff['slastName'])."</option>";
                        }
                        ?>
                      </select>
                    </div>

                    <div class="form-group">
                      <label>Course</label>
                      <select name="c_id" class="form-control" required>
                        <option value="">--Select Course--</option>
                        <?php
                        $course_q = mysqli_query($conn, "SELECT c_id, cname FROM course ORDER BY cname");
                        while ($course = mysqli_fetch_assoc($course_q)) {
                          $selVal = $editing ? $c_id_edit : ($_POST['c_id'] ?? '');
                          $sel = ($selVal == $course['c_id']) ? 'selected' : '';
                          echo "<option value='{$course['c_id']}' $sel>".h($course['cname'])."</option>";
                        }
                        ?>
                      </select>
                    </div>

                    <div class="form-group">
                      <label>Day of Week</label>
                      <select name="day_of_week" class="form-control" required>
                        <?php
                          $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                          $selDay = $editing ? $day_edit : ($_POST['day_of_week'] ?? '');
                          echo "<option value=''>--Select Day--</option>";
                          foreach($days as $d){
                            $sel = ($selDay === $d) ? 'selected' : '';
                            echo "<option value='".h($d)."' $sel>".h($d)."</option>";
                          }
                        ?>
                      </select>
                    </div>

                    <div class="form-group">
                      <label>Start Time</label>
                      <input type="time" name="start_time" class="form-control" required
                             value="<?php echo h($editing ? substr($start_edit,0,5) : ($_POST['start_time'] ?? '')); ?>">
                    </div>

                    <div class="form-group">
                      <label>End Time</label>
                      <input type="time" name="end_time" class="form-control" required
                             value="<?php echo h($editing ? substr($end_edit,0,5) : ($_POST['end_time'] ?? '')); ?>">
                    </div>

                    <div class="form-group">
                      <label>Room (optional)</label>
                      <input type="text" name="room" class="form-control"
                             value="<?php echo h($editing ? $room_edit : ($_POST['room'] ?? '')); ?>" placeholder="e.g., A-203">
                    </div>

                    <div class="form-group">
                      <label>Search Student</label>
                      <input type="text" id="studentSearch" class="form-control w-50p" placeholder="Search by name or admission number" />
                    </div>

                    <div class="form-group student-list" id="studentList">
                      <?php
                      $student_q = mysqli_query($conn, "SELECT st_Id, firstName, lastName, admissionNumber FROM tblstudents ORDER BY lastName, firstName");
                      while ($student = mysqli_fetch_assoc($student_q)) {
                        $checked = ($editing && in_array($student['st_Id'], $students_in_schedule)) ? 'checked' : '';
                        echo "<div><label><input type='checkbox' name='students[]' value='{$student['st_Id']}' $checked> "
                           . h($student['admissionNumber'])." - ".h($student['firstName'].' '.$student['lastName'])
                           . "</label></div>";
                      }
                      ?>
                    </div>

                    <?php if ($editing) { ?>
                      <button type="submit" name="update" class="btn btn-warning mt-3">Update Schedule</button>
                      <a href="createSchedule.php" class="btn btn-secondary mt-3">Cancel</a>
                    <?php } else { ?>
                      <button type="submit" name="save" class="btn btn-primary mt-3">Save Schedule</button>
                    <?php } ?>
                  </form>
                </div>
              </div>

              <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">All Schedules</h6>
                </div>
                <div class="table-responsive p-3">
                  <table class="table align-items-center table-flush table-hover" id="dataTableHover">
                    <thead class="thead-light">
                      <tr>
                        <th>#</th>
                        <th>Lecturer</th>
                        <th>Course</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Room</th>
                        <th>Students</th>
                        <th>Edit</th>
                        <th>Delete</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $q = mysqli_query($conn, "
                        SELECT 
                          MIN(s.schedule_id) AS any_id,
                          s.staff_id, s.c_id, s.day_of_week, s.start_time, s.end_time, s.room,
                          stf.sfirstName, stf.slastName, c.cname
                        FROM schedule s
                        JOIN tblstaff stf ON s.staff_id=stf.sf_Id
                        JOIN course c     ON s.c_id=c.c_id
                        GROUP BY s.staff_id, s.c_id, s.day_of_week, s.start_time, s.end_time, s.room
                        ORDER BY FIELD(s.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),
                                 s.start_time, c.cname, stf.slastName
                      ");
                      $sn = 1;
                      while ($row = mysqli_fetch_assoc($q)) {
                        // students for this block
                        $stu_list = [];
                        $stu_q = $conn->prepare("
                          SELECT t.admissionNumber, t.firstName, t.lastName 
                          FROM schedule sch
                          JOIN tblstudents t ON sch.student_id=t.st_Id
                          WHERE sch.staff_id=? AND sch.c_id=? AND sch.day_of_week=? AND sch.start_time=? AND sch.end_time=? AND sch.room=?
                          ORDER BY t.lastName, t.firstName
                        ");
                        $stu_q->bind_param('iissss', $row['staff_id'], $row['c_id'], $row['day_of_week'], $row['start_time'], $row['end_time'], $row['room']);
                        $stu_q->execute();
                        $res_stu = $stu_q->get_result();
                        while ($st = $res_stu->fetch_assoc()) {
                          $stu_list[] = h($st['admissionNumber'].' - '.$st['firstName'].' '.$st['lastName']);
                        }
                        $stu_q->close();

                        $timeStr = substr($row['start_time'],0,5) . " - " . substr($row['end_time'],0,5);
                        $any_id  = intval($row['any_id']);

                        echo "<tr>
                          <td>".($sn++)."</td>
                          <td>".h($row['sfirstName'].' '.$row['slastName'])."</td>
                          <td>".h($row['cname'])."</td>
                          <td>".h($row['day_of_week'])."</td>
                          <td>".h($timeStr)."</td>
                          <td>".h($row['room'])."</td>
                          <td>".implode('<br>', $stu_list)."</td>
                          <td><a href='?action=edit&schedule_id={$any_id}' class='text-warning'><i class='fas fa-fw fa-edit'></i> Edit</a></td>
                          <td><a href='?action=delete&schedule_id={$any_id}' class='text-danger' onclick=\"return confirm('Delete this schedule block?');\"><i class='fas fa-fw fa-trash'></i> Delete</a></td>
                        </tr>";
                      }
                      ?>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>
          </div>
          <!--Row-->
        </div>
        <!---Container Fluid-->
      </div>

      <?php include "Includes/footer.php"; ?>
    </div>
  </div>

  <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
  <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>
  <script>
    $(function(){
      $('#dataTableHover').DataTable({ pageLength: 25 });

      // Student search filter
      $('#studentSearch').on('keyup', function(){
        let filter = $(this).val().toLowerCase();
        $('#studentList div').each(function(){
          let text = $(this).text().toLowerCase();
          $(this).toggle(text.indexOf(filter) > -1);
        });
      });
    });
  </script>
</body>
</html>
