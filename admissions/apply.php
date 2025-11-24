<?php
// admissions/apply.php
// Turn OFF display errors in production; turn ON temporarily if you need to debug.
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

error_reporting(0);
include __DIR__ . '/../Includes/dbcon.php';
session_start();
ob_start(); // so we can safely header() redirect after POST

// ---- CSRF token ----
if (empty($_SESSION['csrf_app'])) { $_SESSION['csrf_app'] = bin2hex(random_bytes(32)); }
$csrf = $_SESSION['csrf_app'];

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function uuidv4(){
  $d = random_bytes(16);
  $d[6] = chr(ord($d[6]) & 0x0f | 0x40);
  $d[8] = chr(ord($d[8]) & 0x3f | 0x80);
  return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($d), 4));
}

// ---- Dropdown data (static; swap to DB lookups if you prefer) ----
$countries = [
  "Rwanda","Uganda","Kenya","Tanzania","Burundi","DR Congo","Ethiopia","Nigeria","Ghana","South Africa",
  "United States","Canada","United Kingdom","France","Germany","India","China","Japan","Australia","Other"
];
// Example future intakes (feel free to change)
$intakes = [
  "Fall 2025","Spring 2026","Summer 2026","Fall 2026"
];

// ---- Fetch active programs (from DB) ----
$programs = [];
if ($res = $conn->query("SELECT program_id, name, code, level FROM programs WHERE is_active=1 ORDER BY level,name")) {
  while ($row = $res->fetch_assoc()) { $programs[] = $row; }
}

