<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <title>Modernize Free</title>
  <link rel="shortcut icon" type="image/png" href="../Assets/Template/Seller/images/logos/favicon.png" />
  <link rel="stylesheet" href="../Assets/Template/Seller/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="../Seller/Homepage.php" class="text-nowrap logo-img">
            <img src="../Assets/Template/Main/images/logo.svg" width="180" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/HomePage.php" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Admin Dashboard</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Admin COMPONENTS</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/Brand.php" aria-expanded="false">
                <span>
                 
                </span>
                <span class="hide-menu">Add Brands</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/Category.php" aria-expanded="false">
                <span>
                 
                </span>
                <span class="hide-menu">Add Category</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/SubCategory.php" aria-expanded="false">
                <span>
               
                </span>
                <span class="hide-menu">Add Subcategory</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/District.php" aria-expanded="false">
                <span>
                
                </span>
                <span class="hide-menu">Add District</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/Place.php" aria-expanded="false">
                <span>
                 
                </span>
                <span class="hide-menu">Add Place</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/AddCoupon.php" aria-expanded="false">
                <span>
                
                </span>
                <span class="hide-menu">Add Coupon</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/User.php" aria-expanded="false">
                <span>
                 
                </span>
                <span class="hide-menu">User List</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/SellerList.php" aria-expanded="false">
                <span>
                 
                </span>
                <span class="hide-menu">Seller List</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/AcceptedSellers.php" aria-expanded="false">
                <span>
                 
                </span>
                <span class="hide-menu">Accepted Sellers</span>
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link" href="../Admin/RejectedSellers.php" aria-expanded="false">
                <span>
               
                </span>
                <span class="hide-menu">Rejected Sellers</span>
              </a>
            </li>
            
            
            
            
          </ul>
          
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
             
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <img src="../Assets/Template/Seller/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="../Admin/MyProfile.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>
                    <a href="../Logout.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>


  <script src="../Assets/Template/Seller/libs/jquery/dist/jquery.min.js"></script>
  <script src="../Assets/Template/Seller/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../Assets/Template/Seller/js/sidebarmenu.js"></script>
  <script src="../Assets/Template/Seller/js/app.min.js"></script>
  <script src="../Assets/Template/Seller/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../Assets/Template/Seller/libs/simplebar/dist/simplebar.js"></script>
  <script src="../Assets/Template/Seller/js/dashboard.js"></script>