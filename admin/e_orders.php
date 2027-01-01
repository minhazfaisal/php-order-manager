<?php
// db connection
include "../db.php";

// select query
// if( isset( $_GET['id'] ) ){

  // $edit_id = $_GET['id'];

  // $selectsql = "SELECT * FROM table_name where id = $edit_id";

  // $result = $conn -> query( $selectsql );

  // if( $result -> num_rows > 0 ){

    // while( $final = $result -> fetch_assoc() ){ 

// 2. SELECT QUERY (loads data from customer + order_items)
$order_rows = [];
if (isset($_GET['id'])) {
    $edit_id = (int) $_GET['id'];

    $selectsql = "
        SELECT
            c.id AS order_id,
            c.c_name,
            c.b_loc,
            c.c_phone,
            c.comment,
            oi.id AS item_id,
            oi.i_name,
            oi.i_unit,
            oi.i_qty
        FROM customer c
        LEFT JOIN order_items oi ON oi.c_id = c.id
        WHERE c.id = $edit_id
        ORDER BY oi.id ASC
    ";

    $result = $conn->query($selectsql);
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $order_rows[] = $row;
        }
    }
}

if (empty($order_rows)) {
    die("Order not found.");
}

$order = $order_rows[0];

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
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/media.css">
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
          <h1 class="mt-4">Edit Orders</h1>
          <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="admin.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Edit Orders</li>
          </ol>

          <div class="card mb-4 border-0">
            
            <div class="card-body p-0 ">
              <!-- form -->
              <div class="form e_form">
                <form action="#" method="post" data-bs-validate="valid" novalidate>
                  <div class="row ">
                    <!-- NAME -->
                    <div class="form-field col-sm-4 col-12 mb_15">
                      <label for="c_name" class="form-label label">CUSTOMER NAME</label>
                      <input type="text" name="c_name" class="form-control" id="c_name" placeholder="John Doe"
                        required>
                      <div class="valid-feedback">Looks good.</div>
                      <div class="invalid-feedback">Name is required</div>
                    </div>
                    <!-- LOCATION -->
                    <div class="form-field col-sm-4 col-12 mb_15">
                      <label for="b_loc" class="form-label label">BRANCH LOCATION</label>
                      <input type="text" name="b_loc" class="form-control " id="b_loc" placeholder="New York" required>
                      <div class="valid-feedback">Looks good.</div>
                      <div class="invalid-feedback">Location is required</div>
                    </div>
                    <!-- PHONE -->
                    <div class="form-field col-sm-4 col-12 mb_15">
                      <label for="c_phone" class="form-label label">Phone Number</label>
                      <input type="tel" name="c_phone" class="form-control" id="c_phone" placeholder="880 1671238545" required>
                      <div class="valid-feedback">Looks good.</div>
                      <div class="invalid-feedback">Phone number is required</div>
                  </div>
                  </div>
                  <!-- item, unit, qty -->
                  
                      <div class="row">

                        <!-- ITEM -->
                        <div class="form-field col-md-6 col-sm-12 col-12 mb_15">
                          <label for="i_name" class="form-label label item-label">
                            ITEM 1 NAME
                          </label>
                          <input type="text" name="i_name[]" class="form-control item-name" id="i_name"
                            placeholder="Item's Name" required>
                          <div class="valid-feedback">Looks good.</div>
                          <div class="invalid-feedback">Item name is required</div>
                        </div>

                        <!-- UNIT -->
                        <div class="form-field col-md-3 col-sm-4 col mb_15">
                          <label for="i_unit" class="form-label label item-unit-label">
                            UNIT
                          </label>
                          <select id="i_unit" name="i_unit[]" class="form-control item-unit" required>
                            <option value="" selected disabled>...</option>
                            <option value="KG">KG</option>
                            <option value="PKT">PKT</option>
                          </select>
                          <div class="valid-feedback">Looks good.</div>
                          <div class="invalid-feedback">Unit is required</div>
                        </div>

                        <!-- QTY -->
                        <div class="form-field col-md-3 col-sm-4 col mb_15">
                          <label for="i_qty" class="form-label label item-qty-label">
                            QTY
                          </label>
                          <input type="number" name="i_qty[]" class="form-control item-qty" id="i_qty" min="1"
                            placeholder="2" required>
                          <div class="valid-feedback">Looks good.</div>
                          <div class="invalid-feedback">Unit is required</div>
                        </div>
                        

                      </div>
                    
                  

                  <div class="row">
                    <!-- COMMENT -->
                    <div class="form-field col-md-12 mb_15">
                      <label for="i_comm" class="form-label label">COMMENT</label>
                      <textarea class="form-control t_area" name="i_comm" id="i_comm" rows="2"
                        placeholder="Enter any comments here..."></textarea>
                    </div>
                  </div>
                  <div class="row ">
                    <div class="form-field col-md-12">
                      <!-- SUBMIT -->
                      <button type="submit" name="i_submit" class="btn btn_submit">SUBMIT ORDER</button>
                    </div>
                  </div>
                  
                </form>
              </div>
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
<?php

//     }

//   }else{
//      header('Location:v_orders.php');
//   }

// }else{
//    header('Location:v_orders.php');
// }

?>