<?php
// admin/applications/view.php
error_reporting(0);
include __DIR__ . '/../../Includes/dbcon.php';
include __DIR__ . '/../../Includes/session2.php';

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT a.*, p.name AS program_name, p.code AS program_code
                        FROM applications a
                        JOIN programs p ON p.program_id=a.program_id
                        WHERE a.app_id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute(); $res = $stmt->get_result(); $app = $res->fetch_assoc(); $stmt->close();
if (!$app) { die("Application not found."); }

// status update & notes
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $st = $_POST['status'] ?? $app['status'];
  $notes = $_POST['notes'] ?? $app['notes'];
  $upd = $conn->prepare("UPDATE applications SET status=?, notes=? WHERE app_id=?");
  $upd->bind_param('ssi', $st, $notes, $id);
  $upd->execute(); $upd->close();
  header("Location: view.php?id=".$id); exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Application #<?php echo (int)$id; ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="../../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Application Detail</h3>
    <a class="btn btn-secondary" href="index.php">Back</a>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="mb-1"><?php echo h($app['first_name'].' '.$app['last_name']); ?></h5>
          <div class="text-muted mb-3"><?php echo h($app['email']); ?> · <?php echo h($app['phone']); ?></div>

          <div class="row">
            <div class="col-md-6"><strong>Program:</strong> <?php echo h($app['program_name']); ?></div>
            <div class="col-md-6"><strong>Intake:</strong> <?php echo h($app['intake_term']); ?></div>
            <div class="col-md-6"><strong>DOB:</strong> <?php echo h($app['dob']); ?></div>
            <div class="col-md-6"><strong>Nationality:</strong> <?php echo h($app['nationality']); ?></div>
            <div class="col-md-6"><strong>Highest Education:</strong> <?php echo h($app['highest_education']); ?></div>
            <div class="col-md-6"><strong>GPA:</strong> <?php echo h($app['gpa']); ?></div>
            <div class="col-md-6"><strong>Referee:</strong> <?php echo h($app['ref_name']); ?></div>
            <div class="col-md-6"><strong>Referee Email:</strong> <?php echo h($app['ref_email']); ?></div>
          </div>

          <hr>
          <div class="row g-2">
            <?php if ($app['personal_statement_path']): ?>
              <div class="col-md-4"><a class="btn btn-sm btn-outline-primary w-100" href="<?php echo h($app['personal_statement_path']); ?>" target="_blank">Personal Statement</a></div>
            <?php endif; ?>
            <?php if ($app['transcript_path']): ?>
              <div class="col-md-4"><a class="btn btn-sm btn-outline-primary w-100" href="<?php echo h($app['transcript_path']); ?>" target="_blank">Transcript</a></div>
            <?php endif; ?>
            <?php if ($app['cv_path']): ?>
              <div class="col-md-4"><a class="btn btn-sm btn-outline-primary w-100" href="<?php echo h($app['cv_path']); ?>" target="_blank">CV / Resume</a></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <form method="post">
            <div class="mb-3">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                <?php foreach (['Submitted','Under Review','Waitlisted','Accepted','Rejected'] as $s): ?>
                  <option <?php echo $app['status']===$s?'selected':''; ?>><?php echo $s; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Internal Notes</label>
              <textarea name="notes" class="form-control" rows="6" placeholder="Visible to staff only"><?php echo h($app['notes']); ?></textarea>
            </div>
            <button class="btn btn-primary w-100">Save Changes</button>
          </form>
          <div class="mt-3 small text-muted">App ID: <code><?php echo h($app['application_uuid']); ?></code></div>
          <div class="small text-muted">Created: <?php echo h($app['created_at']); ?></div>
          <div class="small text-muted">Updated: <?php echo h($app['updated_at']); ?></div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
