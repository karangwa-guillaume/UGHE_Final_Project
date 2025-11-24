<?php 
include 'Includes/dbcon.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>UGHE MIS — University Management Information System</title>
  <link href="logo.jpeg" rel="icon" />
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css" />
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="css/ruang-admin.min.css" rel="stylesheet" />
  <style>
    :root{
      --ughe-red: #b41d1f;
      --ughe-red-dark: #8f1718;
    }
    body{ display:flex; flex-direction:column; min-height:100vh; margin:0; }
    /* Header */
    header {
      background:#fff; color:#000; padding:14px 20px;
      display:flex; align-items:center; justify-content:space-between;
      border-bottom:1px solid #eee;
    }
    header img{ height:56px; width:auto; margin-right:12px; }
    .brand{ display:flex; align-items:center; gap:12px; }
    .brand h4{ margin:0; font-weight:800; letter-spacing:.3px; }
    header a{ margin-left:14px; }
    .header-login{
      transition: background-color .2s ease, color .2s ease, border-color .2s ease;
    }
    .header-login:hover,.header-login:focus{
      background:var(--ughe-red) !important; border-color:var(--ughe-red) !important; color:#fff !important;
    }

    /* Hero */
    .hero{
      position:relative; isolation:isolate; color:#fff;
      background:url('bg.jpg') center/cover no-repeat;
    }
    .hero::before{
      content:""; position:absolute; inset:0;
      background:linear-gradient(120deg, rgba(180,29,31,.92), rgba(180,29,31,.70));
      z-index:0;
    }
    .hero .container{ position:relative; z-index:1; }
    .hero .badge-pill{
      background:rgba(255,255,255,.14); color:#fff; font-weight:600;
      padding:.5rem .85rem; border-radius:999px; letter-spacing:.3px;
    }

    /* Cards */
    .feature-card{
      border:0; box-shadow:0 10px 25px rgba(0,0,0,.06); height:100%;
      transition:transform .15s ease, box-shadow .15s ease;
    }
    .feature-card:hover{ transform:translateY(-2px); box-shadow:0 14px 30px rgba(0,0,0,.09); }
    .icon-pill{
      display:inline-flex; align-items:center; justify-content:center;
      width:44px; height:44px; border-radius:10px; background:rgba(180,29,31,.10); color:var(--ughe-red);
      margin-right:.5rem;
    }

    /* CTA */
    .cta{
      background:linear-gradient(120deg, var(--ughe-red) 0%, #cc3032 100%);
      color:#fff;
    }

    /* Footer */
    footer{
      background:#111; color:#ccc; margin-top:auto;
    }
    footer a{ color:#fff; text-decoration:underline; text-underline-offset:2px; }
    footer a:hover{ text-decoration:none; }
    .social a{
      display:inline-flex; align-items:center; justify-content:center;
      width:44px; height:44px; border-radius:8px; background:rgba(255,255,255,.10); color:#fff; margin-right:.5rem;
    }
    .social a:hover{ background:rgba(255,255,255,.18); }

    .back-to-top{
      position:fixed; right:22px; bottom:22px; width:56px; height:56px; border-radius:999px;
      background:rgba(0,0,0,.25); color:#fff; border:none; display:flex; align-items:center; justify-content:center;
    }
    .back-to-top:hover{ background:rgba(0,0,0,.35); }
  </style>
</head>
<body>

<!-- HEADER -->
<header>
  <div class="brand">
    <img src="logo.jpeg" alt="UGHE logo" />
    <h4 class="mb-0">UGHE MIS</h4>
  </div>
  <div class="d-flex align-items-center">
    <a href="admissions/apply.php" class="btn btn-outline-danger btn-sm">
      <i class="fas fa-user-plus me-1"></i> Apply Now
    </a>
    <a href="login.php" class="btn btn-light btn-sm header-login">
      <i class="fas fa-sign-in-alt me-1"></i> Login
    </a>
  </div>
</header>

<!-- MAIN -->
<main id="content">

  <!-- HERO -->
  <section class="hero">
    <div class="container py-5 py-lg-6">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="badge-pill mb-3">University Management Information System</span>
          <h1 class="display-5 fw-bold mb-3">Run academics & student services — in one place</h1>
          <p class="lead mb-4">
            UGHE MIS unifies admissions, enrollment, timetabling, grades, transcripts, and student services.
            Secure, role-based, and built for real academic operations.
          </p>
          <div class="d-flex flex-wrap gap-2">
            <a href="admissions/apply.php" class="btn btn-light btn-lg">
              <i class="fas fa-user-check me-2"></i> Apply Now
            </a>
            <a href="admissions/status.php" class="btn btn-outline-light btn-lg">
              <i class="fas fa-search me-2"></i> Track Application
            </a>
            <a href="login.php" class="btn btn-outline-light btn-lg">
              <i class="fas fa-lock-open me-2"></i> Login
            </a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="bg-white text-dark rounded-3 shadow p-4 p-md-5">
            <h5 class="fw-bold mb-3">
              <span class="icon-pill"><i class="fas fa-bolt"></i></span> Highlights
            </h5>
            <ul class="mb-0 ps-3">
              <li class="mb-2">Central student record (admissions ➝ alumni)</li>
              <li class="mb-2">Timetable & course management</li>
              <li class="mb-2">Grades, transcripts & reports</li>
              <li class="mb-2">Document requests & wellness support</li>
              <li class="mb-0">RBAC security & audit trails</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CORE MODULES -->
  <section id="modules" class="py-5 bg-light">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold mb-2">Core Modules</h2>
        <p class="text-muted mb-0">Everything essential to manage academic life-cycle and student services.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="card feature-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <span class="icon-pill"><i class="fas fa-user-check"></i></span>
                <h5 class="mb-0">Admissions & Records</h5>
              </div>
              <p class="text-muted mb-3">Applications, student profile, enrollment & cohorts—end-to-end record management.</p>
              <div class="d-flex gap-2">
                <a href="admissions/apply.php" class="btn btn-sm btn-outline-danger">Apply</a>
                <a href="admissions/status.php" class="btn btn-sm btn-outline-secondary">Track</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card feature-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <span class="icon-pill"><i class="fas fa-calendar-week"></i></span>
                <h5 class="mb-0">Academics</h5>
              </div>
              <p class="text-muted mb-0">Courses, timetable, attendance capture, assessments, grades & transcripts.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card feature-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <span class="icon-pill"><i class="fas fa-concierge-bell"></i></span>
                <h5 class="mb-0">Student Services</h5>
              </div>
              <p class="text-muted mb-0">Document requests, wellness support, notifications & case tracking.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="card feature-card">
            <div class="card-body">
              <div class="d-flex align-items-center mb-3">
                <span class="icon-pill"><i class="fas fa-chart-line"></i></span>
                <h5 class="mb-0">Analytics & Admin</h5>
              </div>
              <p class="text-muted mb-0">Exports, dashboards, RBAC, audit logs, data governance & backups.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- quick stats -->
      <div class="row text-center g-4 mt-1">
        <div class="col-6 col-lg-3">
          <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="h4 fw-bold mb-0">Multi-Campus</div>
            <div class="text-muted">Butaro & beyond</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="h4 fw-bold mb-0">99.9%</div>
            <div class="text-muted">Uptime target</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="h4 fw-bold mb-0">Secure</div>
            <div class="text-muted">RBAC + audit</div>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="p-4 bg-white rounded-3 shadow-sm h-100">
            <div class="h4 fw-bold mb-0">Exports</div>
            <div class="text-muted">CSV / PDF</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WHY -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold mb-2">Why UGHE MIS</h2>
        <p class="text-muted mb-0">Purpose-built for academic operations with clear roles and guardrails.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card feature-card">
            <div class="card-body">
              <h6 class="fw-bold mb-2"><i class="fas fa-shield-alt text-danger me-2"></i> Security & Privacy</h6>
              <p class="text-muted mb-0">Encrypted in transit/at rest, role-based access, and auditability for every sensitive action.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card">
            <div class="card-body">
              <h6 class="fw-bold mb-2"><i class="fas fa-people-arrows text-danger me-2"></i> Role-Aligned UX</h6>
              <p class="text-muted mb-0">Students, Faculty, Program Leads, and Administrators get the tools and views they need—no clutter.</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card">
            <div class="card-body">
              <h6 class="fw-bold mb-2"><i class="fas fa-stream text-danger me-2"></i> End-to-End Flow</h6>
              <p class="text-muted mb-0">From admissions to transcripts and services—data flows consistently across the student lifecycle.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FINAL CTA -->
  <section class="cta py-5 text-center">
    <div class="container">
      <h3 class="fw-bold mb-3">Ready to access your dashboard?</h3>
      <p class="mb-4">Use your institutional credentials to sign in.</p>
      <a href="login.php" class="btn btn-light btn-lg me-2">
        <i class="fas fa-unlock me-2"></i> Login
      </a>
      <a href="admissions/apply.php" class="btn btn-outline-light btn-lg">
        <i class="fas fa-user-plus me-2"></i> Apply Now
      </a>
    </div>
  </section>

</main>

<!-- FOOTER -->
<footer>
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="d-flex align-items-center">
          <img src="logo.jpeg" alt="UGHE logo" style="height:48px;" />
          <div class="ms-3">
            <div class="h5 fw-bold text-white mb-0">UGHE MIS</div>
            <small class="text-muted">University Management Information System</small>
          </div>
        </div>
        <p class="mt-3 mb-0 small">© <span id="year"><?php echo date('Y'); ?></span> UGHE. All Rights Reserved.</p>
      </div>
      <div class="col-md-3">
        <h6 class="text-white">Contact</h6>
        <ul class="list-unstyled small mb-0">
          <li>Butaro, Burera, Rwanda</li>
          <li>Office Hours: 8:00 – 17:00</li>
          <li><a href="tel:+250786405072">+250 786 405 072</a></li>
          <li><a href="mailto:info@ughe.org">info@ughe.org</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="text-white">Connect</h6>
        <div class="social mt-2">
          <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="https://twitter.com/UGHE_Rwanda" target="_blank" rel="noopener" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
          <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
  </div>
</footer>

<!-- Back to top -->
<button class="back-to-top" id="backToTop" aria-label="Back to top">
  <i class="fas fa-arrow-up"></i>
</button>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/ruang-admin.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    // Safe year setter (avoids document.write)
    var y = document.getElementById('year');
    if (y && (!y.textContent || !y.textContent.trim())) {
      y.textContent = new Date().getFullYear();
    }

    // Back to top
    var btt = document.getElementById('backToTop');
    if (btt) {
      btt.addEventListener('click', function(){
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  });
</script>
</body>
</html>
