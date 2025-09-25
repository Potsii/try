<?php require dirname(__FILE__) . '/components/header.php'; ?>

<link rel="stylesheet" type="text/css" href="../dist/css/movies.css">

<main class="container-fluid p-0">
    <div class="img-container">
        <div class="title container-fluid min-vh-100 justify-content-center">
            <div class="row d-flex flex-column flex-sm-row p-3 mt-3" style="--bs-bg-opacity: .2;">
                <div class="marquee-pingpong">
                        <span>NOW SHOWING — NOW SHOWING — NOW SHOWING </span>
                </div>
            </div>
            <div class="row m-3" id="movieCards">

            </div>
        </div>
    </div>
</main>

<script>
    $(document).ready(function () {
        // Fetch movie data
        $.ajax({
            url: '../controller/main.php',
            type: 'POST',
            data: { action: 'movieTableData' },
            dataType: 'json',
            success: function (response) {
                if (response.data && response.data.length > 0) {
                    let cardsContainer = $('#movieCards');
                    cardsContainer.empty();

                    response.data.forEach(movie => {
                        // Adjust path if images are stored in a folder (example: "../uploads/movies/")
                        let imagePath = movie.movieImage ? "../uploads/movies/" + movie.movieImage : "../uploads/movies/default.jpg";

                        let card = `
                            <div class="col-md-4 col-sm-6 mb-4">
                                <div class="card h-100 shadow rounded-4">
                                    <img src="${imagePath}" class="card-img-top rounded-top" alt="${movie.movieName}" style="height: 300px; object-fit: cover;">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">${movie.movieName}</h5>
                                        <h6 class="card-subtitle mb-2 text-muted">Cinema: ${movie.cinemaName}</h6>
                                        <p class="card-text">
                                            <strong>Release:</strong> ${movie.releaseDate}<br>
                                            <strong>Duration:</strong> ${movie.duration}<br>
                                            <strong>Rating:</strong> ${movie.rating}<br>
                                        </p>
                                        <p class="card-text text-truncate" style="max-height: 4rem;">${movie.description}</p>
                                        <div class="mt-auto">
                                            <button type="button" class="btn btn-success reserveBtn w-100" data-id="${movie.movieID}">
                                                <i class="bi bi-ticket-perforated-fill"></i> Reserve Seat
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        cardsContainer.append(card);
                    });
                }
            }
        });

        // Handle Reserve button click
        $(document).on('click', '.reserveBtn', function () {
            let movieID = $(this).data('id');
            window.location.href = 'showtimeSelection.php?movieID=' + movieID;
        });
    });
</script>

<?php require dirname(__FILE__) . '/components/footer.php' ?>
