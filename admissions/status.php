<?php
// admissions/status.php
error_reporting(0);
include __DIR__ . '/../Includes/dbcon.php';
session_start();
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$uuid = trim($_GET['id'] ?? $_POST['id'] ?? '');
$row = null; $err = null;

if ($uuid !== '') {
  $stmt = $conn->prepare("SELECT a.app_id, a.application_uuid, a.first_name, a.last_name, a.email, a.status, a.program_id, a.intake_term, p.name AS program_name
                          FROM applications a
                          JOIN programs p ON p.program_id=a.program_id
                          WHERE a.application_uuid = ?");
  $stmt->bind_param('s', $uuid);
  $stmt->execute();
  $res = $stmt->get_result();
  $row = $res->fetch_assoc();
  $stmt->close();
  if (!$row) $err = "No application found for that Tracking ID.";
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Application Status — UGHE Admissions</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="text-center mb-4">
        <img src="../logo.jpeg" style="height:56px" alt="UGHE">
        <h3 class="mt-2">Check Application Status</h3>
      </div>
      <form method="post" class="card card-body shadow-sm mb-4">
        <label class="form-label">Tracking ID</label>
        <input name="id" class="form-control" placeholder="Paste your tracking ID (xxxx-xxxx-...)" value="<?php echo h($uuid); ?>" required>
        <button class="btn btn-primary mt-3" style="background:#b41d1f;border-color:#b41d1f;">Check Status</button>
      </form>

      <?php if ($err): ?>
        <div class="alert alert-danger"><?php echo h($err); ?></div>
      <?php endif; ?>

      <?php if ($row): ?>
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="mb-1"><?php echo h($row['first_name'].' '.$row['last_name']); ?></h5>
            <div class="text-muted mb-3"><?php echo h($row['email']); ?></div>
            <div><strong>Program:</strong> <?php echo h($row['program_name']); ?></div>
            <div><strong>Intake:</strong> <?php echo h($row['intake_term']); ?></div>
            <div class="mt-2"><strong>Status:</strong>
              <span class="badge bg-secondary"><?php echo h($row['status']); ?></span>
            </div>
            <div class="mt-3 small text-muted">Tracking ID: <code><?php echo h($row['application_uuid']); ?></code></div>
          </div>
        </div>
      <?php endif; ?>

      <div class="text-center mt-4">
        <a href="apply.php" class="btn btn-outline-secondary">Start New Application</a>
      </div>
    </div>
  </div>
</div>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
