<?php
// Turn on while debugging (set to false in production)
$DEBUG = false;
if ($DEBUG) { ini_set('display_errors',1); ini_set('display_startup_errors',1); error_reporting(E_ALL); }
else { error_reporting(0); }

include '../Includes/dbcon.php';
include '../Includes/session3.php'; // same student guard you use on transcript/viewmarks

// =====================
// School info (match your style)
// =====================
$schoolName    = "UGHE";
$schoolLogo    = "../logo.jpeg";
$schoolEmail   = "info@ughe.rw";
$schoolPhone   = "+250 788 123 456";
$schoolAddress = "P.O. Box 1234, Kigali, Rwanda";

// =====================
// Logged-in student ID (SAME as transcript.php)
// =====================
$student_id = isset($_SESSION['name3']) ? (int)$_SESSION['name3'] : 0;
if ($student_id === 0) {
  die("No student is logged in. Please log in first.");
}

// Helpers
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function column_exists(mysqli $conn, string $table, string $column): bool {
  $table  = $conn->real_escape_string($table);
  $column = $conn->real_escape_string($column);
  $sql = "SHOW COLUMNS FROM `$table` LIKE '$column'";
  if (!$res = $conn->query($sql)) return false;
  $ok = $res->num_rows > 0;
  $res->free();
  return $ok;
}
function timeToMinutes($t){ if(!$t) return null; $parts = explode(':', $t); $H=(int)$parts[0]; $M=(int)$parts[1]; return $H*60+$M; }
function minutesToHM($m){ $H=floor($m/60); $M=$m%60; return sprintf('%02d:%02d',$H,$M); }

