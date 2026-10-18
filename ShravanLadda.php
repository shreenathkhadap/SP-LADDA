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

    .mainimg {
      border: 1px solid rgb(148, 148, 148);
      border-radius: 15px;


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

  <section style="padding-bottom: 0px">
    <div id="carouselExampleInterval" class="carousel slide py-0" data-bs-ride="carousel">
      <div class="carousel-indicators"></div>
      <div class="carousel-inner">
        <div style="height: 20vh; background-color: #f0f0f086" class="carousel-item active">
          <!-- <img
                style="height: 100%; object-fit: cover; filter: brightness(0.3)"
                src="carosalImg/img3.jpg"
                class="d-block w-100"
                alt="..."
              /> -->
          <div class="carousel-caption top-0 mt-4" data-aos="fade-up" data-aos-delay="100">
            <h2 class="display-5 fw-bold" style="color: #16507b">
              ~ Our Leadership ~
            </h2>

          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="" class="about pt-1 pb-2 section-bg">
    <div class="container " data-aos="fade-up">
      <section id="about-video" class="about-video container-fluid pt-3">
        <div class="container" data-aos="fade-up">
          <div class="row">
            <div class="col-lg-6 align-self-baseline" data-aos="fade-right" data-aos-delay="100">
              <img style="height: 500px; width: 450px; object-fit:cover; " src="assets/img/testimonials/CAShravan.jpg" style="height: max-content; " class="img-fluid mt-4 mainimg" alt="" />
              <p>

              <div class="row">
                <div class="col pt-3"><b class="px-3 h4 fw-bold" style="color: #16507b;">
                    Education:
                  </b>
                  <ul class="  pt-2">
                    <li class=" pb-2 ">Associate Chartered Accountant (ACA)</li>
                    <li class=" pb-2 ">Diploma in IFRS</li>
                    <li class=" pb-2"> Bachelor of Commerce</li>


                  </ul>
                </div>
                <div class="col pt-3">
                  <b class=" h4 fw-bold" style="color: #16507b;">
                    Area of Expertise:
                  </b>
                  <ul class="   pt-2">
                    <li class=" pb-2">IFRS & IndAS Advisory
                    </li>
                    <li class=" pb-2">Financial Reporting & Complex Accounting
                    </li>
                    <li class=" pb-2">Direct Taxation & Tax Planning</li>
                    <li class=" pb-2">Virtual CFO Services
                    </li>
                    <li class=" pb-2">Government Accounting & Consulting
                    </li>
                    <li class=" pb-2">Company Audits & Assurance
                    </li>


                  </ul>
                </div>
              </div>

              </p>
            </div>
            <div class="col-lg-6 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
              <p>
              <h6 class="fw-bold h2 " style="color: #16507b">CA Shravan Ladda</h6>
              <p><b>CA Shravan Ladda</b>, a distinguished Chartered Accountant based in Pune, holds a Commerce degree from the renowned University of Pune. With a deep understanding of Finance and Technology, CA Shravan remains updated and well-equipped with the latest industry knowledge.
              </p>
              <p>Having previously worked as a Financial Controller at a Multinational Investment Bank and gained valuable experience as an Industrial Trainee. He has a diverse background in Transfer Pricing, Forex Hedging, Bookkeeping, and Financial Statement Preparation under various Accounting Standards, as well as Direct Taxation.

              </p>
              <p>CA Shravan specializes in Virtual CFO Services, Government Accounting and Consulting, Company Audit, Direct Taxation, Tax Planning and Advisory.

              </p>
              <p>In his pursuit of excellence, He is committed to staying at the forefront of technological advancements. He proactively updates himself, his firm, and his clients with the latest tools and trends, ensuring they benefit from the advantages technology has to offer.


              </p>
              <p>Furthermore, He served as the Treasurer of Pune WICASA of ICAI in 2020-21. This role not only enhanced his networking skills but also honed his management abilities, further benefiting his clients.



              </p>






            </div>
          </div>
        </div>
      </section>
    </div>
  </section>



  <!-- End Header -->

  <!-- next section  -->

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
            <span class="text-muted">9175127705</span>
          </p>
          <p class="mb-1">
            <i class="bx bx-phone text-primary me-2"></i>
            <span class="text-muted">020-24244200</span>
          </p>
          <p class="mb-2">
            <i class="bx bx-envelope text-primary me-2"></i>
            <span class="text-muted">admin@spladda.com</span>
                        </p>
                        <p class="mb-2">
                            <i class="bx bx-envelope text-primary me-2"></i>
                            <a href="mailto:partners@spladda.com" class="text-muted">partners@spladda.com</a>
          <p class="mb-1">
            <i class="bx bx-phone text-primary me-2"></i>
            <span class="text-muted">CA Sameer: 9850838461</span>
          </p>
          <p class="mb-3">
            <i class="bx bx-phone text-primary me-2"></i>
            <span class="text-muted">CA Vishal Rathi: 9923888104</span>
          </p>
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
  <?php

  use PHPMailer\PHPMailer\PHPMailer;
  use PHPMailer\PHPMailer\SMTP;
  use PHPMailer\PHPMailer\Exception;

  require 'vendor/autoload.php';

  $mail = new PHPMailer(true);


  if (isset($_POST['subscribe'])) {
    $email = $_POST['email'];

    try {
      $tosend = 'sp.ladda.website@gmail.com';
      $mail->SMTPDebug = SMTP::DEBUG_SERVER;
      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'sp.ladda.website@gmail.com';
      $mail->Password = 'pibx mwbj imid nlli';
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port = 587;

      $mail->setFrom('sp.ladda.website@gmail.com', 'S.P. Ladda & Associates');
      $mail->addReplyTo($email, 'Newsletter Subscriber');
      $mail->addAddress($tosend);

      $mail->isHTML(true);
      $mail->Subject = "New Subscribed User --> " . $email;
      $mail->Body = $email;

      $mail->send();

      echo "
      <script>
        alert('Mail sent successfully');
        window.location.href = 'index.php';
      </script>
    ";
    } catch (Exception $e) {
      echo "
      <script>
        alert('Message could not be sent. Mailer Error: {$mail->ErrorInfo}');
        window.location.href = 'index.php';
      </script>
    ";
    }
  }
  ?>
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