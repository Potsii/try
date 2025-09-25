<?php
class TableData extends Database
{
    public function __construct()
    {
        parent::__construct();
        // Uncomment the next line if you need to start the session
        // session_start();
    }

    public function getDataMovie()
    {
        // Adjust the SQL query to retrieve the data fields expected by the DataTable
        $sql = "SELECT
        m.movieID,
        m.movieName,
        m.releaseDate,
        c.cinemaName,
        m.cinemaID,
        m.duration,
        m.rating,
        m.description,
        m.movieImg
    FROM
        movie m
    JOIN
        cinema c ON m.cinemaID = c.cinemaID"; // You might need to modify the join condition and table names

        // Prepare the statement
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        // Initialize an array to store the data
        $data = array();

        if ($result->num_rows === 0) {
            // Return an empty status if there are no rows
            echo json_encode(array("status" => "empty"));
        } else {
            $count = 1;
            while ($row = $result->fetch_assoc()) {
                // Create a row data array matching the DataTable columns
                $row_data = array(
                    "num" => $count++,
                    "movieID" => $row['movieID'],
                    "movieName" => $row['movieName'],
                    "releaseDate" => $row['releaseDate'],
                    "cinemaName" => $row['cinemaName'],
                    "cinemaID" => $row['cinemaID'],
                    "duration" => $row['duration'],
                    "rating" => $row['rating'],
                    "description" => $row['description'],
                    "movieImg" => $row['movieImg']
                );
                $data[] = $row_data;
            }

            echo json_encode(array("status" => "success", "data" => $data));
        }
    }

    public function getDataTicket()
    {
        // Updated to work with the new schema where pricing is in showtimes table
        $sql = "SELECT
        st.showtimeID as ticketID,
        m.movieName,
        st.ticketPriceRegular as regularPrice,
        st.ticketPricePremium as premiumPrice,
        st.ticketPriceVIP as vipPrice
    FROM
        showtimes st
    JOIN
        movie m ON st.movieID = m.movieID
    ORDER BY st.showtimeDate DESC, st.showtimeTime";

        // Prepare the statement
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        // Initialize an array to store the data
        $data = array();

        if ($result->num_rows === 0) {
            // Return an empty status if there are no rows
            echo json_encode(array("status" => "empty"));
        } else {
            $count = 1;
            while ($row = $result->fetch_assoc()) {
                // Create a row data array matching the DataTable columns
                $row_data = array(
                    "num" => $count++,
                    "ticketID" => $row['ticketID'],
                    "movieName" => $row['movieName'],
                    "regularPrice" => $row['regularPrice'],
                    "premiumPrice" => $row['premiumPrice'],
                    "vipPrice" => $row['vipPrice']
                );
                $data[] = $row_data;
            }

            echo json_encode(array("status" => "success", "data" => $data));
        }
    }

    public function getDataOrder()
    {
        // Updated to work with the new reservation-based system
        $sql = "SELECT
        o.orderID,
        c.customerName AS customerName,
        m.movieName,
        st.showtimeDate,
        st.showtimeTime,
        o.totalAmount as totalprice,
        o.ordertime
    FROM
        customer_order o
    JOIN
        customer c ON o.customerID = c.customerID
    JOIN
        showtimes st ON o.showtimeID = st.showtimeID
    JOIN
        movie m ON st.movieID = m.movieID
    ORDER BY o.ordertime DESC";

        // Prepare the statement
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        // Initialize an array to store the data
        $data = array();

        if ($result->num_rows === 0) {
            echo json_encode(array("status" => "success", "data" => array()));
        } else {
            $count = 1;
            while ($row = $result->fetch_assoc()) {
                // Create a row data array matching the DataTable columns
                $row_data = array(
                    "num" => $count++,
                    "orderID" => $row['orderID'],
                    "customerName" => $row['customerName'],
                    "movieName" => $row['movieName'],
                    "showtimeDate" => $row['showtimeDate'],
                    "showtimeTime" => $row['showtimeTime'],
                    "totalprice" => $row['totalprice'],
                    "ordertime" => $row['ordertime']
                );
                $data[] = $row_data;
            }

            echo json_encode(array("status" => "success", "data" => $data));
        }
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}
