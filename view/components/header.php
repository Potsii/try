<?php if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang='en'>

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TrueScreen</title>

    <link rel="stylesheet" href="../dist/css/styles.css">
    <link rel="stylesheet" href="../dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../dist/css/sweetalert2.min.css">
    <link rel="stylesheet" href="../dist/icons/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../dist/DataTables/datatables.min.css">

    <script src="../dist/js/sweetalert2.all.js"></script>
    <script src="../dist/js/sweetalert2.all.min.js"></script>
    <script src="../dist/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/js/jquery-3.7.1.min.js"></script>
    <script src="../dist/js/scripts.js"></script>

    <script src="../dist/DataTables/datatables.min.js"></script>
    <script src="../dist/js/dataTables.responsive.min.js"></script>
    <style>
        html,
        body {
            height: 100%;
            overflow-x: hidden;
        }

        .bodycontainer {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .svgSize {
            height: 3svh;
        }

        .custom-nav{
            background-color: #4C0507;
        }

        .custom-nav .nav-link {
    color: #fff !important;
}

.custom-brand{
    color: #fff;
}

.custom-nav .nav-link:hover,
.custom-nav .nav-link:focus {
    color: #ddd !important; /* lighter gray on hover */
}

        main {
            flex-grow: 1;
        }
    </style>

</head>

<?php
require dirname(__FILE__) . '/../../modals/signup.php';
require dirname(__FILE__) . '/../../modals/login.php';
require dirname(__FILE__) . '/../../modals/profile.php';
?>

<body>
    <div class="container-fluid bodycontainer px-0">
        <?php if (!isset($_SESSION["role"]) || $_SESSION["role"] == "customer"): ?>
        <header>
            <nav class="navbar navbar-user navbar-expand-lg custom-nav text-white px-5">
                <div class="container-fluid">
                    <?php $currentPage = basename($_SERVER['PHP_SELF']); if ($currentPage !== 'index.php'): ?>
                    <button type="button" class="btn btn-outline-secondary me-2 d-none d-sm-inline" onclick="if (history.length>1) { history.back(); } else { window.location.href='index.php'; }">
                        <i class="bi bi-arrow-left"></i> Back
                    </button>
                    <?php endif; ?>
                    <a class="navbar-brand text-white primary-c" style="width:24px; height:auto;" href="index.php">
                        <img src="images/logo.png" class="header-logo-img me-2" alt="">
                        TrueScreen
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation"><span
                            class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                            <li class="nav-item mx-1"><a class="nav-link" href="index.php">Home</a></li>
                            <li class="nav-item mx-1"><a class="nav-link" href="about.php">About</a></li>
                            <li class="nav-item mx-1"><a class="nav-link" href="movies.php">Movies</a></li>
                            <li class="nav-item mx-1"><a class="nav-link" href="comingSoon.php">Coming Soon</a></li>
                            <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "customer"): ?>
                                <li class="nav-item mx-1"><a class="nav-link" href="myReservations.php">My Reservations</a></li>
                                <li class="nav-item mx-1"><a class="nav-link" href="contactUs.php">Contact Us</a></li>
                            <?php endif; ?>

                            <li class="nav-item ps-lg-5">
                                <?php if (isset($_SESSION["role"])): ?>
                                    <a class="nav-link text-center" data-bs-toggle="modal" data-bs-target="#profileModal">
                                        <i class="bi bi-person-circle"></i>
                                    </a>
                                <?php else: ?>
                                    <a class="nav-link text-center btn" data-bs-toggle="modal"
                                        data-bs-target="#ModalForm">Log in</a>
                                <?php endif; ?>
                            </li>

                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <?php endif; ?>