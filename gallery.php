<?php

require('connection.php');
session_start();

$con->set_charset("utf8mb4");

/*
|--------------------------------------------------------------------------
| ADMIN STATUS
|--------------------------------------------------------------------------
*/

$isAdmin = !empty($_SESSION['username']);

/*
|--------------------------------------------------------------------------
| CONFIGURATION
|--------------------------------------------------------------------------
*/

define('UPLOAD_DIR', __DIR__ . '/gallery_uploads/');
define('UPLOAD_URL', 'gallery_uploads/');

define('MAX_IMAGE_SIZE', 10 * 1024 * 1024);   // 10 MB
define('MAX_VIDEO_SIZE', 100 * 1024 * 1024);  // 100 MB

$itemsPerPage = 12;

/*
|--------------------------------------------------------------------------
| CREATE UPLOAD DIRECTORY
|--------------------------------------------------------------------------
*/

if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

/*
|--------------------------------------------------------------------------
| CSRF TOKEN
|--------------------------------------------------------------------------
*/

if ($isAdmin && empty($_SESSION['gallery_csrf'])) {
    $_SESSION['gallery_csrf'] = bin2hex(random_bytes(32));
}

/*
|--------------------------------------------------------------------------
| HELPER
|--------------------------------------------------------------------------
*/

function e($value)
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

