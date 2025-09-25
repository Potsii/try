<?php

class ShowtimeManager extends Database
{
    public function __construct()
    {
        parent::__construct();
    }

    public function getShowtimesForMovie($movieID)
    {
        $sql = "SELECT s.*, c.cinemaName, c.location, m.movieName 
                FROM showtimes s 
                JOIN cinema c ON s.cinemaID = c.cinemaID 
                JOIN movie m ON s.movieID = m.movieID 
                WHERE s.movieID = ? AND s.status = 'Active' 
                ORDER BY s.showtimeDate, s.showtimeTime";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $movieID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $showtimes = [];
        while ($row = $result->fetch_assoc()) {
            $showtimes[] = $row;
        }
        
        $stmt->close();
        return $showtimes;
    }

    public function getShowtimeById($showtimeID)
    {
        $sql = "SELECT s.*, c.cinemaName, c.location, m.movieName, m.duration, m.rating 
                FROM showtimes s 
                JOIN cinema c ON s.cinemaID = c.cinemaID 
                JOIN movie m ON s.movieID = m.movieID 
                WHERE s.showtimeID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $showtimeID);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $showtime = $result->fetch_assoc();
        $stmt->close();
        return $showtime;
    }

    public function addShowtime($movieID, $cinemaID, $showtimeDate, $showtimeTime, $regularPrice, $premiumPrice, $vipPrice)
    {
        $sql = "INSERT INTO showtimes (movieID, cinemaID, showtimeDate, showtimeTime, ticketPriceRegular, ticketPricePremium, ticketPriceVIP) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissddd", $movieID, $cinemaID, $showtimeDate, $showtimeTime, $regularPrice, $premiumPrice, $vipPrice);
        
        if ($stmt->execute()) {
            $showtimeID = $this->conn->insert_id;
            $stmt->close();
            return $showtimeID;
        } else {
            $stmt->close();
            return false;
        }
    }

    public function updateShowtime($showtimeID, $movieID, $cinemaID, $showtimeDate, $showtimeTime, $regularPrice, $premiumPrice, $vipPrice, $status)
    {
        $sql = "UPDATE showtimes 
                SET movieID = ?, cinemaID = ?, showtimeDate = ?, showtimeTime = ?, 
                    ticketPriceRegular = ?, ticketPricePremium = ?, ticketPriceVIP = ?, status = ? 
                WHERE showtimeID = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissdddsi", $movieID, $cinemaID, $showtimeDate, $showtimeTime, $regularPrice, $premiumPrice, $vipPrice, $status, $showtimeID);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function deleteShowtime($showtimeID)
    {
        // First check if there are any reservations for this showtime
        $checkSql = "SELECT COUNT(*) as count FROM reservations WHERE showtimeID = ?";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->bind_param("i", $showtimeID);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $row = $result->fetch_assoc();
        $checkStmt->close();
        
        if ($row['count'] > 0) {
            return false; // Cannot delete showtime with existing reservations
        }
        
        $sql = "DELETE FROM showtimes WHERE showtimeID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $showtimeID);
        
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getAllShowtimes()
    {
        $sql = "SELECT s.*, c.cinemaName, m.movieName 
                FROM showtimes s 
                JOIN cinema c ON s.cinemaID = c.cinemaID 
                JOIN movie m ON s.movieID = m.movieID 
                ORDER BY s.showtimeDate DESC, s.showtimeTime";
        
        $result = $this->conn->query($sql);
        
        $showtimes = [];
        while ($row = $result->fetch_assoc()) {
            $showtimes[] = $row;
        }
        
        return $showtimes;
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}