$errors = []; $app_uuid = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // CSRF check
  if (!hash_equals($_SESSION['csrf_app'] ?? '', $_POST['csrf'] ?? '')) {
    $errors[] = "Invalid session token. Please reload the page.";
  }

  // Inputs
  $first_name  = trim($_POST['first_name'] ?? '');
  $last_name   = trim($_POST['last_name'] ?? '');
  $email       = trim($_POST['email'] ?? '');
  $phone       = trim($_POST['phone'] ?? '');
  $dob         = $_POST['dob'] ?? null;
  $nationality = trim($_POST['nationality'] ?? '');
  $program_id  = (int)($_POST['program_id'] ?? 0);
  $intake      = trim($_POST['intake_term'] ?? '');
  $highest_edu = trim($_POST['highest_education'] ?? '');
  $gpa         = $_POST['gpa'] !== '' ? (float)$_POST['gpa'] : null;
  $ref_name    = trim($_POST['ref_name'] ?? '');
  $ref_email   = trim($_POST['ref_email'] ?? '');

  // Required validations
  if ($first_name === '') $errors[] = "First name is required.";
  if ($last_name  === '') $errors[] = "Last name is required.";
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
  if ($program_id <= 0) $errors[] = "Please select a program.";
  if ($intake === '') $errors[] = "Please select an intake term.";

  // ---- File uploads (PDF only, max 5MB) ----
  $uploadRules = [
    'personal_statement' => ['dir'=>'../uploads/personal_statements/', 'field'=>'personal_statement_path'],
    'transcript'         => ['dir'=>'../uploads/transcripts/',         'field'=>'transcript_path'],
    'cv'                 => ['dir'=>'../uploads/cv/',                  'field'=>'cv_path']
  ];
  $storedPaths = ['personal_statement_path'=>null,'transcript_path'=>null,'cv_path'=>null];

  foreach ($uploadRules as $input => $meta) {
    if (!empty($_FILES[$input]['name'])) {
      if ($_FILES[$input]['error'] !== UPLOAD_ERR_OK) { $errors[] = "Upload error for $input."; continue; }
      if ($_FILES[$input]['size'] > 5*1024*1024) { $errors[] = "$input must be 5MB or smaller."; continue; }

      // Robust MIME check (fallback to extension if fileinfo is missing)
      $type = null;
      if (function_exists('finfo_open')) {
        $f = finfo_open(FILEINFO_MIME_TYPE);
        $type = $f ? finfo_file($f, $_FILES[$input]['tmp_name']) : null;
        if ($f) finfo_close($f);
      }
      if (!$type) {
        $ext = strtolower(pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION));
        if ($ext !== 'pdf') { $errors[] = "$input must be a PDF."; continue; }
      } else {
        if ($type !== 'application/pdf') { $errors[] = "$input must be a PDF."; continue; }
      }

      @mkdir($meta['dir'], 0775, true);
      $safeBase = preg_replace('/[^a-zA-Z0-9_\-.]+/', '_', basename($_FILES[$input]['name']));
      $fname = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '_' . $safeBase;
      $dest  = rtrim($meta['dir'],'/').'/'.$fname;

      if (!move_uploaded_file($_FILES[$input]['tmp_name'], $dest)) {
        $errors[] = "Could not store $input on server.";
      } else {
        $storedPaths[$meta['field']] = ltrim(str_replace('..','', $dest), '/');
      }
    }
  }

  // ---- Insert on success; redirect to thank you ----
  if (!$errors) {
    $app_uuid = uuidv4();
    $sql = "INSERT INTO applications 
      (application_uuid, first_name, last_name, email, phone, dob, nationality, program_id, intake_term, highest_education, gpa, ref_name, ref_email, personal_statement_path, transcript_path, cv_path)
      VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
      $errors[] = "Database error: ".$conn->error;
    } else {
      // types: s s s s s s s  i  s  s  d  s  s  s  s  s
      $stmt->bind_param(
        "sssssssissdsssss",
        $app_uuid, $first_name, $last_name, $email, $phone, $dob, $nationality,
        $program_id, $intake, $highest_edu, $gpa,
        $ref_name, $ref_email, $storedPaths['personal_statement_path'], $storedPaths['transcript_path'], $storedPaths['cv_path']
      );

      if ($stmt->execute()) {
        // IMPORTANT: use absolute path that matches your project base
        ob_end_clean();
        header("Location: /UGHE/admissions/thankyou.php?track=" . urlencode($app_uuid));
        exit;
      } else {
        $errors[] = "Could not save application: " . $stmt->error;
      }
      $stmt->close();
    }
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Apply — UGHE Admissions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" />
  <style>
    body{ background:#f7f7f9; }
    .card{ border:0; box-shadow:0 10px 24px rgba(0,0,0,.06); }
    .required:after{ content:" *"; color:#b41d1f; }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="d-flex align-items-center mb-4">
        <img src="../logo.jpeg" style="height:56px" class="me-3" alt="UGHE" />
        <div>
          <h3 class="mb-0">UGHE Admissions — Application</h3>
          <small class="text-muted">University Management Information System</small>
        </div>
      </div>

      <?php if ($errors): ?>
        <div class="alert alert-danger"><strong>Please fix the following:</strong><ul class="mb-0">
          <?php foreach ($errors as $e) echo "<li>".h($e)."</li>"; ?>
        </ul></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="card p-4">
        <input type="hidden" name="csrf" value="<?php echo h($csrf); ?>">

        <h5 class="mb-3">Personal Information</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label required">First Name</label>
            <input name="first_name" class="form-control" required value="<?php echo h($_POST['first_name'] ?? ''); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label required">Last Name</label>
            <input name="last_name" class="form-control" required value="<?php echo h($_POST['last_name'] ?? ''); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label required">Email</label>
            <input type="email" name="email" class="form-control" required value="<?php echo h($_POST['email'] ?? ''); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone</label>
            <input name="phone" class="form-control" value="<?php echo h($_POST['phone'] ?? ''); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Date of Birth</label>
            <input type="date" name="dob" class="form-control" value="<?php echo h($_POST['dob'] ?? ''); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Nationality</label>
            <select name="nationality" class="form-select">
              <option value="">-- Select Country --</option>
              <?php foreach ($countries as $c): ?>
                <option value="<?php echo h($c); ?>" <?php echo (($_POST['nationality'] ?? '')===$c)?'selected':''; ?>>
                  <?php echo h($c); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <hr class="my-4">

        <h5 class="mb-3">Academic Plan</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label required">Program</label>
            <select name="program_id" class="form-select" required>
              <option value="">-- Select Program --</option>
              <?php foreach ($programs as $p): ?>
                <option value="<?php echo (int)$p['program_id']; ?>" <?php echo (isset($_POST['program_id']) && $_POST['program_id']==$p['program_id'])?'selected':''; ?>>
                  <?php echo h($p['name']).' ('.h($p['level']).')'; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label required">Intake Term</label>
            <select name="intake_term" class="form-select" required>
              <option value="">-- Select Intake --</option>
              <?php foreach ($intakes as $it): ?>
                <option value="<?php echo h($it); ?>" <?php echo (($_POST['intake_term'] ?? '')===$it)?'selected':''; ?>>
                  <?php echo h($it); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-8">
            <label class="form-label">Highest Education</label>
            <input name="highest_education" class="form-control" placeholder="e.g., Bachelor of Science" value="<?php echo h($_POST['highest_education'] ?? ''); ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">GPA</label>
            <input type="number" step="0.01" min="0" max="5" name="gpa" class="form-control" value="<?php echo h($_POST['gpa'] ?? ''); ?>">
          </div>
        </div>

        <hr class="my-4">

        <h5 class="mb-3">Documents (PDF, max 5MB each)</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Personal Statement (PDF)</label>
            <input type="file" name="personal_statement" accept="application/pdf" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Transcript (PDF)</label>
            <input type="file" name="transcript" accept="application/pdf" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">CV/Resume (PDF)</label>
            <input type="file" name="cv" accept="application/pdf" class="form-control">
          </div>
        </div>

        <hr class="my-4">

        <h5 class="mb-3">Referee (optional)</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Referee Name</label>
            <input name="ref_name" class="form-control" value="<?php echo h($_POST['ref_name'] ?? ''); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label">Referee Email</label>
            <input type="email" name="ref_email" class="form-control" value="<?php echo h($_POST['ref_email'] ?? ''); ?>">
          </div>
        </div>

        <div class="mt-4 d-flex justify-content-end gap-2">
          <a href="../index.php" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary" style="background:#b41d1f;border-color:#b41d1f;">Submit Application</button>
        </div>
      </form>

      <div class="text-center mt-3">
        <small>Already applied? Check your <a href="status.php">application status</a>.</small>
      </div>
    </div>
  </div>
</div>

<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
