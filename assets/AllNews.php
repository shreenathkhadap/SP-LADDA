<?php
require('connection.php');


?>

<!DOCTYPE php>
<php lang="en">

  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title>All Newsletters</title>
    <meta content="" name="description" />
    <meta content="" name="keywords" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <!-- Favicons -->
    <!-- <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon"> -->

    <!-- Google Fonts -->
    <!-- <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet" /> -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;1,300;1,500;1,700&family=Poppins:ital,wght@0,100;0,300;0,400;0,500;0,900;1,100;1,200;1,300;1,400;1,500;1,900&family=Roboto+Slab:wght@200&family=Roboto:ital,wght@0,100;0,900;1,100;1,900&display=swap" rel="stylesheet">
    <!-- Vendor CSS Files -->
    <link href="assets/vendor/aos/aos.css" rel="stylesheet" />
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" />
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet" />
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet" />
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet" />
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet" />
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet" />

    <!--  Main CSS File -->
    <link href="assets/css/newsletter.css" rel="stylesheet" />
    <style>
      .whatsapp-float {
        position: fixed;
        bottom: 10%;
        right: 1%;
        z-index: 10000;
        background-color: rgb(255, 255, 255);
        border-radius: 50%;
        padding: 5px;
        /* box-shadow: 0 2px 10px rgba(0,0,0,0.3); */
      }

      .whatsapp-icon {
        width: 30px;
        height: 30px;
      }
    </style>
  </head>

  <body>
    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
      <div class="container d-flex align-items-center justify-content-between">

        <!-- Logo + Text -->
        <a href="index.php" class="d-flex align-items-center logo">
          <img src="assets/img/download.png" alt="Logo" class="img-fluid" style="height:60px; margin-right:10px;" />
          <div class="logo-text">
            <h1 style="margin:0; font-size:18px; color:#003366; font-weight:600;">
              S.P. LADDA & ASSOCIATES
            </h1>
            <p style="margin:0; font-size:15px; color:green; font-weight:500;">
              Chartered Accountants
            </p>
          </div>
        </a>

        <!-- Navbar -->
        <nav id="navbar" class="navbar">
          <ul>
            <li><a class="scrollto active" href="./">Home</a></li>
            <li><a class="scrollto" href="./#about">About us</a></li>

            <!-- Dropdown for Services -->
            <li class="dropdown">
              <a href="./#services"><span>Services</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="ServiceDetails.php#AuditandAssurance">Assurance and Audit</a></li>
                <li><a href="ServiceDetails.php#DirectTaxation">Direct Taxation</a></li>
                <li><a href="ServiceDetails.php#IndirectTaxation">Indirect Taxation</a></li>
                <li><a href="ServiceDetails.php#Accounting&Consuting">Accounting & Consulting</a></li>
                <li><a href="ServiceDetails.php#BusinessSupportServices">Business Support Services</a></li>
                <li><a href="ServiceDetails.php#AdvisoryServices">Advisory Services</a></li>
                <li><a href="ServiceDetails.php#GovernmentAudit">Government Audit</a></li>
              </ul>
            </li>

            <li class="dropdown">
              <a href="#"><span>Team</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a class="scrollto" href="../index.php#team">Our Team</a></li>
                <li><a href="../ourstars.php">Our Proud - Star Students</a></li>
              </ul>
            </li>
            <li><a class="scrollto" href="./Contact.php">Contact us</a></li>
            <li><a class="scrollto" href="Careers.php">Careers</a></li>
            <li><a class="scrollto" href="NewsLetter.php">Updates</a></li>
          </ul>
          <i class="bi bi-list mobile-nav-toggle"></i>
        </nav>
        <!-- .navbar -->
      </div>
    </header>
    <!-- End Header -->
    <!-- WhatsApp Button -->
    <a href="https://wa.me/919175127705"
      class="whatsapp-float"
      target="_blank"
      aria-label="Chat on WhatsApp">
      <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp Chat" class="whatsapp-icon">
    </a>
    <main id="main">
      <!-- ======= Breadcrumbs ======= -->
      <section id="breadcrumbs" class="breadcrumbs">
        <div class="container">
          <div class="d-flex justify-content-between align-items-center">
            <h2>Newsletter</h2>
            <ol>
              <li><a href="index.php">Newsletters</a></li>
              <li>All Newsletter</li>
            </ol>
          </div>
        </div>
      </section>
      <!-- End Breadcrumbs -->

      <!-- ======= Portfolio Details Section ======= -->

      <section id="hero" class="d-flex align-items-center">
        <div class="container">
          <div class="row">
            <div class="col-md-6 col-lg-4 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="300">
              <div class="icon-box">
                <div class="text-center">
                  <div class="icon text-center">
                    <i class="ri-palette-line"></i>
                  </div>
                  <h4 class="title"><a>All Newsletters </a></h4>
                  <p class="description">
                    We are committed to creating and sustaining long-term
                    relationships which drawn on our experience and expertise to
                    help our clients achieve real success.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-md-6 col-lg-8 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="500">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Date</th>

                  </tr>
                </thead>
                <tbody>



                  <?php






                  $sql = " SELECT * FROM news WHERE category= 'Newsletter'  ";


                  $query = mysqli_query($con, $sql);
                  $rows = mysqli_num_rows($query);
                  $count = 0;











                  if ($rows) {
                    while ($result2 = mysqli_fetch_assoc($query)) {
                  ?>



                      <tr>
                        <th> <?= ++$count ?></th>
                        <td> <a href="uploaddocs/.<?php echo $result2['file']; ?>" target="_blank"><?= $result2['name'] ?></a></td>
                        <td> <?= $result2['date'] ?></td>


                      </tr>




                    <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td colspan="7">No record Found </td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
      </section>
    </main>
    <!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer class=" pt-5 pb-3 section-bgf">
      <div class="container">
        <div class="row g-4">
          <!-- Newsletter Column -->
          <div class="col-lg-3 col-md-6">
            <h4 class="border-bottom border-primary pb-2 mb-3">Stay Updated</h4>
            <p class="text-muted">Subscribe to our newsletter for the latest updates on taxation, accounting, and business advisory services.</p>
            <form method="post" class="mt-4">
              <div class="mb-3">
                <input type="email" name="email" class="form-control form-control-sm border-1 text-black" placeholder="Your Email Address" required>

              </div>
              <button type="submit" name="subscribe" value="Subscribe" class="btn btn-primary btn-sm w-100">Subscribe</button>
            </form>

          </div>

          <!-- Services Column -->
          <div class="col-lg-3 col-md-6">
            <h4 class="border-bottom border-primary pb-2 mb-3">Our Services</h4>
            <ul class="list-unstyled">
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <span class="ms-2">Assurance and Audit</span>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <span class="ms-2">Direct Taxation</span>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <span class="ms-2">Indirect Taxation</span>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <span class="ms-2">Accounting and Management Consulting</span>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <span class="ms-2">Business Support Services</span>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <span class="ms-2">Advisory Services</span>
              </li>
            <li class="mb-2 d-flex align-items-start">
              <i class="bx bx-chevron-right text-primary mt-1"></i>
              <span class="ms-2">Secretarial Services</span>
            </li>
            <li class="mb-2 d-flex align-items-start">
              <i class="bx bx-chevron-right text-primary mt-1"></i>
              <span class="ms-2">ROC Compliance</span>
            </li>
                        <li class="mb-2 d-flex align-items-start">
                            <i class="bx bx-chevron-right text-primary mt-1"></i>
                            <span class="ms-2">Government Audit</span>
                        </li>
            </ul>

          </div>

          <!-- Useful Links Column -->
          <div class="col-lg-3 col-md-6">
            <h4 class="border-bottom border-primary pb-2 mb-3">Useful Links</h4>
            <ul class="list-unstyled">
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <a href="https://www.gst.gov.in/" class="text-decoration-none text-muted ms-2">
                  Goods and Services Tax (GST)
                </a>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <a href="https://www.incometax.gov.in/iec/foportal/" class="text-decoration-none text-muted ms-2">
                  Income Tax
                </a>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <a href="https://www.mca.gov.in/content/mca/global/en/home.html" class="text-decoration-none text-muted ms-2">
                  Ministry of Corporate Affairs
                </a>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <a href="https://www.cbic.gov.in/" class="text-decoration-none text-muted ms-2">
                  Central Board Of Indirect Taxes & Customs (CBIC)
                </a>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <a href="https://ipindia.gov.in/" class="text-decoration-none text-muted ms-2">
                  Intellectual Property Rights (IPR)
                </a>
              </li>
          <li class="mb-2"><a href="https://www.icai.org/" class="text-decoration-none text-muted"><i class="bx bx-chevron-right text-primary"></i> ICAI</a></li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <a href="https://mahasahakar.maharashtra.gov.in/" class="text-decoration-none text-muted ms-2">
                  Maharashtra Co-operative Department
                </a>
              </li>
              <li class="mb-2 d-flex align-items-start">
                <i class="bx bx-chevron-right text-primary mt-1"></i>
                <a href="https://maharerait.mahaonline.gov.in/searchlist/search?MenuID=1069" class="text-decoration-none text-muted ms-2">
                  Maha-RERA
                </a>
              </li>
            </ul>

          </div>

          <!-- Head Office Column -->
          <div class="col-lg-3 col-md-6">
            <h4 class="border-bottom border-primary pb-2 mb-3">Head Office</h4>
            <div class="d-flex mb-3 gap-2 align-items-center">
              <div>
                <i class=" p-2 text-white bg-primary bx bx-building-house rounded"></i>
              </div>
              <div>
                <h6 class="mb-0 text-primary">Main Office</h6>
                <small class="text-muted">104-105 Ganga Collidium</small>
              </div>
            </div>
            <p class="text-muted mb-3">
              Opp. Gangadham Towers, Chowk, Ganga Dham<br>
              Pune, Maharashtra 411037
            </p>

            <p class="mb-1">
              <i class="bx bx-phone text-primary me-2"></i>
              <span class="text-muted">+91-7875037800</span>
            </p>
            <p class="mb-1">
              <i class="bx bx-phone text-primary me-2"></i>
              <span class="text-muted">+91-020-29992800</span>
            </p>
            <p class="mb-2">
              <i class="bx bx-envelope text-primary me-2"></i>
              <span class="text-muted">info@spladda.com</span>
            </p>
            <p class="mb-3">
              <i class="bi bi-linkedin text-primary me-2"></i>
              <a target="_blank" href="https://in.linkedin.com/company/s-p-ladda-associates-co" class="text-muted">
                Linkedin
              </a>
            </p>

            <div class="rounded p-2">
              <small class="text-muted">Other locations in Baner and Mumbai</small>
            </div>
          </div>
        </div>

        <div class="d-md-flex pb-2 mt-5 pt-4 border-top border-secondary">
          <div class="w-100 text-center">
            <p class="text-muted mb-0">
              &copy; <script>
                document.write(new Date().getFullYear());
              </script>
              <span>S.P. Ladda & Associates</span>. All Rights Reserved.
            </p>
          </div>
        </div>

      </div>
    </footer>
    <!-- End Footer -->

    <div id="preloader"></div>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
  </body>

</php>