<?php require dirname(__FILE__) . '/components/header.php';
require_once '../controller/class/classes.php';
$admin = new AdminOverview();
$totalPrice = $admin->getTotalOrderPrice();
$totalCustomer = $admin->getTotalCustomerCount();
$totalOrder = $admin->getTotalOrderCount();
$totalMovie = $admin->getTotalMovieCount();
$totalCinema = $admin->getTotalCinemaCount();
$mostPopularMovie = $admin->getMostPopularMovie();


?>
<main class="container-fluid p-0" style="background-image: url('img/adminbg.png')">
    <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
        <div class="d-flex" id="wrapper">
            <?php require dirname(__FILE__) . '/components/adminheader.php'; ?>
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Total Users</h5>
                            <p class="card-text"><?= $totalCustomer ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Total Revenue</h5>
                            <p class="card-text"><?= $totalPrice ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Total Orders</h5>
                            <p class="card-text"><?= $totalOrder ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Number of Movies</h5>
                            <p class="card-text"><?= $totalMovie ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Number of Cinemas</h5>
                            <p class="card-text"><?= $totalCinema ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Highest Sold Movie Ticket</h5>
                            <p class="card-text"><?= $mostPopularMovie ?></p>
                        </div>
                    </div>
                </div>
            </div>
            




        </div>
    <?php else: ?>
        <?php header('Location: index.php'); exit(); ?>
    <?php endif; ?>
</main>
<?php require dirname(__FILE__) . '/components/footer.php' ?>