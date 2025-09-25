<?php require dirname(__FILE__) . '/components/header.php'; ?>

<style>
    @font-face {
        font-family: 'Montserrat';
        src: url('../dist/fonts/Montserrat/Montserrat-Regular.otf') format('opentype');
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'MontserratBold';
        src: url('../dist/fonts/Montserrat/Montserrat-Bold.otf');
        font-weight: 700;
        font-style: normal;
    }

    .vertical-bar {
        position: absolute;
        left: -10px; /* Adjust as needed */
        top: 0;
        height: 100%;
        width: 20px;
        background: #ffde59;
    }

    .image-container {
        font-family: 'Montserrat';
        background-image: url('img/about.png');
        background-size: cover;
        background-position: center;
        position: relative;
        height: 100vh;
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

    #about-text h4, .abtitle {
        text-shadow:
            -1px -1px 0 black,
             1px -1px 0 black,
            -1px  1px 0 black,
             1px  1px 0 black,
            0    0    2px rgba(0, 0, 0, 0.7); /* Optional: soft shadow for depth */
        color: white;
        font-weight: bold;
    }

    @media (max-width: 320px) {
        .col-sm-2 {
            flex: 0 0 auto;
            max-width: none;
        }
        .vertical-bar {
            left: 0;
            height: auto;
            width: 3%;
            top: 35px;
            bottom: 20px;
        }

        .display-1{
            margin-top: 10%;
            margin-bottom: 6%;
        }
    }
</style>

<main class="image-container d-flex justify-content-center align-items-center" id="contact">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-sm-2 col-xl-4 position-relative">
                <div class="vertical-bar mx-4"></div>
                <div class="row">
                    <div class="col">
                        <h1 class="abtitle bold display-1 text-white mx-5">ABOUT</h1>
                        <h1 class="abtitle display-1 highlight bold mx-5" style="margin-top: -2.4rem;">US</h1>
                    </div>
                </div>
            </div>
            <div class="col-sm-4 col-md-10 col-xl-8 mb-5 mt-5">
                <div class="row justify-content-end">
                    <div id="about-text" class="col-md-8 col-lg-8 col-xl-10 text-md-right move-to-right">
                        <h4><span class="par">Welcome to <span class="highlight">TrueScreen</span>, your trusted destination for movie ticket reservations!
                        We're here to make it easy for you to book your seats at the latest blockbusters, indie gems, and everything in between. With our secure and user-friendly platform, you can reserve your spot with confidence. Whether you're heading to a cozy local cinema or a premium IMAX experience, we offer a wide range of options to suit every movie lover's taste. Thank you for choosing <span class="highlight">TrueScreen</span> for all your movie ticket booking needs.</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require dirname(__FILE__) . '/components/footer.php' ?>
