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
      box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;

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
              <img style="height: 450px; width: 450px; object-fit:cover;" src="assets/img/testimonials/CAsuchitranew.jpg" style="height: max-content; " class="img-fluid mt-4 mainimg" alt="" />
              <p>

              <div class="row">
                <div class="col pt-3"><b class="px-3 h4 fw-bold" style="color: #16507b;">
                    Education:
                  </b>
                  <ul class="  pt-2">
                    <li class=" pb-2 ">Fellow Chartered Accountant (FCA).</li>
                    <li class=" pb-2">DISA Qualified</li>
                    <li class=" pb-2">Bachelor of Law (Pursuing)</li>


                  </ul>
                </div>
                <div class="col pt-3">
                  <b class=" h4 fw-bold" style="color: #16507b;">
                    Area of Expertise:
                  </b>
                  <ul class="   pt-2">
                    <li class=" pb-2">GST Compliance, Refunds & Litigation
                    </li>
                    <li class=" pb-2">Statutory & Bank Audits
                    </li>
                    <li class=" pb-2">Financial & Business Advisory
                    </li>
                    <li class=" pb-2">Tax Planning & Business Structuring</li>
                    <li class=" pb-2">MIS, Budgeting & Accounting Systems (Tally, Zoho Books)</li>


                  </ul>
                </div>
              </div>

              </p>
            </div>
            <div class="col-lg-6 pt-lg-0 content" data-aos="fade-left" data-aos-delay="100">
              <p>
              <h6 class="fw-bold h2 " style="color: #16507b">CA Suchitra Warudkar</h6>
              <p><b>CA Suchitra Warudkar </b> is a Fellow Member of the Institute of Chartered Accountants of India (FCA), bringing over 8 years of diverse professional experience in Audit, Taxation, and Financial Advisory Services. She serves as a trusted advisor to clients across manufacturing, trading, real estate, construction, and service sectors, providing tailored solutions that combine regulatory compliance with strategic financial insights.

              </p>
              <p>

              <div>
                <p>
                  She is known for her deep domain expertise in Goods and Services Tax (GST), with proven capabilities in:
                </p>
                <ul class="gst-list">
                  <li>-GST return preparation and compliance management</li>
                  <li>-End-to-end GST refund processing including export-related claims, inverted duty structure, and excess ledger balances</li>
                  <li>-Handling GST audits, departmental assessments, and litigations</li>
                  <li>-Advisory on GST implementation, system integration, and risk mitigation</li>
                </ul>
              </div>



              </p>
              <p>In her audit practice, CA Suchitra has led engagements with nationalized banks, multi-state co-operative institutions, government undertakings, and SMEs, demonstrating a keen understanding of regulatory frameworks and internal controls.
              </p>

              <div>
                <p>
                  Her additional expertise includes:
                </p>
                <ul class="gst-list">
                  <li>-Financial advisory and planning for growth-oriented businesses</li>
                  <li>-Business structuring and tax optimization strategies</li>
                  <li>-MIS design and preparation, budgeting, and forecasting</li>
                  <li>-Accounting system implementation using tools like Tally and Zoho Books</li>
                  <li>-Digital compliance through expert use of government portals, Excel dashboards, and automation tools</li>
                </ul>
              </div>
              <p>
              <p>An articulate professional and effective communicator, she also contributes as a GST faculty at the Institute of Taxation & Accounting Professionals (ITAP), helping shape the next generation of tax professionals.
              </p>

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