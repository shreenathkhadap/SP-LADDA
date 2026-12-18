<?php
require('connection.php');
session_start();
if (empty($_SESSION['username'])) {
    header("Location: index.php");
}
$isAdmin = !empty($_SESSION['username']);
?>


<!DOCTYPE html>


<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title>Write</title>
    <meta content="" name="description" />
    <meta content="" name="keywords" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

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
    <link href="assets/css/style.css" rel="stylesheet" />
    <link href="assets/css/careers.css" rel="stylesheet" />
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

        /* Navbar dropdown */
        #navbar .dropdown>ul {
            display: none;
        }

        #navbar .dropdown.dropdown-active>ul {
            display: block;
        }

        #header .logo {
            gap: 12px;
            text-decoration: none;
        }

        #header .brand-logo {
            width: 52px;
            height: 52px;
            flex: 0 0 auto;
            object-fit: contain;
        }

        #header .logo-text h1 {
            margin: 0;
            color: #145886;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
        }

        #header .logo-text p {
            margin: 3px 0 0;
            color: #557184;
            font-size: 13px;
            line-height: 1.2;
        }

        .admin-guidance {
            height: 100%;
            border-radius: 12px;
            background: #124265;
            color: #fff;
            box-shadow: 0 12px 30px rgba(18, 66, 101, 0.16);
        }

        .admin-guidance h3 {
            margin: 0 0 20px;
            color: #fff;
            font-size: 22px;
            font-weight: 700;
        }

        .upload-reminder {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 18px;
            padding: 16px;
            border-left: 4px solid #ffc107;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
        }

        .upload-reminder .bi {
            color: #ffc107;
            font-size: 22px;
        }

        .upload-reminder strong {
            display: block;
            margin-bottom: 4px;
        }

        .upload-reminder p {
            margin: 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }

        .manage-gallery-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-radius: 8px;
            background: #fff;
            color: #124265;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .manage-gallery-link:hover {
            transform: translateY(-1px);
            background: #eef7fc;
            color: #124265;
        }

        @media (max-width: 575.98px) {
            #header .logo {
                gap: 8px;
            }

            #header .brand-logo {
                width: 42px;
                height: 42px;
            }

            #header .logo-text h1 {
                font-size: 14px;
            }

            #header .logo-text p {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
        <div class="container d-flex align-items-center justify-content-between">

            <!-- Logo + Text -->
            <a href="index.php" class="d-flex align-items-center logo">
                <img src="assets/img/logo.jpg"
                    alt="S.P. Ladda & Associates logo"
                    class="brand-logo">

                <div class="logo-text">
                    <h1>
                        S.P. LADDA & ASSOCIATES
                    </h1>
                    <p>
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
                </ul>

                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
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
    <main id="main">
        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Write</h2>
                    <ol>
                        <li><a href="index.php">Admin Panel </a> </li>


                        <li>Write</li>
                        <li> <a class="text-danger" href="logout.php"> Admin Logout </a></li>
                    </ol>
                </div>
            </div>
        </section>
        <!-- End Breadcrumbs -->

        <!-- ======= Portfolio Details Section ======= -->
        <section class="ftco-section">
            <div class="container">
                <div class="row justify-content-center"></div>
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-md-12">
                        <div class="wrapper">
                            <div class="row no-gutters">
                                <div class="col-md-7 d-flex align-items-stretch">
                                    <div class="contact-wrap w-100 p-md-5 p-4">
                                        <h3 class="mb-4">Make a Newsletter</h3>
                                        <div id="form-message-warning" class="mb-4"></div>
                                        <div id="form-message-success" class="mb-4">
                                            Your message was sent, thank you!
                                        </div>
                                        <form method="POST" action="postdata.php" enctype="multipart/form-data">
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <input type="text" class="form-control" name="name" id="name" placeholder="Name" required />
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <select class="form-select" name="category" required aria-label="Default select example" style="
                                  border-radius: 0px;
                                  border-color: rgb(233, 233, 233);
                                ">
                                                            <option selected>Category</option>
                                                            <option value="GST">GST</option>
                                                            <option value="Income Tax">Income Tax</option>
                                                            <option value="Newsletter">Newsletter</option>
                                                            <!-- <option value="3">Three</option> -->
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="customFile">Upload Newsletter</label>
                                                        <input type="file" class="form-control" name="file" id="customFile" style="border: 0px solid white" required />
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <input type="submit" value="Upload Newsletter" name="upload" class="btn" style="background-color: #2487ce; color: white" />
                                                        <div class="submitting"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-md-5 d-flex align-items-stretch">
                                    <div class="admin-guidance w-100 p-lg-4 p-4">
                                        <h3>Important</h3>

                                        <div class="upload-reminder">
                                            <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                                            <div>
                                                <strong>Upload it carefully</strong>
                                                <p>Check the file and category before uploading.</p>
                                            </div>
                                        </div>

                                        <a class="manage-gallery-link" href="gallery.php">
                                            <span><i class="bi bi-images me-2" aria-hidden="true"></i>Manage Gallery</span>
                                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="text-center container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Category</th>
                        <th scope="col">Visit</th>
                        <th scope="col">Delete</th>
                    </tr>
                </thead>
                <tbody>

                    <?php






                    $sql = " SELECT * FROM news ";


                    $query = mysqli_query($con, $sql);
                    $rows = mysqli_num_rows($query);
                    $count = 0;











                    if ($rows) {
                        while ($result2 = mysqli_fetch_assoc($query)) {
                    ?>

                            <tr>
                                <th> <?= ++$count ?></th>
                                <td> <?= $result2['name'] ?></td>
                                <td> <?= $result2['category'] ?></td>
                                <td> <a href="uploaddocs/.<?php echo $result2['file']; ?>" target="_blank"><?= $result2['name'] ?></a></td>
                                <td>
                                    <form class="mt-2" method="POST" onsubmit="return confirm('Are you sure want to delete?')">
                                        <input type="hidden" name="id" value="<?= $result2['id'] ?>">
                                        <input type="submit" name="deletePost" value="Delete" class="btn btn-sm btn-danger">
                                    </form>
                                </td>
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
        </section>
    </main>

    <!-- End #main -->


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

    if (isset($_POST['deletePost'])) {
        $id = $_POST['id'];
        $table = $id;

        $delete = "DELETE FROM news WHERE id='$id'";
        $run = mysqli_query($con, $delete);
        if ($run) {
            echo "
               <script>
                 alert('Deleted Sucessfully');
                 window.location.href='admin.php';
               </script>
             ";
        } else {

            echo "
               <script>
                 alert('Cannot Run Query');
                 window.location.href='admin.php';
               </script>
             ";
        }
    }
    ?>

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