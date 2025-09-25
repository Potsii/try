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
        left: -10px;
        top: 0;
        height: 100%;
        width: 20px;
        background: #ffde59;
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

    #about-text h4,h1, .abtitle {
        text-shadow:
            -1px -1px 0 black,
             1px -1px 0 black,
            -1px  1px 0 black,
             1px  1px 0 black,
            0    0    2px rgba(0, 0, 0, 0.7); /* Optional: soft shadow for depth */
        font-weight: bold;
    }
</style>

<main class="image-container d-flex justify-content-center align-items-center" id="contact" style="background-image: url('img/contactus.png');">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-sm-12 col-md-6 col-lg-4 position-relative">
                <div class="vertical-bar"></div>
                <div class="row">
                    <div class="col">
                        <h1 class="bold display-1 text-white">CONTACT</h1>
                        <h1 class="display-1 highlight" style="margin-top: -2rem">US</h1>
                        <h1 class="display-6 text-white">We're here for you!</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-8 mb-5 mt-5">
                <div class="row justify-content-end">
                    <div id="about-text" class="col-lg-8 col-xl-10 text-md-right">
                        <h1 class="text-white bold">Get in touch</h1>
                        <h4 class="highlight bold mt-4">Address:</h4>
                        <h4><span class="par">TrueScreen</span></h4>
                        <h4><span class="par">456 Oak Avenue</span></h4>
                        <h4><span class="par">Springfield, USA</span></h4>
                        <h4 class="highlight bold mt-4">Phone: <span class="par">(555) 789-0123</span></h4>
                        <h4 class="highlight bold mt-4">Email: <span class="par">info@TrueScreen.com</span></h4>
                        <h4 class="highlight bold mt-4">Operating Hours:</h4>
                        <h4><span class="par">Monday - Friday: 9:00 AM - 6:00 PM</span></h4>
                        <h4 class="highlight bold mt-4">Accessibility:</h4>
                        <h4><span class="par">Truetone is committed to providing accessible services to all individuals. <br> For assistance, please contact us at access@truetone.com or call <br> (555) 321-6548.</span></h4>
                        <h4 class="highlight bold mt-4">Additional Information:</h4>
                        <h4><span class="par">Connect with us on social media: TrueScreen (Facebook) <br> For media inquiries: media@truescreen.com</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require dirname(__FILE__) . '/components/footer.php' ?>
