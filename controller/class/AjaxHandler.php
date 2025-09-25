<?php
require_once 'connection.php';
require_once 'SeatReservationSystem.php';

class AjaxHandler {
    private $seatReservationSystem;
    private $response;

    public function __construct() {
        $this->seatReservationSystem = new SeatReservationSystem();
        $this->response = [
            'success' => false,
            'message' => '',
            'data' => null
        ];
    }

    /**
     * Handle AJAX requests
     */
    public function handleRequest($action, $data) {
        try {
            switch ($action) {
                case 'getSeatLayout':
                    $this->handleGetSeatLayout($data);
                    break;
                    
                case 'reserveSeat':
                    $this->handleReserveSeat($data);
                    break;
                    
                case 'getCustomerReservations':
                    $this->handleGetCustomerReservations($data);
                    break;
                    
                case 'cancelReservation':
                    $this->handleCancelReservation($data);
                    break;
                    
                case 'validateSeatSelection':
                    $this->handleValidateSeatSelection($data);
                    break;
                    
                case 'getSeatPrice':
                    $this->handleGetSeatPrice($data);
                    break;
                    
                default:
                    $this->setError('Invalid action');
            }
        } catch (Exception $e) {
            $this->setError('System error: ' . $e->getMessage());
        }

        return $this->response;
    }

    /**
     * Handle get seat layout request
     */
    private function handleGetSeatLayout($data) {
        $showtimeID = intval($data['showtimeID'] ?? 0);
        
        if ($showtimeID <= 0) {
            $this->setError('Invalid showtime ID');
            return;
        }

        $result = $this->seatReservationSystem->getSeatLayoutData($showtimeID);
        
        if ($result['success']) {
            $this->setSuccess('Seat layout loaded successfully', $result);
        } else {
            $this->setError($result['error']);
        }
    }

    /**
     * Handle reserve seat request
     */
    private function handleReserveSeat($data) {
        // Check if user is logged in
        if (!isset($_SESSION['customerID'])) {
            $this->setError('User not logged in');
            return;
        }

        $customerID = intval($_SESSION['customerID']);
        $showtimeID = intval($data['showtimeID'] ?? 0);
        $seatID = intval($data['seatID'] ?? 0);
        $pricePaid = floatval($data['pricePaid'] ?? 0);

        if ($customerID <= 0 || $showtimeID <= 0 || $seatID <= 0 || $pricePaid <= 0) {
            $this->setError('Invalid reservation data');
            return;
        }

        $result = $this->seatReservationSystem->processSeatReservation(
            $customerID, 
            $showtimeID, 
            $seatID, 
            $pricePaid
        );

        if ($result['success']) {
            $this->setSuccess($result['message'], $result);
        } else {
            $this->setError($result['error']);
        }
    }

    /**
     * Handle get customer reservations request
     */
    private function handleGetCustomerReservations($data) {
        if (!isset($_SESSION['customerID'])) {
            $this->setError('User not logged in');
            return;
        }

        $customerID = intval($_SESSION['customerID']);
        
        if ($customerID <= 0) {
            $this->setError('Invalid customer ID');
            return;
        }

        $result = $this->seatReservationSystem->getCustomerReservations($customerID);
        
        if ($result['success']) {
            $this->setSuccess('Reservations loaded successfully', $result);
        } else {
            $this->setError($result['error']);
        }
    }

    /**
     * Handle cancel reservation request
     */
    private function handleCancelReservation($data) {
        if (!isset($_SESSION['customerID'])) {
            $this->setError('User not logged in');
            return;
        }

        $customerID = intval($_SESSION['customerID']);
        $reservationID = intval($data['reservationID'] ?? 0);

        if ($customerID <= 0 || $reservationID <= 0) {
            $this->setError('Invalid reservation data');
            return;
        }

        $result = $this->seatReservationSystem->cancelReservation($reservationID, $customerID);
        
        if ($result['success']) {
            $this->setSuccess($result['message']);
        } else {
            $this->setError($result['error']);
        }
    }

    /**
     * Handle validate seat selection request
     */
    private function handleValidateSeatSelection($data) {
        $selectedSeats = $data['selectedSeats'] ?? [];
        $showtimeID = intval($data['showtimeID'] ?? 0);

        if ($showtimeID <= 0) {
            $this->setError('Invalid showtime ID');
            return;
        }

        $errors = $this->seatReservationSystem->validateSeatSelection($selectedSeats, $showtimeID);
        
        if (empty($errors)) {
            $this->setSuccess('Seat selection is valid');
        } else {
            $this->setError('Validation failed', ['errors' => $errors]);
        }
    }

    /**
     * Handle get seat price request
     */
    private function handleGetSeatPrice($data) {
        $seatType = $data['seatType'] ?? '';
        $showtimeID = intval($data['showtimeID'] ?? 0);

        if (empty($seatType) || $showtimeID <= 0) {
            $this->setError('Invalid seat type or showtime ID');
            return;
        }

        $price = $this->seatReservationSystem->getSeatPrice($seatType, $showtimeID);
        $this->setSuccess('Price retrieved successfully', ['price' => $price]);
    }

    /**
     * Set success response
     */
    private function setSuccess($message, $data = null) {
        $this->response = [
            'success' => true,
            'message' => $message,
            'data' => $data
        ];
    }

    /**
     * Set error response
     */
    private function setError($message, $data = null) {
        $this->response = [
            'success' => false,
            'message' => $message,
            'data' => $data
        ];
    }

    /**
     * Send JSON response
     */
    public function sendResponse() {
        header('Content-Type: application/json');
        echo json_encode($this->response);
        exit;
    }
}
?>
