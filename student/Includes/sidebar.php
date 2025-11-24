<?php
// Active-state helpers
$current = basename($_SERVER['PHP_SELF']);
function isActive($files){ $files=(array)$files; return in_array($GLOBALS['current'],$files,true); }
function itemActive($files){ return isActive($files) ? 'active' : ''; }
function collapseShow($files){ return isActive($files) ? 'show' : ''; }
function collapsedClass($files){ return isActive($files) ? '' : 'collapsed'; }
function ariaExpanded($files){ return isActive($files) ? 'true' : 'false'; }
?>
<style>
  :root{
    --ughe-red: #b41d1f; --ughe-red-dark: #8f1718;
    --ughe-red-10: rgba(180,29,31,.10);
    --ughe-red-16: rgba(180,29,31,.16);
    --ughe-red-22: rgba(180,29,31,.22);
    --sidebar-text: #ffffff; --sidebar-dim: rgba(255,255,255,.78);
  }
  #accordionSidebar{background:linear-gradient(180deg,var(--ughe-red) 0%,var(--ughe-red-dark) 100%)!important;color:var(--sidebar-text)!important;}
  #accordionSidebar .sidebar-brand{background:linear-gradient(90deg,var(--ughe-red-dark),var(--ughe-red))!important;color:var(--sidebar-text)!important;padding:.9rem .75rem;}
  #accordionSidebar .sidebar-brand .sidebar-brand-icon img{height:36px;width:auto;display:block;filter:drop-shadow(0 2px 4px rgba(0,0,0,.25));}
  #accordionSidebar .sidebar-brand-text{color:var(--sidebar-text)!important;font-weight:800;letter-spacing:.3px;}
  #accordionSidebar .sidebar-divider{border-top:1px solid rgba(255,255,255,.18);margin:.6rem 0;}
  #accordionSidebar .sidebar-heading{color:var(--sidebar-dim)!important;text-transform:uppercase;font-size:.72rem;letter-spacing:.06em;padding:.55rem 1rem .25rem 1rem;}
  #accordionSidebar .nav-link{color:var(--sidebar-text)!important;border-left:3px solid transparent;padding:.65rem 1rem;display:flex;align-items:center;gap:.55rem;transition:background-color .2s,border-color .2s,color .2s;white-space:nowrap;}
  #accordionSidebar .nav-link i{color:var(--sidebar-text);opacity:.95;width:1.1rem;text-align:center;}
  #accordionSidebar .nav-link:hover{background:var(--ughe-red-16)!important;border-left-color:#fff;}
  #accordionSidebar .nav-item.active>.nav-link{background:var(--ughe-red-22)!important;border-left-color:#fff;font-weight:700;}
  #accordionSidebar .collapse.show,#accordionSidebar .collapsing{background:var(--ughe-red-10)!important;}
  #accordionSidebar .collapse-inner{background:transparent!important;padding:.5rem 0!important;}
  #accordionSidebar .collapse-inner .collapse-header{color:var(--sidebar-dim)!important;text-transform:uppercase;font-size:.7rem;letter-spacing:.05em;padding:.25rem 1.25rem;}
  #accordionSidebar .collapse-item{color:var(--sidebar-text)!important;padding:.5rem 1.25rem;border-left:3px solid transparent;transition:background-color .2s,border-color .2s,color .2s,padding-left .2s;}
  #accordionSidebar .collapse-item:hover{background:var(--ughe-red-16)!important;color:#fff!important;border-left-color:#fff;padding-left:1.35rem;}
  #accordionSidebar .collapse-item.active{background:var(--ughe-red-22)!important;border-left-color:#fff;font-weight:600;}
  #accordionSidebar{scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.35) transparent;}
  #accordionSidebar::-webkit-scrollbar{width:8px;}
  #accordionSidebar::-webkit-scrollbar-thumb{background:rgba(255,255,255,.35);border-radius:8px;}
  #accordionSidebar::-webkit-scrollbar-track{background:transparent;}
