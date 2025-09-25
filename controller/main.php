<?php
// Include error handling
require_once '../config/error_handler.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'class/classes.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])) {
    $action = validateInput($_POST["action"]);

    // Rate limiting for sensitive actions
    if (in_array($action, ['userLogin', 'signupCustomer', 'buyTicket'])) {
        if (!checkRateLimit($action, 5, 300)) { // 5 attempts per 5 minutes
            echo json_encode(['error' => 'Too many attempts. Please try again later.']);
            exit();
        }
    }

    try {
        switch ($action) {

            case 'checkEmail':
                $checkEmail = new EmailChecker();
                $email = validateInput($_POST['email'] ?? '');
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo json_encode(['error' => 'Invalid email format']);
                    break;
                }
                $result = $checkEmail->emailExists($email);
                echo $result;
                break;

            case 'checkUsername':
                $checkUsername = new UsernameChecker();
                $username = validateInput($_POST['username'] ?? '');
                if (strlen($username) < 3) {
                    echo json_encode(['error' => 'Username must be at least 3 characters']);
                    break;
                }
                $result = $checkUsername->usernameExists($username);
                echo $result;
                break;

            case 'signupCustomer':
                $signupCustomer = new Signup();
                $name = validateInput($_POST['name'] ?? '');
                $email = validateInput($_POST['email'] ?? '');
                $username = validateInput($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';
                
                // Validate inputs
                if (empty($name) || empty($email) || empty($username) || empty($password)) {
                    echo json_encode(['error' => 'All fields are required']);
                    break;
                }
                
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo json_encode(['error' => 'Invalid email format']);
                    break;
                }
                
                if (strlen($password) < 6) {
                    echo json_encode(['error' => 'Password must be at least 6 characters']);
                    break;
                }
                
                $signupCustomer->insertData($name, $email, $username, $password);
                logUserAction('signup', "New user: $email");
                break;

            case 'userLogin':
                $Userlogin = new LoginManager();
                $login = validateInput($_POST['login'] ?? '');
                $password = $_POST['password'] ?? '';
                
                if (empty($login) || empty($password)) {
                    echo json_encode(['error' => 'Login and password are required']);
                    break;
                }
                
                $Userlogin->authenticate($login, $password);
                logUserAction('login', "User: $login");
                break;

            case 'movieTableData':
                $dataTable = new TableData();
                $dataTable->getDataMovie();
                break;

            case 'ticketTableData':
                $dataTable = new TableData();
                $dataTable->getDataTicket();
                break;

            case 'adminUpdateDataTicket':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Unauthorized access']);
                    break;
                }
                $id = (int)($_POST['id'] ?? 0);
                $regular = (float)($_POST['regular'] ?? 0);
                $premium = (float)($_POST['premium'] ?? 0);
                $vip = (float)($_POST['vip'] ?? 0);
                if ($id <= 0 || $regular < 0 || $premium < 0 || $vip < 0) {
                    echo json_encode(['error' => 'Invalid input']);
                    break;
                }
                $updateManager = new updateManager();
                $updateManager->updateDataTicket($id, $regular, $premium, $vip);
                echo json_encode(['success' => true]);
                break;

            case 'orderTableData':
                $dataTable = new TableData();
                $dataTable->getDataOrder();
                break;

            case 'selectDataGenre':
                $dataSelect = new SelectData();
                $dataSelect->getDataGenre();
                break;

            case 'selectDataCinema':
                $dataSelect = new SelectData();
                $dataSelect->getDataCinema();
                break;

            case 'adminInsertDataMovie':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Unauthorized access']);
                    break;
                }
                
                $name = validateInput($_POST['name'] ?? '');
                $releaseDate = validateInput($_POST['releaseDate'] ?? '');
                $cinemaID = (int)($_POST['cinemaID'] ?? 0);
                $description = validateInput($_POST['description'] ?? '');
                $duration = (int)($_POST['duration'] ?? 0);
                $rating = validateInput($_POST['rating'] ?? '');
                $regular = (float)($_POST['regular'] ?? 0);
                $premium = (float)($_POST['premium'] ?? 0);
                $vip = (float)($_POST['vip'] ?? 0);

                // Validate inputs
                if (empty($name) || empty($releaseDate) || $cinemaID <= 0 || empty($description) || $duration <= 0) {
                    echo json_encode(['error' => 'All fields are required and duration must be positive']);
                    break;
                }

                // Handle file upload
                $pictureName = '';
                if (isset($_FILES['pictureFile']) && $_FILES['pictureFile']['error'] == 0) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!in_array($_FILES['pictureFile']['type'], $allowedTypes)) {
                        echo json_encode(['error' => 'Invalid file type. Only JPG, PNG, and GIF are allowed']);
                        break;
                    }
                    
                    if ($_FILES['pictureFile']['size'] > 5 * 1024 * 1024) { // 5MB limit
                        echo json_encode(['error' => 'File size too large. Maximum 5MB allowed']);
                        break;
                    }
                    
                    $targetDir = '../view/img/movieImg/';
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    $pictureName = sanitizeFileName($_FILES['pictureFile']['name']);
                    $targetFile = $targetDir . $pictureName;
                    move_uploaded_file($_FILES['pictureFile']['tmp_name'], $targetFile);
                }

                $insertDataMovie = new insertManager();
                $movieID = $insertDataMovie->insertDataMovie($name, $releaseDate, $cinemaID, $description, $duration, $rating, $pictureName);
                
                // Insert ticket prices
                if ($movieID) {
                    $insertDataMovie->insertDataTicketPrice($movieID, $regular, $premium, $vip);
                }
                
                logUserAction('add_movie', "Movie: $name");
                break;

            // Admin: Insert Coming Soon Movie (no showtimes created)
            case 'adminInsertComingSoonMovie':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Unauthorized access']);
                    break;
                }
                $name = validateInput($_POST['name'] ?? '');
                $releaseDate = validateInput($_POST['releaseDate'] ?? '');
                $cinemaID = (int)($_POST['cinemaID'] ?? 0);
                $description = validateInput($_POST['description'] ?? '');
                $duration = (int)($_POST['duration'] ?? 0);
                $rating = validateInput($_POST['rating'] ?? '');

                // Validate required
                if (empty($name) || $cinemaID <= 0 || empty($description) || $duration <= 0) {
                    echo json_encode(['error' => 'All fields are required']);
                    break;
                }
                // Validate date
                $ts = strtotime($releaseDate);
                if (!$ts) {
                    echo json_encode(['error' => 'Invalid release date']);
                    break;
                }
                if ($ts <= strtotime(date('Y-m-d'))) {
                    echo json_encode(['error' => 'Release date must be after today']);
                    break;
                }
                // Handle file upload
                $pictureName = '';
                if (isset($_FILES['pictureFile']) && isset($_FILES['pictureFile']['error']) && $_FILES['pictureFile']['error'] == 0) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!in_array($_FILES['pictureFile']['type'], $allowedTypes)) {
                        echo json_encode(['error' => 'Invalid file type. Only JPG, PNG, and GIF are allowed']);
                        break;
                    }
                    if ($_FILES['pictureFile']['size'] > 5 * 1024 * 1024) {
                        echo json_encode(['error' => 'File size too large. Maximum 5MB allowed']);
                        break;
                    }
                    $targetDir = '../view/img/movieImg/';
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    $pictureName = function_exists('sanitizeFileName') ? sanitizeFileName($_FILES['pictureFile']['name']) : basename($_FILES['pictureFile']['name']);
                    $targetFile = $targetDir . $pictureName;
                    if (!move_uploaded_file($_FILES['pictureFile']['tmp_name'], $targetFile)) {
                        echo json_encode(['error' => 'Failed to save uploaded image']);
                        break;
                    }
                }
                $insertDataMovie = new insertManager();
                $movieID = $insertDataMovie->insertDataMovie($name, $releaseDate, $cinemaID, $description, $duration, $rating, $pictureName);
                if ($movieID) {
                    echo json_encode(['success' => true, 'movieID' => $movieID]);
                } else {
                    echo json_encode(['error' => 'Failed to add coming soon movie']);
                }
                break;

            // Admin: Coming Soon table data
            case 'adminComingSoonTableData':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Unauthorized access']);
                    break;
                }
                // Simpler rule: Coming Soon = movies with future release date
                $sql = "SELECT m.movieID, m.movieName, m.releaseDate, c.cinemaName, m.duration, m.rating, m.description
                        FROM movie m
                        JOIN cinema c ON m.cinemaID = c.cinemaID
                        WHERE m.releaseDate IS NOT NULL AND m.releaseDate > CURDATE()
                        ORDER BY m.releaseDate ASC";
                $db = new Database();
                $conn = $db->getConnection();
                $res = $conn->query($sql);
                $rows = [];
                $i = 1;
                if ($res) {
                    while ($r = $res->fetch_assoc()) {
                        $rows[] = [
                            'num' => $i++,
                            'movieID' => $r['movieID'],
                            'movieName' => $r['movieName'],
                            'releaseDate' => $r['releaseDate'],
                            'cinemaName' => $r['cinemaName'],
                            'duration' => $r['duration'],
                            'rating' => $r['rating'],
                            'description' => $r['description']
                        ];
                    }
                }
                echo json_encode(['status' => 'success', 'data' => $rows]);
                break;

            case 'adminUpdateDataMovie':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Unauthorized access']);
                    break;
                }
                
                $id = (int)($_POST['id'] ?? 0);
                $movieName = validateInput($_POST['movieName'] ?? '');
                $releaseDate = validateInput($_POST['releaseDate'] ?? '');
                $cinemaID = (int)($_POST['cinemaID'] ?? 0);
                $description = validateInput($_POST['description'] ?? '');
                $duration = (int)($_POST['duration'] ?? 0);
                $rating = validateInput($_POST['rating'] ?? '');

                if ($id <= 0 || empty($movieName) || empty($releaseDate) || $cinemaID <= 0 || empty($description) || $duration <= 0) {
                    echo json_encode(['error' => 'All fields are required and duration must be positive']);
                    break;
                }

                // Handle file upload
                $pictureName = $_POST['oldPicture'] ?? '';
                if (isset($_FILES['pictureFile']) && $_FILES['pictureFile']['error'] == 0) {
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!in_array($_FILES['pictureFile']['type'], $allowedTypes)) {
                        echo json_encode(['error' => 'Invalid file type. Only JPG, PNG, and GIF are allowed']);
                        break;
                    }
                    
                    if ($_FILES['pictureFile']['size'] > 5 * 1024 * 1024) { // 5MB limit
                        echo json_encode(['error' => 'File size too large. Maximum 5MB allowed']);
                        break;
                    }
                    
                    $targetDir = '../view/img/movieImg/';
                    if (!file_exists($targetDir)) {
                        mkdir($targetDir, 0777, true);
                    }
                    $pictureName = sanitizeFileName($_FILES['pictureFile']['name']);
                    $targetFile = $targetDir . $pictureName;
                    move_uploaded_file($_FILES['pictureFile']['tmp_name'], $targetFile);
                }

                $updateDataMovie = new updateManager();
                $updateDataMovie->updateDataMovie($id, $movieName, $releaseDate, $cinemaID, $description, $duration, $rating, $pictureName);
                
                logUserAction('update_movie', "Movie ID: $id");
                break;

            case 'adminDeleteMovie':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Unauthorized access']);
                    break;
                }
                
                $id = (int)($_POST['id'] ?? 0);
                $pictureName = validateInput($_POST['pictureName'] ?? '');
                
                if ($id <= 0) {
                    echo json_encode(['error' => 'Invalid movie ID']);
                    break;
                }
                
                // Delete the image file
                if ($pictureName) {
                    $targetFile = '../view/img/movieImg/' . $pictureName;
                    if (file_exists($targetFile)) {
                        unlink($targetFile);
                    }
                }
                
                $deleteManager = new DeleteManager();
                $result = $deleteManager->deleteMovieDeep($id);
                if (!empty($result['success'])) {
                    logUserAction('delete_movie', "Movie ID: $id");
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['error' => $result['error'] ?? 'Failed to delete movie']);
                }
                break;

            case 'modalCard':
                $id = (int)($_POST['movieId'] ?? 0);
                if ($id <= 0) {
                    echo json_encode(['error' => 'Invalid movie ID']);
                    break;
                }
                
                $modalCard = new PopulateCard();
                $modalCard->modalMovieData($id);
                break;

            case 'ticketPrice':
                $movieID = (int)($_POST['movieID'] ?? 0);
                if ($movieID <= 0) {
                    echo json_encode(['error' => 'Invalid movie ID']);
                    break;
                }
                
                $ticketPrice = new MoviePrice();
                $ticketPrice->getTicketPrices($movieID);
                break;

            case 'buyTicket':
                if (!isLoggedIn()) {
                    echo json_encode(['error' => 'Please login to purchase tickets']);
                    break;
                }
                
                $movieID = (int)($_POST['movieID'] ?? 0);
                $ticketType = validateInput($_POST['ticketType'] ?? '');
                $quantity = (int)($_POST['quantity'] ?? 0);
                $email = validateInput($_POST['email'] ?? '');
                $address = validateInput($_POST['address'] ?? '');
                $totalPrice = (float)($_POST['totalPrice'] ?? 0);

                if ($movieID <= 0 || empty($ticketType) || $quantity <= 0 || empty($email) || empty($address) || $totalPrice <= 0) {
                    echo json_encode(['error' => 'All fields are required and must be valid']);
                    break;
                }
                
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo json_encode(['error' => 'Invalid email format']);
                    break;
                }

                $buyTicket = new BuyTicket();
                $buyTicket->insertData($movieID, $ticketType, $quantity, $email, $address, $totalPrice);
                
                logUserAction('buy_ticket', "Movie ID: $movieID, Type: $ticketType, Quantity: $quantity");
                break;

            case 'updateProfile':
                if (!isLoggedIn()) {
                    echo json_encode(['error' => 'Please login to update profile']);
                    break;
                }
                
                $userID = (int)($_POST['userID'] ?? 0);
                $name = validateInput($_POST['name'] ?? '');
                $email = validateInput($_POST['email'] ?? '');
                $username = validateInput($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';

                if ($userID <= 0 || empty($name) || empty($email) || empty($username)) {
                    echo json_encode(['error' => 'All fields are required']);
                    break;
                }
                
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    echo json_encode(['error' => 'Invalid email format']);
                    break;
                }

                $updateProfile = new updateManager();
                $updateProfile->updateProfile($userID, $name, $email, $username, $password);
                
                logUserAction('update_profile', "User ID: $userID");
                break;

            // Seat Reservation System Actions
            case 'getShowtimesForMovie':
                $movieID = (int)($_POST['movieID'] ?? 0);
                if ($movieID <= 0) {
                    echo json_encode(['error' => 'Invalid movie ID']);
                    break;
                }
                
                $showtimeManager = new ShowtimeManager();
                $showtimes = $showtimeManager->getShowtimesForMovie($movieID);
                echo json_encode(['success' => true, 'showtimes' => $showtimes]);
                break;

            case 'getAvailableSeats':
                $showtimeID = (int)($_POST['showtimeID'] ?? 0);
                if ($showtimeID <= 0) {
                    echo json_encode(['error' => 'Invalid showtime ID']);
                    break;
                }
                
                $seatManager = new SeatManager();
                $availableSeats = $seatManager->getAvailableSeatsForShowtime($showtimeID);
                $reservedSeats = $seatManager->getReservedSeatsForShowtime($showtimeID);
                
                echo json_encode([
                    'success' => true, 
                    'availableSeats' => $availableSeats,
                    'reservedSeats' => $reservedSeats
                ]);
                break;

            case 'getSeatLayout':
                $showtimeID = (int)($_POST['showtimeID'] ?? 0);
                if ($showtimeID <= 0) {
                    echo json_encode(['error' => 'Invalid showtime ID']);
                    break;
                }
                
                require_once 'class/SeatReservationSystem.php';
                $seatReservationSystem = new SeatReservationSystem();
                $result = $seatReservationSystem->getSeatLayoutData($showtimeID);
                
                if ($result['success']) {
                    // Include current user's reserved seats for clearer indication
                    $myReserved = [];
                    if (isset($_SESSION['customerID'])) {
                        $reservationManager = new ReservationManager();
                        $myReserved = $reservationManager->getCustomerReservedSeatIDsByShowtime((int)$_SESSION['customerID'], $showtimeID);
                    }
                    echo json_encode([
                        'success' => true,
                        'allSeats' => $result['data']['allSeats'],
                        'availableSeats' => $result['data']['availableSeats'],
                        'reservedSeats' => $result['data']['reservedSeats'],
                        'showtime' => $result['data']['showtime'],
                        'myReservedSeats' => $myReserved
                    ]);
                } else {
                    echo json_encode(['error' => $result['message']]);
                }
                break;

            case 'reserveSeat':
                if (!isLoggedIn()) {
                    echo json_encode(['error' => 'Please login to reserve seats']);
                    break;
                }
                
                $showtimeID = (int)($_POST['showtimeID'] ?? 0);
                $seatID = (int)($_POST['seatID'] ?? 0);
                $pricePaid = (float)($_POST['pricePaid'] ?? 0);
                $customerID = (int)($_SESSION['customerID'] ?? 0);
                
                if ($showtimeID <= 0 || $seatID <= 0 || $pricePaid <= 0 || $customerID <= 0) {
                    echo json_encode(['error' => 'Invalid reservation data']);
                    break;
                }
                
                $reservationManager = new ReservationManager();
                $reservationID = $reservationManager->createReservation($customerID, $showtimeID, $seatID, $pricePaid);
                
                if ($reservationID) {
                    logUserAction('reserve_seat', "Showtime: $showtimeID, Seat: $seatID");
                    echo json_encode(['success' => true, 'reservationID' => $reservationID]);
                } else {
                    echo json_encode(['error' => 'Failed to reserve seat. Seat may already be taken.']);
                }
                break;

            case 'getMyReservations':
                if (!isLoggedIn()) {
                    echo json_encode(['error' => 'Please login to view reservations']);
                    break;
                }
                
                $customerID = (int)($_SESSION['customerID'] ?? 0);
                if ($customerID <= 0) {
                    echo json_encode(['error' => 'Invalid customer ID']);
                    break;
                }
                
                $reservationManager = new ReservationManager();
                $reservations = $reservationManager->getReservationsByCustomer($customerID);
                echo json_encode(['success' => true, 'reservations' => $reservations]);
                break;

            case 'checkoutMyReservations':
                if (!isLoggedIn()) {
                    echo json_encode(['error' => 'Please login to checkout']);
                    break;
                }
                $customerID = (int)($_SESSION['customerID'] ?? 0);
                if ($customerID <= 0) {
                    echo json_encode(['error' => 'Invalid customer ID']);
                    break;
                }
                $reservationManager = new ReservationManager();
                $grouped = $reservationManager->getUnorderedReservationsByCustomer($customerID);
                if (empty($grouped)) {
                    echo json_encode(['error' => 'No reservations to checkout']);
                    break;
                }
                $createdOrders = [];
                foreach ($grouped as $showtimeID => $reservationIDs) {
                    $orderID = $reservationManager->createOrderFromReservations($customerID, (int)$showtimeID, $reservationIDs);
                    if ($orderID) {
                        $createdOrders[] = $orderID;
                    }
                }
                if (!empty($createdOrders)) {
                    echo json_encode(['success' => true, 'orderIDs' => $createdOrders]);
                } else {
                    echo json_encode(['error' => 'Failed to create order']);
                }
                break;

            case 'cancelReservation':
                if (!isLoggedIn()) {
                    echo json_encode(['error' => 'Please login to cancel reservations']);
                    break;
                }
                
                $reservationID = (int)($_POST['reservationID'] ?? 0);
                $customerID = (int)($_SESSION['customerID'] ?? 0);
                
                if ($reservationID <= 0 || $customerID <= 0) {
                    echo json_encode(['error' => 'Invalid reservation data']);
                    break;
                }
                
                $reservationManager = new ReservationManager();
                $result = $reservationManager->cancelReservation($reservationID, $customerID);
                
                if ($result) {
                    logUserAction('cancel_reservation', "Reservation: $reservationID");
                    echo json_encode(['success' => true, 'message' => 'Reservation cancelled successfully']);
                } else {
                    echo json_encode(['error' => 'Failed to cancel reservation']);
                }
                break;

            case 'getShowtimeDetails':
                $showtimeID = (int)($_POST['showtimeID'] ?? 0);
                if ($showtimeID <= 0) {
                    echo json_encode(['error' => 'Invalid showtime ID']);
                    break;
                }
                
                $showtimeManager = new ShowtimeManager();
                $showtime = $showtimeManager->getShowtimeById($showtimeID);
                
                if ($showtime) {
                    echo json_encode(['success' => true, 'showtime' => $showtime]);
                } else {
                    echo json_encode(['error' => 'Showtime not found']);
                }
                break;

            // Admin Actions for Seat Reservation
            case 'adminGetAllShowtimes':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Admin access required']);
                    break;
                }
                
                $showtimeManager = new ShowtimeManager();
                $showtimes = $showtimeManager->getAllShowtimes();
                echo json_encode(['success' => true, 'showtimes' => $showtimes]);
                break;

            case 'adminAddShowtime':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Admin access required']);
                    break;
                }
                
                $movieID = (int)($_POST['movieID'] ?? 0);
                $cinemaID = (int)($_POST['cinemaID'] ?? 0);
                $showtimeDate = validateInput($_POST['showtimeDate'] ?? '');
                $showtimeTime = validateInput($_POST['showtimeTime'] ?? '');
                $regularPrice = (float)($_POST['regularPrice'] ?? 0);
                $premiumPrice = (float)($_POST['premiumPrice'] ?? 0);
                $vipPrice = (float)($_POST['vipPrice'] ?? 0);
                
                if ($movieID <= 0 || $cinemaID <= 0 || empty($showtimeDate) || empty($showtimeTime) || 
                    $regularPrice <= 0 || $premiumPrice <= 0 || $vipPrice <= 0) {
                    echo json_encode(['error' => 'All fields are required and must be valid']);
                    break;
                }
                
                $showtimeManager = new ShowtimeManager();
                $showtimeID = $showtimeManager->addShowtime($movieID, $cinemaID, $showtimeDate, $showtimeTime, $regularPrice, $premiumPrice, $vipPrice);
                
                if ($showtimeID) {
                    logUserAction('admin_add_showtime', "Movie: $movieID, Cinema: $cinemaID");
                    echo json_encode(['success' => true, 'showtimeID' => $showtimeID]);
                } else {
                    echo json_encode(['error' => 'Failed to add showtime']);
                }
                break;

            case 'adminGetAllReservations':
                if (!isAdmin()) {
                    echo json_encode(['error' => 'Admin access required']);
                    break;
                }
                
                $reservationManager = new ReservationManager();
                $reservations = $reservationManager->getAllReservations();
                echo json_encode(['success' => true, 'reservations' => $reservations]);
                break;

            // Admin: Cinema management
            case 'adminAddCinema':
                if (!isAdmin()) { echo json_encode(['error' => 'Admin access required']); break; }
                $cinemaName = validateInput($_POST['cinemaName'] ?? '');
                $location = validateInput($_POST['location'] ?? '');
                if (empty($cinemaName) || empty($location)) { echo json_encode(['error' => 'All fields are required']); break; }
                $db = new Database();
                $conn = $db->getConnection();
                $stmt = $conn->prepare("INSERT INTO cinema (cinemaName, location) VALUES (?, ?)");
                $stmt->bind_param('ss', $cinemaName, $location);
                $ok = $stmt->execute();
                $stmt->close();
                echo json_encode(['success' => (bool)$ok]);
                break;

            case 'adminCinemaTableData':
                if (!isAdmin()) { echo json_encode(['error' => 'Admin access required']); break; }
                $db = new Database();
                $conn = $db->getConnection();
                $res = $conn->query("SELECT cinemaID, cinemaName, location FROM cinema ORDER BY cinemaID DESC");
                $rows = [];
                $i = 1;
                if ($res) {
                    while ($r = $res->fetch_assoc()) {
                        $rows[] = [ 'num' => $i++, 'cinemaID' => $r['cinemaID'], 'cinemaName' => $r['cinemaName'], 'location' => $r['location'] ];
                    }
                }
                echo json_encode(['status' => 'success', 'data' => $rows]);
                break;

            default:
                echo json_encode(['error' => 'Invalid action']);
                break;
        }
    } catch (Exception $e) {
        logUserAction('error', "Action: $action, Error: " . $e->getMessage());
        echo json_encode(['error' => 'An error occurred. Please try again.']);
    }
} else {
    echo json_encode(['error' => 'Invalid request method or missing action']);
}
?>