<?php 
include 'includes/header.php';
require_once 'config/database.php';

// Fetch doctors from database
$database = new Database();
$db = $database->getConnection();

$doctors = [];
try {
    $query = "SELECT * FROM doctors WHERE status = 'active' ORDER BY name LIMIT 6";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If database fails, use sample data
    $doctors = [
        [
            'id' => 1,
            'name' => 'Dr. Robin Mehta',
            'specialization' => 'Sports Injury Specialist',
            'qualification' => 'MPT, PhD in Sports Medicine',
            'experience' => '8 years experience'
        ],
        [
            'id' => 2,
            'name' => 'Dr. Priya Sharma',
            'specialization' => 'Orthopedic Rehabilitation',
            'qualification' => 'MPT, Certified Orthopedic Specialist',
            'experience' => '6 years experience'
        ],
        [
            'id' => 3,
            'name' => 'Dr. Ankit Verma',
            'specialization' => 'Neurological Rehabilitation',
            'qualification' => 'MPT, NDT Certified',
            'experience' => '7 years experience'
        ]
    ];
}
?>

<!-- Hero Section -->
<section class="hero bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold">Quality Healthcare Services</h1>
                <p class="lead">Comprehensive medical care with state-of-the-art facilities and expert doctors.</p>
                <div class="mt-4">
                    <a href="appointment.php" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-calendar-check me-2"></i>Book Appointment
                    </a>
                    <a href="doctors.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-user-md me-2"></i>View All Doctors
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Hospital" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Departments Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Departments</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 department-card">
                    <div class="card-body text-center">
                        <i class="fas fa-bone fa-3x text-primary mb-3"></i>
                        <h5>Orthopaedics</h5>
                        <p>Bone and joint care with advanced treatment options.</p>
                        <a href="department.php?dept=orthopaedics" class="btn btn-outline-primary btn-sm">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 department-card">
                    <div class="card-body text-center">
                        <i class="fas fa-tooth fa-3x text-primary mb-3"></i>
                        <h5>Oral Maxillofacial Surgery</h5>
                        <p>Comprehensive oral and facial surgical procedures.</p>
                        <a href="department.php?dept=oral-surgery" class="btn btn-outline-primary btn-sm">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 department-card">
                    <div class="card-body text-center">
                        <i class="fas fa-brain fa-3x text-primary mb-3"></i>
                        <h5>Neurosurgery</h5>
                        <p>Advanced neurological care and surgical interventions.</p>
                        <a href="department.php?dept=neurosurgery" class="btn btn-outline-primary btn-sm">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Doctors Section -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row mb-5">
            <div class="col-md-8 mx-auto text-center">
                <h2 class="mb-3">Our Expert Doctors</h2>
                <p class="lead">Meet our team of highly qualified and experienced healthcare professionals</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php if (!empty($doctors)): ?>
                <?php foreach ($doctors as $doctor): ?>
                <div class="col-md-4 mb-4">
                    <div class="card doctor-card h-100">
                        <div class="card-body text-center">
                            <div class="doctor-avatar mb-3 mx-auto">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <h5 class="card-title"><?php echo htmlspecialchars($doctor['name']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-primary"><?php echo htmlspecialchars($doctor['specialization']); ?></h6>
                            <p class="card-text text-muted small mb-2">
                                <i class="fas fa-graduation-cap me-1"></i>
                                <?php echo htmlspecialchars($doctor['qualification']); ?>
                            </p>
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-briefcase me-1"></i>
                                <?php echo htmlspecialchars($doctor['experience']); ?>
                            </p>
                            <div class="doctor-actions">
                                <a href="appointment.php?doctor=<?php echo $doctor['id']; ?>" class="btn btn-primary btn-sm me-2">
                                    <i class="fas fa-calendar-check me-1"></i>Book Appointment
                                </a>
                                <a href="doctor-profile.php?id=<?php echo $doctor['id']; ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No doctors available at the moment. Please check back later.
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="doctors.php" class="btn btn-primary btn-lg">
                <i class="fas fa-users me-2"></i>View All Doctors
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-primary">50+</h3>
                    <p class="text-muted">Expert Doctors</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-primary">10+</h3>
                    <p class="text-muted">Departments</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-primary">24/7</h3>
                    <p class="text-muted">Emergency Service</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-primary">5000+</h3>
                    <p class="text-muted">Happy Patients</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Emergency Services -->
<section class="bg-danger text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <h2 class="mb-4">Emergency Services Available 24/7</h2>
                <p class="lead mb-4">Immediate medical attention for trauma, fractures, and head injuries.</p>
                <div class="mt-4">
                    <a href="ambulances.php" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-ambulance me-2"></i>Book Ambulance
                    </a>
                    <a href="appointment.php?emergency=1" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-calendar-check me-2"></i>Emergency Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hero {
    background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
}

.department-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.department-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.doctor-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.doctor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.doctor-avatar {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}

.stat-item {
    padding: 20px;
}

.stat-item h3 {
    margin-bottom: 10px;
}

.bg-danger {
    background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%) !important;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.doctor-actions {
    margin-top: 15px;
}

.doctor-actions .btn {
    font-size: 12px;
    padding: 6px 12px;
}
</style>

<?php include 'includes/footer.php'; ?>