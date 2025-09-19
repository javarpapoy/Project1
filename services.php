<?php session_start(); ?>
<?php include('includes/config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>Boat Booking System || Services</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta http-equiv="Content-Language" content="en">

  <!-- External CSS Files -->
  <link href="https://fonts.googleapis.com/css?family=Oswald:400,700|Dancing+Script:400,700|Muli:300,400" rel="stylesheet">
  <link rel="stylesheet" href="fonts/icomoon/style.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="css/bootstrap-datepicker.css">
  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
  <link rel="stylesheet" href="css/aos.css">
  <link href="css/jquery.mb.YTPlayer.min.css" media="all" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/main.css">

  <!-- Vendor CSS Files -->
  <link href="css/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="css/vendor/aos/aos.css" rel="stylesheet">
  <link href="css/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">

    <!-- Navbar -->
    <?php include_once("includes/navbar.php"); ?>

    <!-- Intro Section -->
    <!-- Intro Section -->
<div class="intro-section" style="background-image: url('images/toko.jpg');">
  <div class="overlay"></div>
</div>


    <!-- Service Content Section -->
    <?php
    $limit = 6;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
    $offset = ($page - 1) * $limit;

    $total_query = mysqli_query($con, "SELECT COUNT(*) FROM tblboat");
    $total_row = mysqli_fetch_array($total_query);
    $total_records = $total_row[0];
    $total_pages = ceil($total_records / $limit);

    $query = mysqli_query($con, "SELECT * FROM tblboat LIMIT $limit OFFSET $offset");
    ?>

    <div class="py-5">
      <div class="container">
        <div class="row justify-content-center mb-5">
          <div class="col-md-7 text-center">
            <h3 class="heading-92913 text-black">Our Boat Services</h3>
            <p class="lead">Explore our wide range of boats for booking. Choose the one that fits your need.</p>
          </div>
        </div>
        <div class="row">
          <?php while ($result = mysqli_fetch_array($query)) { ?>
            <div class="col-md-6 col-lg-4 mb-4">
              <div class="service-39381">
                <img src="admin/images/<?php echo $result['Image']; ?>" alt="Boat Image" class="img-fluid">
                <div class="service-details">
                  <h5><?php echo $result['name']; ?></h5>
                  <p><?php echo substr($result['description'], 0, 100); ?>...</p>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>

        <!-- Pagination Links -->
        <div class="pagination justify-content-center">
          <nav aria-label="Page navigation">
            <ul class="pagination">
              <!-- Previous Page Link -->
              <?php if ($page > 1): ?>
                <li class="page-item">
                  <a class="page-link" href="?page=<?php echo $page - 1; ?>" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                  </a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link">&laquo;</span>
                </li>
              <?php endif; ?>

              <!-- Page Numbers -->
              <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                  <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
              <?php endfor; ?>

              <!-- Next Page Link -->
              <?php if ($page < $total_pages): ?>
                <li class="page-item">
                  <a class="page-link" href="?page=<?php echo $page + 1; ?>" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                  </a>
                </li>
              <?php else: ?>
                <li class="page-item disabled">
                  <span class="page-link">&raquo;</span>
                </li>
              <?php endif; ?>
            </ul>
          </nav>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <?php include_once("includes/footer.php"); ?>

  </div>
  <!-- .site-wrap -->

  <!-- loader -->
  <div id="loader" class="show fullscreen">
    <svg class="circular" width="48px" height="48px">
      <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/>
      <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#ff5e15"/>
    </svg>
  </div>

  <!-- Scripts -->
  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/jquery-ui.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/jquery.fancybox.min.js"></script>
  <script src="js/main.js"></script>
</body>

</html>
