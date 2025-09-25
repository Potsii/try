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
                            <h4>Ticket Dashboard</h4>
                            <small>Price of Tickets.</small>
                        </div>
                    </div>
                    <div class="row m-3 border rounded-4 shadow p-2 ">
                        <div class="table-responsive">
                            <table class="table" id="myTable" class="display" cellspacing="0" width="100%">
                                <thead>
                                    <tr class="table-responsive">
                                        <th></th>
                                        <th>ID</th>
                                        <th>Movie Name</th>
                                        <th>Regular</th>
                                        <th>Premium</th>
                                        <th>VIP</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
        </div>


        <?php  require dirname(__FILE__) . '/../modals/updateTicket.php'; ?>

        <script>

            var modal = document.getElementById("updateModalTicket");

            $(document).ready(function () {
                $('#myTable').on('click', '.updateBtn', function () {
                    console.log("upate");
                    var rowData = empDataTable.row($(this).closest('tr')).data(); // Move this line up
                    $('#updateModalTicket #ticketID').val(rowData.ticketID);
                    $('#updateModalTicket #ticketMovieName').val(rowData.movieName);
                    $('#updateModalTicket #regular').val(rowData.regularPrice);
                    $('#updateModalTicket #premium').val(rowData.premiumPrice);
                    $('#updateModalTicket #vip').val(rowData.vipPrice);
                
                    $('#updateModalTicket').modal('show');
                });

                const empDataTable = new DataTable('#myTable', {
                    serverMethod: 'post',
                    ajax: {
                        type: 'POST',
                        data: { action: 'ticketTableData' },
                        url: '../controller/main.php'
                    },
                    columns: [
                        { data: 'num' },
                        { data: 'ticketID' },
                        { data: 'movieName' },
                        { data: 'regularPrice' },
                        { data: 'premiumPrice' },
                        { data: 'vipPrice' },
                        {
                            data: null,
                            defaultContent: '<button type="button" class="btn btn-primary me-2 updateBtn" name="updateBtn" data-bs-toggle="tooltip" data-bs-placement="top" title="Update"><i class="bi bi-pencil-fill"></i></button>'
                        }
                    ],
                    columnDefs: [
                        {
                            searchable: false,
                            orderable: false,
                            targets: [0, 6]
                        }
                    ],
                    order: [[1, 'asc']],
                });
            });

        </script>
    <?php endif; ?>
</main>
<?php require dirname(__FILE__) . '/components/footer.php' ?>