<?php require dirname(__FILE__) . '/components/header.php'; 
require_once '../controller/class/classes.php';

$card = new PopulateCard();
$data = $card->getOrderData( $_SESSION['customerID']);
?>

<style>
    @font-face {
        font-family: 'Montserrat';
        src: url('../dist/fonts/Montserrat/Montserrat-Regular.otf') format('opentype'); /* Adjust the path and file format accordingly */
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'MontserratBold';
        src: url('../dist/fonts/Montserrat/Montserrat-Bold.otf');
        font-weight: 700;
        font-style: normal;
    }

    .container-content{
        color: white;
        background-color: #0292b7;
        border-radius: 50px;
    }

    .img-container{
        font-family: 'Montserrat';
        background-image: url('img/checkorders.png');
        color: white;
    }

    .card{
        font-family: 'Montserrat';
        background-color: #051b40;
        color: white;
    }

    .bold{
        font-family: 'MontserratBold';
    }

    .card-title{
        font-family: 'MontserratBold';
        color: #1ac8db;
    }

    .card-content{
        background-color: #03132e;
    }
</style>

<main class="img-container container-fluid">
    <div class="container">
        <div class="container-content p-1 mt-5">
            <h4 class="mx-3 mt-2 bold"><?php echo $_SESSION['name'] ?? 'User'; ?></h4>
        </div>
        <h1 class="bold mt-4"> Orders </h1>
        <?php 
        if (empty($data)) { ?>
            <div class="card mb-3">
                <div class="card-body mx-5 mt-3 mb-3 text-center">
                    <h5 class="card-title">No Orders Found</h5>
                    <p class="card-text">You haven't placed any orders yet.</p>
                    <a href="movies.php" class="btn btn-primary">Browse Movies</a>
                </div>
            </div>
        <?php } else {
            $perPage = 5;
            $totalOrders = count($data);
            $totalPages = ceil($totalOrders / $perPage);
            $currentPage = isset($_GET['page']) ? $_GET['page'] : 1;
            $startIndex = ($currentPage - 1) * $perPage;
            $ordersToDisplay = array_slice($data, $startIndex, $perPage);
            
            foreach ($ordersToDisplay as $order) { ?>
                <div class="card mb-3">
                    <div class="card-body mx-5 mt-3 mb-3">
                        <h5 class="card-title">Movie:&nbsp;<?php echo htmlspecialchars($order['movieName'] ?? 'Unknown Movie'); ?></h5>
                        <p class="card-text">Order Date:&nbsp;<?php echo date('F j, Y g:i A', strtotime($order['ordertime'] ?? 'now')); ?></p>
                        <?php if (isset($order['showtimeDate']) && isset($order['showtimeTime'])) { ?>
                            <p class="card-text">Showtime:&nbsp;<?php echo date('F j, Y', strtotime($order['showtimeDate'])); ?> at <?php echo date('g:i A', strtotime($order['showtimeTime'])); ?></p>
                        <?php } ?>
                        <p class="card-text">Address:&nbsp;<?php echo htmlspecialchars($order['deliveryAddress'] ?? 'N/A'); ?></p>
                        <p class="card-text">Email:&nbsp;<?php echo htmlspecialchars($order['DeliveryEmailAddress'] ?? 'N/A'); ?></p>
                        <div class="card-content px-5 p-4">
                            <p class="card-text">Total Amount: ₱<?php echo number_format($order['totalprice'] ?? 0, 2); ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
            
            <?php if ($totalPages > 1) { ?>
            <nav aria-label="Page navigation">
                <ul class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                        <li class="page-item <?php echo ($i == $currentPage) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </nav>
            <?php } ?>
        <?php } ?>
    </div>
</main>
<?php require dirname(__FILE__) . '/components/footer.php' ?>