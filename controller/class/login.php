<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
class LoginManager extends Database
{

    public function __construct()
    {
        parent::__construct();
    }

    public function authenticate($login, $password)
    {
        try {
            $login = mysqli_real_escape_string($this->conn, $login);
            $password = mysqli_real_escape_string($this->conn, $password);

            $sql = "SELECT 'admin' AS role, email, username, password
                    FROM admin
                    WHERE email = ? OR  username = ?
                    UNION
                    SELECT 'customer' AS role, email, username, password
                    FROM customer
                    WHERE email = ? OR  username = ?";

            $query = $this->conn->prepare($sql);
            $query->bind_param("ssss", $login, $login, $login, $login);
            $query->execute();
            $result = $query->get_result();
            $query->close();

            if ($result->num_rows === 1) {
                $row = $result->fetch_assoc();
                $hashedPassword = $row['password'];
                if (password_verify($password, $hashedPassword)) {
                    $_SESSION["role"] = $row['role'];
                    if ($_SESSION["role"] == 'customer') {
                        
                        $sql = "SELECT * from customer where email = ? OR  username = ?";
                        $query = $this->conn->prepare($sql);
                        $query->bind_param("ss", $login, $login);
                        $query->execute();
                        $result = $query->get_result();
                        $query->close();
                        $row = $result->fetch_assoc();

                        $_SESSION['customerID'] = $row['customerID'];
                        $_SESSION['name'] = $row['customerName'];
                        $_SESSION['email'] = $row['email'];
                        $_SESSION['username'] = $row['username'];
                        
                    }
                    echo $_SESSION["role"];
                    $this->close();
                } else {
                    echo json_encode(['error' => 'Invalid password']);
                }
            } else {
                echo json_encode(['error' => 'User not found']);
                $this->close();
            }
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}