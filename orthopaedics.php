<?php
include 'includes/header.php';

// Database connection
$database = new Database();
$conn = $database->getConnection();

// Get orthopaedics doctors
$doctors = [];
try {
    $query = "SELECT * FROM doctors WHERE department = 'orthopaedics' AND status = 'active'";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($doctors)) {
        $doctors = [
            [
                'id' => 1,
                'name' => 'Dr. Rajesh Kumar',
                'specialization' => 'Joint Replacement Specialist',
                'qualification' => 'MS Ortho, Fellowship in Joint Replacement',
                'experience' => '12 years experience'
            ],
            [
                'id' => 2,
                'name' => 'Dr. Sunil Verma',
                'specialization' => 'Spine Surgery Specialist',
                'qualification' => 'MS Ortho, Fellowship in Spine Surgery',
                'experience' => '10 years experience'
            ],
            [
                'id' => 3,
                'name' => 'Dr. Anjali Singh',
                'specialization' => 'Sports Injury Specialist',
                'qualification' => 'MS Ortho, Sports Medicine',
                'experience' => '8 years experience'
            ]
        ];
    }
} catch (PDOException $e) {
    $doctors = [
        [
            'name' => 'Dr. Rajesh Kumar',
            'specialization' => 'Joint Replacement Specialist',
            'experience' => '12 years experience'
        ],
        [
            'name' => 'Dr. Sunil Verma', 
            'specialization' => 'Spine Surgery Specialist',
            'experience' => '10 years experience'
        ],
        [
            'name' => 'Dr. Anjali Singh',
            'specialization' => 'Sports Injury Specialist', 
            'experience' => '8 years experience'
        ]
    ];
}

$timeSlots = [
    'morning' => ['09:00 AM', '10:00 AM', '11:00 AM'],
    'afternoon' => ['02:00 PM', '03:00 PM', '04:00 PM'],
    'evening' => ['06:00 PM', '07:00 PM']
];
?>

<div class="container py-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="departments.php">Departments</a></li>
            <li class="breadcrumb-item active">Orthopaedics</li>
        </ol>
    </nav>

    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-bone fa-3x text-primary me-3"></i>
                <div>
                    <h1 class="display-5 fw-bold text-primary mb-1">Orthopaedics</h1>
                    <p class="lead text-muted mb-0">Comprehensive bone and joint care with advanced surgical and non-surgical treatments.</p>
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
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Orthopaedic Services</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Joint Replacement Surgery</strong>
                                    <p class="text-muted small mb-0">Hip, Knee, Shoulder Replacement</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Arthroscopic Surgery</strong>
                                    <p class="text-muted small mb-0">Minimally invasive joint surgery</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Spinal Surgery</strong>
                                    <p class="text-muted small mb-0">Disc replacement & spinal fusion</p>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Fracture Treatment</strong>
                                    <p class="text-muted small mb-0">Complex fracture management</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Sports Injury Management</strong>
                                    <p class="text-muted small mb-0">Athlete care & rehabilitation</p>
                                </li>
                                <li class="mb-3">
                                    <i class="fas fa-check text-success me-2"></i>
                                    <strong>Pediatric Orthopaedics</strong>
                                    <p class="text-muted small mb-0">Children bone & joint care</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-user-md me-2"></i>Our Orthopaedic Surgeons</h5>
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
                                    <?php if (isset($doctor['experience'])): ?>
                                    <p class="text-muted small mb-3">
                                        <i class="fas fa-briefcase me-1"></i>
                                        <?php echo $doctor['experience']; ?>
                                    </p>
                                    <?php endif; ?>
                                    <button class="btn btn-outline-primary btn-sm w-100" onclick="showDoctorTimeSlots('<?php echo $doctor['name']; ?>', 'orthopaedics')">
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
                    <a href="book-appointment.php?department=orthopaedics" class="btn btn-success btn-lg w-100 mb-2">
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
                                <div class="time-slot available" onclick="quickBookSlot('<?php echo $slot; ?>', 'orthopaedics')">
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

<script>
function showDoctorTimeSlots(doctorName, department) {
    const slots = ['09:00 AM', '11:00 AM', '03:00 PM', '06:00 PM'];
    let slotsHTML = '<div class="row g-2">';
    slots.forEach(slot => {
        slotsHTML += `
            <div class="col-6">
                <div class="time-slot available" onclick="bookWithDoctorTime('${doctorName}', '${slot}', '${department}')">
                    <small>${slot}</small>
                </div>
            </div>
        `;
    });
    slotsHTML += '</div>';
    
    Swal.fire({
        title: `${doctorName}'s Available Slots`,
        html: slotsHTML,
        icon: 'info'
    });
}

function quickBookSlot(timeSlot, department) {
    window.location.href = `book-appointment.php?department=${department}&time=${encodeURIComponent(timeSlot)}`;
}

function bookWithDoctorTime(doctorName, timeSlot, department) {
    window.location.href = `book-appointment.php?department=${department}&doctor=${encodeURIComponent(doctorName)}&time=${encodeURIComponent(timeSlot)}`;
}
</script>

<style>
.availability-card { border-left: 4px solid #007bff; }
.doctor-card { transition: all 0.3s ease; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.doctor-card:hover { transform: translateY(-5px); box-shadow: 0 5px 20px rgba(0,0,0,0.15); }
.time-slot { padding: 8px 12px; border: 2px solid #28a745; border-radius: 8px; text-align: center; background-color: #f8fff9; transition: all 0.3s ease; cursor: pointer; }
.time-slot:hover { background-color: #e8f5e8; transform: translateY(-2px); }
</style>

<?php include 'includes/footer.php'; ?>