// =====================
// Student header info (same join pattern as transcript)
// =====================
$studentQuery = $conn->prepare("
  SELECT s.st_Id, s.firstName, s.lastName, s.admissionNumber,
         c.className, d.fName AS departmentName, f.fName AS facultyName
  FROM tblstudents s
  LEFT JOIN schedule sch ON sch.student_id = s.st_Id
  LEFT JOIN course co    ON co.c_id = sch.c_id
  LEFT JOIN tblclass c   ON c.class_Id = co.class_Id
  LEFT JOIN department d ON d.d_Id = c.d_id
  LEFT JOIN faculty f    ON f.f_Id = d.f_Id
  WHERE s.st_Id = ?
  LIMIT 1
");
if (!$studentQuery) { die("SQL Error (studentQuery): ".$conn->error); }
$studentQuery->bind_param("i", $student_id);
$studentQuery->execute();
$studentData = $studentQuery->get_result()->fetch_assoc();
$studentQuery->close();
if (!$studentData) { die("Student record not found."); }

// =====================
// Detect grid capability (new columns present?)
// =====================
$has_day_of_week = column_exists($conn, 'schedule', 'day_of_week');
$has_start_time  = column_exists($conn, 'schedule', 'start_time');
$has_end_time    = column_exists($conn, 'schedule', 'end_time');
$has_room        = column_exists($conn, 'schedule', 'room');
$canShowGrid     = $has_day_of_week && $has_start_time && $has_end_time;

$daysOrder = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

// =====================
// Fetch data
// =====================
if ($canShowGrid) {
  // Weekly grid mode
  $sql = "
    SELECT 
      s.schedule_id,
      c.cname,
      stf.sfirstName, stf.slastName,
      s.day_of_week,
      TIME_FORMAT(s.start_time,'%H:%i') AS start_time,
      TIME_FORMAT(s.end_time,'%H:%i')   AS end_time,
      ".($has_room ? "s.room" : "''")." AS room
    FROM schedule s
    INNER JOIN course   c   ON c.c_id    = s.c_id
    INNER JOIN tblstaff stf ON stf.sf_Id = s.staff_id
    WHERE s.student_id = ?
    ORDER BY FIELD(s.day_of_week,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),
             s.start_time, c.cname
  ";
  $stmt = $conn->prepare($sql);
  if (!$stmt) { die("Query error: ".$conn->error); }
  $stmt->bind_param("i",$student_id);
  $stmt->execute();
  $rs = $stmt->get_result();

  $entries = []; foreach ($daysOrder as $d) $entries[$d] = [];
  $minStart = null; $maxEnd = null;

  while ($row = $rs->fetch_assoc()) {
    $day = in_array($row['day_of_week'],$daysOrder,true) ? $row['day_of_week'] : 'Monday';
    $entries[$day][] = $row;
    $st = timeToMinutes($row['start_time']); if ($st!==null) $minStart = $minStart===null ? $st : min($minStart,$st);
    $en = timeToMinutes($row['end_time']);   if ($en!==null) $maxEnd   = $maxEnd===null   ? $en : max($maxEnd,$en);
  }
  $stmt->close();

  if ($minStart===null) $minStart = 8*60;   // 08:00 default
  if ($maxEnd===null)   $maxEnd   = 17*60;  // 17:00 default

  // 60-minute slots; change to 30 if you want finer rows
  $slotSize = 60;
  $gridTimes = [];
  for ($t=$minStart; $t<=$maxEnd; $t+=$slotSize){ $gridTimes[]=$t; }

} else {
  // Simple list mode (older schema)
  $sql = "
    SELECT s.schedule_id, c.cname, stf.sfirstName, stf.slastName
    FROM schedule s
    INNER JOIN course   c   ON c.c_id    = s.c_id
    INNER JOIN tblstaff stf ON stf.sf_Id = s.staff_id
    WHERE s.student_id = ?
    ORDER BY c.cname, stf.slastName, stf.sfirstName
  ";
  $stmt = $conn->prepare($sql);
  if (!$stmt) { die("Query error: ".$conn->error); }
  $stmt->bind_param("i",$student_id);
  $stmt->execute();
  $resultSimple = $stmt->get_result();
  $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>My Timetable</title>
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="../css/sb-admin-2.min.css" rel="stylesheet" />
  <style>
    body { background:#f9f9f9; }
    .timetable-container { background:#fff; padding:30px; position:relative; }
    .watermark { position:absolute; top:40%; left:50%; transform:translate(-50%,-50%) rotate(-30deg);
                 font-size:56px; color:rgba(200,200,200,.25); font-weight:bold; white-space:nowrap; pointer-events:none; z-index:0; }
    .timetable-header { display:flex; align-items:center; border-bottom:2px solid #000; padding-bottom:10px; margin-bottom:20px; }
    .timetable-header img { height:100px; margin-right:20px; }
    .timetable-footer { border-top:2px solid #000; margin-top:20px; padding-top:10px; text-align:center; font-style:italic; font-size:14px; }

    /* Weekly grid */
    .grid { width:100%; border-collapse:collapse; table-layout:fixed; }
    .grid th, .grid td { border:1px solid #dee2e6; padding:10px; vertical-align:top; }
    .grid thead th { background:#f8f9fa; text-align:center; }
    .time-col { width:90px; background:#fafafa; font-weight:600; text-align:center; }
    .session { background:#f1f7ff; border:1px solid #cfe2ff; border-radius:6px; padding:6px 8px; margin-bottom:8px; font-size:.9rem; }
    .session .title { font-weight:700; }
    .session .meta { font-size:.85rem; color:#444; }

    @media print {
      body * { visibility:hidden; }
      #printableTimetable, #printableTimetable * { visibility:visible; }
      #printableTimetable { position:absolute; left:0; top:0; width:100%; }
      #printBtn, .sidebar, .topbar { display:none !important; }
    }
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
          <h1 class="h3 mb-0 text-gray-800">My Timetable</h1>
        </div>

        <button id="printBtn" class="btn btn-success mb-3" onclick="window.print()">Print Timetable</button>

        <div id="printableTimetable" class="timetable-container shadow">
          <div class="watermark">STUDENT TIMETABLE</div>

          <div class="timetable-header">
            <img src="<?php echo $schoolLogo; ?>" alt="Logo">
            <div>
              <h2><?php echo h($schoolName); ?></h2>
              <p><?php echo h($schoolEmail); ?> | <?php echo h($schoolPhone); ?></p>
              <p><?php echo h($schoolAddress); ?></p>
            </div>
          </div>

          <!-- Student Info -->
          <div class="row">
            <div class="col-md-6">
              <p><strong>Date Issued:</strong> <?php echo date("Y-m-d"); ?></p>
              <p><strong>Student Name:</strong> <?php echo h($studentData['lastName'].' '.$studentData['firstName']); ?></p>
              <p><strong>Admission No:</strong> <?php echo h($studentData['admissionNumber']); ?></p>
            </div>
            <div class="col-md-6">
              <p><strong>Class:</strong> <?php echo h($studentData['className'] ?? 'N/A'); ?></p>
              <p><strong>Department:</strong> <?php echo h($studentData['departmentName'] ?? 'N/A'); ?></p>
              <p><strong>Faculty:</strong> <?php echo h($studentData['facultyName'] ?? 'N/A'); ?></p>
            </div>
          </div>

          <?php if ($canShowGrid): ?>
            <!-- Weekly Grid -->
            <table class="grid mt-3">
              <thead>
                <tr>
                  <th class="time-col">Time</th>
                  <?php foreach ($daysOrder as $day): ?>
                    <th><?php echo h($day); ?></th>
                  <?php endforeach; ?>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($gridTimes as $tMin): ?>
                  <tr>
                    <th class="time-col"><?php echo h(minutesToHM($tMin)); ?></th>
                    <?php foreach ($daysOrder as $day): ?>
                      <td>
                        <?php if (!empty($entries[$day])): ?>
                          <?php foreach ($entries[$day] as $sess): ?>
                            <?php if (timeToMinutes($sess['start_time']) === $tMin): ?>
                              <div class="session">
                                <div class="title"><?php echo h($sess['cname']); ?></div>
                                <div class="meta"><?php echo h($sess['start_time'].' - '.$sess['end_time']); ?></div>
                                <?php if (!empty($sess['room'])): ?>
                                  <div class="meta">Room: <?php echo h($sess['room']); ?></div>
                                <?php endif; ?>
                                <div class="meta"><?php echo h(trim(($sess['sfirstName'] ?? '').' '.($sess['slastName'] ?? ''))); ?></div>
                              </div>
                            <?php endif; ?>
                          <?php endforeach; ?>
                        <?php endif; ?>
                      </td>
                    <?php endforeach; ?>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>

          <?php else: ?>
            <!-- Simple list fallback (if day/time columns don't exist) -->
            <?php if (!empty($resultSimple) && $resultSimple->num_rows > 0): ?>
              <table class="table table-bordered mt-4">
                <thead class="thead-light">
                  <tr>
                    <th style="width:60px">#</th>
                    <th>Course</th>
                    <th>Lecturer</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $i=1; while($row=$resultSimple->fetch_assoc()): ?>
                    <tr>
                      <td><?php echo $i++; ?></td>
                      <td><?php echo h($row['cname']); ?></td>
                      <td><?php echo h(trim(($row['sfirstName'] ?? '').' '.($row['slastName'] ?? ''))); ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            <?php else: ?>
              <div class="alert alert-info mt-3">No timetable records found.</div>
            <?php endif; ?>
          <?php endif; ?>

          <div class="timetable-footer mt-4">
            This timetable was generated by the UGHE MIS System.
          </div>
        </div>
      </div>
    </div>

    <?php include "Includes/footer.php"; ?>
  </div>
</div>

<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../js/sb-admin-2.min.js"></script>
</body>
</html>
