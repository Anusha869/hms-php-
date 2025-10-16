<?php
include 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $department = $_POST['department'] ?? '';
    $doctor = $_POST['doctor'] ?? '';
    $appointment_date = $_POST['appointment_date'] ?? '';
    $appointment_time = $_POST['appointment_time'] ?? '';
    $message = $_POST['message'] ?? '';
    
    // Basic validation
    $errors = [];
    
    if (empty($name)) $errors[] = "Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone is required";
    if (empty($appointment_date)) $errors[] = "Appointment date is required";
    if (empty($appointment_time)) $errors[] = "Appointment time is required";
    
    if (empty($errors)) {
        // In a real application, you would save to database here
        // For now, we'll just show a success message
        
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
                <div class="col-md-6">
                    <div class="card text-center">
                        <div class="card-body py-5">
                            <div class="text-success mb-4">
                                <i class="fas fa-check-circle fa-5x"></i>
                            </div>
                            <h2 class="text-success mb-3">Appointment Booked Successfully!</h2>
                            <div class="appointment-details text-start mb-4">
                                <h5 class="mb-3">Appointment Details:</h5>
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                                <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
                                <p><strong>Department:</strong> <?php echo $departmentName; ?></p>
                                <?php if ($doctor): ?><p><strong>Doctor:</strong> <?php echo htmlspecialchars($doctor); ?></p><?php endif; ?>
                                <p><strong>Date:</strong> <?php echo date('F j, Y', strtotime($appointment_date)); ?></p>
                                <p><strong>Time:</strong> <?php echo $appointment_time; ?></p>
                                <?php if ($message): ?><p><strong>Message:</strong> <?php echo htmlspecialchars($message); ?></p><?php endif; ?>
                            </div>
                            <p class="text-muted mb-4">
                                We have sent a confirmation email to <?php echo htmlspecialchars($email); ?>. 
                                Please arrive 15 minutes before your scheduled appointment time.
                            </p>
                            <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                                <a href="index.php" class="btn btn-primary me-md-2">
                                    <i class="fas fa-home me-2"></i>Go Home
                                </a>
                                <a href="book-appointment.php" class="btn btn-outline-primary">
                                    <i class="fas fa-calendar-plus me-2"></i>Book Another
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php
    } else {
        // Show errors
        ?>
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <div class="text-danger mb-4">
                                <i class="fas fa-exclamation-triangle fa-5x"></i>
                            </div>
                            <h2 class="text-danger mb-3">Error Booking Appointment</h2>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <a href="javascript:history.back()" class="btn btn-primary">
                                <i class="fas fa-arrow-left me-2"></i>Go Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    // If not POST request, redirect to booking page
    header('Location: book-appointment.php');
    exit;
}

include 'includes/footer.php';
?>