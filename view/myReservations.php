<?php
require dirname(__FILE__) . '/components/header.php'; 
require_once '../controller/class/connection.php';
require_once '../controller/class/ReservationManager.php';

// Check if user is logged in
if (!isset($_SESSION['customerID'])) {
    header('Location: index.php?error=login_required');
    exit();
}

$customerID = $_SESSION['customerID'];

// Get user's reservations
$reservationManager = new ReservationManager();
$reservations = $reservationManager->getReservationsByCustomer($customerID);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations - TrueScreen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .reservations-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        
        .reservations-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            padding: 30px;
        }
        
        .reservation-item {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border-left: 5px solid #007bff;
            transition: all 0.3s ease;
        }
        
        .reservation-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .reservation-item.confirmed {
            border-left-color: #28a745;
        }
        
        .reservation-item.pending {
            border-left-color: #ffc107;
        }
        
        .reservation-item.cancelled {
            border-left-color: #dc3545;
            opacity: 0.7;
        }
        
        .movie-poster {
            width: 80px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .seat-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin: 2px;
        }
        
        .seat-badge.regular {
            background: linear-gradient(45deg, #17a2b8, #20c997);
            color: white;
        }
        
        .seat-badge.premium {
            background: linear-gradient(45deg, #6f42c1, #9c27b0);
            color: white;
        }
        
        .seat-badge.vip {
            background: linear-gradient(45deg, #ffc107, #ff8c00);
            color: white;
        }
        
        .status-badge {
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .status-badge.confirmed {
            background: #d4edda;
            color: #155724;
        }
        
        .status-badge.pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-badge.cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .price-highlight {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
        }
        
        .btn-cancel {
            background: linear-gradient(45deg, #dc3545, #c82333);
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            color: white;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-cancel:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }
        
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: #dee2e6;
        }
        
        .stats-cards {
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        @media (max-width: 768px) {
            .reservation-item {
                padding: 20px;
            }
            
            .movie-poster {
                width: 60px;
                height: 90px;
            }
            
            .price-highlight {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="reservations-container">
        <div class="container">
            <div class="reservations-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-outline-secondary me-2" onclick="window.history.back()">
                            <i class="fas fa-arrow-left"></i> Back
                        </button>
                        <h2 class="mb-0"><i class="fas fa-ticket-alt"></i> My Reservations</h2>
                    </div>
                    <a href="movies.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Book New Movie
                    </a>
                </div>

                <?php if (empty($reservations)): ?>
                <div class="empty-state">
                    <i class="fas fa-ticket-alt"></i>
                    <h4>No Reservations Yet</h4>
                    <p>You haven't made any reservations yet. Start by booking a movie!</p>
                    <a href="movies.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-film"></i> Browse Movies
                    </a>
                </div>
                <?php else: ?>
                
                <div class="d-flex justify-content-end mb-3">
                    <button id="checkoutBtn" class="btn btn-success">
                        <i class="fas fa-credit-card"></i> Checkout All
                    </button>
                </div>
                
                <!-- Statistics Cards -->
                <div class="row stats-cards">
                    <?php
                    $totalReservations = count($reservations);
                    $confirmedReservations = count(array_filter($reservations, function($r) { return $r['status'] === 'Confirmed'; }));
                    $totalSpent = array_sum(array_column(array_filter($reservations, function($r) { return $r['status'] === 'Confirmed'; }), 'pricePaid'));
                    ?>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $totalReservations; ?></div>
                            <div class="stat-label">Total Reservations</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $confirmedReservations; ?></div>
                            <div class="stat-label">Confirmed</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <div class="stat-number">₱<?php echo number_format($totalSpent, 2); ?></div>
                            <div class="stat-label">Total Spent</div>
                        </div>
                    </div>
                </div>

                <!-- Reservations List -->
                <div id="reservationsList">
                    <?php foreach ($reservations as $reservation): ?>
                    <div class="reservation-item <?php echo strtolower($reservation['status']); ?>">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center">
                                <?php 
                                $posterFile = (isset($reservation['movieImg']) && $reservation['movieImg'] !== '')
                                    ? htmlspecialchars($reservation['movieImg'])
                                    : htmlspecialchars($reservation['movieName']) . '.jpg';
                                ?>
                                <img src="img/movieImg/<?php echo $posterFile; ?>" 
                                     alt="<?php echo htmlspecialchars($reservation['movieName']); ?>" 
                                     class="movie-poster"
                                     onerror="this.onerror=null; this.src='https://via.placeholder.com/80x120?text=No+Image';">
                            </div>
                            <div class="col-md-4">
                                <h5 class="mb-2"><?php echo htmlspecialchars($reservation['movieName']); ?></h5>
                                <p class="mb-1">
                                    <i class="fas fa-building"></i> 
                                    <?php echo htmlspecialchars($reservation['cinemaName']); ?>
                                </p>
                                <p class="mb-1">
                                    <i class="fas fa-map-marker-alt"></i> 
                                    <?php echo htmlspecialchars($reservation['location']); ?>
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-calendar"></i> 
                                    <?php echo date('F j, Y', strtotime($reservation['showtimeDate'])); ?>
                                </p>
                                <p class="mb-0">
                                    <i class="fas fa-clock"></i> 
                                    <?php echo date('g:i A', strtotime($reservation['showtimeTime'])); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-2">
                                    <strong>Seat:</strong> 
                                    <span class="seat-badge <?php echo strtolower($reservation['seatType']); ?>">
                                        <?php echo $reservation['seatRow'] . $reservation['seatNumber']; ?>
                                        (<?php echo $reservation['seatType']; ?>)
                                    </span>
                                </div>
                                <div class="mb-2">
                                    <strong>Status:</strong> 
                                    <span class="status-badge <?php echo strtolower($reservation['status']); ?>">
                                        <?php echo $reservation['status']; ?>
                                    </span>
                                </div>
                                <div class="mb-0">
                                    <strong>Reserved:</strong> 
                                    <?php echo date('M j, Y g:i A', strtotime($reservation['reservationTime'])); ?>
                                </div>
                            </div>
                            <div class="col-md-2 text-center">
                                <div class="price-highlight mb-2">
                                    ₱<?php echo number_format($reservation['pricePaid'], 2); ?>
                                </div>
                                <?php if ($reservation['status'] === 'Pending'): ?>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button class="btn btn-success btn-sm" 
                                            onclick="checkoutSingle(<?php echo $reservation['reservationID']; ?>, <?php echo $reservation['showtimeID']; ?>)">
                                        <i class="fas fa-credit-card"></i> Checkout
                                    </button>
                                    <button class="btn btn-cancel btn-sm" 
                                            onclick="cancelReservation(<?php echo $reservation['reservationID']; ?>)">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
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
        $('#checkoutBtn').on('click', function() {
            $.ajax({
                url: '../controller/main.php',
                method: 'POST',
                data: { action: 'checkoutMyReservations' },
                success: function(response) {
                    try { response = (typeof response === 'string') ? JSON.parse(response) : response; } catch (e) {}
                    if (response && response.success) {
                        Swal.fire('Success', 'Order created successfully!', 'success').then(() => {
                            window.location.reload();
                        });
                    } else {
                        Swal.fire('Info', (response && response.error) || 'Nothing to checkout', 'info');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Checkout failed. Please try again.', 'error');
                }
            });
        });
        function cancelReservation(reservationID) {
            Swal.fire({
                title: 'Cancel Reservation',
                text: 'Are you sure you want to cancel this reservation?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Cancel It!',
                cancelButtonText: 'Keep It'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '../controller/main.php',
                        method: 'POST',
                        data: {
                            action: 'cancelReservation',
                            reservationID: reservationID
                        },
                        success: function(response) {
                            try { response = (typeof response === 'string') ? JSON.parse(response) : response; } catch (e) {}
                            if (response && response.success) {
                                Swal.fire({
                                    title: 'Cancelled!',
                                    text: 'Your reservation has been cancelled successfully.',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', (response && response.error) || 'Failed to cancel reservation', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'An error occurred while cancelling the reservation', 'error');
                        }
                    });
                }
            });
        }

        function checkoutSingle(reservationID, showtimeID) {
            $.ajax({
                url: '../controller/main.php',
                method: 'POST',
                data: { action: 'checkoutMyReservations' },
                success: function(response) {
                    try { response = (typeof response === 'string') ? JSON.parse(response) : response; } catch (e) {}
                    if (response && response.success) {
                        Swal.fire('Success', 'Order created successfully!', 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Info', (response && response.error) || 'Failed to create order', 'info');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Checkout failed. Please try again.', 'error');
                }
            });
        }
        
        // Initialize
        $(document).ready(function() {
            // Add some animation to reservation items
            $('.reservation-item').each(function(index) {
                $(this).css('animation-delay', (index * 0.1) + 's');
            });
        });
    </script>
</body>
</html>
