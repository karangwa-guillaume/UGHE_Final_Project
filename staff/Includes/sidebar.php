<?php  
// Get logged-in staff details from session
$staff_id = $_SESSION['name2']; 

$fetch_query2 = mysqli_query($conn, "SELECT * FROM tblstaff WHERE sf_Id = '$staff_id'");
$res2 = mysqli_num_rows($fetch_query2);

$role = ""; // default

if($res2 > 0) { 
    $data2 = mysqli_fetch_array($fetch_query2);
    $role = $data2['role']; // get role from DB
    // Or if you already have role in session:
    // $role = $_SESSION['role'];
}
?>

<style>
  :root{
    --ughe-red: #b41d1f;        /* primary red */
    --ughe-red-dark: #8f1718;   /* darker shade */
    --ughe-red-10: rgba(180, 29, 31, .10);
    --ughe-red-16: rgba(180, 29, 31, .16);
    --ughe-red-22: rgba(180, 29, 31, .22);
    --sidebar-text: #ffffff;
    --sidebar-dim: rgba(255,255,255,.78);
  }

  /* Sidebar container */
  #accordionSidebar {
    background: linear-gradient(180deg, var(--ughe-red) 0%, var(--ughe-red-dark) 100%) !important;
    color: var(--sidebar-text) !important;
  }

  /* Brand */
  #accordionSidebar .sidebar-brand {
    background: linear-gradient(90deg, var(--ughe-red-dark), var(--ughe-red)) !important;
    color: var(--sidebar-text) !important;
    padding: .9rem .75rem;
  }
  #accordionSidebar .sidebar-brand .sidebar-brand-icon img{
    height: 36px;
    width: auto;
    display: block;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,.25));
  }
  #accordionSidebar .sidebar-brand-text{
    color: var(--sidebar-text) !important;
    font-weight: 800;
    letter-spacing: .3px;
  }

  /* Dividers + headings */
  #accordionSidebar .sidebar-divider{
    border-top: 1px solid rgba(255,255,255,.18);
    margin: .6rem 0;
  }
  #accordionSidebar .sidebar-heading{
    color: var(--sidebar-dim) !important;
    text-transform: uppercase;
    font-size: .72rem;
    letter-spacing: .06em;
    padding: .55rem 1rem .25rem 1rem;
  }

  /* Top-level links */
  #accordionSidebar .nav-link{
    color: var(--sidebar-text) !important;
    border-left: 3px solid transparent;
    padding: .65rem 1rem;
    display: flex; align-items: center; gap: .55rem;
    transition: background-color .2s ease, border-color .2s ease, color .2s ease;
    white-space: nowrap;
  }
  #accordionSidebar .nav-link i{
    color: var(--sidebar-text);
    opacity: .95;
    width: 1.1rem; text-align: center;
  }
  #accordionSidebar .nav-link:hover{
    background: var(--ughe-red-16) !important;
    border-left-color: var(--sidebar-text);
  }
  #accordionSidebar .nav-item.active > .nav-link{
    background: var(--ughe-red-22) !important;
    border-left-color: #fff;
    font-weight: 700;
  }

  /* Collapses */
  #accordionSidebar .collapse.show, 
  #accordionSidebar .collapsing{
    background: var(--ughe-red-10) !important;
  }
  #accordionSidebar .collapse-inner{
    background: transparent !important;   /* override any bg-white */
    padding: .5rem 0 !important;
  }
  #accordionSidebar .collapse-inner .collapse-header{
    color: var(--sidebar-dim) !important;
    text-transform: uppercase;
    font-size: .7rem;
    letter-spacing: .05em;
    padding: .25rem 1.25rem;
  }
  #accordionSidebar .collapse-item{
    color: var(--sidebar-text) !important;
    padding: .5rem 1.25rem;
    border-left: 3px solid transparent;
    transition: background-color .2s ease, border-color .2s ease, color .2s ease, padding-left .2s ease;
  }
  #accordionSidebar .collapse-item:hover{
    background: var(--ughe-red-16) !important;
    color: #fff !important;
    border-left-color: #fff;
    padding-left: 1.35rem;
  }
  #accordionSidebar .collapse-item.active{
    background: var(--ughe-red-22) !important;
    border-left-color: #fff;
    font-weight: 600;
  }

  /* Optional: nicer scrollbar */
  #accordionSidebar {
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.35) transparent;
  }
  #accordionSidebar::-webkit-scrollbar{ width: 8px; }
  #accordionSidebar::-webkit-scrollbar-thumb{ background: rgba(255,255,255,.35); border-radius: 8px; }
  #accordionSidebar::-webkit-scrollbar-track{ background: transparent; }
</style>

