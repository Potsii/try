<?php require dirname(__FILE__) . '/components/header.php';
require_once '../controller/class/classes.php';

$movieID = $_GET['movieID'] ?? '';
$card = new PopulateCard();
$movieData = $card->getMovieDataById($movieID);
$movie = $movieData[0] ?? null;
?>

<link rel="stylesheet" type="text/css" href="../dist/css/buyTicket.css">

<main class="container-fluid p-0">
    <div class="img-container">
        <div class="title container-fluid min-vh-100 justify-content-center">
            <div class="row d-flex flex-column flex-sm-row p-3 mt-3" style="--bs-bg-opacity: .2;">
                <div class="col-md-10">
                    <h4>Buy Movie Ticket</h4>
                    <small>Purchase your movie tickets here.</small>
                </div>
            </div>
            <?php if ($movie): ?>
            <div class="row m-3 border rounded-4 shadow p-2">
                <div class="col-md-4">
                    <img src="../view/img/movieImg/<?= $movie['movieImg'] ?>" class="img-fluid rounded" alt="<?= $movie['movieName'] ?>">
                </div>
                <div class="col-md-8">
                    <h3><?= $movie['movieName'] ?></h3>
                    <p><strong>Release Date:</strong> <?= date("F j, Y", strtotime($movie['releaseDate'])) ?></p>
                    <p><strong>Cinema:</strong> <?= $movie['cinemaName'] ?></p>
                    <p><strong>Duration:</strong> <?= $movie['duration'] ?> minutes</p>
                    <p><strong>Rating:</strong> <?= $movie['rating'] ?></p>
                    <p><strong>Description:</strong> <?= $movie['description'] ?></p>
                </div>
            </div>
            <div class="row m-3 border rounded-4 shadow p-2">
                <div class="col-md-12">
                    <h5>Select Ticket Type and Quantity</h5>
                    <form id="buyTicketForm">
                        <input type="hidden" id="movieID" name="movieID" value="<?= $movieID ?>">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="ticketType" class="form-label">Ticket Type</label>
                                    <select class="form-select" id="ticketType" name="ticketType" required>
                                        <option value="">Select Ticket Type</option>
                                        <option value="Regular">Regular</option>
                                        <option value="Premium">Premium</option>
                                        <option value="VIP">VIP</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="totalPrice" class="form-label">Total Price</label>
                                    <input type="text" class="form-control" id="totalPrice" name="totalPrice" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="address" class="form-label">Delivery Address</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">Purchase Ticket</button>
                        </div>
                    </form>
                </div>
            </div>
            <?php else: ?>
            <div class="row m-3 border rounded-4 shadow p-2">
                <div class="col-md-12 text-center">
                    <h5>Movie not found</h5>
                    <p>The requested movie could not be found.</p>
                    <a href="movies.php" class="btn btn-primary">Back to Movies</a>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
$(document).ready(function() {
    var ticketPrices = {
        'Regular': 0,
        'Premium': 0,
        'VIP': 0
    };

    // Load ticket prices when page loads
    loadTicketPrices();

    function loadTicketPrices() {
        $.ajax({
            url: '../controller/main.php',
            type: 'POST',
            data: {
                action: 'ticketPrice',
                movieID: $('#movieID').val()
            },
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    if (data.length > 0) {
                        ticketPrices.Regular = parseFloat(data[0].regularPrice);
                        ticketPrices.Premium = parseFloat(data[0].premiumPrice);
                        ticketPrices.VIP = parseFloat(data[0].vipPrice);
                    }
                } catch (e) {
                    console.error('Error parsing ticket prices:', e);
                }
            },
            error: function() {
                console.error('Error loading ticket prices');
            }
        });
    }

    // Calculate total price when ticket type or quantity changes
    $('#ticketType, #quantity').on('change', function() {
        calculateTotal();
    });

    function calculateTotal() {
        var ticketType = $('#ticketType').val();
        var quantity = parseInt($('#quantity').val()) || 0;
        
        if (ticketType && ticketPrices[ticketType]) {
            var total = ticketPrices[ticketType] * quantity;
            $('#totalPrice').val('₱' + total.toFixed(2));
        } else {
            $('#totalPrice').val('');
        }
    }

    // Handle form submission
    $('#buyTicketForm').submit(function(e) {
        e.preventDefault();
        
        var formData = {
            action: 'buyTicket',
            movieID: $('#movieID').val(),
            ticketType: $('#ticketType').val(),
            quantity: $('#quantity').val(),
            email: $('#email').val(),
            address: $('#address').val(),
            totalPrice: $('#totalPrice').val().replace('₱', '')
        };

        $.ajax({
            url: '../controller/main.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                console.log(response);
                Swal.fire({
                    title: 'Success!',
                    text: 'Your ticket has been purchased successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    window.location.href = 'checkOrders.php';
                });
            },
            error: function() {
                Swal.fire({
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    });
});
</script>

<?php require dirname(__FILE__) . '/components/footer.php' ?>