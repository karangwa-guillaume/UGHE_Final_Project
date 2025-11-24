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
    background: transparent !important;   /* overrides any bg-white in markup */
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

  /* Scrollbar (optional) */
  #accordionSidebar {
    scrollbar-width: thin;
    scrollbar-color: rgba(255,255,255,.35) transparent;
  }
  #accordionSidebar::-webkit-scrollbar{ width: 8px; }
  #accordionSidebar::-webkit-scrollbar-thumb{ background: rgba(255,255,255,.35); border-radius: 8px; }
  #accordionSidebar::-webkit-scrollbar-track{ background: transparent; }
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
  <li class="nav-item active">
    <a class="nav-link" href="index.php">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>
  </li>

  <hr class="sidebar-divider">

  <!-- Faculty -->
  <div class="sidebar-heading">Faculty</div>
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap"
       aria-expanded="true" aria-controls="collapseBootstrap">
      <i class="fas fa-chalkboard"></i>
      <span>Manage Faculty</span>
    </a>
    <div id="collapseBootstrap" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Manage Faculty</h6>
        <a class="collapse-item" href="createfaculty.php">Create Faculty</a>
      </div>
    </div>
  </li>

  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapusers"
       aria-expanded="true" aria-controls="collapseBootstrapusers">
      <i class="fas fa-code-branch"></i>
      <span>Manage Department</span>
    </a>
    <div id="collapseBootstrapusers" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Manage Department</h6>
        <a class="collapse-item" href="createdepartment.php">Create Department</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Class -->
  <div class="sidebar-heading">Class</div>
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapN"
       aria-expanded="true" aria-controls="collapseBootstrapN">
      <i class="fas fa-chalkboard"></i>
      <span>Manage Classes</span>
    </a>
    <div id="collapseBootstrapN" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Manage Classes</h6>
        <a class="collapse-item" href="createClass.php">Create Class</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Staff -->
  <div class="sidebar-heading">Staff</div>
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapassests"
       aria-expanded="true" aria-controls="collapseBootstrapassests">
      <i class="fas fa-chalkboard-teacher"></i>
      <span>Manage Staff</span>
    </a>
    <div id="collapseBootstrapassests" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Manage Staff</h6>
        <a class="collapse-item" href="createstaff.php">Create Staff</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Wellness Programs -->
  <div class="sidebar-heading">Wellness Programs</div>
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapassestsi"
       aria-expanded="true" aria-controls="collapseBootstrapassestsi">
      <i class="fas fa-hand-holding-heart"></i>
      <span>Wellness Program</span>
    </a>
    <div id="collapseBootstrapassestsi" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Wellness Program</h6>
        <a class="collapse-item" href="createprogram.php">Create Program</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Students -->
  <div class="sidebar-heading">Students</div>
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap2"
       aria-expanded="true" aria-controls="collapseBootstrap2">
      <i class="fas fa-user-graduate"></i>
      <span>Manage Students</span>
    </a>
    <div id="collapseBootstrap2" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Manage Students</h6>
        <a class="collapse-item" href="createStudents.php">Create Students</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Analytics & Report -->
  <div class="sidebar-heading">Analytics & Report</div>
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapv"
       aria-expanded="true" aria-controls="collapseBootstrapv">
      <i class="fas fa-chart-line"></i>
      <span>Analytics & Report</span>
    </a>
    <div id="collapseBootstrapv" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Report</h6>
        <a class="collapse-item" href="report.php">Report Analytics</a>
      </div>
    </div>
  </li>

  <hr class="sidebar-divider">

  <!-- Session & Term -->
  <div class="sidebar-heading">Session & Term</div>
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrapcon"
       aria-expanded="true" aria-controls="collapseBootstrapcon">
      <i class="fa fa-calendar-alt"></i>
      <span>Manage Academic & Term</span>
    </a>
    <div id="collapseBootstrapcon" class="collapse" data-parent="#accordionSidebar">
      <div class="collapse-inner rounded">
        <h6 class="collapse-header">Contribution</h6>
        <a class="collapse-item" href="createSessionTerm.php">Create Academic and Term</a>
      </div>
    </div>
  </li>
  
  <hr class="sidebar-divider">

  <!-- Admissions & Records -->
<div class="sidebar-heading">Admissions & Records</div>
<li class="nav-item">
  <a class="nav-link" href="/UGHE/admin/applications/index.php">
    <i class="fas fa-user-check"></i>
    <span>Applications</span>
  </a>
</li>
<hr class="sidebar-divider">

</ul>
