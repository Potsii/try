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
$showtimeID = isset($_GET['showtimeID']) ? (int)$_GET['showtimeID'] : 0;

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

// If no showtime selected, redirect to showtime selection
if ($showtimeID <= 0 && !empty($showtimes)) {
    header('Location: showtimeSelection.php?movieID=' . $movieID);
    exit();
}

// Get showtime details
$showtime = null;
if ($showtimeID > 0) {
    $showtime = $showtimeManager->getShowtimeById($showtimeID);
}

// Seat layout will be loaded via AJAX in JavaScript
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seat Selection - MovieMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .seat-selection-container {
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
        
        .seat-layout-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            padding: 30px;
        }
        
        .screen {
            background: linear-gradient(45deg, #2c3e50, #34495e);
            color: white;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 40px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
        }
        
        .screen::before {
            content: '';
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 20px;
            background: linear-gradient(45deg, #e74c3c, #c0392b);
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }
        
        .seat-row {
            display: flex;
            justify-content: center;
            margin-bottom: 10px;
            gap: 5px;
        }
        
        .seat {
            width: 40px;
            height: 40px;
            border: 2px solid #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
            transition: all 0.3s ease;
            position: relative;
            background: #f8f9fa;
            color: #000000;
        }
        
        .seat:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .seat.available {
            border-color: #28a745;
            background: #d4edda;
            color: #000000;
        }
        
        .seat.selected {
            border-color: #007bff;
            background: #007bff;
            color: white;
            transform: scale(1.1);
        }
        
        .seat.reserved {
            border-color: #dc3545;
            background: linear-gradient(45deg, #dc3545, #c82333);
            color: white;
            cursor: not-allowed;
            opacity: 0.7;
            position: relative;
        }
        
        /* Highlight seats reserved by the current user */
        .seat.reserved.mine {
            opacity: 1;
            box-shadow: 0 0 0 3px rgba(255,255,255,0.6) inset;
            background: linear-gradient(45deg, #b21f2d, #e74c3c);
        }
        
        .seat.reserved::after {
            content: '✗';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 16px;
            font-weight: bold;
            color: white;
        }
        
        .seat.vip {
            border-color: #ffc107;
            background: linear-gradient(45deg, #ffc107, #ff8c00);
            color: white;
        }
        
        .seat.premium {
            border-color: #6f42c1;
            background: linear-gradient(45deg, #6f42c1, #9c27b0);
            color: white;
        }
        
        .seat.regular {
            border-color: #17a2b8;
            background: linear-gradient(45deg, #17a2b8, #20c997);
            color: white;
        }
        
        .seat-legend {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
            flex-wrap: wrap;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #000000;
        }
        
                 .legend-seat {
             width: 25px;
             height: 25px;
             border-radius: 5px;
             border: 2px solid #ddd;
         }
         
         .legend-seat.available {
             background: #d4edda;
             border-color: #28a745;
         }
         
         .legend-seat.selected {
             background: #007bff;
             border-color: #007bff;
         }
         
         .legend-seat.reserved {
             background: linear-gradient(45deg, #dc3545, #c82333);
             border-color: #dc3545;
             opacity: 0.7;
         }
         
         .legend-seat.vip {
             background: linear-gradient(45deg, #ffc107, #ff8c00);
             border-color: #ffc107;
         }
         
         .legend-seat.premium {
             background: linear-gradient(45deg, #6f42c1, #9c27b0);
             border-color: #6f42c1;
         }
         
         .legend-seat.regular {
             background: linear-gradient(45deg, #17a2b8, #20c997);
             border-color: #17a2b8;
         }
        
        .reservation-summary {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            padding: 25px;
            position: sticky;
            top: 20px;
        }
        
        .selected-seats-list {
            max-height: 200px;
            overflow-y: auto;
        }
        
        .selected-seat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .remove-seat {
            color: #dc3545;
            cursor: pointer;
            font-size: 18px;
        }
        
        .remove-seat:hover {
            color: #c82333;
        }
        
        .price-breakdown {
            border-top: 2px solid #eee;
            margin-top: 15px;
            padding-top: 15px;
        }
        
        .total-price {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
        }
        
        .btn-reserve {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-reserve:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
        }
        
        .btn-reserve:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
        }
        
        .row-label {
            font-weight: bold;
            color: #495057;
            margin-right: 10px;
            min-width: 30px;
        }
        
        .aisle {
            width: 20px;
            height: 40px;
        }
        
        @media (max-width: 768px) {
            .seat {
                width: 35px;
                height: 35px;
                font-size: 10px;
            }
            
            .seat-row {
                gap: 3px;
            }
            
            .reservation-summary {
                position: static;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="seat-selection-container">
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
                                <?php if ($showtime): ?>
                                <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($showtime['showtimeDate'])); ?></p>
                                <p><strong>Time:</strong> <?php echo date('g:i A', strtotime($showtime['showtimeTime'])); ?></p>
                                <p><strong>Cinema:</strong> <?php echo htmlspecialchars($showtime['cinemaName']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Seat Layout -->
                <div class="col-lg-8">
                    <div class="seat-layout-container">
                        <div class="screen">
                            <h4><i class="fas fa-film"></i> SCREEN</h4>
                        </div>

                        <!-- Seat Legend -->
                        <div class="seat-legend">
                            <div class="legend-item">
                                <div class="legend-seat available"></div>
                                <span>Available</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-seat selected"></div>
                                <span>Selected</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-seat reserved"></div>
                                <span>Reserved</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-seat vip"></div>
                                <span>VIP</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-seat premium"></div>
                                <span>Premium</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-seat regular"></div>
                                <span>Regular</span>
                            </div>
                        </div>

                                                 <!-- Seat Layout -->
                         <div id="seatLayout">
                             <!-- Seats will be loaded here via JavaScript -->
                         </div>
                         
                         <!-- Book Now Button -->
                         <div class="text-center mt-4">
                             <button class="btn btn-primary btn-lg" id="bookNowBtn" style="display: none;">
                                 <i class="fas fa-ticket-alt"></i> Book Now
                             </button>
                         </div>
                    </div>
                </div>

                <!-- Reservation Summary -->
                <div class="col-lg-4">
                    <div class="reservation-summary">
                        <h4 class="mb-4"><i class="fas fa-ticket-alt"></i> Reservation Summary</h4>
                        
                        <div class="selected-seats-list mb-3">
                            <h6>Selected Seats:</h6>
                            <div id="selectedSeatsList">
                                <p class="text-muted">No seats selected</p>
                            </div>
                        </div>

                        <div class="price-breakdown">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Regular Seats:</span>
                                <span id="regularCount">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Premium Seats:</span>
                                <span id="premiumCount">0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>VIP Seats:</span>
                                <span id="vipCount">0</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="total-price">Total:</span>
                                <span class="total-price" id="totalPrice">₱0.00</span>
                            </div>
                            
                            <button class="btn btn-reserve w-100" id="reserveBtn" disabled>
                                <i class="fas fa-check"></i> Confirm Reservation
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../includes/seatSelection.inc.js"></script>
    <script>
        // Initialize when document is ready
        $(document).ready(function() {
            window.seatReservationUI = new SeatReservationUI();
        });
    </script>
</body>
</html>
