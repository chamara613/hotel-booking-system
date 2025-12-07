<?php 
include 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_GET['room_id'])) {
    redirect('rooms.php');
}

$room_id = sanitize($_GET['room_id']);

// Get room details
$query = "SELECT * FROM rooms WHERE room_id = '$room_id' AND available = 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    showMessage('Room not available!', 'error');
    redirect('rooms.php');
}

$room = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $check_in = sanitize($_POST['check_in']);
    $check_out = sanitize($_POST['check_out']);
    $user_id = $_SESSION['user_id'];
    
    // Validate dates
    if (strtotime($check_in) < strtotime(date('Y-m-d'))) {
        showMessage('Check-in date cannot be in the past!', 'error');
    } elseif (strtotime($check_out) <= strtotime($check_in)) {
        showMessage('Check-out date must be after check-in date!', 'error');
    } else {
        // TRANSACTION PROCESSING - Check availability
        if (checkRoomAvailability($room_id, $check_in, $check_out)) {
            
            // Calculate total price
            $days = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
            $total_price = $days * $room['price'];
            
            // Start transaction (ATOMICITY)
            mysqli_begin_transaction($conn);
            
            try {
                // Insert booking
                $booking_query = "INSERT INTO bookings 
                                 (user_id, room_id, check_in_date, check_out_date, total_price, status) 
                                 VALUES ('$user_id', '$room_id', '$check_in', '$check_out', '$total_price', 'Confirmed')";
                
                if (!mysqli_query($conn, $booking_query)) {
                    throw new Exception("Booking failed");
                }
                
                // Commit transaction
                mysqli_commit($conn);
                
                showMessage('Booking confirmed successfully!', 'success');
                redirect('my-bookings.php');
                
            } catch (Exception $e) {
                // Rollback on error
                mysqli_rollback($conn);
                showMessage('Booking failed: ' . $e->getMessage(), 'error');
            }
            
        } else {
            showMessage('Room not available for selected dates!', 'error');
        }
    }
}
?>

<div class="booking-form">
    <h2>Book <?php echo htmlspecialchars($room['room_name']); ?></h2>
    
    <div class="room-details">
        <p><strong>Price:</strong> $<?php echo number_format($room['price'], 2); ?>/night</p>
        <p><strong>Type:</strong> <?php echo htmlspecialchars($room['room_type']); ?></p>
        <p><strong>Capacity:</strong> <?php echo $room['capacity']; ?> guests</p>
    </div>
    
    <form method="POST">
        <div class="form-group">
            <label>Check-in Date</label>
            <input type="date" name="check_in" min="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="form-group">
            <label>Check-out Date</label>
            <input type="date" name="check_out" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Confirm Booking</button>
        <a href="rooms.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>