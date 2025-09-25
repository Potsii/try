<?php

class insertManager extends Database
{
    public function mapGenreToID($genre)
    {
        $genreMapping = array(
            'Action' => 1,
            'Adventure' => 2,
            'Comedy' => 3,
            'Drama' => 4,
            'Horror' => 5,
            'Romance' => 6,
            'Sci-Fi' => 7,
            'Thriller' => 8,
            'Animation' => 9,
            'Documentary' => 10,
            'Fantasy' => 11,
            'Mystery' => 12
        );

        // Return the genre ID if it exists in the mapping, otherwise return null
        return isset($genreMapping[$genre]) ? $genreMapping[$genre] : null;
    }

    public function __construct()
    {
        parent::__construct();
    }

    public function insertDataMovie($movieName, $releaseDate, $cinemaID, $description, $duration, $rating, $movieImg)
    {
        $query = $this->conn->prepare("INSERT INTO movie (movieName, releaseDate, cinemaID, description, duration, rating, movieImg) VALUES (?,?,?,?,?,?,?)");
        $query->bind_param('ssisiss', $movieName, $releaseDate, $cinemaID, $description, $duration, $rating, $movieImg);
        $query->execute();
        $movieID = $this->conn->insert_id;
        $query->close();
        echo "Input success";
        return $movieID;
    }

    public function insertDataTicketPrice($movieID, $regular, $premium, $vip)
    {
        // Updated to work with the new schema where pricing is stored in showtimes
        // We need to create a default showtime for this movie with the specified prices
        $cinemaID = 1; // Default cinema ID, you might want to make this configurable
        $defaultDate = date('Y-m-d', strtotime('+1 day')); // Default to tomorrow
        $defaultTime = '19:00:00'; // Default to 7 PM
        
        $query = $this->conn->prepare("INSERT INTO showtimes (movieID, cinemaID, showtimeDate, showtimeTime, ticketPriceRegular, ticketPricePremium, ticketPriceVIP, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Active')");
        $query->bind_param('iissddd', $movieID, $cinemaID, $defaultDate, $defaultTime, $regular, $premium, $vip);
        $query->execute();
        $query->close();
        echo "Showtime and pricing created successfully";
    }

    public function insertDataTicketPriceOld($concertID, $bronze, $silver, $gold)
    {
        $query = $this->conn->prepare("INSERT INTO ticketprice (concertID, bronze, silver, gold) VALUES (?,?,?,?)");
        $query->bind_param('iddd', $concertID, $bronze, $silver, $gold);
        $query->execute();
        $query->close();
        echo "input success";
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}