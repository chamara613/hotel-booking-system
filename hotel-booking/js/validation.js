// Email validation
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Phone validation
function validatePhone(phone) {
    const re = /^[\d\s\-\+\(\)]+$/;
    return re.test(phone) && phone.length >= 10;
}

// Password strength check
function checkPasswordStrength(password) {
    let strength = 0;
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    
    return strength;
}

// Form validation on submit
document.addEventListener('DOMContentLoaded', function() {
    
    // Registration form validation
    const registerForm = document.querySelector('form[action*="register"]');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const email = this.querySelector('input[name="email"]').value;
            const password = this.querySelector('input[name="password"]').value;
            const phone = this.querySelector('input[name="phone"]').value;
            
            if (!validateEmail(email)) {
                alert('Please enter a valid email address');
                e.preventDefault();
                return false;
            }
            
            if (password.length < 6) {
                alert('Password must be at least 6 characters long');
                e.preventDefault();
                return false;
            }
            
            if (!validatePhone(phone)) {
                alert('Please enter a valid phone number');
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Booking form validation
    const bookingForm = document.querySelector('.booking-form form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            const checkIn = new Date(this.querySelector('input[name="check_in"]').value);
            const checkOut = new Date(this.querySelector('input[name="check_out"]').value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (checkIn < today) {
                alert('Check-in date cannot be in the past');
                e.preventDefault();
                return false;
            }
            
            if (checkOut <= checkIn) {
                alert('Check-out date must be after check-in date');
                e.preventDefault();
                return false;
            }
            
            const days = (checkOut - checkIn) / (1000 * 60 * 60 * 24);
            if (days > 30) {
                if (!confirm('You are booking for more than 30 days. Continue?')) {
                    e.preventDefault();
                    return false;
                }
            }
        });
    }
    
});