<?php 
include 'includes/header.php';

if (isLoggedIn()) {
    redirect('rooms.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    // Check if email exists
    $check = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($result) > 0) {
        showMessage('Email already exists!', 'error');
    } else {
        $query = "INSERT INTO users (full_name, email, phone, password) 
                  VALUES ('$name', '$email', '$phone', '$password')";
        
        if (mysqli_query($conn, $query)) {
            showMessage('Registration successful! Please login.', 'success');
            redirect('login.php');
        } else {
            showMessage('Registration failed!', 'error');
        }
    }
}
?>

<div class="auth-form">
    <h2>Register</h2>
    <form method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<?php include 'includes/footer.php'; ?>
