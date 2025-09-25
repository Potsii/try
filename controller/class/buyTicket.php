<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

class BuyTicket extends Database
{
    public function insertData($movieID, $ticketType, $quantity, $email, $address, $totalPrice)
    {
        // This method is deprecated in the new reservation-based system
        // The new system uses reservations table instead of customer_order
        // For backward compatibility, we'll create a simple order record
        
        $customerID = $_SESSION['customerID'] ?? 0;
        
        if ($customerID <= 0) {
            echo json_encode(['error' => 'User not logged in']);
            return;
        }
        
        // Get a default showtime for this movie
        $showtimeQuery = "SELECT showtimeID FROM showtimes WHERE movieID = ? LIMIT 1";
        $showtimeStmt = $this->conn->prepare($showtimeQuery);
        $showtimeStmt->bind_param('i', $movieID);
        $showtimeStmt->execute();
        $showtimeResult = $showtimeStmt->get_result();
        
        if ($showtimeResult->num_rows > 0) {
            $showtime = $showtimeResult->fetch_assoc();
            $showtimeID = $showtime['showtimeID'];
            
            // Create order record
            $orderQuery = "INSERT INTO customer_order (customerID, showtimeID, totalAmount, deliveryAddress, DeliveryEmailAddress, ordertime) VALUES (?, ?, ?, ?, ?, NOW())";
            $orderStmt = $this->conn->prepare($orderQuery);
            $orderStmt->bind_param('iidss', $customerID, $showtimeID, $totalPrice, $address, $email);
            
            if ($orderStmt->execute()) {
                echo json_encode(['success' => 'Ticket purchased successfully']);
            } else {
                echo json_encode(['error' => 'Failed to create order']);
            }
            $orderStmt->close();
        } else {
            echo json_encode(['error' => 'No showtimes available for this movie']);
        }
        
        $showtimeStmt->close();
    }
    
    // New method for the reservation-based system
    public function createReservation($customerID, $showtimeID, $seatID, $pricePaid)
    {
        // Check if seat is already reserved
        $checkQuery = "SELECT COUNT(*) as count FROM reservations 
                      WHERE showtimeID = ? AND seatID = ? AND status IN ('Confirmed', 'Pending')";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bind_param("ii", $showtimeID, $seatID);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        $checkStmt->close();
        
        if ($row['count'] > 0) {
            return false; // Seat is already reserved
        }
        
        // Create reservation
        $reservationQuery = "INSERT INTO reservations (customerID, showtimeID, seatID, reservationTime, status, pricePaid) 
                            VALUES (?, ?, ?, NOW(), 'Confirmed', ?)";
        $reservationStmt = $this->conn->prepare($reservationQuery);
        $reservationStmt->bind_param("iiid", $customerID, $showtimeID, $seatID, $pricePaid);
        
        if ($reservationStmt->execute()) {
            $reservationID = $this->conn->insert_id;
            $reservationStmt->close();
            return $reservationID;
        } else {
            $reservationStmt->close();
            return false;
        }
    }
}