<?php
session_start();
require_once '../controller/class/connection.php';
require_once '../controller/class/ShowtimeManager.php';

// Create database connection
$db = new Database();
$conn = $db->getConnection();

// Check if user is logged in
if (!isset($_SESSION['customerID'])) {
    header('Location: index.php?error=login_required');
    exit();
}

$movieID = isset($_GET['movieID']) ? (int)$_GET['movieID'] : 0;

if ($movieID <= 0) {
    header('Location: movies.php?error=invalid_movie');
    exit();
}

// Get movie details
$movieSql = "SELECT * FROM movie WHERE movieID = ?";
$movieStmt = $conn->prepare($movieSql);
$movieStmt->bind_param("i", $movieID);
$movieStmt->execute();
$movie = $movieStmt->get_result()->fetch_assoc();
$movieStmt->close();

if (!$movie) {
    header('Location: movies.php?error=movie_not_found');
    exit();
}

// Get showtimes for this movie
$showtimeManager = new ShowtimeManager();
$showtimes = $showtimeManager->getShowtimesForMovie($movieID);

if (empty($showtimes)) {
    header('Location: movies.php?error=no_showtimes');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Showtime - MovieMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .showtime-selection-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .movie-info-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            margin-bottom: 30px;
        }
        
        .showtime-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            padding: 30px;
        }
        
        .showtime-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 3px solid transparent;
        }
        
        .showtime-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            border-color: #ffc107;
        }
        
        .showtime-card.selected {
            border-color: #28a745;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .showtime-date {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .showtime-time {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .showtime-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .cinema-info {
            text-align: right;
        }
        
        .price-info {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 10px;
            margin-top: 10px;
        }
        
        .price-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .price-item:last-child {
            margin-bottom: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            padding-top: 5px;
            font-weight: bold;
        }
        
        .btn-continue {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 25px;
            padding: 15px 40px;
            font-size: 20px;
            font-weight: bold;
            color: white;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .btn-continue:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
        }
        
        .btn-continue:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }
        
        .no-showtimes {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }
        
        .no-showtimes i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        @media (max-width: 768px) {
            .showtime-card {
                padding: 20px;
            }
            
            .showtime-time {
                font-size: 28px;
            }
            
            .showtime-date {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="showtime-selection-container">
        <div class="container">
            <!-- Movie Info Card -->
            <div class="movie-info-card p-4">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <img src="img/movieImg/<?php echo htmlspecialchars($movie['movieImg']); ?>" 
                             alt="<?php echo htmlspecialchars($movie['movieName']); ?>" 
                             class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                    <div class="col-md-9">
                        <h2 class="mb-3"><?php echo htmlspecialchars($movie['movieName']); ?></h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Duration:</strong> <?php echo htmlspecialchars($movie['duration']); ?> minutes</p>
                                <p><strong>Rating:</strong> <?php echo htmlspecialchars($movie['rating']); ?></p>
                                <p><strong>Cinema ID:</strong> <?php echo htmlspecialchars($movie['cinemaID']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Release Date:</strong> <?php echo date('F j, Y', strtotime($movie['releaseDate'])); ?></p>
                                <p><strong>Description:</strong> <?php echo htmlspecialchars(substr($movie['description'], 0, 100)) . '...'; ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Showtime Selection -->
            <div class="showtime-container">
                <h3 class="mb-4 text-center">
                    <i class="fas fa-clock"></i> Select Your Preferred Showtime
                </h3>
                
                <?php if (empty($showtimes)): ?>
                <div class="no-showtimes">
                    <i class="fas fa-calendar-times"></i>
                    <h4>No Showtimes Available</h4>
                    <p>Sorry, there are no showtimes available for this movie at the moment.</p>
                    <a href="movies.php" class="btn btn-primary">Back to Movies</a>
                </div>
                <?php else: ?>
                
                <div class="row" id="showtimeGrid">
                    <?php foreach ($showtimes as $showtime): ?>
                    <div class="col-lg-6 col-xl-4 mb-3">
                        <div class="showtime-card" data-showtime-id="<?php echo $showtime['showtimeID']; ?>">
                            <div class="showtime-date">
                                <i class="fas fa-calendar"></i>
                                <?php echo date('l, F j', strtotime($showtime['showtimeDate'])); ?>
                            </div>
                            <div class="showtime-time">
                                <i class="fas fa-clock"></i>
                                <?php echo date('g:i A', strtotime($showtime['showtimeTime'])); ?>
                            </div>
                            <div class="showtime-details">
                                <div class="cinema-info">
                                    <div><i class="fas fa-building"></i> <?php echo htmlspecialchars($showtime['cinemaName']); ?></div>
                                    <div><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($showtime['location']); ?></div>
                                </div>
                            </div>
                            <div class="price-info">
                                <div class="price-item">
                                    <span>Regular:</span>
                                    <span>$<?php echo number_format($showtime['ticketPriceRegular'], 2); ?></span>
                                </div>
                                <div class="price-item">
                                    <span>Premium:</span>
                                    <span>$<?php echo number_format($showtime['ticketPricePremium'], 2); ?></span>
                                </div>
                                <div class="price-item">
                                    <span>VIP:</span>
                                    <span>$<?php echo number_format($showtime['ticketPriceVIP'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center">
                    <button class="btn btn-continue" id="continueBtn" disabled>
                        <i class="fas fa-arrow-right"></i> Continue to Seat Selection
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let selectedShowtimeID = null;
        
        // Handle showtime selection
        $(document).on('click', '.showtime-card', function() {
            const showtimeID = $(this).data('showtime-id');
            
            // Remove previous selection
            $('.showtime-card').removeClass('selected');
            
            // Add selection to clicked card
            $(this).addClass('selected');
            
            selectedShowtimeID = showtimeID;
            $('#continueBtn').prop('disabled', false);
        });
        
        // Handle continue button
        $('#continueBtn').click(function() {
            if (selectedShowtimeID) {
                const movieID = <?php echo $movieID; ?>;
                window.location.href = `seatSelection.php?movieID=${movieID}&showtimeID=${selectedShowtimeID}`;
            }
        });
        
        // Initialize
        $(document).ready(function() {
            // Auto-select first showtime if only one available
            const showtimeCards = $('.showtime-card');
            if (showtimeCards.length === 1) {
                showtimeCards.first().click();
            }
        });
    </script>
</body>
</html>