function formatFileSize($bytes)
{
    if ($bytes >= 1024 * 1024 * 1024) {
        return number_format(
            $bytes / (1024 * 1024 * 1024),
            2
        ) . ' GB';
    }

    if ($bytes >= 1024 * 1024) {
        return number_format(
            $bytes / (1024 * 1024),
            2
        ) . ' MB';
    }

    if ($bytes >= 1024) {
        return number_format(
            $bytes / 1024,
            2
        ) . ' KB';
    }

    return $bytes . ' B';
}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
|
| IMPORTANT:
| Even though the delete button is only displayed to admins,
| we ALSO check the session here.
|
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['delete_gallery'])
) {

    if (!$isAdmin) {
        http_response_code(403);
        exit('Unauthorized access.');
    }

    if (
        empty($_POST['csrf_token']) ||
        empty($_SESSION['gallery_csrf']) ||
        !hash_equals(
            $_SESSION['gallery_csrf'],
            $_POST['csrf_token']
        )
    ) {
        exit('Invalid security token.');
    }

    $id = filter_input(
        INPUT_POST,
        'id',
        FILTER_VALIDATE_INT
    );

    if (!$id) {
        exit('Invalid gallery item.');
    }

    /*
    | Get file
    */

    $stmt = $con->prepare(
        "SELECT file_name FROM gallery WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $item = $result->fetch_assoc();

    $stmt->close();

    if (!$item) {
        exit('Gallery item not found.');
    }

    /*
    | Delete physical file
    */

    $fileName = basename($item['file_name']);
    $filePath = UPLOAD_DIR . $fileName;

    if (is_file($filePath)) {
        unlink($filePath);
    }

    /*
    | Delete database record
    */

    $stmt = $con->prepare(
        "DELETE FROM gallery WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    $stmt->execute();

    $stmt->close();

    header("Location: gallery.php?deleted=1");
    exit;
}

/*
|--------------------------------------------------------------------------
| UPLOAD
|--------------------------------------------------------------------------
*/

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['upload_gallery'])
) {

    if (!$isAdmin) {
        http_response_code(403);
        exit('Unauthorized access.');
    }

    if (
        empty($_POST['csrf_token']) ||
        empty($_SESSION['gallery_csrf']) ||
        !hash_equals(
            $_SESSION['gallery_csrf'],
            $_POST['csrf_token']
        )
    ) {
        exit('Invalid security token.');
    }

    if (
        !isset($_FILES['gallery_files']) ||
        empty($_FILES['gallery_files']['name'][0])
    ) {
        header("Location: gallery.php?error=no_files");
        exit;
    }

    $files = $_FILES['gallery_files'];

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $allowedImages = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $allowedVideos = [
        'video/mp4'       => 'mp4',
        'video/webm'      => 'webm',
        'video/quicktime' => 'mov'
    ];

    $successCount = 0;
    $failedCount = 0;

    for ($i = 0; $i < count($files['name']); $i++) {

        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            $failedCount++;
            continue;
        }

        $tmpName = $files['tmp_name'][$i];
        $originalName = $files['name'][$i];
        $fileSize = (int)$files['size'][$i];

        /*
        | Real MIME type
        */

        $mimeType = $finfo->file($tmpName);

        if (!$mimeType) {
            $failedCount++;
            continue;
        }

        $fileType = null;
        $extension = null;

        /*
        | IMAGE
        */

        if (isset($allowedImages[$mimeType])) {

            if ($fileSize > MAX_IMAGE_SIZE) {
                $failedCount++;
                continue;
            }

            if (@getimagesize($tmpName) === false) {
                $failedCount++;
                continue;
            }

            $fileType = 'image';
            $extension = $allowedImages[$mimeType];
        }

        /*
        | VIDEO
        */ elseif (isset($allowedVideos[$mimeType])) {

            if ($fileSize > MAX_VIDEO_SIZE) {
                $failedCount++;
                continue;
            }

            $fileType = 'video';
            $extension = $allowedVideos[$mimeType];
        }

        /*
        | INVALID FILE
        */ else {
            $failedCount++;
            continue;
        }

        /*
        | Random filename
        */

        $newFileName =
            bin2hex(random_bytes(20))
            . '_'
            . time()
            . '.'
            . $extension;

        $destination =
            UPLOAD_DIR . $newFileName;

        /*
        | Move file
        */

        if (!move_uploaded_file(
            $tmpName,
            $destination
        )) {
            $failedCount++;
            continue;
        }

        /*
        | Database
        */

        $stmt = $con->prepare(
            "INSERT INTO gallery
            (
                file_name,
                original_name,
                file_type,
                mime_type,
                file_size
            )
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssi",
            $newFileName,
            $originalName,
            $fileType,
            $mimeType,
            $fileSize
        );

        if ($stmt->execute()) {
            $successCount++;
        } else {

            if (is_file($destination)) {
                unlink($destination);
            }

            $failedCount++;
        }

        $stmt->close();
    }

    header(
        "Location: gallery.php?uploaded="
            . $successCount
            . "&failed="
            . $failedCount
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| PAGINATION
|--------------------------------------------------------------------------
*/

$page = filter_input(
    INPUT_GET,
    'page',
    FILTER_VALIDATE_INT
);

$page = ($page && $page > 0)
    ? $page
    : 1;

/*
| Total records
*/

$countResult = $con->query(
    "SELECT COUNT(*) AS total FROM gallery"
);

$totalItems = 0;

if ($countResult) {
    $countRow = $countResult->fetch_assoc();
    $totalItems = (int)$countRow['total'];
}

$totalPages = max(
    1,
    ceil($totalItems / $itemsPerPage)
);

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $itemsPerPage;

/*
|--------------------------------------------------------------------------
| FETCH GALLERY
|--------------------------------------------------------------------------
*/

$stmt = $con->prepare(
    "SELECT
        id,
        file_name,
        original_name,
        file_type,
        mime_type,
        file_size,
        created_at
     FROM gallery
     ORDER BY created_at DESC
     LIMIT ? OFFSET ?"
);

$stmt->bind_param(
    "ii",
    $itemsPerPage,
    $offset
);

$stmt->execute();

$result = $stmt->get_result();

$galleryItems = [];

while ($row = $result->fetch_assoc()) {
    $galleryItems[] = $row;
}

$stmt->close();

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Gallery</title>

    <!-- Fonts Awesome -->
    <script src="https://kit.fontawesome.com/b087081160.js" crossorigin="anonymous"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,600;1,300;1,500;1,700&family=Poppins:ital,wght@0,100;0,300;0,400;0,500;0,900;1,100;1,200;1,300;1,400;1,500;1,900&family=Roboto+Slab:wght@200&family=Roboto:ital,wght@0,100;0,900;1,100;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS -->
    <link
        href="assets/vendor/aos/aos.css"
        rel="stylesheet">

    <link
        href="assets/vendor/bootstrap/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="assets/vendor/bootstrap-icons/bootstrap-icons.css"
        rel="stylesheet">

    <link
        href="assets/vendor/boxicons/css/boxicons.min.css"
        rel="stylesheet">

    <link
        href="assets/vendor/glightbox/css/glightbox.min.css"
        rel="stylesheet">

    <link
        href="assets/vendor/remixicon/remixicon.css"
        rel="stylesheet">

    <link
        href="assets/vendor/swiper/swiper-bundle.min.css"
        rel="stylesheet">

    <!-- Main Website CSS -->
    <link
        href="assets/css/style.css"
        rel="stylesheet">

    <link
        href="assets/css/careers.css"
        rel="stylesheet">

    <!-- ONLY gallery-specific CSS -->
    <link
        href="assets/css/gallery.css"
        rel="stylesheet">

    <!-- for the dropdowns -->
    <style>
        #navbar .dropdown>ul {
            display: none;
        }

        #navbar .dropdown.dropdown-active>ul {
            display: block;
        }

        .space-xd {
            display: block;
            height: 19vh;
            width: 100%;
        }
    </style>

