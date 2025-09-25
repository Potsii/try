<?php

    require dirname(__FILE__) . '/components/header.php';
    require_once '../controller/class/classes.php';
    $concertID = $_GET['concert'];

    $card = new PopulateCard();
    $concert = $card->getConcertData($concertID);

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

    .bg-container {
        font-family: 'Montserrat';
        padding: 60px 60px;
        background-image: url('img/buyTicket.png');
        background-size: cover;
        color: white;
        padding: 10% 20%;
    }

    .bg-container img {
        width: 300px;
        height: auto;
    }

    .bg-container h1 {
        font-weight: 700;
    }

    .media-body {
        color: white;
        padding-left: 5%;
    }

    .media-body .btn-dark {
        background: #0d0c42;
        border-radius: 50px;
        padding: 10px 60px;
        font-size: 18px;
        font-weight: 600;
    }

    .media-container {
        display: flex; 
        align-items: center; 
    }

    .media-container .media-body {
        flex: 1; 
    }

    .media-container p {
        margin-top: 0; 
        letter-spacing: 2px;
    }

    .ticket-container{
        background-color: #051b40;
    }

    .ticket-content{
        background-color: #03132e;
    }
    
    .ticket-container h3{
        color: #1ac8db;
    }

    .bold{
        font-family: 'MontserratBold';
    }

    #quantity{
        font-size: 17px;
    }

    .form-control{
        color: white;
        background-color: #08275b;
    }
    
    .form-control::placeholder { 
        color: white;
    }

    #ticketType{
        color: white;
        background-color: #08275b;
    }

    #buyBtn{
        color: #1ac8db;
        background-color: #03132e;
        border-radius: 20px;
    }

</style>

<main class="bg-container">
    <?php
    if (!empty($concert) && isset($concert[0])) {
        $row = $concert[0];
        $concertID = $row['concertID'];
        $concertName = $row['concertName'];
        $date = date("F j, Y", strtotime($row['date']));
        $venueName = $row['venueName'];
        $description = $row['description'];
        $concertImg = $row['concertImg'];

        echo "<div class='media-container'>";
        echo "<img class='align-self-center mr-3' src='../view/img/concertImg/" . $concertImg . "' alt='Generic placeholder image'>";
        echo "<div class='media-body'>";
        echo "<h1 class='mt-0 bold'>" . $concertName . "</h1>";
        echo "<p>" . $date . " | " . $venueName . "</p>";
        echo "<p>" . $description . "</p>";
        echo "</div>";
        echo "</div>";
    } else {
        echo "No concert data found.";
    }
    ?>

    <br>

    <div class="ticket-container pb-4 p-5 pt-4">
        <?php
        if (isset($_SESSION['username'])) {
            echo "<h3 class='mb-3 mt-2 bold'>Hello, " . $_SESSION['username'] . "!</h3>";
        } else {
            echo "<h3 class='mb-3 mt-2 bold'>Hello!</h3>";
        }
        ?>
        <div class="ticket-content p-2 px-5">
            <div class="row">
                <div class="col-xl-6">
                    <div class="ticket-select mt-5">
                        <select id="ticketType" class="form-select">
                            <option value="" disabled selected>Select Type</option>
                            <option value="Bronze">Bronze</option>
                            <option value="Silver">Silver</option>
                            <option value="Gold">Gold</option>
                        </select>
                        <div class="ticket">
                            <h2 class="bold mb-1" id="ticketTypeLabel">Bronze</h2>
                            <p id="ticketPrice">Price:</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="ticket-quantity mt-5">
                    <input type="number" id="quantity" class="form-control mb-1" min="1" max="10" value="1">
                        <p class="fs-5 mb-1">Quantity: </p>
                        <p>Total Price: <span id="totalPrice"></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="ticket-quantity mt-5">

            </div>
        </div>
        <div class="form-group mt-3">

            <label class="mb-1" for="email">Email:</label>
            <input type="email" id="email" class="form-control" name="email" placeholder="Enter your email" value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>">

            <label class="mb-1 mt-3" for="address">Address:</label>
            <input type="text" id="address" class="form-control" name="address" placeholder="Enter your address">
        </div>
        <button type="button" class="btn mt-4 bold p-3 px-4" id="buyBtn">BUY TICKET</button>

    </div>
    <script>
        $(document).ready(function () {

            $.ajax({
                url: "../controller/main.php",
                data: {
                    action: "ticketPrice",
                    concertID: <?php echo $concertID; ?>
                },
                method: 'POST',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                    var priceData = response.data[0];

                    var bronzePrice = parseFloat(priceData.bronze);
                    var silverPrice = parseFloat(priceData.silver);
                    var goldPrice = parseFloat(priceData.gold);

                    $('#ticketType').change(function () {
                        var ticketType = $(this).val();
                        var ticketPrice = 0;
                        console.log(ticketType);
                        console.log(bronzePrice, silverPrice, goldPrice);
                        switch (ticketType) {
                            case 'Bronze':
                                ticketPrice = bronzePrice;
                                break;
                            case 'Silver':
                                ticketPrice = silverPrice;
                                break;
                            case 'Gold':
                                ticketPrice = goldPrice;
                                break;
                        }

                        $('#ticketTypeLabel').text(ticketType);
                        console.log(ticketPrice);
                        $('#ticketPrice').text('Price: $' + ticketPrice.toFixed(2));
                        updateTotalPrice();
                    });

                    $('#quantity').change(function () {
                        updateTotalPrice();
                    });

                    function updateTotalPrice() {
                        var ticketPrice = parseFloat($('#ticketPrice').text().replace('Price: $', ''));
                        var quantity = parseInt($('#quantity').val());
                        var totalPrice = ticketPrice * quantity;

                        $('#totalPrice').text(totalPrice.toFixed(2));
                    }
                },
                error: function (xhr, status, error) {
                    console.error(error);
                }
            });

            $('#buyBtn').click(function () {
                var email = $('#email').val();
                var ticketType = $('#ticketType').val();
                var quantity = $('#quantity').val();
                var address = $('#address').val();
                var totalPrice = parseFloat($('#totalPrice').text()); // Declare the 'totalPrice' variable and assign it the parsed value of the 'totalPrice' element

                console.log(email, ticketType, quantity, address, totalPrice);

                if (ticketType === "" || quantity === "" || address === "" || email === "" || ticketType === null || quantity === null || address === null || email === null) {
                    swal.fire({
                        title: "Please fill in all fields.",
                        icon: "warning",
                        confirmButtonText: "OK"
                    });
                } else {
                    $.ajax({
                        url: "../controller/main.php",
                        data: {
                            action: "buyTicket",
                            concertID: <?php echo $concertID; ?>,
                            ticketType: ticketType,
                            quantity: quantity,
                            address: address,
                            email: email,
                            totalPrice: totalPrice,
                        },
                        method: 'POST',
                        dataType: 'json',
                        success: function (response) {
                            console.log(response);
                            if (response.success) {
                                swal.fire({
                                    title: "Ticket purchased successfully!",
                                    text: "Thank you for your purchase.",
                                    icon: "success",
                                    confirmButtonText: "OK"
                                }).then(function () {
                                    window.location.href = "../view/buyTicket.php?concert=<?php echo $concertID; ?>";
                                });
                            } else {
                                swal.fire({
                                    title: "Ticket purchase failed.",
                                    icon: "error",
                                    confirmButtonText: "OK"
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error(error);
                        }
                    });
                }
            });
        });

    </script>
</main>
<?php require dirname(__FILE__) . '/components/footer.php' ?>