<?php 
include 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = sanitize($_POST['booking_id']);
    
    // Verify booking belongs to current user
    $verify = "SELECT b.*, r.room_id FROM bookings b 
               JOIN rooms r ON b.room_id = r.room_id 
               WHERE b.booking_id = '$booking_id' AND b.user_id = '$user_id' AND b.status = 'Confirmed'";
    $result = mysqli_query($conn, $verify);
    
    if (mysqli_num_rows($result) == 1) {
        $booking = mysqli_fetch_assoc($result);
        
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Update booking status to Cancelled
            $cancel_query = "UPDATE bookings SET status = 'Cancelled' WHERE booking_id = '$booking_id'";
            if (!mysqli_query($conn, $cancel_query)) {
                throw new Exception("Failed to cancel booking");
            }
            
            // Make room available again
            $room_id = $booking['room_id'];
            $update_room = "UPDATE rooms SET available = 1 WHERE room_id = '$room_id'";
            if (!mysqli_query($conn, $update_room)) {
                throw new Exception("Failed to update room availability");
            }
            
            // Commit transaction
            mysqli_commit($conn);
            showMessage('Booking cancelled successfully!', 'success');
            
        } catch (Exception $e) {
            // Rollback on error
            mysqli_rollback($conn);
            showMessage('Failed to cancel booking: ' . $e->getMessage(), 'error');
        }
    } else {
        showMessage('Invalid booking or already cancelled!', 'error');
    }
    
    // Redirect to avoid form resubmission
    header("Location: my-bookings.php");
    exit();
}

$query = "SELECT b.*, r.room_name, r.room_type, r.price 
          FROM bookings b 
          JOIN rooms r ON b.room_id = r.room_id 
          WHERE b.user_id = '$user_id' 
          ORDER BY b.booking_date DESC";

$bookings = mysqli_query($conn, $query);
?>

<h2>My Bookings</h2>

<?php if (mysqli_num_rows($bookings) == 0): ?>
    <div class="alert alert-info">
        You haven't made any bookings yet. <a href="rooms.php">Browse available rooms</a>
    </div>
<?php else: ?>
    <div class="bookings-table">
        <table>
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Room</th>
                    <th>Type</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Booked On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
                <tr>
                    <td>#<?php echo $booking['booking_id']; ?></td>
                    <td><?php echo htmlspecialchars($booking['room_name']); ?></td>
                    <td><?php echo htmlspecialchars($booking['room_type']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></td>
                    <td><?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?></td>
                    <td>$<?php echo number_format($booking['total_price'], 2); ?></td>
                    <td>
                        <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                            <?php echo $booking['status']; ?>
                        </span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></td>
                    <td>
                        <?php if ($booking['status'] == 'Confirmed'): ?>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                                <button type="submit" name="cancel_booking" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Are you sure you want to cancel this booking?');">
                                    Cancel
                                </button>
                            </form>
                        <?php else: ?>
                            <span style="color: #9ca3af;">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>