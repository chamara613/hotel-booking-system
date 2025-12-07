<?php 
include 'includes/header.php';

$query = "SELECT * FROM rooms WHERE available = 1 ORDER BY room_id";
$rooms = mysqli_query($conn, $query);
?>

<h2>Available Rooms</h2>

<div class="rooms-grid">
    <?php while ($room = mysqli_fetch_assoc($rooms)): ?>
        <div class="room-card">
            <?php if (!empty($room['image_url']) && strpos($room['image_url'], 'images/') === 0): ?>
                <!-- Local image -->
                <img src="<?php echo htmlspecialchars($room['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($room['room_name']); ?>" 
                     class="room-image">
            <?php elseif (!empty($room['image_url']) && strpos($room['image_url'], 'http') === 0): ?>
                <!-- Online image -->
                <img src="<?php echo htmlspecialchars($room['image_url']); ?>" 
                     alt="<?php echo htmlspecialchars($room['room_name']); ?>" 
                     class="room-image">
            <?php else: ?>
                <!-- Emoji fallback -->
                <div class="room-icon"><?php echo $room['image_url'] ?? '🏨'; ?></div>
            <?php endif; ?>
            
            <h3><?php echo htmlspecialchars($room['room_name']); ?></h3>
            <p class="room-type"><?php echo htmlspecialchars($room['room_type']); ?></p>
            <p><?php echo htmlspecialchars($room['description']); ?></p>
            <p class="room-price">LKR.<?php echo number_format($room['price'], 2); ?>/night</p>
            <p class="room-capacity">Capacity: <?php echo $room['capacity']; ?> guests</p>
            
            <?php if (isLoggedIn()): ?>
                <a href="book.php?room_id=<?php echo $room['room_id']; ?>" class="btn btn-primary">Book Now</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-secondary">Login to Book</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>