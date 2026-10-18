<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />

  <title>S.P. Ladda & Associates</title>
  <meta content="" name="description" />
  <meta content="" name="keywords" />

  <!-- Favicons -->
  <!-- <link href="assets/img/favicon.png" rel="icon" /> -->
  <!-- <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon" /> -->
  <!-- bootstrap cdn link  -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous" />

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
  <style>
    .icon-box:hover {
      transform: translateY(-5px);
    }

    .whatsapp-float {
      position: fixed;
      bottom: 15vh;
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

    .text-justify {
      text-align: justify;
      text-justify: inter-word;
    }
  </style>
  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet" />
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
      <?php require __DIR__ . '/includes/navbar.php'; ?>
      <!-- .navbar -->
    </div>
  </header>
  <!-- WhatsApp Button -->
  <a href="https://wa.me/919175127705"
    class="whatsapp-float"
    target="_blank"
    aria-label="Chat on WhatsApp">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="WhatsApp Chat" class="whatsapp-icon">
  </a>
  <!-- End Header -->
  <section style="padding-bottom: 0px" class="text-justify">
    <div class="text-center">
      <div>
        <div style="background-color: #f0f0f086">

          <div class="top-0 py-5">
            <h2 class="display-5 fw-bold" style="color: #16507b">
              ~ About us ~
            </h2>

            <p class="pt-3 px-5">
              <span class="h5 fw-bold" style="color: #16507b">S P Ladda & Associates</span>
              <span class="text-secondary">S P Ladda & Associates, situated in Pune, is a reputable
                Chartered Accountancy Firm with a long-standing presence.
                Since our establishment in
                <span class="fw-bold" style="color: #16507b">2010</span>, we
                have earned a solid standing for providing outstanding
                professional services. Our extensive selection of services
                encompasses audit and assurance, direct and indirect
                consultancy, business support services, as well as management
                and accounting consultancy.
              </span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section id="hero" class="d-flex align-items-center pt-0 mt-0">
    <div class="container position-relative pt-0 mt-0" data-aos="fade-up" data-aos-delay="100">
      <div class="row icon-boxes">
        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0 mt-0" data-aos="zoom-in" data-aos-delay="200">
          <div class="icon-box" style="border: solid rgb(187, 187, 187) 1px">
            <!-- <div class="icon"><i class="ri-stack-line"></i></div> -->
            <img class="pb-3 pt-0" src="aboutIcons/integration.png" alt="" />
            <h4 class="title"><a href="">Integrity</a></h4>
            <p class="description">
              We prioritize ethics and professionalism, valuing honesty,
              transparency, and confidentiality. Our integrity builds trust
              and confidence with clients, partners, and stakeholders.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0 mt-0" data-aos="zoom-in" data-aos-delay="300">
          <div class="icon-box" style="border: solid rgb(187, 187, 187) 1px">
            <!-- <div class="icon"><i class="ri-palette-line"></i></div> -->
            <img class="pb-3 pt-0" src="aboutIcons/client.png" alt="" />
            <h4 class="title"><a href="">Client-Centric Approach</a></h4>
            <p class="description">
              Client success is our priority. We understand their needs,
              forging partnerships for trust. Customized solutions ensure
              growth.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0 mt-0" data-aos="zoom-in" data-aos-delay="400">
          <div class="icon-box" style="border: solid rgb(187, 187, 187) 1px">
            <!-- <div class="icon"><i class="ri-command-line"></i></div> -->
            <img class="pb-3 pt-0" src="aboutIcons/excellence.png" alt="" />

            <h4 class="title"><a href="">Excellence</a></h4>
            <p class="description">
              We excel across the board, exceeding expectations with high
              standards, continuous improvement, accurate insights, and
              exceptional service. Through innovation, we drive client success
              with added value.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0 mt-0" data-aos="zoom-in" data-aos-delay="500">
          <div class="icon-box" style="border: solid rgb(187, 187, 187) 1px">
            <!-- <div class="icon"><i class="ri-fingerprint-line"></i></div> -->
            <img class="pb-3 pt-0" src="aboutIcons/teamwork.png" alt="" />
            <h4 class="title"><a href="">Teamwork</a></h4>
            <p class="description">
              Collaboration and diversity are valued on our team. Through
              teamwork and inclusivity, we foster knowledge-sharing and
              collective growth, achieving remarkable results for clients.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- next section  -->


  <section id="" class="about pt-5 pb-2 section-bg" style="padding-top: 0px;">
    <div class="container" data-aos="fade-up">
      <section id="about-video" class="about-video container-fluid">
        <div class="container" data-aos="fade-up">
          <div class="row gx-5">
            <div class="col-lg-6 pt-lg-0 content">
              <p>
              <h5 class="fw-bold h1 " style="color: #16507b">Our Vision</h5>
              <p class="">
                We are deeply driven by our unwavering commitment to excellence, aiming to establish ourselves as the most esteemed professional firm. Our central focus revolves around delivering unparalleled client satisfaction, leaving no room for compromise. Furthermore, we are dedicated to cultivating and shaping the next generation of Chartered Accountants who epitomize the highest standards of integrity and professional excellence.</p>
              </p>


            </div>

            <div class="col-lg-6 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
              <div class="row">
                <p>
                <h6 class="fw-bold h2  " style="color: #16507b">Our Mission</h6>
                <p class=" ">
                  Our mission is to enable our clients to make informed and forward-thinking business decisions through the provision of financial services rooted in our core values, extensive research, and cutting-edge technology.


                </p>

              </div>
              <hr style="color: #16507b ; size: 40px !important; " class="px-5">
              <div class="row">
                <p>
                <h6 class="fw-bold h2 " style="color: #16507b">Our Objective</h6>
                <p class=" ">Our objective is to create and sustain long term relationship which is drawn on our experience and expertise to help our clients achieve real success.</p>

              </div>

              </p>


            </div>
          </div>
        </div>
      </section>
    </div>
  </section>


  <!-- ======= Footer ======= -->
  <?php require __DIR__ . '/includes/footer.php'; ?>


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

<script>
  window.addEventListener("load", function() {
    // Check if the device screen width is greater than 600 pixels (adjust the value as needed)
    if (window.innerWidth > 600) {
      setTimeout(function open(event) {
        document.querySelector(".popup").style.display = "block";
      }, 2000);
    }
  });

  document.querySelector("#closethis").addEventListener("click", function() {
    document.querySelector(".popup").style.display = "none";
  });
</script>

</html>