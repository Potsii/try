<?php

class DeleteManager extends Database {

    public function __construct()
    {
        parent::__construct();
    }

    public function deleteMovie($id) {
        $sql = "DELETE FROM movie WHERE movieID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $this->close();
        echo json_encode(["status" => "success"]);
    }

    public function deleteTicketPrice($id){
        // Updated to work with the new schema where pricing is stored in showtimes
        $sql = "DELETE FROM showtimes WHERE movieID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    /**
     * Deep delete a movie and dependent data in a safe order
     * - reservations -> customer_order (by showtime) -> showtimes -> movie
     */
    public function deleteMovieDeep(int $movieID): array
    {
        $this->conn->begin_transaction();
        try {
            // Find related showtimes
            $showtimeIds = [];
            $q = $this->conn->prepare("SELECT showtimeID FROM showtimes WHERE movieID = ?");
            $q->bind_param("i", $movieID);
            $q->execute();
            $res = $q->get_result();
            while ($row = $res->fetch_assoc()) { $showtimeIds[] = (int)$row['showtimeID']; }
            $q->close();

            if (!empty($showtimeIds)) {
                $in = implode(',', array_fill(0, count($showtimeIds), '?'));
                $types = str_repeat('i', count($showtimeIds));

                // Delete reservations linked to these showtimes
                $sqlRes = "DELETE FROM reservations WHERE showtimeID IN ($in)";
                $stmtRes = $this->conn->prepare($sqlRes);
                $stmtRes->bind_param($types, ...$showtimeIds);
                $stmtRes->execute();
                $stmtRes->close();

                // Delete orders linked to these showtimes
                $sqlOrd = "DELETE FROM customer_order WHERE showtimeID IN ($in)";
                $stmtOrd = $this->conn->prepare($sqlOrd);
                $stmtOrd->bind_param($types, ...$showtimeIds);
                $stmtOrd->execute();
                $stmtOrd->close();

                // Delete showtimes
                $sqlSt = "DELETE FROM showtimes WHERE showtimeID IN ($in)";
                $stmtSt = $this->conn->prepare($sqlSt);
                $stmtSt->bind_param($types, ...$showtimeIds);
                $stmtSt->execute();
                $stmtSt->close();
            }

            // Finally delete the movie
            $sqlM = "DELETE FROM movie WHERE movieID = ?";
            $stmtM = $this->conn->prepare($sqlM);
            $stmtM->bind_param("i", $movieID);
            $stmtM->execute();
            $stmtM->close();

            $this->conn->commit();
            return ['success' => true];
        } catch (Exception $e) {
            $this->conn->rollback();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function deleteTicketPriceOld($id){
        $sql = "DELETE FROM ticketprice WHERE concertID = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    public function __destruct()
    {
        $this->conn->close();
    }
}

