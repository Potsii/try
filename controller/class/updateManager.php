<?php

class updateManager extends Database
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

    public function updateDataMovie($id, $movieName, $releaseDate, $cinemaID, $description, $duration, $rating, $movieImg)
    {
        $query = $this->conn->prepare("UPDATE movie 
                                        SET movieName = ?, 
                                            releaseDate = ?, 
                                            cinemaID = ?, 
                                            description = ?, 
                                            duration = ?, 
                                            rating = ?, 
                                            movieImg = ?
                                        WHERE movieID = ?");
        $query->bind_param('ssisissi', $movieName, $releaseDate, $cinemaID, $description, $duration, $rating, $movieImg, $id);
        if ($query->execute()) {
            echo "Input update success";
        } else {
            echo "Error: " . $query->error;
        }
        $query->close();
    }

    public function updateDataTicket($ticketID, $regular, $premium, $vip)
    {
        // Updated to work with the new schema where pricing is stored in showtimes
        $query = $this->conn->prepare("UPDATE showtimes
                                       SET ticketPriceRegular = ?, 
                                           ticketPricePremium = ?, 
                                           ticketPriceVIP = ?
                                       WHERE showtimeID = ?");
        $query->bind_param('dddi', $regular, $premium, $vip, $ticketID);
        if ($query->execute()) {
            echo "Ticket pricing updated successfully";
        } else {
            echo "Error: " . $query->error;
        }
        $query->close();
    }

    public function updateDataTicketOld($ticketPriceID, $bronze, $silver, $gold)
    {
        $query = $this->conn->prepare("UPDATE ticketprice
                                       SET bronze = ?, 
                                           silver = ?, 
                                           gold = ?
                                       WHERE ticketPriceID = ?");
        $query->bind_param('dddi', $bronze, $silver, $gold, $ticketPriceID);
        if ($query->execute()) {
            echo "Input update success";
        } else {
            echo "Error: " . $query->error;
        }
        $query->close();
    }

    public function updateProfile($userID, $name, $email, $username, $password)
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $query = $this->conn->prepare("UPDATE customer 
                                       SET customerName = ?, 
                                           email = ?, 
                                           username = ?, 
                                           password = ? 
                                       WHERE customerID = ?");
        $query->bind_param('ssssi', $name, $email, $username, $hashedPassword, $userID);
        if ($query->execute()) {
            echo "Profile updated successfully";
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['username'] = $username;
        } else {
            echo "Error updating profile: " . $query->error;
        }
        
        $query->close();
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}