</style>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
  <!-- Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
    <div class="sidebar-brand-icon">
      <img src="../logo.jpeg" alt="Logo">
    </div>
    <div class="sidebar-brand-text mx-3">UGHE MIS</div>
  </a>

  <hr class="sidebar-divider my-0">

  <!-- Dashboard -->
  <li class="nav-item <?php echo itemActive(['index.php']); ?>">
    <a class="nav-link" href="index.php">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Student Dashboard</span>
    </a>
  </li>

  <hr class="sidebar-divider">

  <!-- Request Document -->
  <div class="sidebar-heading">Request Document</div>
  <li class="nav-item">
    <a class="nav-link <?php echo collapsedClass(['request.php']); ?>" href="#" data-toggle="collapse" data-target="#collapseDocs"
       aria-expanded="<?php echo ariaExpanded(['request.php']); ?>" aria-controls="collapseDocs">
      <i class="fas fa-user-graduate"></i>
      <span>Request Document</span>
    </a>
    <div id="collapseDocs" class="collapse <?php echo collapseShow(['request.php']); ?>" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Request Document</h6>
        <a class="collapse-item <?php echo itemActive(['request.php']); ?>" href="request.php">Request Documents</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Attendance -->
  <div class="sidebar-heading">Attendance</div>
  <li class="nav-item">
    <a class="nav-link <?php echo collapsedClass(['viewAttendance.php']); ?>" href="#" data-toggle="collapse" data-target="#collapseAttendance"
       aria-expanded="<?php echo ariaExpanded(['viewAttendance.php']); ?>" aria-controls="collapseAttendance">
      <i class="fa fa-calendar-alt"></i>
      <span>View Attendance</span>
    </a>
    <div id="collapseAttendance" class="collapse <?php echo collapseShow(['viewAttendance.php']); ?>" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">View Attendance</h6>
        <a class="collapse-item <?php echo itemActive(['viewAttendance.php']); ?>" href="viewAttendance.php">View Attendance</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Grades -->
  <div class="sidebar-heading">Grades</div>
  <li class="nav-item">
    <a class="nav-link <?php echo collapsedClass(['viewmarks.php']); ?>" href="#" data-toggle="collapse" data-target="#collapseGrades"
       aria-expanded="<?php echo ariaExpanded(['viewmarks.php']); ?>" aria-controls="collapseGrades">
      <i class="fa fa-graduation-cap"></i>
      <span>View Grades</span>
    </a>
    <div id="collapseGrades" class="collapse <?php echo collapseShow(['viewmarks.php']); ?>" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">View Grades</h6>
        <a class="collapse-item <?php echo itemActive(['viewmarks.php']); ?>" href="viewmarks.php">View Grades Report</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Transcript -->
  <div class="sidebar-heading">Transcript</div>
  <li class="nav-item">
    <a class="nav-link <?php echo collapsedClass(['transcript.php']); ?>" href="#" data-toggle="collapse" data-target="#collapseTranscript"
       aria-expanded="<?php echo ariaExpanded(['transcript.php']); ?>" aria-controls="collapseTranscript">
      <i class="fa fa-file-alt"></i>
      <span>View Transcript</span>
    </a>
    <div id="collapseTranscript" class="collapse <?php echo collapseShow(['transcript.php']); ?>" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">View Transcript</h6>
        <a class="collapse-item <?php echo itemActive(['transcript.php']); ?>" href="transcript.php">View Transcript</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Timetable -->
  <div class="sidebar-heading">Timetable</div>
  <li class="nav-item">
    <a class="nav-link <?php echo collapsedClass(['viewTimeTable.php']); ?>" href="#" data-toggle="collapse" data-target="#collapseTimetable"
       aria-expanded="<?php echo ariaExpanded(['viewTimeTable.php']); ?>" aria-controls="collapseTimetable">
      <i class="fa fa-clock"></i>
      <span>View Timetable</span>
    </a>
    <div id="collapseTimetable" class="collapse <?php echo collapseShow(['viewTimeTable.php']); ?>" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">View Timetable</h6>
        <a class="collapse-item <?php echo itemActive(['viewTimeTable.php']); ?>" href="viewTimeTable.php">View Timetable</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Grades Report / Manage (if students should see it) -->
  <div class="sidebar-heading">Grades Report</div>
  <li class="nav-item">
    <a class="nav-link <?php echo collapsedClass(['takemarks.php','viewmarks.php']); ?>" href="#" data-toggle="collapse" data-target="#collapseGradesManage"
       aria-expanded="<?php echo ariaExpanded(['takemarks.php','viewmarks.php']); ?>" aria-controls="collapseGradesManage">
      <i class="fa fa-tasks"></i>
      <span>Manage Grades</span>
    </a>
    <div id="collapseGradesManage" class="collapse <?php echo collapseShow(['takemarks.php','viewmarks.php']); ?>" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Manage Grades</h6>
        <a class="collapse-item <?php echo itemActive(['takemarks.php']); ?>" href="takemarks.php">Record Grades</a>
        <a class="collapse-item <?php echo itemActive(['viewmarks.php']); ?>" href="viewmarks.php">View Grades Report</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Wellness Support -->
  <div class="sidebar-heading">Wellness Support</div>
  <li class="nav-item">
    <a class="nav-link <?php echo collapsedClass(['wellness.php','wellness_solved.php']); ?>" href="#" data-toggle="collapse" data-target="#collapseWellness"
       aria-expanded="<?php echo ariaExpanded(['wellness.php','wellness_solved.php']); ?>" aria-controls="collapseWellness">
      <i class="fa fa-heartbeat"></i>
      <span>Wellness Support Requests</span>
    </a>
    <div id="collapseWellness" class="collapse <?php echo collapseShow(['wellness.php','wellness_solved.php']); ?>" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Wellness Support</h6>
        <a class="collapse-item <?php echo itemActive(['wellness.php']); ?>" href="wellness.php">New Request</a>
        <a class="collapse-item <?php echo itemActive(['wellness_solved.php']); ?>" href="wellness_solved.php">Solved Wellness Support</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">
</ul>
