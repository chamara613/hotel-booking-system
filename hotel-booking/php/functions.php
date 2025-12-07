<?php
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
}

function redirect($page) {
    header("Location: " . BASE_URL . $page);
    exit();
}

function showMessage($message, $type = 'info') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
}

function displayMessage() {
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message_type'] ?? 'info';
        $class = $type == 'success' ? 'success' : ($type == 'error' ? 'danger' : 'info');
        echo "<div class='alert alert-{$class}'>{$_SESSION['message']}</div>";
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
}

function checkRoomAvailability($room_id, $check_in, $check_out) {
    global $conn;
    
    $room_id = sanitize($room_id);
    $check_in = sanitize($check_in);
    $check_out = sanitize($check_out);
    
    // Check if room is available for the given dates
    $query = "SELECT * FROM bookings 
              WHERE room_id = '$room_id' 
              AND status != 'Cancelled'
              AND (
                  (check_in_date <= '$check_in' AND check_out_date >= '$check_in')
                  OR (check_in_date <= '$check_out' AND check_out_date >= '$check_out')
                  OR (check_in_date >= '$check_in' AND check_out_date <= '$check_out')
              )";
    
    $result = mysqli_query($conn, $query);
    return mysqli_num_rows($result) == 0;
}
