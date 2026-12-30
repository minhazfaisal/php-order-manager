<?php

// db connection
include "../db.php";

// select sql - customer, order_items
$c_selectsql = "SELECT customer.c_name, customer.b_loc, customer.c_phone, customer.c_date, customer.d_date, customer.status, customer.comment, order_items.i_name, order_items.i_unit, order_items.i_qty, order_items.id
FROM customer, order_items
WHERE customer.id = order_items.c_id
ORDER BY order_items.id ASC";

$r_sql = $conn -> query( $c_selectsql );

// echo $r_sql -> num_rows;

?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>OMS</title>
  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
  <link href="css/styles.css" rel="stylesheet" />
  <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
  <!-- topnavbar start -->
  <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <!-- Navbar Brand-->
    <a class="navbar-brand ps-3" href="admin.php">OMS</a>
    <!-- Sidebar Toggle-->
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#">
      <i class="fas fa-bars"></i>
    </button>
    <!-- Navbar Search-->
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
      <div class="input-group">
        <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..."
          aria-describedby="btnNavbarSearch" />
        <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
      </div>
    </form>
    <!-- Navbar-->
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
          aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
          <li><a class="dropdown-item" href="#">Settings</a></li>
          <li><a class="dropdown-item" href="#">Activity Log</a></li>
          <li>
            <hr class="dropdown-divider" />
          </li>
          <li><a class="dropdown-item" href="#">Logout</a></li>
        </ul>
      </li>
    </ul>
  </nav>
  <div id="layoutSidenav">
    <div id="layoutSidenav_nav">
      <!-- sidebar start -->
      <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
          <div class="nav">
            <div class="sb-sidenav-menu-heading">Core</div>
            <a class="nav-link" href="admin.php">
              <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
              Dashboard
            </a>
            <a class="nav-link" href="../form.html" target="_blank">
              <div class="sb-nav-link-icon"><i class="fas fa-edit"></i></div>
              Form
            </a>
            <div class="sb-sidenav-menu-heading">Pages</div>
            <a class="nav-link" href="v_orders.php">
              <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
              View Orders
            </a>
            <a class="nav-link" href="charts.html">
              <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
              Charts
            </a>
            <a class="nav-link" href="tables.html">
              <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
              Tables
            </a>
          </div>
        </div>
        <div class="sb-sidenav-footer">
          <div class="small">Logged in as:</div>
          Admin
        </div>
      </nav>
			<!-- sidebar end -->
    </div>
    <div id="layoutSidenav_content">
			<!-- body main content start -->
      <main>
        <div class="container-fluid px-4">
          <h1 class="mt-4">View Orders</h1>
          <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="admin.php">Dashboard</a></li>
            <li class="breadcrumb-item active">View Orders</li>
          </ol>

          <div class="card mb-4">
            <div class="card-header">
              <i class="fas fa-table me-1"></i>
              All Orders
            </div>
            <div class="card-body">
              <table id="datatablesSimple">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Branch Location</th>
                    <th>Phone Number</th>
                    <th>Order Date</th>
                    <th>Delivery Date</th>
                    <th>Status</th>
                    <th>Comment</th>
                    <th>Item's Name</th>
                    <th>Unit</th>
                    <th>Qty</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tfoot>
                  <tr>
                    <th>Name</th>
                    <th>Branch Location</th>
                    <th>Phone Number</th>
                    <th>Order Date</th>
                    <th>Delivery Date</th>
                    <th>Status</th>
                    <th>Comment</th>
                    <th>Item's Name</th>
                    <th>Unit</th>
                    <th>Qty</th>
                    <th>Action</th>
                  </tr>
                </tfoot>
                <tbody>
                  <?php if( $r_sql -> num_rows > 0 ){ ?>
                  <?php while( $final = $r_sql -> fetch_assoc() ){ ?>
                  <tr>
                    <td><?php echo $final['c_name']; ?></td>
                    <td><?php echo $final['b_loc']; ?></td>
                    <td><?php echo $final['c_phone']; ?></td>
                    <td><?php echo $final['c_date']; ?></td>
                    <td><?php echo $final['d_date']; ?></td>
                    <td><?php echo $final['status']; ?></td>
                    <td><?php echo $final['comment']; ?></td>
                    <td><?php echo $final['i_name']; ?></td>
                    <td><?php echo $final['i_unit']; ?></td>
                    <td><?php echo $final['i_qty']; ?></td>
                    <td>
                      <a href="edit_order.php?id=<?php echo $final['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                      <a href="d_orders.php?id=<?php echo $final['id']; ?>" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                  </tr>
                  <?php } ?>
                  <?php }else{ ?>
                  <tr>
                    <td colspan="11" class="text-center">
                      <h3>No orders found.</h3>
                    </td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </main>
			<!-- body main content end -->
      <!-- footer start -->
      <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
          <div class="d-flex align-items-center justify-content-between small">
            <div class="text-muted">Copyright &copy; OMS 2027</div>
            <div>
              <a href="#">Privacy Policy</a>
              &middot;
              <a href="#">Terms &amp; Conditions</a>
            </div>
          </div>
        </div>
      </footer>
			<!-- footer end -->
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
  </script>
  <script src="js/scripts.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
  <script src="js/datatables-simple-demo.js"></script>
</body>

</html>
