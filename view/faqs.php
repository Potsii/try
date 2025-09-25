<?php require dirname(__FILE__) . '/components/header.php'; ?>

<!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="../dist/css/faqs.css">!-->

<style>
    @font-face {
        font-family: 'Montserrat';
        src: url('../dist/fonts/Montserrat/Montserrat-Regular.otf') format('opentype');
        /* Adjust the path and file format accordingly */
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'MontserratBold';
        src: url('../dist/fonts/Montserrat/Montserrat-Bold.otf');
        font-weight: 700;
        font-style: normal;
    }

    .image-container {
        font-family: 'Montserrat';
    }

    .highlight {
        color: #ffde59;
    }

    .bold {
        font-family: 'MontserratBold';
    }

    .par {
        font-family: 'Montserrat';
        color: white;
        font-size: .75em;
    }

    .card {
        background-color: rgba(0, 0, 0, 0.5);
        padding: -11%;
        border-radius: 10px;
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        font-family: 'Montserrat';
        text-align: left;
        width: 100%;
        transition: background-color 0.3s ease;
    }

    .card:hover {
        background-color: rgba(0, 0, 0, 0.7);
    }

    .card-title {
        font-family: 'MontserratBold';
        color: white;
    }

    .card-text {
        font-family: 'Montserrat';
        color: white;
    }
</style>

<main class="image-container d-flex justify-content-center align-items-center ">
    <div class="container-fluid px-0">
        <div class="row">
            <div class="col-xl-12">
                <div class="container-fluid px-0"
                    style="background-color: #5e0000">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <h1 class="bold display-5 highlight mt-5 mb-4">Frequently Asked Questions (FAQ)</h1>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">What is TRUESCREEN?</h3>
                                        <p class="card-text">TrueScreen is your ultimate destination for securing tickets to the latest movies and cinema screenings. We provide a seamless platform for browsing, reserving, and purchasing tickets at your favorite theaters.
                                        </p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">How do I purchase tickets on TRUESCREEN?</h3>
                                        <p class="card-text">Buying tickets on TrueScreen is simple. Browse the list of currently showing or upcoming movies, select your preferred cinema, choose your seats (when available), and proceed to checkout. You can pay securely using major credit cards, debit cards, or supported digital wallets.</p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">Are there any additional fees when purchasing tickets?
                                        </h3>
                                        <p class="card-text">No surprises! The ticket price displayed already includes applicable taxes and service fees. The only optional charge may be for add-ons such as food vouchers, premium seating, or ticket protection.</p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">Can I choose my seats when purchasing tickets?</h3>
                                        <p class="card-text">Yes! For theaters with reserved seating, you’ll be able to select your preferred seats during the checkout process using our interactive seating maps.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                <div class="container-fluid px-0"
                    style="background-color:#5e0000">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card mt-5 mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">How do I receive my tickets after purchasing?</h3>
                                        <p class="card-text">Once your order is complete, you’ll receive an email or SMS confirmation containing your ticket details. Depending on the cinema, you may use: E-tickets (QR codes or barcodes) for scanning at the entrance, or Printable tickets if the theater requires it.
                                        </p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">Can I make changes to my order after purchasing
                                            tickets?
                                        </h3>
                                        <p class="card-text">Unfortunately, once an order is finalized, we cannot change seat assignments, ticket quantities, or showtimes. Please double-check your details before completing your purchase.</p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">What happens if the movie screening is canceled or rescheduled?
                                        </h3>
                                        <p class="card-text">If a screening is canceled or rescheduled, we’ll notify you immediately via email or SMS. In most cases, you’ll have the option to receive a full refund or exchange your ticket for another showtime.</p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">Can I track the status of my order?</h3>
                                        <p class="card-text">Yes! Simply log in to your TrueScreen account and go to the “My Reservations” section. You’ll find your booking details, status, and ticket access there.
                                        </p>
                                    </div>
                                </div>
                                <div class="card mb-5">
                                    <div class="card-body">
                                        <h3 class="card-title">How can I ensure I receive updates on upcoming movies and promotion</h3>
                                        <p class="card-text">Stay updated with the latest movie releases, schedules, and exclusive offers by subscribing to our newsletter or enabling app notifications.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12">
                <div class="container-fluid px-0"
                    style="background-color:#5e0000">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card mt-5 mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">Are there any restrictions for attending movies?</h3>
                                        <p class="card-text">Yes. Age restrictions depend on the movie rating and cinema policies: 
                                            <br>- G / PG: Suitable for all ages (parental guidance recommended).
                                            <br>- PG-13 / R-13 / R-16 / R-18: Age requirements apply and may be enforced by the cinema.
                                            <br>Always check the movie rating before booking.
                                        </p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">Do you offer discounts for students, seniors, or special groups?</h3>
                                        <p class="card-text">Discounts may be available for select theaters or promotions. Check the movie details or contact our support team to confirm eligibility for discounts.</p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">What happens if I miss the movie or arrive late?</h3>
                                        <p class="card-text">If you miss your screening or arrive after the movie has started, refunds or exchanges are not available. We recommend arriving early to enjoy the full experience.
                                        </p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 class="card-title">What should I do if I accidentally purchase the wrong
                                            tickets?</h3>
                                        <p class="card-text">Please contact our customer support team immediately. While we can’t guarantee changes after a purchase, we’ll do our best to assist you.</p>
                                    </div>
                                </div>
                                <div class="card mb-5">
                                    <div class="card-body">
                                        <h3 class="card-title">Can I get a refund if I change my mind about
                                            attending an
                                            event?</h3>
                                        <p class="card-text">Generally, tickets are non-refundable once purchased, unless the screening is canceled or rescheduled. However, some cinemas may offer flexibility for exchanges depending on their policies.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>



<?php require dirname(__FILE__) . '/components/footer.php' ?>