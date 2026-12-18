<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Meet the proud star students of S.P. Ladda & Associates.">
  <title>Our Proud - Star Students | S.P. Ladda &amp; Associates</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">

  <style>
    .star-students-section {
      padding: 60px 0;
    }

    .star-student-card {
      height: 100%;
      padding: 28px 20px;
      border: 1px solid #e8eef3;
      border-radius: 14px;
      background: #fff;
      box-shadow: 0 6px 22px rgba(18, 66, 101, .08);
      text-align: center;
      transition: transform .2s ease, box-shadow .2s ease;
    }

    .star-student-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 28px rgba(18, 66, 101, .14);
    }

    .star-student-icon {
      display: inline-flex;
      width: 58px;
      height: 58px;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
      border-radius: 50%;
      background: #eaf3f9;
      color: #16507b;
      font-size: 26px;
    }

    .star-student-number {
      display: block;
      margin-bottom: 7px;
      color: #718096;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: .08em;
      text-transform: uppercase;
    }

    .star-student-card h3 {
      margin: 0;
      color: #124265;
      font-size: 17px;
      font-weight: 600;
    }
  </style>
</head>

<body>
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center justify-content-between">
      <a href="index.php" class="d-flex align-items-center logo">
        <img src="assets/img/download.png" alt="S.P. Ladda & Associates logo" class="img-fluid" style="height:60px; margin-right:10px;">
        <div class="logo-text">
          <h1 style="margin:0; font-size:18px; color:#003366; font-weight:600;">S.P. LADDA &amp; ASSOCIATES</h1>
          <p style="margin:0; font-size:15px; color:green; font-weight:500;">Chartered Accountants</p>
        </div>
      </a>
      <?php require __DIR__ . '/includes/navbar.php'; ?>
    </div>
  </header>

  <main id="main">
    <section id="breadcrumbs" class="breadcrumbs">
      <div class="container">
        <div class="d-flex justify-content-between align-items-center">
          <h2>Our Proud - Star Students</h2>
          <ol>
            <li><a href="index.php">Home</a></li>
            <li>Our Star Students</li>
          </ol>
        </div>
      </div>
    </section>

    <section class="star-students-section section-bg">
      <div class="container" data-aos="fade-up">
        <div class="section-title text-center">
          <h2>Our Proud - Star Students</h2>
          <p>Celebrating the CA professionals who are part of our journey.</p>
        </div>

        <div class="row g-4">
          <?php
          $starStudents = [
              'CA Kamal Khandelwal',
              'CA Nikhil Bharadiya',
              'CA Sanjay Zanwar',
              'CA Bhushan Somani',
              'CA Nikhil Athalye',
              'CA Shriyash Patil',
              'CA Pawan Zanwar',
              'CA Vinayak Badhe',
              'CA Shravan Ladda',
              'CA Dhanashree Asawa',
              'CA Varun Darak',
              'CA Radha Dhonde',
              'CA Vrushali Salunke',
              'CA Payal Toshniwal',
              'CA Pallavi Gohad',
              'CA Suhas Sawant',
              'CA Varad Baheti',
              'CA Piyush Gawali'
          ];
          ?>

          <?php foreach ($starStudents as $index => $student): ?>
            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 75 ?>">
              <article class="star-student-card">
                <span class="star-student-icon" aria-hidden="true">
                  <i class="bi bi-mortarboard-fill"></i>
                </span>
                <span class="star-student-number">Star Student <?= $index + 1 ?></span>
                <h3><?= htmlspecialchars($student, ENT_QUOTES, 'UTF-8') ?></h3>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <?php require __DIR__ . '/includes/footer.php'; ?>

  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>
