<?php
// admin/applications/index.php
error_reporting(0);
include __DIR__ . '/../../Includes/dbcon.php';
include __DIR__ . '/../../Includes/session2.php'; // staff/admin guard

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// ---------- Inline status update (POST) ----------
$STATUS_VALUES = ['Submitted','Under Review','Waitlisted','Accepted','Rejected'];

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status'])) {
  $id = (int)($_POST['app_id'] ?? 0);
  $st = trim($_POST['status_new'] ?? '');

  if ($id > 0 && in_array($st, $STATUS_VALUES, true)) {
    if ($upd = $conn->prepare("UPDATE applications SET status=? WHERE app_id=?")) {
      $upd->bind_param('si', $st, $id);
      $upd->execute();
      $upd->close();
    }
  }
  // preserve current filters after update
  header("Location: index.php?".http_build_query($_GET));
  exit;
}

// ---------- Filters (GET) ----------
$q      = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$prog   = (int)($_GET['program_id'] ?? 0);

$where = []; $params = []; $types = '';

if ($q !== '') {
  $where[] = "(a.first_name LIKE CONCAT('%',?,'%') OR a.last_name LIKE CONCAT('%',?,'%') OR a.email LIKE CONCAT('%',?,'%') OR a.application_uuid=?)";
  array_push($params, $q, $q, $q, $q);
  $types .= 'ssss';
}
if ($status !== '' && in_array($status, $STATUS_VALUES, true)) {
  $where[] = "a.status=?";
  $params[] = $status;
  $types   .= 's';
}
if ($prog > 0) {
  $where[] = "a.program_id=?";
  $params[] = $prog;
  $types   .= 'i';
}

// ---------- Query ----------
$sql = "SELECT a.app_id, a.application_uuid, a.first_name, a.last_name, a.email, a.status, a.intake_term, a.created_at, p.name AS program_name
        FROM applications a
        JOIN programs p ON p.program_id=a.program_id";
if ($where) $sql .= " WHERE ".implode(" AND ", $where);
$sql .= " ORDER BY a.created_at DESC LIMIT 200";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$rs = $stmt->get_result();
$stmt->close();

// Programs for filter
$progs = [];
if ($pg = $conn->query("SELECT program_id, name FROM programs WHERE is_active=1 ORDER BY name")) {
  $progs = $pg->fetch_all(MYSQLI_ASSOC);
  $pg->close();
}

// Helper: status->badge class
function statusClass($s){
  switch ($s) {
    case 'Submitted':     return 'secondary';
    case 'Under Review':  return 'info';
    case 'Waitlisted':    return 'warning';
    case 'Accepted':      return 'success';
    case 'Rejected':      return 'danger';
    default:              return 'secondary';
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Applications — Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="../../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" />
  <link href="../../vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
  <link href="../css/ruang-admin.min.css" rel="stylesheet" />
</head>
<body id="page-top">
<div id="wrapper">

  <?php include __DIR__ . '/../Includes/sidebar.php'; ?>

  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
      <?php include __DIR__ . '/../Includes/topbar.php'; ?>

      <div class="container-fluid" id="container-wrapper">
        <div class="d-sm-flex align-items-center justify-content-between mb-3">
          <h1 class="h3 mb-0 text-gray-800">Applications</h1>
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php">Admin</a></li>
            <li class="breadcrumb-item active" aria-current="page">Applications</li>
          </ol>
        </div>

        <!-- Filters -->
        <form class="row g-2 mb-3" method="get">
          <div class="col-md-4">
            <input name="q" value="<?php echo h($q); ?>" class="form-control" placeholder="Search name, email or Tracking ID">
          </div>
          <div class="col-md-3">
            <select name="program_id" class="form-select form-control">
              <option value="">All Programs</option>
              <?php foreach ($progs as $p): ?>
                <option value="<?php echo (int)$p['program_id']; ?>" <?php echo $prog==$p['program_id']?'selected':''; ?>>
                  <?php echo h($p['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <select name="status" class="form-select form-control">
              <option value="">All Status</option>
              <?php foreach ($STATUS_VALUES as $s): ?>
                <option value="<?php echo h($s); ?>" <?php echo $status===$s?'selected':''; ?>><?php echo h($s); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2 d-grid">
            <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
          </div>
        </form>

        <!-- Table -->
        <div class="card">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Latest Applications</h6>
          </div>
          <div class="table-responsive">
            <table class="table table-striped align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Applicant</th>
                  <th>Email</th>
                  <th>Program</th>
                  <th>Intake</th>
                  <th>Status</th>
                  <th>Submitted</th>
                  <th>View</th>
                  <th>Update</th>
                </tr>
              </thead>
              <tbody>
              <?php $i=1; while($row=$rs->fetch_assoc()): ?>
                <tr>
                  <td><?php echo $i++; ?></td>
                  <td><?php echo h($row['first_name'].' '.$row['last_name']); ?></td>
                  <td><?php echo h($row['email']); ?></td>
                  <td><?php echo h($row['program_name']); ?></td>
                  <td><?php echo h($row['intake_term']); ?></td>
                  <td><span class="badge bg-<?php echo statusClass($row['status']); ?>"><?php echo h($row['status']); ?></span></td>
                  <td><?php echo h($row['created_at']); ?></td>
                  <td><a class="btn btn-sm btn-outline-primary" href="view.php?id=<?php echo (int)$row['app_id']; ?>"><i class="fas fa-folder-open"></i> Open</a></td>
                  <td>
                    <form method="post" class="d-flex gap-2 align-items-center">
                      <input type="hidden" name="app_id" value="<?php echo (int)$row['app_id']; ?>">
                      <select name="status_new" class="form-select form-select-sm">
                        <?php foreach ($STATUS_VALUES as $s): ?>
                          <option <?php echo $row['status']===$s?'selected':''; ?>><?php echo h($s); ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button class="btn btn-sm btn-primary" name="update_status"><i class="fas fa-save"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endwhile; if ($i===1): ?>
                <tr><td colspan="9" class="text-center text-muted">No applications found.</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div><!-- /container-fluid -->
    </div><!-- /content -->

    <?php include __DIR__ . '/../Includes/footer.php'; ?>
  </div><!-- /content-wrapper -->
</div><!-- /wrapper -->

<script src="../../vendor/jquery/jquery.min.js"></script>
<script src="../../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../js/ruang-admin.min.js"></script>
</body>
</html>
