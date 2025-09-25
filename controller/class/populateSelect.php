<?php
class SelectData extends Database
{
    public function __construct()
    {
        parent::__construct();
        // Uncomment the next line if you need to start the session
        // session_start();
    }

    public function getDataGenre()
    {
        // Adjust the SQL query to retrieve the data fields expected by the DataTable
        $sql = "SELECT genreID, genreName FROM `genre`"; // You might need to modify the join condition and table names

        // Prepare the statement and bind the user ID
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        // Initialize an array to store the data
        $data = array();

        if ($result->num_rows === 0) {
            // Return an empty status if there are no rows
            echo json_encode(array("status" => "empty"));
        } else {
            while ($row = $result->fetch_assoc()) {
                // Create a row data array matching the DataTable columns
                $row_data = array(
                    "genreID" => $row['genreID'],
                    "genreName" => $row['genreName']
                );
                $data[] = $row_data;
            }

            echo json_encode(array("status" => "success", "data" => $data));
        }
    }

    public function getDataCinema()
    {
        $sql = "SELECT cinemaID, cinemaName FROM `cinema`"; // You might need to modify the join condition and table names

        // Prepare the statement and bind the user ID
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        // Initialize an array to store the data
        $data = array();

        if ($result->num_rows === 0) {
            // Return an empty status if there are no rows
            echo json_encode(array("status" => "empty"));
        } else {    
            while ($row = $result->fetch_assoc()) {
                // Create a row data array matching the DataTable columns
                $row_data = array(
                    "cinemaID" => $row['cinemaID'],
                    "cinemaName" => $row['cinemaName']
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
