<?php
require_once 'connection.php';
require_once 'ShowtimeManager.php';
require_once 'SeatManager.php';
require_once 'ReservationManager.php';

class SeatReservationSystem extends Database {
    protected $conn;
    private $showtimeManager;
    private $seatManager;
    private $reservationManager;

    public function __construct() {
        parent::__construct();
        $this->conn = $this->getConnection();
        $this->showtimeManager = new ShowtimeManager();
        $this->seatManager = new SeatManager();
        $this->reservationManager = new ReservationManager();
    }

    /**
     * Get complete seat layout data for a showtime
     */
    public function getSeatLayoutData($showtimeID) {
        try {
            $showtime = $this->showtimeManager->getShowtimeById($showtimeID);
            $availableSeats = $this->seatManager->getAvailableSeatsForShowtime($showtimeID);
            $reservedSeats = $this->seatManager->getReservedSeatsForShowtime($showtimeID);
            $allSeats = [];
            if ($showtime && isset($showtime['cinemaID'])) {
                $allSeats = $this->seatManager->getSeatLayoutForCinema((int)$showtime['cinemaID']);
            }

            return [
                'success' => true,
                'data' => [
                    'allSeats' => $allSeats,
                    'availableSeats' => $availableSeats,
                    'reservedSeats' => $reservedSeats,
                    'showtime' => $showtime
                ]
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Process seat reservation
     */
    public function processSeatReservation($customerID, $showtimeID, $seatID, $pricePaid) {
        try {
            // Check if seat is still available
            if ($this->isSeatReserved($showtimeID, $seatID)) {
                return [
                    'success' => false,
                    'error' => 'Seat is already reserved'
                ];
            }

            // Create reservation
            $reservationID = $this->reservationManager->createReservation(
                $customerID, 
                $showtimeID, 
                $seatID, 
                $pricePaid
            );

            if ($reservationID) {
                return [
                    'success' => true,
                    'reservationID' => $reservationID,
                    'message' => 'Seat reserved successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'error' => 'Failed to create reservation'
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check if a seat is reserved
     */
    private function isSeatReserved($showtimeID, $seatID) {
        $reservedSeats = $this->seatManager->getReservedSeatsForShowtime($showtimeID);
        return in_array($seatID, array_column($reservedSeats, 'seatID'));
    }

    /**
     * Get seat price based on type and showtime
     */
    public function getSeatPrice($seatType, $showtimeID) {
        $showtime = $this->showtimeManager->getShowtimeById($showtimeID);
        
        if (!$showtime) {
            return 0;
        }

        switch($seatType) {
            case 'VIP':
                return floatval($showtime['ticketPriceVIP']);
            case 'Premium':
                return floatval($showtime['ticketPricePremium']);
            case 'Regular':
                return floatval($showtime['ticketPriceRegular']);
            default:
                return 0;
        }
    }

    /**
     * Get customer reservations
     */
    public function getCustomerReservations($customerID) {
        try {
            $reservations = $this->reservationManager->getReservationsByCustomer($customerID);
            return [
                'success' => true,
                'reservations' => $reservations
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Cancel reservation
     */
    public function cancelReservation($reservationID, $customerID) {
        try {
            $result = $this->reservationManager->cancelReservation($reservationID, $customerID);
            return [
                'success' => $result,
                'message' => $result ? 'Reservation cancelled successfully' : 'Failed to cancel reservation'
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate seat layout HTML
     */
    public function generateSeatLayoutHTML($availableSeats, $reservedSeats, $showtime) {
        $groupedSeats = $this->groupSeatsByRow($availableSeats);
        $reservedSeatIDs = array_column($reservedSeats, 'seatID');
        
        $html = '';
        
        foreach (array_keys($groupedSeats) as $row) {
            $seats = $groupedSeats[$row];
            $html .= '<div class="seat-row">';
            $html .= '<span class="row-label">' . htmlspecialchars($row) . '</span>';
            
            foreach ($seats as $seat) {
                $isReserved = in_array($seat['seatID'], $reservedSeatIDs);
                $seatClass = $isReserved ? 'reserved' : 'available';
                $seatTypeClass = strtolower($seat['seatType']);
                $seatPrice = $this->getSeatPrice($seat['seatType'], $showtime['showtimeID']);
                
                $html .= '<div class="seat ' . $seatClass . ' ' . $seatTypeClass . '" ';
                $html .= 'data-seat-id="' . $seat['seatID'] . '" ';
                $html .= 'data-seat-row="' . htmlspecialchars($seat['seatRow']) . '" ';
                $html .= 'data-seat-number="' . $seat['seatNumber'] . '" ';
                $html .= 'data-seat-type="' . htmlspecialchars($seat['seatType']) . '" ';
                $html .= 'data-price="' . $seatPrice . '" ';
                
                if ($isReserved) {
                    $html .= 'title="Reserved" style="cursor: not-allowed;">';
                } else {
                    $html .= 'title="Click to select - ₱' . number_format($seatPrice, 2) . '">';
                }
                
                $html .= $seat['seatNumber'] . '</div>';
            }
            
            $html .= '</div>';
        }
        
        return $html;
    }

    /**
     * Group seats by row
     */
    private function groupSeatsByRow($seats) {
        $grouped = [];
        foreach ($seats as $seat) {
            if (!isset($grouped[$seat['seatRow']])) {
                $grouped[$seat['seatRow']] = [];
            }
            $grouped[$seat['seatRow']][] = $seat;
        }
        return $grouped;
    }

    /**
     * Validate seat selection
     */
    public function validateSeatSelection($selectedSeats, $showtimeID) {
        $errors = [];
        
        if (empty($selectedSeats)) {
            $errors[] = 'Please select at least one seat';
            return $errors;
        }

        // Check if seats are still available
        $reservedSeats = $this->seatManager->getReservedSeatsForShowtime($showtimeID);
        $reservedSeatIDs = array_column($reservedSeats, 'seatID');
        
        foreach ($selectedSeats as $seat) {
            if (in_array($seat['seatID'], $reservedSeatIDs)) {
                $errors[] = 'Seat ' . $seat['seatRow'] . $seat['seatNumber'] . ' is no longer available';
            }
        }

        return $errors;
    }

    public function __destruct() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>
