<?php
include 'includes/header.php';

$database = new Database();
$conn = $database->getConnection();

$doctors = [];
try {
    $query = "SELECT * FROM doctors WHERE department = 'general_medicine' AND status = 'active'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($doctors)) {
        $doctors = [
            [
                'name' => 'Dr. Anjali Singh',
                'specialization' => 'Internal Medicine',
                'experience' => '10 years experience'
            ],
            [
                'name' => 'Dr. Rajiv Mehta',
                'specialization' => 'Family Medicine',
                'experience' => '8 years experience'
            ],
            [
                'name' => 'Dr. Preeti Joshi',
                'specialization' => 'Geriatric Medicine',
                'experience' => '12 years experience'
            ],
            [
                'name' => 'Dr. Sameer Khan',
                'specialization' => 'Preventive Healthcare',
                'experience' => '7 years experience'
            ],
            [
                'name' => 'Dr. Nisha Reddy',
                'specialization' => 'Chronic Disease Management',
                'experience' => '9 years experience'
            ]
        ];
    }
} catch (PDOException $e) {
    $doctors = [
        ['name' => 'Dr. Anjali Singh', 'specialization' => 'Internal Medicine', 'experience' => '10 years'],
        ['name' => 'Dr. Rajiv Mehta', 'specialization' => 'Family Medicine', 'experience' => '8 years'],
        ['name' => 'Dr. Preeti Joshi', 'specialization' => 'Geriatric Medicine', 'experience' => '12 years'],
        ['name' => 'Dr. Sameer Khan', 'specialization' => 'Preventive Healthcare', 'experience' => '7 years'],
        ['name' => 'Dr. Nisha Reddy', 'specialization' => 'Chronic Disease Management', 'experience' => '9 years']
    ];
}

$timeSlots = [
    'morning' => ['08:00 AM', '09:00 AM', '10:00 AM', '11:00 AM', '12:00 PM'],
    'afternoon' => ['02:00 PM', '03:00 PM', '04:00 PM', '05:00 PM'],
    'evening' => ['06:00 PM', '07:00 PM', '08:00 PM']
];
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="departments.php">Departments</a></li>
            <li class="breadcrumb-item active">General Medicine</li>
        </ol>
    </nav>

    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-stethoscope fa-3x text-primary me-3"></i>
                <div>
                    <h1 class="display-5 fw-bold text-primary mb-1">General Medicine</h1>
                    <p class="lead text-muted mb-0">Comprehensive medical care for various health conditions.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="availability-card bg-light p-3 rounded">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary mb-1"><?php echo count($doctors); ?></h4>
                        <small class="text-muted">Doctors</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-1">Today</h4>
                        <small class="text-muted">Next Available</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>General Medicine Services</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Chronic Disease Management</strong>
                                    <p class="text-muted small mb-0">Diabetes, Hypertension, Heart disease</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Preventive Healthcare</strong>
                                    <p class="text-muted small mb-0">Health screenings & vaccinations</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Acute Illness Care</strong>
                                    <p class="text-muted small mb-0">Infections, fevers, minor injuries</p>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Health Check-ups</strong>
                                    <p class="text-muted small mb-0">Comprehensive medical examinations</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Multi-specialty Consultations</strong>
                                    <p class="text-muted small mb-0">Coordinated care with specialists</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Executive Health Programs</strong>
                                    <p class="text-muted small mb-0">Corporate health packages</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-user-md me-2"></i>Our General Physicians</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <?php foreach ($doctors as $doctor): ?>
                        <div class="col-md-6">
                            <div class="doctor-card card h-100">
                                <div class="card-body text-center">
                                    <div class="doctor-avatar mb-3">
                                        <i class="fas fa-user-md fa-3x text-primary"></i>
                                    </div>
                                    <h6 class="card-title mb-1"><?php echo $doctor['name']; ?></h6>
                                    <p class="text-primary small mb-2"><?php echo $doctor['specialization']; ?></p>
                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-briefcase me-1"></i>
                                        <?php echo $doctor['experience']; ?>
                                    </p>
                                    <button class="btn btn-outline-primary btn-sm w-100" onclick="showDoctorTimeSlots('<?php echo $doctor['name']; ?>', 'general_medicine')">
                                        <i class="fas fa-calendar me-1"></i>View Availability
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Book Consultation</h5>
                </div>
                <div class="card-body text-center">
                    <a href="book-appointment.php?department=general_medicine" class="btn btn-success btn-lg w-100 mb-2">
                        <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                    </a>
                    <small class="text-muted">Available Today</small>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Available Slots Today</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($timeSlots as $session => $slots): ?>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-2"><strong><?php echo ucfirst($session); ?></strong></small>
                        <div class="row g-2">
                            <?php foreach ($slots as $slot): ?>
                            <div class="col-6">
                                <div class="time-slot available" onclick="quickBookSlot('<?php echo $slot; ?>', 'general_medicine')">
                                    <small><?php echo $slot; ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/department-scripts.js"></script>
<style><?php include 'css/department-styles.css'; ?></style>
<?php include 'includes/footer.php'; ?>