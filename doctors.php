<?php
include 'includes/header.php';
require_once 'config/database.php';

// Fetch all doctors from database
$database = new Database();
$db = $database->getConnection();

$doctors = [];
try {
    $query = "SELECT * FROM doctors WHERE status = 'active' ORDER BY name";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Unable to load doctors at the moment. Please try again later.";
}
?>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active">Our Doctors</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-8 mx-auto text-center">
            <h1 class="display-4 fw-bold text-primary mb-3">Our Medical Team</h1>
            <p class="lead">Meet our team of highly qualified and experienced healthcare professionals dedicated to your well-being.</p>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="searchDoctors" placeholder="Search doctors by name or specialization...">
                        </div>
                        <div class="col-md-4">
                            <select class="form-select" id="filterSpecialization">
                                <option value="">All Specializations</option>
                                <option value="Sports Injury Specialist">Sports Injury</option>
                                <option value="Orthopedic Rehabilitation">Orthopedic</option>
                                <option value="Neurological Rehabilitation">Neurological</option>
                                <option value="Pediatric Physiotherapy">Pediatric</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" onclick="filterDoctors()">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Doctors Grid -->
    <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <?php echo $error; ?>
        </div>
    <?php elseif (empty($doctors)): ?>
        <div class="text-center py-5">
            <i class="fas fa-user-md fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No Doctors Available</h4>
            <p class="text-muted">Please check back later or contact administration.</p>
        </div>
    <?php else: ?>
        <div class="row g-4" id="doctorsGrid">
            <?php foreach ($doctors as $doctor): ?>
            <div class="col-lg-4 col-md-6 doctor-item" data-name="<?php echo strtolower($doctor['name']); ?>" data-specialization="<?php echo strtolower($doctor['specialization']); ?>">
                <div class="card doctor-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="doctor-avatar mb-3 mx-auto">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <h5 class="card-title fw-bold"><?php echo htmlspecialchars($doctor['name']); ?></h5>
                        <h6 class="card-subtitle mb-2 text-primary"><?php echo htmlspecialchars($doctor['specialization']); ?></h6>
                        
                        <?php if (!empty($doctor['qualification'])): ?>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-graduation-cap me-1"></i>
                            <?php echo htmlspecialchars($doctor['qualification']); ?>
                        </p>
                        <?php endif; ?>
                        
                        <?php if (!empty($doctor['experience'])): ?>
                        <p class="card-text text-muted small mb-3">
                            <i class="fas fa-briefcase me-1"></i>
                            <?php echo htmlspecialchars($doctor['experience']); ?>
                        </p>
                        <?php endif; ?>

                        <?php if (!empty($doctor['available_days'])): ?>
                        <div class="availability mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Available: <?php echo htmlspecialchars($doctor['available_days']); ?>
                            </small>
                        </div>
                        <?php endif; ?>

                        <div class="doctor-actions">
                            <a href="appointment.php?doctor=<?php echo $doctor['id']; ?>" class="btn btn-primary btn-sm me-2">
                                <i class="fas fa-calendar-check me-1"></i>Book Appointment
                            </a>
                            <button class="btn btn-outline-primary btn-sm" onclick="viewDoctorDetails(<?php echo $doctor['id']; ?>)">
                                <i class="fas fa-eye me-1"></i>View Profile
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.doctor-card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
}

.doctor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
}

.doctor-avatar {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 32px;
}

.breadcrumb {
    background-color: transparent;
    padding: 0;
}

.doctor-actions .btn {
    font-size: 12px;
    padding: 8px 16px;
}

.availability {
    border-top: 1px solid #eee;
    padding-top: 10px;
}
</style>

<script>
function filterDoctors() {
    const searchTerm = document.getElementById('searchDoctors').value.toLowerCase();
    const specialization = document.getElementById('filterSpecialization').value.toLowerCase();
    const doctorItems = document.querySelectorAll('.doctor-item');
    
    doctorItems.forEach(item => {
        const name = item.getAttribute('data-name');
        const docSpecialization = item.getAttribute('data-specialization');
        
        const matchesSearch = name.includes(searchTerm) || docSpecialization.includes(searchTerm);
        const matchesSpecialization = !specialization || docSpecialization.includes(specialization);
        
        if (matchesSearch && matchesSpecialization) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function viewDoctorDetails(doctorId) {
    window.location.href = 'doctor-profile.php?id=' + doctorId;
}

// Add real-time search
document.getElementById('searchDoctors').addEventListener('input', filterDoctors);
document.getElementById('filterSpecialization').addEventListener('change', filterDoctors);
</script>

<?php include 'includes/footer.php'; ?>