</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- Logo + Text -->
            <a href="index.php" class="d-flex align-items-center logo">
                <img src="assets/img/download.png"
                    alt="Logo"
                    class="img-fluid"
                    style="height:60px; margin-right:10px;">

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
                    <li>
                        <a class="scrollto" href="./">Home</a>
                    </li>

                    <li>
                        <a class="scrollto" href="./#about">About us</a>
                    </li>

                    <!-- Services Dropdown -->
                    <li class="dropdown">
                        <a href="#">
                            <span>Services</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <ul>
                            <li>
                                <a href="ServiceDetails.php#AuditandAssurance">
                                    Assurance and Audit
                                </a>
                            </li>
                            <li>
                                <a href="ServiceDetails.php#DirectTaxation">
                                    Direct Taxation
                                </a>
                            </li>
                            <li>
                                <a href="ServiceDetails.php#IndirectTaxation">
                                    Indirect Taxation
                                </a>
                            </li>
                            <li>
                                <a href="ServiceDetails.php#Accounting&Consuting">
                                    Accounting & Consulting
                                </a>
                            </li>
                            <li>
                                <a href="ServiceDetails.php#BusinessSupportServices">
                                    Business Support Services
                                </a>
                            </li>
                            <li>
                                <a href="ServiceDetails.php#AdvisoryServices">
                                    Advisory Services
                                </a>
                            </li>
                            <li>
                                <a href="ServiceDetails.php#GovernmentAudit">
                                    Government Audit
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a href="#">
                            <span>Team</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <ul>
                            <li><a class="scrollto" href="index.php#team">Our Team</a></li>
                            <li><a href="ourstars.php">Our Proud - Star Students</a></li>
                        </ul>
                    </li>

                    <li>
                        <a class="scrollto" href="./Contact.php">Contact us</a>
                    </li>

                    <li>
                        <a class="scrollto" href="Careers.php">Careers</a>
                    </li>

                    <!-- Updates Dropdown -->
                    <li class="dropdown">
                        <a href="#">
                            <span>Updates</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <ul>
                            <li>
                                <a href="NewsLetter.php">NewsLetter</a>
                            </li>
                            <li>
                                <a class="active" href="gallery.php">Gallery</a>
                            </li>
                        </ul>
                    </li>

                    <?php if ($isAdmin): ?>
                        <li>
                            <a href="logout.php">
                                <i class="bi bi-box-arrow-right"></i>
                                Logout
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
            <!-- .navbar -->

        </div>
    </header>

    <div class="space-xd"></div>

    <!-- =========================================================
     GALLERY CONTENT
========================================================= -->

    <main id="main">

        <div class="container gallery-container">


            <!-- =========================================================
     ADMIN UPLOAD SECTION
========================================================= -->

            <?php if ($isAdmin): ?>

                <div class="admin-upload-card">

                    <div class="upload-heading">

                        <div>

                            <h3>
                                <i class="fa fa-cloud-upload"></i>
                                Add Image / Video
                            </h3>

                            <p>
                                Upload photos and videos to the gallery.
                            </p>

                        </div>

                    </div>


                    <form
                        method="POST"
                        enctype="multipart/form-data">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e($_SESSION['gallery_csrf']) ?>">


                        <div class="upload-row">

                            <div class="file-input-wrapper">

                                <input
                                    type="file"
                                    name="gallery_files[]"
                                    id="gallery_files"
                                    multiple
                                    required
                                    accept=".jpg,.jpeg,.png,.webp,.mp4,.webm,.mov">

                            </div>


                            <button
                                type="submit"
                                name="upload_gallery"
                                class="btn-upload">

                                <i class="fa fa-upload"></i>

                                Upload

                            </button>

                        </div>


                        <div class="upload-limits">

                            <span>
                                <i class="fa fa-image"></i>
                                Images: <strong>10 MB</strong>
                            </span>

                            <span>
                                <i class="fa fa-video-camera"></i>
                                Videos: <strong>100 MB</strong>
                            </span>

                            <span>
                                JPG, PNG, WEBP, MP4, WEBM, MOV
                            </span>

                        </div>

                    </form>

                </div>

            <?php endif; ?>


            <!-- =========================================================
     ALERTS
========================================================= -->

            <?php if (isset($_GET['uploaded'])): ?>

                <div class="gallery-alert success">

                    <i class="fa fa-check-circle"></i>

                    <?= (int)$_GET['uploaded'] ?>
                    file(s) uploaded successfully.

                    <?php if ((int)($_GET['failed'] ?? 0) > 0): ?>

                        <?= (int)$_GET['failed'] ?>
                        file(s) failed.

                    <?php endif; ?>

                </div>

            <?php endif; ?>


            <?php if (isset($_GET['deleted'])): ?>

                <div class="gallery-alert success">

                    <i class="fa fa-check-circle"></i>

                    Gallery item deleted successfully.

                </div>

            <?php endif; ?>


            <!-- =========================================================
     GALLERY HEADER
