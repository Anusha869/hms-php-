<?php
include 'includes/header.php';

// Get department from URL
$department = $_GET['department'] ?? '';
$doctor = $_GET['doctor'] ?? '';
$time = $_GET['time'] ?? '';

// Department names mapping
$departmentNames = [
    'orthopaedics' => 'Orthopaedics',
    'oral_surgery' => 'Oral & Maxillofacial Surgery',
    'neurosurgery' => 'Neurosurgery',
    'plastic_surgery' => 'Plastic Surgery',
    'physiotherapy' => 'Physiotherapy',
    'general_medicine' => 'General Medicine'
];

$departmentName = $departmentNames[$department] ?? 'Medical Department';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center py-4">
                    <h1 class="h3 mb-0"><i class="fas fa-calendar-plus me-2"></i>Book Appointment</h1>
                    <p class="mb-0 mt-2"><?php echo $departmentName; ?></p>
                </div>
                <div class="card-body p-4">
                    <?php if ($department): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Booking appointment for <strong><?php echo $departmentName; ?></strong>
                        <?php if ($doctor): ?> with <strong><?php echo $doctor; ?></strong><?php endif; ?>
                        <?php if ($time): ?> at <strong><?php echo $time; ?></strong><?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <form id="appointmentForm" method="POST" action="process-appointment.php">
                        <input type="hidden" name="department" value="<?php echo $department; ?>">
                        <input type="hidden" name="doctor" value="<?php echo $doctor; ?>">
                        <input type="hidden" name="preferred_time" value="<?php echo $time; ?>">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Preferred Date *</label>
                                    <input type="date" name="appointment_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Preferred Time *</label>
                                    <select name="appointment_time" class="form-select" required>
                                        <option value="">Select Time</option>
                                        <option value="09:00" <?php echo $time === '09:00 AM' ? 'selected' : ''; ?>>09:00 AM</option>
                                        <option value="10:00" <?php echo $time === '10:00 AM' ? 'selected' : ''; ?>>10:00 AM</option>
                                        <option value="11:00" <?php echo $time === '11:00 AM' ? 'selected' : ''; ?>>11:00 AM</option>
                                        <option value="12:00" <?php echo $time === '12:00 PM' ? 'selected' : ''; ?>>12:00 PM</option>
                                        <option value="14:00" <?php echo $time === '02:00 PM' ? 'selected' : ''; ?>>02:00 PM</option>
                                        <option value="15:00" <?php echo $time === '03:00 PM' ? 'selected' : ''; ?>>03:00 PM</option>
                                        <option value="16:00" <?php echo $time === '04:00 PM' ? 'selected' : ''; ?>>04:00 PM</option>
                                        <option value="17:00" <?php echo $time === '05:00 PM' ? 'selected' : ''; ?>>05:00 PM</option>
                                        <option value="18:00" <?php echo $time === '06:00 PM' ? 'selected' : ''; ?>>06:00 PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Medical Concern</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="Brief description of your medical concern..."></textarea>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the terms and conditions
                            </label>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-calendar-check me-2"></i>Confirm Appointment
                            </button>
                            <a href="book-appointment.php" class="btn btn-outline-secondary btn-lg ms-2">
                                <i class="fas fa-arrow-left me-2"></i>Back
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('appointmentForm');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // Add loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Booking...';
        submitBtn.disabled = true;
        
        // Simulate form submission
        setTimeout(() => {
            // Show success message
            Swal.fire({
                title: 'Appointment Booked!',
                text: 'Your appointment has been successfully booked. We will send you a confirmation email shortly.',
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                // Redirect to home or appointments page
                window.location.href = 'index.php';
            });
        }, 2000);
    });
    
    // Set minimum date to today
    const dateInput = document.querySelector('input[name="appointment_date"]');
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;
});
</script>

<style>
.card {
    border: none;
    border-radius: 15px;
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

.btn {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}
</style>

<?php include 'includes/footer.php'; ?>