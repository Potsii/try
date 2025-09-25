<style>
    footer {
        position: relative;
        bottom: 0;
        width: 100%;
        height: 100px;
    }

    a {
        text-decoration: none !important;
        color: inherit !important;
    }

    .underline-hover {
        position: relative;
    }

    .underline-hover::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: -2px;
        width: 0;
        height: 2px;
        background-color: #000;
        transition: width 0.5s;
    }

    .underline-hover:hover::after {
        width: 100%;
    }
</style>
    <footer class="text-center text-lg-start bg-body-tertiary text-muted">
        <?php if (!isset($_SESSION["role"]) || $_SESSION["role"] == "customer"): ?>
            <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
                <div class="me-5 d-none d-lg-block">
                    <span>Get connected with us on social networks:</span>
                </div>
                <div>
                    <a href="https://www.facebook.com/profile.php?id=61558621202084"
                        class="me-4 text-reset text-decoration-none"><i class="bi bi-facebook"></i></a>
                    <a href="" class="me-4 text-reset text-decoration-none"><i class="bi bi-twitter"></i></a>
                    <a href="" class="me-4 text-reset text-decoration-none"><i class="bi bi-google"></i></a>
                    <a href="" class="me-4 text-reset text-decoration-none"><i class="bi bi-instagram"></i></a>
                    <a href="" class="me-4 text-reset text-decoration-none"><i class="bi bi-linkedin"></i></a>
                    <a href="" class="me-4 text-reset text-decoration-none"><i class="bi bi-github"></i></a>
                </div>
            </section>
            <section class="">
                <div class="container text-center text-md-start mt-5">
                    <div class="row mt-3">
                        <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
                            <h6 class="text-uppercase fw-bold mb-4">
                                <i class="fas fa-gem me-3"></i>TrueScreen
                            </h6>
                            <p>
                                <a href="../view/about.php" class="underline-hover">About Us</a>
                            </p>
                            <p>
                                <a href="../view/contactUs.php" class="underline-hover">Contact Us</a>
                            </p>
                            <p>
                                <a href="../view/privacypolicy.php" class="underline-hover">Privacy Policy</a>
                            </p>
                            <p>
                                <a href="../view/terms.php" class="underline-hover">Terms Of Use</a>
                            </p>
                            <p>
                                <a href="../view/faqs.php" class="underline-hover">FAQs</a>
                            </p>
                        </div>

                        <!-- Grid column -->
                        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                            <!-- Links -->
                            <h6 class="text-uppercase fw-bold mb-4">Contact</h6>
                            <p><i class="fas fa-home me-3"></i> New York, NY 10012, US</p>
                            <p>
                                <i class="fas fa-envelope me-3"></i>
                                info@truescreen.com
                            </p>
                            <p><i class="fas fa-phone me-3"></i> + 01 234 567 88</p>
                            <p><i class="fas fa-print me-3"></i> + 01 234 567 89</p>
                        </div>
                        <!-- Grid column -->
                    </div>
                    <!-- Grid row -->
                </div>
            </section>
        <?php endif; ?>
        <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
            © 2025 Copyright :
            <a class="text-reset fw-bold" href="index.php">@TrueScreen</a>
        </div>
    </footer>
</div>
</body>

</html>