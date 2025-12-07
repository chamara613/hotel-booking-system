// Form validation
document.addEventListener('DOMContentLoaded', function() {
    
    // Date validation for booking
    const checkInInput = document.querySelector('input[name="check_in"]');
    const checkOutInput = document.querySelector('input[name="check_out"]');
    
    if (checkInInput && checkOutInput) {
        checkInInput.addEventListener('change', function() {
            const checkIn = new Date(this.value);
            const nextDay = new Date(checkIn);
            nextDay.setDate(nextDay.getDate() + 1);
            
            checkOutInput.min = nextDay.toISOString().split('T')[0];
            
            if (checkOutInput.value && new Date(checkOutInput.value) <= checkIn) {
                checkOutInput.value = '';
            }
        });
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('.btn-danger');
    deleteButtons.forEach(button => {
        if (button.textContent.includes('Delete')) {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this?')) {
                    e.preventDefault();
                }
            });
        }
    });
    
});

// Calculate total price dynamically
function calculatePrice() {
    const checkIn = document.querySelector('input[name="check_in"]');
    const checkOut = document.querySelector('input[name="check_out"]');
    const pricePerNight = document.getElementById('price-per-night');
    const totalPrice = document.getElementById('total-price');
    
    if (checkIn && checkOut && pricePerNight && totalPrice) {
        if (checkIn.value && checkOut.value) {
            const date1 = new Date(checkIn.value);
            const date2 = new Date(checkOut.value);
            const days = Math.ceil((date2 - date1) / (1000 * 60 * 60 * 24));
            
            if (days > 0) {
                const price = parseFloat(pricePerNight.textContent);
                totalPrice.textContent = (price * days).toFixed(2);
            }
        }
    }
}
// Confirm cancellation
document.addEventListener('DOMContentLoaded', function() {
    const cancelButtons = document.querySelectorAll('button[name="cancel_booking"]');
    
    cancelButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const confirmed = confirm('Are you sure you want to cancel this booking? This action cannot be undone.');
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });
});