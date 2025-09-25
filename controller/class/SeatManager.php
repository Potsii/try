<?php

class SeatManager extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getSeatsForCinema($cinemaID)
    {
        $sql = "SELECT * FROM seats WHERE cinemaID = ? ORDER BY seatRow, seatNumber";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $cinemaID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $seats = [];
        while ($row = $result->fetch_assoc()) {
            $seats[] = $row;
        }
        
        $stmt->close();
        return $seats;
    }

    public function getSeatById($seatID)
    {
        $sql = "SELECT * FROM seats WHERE seatID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $seatID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $seat = $result->fetch_assoc();
        $stmt->close();
        return $seat;
    }

    public function addSeat($cinemaID, $seatRow, $seatNumber, $seatType)
    {
        $sql = "INSERT INTO seats (cinemaID, seatRow, seatNumber, seatType) VALUES (?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $cinemaID, $seatRow, $seatNumber, $seatType);
        
        if ($stmt->execute()) {
            $seatID = $this->conn->insert_id;
            $stmt->close();
            return $seatID;
        } else {
            $stmt->close();
            return false;
        }
    }

    public function updateSeat($seatID, $cinemaID, $seatRow, $seatNumber, $seatType)
    {
        $sql = "UPDATE seats SET cinemaID = ?, seatRow = ?, seatNumber = ?, seatType = ? WHERE seatID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issi", $cinemaID, $seatRow, $seatNumber, $seatType, $seatID);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function deleteSeat($seatID)
    {
        // First check if this seat has any reservations
        $checkSql = "SELECT COUNT(*) as count FROM reservations WHERE seatID = ?";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->bind_param("i", $seatID);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        $checkStmt->close();
        
        if ($row['count'] > 0) {
            return false; // Cannot delete seat with existing reservations
        }
        
        $sql = "DELETE FROM seats WHERE seatID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $seatID);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getAvailableSeatsForShowtime($showtimeID)
    {
        $sql = "SELECT s.*, c.cinemaName 
                FROM seats s 
                JOIN cinema c ON s.cinemaID = c.cinemaID 
                JOIN showtimes st ON c.cinemaID = st.cinemaID 
                WHERE st.showtimeID = ? 
                AND s.seatID NOT IN (
                    SELECT seatID FROM reservations 
                    WHERE showtimeID = ? AND status = 'Confirmed'
                )
                ORDER BY s.seatRow, s.seatNumber";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $showtimeID, $showtimeID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $seats = [];
        while ($row = $result->fetch_assoc()) {
            $seats[] = $row;
        }
        
        $stmt->close();
        return $seats;
    }

    public function getReservedSeatsForShowtime($showtimeID)
    {
        $sql = "SELECT s.*, r.reservationID, r.status, r.reservationTime 
                FROM seats s 
                JOIN reservations r ON s.seatID = r.seatID 
                WHERE r.showtimeID = ? AND r.status = 'Confirmed'
                ORDER BY s.seatRow, s.seatNumber";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $showtimeID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $seats = [];
        while ($row = $result->fetch_assoc()) {
            $seats[] = $row;
        }
        
        $stmt->close();
        return $seats;
    }

    public function generateSeatsForCinema($cinemaID, $rows, $seatsPerRow, $layoutConfig = null)
    {
        // Delete existing seats for this cinema
        $deleteSql = "DELETE FROM seats WHERE cinemaID = ?";
        $deleteStmt = $this->conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $cinemaID);
        $deleteStmt->execute();
        $deleteStmt->close();
        
        // Generate new seats
        $seatTypes = ['Regular', 'Premium', 'VIP'];
        $generatedSeats = [];
        
        for ($row = 1; $row <= $rows; $row++) {
            for ($seat = 1; $seat <= $seatsPerRow; $seat++) {
                // Determine seat type based on row position
                if ($row <= 3) {
                    $seatType = 'VIP';
                } elseif ($row <= 6) {
                    $seatType = 'Premium';
                } else {
                    $seatType = 'Regular';
                }
                
                $seatRow = chr(64 + $row); // Convert to letter (A, B, C, etc.)
                $seatNumber = $seat;
                
                $seatID = $this->addSeat($cinemaID, $seatRow, $seatNumber, $seatType);
                if ($seatID) {
                    $generatedSeats[] = [
                        'seatID' => $seatID,
                        'seatRow' => $seatRow,
                        'seatNumber' => $seatNumber,
                        'seatType' => $seatType
                    ];
                }
            }
        }
        
        return $generatedSeats;
    }

    public function getSeatLayoutForCinema($cinemaID)
    {
        $sql = "SELECT * FROM seats WHERE cinemaID = ? ORDER BY seatRow, seatNumber";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $cinemaID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $layout = [];
        while ($row = $result->fetch_assoc()) {
            $layout[] = $row;
        }
        
        $stmt->close();
        return $layout;
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}
