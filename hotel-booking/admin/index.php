<?php 
session_start();
require_once '../php/db-connect.php';
require_once '../php/functions.php';

if (!isAdmin()) {
    $_SESSION['message'] = 'Access denied!';
    $_SESSION['message_type'] = 'error';
    header("Location: ../index.php");
    exit();
}

// Get statistics
$total_rooms = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM rooms"))['count'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM bookings"))['count'];
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE is_admin = 0"))['count'];
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) as total FROM bookings WHERE status = 'Confirmed'"))['total'] ?? 0;

// Handle room operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        
        if ($_POST['action'] == 'add_room') {
            $name = sanitize($_POST['room_name']);
            $type = sanitize($_POST['room_type']);
            $price = sanitize($_POST['price']);
            $description = sanitize($_POST['description']);
            $capacity = sanitize($_POST['capacity']);
            
            $query = "INSERT INTO rooms (room_name, room_type, price, description, capacity) 
                     VALUES ('$name', '$type', '$price', '$description', '$capacity')";
            
            if (mysqli_query($conn, $query)) {
                showMessage('Room added successfully!', 'success');
            } else {
                showMessage('Failed to add room!', 'error');
            }
        }
        
        elseif ($_POST['action'] == 'update_room') {
            $id = sanitize($_POST['room_id']);
            $name = sanitize($_POST['room_name']);
            $price = sanitize($_POST['price']);
            
            $query = "UPDATE rooms SET room_name = '$name', price = '$price' WHERE room_id = '$id'";
            
            if (mysqli_query($conn, $query)) {
                showMessage('Room updated successfully!', 'success');
            } else {
                showMessage('Failed to update room!', 'error');
            }
        }
        
        elseif ($_POST['action'] == 'delete_room') {
            $id = sanitize($_POST['room_id']);
            
            $query = "DELETE FROM rooms WHERE room_id = '$id'";
            
            if (mysqli_query($conn, $query)) {
                showMessage('Room deleted successfully!', 'success');
            } else {
                showMessage('Failed to delete room!', 'error');
            }
        }
    }
}

$rooms = mysqli_query($conn, "SELECT * FROM rooms ORDER BY room_id");
$bookings = mysqli_query($conn, "SELECT b.*, u.full_name, r.room_name 
                                  FROM bookings b 
                                  JOIN users u ON b.user_id = u.user_id 
                                  JOIN rooms r ON b.room_id = r.room_id 
                                  ORDER BY b.booking_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo"><?php echo SITE_NAME; ?> Admin</h1>
            <ul class="nav-links">
                <li><a href="../index.php">Home</a></li>
                <li><a href="../rooms.php">Rooms</a></li>
                <li><a href="../my-bookings.php">My Bookings</a></li>
                <li><a href="index.php">Admin Panel</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    <div class="container">
        <?php displayMessage(); ?>

<div class="admin-header">
    <h1>Admin Dashboard</h1>
</div>

<div class="admin-stats">
    <div class="stat-card">
        <h3><?php echo $total_rooms; ?></h3>
        <p>Total Rooms</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_bookings; ?></h3>
        <p>Total Bookings</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $total_users; ?></h3>
        <p>Total Users</p>
    </div>
    <div class="stat-card">
        <h3>LKR.<?php echo number_format($revenue, 2); ?></h3>
        <p>Total Revenue</p>
    </div>
</div>

<h2>Manage Rooms</h2>

<!-- Add Room Form -->
<div class="auth-form">
    <h3>Add New Room</h3>
    <form method="POST">
        <input type="hidden" name="action" value="add_room">
        <div class="form-group">
            <label>Room Name</label>
            <input type="text" name="room_name" required>
        </div>
        <div class="form-group">
            <label>Room Type</label>
            <select name="room_type" required>
                <option value="Standard">Standard</option>
                <option value="Deluxe">Deluxe</option>
                <option value="Suite">Suite</option>
                <option value="Family">Family</option>
            </select>
        </div>
        <div class="form-group">
            <label>Price per Night</label>
            <input type="number" name="price" step="0.01" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3" required></textarea>
        </div>
        <div class="form-group">
            <label>Capacity</label>
            <input type="number" name="capacity" value="2" required>
        </div>
        <button type="submit" class="btn btn-success">Add Room</button>
    </form>
</div>

<!-- Rooms List -->
<div class="bookings-table">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Room Name</th>
                <th>Type</th>
                <th>Price</th>
                <th>Capacity</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($room = mysqli_fetch_assoc($rooms)): ?>
            <tr>
                <td><?php echo $room['room_id']; ?></td>
                <td><?php echo htmlspecialchars($room['room_name']); ?></td>
                <td><?php echo htmlspecialchars($room['room_type']); ?></td>
                <td>$<?php echo number_format($room['price'], 2); ?></td>
                <td><?php echo $room['capacity']; ?></td>
                <td>
                    <span class="status-badge <?php echo $room['available'] ? 'status-confirmed' : 'status-cancelled'; ?>">
                        <?php echo $room['available'] ? 'Available' : 'Unavailable'; ?>
                    </span>
                </td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="action" value="delete_room">
                        <input type="hidden" name="room_id" value="<?php echo $room['room_id']; ?>">
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Are you sure you want to delete this room?');">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<h2>All Bookings</h2>

<div class="bookings-table">
    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Customer</th>
                <th>Room</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($booking = mysqli_fetch_assoc($bookings)): ?>
            <tr>
                <td>#<?php echo $booking['booking_id']; ?></td>
                <td><?php echo htmlspecialchars($booking['full_name']); ?></td>
                <td><?php echo htmlspecialchars($booking['room_name']); ?></td>
                <td><?php echo date('M d, Y', strtotime($booking['check_in_date'])); ?></td>
                <td><?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?></td>
                <td>$<?php echo number_format($booking['total_price'], 2); ?></td>
                <td>
                    <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                        <?php echo $booking['status']; ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

    </div>
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
    </footer>
    <script src="../js/script.js"></script>
</body>
</html>