<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
    <div class="sidebar-brand-icon">
      <img src="../logo.jpeg" alt="Logo">
    </div>
    <div class="sidebar-brand-text mx-3">UGHE MIS</div>
  </a>

  <hr class="sidebar-divider my-0">
  <li class="nav-item active">
    <a class="nav-link" href="index.php">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Wellness Dashboard</span>
    </a>
  </li> 

  <?php if ($role == "HOD") { ?>
    <!-- ================= HOD FULL MENU ================= -->
    <hr class="sidebar-divider">
    <div class="sidebar-heading">Students</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap2">
        <i class="fas fa-user-graduate"></i><span>Manage Students</span>
      </a>
      <div id="collapseBootstrap2" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Manage Students</h6>
          <a class="collapse-item" href="viewStudents.php">View Students</a>
        </div>
      </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Course</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap1">
        <i class="fas fa-book"></i><span>Manage Course</span>
      </a>
      <div id="collapseBootstrap1" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Add Course</h6>
          <a class="collapse-item" href="createcourse.php">Add Course</a>
        </div>
      </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Class Schedule</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap3">
        <i class="fas fa-calendar"></i><span>Manage Schedule</span>
      </a>
      <div id="collapseBootstrap3" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Add Class Schedule</h6>
          <a class="collapse-item" href="createschedule.php">Add Schedule</a>
        </div>
      </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Attendance Report</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapcon">
        <i class="fa fa-calendar-alt"></i><span>Manage Attendance</span>
      </a>
      <div id="collapseBootstrapcon" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Manage Attendance</h6>
          <a class="collapse-item" href="takeAttendance.php">Take Attendance</a>
          <a class="collapse-item" href="viewAttendance.php">View Attendance Report</a>
        </div>
      </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Grades Report</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapconi">
        <i class="fa fa-graduation-cap"></i><span>Manage Grades</span>
      </a>
      <div id="collapseBootstrapconi" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Manage Grades</h6>
          <a class="collapse-item" href="takemarks.php">Record Grades</a>
          <a class="collapse-item" href="viewmarks.php">View Grades Report</a>
        </div>
      </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Wellness Support</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapconii">
        <i class="fa fa-heart"></i><span>Wellness Support Requests</span>
      </a>
      <div id="collapseBootstrapconii" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Wellness Support</h6>
          <a class="collapse-item" href="wellness.php">New Request</a>
          <a class="collapse-item" href="wellness_solved.php">Solved Wellness Support</a>
        </div>
      </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Documents Requested</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapconl">
        <i class="fa fa-file"></i><span>Documents Requested</span>
      </a>
      <div id="collapseBootstrapconl" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Documents</h6>
          <a class="collapse-item" href="request_response.php">Documents Requested</a>
          <a class="collapse-item" href="request_report.php">File Requested Report</a>
        </div>
      </div>
    </li>

  <?php } elseif ($role == "Lecturer") { ?>
    <!-- ================= LECTURER MENU ================= -->
    <hr class="sidebar-divider">
    <div class="sidebar-heading">Attendance Report</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapcon">
        <i class="fa fa-calendar-alt"></i><span>Manage Attendance</span>
      </a>
      <div id="collapseBootstrapcon" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Manage Attendance</h6>
          <a class="collapse-item" href="takeAttendance.php">Take Attendance</a>
          <a class="collapse-item" href="viewAttendance.php">View Attendance Report</a>
        </div>
      </div>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Grades</div>
    <li class="nav-item">
      <a class="nav-link" href="takemarks.php"><i class="fa fa-graduation-cap"></i><span>Record Grades</span></a>
      <a class="nav-link" href="viewmarks.php"><i class="fa fa-chart-bar"></i><span>View Grades Report</span></a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Wellness Support</div>
    <li class="nav-item">
      <a class="nav-link" href="wellness.php"><i class="fa fa-heart"></i><span>New Wellness Request</span></a>
      <a class="nav-link" href="wellness_solved.php"><i class="fa fa-check"></i><span>Solved Wellness Support</span></a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Documents Requested</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapconl">
        <i class="fa fa-file"></i><span>Documents Requested</span>
      </a>
      <div id="collapseBootstrapconl" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Documents</h6>
          <a class="collapse-item" href="request_response.php">Documents Requested</a>
          <a class="collapse-item" href="request_report.php">File Requested Report</a>
        </div>
      </div>
    </li>

  <?php } elseif ($role == "Wellness") { ?>
    <!-- ================= WELLNESS MENU ================= -->
    <hr class="sidebar-divider">
    <div class="sidebar-heading">Wellness Support</div>
    <li class="nav-item">
      <a class="nav-link" href="wellness.php"><i class="fa fa-heart"></i><span>New Wellness Request</span></a>
      <a class="nav-link" href="wellness_solved.php"><i class="fa fa-check"></i><span>Solved Wellness Support</span></a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Grades</div>
    <li class="nav-item">
      <a class="nav-link" href="viewmarks.php"><i class="fa fa-graduation-cap"></i><span>View Grades Report</span></a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Attendance</div>
    <li class="nav-item">
      <a class="nav-link" href="viewAttendance.php"><i class="fa fa-calendar-alt"></i><span>View Attendance Report</span></a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Documents Requested</div>
    <li class="nav-item">
      <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapconl">
        <i class="fa fa-file"></i><span>Documents Requested</span>
      </a>
      <div id="collapseBootstrapconl" class="collapse">
        <div class="collapse-inner rounded">
          <h6 class="collapse-header">Documents</h6>
          <a class="collapse-item" href="request_response.php">Documents Requested</a>
          <a class="collapse-item" href="request_report.php">File Requested Report</a>
        </div>
      </div>
    </li>
  <?php } else { ?>
    <!-- If role not recognized -->
    <li class="nav-item">
      <a class="nav-link" href="#"><i class="fa fa-ban"></i><span>No Menu Assigned</span></a>
    </li>
  <?php } ?>

  <hr class="sidebar-divider">
</ul>
