<?php
require dirname(__FILE__) . '/components/header.php';

?>

<link rel="stylesheet" type="text/css" href="../dist/css/admin.css">

<main class="img-container container-fluid px-0">
    <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin"): ?>
        <div class="d-flex" id="wrapper">
        <?php require dirname(__FILE__) . '/components/adminheader.php'; ?>
            
                <div class="title container-fluid min-vh-100 justify-content-center">
                    <div class="row d-flex flex-column flex-sm-row p-3 mt-3" style="--bs-bg-opacity: .2;">
                        <div class="col-md-10">
                            <h4>Orders Dashboard</h4>
                            <small>List of all Orders.</small>
                        </div>
                    </div>
                    <div class="row m-3 border rounded-4 shadow p-2 ">
                        <div class="table-responsive">
                            <table class="table" id="myTable" class="display" cellspacing="0" width="100%">
                                <thead>
                                    <tr class="table-responsive">
                                        <th></th>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Movie</th>
                                        <th>Showtime Date</th>
                                        <th>Showtime Time</th>
                                        <th>Total Amount</th>
                                        <th>Order Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </div>
    <script src="../includes/adminOrders.js"></script>
    <?php endif; ?>
</main>
<?php require dirname(__FILE__) . '/components/footer.php' ?>