<?php

class AdminOverview extends Database {
    public function __construct()
    {
        parent::__construct();
    }
    
    public function getTotalOrderPrice()
    {
        $query = "SELECT SUM(totalAmount) as total FROM customer_order";
        $result = $this->conn->query($query);
        
        if ($result === false) {
            // Log the error and return 0
            error_log("Database query failed: " . $this->conn->error);
            return 0;
        }
        
        $row = $result->fetch_assoc();
        $totalPrice = $row['total'] ?? 0;
        return $totalPrice;
    }
    
    public function getTotalCustomerCount()
    {
        $query = "SELECT COUNT(*) as count FROM customer";
        $result = $this->conn->query($query);
        
        if ($result === false) {
            error_log("Database query failed: " . $this->conn->error);
            return 0;
        }
        
        $row = $result->fetch_assoc();
        $customerCount = $row['count'] ?? 0;
        return $customerCount;
    }
    
    public function getTotalOrderCount()
    {
        $query = "SELECT COUNT(*) as count FROM customer_order";
        $result = $this->conn->query($query);
        
        if ($result === false) {
            error_log("Database query failed: " . $this->conn->error);
            return 0;
        }
        
        $row = $result->fetch_assoc();
        $orderCount = $row['count'] ?? 0;
        return $orderCount;
    }
    
    public function getTotalMovieCount()
    {
        $query = "SELECT COUNT(*) as count FROM movie";
        $result = $this->conn->query($query);
        
        if ($result === false) {
            error_log("Database query failed: " . $this->conn->error);
            return 0;
        }
        
        $row = $result->fetch_assoc();
        $movieCount = $row['count'] ?? 0;
        return $movieCount;
    }
    
    public function getTotalCinemaCount()
    {
        $query = "SELECT COUNT(*) as count FROM cinema";
        $result = $this->conn->query($query);
        
        if ($result === false) {
            error_log("Database query failed: " . $this->conn->error);
            return 0;
        }
        
        $row = $result->fetch_assoc();
        $cinemaCount = $row['count'] ?? 0;
        return $cinemaCount;
    }
    
    public function getMostPopularMovie()
    {
        // Updated query to work with the current schema
        $query = "SELECT m.movieName
                  FROM movie m
                  LEFT JOIN reservations r ON m.movieID = (
                      SELECT st.movieID FROM showtimes st 
                      WHERE st.showtimeID = r.showtimeID
                  )
                  GROUP BY m.movieID, m.movieName
                  ORDER BY COUNT(r.reservationID) DESC
                  LIMIT 1";
        
        $result = $this->conn->query($query);
        
        if ($result === false) {
            error_log("Database query failed: " . $this->conn->error);
            return "No data available";
        }
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $movieName = $row['movieName'];
            return $movieName;
        }
        return "No orders yet";
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}