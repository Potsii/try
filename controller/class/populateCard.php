<?php

class PopulateCard extends Database
{
    public function getMovieData()
    {
        $query = "SELECT movie.movieID, movie.movieName, movie.releaseDate, cinema.cinemaName, movie.description, movie.movieImg, movie.duration, movie.rating
        FROM movie
        INNER JOIN cinema ON movie.cinemaID = cinema.cinemaID";
        $query = $this->conn->prepare($query);
        $query->execute();
        $result = $query->get_result();
        $query->close();

        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            return $data;
        }

        return [];
    }

    public function modalMovieData($id)
    {
        $query = "SELECT movie.movieID, movie.movieName, movie.releaseDate, cinema.cinemaName, movie.description, movie.movieImg, movie.duration, movie.rating
        FROM movie
        INNER JOIN cinema ON movie.cinemaID = cinema.cinemaID WHERE movieID = ?";
        $query = $this->conn->prepare($query);
        $query->bind_param("i", $id);
        $query->execute();
        $result = $query->get_result();
        $query->close();

        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            if (!empty($data)) {
                $row = $data[0];
                $movieID = $row['movieID'];
                $movieName = $row['movieName'];
                $releaseDate = $row['releaseDate'];
                $cinemaName = $row['cinemaName'];
                $description = $row['description'];
                $movieImg = $row['movieImg'];
                $duration = $row['duration'];
                $rating = $row['rating'];

                $modalBody = "
                <div class='modal-body'>
                    <img src='../view/img/movieImg/$movieImg' alt='Movie Image' class='img-fluid'>
                    <h5>Title: $movieName</h5>
                    <h5>Release Date: $releaseDate</h5>
                    <h5>Cinema: $cinemaName</h5>
                    <h5>Duration: $duration minutes</h5>
                    <h5>Rating: $rating</h5>
                    <p>Description: $description</p>
                </div>";

                echo $modalBody;
            } else {
                echo "No movie data found.";
            }
        }
        return [];
    }

    public function getMovieDataById($id = null)
    {
        $query = "SELECT 
                        m.movieID,
                        m.movieName,
                        m.releaseDate,
                        c.cinemaName,
                        m.description,
                        m.movieImg,
                        m.duration,
                        m.rating
                    FROM 
                        movie m
                    JOIN 
                        cinema c ON m.cinemaID = c.cinemaID";
        if ($id != null) {
            $query .= " WHERE m.movieID = " . $id;
        }

        $query = $this->conn->prepare($query);
        $query->execute();
        $result = $query->get_result();
        $query->close();

        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            return $data;
        }
        return [];
    }
    
    public function getOrderData($customerID)
    {
        // Updated to work with the new reservation-based system
        $query = "SELECT 
                    m.movieName, 
                    o.ordertime, 
                    o.deliveryAddress, 
                    o.DeliveryEmailAddress,
                    st.showtimeDate,
                    st.showtimeTime,
                    o.totalAmount as totalprice
                  FROM customer_order o
                  JOIN showtimes st ON o.showtimeID = st.showtimeID
                  JOIN movie m ON st.movieID = m.movieID
                  WHERE o.customerID = ?
                  ORDER BY o.ordertime DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $customerID);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        if ($result) {
            $data = $result->fetch_all(MYSQLI_ASSOC);
            return $data;
        }
        return [];
    }

    public function getUpcomingMovies()
    {
        // Show movies that either have a future releaseDate or any future showtime
        $sql = "SELECT DISTINCT m.movieID, m.movieName, m.releaseDate, c.cinemaName, m.description, m.movieImg, m.duration, m.rating,
                       MIN(st.showtimeDate) AS nextShowDate
                FROM movie m
                JOIN cinema c ON m.cinemaID = c.cinemaID
                LEFT JOIN showtimes st ON st.movieID = m.movieID
                WHERE (m.releaseDate IS NOT NULL AND m.releaseDate > CURDATE())
                   OR (st.showtimeDate IS NOT NULL AND st.showtimeDate > CURDATE())
                GROUP BY m.movieID, m.movieName, m.releaseDate, c.cinemaName, m.description, m.movieImg, m.duration, m.rating
                ORDER BY COALESCE(MIN(st.showtimeDate), m.releaseDate) ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        }
        return [];
    }

}