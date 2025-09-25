<?php require_once '../controller/class/classes.php';
$card = new PopulateCard();
$data = $card->getMovieData();
// Upcoming movies (Coming Soon)
// $upcoming moved to dedicated Coming Soon page
?>

<?php require dirname(__FILE__) . '/components/header.php'; ?>

<link rel="stylesheet" type="text/css" href="../dist/css/homepage.css">
<style>
    /* Lightweight hero styles that don't conflict with existing CSS */
    .firstcon {
        position: relative;
        overflow: hidden;
    }
    #video-bg {
        width: 100%;
        height: 120vh;
        object-fit: cover;
        filter: brightness(1);
    }
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 0 20px;
        color: #ffffff;
        background: linear-gradient(180deg, rgba(0,0,0,0.35) 0%, rgba(0,0,0,0.2) 40%, rgba(0,0,0,0.05) 100%);
    }
    .hero-content h1 {
        font-weight: 800;
        font-size: clamp(28px, 5vw, 56px);
        margin-bottom: 12px;
        letter-spacing: 0.5px;
    }
    .hero-content p {
        font-size: clamp(14px, 2.2vw, 18px);
        opacity: 0.95;
        margin-bottom: 22px;
    }
    .hero-ctas .btn {
        border-radius: 30px;
        padding: 10px 22px;
        font-weight: 600;
    }
    .hero-ctas .btn-outline-light {
        border-width: 2px;
    }
    @media (max-width: 768px) {
        #video-bg, .hero-overlay { height: 60vh; }
    }
</style>

<body class="col-xl-12">
    <video autoplay muted loop id="video-bg">
        <source src="img/home.mp4" type="video/mp4">
    </video>
    <div class="col-xl-6 firstcon">
        <img src="img/home.png" alt="">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Book Your Perfect Seat Today</h1>
                <p>Philippine cinemas. Real-time seat selection. Secure, fast, and in ₱.</p>
                <div class="hero-ctas">
                    <a href="movies.php" class="btn btn-primary btn-lg me-2"><i class="fas fa-film"></i> Browse Movies</a>
                    <?php if (isset($_SESSION['customerID'])): ?>
                        <a href="myReservations.php" class="btn btn-outline-light btn-lg"><i class="fas fa-ticket-alt"></i> My Reservations</a>
                    <?php else: ?>
                        <a href="#" class="btn btn-outline-light btn-lg" data-bs-toggle="modal" data-bs-target="#ModalForm"><i class="fas fa-user"></i> Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="seccon">
    <div class="modal fade" id="movieModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content text-black" id="movieMd">
                <div class="modal-header mt-5 border-0">
                    <h5 class="modal-title" id="exampleModalLabel"></h5>
                </div>
                <div class="modal-body modal-movie-body">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
        <div id="movieCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
            <div class="carousel-inner">
                <?php
                $counter = 0;
                foreach ($data as $movie) {
                    $movieID = $movie['movieID'];
                    $movieName = $movie['movieName'];
                    $movieImg = $movie['movieImg'];
                    $cinemaName = $movie['cinemaName'];
                    $rating = $movie['rating'];
                    if ($counter % 4 == 0) {
                        echo "<div class='carousel-item" . ($counter == 0 ? " active" : "") . "'>";
                        echo "<div class='row row-cols-2 row-cols-md-3 row-cols-lg-6 justify-content-center'>";
                    }
                    echo "<div class='col pt-2'>";
                    echo "<div class='card h-100' data-bs-toggle='modal' data-bs-target='#movieModal' data-id='$movieID'>";
                    echo "<div class='image-container'>
                          <img class='card-img-top package-card-img' src='../view/img/movieImg/$movieImg' alt='$movieName'>
                        </div>";
                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>$movieName</h5>";
                    echo "<p class='card-text'>$cinemaName</p>";
                    echo "<p class='card-text'><small class='text-muted'>$rating</small></p>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                    if ($counter % 4 == 3 || $counter == count($data) - 1) {
                        echo "</div>";
                        echo "</div>";
                    }
                    $counter++;
                }
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#movieCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#movieCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</body>
<!-- Modal -->
    
    <?php if (isset($_GET['error']) && $_GET['error'] == 'login_required'): ?>
        <script>
            $(document).ready(function() {
                $('#ModalForm').modal('show');
                Swal.fire({
                    title: 'Login Required',
                    text: 'Please login to continue.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    <?php endif; ?>
    
    <?php if (isset($_GET['redirect']) && $_GET['redirect'] == 'seatSelection'): ?>
        <script>
            $(document).ready(function() {
                // After successful login, redirect to seat selection
                $(document).on('loginSuccess', function() {
                    var movieID = '<?php echo $_GET['movieID'] ?? ''; ?>';
                    var showtimeID = '<?php echo $_GET['showtimeID'] ?? ''; ?>';
                    if (movieID && showtimeID) {
                        window.location.href = 'seatSelection.php?movieID=' + movieID + '&showtimeID=' + showtimeID;
                    }
                });
            });
        </script>
    <?php endif; ?>
    
    <script>
        $(document).on('click', '.card', function () {
            var movieId = $(this).data('id'); // Assuming each card has a data-id attribute with the movie ID

            console.log(movieId);

            $.ajax({
                url: '../controller/main.php', // Replace with the actual URL of the PHP script that fetches movie details
                method: 'POST',
                data: {
                    action: "modalCard",
                    movieId: movieId
                },
                success: function (response) {
                    // Update the modal body with the fetched movie details
                    console.log(response);
                    $('.modal-movie-body').html(response);

                    // Show the modal
                    var movieModal = new bootstrap.Modal(document.getElementById('movieModal'));
                    movieModal.show();
                    
                    $('#movieMd').css('background-image', 'url("img/moviedets.png")');
                    $('#movieMd').css('background-size', 'cover'); 
                    $('#movieMd').css('background-position', 'center');
                },
                error: function () {
                    // Handle error case
                    alert('Failed to fetch movie details');
                }
            });
        });
    </script>
  



<?php require dirname(__FILE__) . '/components/footer.php' ?>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>