========================================================= -->

            <div class="gallery-title-row">

                <div>

                    <h2>Gallery</h2>

                    <p>
                        <?= $totalItems ?> total items
                    </p>

                </div>

            </div>


            <!-- =========================================================
     GALLERY
========================================================= -->

            <?php if (!empty($galleryItems)): ?>

                <div class="gallery-grid">

                    <?php foreach ($galleryItems as $item): ?>

                        <div class="gallery-card">


                            <!-- IMAGE -->

                            <?php if ($item['file_type'] === 'image'): ?>

                                <a
                                    href="<?= e(
                                                UPLOAD_URL . $item['file_name']
                                            ) ?>"
                                    target="_blank">

                                    <img
                                        src="<?= e(
                                                    UPLOAD_URL . $item['file_name']
                                                ) ?>"
                                        alt="<?= e(
                                                    $item['original_name']
                                                ) ?>"
                                        loading="lazy">

                                </a>


                                <!-- VIDEO -->

                            <?php else: ?>

                                <video
                                    controls
                                    preload="metadata">

                                    <source
                                        src="<?= e(
                                                    UPLOAD_URL . $item['file_name']
                                                ) ?>"
                                        type="<?= e(
                                                    $item['mime_type']
                                                ) ?>">

                                </video>

                                <div class="video-label">

                                    <i class="fa fa-video-camera"></i>

                                    VIDEO

                                </div>

                            <?php endif; ?>


                            <!-- CARD FOOTER -->

                            <div class="gallery-card-footer">

                                <div class="file-info">

                                    <strong>
                                        <?= e(
                                            $item['original_name']
                                        ) ?>
                                    </strong>

                                    <small>

                                        <?= formatFileSize(
                                            $item['file_size']
                                        ) ?>

                                    </small>

                                </div>


                                <!-- DELETE ONLY FOR ADMIN -->

                                <?php if ($isAdmin): ?>

                                    <form
                                        method="POST"
                                        onsubmit="return confirm(
                        'Are you sure you want to delete this item?'
                    );">

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(
                                                        $_SESSION['gallery_csrf']
                                                    ) ?>">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int)$item['id'] ?>">

                                        <button
                                            type="submit"
                                            name="delete_gallery"
                                            class="delete-btn"
                                            title="Delete">

                                            <i class="fa fa-trash"></i>

                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>


                <!-- =========================================================
     PAGINATION
========================================================= -->

                <?php if ($totalPages > 1): ?>

                    <nav class="gallery-pagination">

                        <ul class="pagination">


                            <!-- PREVIOUS -->

                            <?php if ($page > 1): ?>

                                <li class="page-item">

                                    <a
                                        class="page-link"
                                        href="?page=<?= $page - 1 ?>">

                                        <i class="fa fa-angle-left"></i>

                                    </a>

                                </li>

                            <?php endif; ?>


                            <!-- PAGE NUMBERS -->

                            <?php

                            $startPage = max(
                                1,
                                $page - 2
                            );

                            $endPage = min(
                                $totalPages,
                                $page + 2
                            );

                            ?>

                            <?php for (
                                $i = $startPage;
                                $i <= $endPage;
                                $i++
                            ): ?>

                                <li
                                    class="page-item
                <?= $i === $page ? 'active' : '' ?>">

                                    <a
                                        class="page-link"
                                        href="?page=<?= $i ?>">

                                        <?= $i ?>

                                    </a>

                                </li>

                            <?php endfor; ?>


                            <!-- NEXT -->

                            <?php if ($page < $totalPages): ?>

                                <li class="page-item">

                                    <a
                                        class="page-link"
                                        href="?page=<?= $page + 1 ?>">

                                        <i class="fa fa-angle-right"></i>

                                    </a>

                                </li>

                            <?php endif; ?>


                        </ul>

                    </nav>

                <?php endif; ?>


            <?php else: ?>


                <!-- EMPTY -->

                <div class="empty-gallery">

                    <i class="fa fa-picture-o"></i>

                    <h3>
                        No Gallery Items
                    </h3>

                    <p>
                        The gallery is currently empty.
                    </p>

                </div>


            <?php endif; ?>


        </div>
    </main>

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

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>


    <!-- Dropdown js -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const dropdowns = document.querySelectorAll("#navbar .dropdown");

            dropdowns.forEach(function(dropdown) {

                const link = dropdown.querySelector(":scope > a");

                link.addEventListener("mouseenter", function() {
                    dropdown.classList.add("dropdown-active");
                });

                dropdown.addEventListener("mouseleave", function() {
                    dropdown.classList.remove("dropdown-active");
                });

            });

        });
    </script>
</body>

</html>