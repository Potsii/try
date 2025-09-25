<?php

class ReservationManager extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function createReservation($customerID, $showtimeID, $seatID, $pricePaid)
    {
        // Check if seat is already RESERVED (Confirmed) for this showtime
        $checkSql = "SELECT COUNT(*) as count FROM reservations 
                     WHERE showtimeID = ? AND seatID = ? AND status = 'Confirmed'";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->bind_param("ii", $showtimeID, $seatID);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        $checkStmt->close();
        
        if ($row['count'] > 0) {
            return false; // Seat is already reserved
        }
        
        // Create reservation as Pending; will be Confirmed on checkout
        $sql = "INSERT INTO reservations (customerID, showtimeID, seatID, reservationTime, status, pricePaid) 
                VALUES (?, ?, ?, NOW(), 'Pending', ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiid", $customerID, $showtimeID, $seatID, $pricePaid);
        
        if ($stmt->execute()) {
            $reservationID = $this->conn->insert_id;
            $stmt->close();
            return $reservationID;
        } else {
            $stmt->close();
            return false;
        }
    }

    public function getReservationById($reservationID)
    {
        $sql = "SELECT r.*, s.seatRow, s.seatNumber, s.seatType, 
                       st.showtimeDate, st.showtimeTime, st.ticketPriceRegular, st.ticketPricePremium, st.ticketPriceVIP,
                       m.movieName, c.cinemaName, c.location,
                       cu.firstName, cu.lastName, cu.email
                FROM reservations r 
                JOIN seats s ON r.seatID = s.seatID 
                JOIN showtimes st ON r.showtimeID = st.showtimeID 
                JOIN movie m ON st.movieID = m.movieID 
                JOIN cinema c ON st.cinemaID = c.cinemaID 
                JOIN customer cu ON r.customerID = cu.customerID 
                WHERE r.reservationID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $reservationID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $reservation = $result->fetch_assoc();
        $stmt->close();
        return $reservation;
    }

    public function getReservationsByCustomer($customerID)
    {
        $sql = "SELECT r.*, s.seatRow, s.seatNumber, s.seatType, 
                       st.showtimeDate, st.showtimeTime,
                       m.movieName, m.movieImg, c.cinemaName, c.location
                FROM reservations r 
                JOIN seats s ON r.seatID = s.seatID 
                JOIN showtimes st ON r.showtimeID = st.showtimeID 
                JOIN movie m ON st.movieID = m.movieID 
                JOIN cinema c ON st.cinemaID = c.cinemaID 
                WHERE r.customerID = ? 
                ORDER BY r.reservationTime DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customerID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $reservations = [];
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
        
        $stmt->close();
        return $reservations;
    }

    public function getCustomerReservedSeatIDsByShowtime($customerID, $showtimeID)
    {
        $sql = "SELECT seatID FROM reservations 
                WHERE customerID = ? AND showtimeID = ? AND status IN ('Confirmed','Pending')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $customerID, $showtimeID);
        $stmt->execute();
        $result = $stmt->get_result();
        $seatIDs = [];
        while ($row = $result->fetch_assoc()) {
            $seatIDs[] = (int)$row['seatID'];
        }
        $stmt->close();
        return $seatIDs;
    }

    public function getReservationsByShowtime($showtimeID)
    {
        $sql = "SELECT r.*, s.seatRow, s.seatNumber, s.seatType, 
                       cu.firstName, cu.lastName, cu.email
                FROM reservations r 
                JOIN seats s ON r.seatID = s.seatID 
                JOIN customer cu ON r.customerID = cu.customerID 
                WHERE r.showtimeID = ? 
                ORDER BY s.seatRow, s.seatNumber";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $showtimeID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $reservations = [];
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
        
        $stmt->close();
        return $reservations;
    }

    public function updateReservationStatus($reservationID, $status)
    {
        $sql = "UPDATE reservations SET status = ? WHERE reservationID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $reservationID);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function cancelReservation($reservationID, $customerID)
    {
        // Check if reservation belongs to customer
        $checkSql = "SELECT COUNT(*) as count FROM reservations WHERE reservationID = ? AND customerID = ?";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->bind_param("ii", $reservationID, $customerID);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        $checkStmt->close();
        
        if ($row['count'] == 0) {
            return false; // Reservation doesn't belong to customer
        }
        
        // Update status to cancelled
        $sql = "UPDATE reservations SET status = 'Cancelled' WHERE reservationID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $reservationID);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function deleteReservation($reservationID)
    {
        $sql = "DELETE FROM reservations WHERE reservationID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $reservationID);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getAllReservations()
    {
        $sql = "SELECT r.*, s.seatRow, s.seatNumber, s.seatType, 
                       st.showtimeDate, st.showtimeTime,
                       m.movieName, c.cinemaName, c.location,
                       cu.firstName, cu.lastName, cu.email
                FROM reservations r 
                JOIN seats s ON r.seatID = s.seatID 
                JOIN showtimes st ON r.showtimeID = st.showtimeID 
                JOIN movie m ON st.movieID = m.movieID 
                JOIN cinema c ON st.cinemaID = c.cinemaID 
                JOIN customer cu ON r.customerID = cu.customerID 
                ORDER BY r.reservationTime DESC";
        
        $result = $this->conn->query($sql);
        
        $reservations = [];
        while ($row = $result->fetch_assoc()) {
            $reservations[] = $row;
        }
        
        return $reservations;
    }

    /**
     * Get user's confirmed reservations without an order, grouped by showtime
     * @return array [ showtimeID => [reservationID, ...], ... ]
     */
    public function getUnorderedReservationsByCustomer(int $customerID): array
    {
        $sql = "SELECT reservationID, showtimeID
                FROM reservations
                WHERE customerID = ? AND status = 'Pending' AND (orderID IS NULL OR orderID = 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customerID);
        $stmt->execute();
        $result = $stmt->get_result();
        $grouped = [];
        while ($row = $result->fetch_assoc()) {
            $sid = (int)$row['showtimeID'];
            if (!isset($grouped[$sid])) $grouped[$sid] = [];
            $grouped[$sid][] = (int)$row['reservationID'];
        }
        $stmt->close();
        return $grouped;
    }

    public function getReservationStats()
    {
        $sql = "SELECT 
                    COUNT(*) as totalReservations,
                    COUNT(CASE WHEN status = 'Confirmed' THEN 1 END) as confirmedReservations,
                    COUNT(CASE WHEN status = 'Pending' THEN 1 END) as pendingReservations,
                    COUNT(CASE WHEN status = 'Cancelled' THEN 1 END) as cancelledReservations,
                    SUM(CASE WHEN status = 'Confirmed' THEN pricePaid ELSE 0 END) as totalRevenue
                FROM reservations";
        
        $result = $this->conn->query($sql);
        $stats = $result->fetch_assoc();
        
        return $stats;
    }

    public function createOrderFromReservations($customerID, $showtimeID, $reservationIDs)
    {
        // Start transaction
        $this->conn->begin_transaction();
        
        try {
            // Calculate total amount
            $totalAmount = 0;
            foreach ($reservationIDs as $reservationID) {
                // Lock the reservation row for update
                $resSql = "SELECT r.*, s.seatID FROM reservations r JOIN seats s ON r.seatID = s.seatID WHERE r.reservationID = ? FOR UPDATE";
                $resStmt = $this->conn->prepare($resSql);
                $resStmt->bind_param("i", $reservationID);
                $resStmt->execute();
                $resResult = $resStmt->get_result();
                $reservation = $resResult->fetch_assoc();
                $resStmt->close();

                if (!$reservation || (int)$reservation['customerID'] !== $customerID) {
                    throw new Exception('Invalid reservation');
                }

                // Ensure seat not already confirmed by another order
                $conflictSql = "SELECT 1 FROM reservations WHERE showtimeID = ? AND seatID = ? AND status = 'Confirmed'";
                $confStmt = $this->conn->prepare($conflictSql);
                $confStmt->bind_param("ii", $showtimeID, $reservation['seatID']);
                $confStmt->execute();
                $conflict = $confStmt->get_result()->fetch_assoc();
                $confStmt->close();
                if ($conflict) {
                    throw new Exception('Seat already confirmed by another user');
                }

                $totalAmount += (float)$reservation['pricePaid'];
            }
            
            // Create order
            $orderSql = "INSERT INTO customer_order (customerID, showtimeID, totalAmount, ordertime) VALUES (?, ?, ?, NOW())";
            $orderStmt = $this->conn->prepare($orderSql);
            $orderStmt->bind_param("iid", $customerID, $showtimeID, $totalAmount);
            $orderStmt->execute();
            $orderID = $this->conn->insert_id;
            $orderStmt->close();
            
            // Update reservations with orderID and set status Confirmed
            $updateSql = "UPDATE reservations SET orderID = ?, status = 'Confirmed' WHERE reservationID = ?";
            $updateStmt = $this->conn->prepare($updateSql);
            
            foreach ($reservationIDs as $reservationID) {
                $updateStmt->bind_param("ii", $orderID, $reservationID);
                $updateStmt->execute();
            }
            $updateStmt->close();
            
            // Commit transaction
            $this->conn->commit();
            return $orderID;
            
        } catch (Exception $e) {
            // Rollback transaction
            $this->conn->rollback();
            return false;
        }
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}
