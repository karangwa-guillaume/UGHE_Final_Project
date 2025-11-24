<?php 
  // Assuming you already have session started and $conn connected
  $query = "SELECT * FROM tbladmin WHERE Id = " . $_SESSION['name'];
  $rs = $conn->query($query);
  $num = $rs->num_rows;
  $rows = $rs->fetch_assoc();
  $fullName = $rows['firstName'] . " " . $rows['lastName'];
?>

<style>
  /* Navbar background white */
  nav.navbar {
    background-color: #ffffff !important;
  }
  /* Text and icons black */
  nav.navbar, 
  nav.navbar .nav-link, 
  nav.navbar .navbar-search input,
  nav.navbar .navbar-search button,
  nav.navbar .dropdown-menu {
    color: #000000 !important;
  }

  nav.navbar .dropdown-menu {
    background-color: #fff !important;
    border: 1px solid #ddd;
  }

  /* Make search input background white with black text */
  nav.navbar .navbar-search input {
    background-color: #fff !important;
    color: #000 !important;
  }

  /* Search button */
  nav.navbar .navbar-search button {
    background-color: #000 !important;
    border-color: #000 !important;
    color: #fff !important;
  }

  /* Dropdown menu links color */
  nav.navbar .dropdown-item {
    color: #000 !important;
  }
  nav.navbar .dropdown-item:hover {
    background-color: #f1f1f1 !important;
  }

  /* User name text color */
  nav.navbar .text-black {
    color: #000 !important;
  }

  /* Divider color */
  .topbar-divider {
    border-left: 1px solid #ccc !important;
  }
</style>

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">
  <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3">
    <i class="fa fa-bars" style="color: #000;"></i>
  </button>
  <div class="text-black big" style="margin-left:100px;"><b></b></div>
  <ul class="navbar-nav ml-auto">
    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
         aria-haspopup="true" aria-expanded="false" style="color: #000;">
        <i class="fas fa-search fa-fw"></i>
      </a>
      <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
           aria-labelledby="searchDropdown">
        <form class="navbar-search">
          <div class="input-group">
            <input type="text" class="form-control border-1 small" placeholder="What do you want to look for?"
                   aria-label="Search" aria-describedby="basic-addon2" style="border-color: #3f51b5;">
            <div class="input-group-append">
              <button class="btn btn-dark" type="button">
                <i class="fas fa-search fa-sm"></i>
              </button>
            </div>
          </div>
        </form>
      </div>
    </li>

    <div class="topbar-divider d-none d-sm-block"></div>

    <li class="nav-item dropdown no-arrow">
      <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
         aria-haspopup="true" aria-expanded="false" style="color: #000;">
        <img class="img-profile rounded-circle" src="img/user-icn.png" style="max-width: 60px" alt="User Icon">
        <span class="ml-2 d-none d-lg-inline text-black small"><b>Welcome <?php echo htmlspecialchars($fullName); ?></b></span>
      </a>
      <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="logout.php">
          <i class="fas fa-power-off fa-fw mr-2 text-danger"></i>
          Logout
        </a>
      </div>
    </li>
  </ul>
</nav>
