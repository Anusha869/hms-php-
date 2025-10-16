<?php
include 'includes/header.php';

// Get department from URL
$department = $_GET['dept'] ?? '';

// Department data
$departmentData = [
    'orthopaedics' => [
        'name' => 'Orthopaedics',
        'icon' => 'fas fa-bone',
        'description' => 'Comprehensive bone and joint care with advanced surgical and non-surgical treatments including joint replacement, arthroscopy, and fracture management.',
        'full_description' => 'Our Orthopaedics department specializes in the diagnosis, treatment, and prevention of disorders of the bones, joints, ligaments, tendons, and muscles. We offer comprehensive care for all orthopaedic conditions using state-of-the-art technology and minimally invasive techniques.',
        'services' => [
            'Joint Replacement Surgery (Hip, Knee, Shoulder)',
            'Arthroscopic Surgery',
            'Fracture Treatment & Trauma Care',
            'Sports Injury Management',
            'Spinal Surgery',
            'Pediatric Orthopaedics',
            'Orthopaedic Oncology'
        ],
        'doctors_count' => 3,
        'next_available' => 'Tomorrow',
        'emergency_services' => true,
        'opd_timings' => 'Mon-Sat: 9:00 AM - 6:00 PM',
        'contact_email' => 'orthopaedics@hms.com'
    ],
    'oral_surgery' => [
        'name' => 'Oral & Maxillofacial Surgery',
        'icon' => 'fas fa-tooth',
        'description' => 'Advanced surgical procedures for face, jaw, and oral structures including dental implants, jaw surgery, and facial trauma repair.',
        'full_description' => 'Our Oral & Maxillofacial Surgery department provides comprehensive surgical care for conditions affecting the mouth, jaws, face, and neck. Our team of highly skilled surgeons uses advanced techniques to ensure optimal outcomes.',
        'services' => [
            'Dental Implants',
            'Jaw Surgery (Orthognathic)',
            'Facial Trauma Repair',
            'Oral Pathology',
            'TMJ Disorders',
            'Cleft Lip & Palate Surgery',
            'Cosmetic Facial Surgery'
        ],
        'doctors_count' => 2,
        'next_available' => 'Today',
        'emergency_services' => true,
        'opd_timings' => 'Mon-Sat: 8:00 AM - 5:00 PM',
        'contact_email' => 'oralsurgery@hms.com'
    ],
    'neurosurgery' => [
        'name' => 'Neurosurgery',
        'icon' => 'fas fa-brain',
        'description' => 'Specialized care for brain, spine, and nervous system disorders including brain tumor surgery and spinal procedures.',
        'full_description' => 'Our Neurosurgery department provides comprehensive care for disorders of the brain, spine, and nervous system. We utilize advanced technology including neuro-navigation and intraoperative monitoring for precise surgical outcomes.',
        'services' => [
            'Brain Tumor Surgery',
            'Spinal Surgery & Disc Replacement',
            'Head Injury Management',
            'Neurovascular Surgery',
            'Pediatric Neurosurgery',
            'Functional Neurosurgery',
            'Minimally Invasive Spine Surgery'
        ],
        'doctors_count' => 2,
        'next_available' => 'Tomorrow',
        'emergency_services' => true,
        'opd_timings' => 'Mon-Fri: 9:00 AM - 5:00 PM',
        'contact_email' => 'neurosurgery@hms.com'
    ],
    'plastic_surgery' => [
        'name' => 'Plastic Surgery',
        'icon' => 'fas fa-hand-holding-medical',
        'description' => 'Reconstructive and cosmetic surgical procedures including burn treatment and microsurgery.',
        'full_description' => 'Our Plastic Surgery department offers both reconstructive and cosmetic procedures to restore form and function. We specialize in microsurgery, hand surgery, and complex reconstruction following trauma or cancer surgery.',
        'services' => [
            'Reconstructive Surgery',
            'Cosmetic Procedures',
            'Burn Treatment & Reconstruction',
            'Microsurgery',
            'Hand Surgery',
            'Craniofacial Surgery',
            'Skin Cancer Surgery'
        ],
        'doctors_count' => 1,
        'next_available' => 'Monday',
        'emergency_services' => true,
        'opd_timings' => 'Tue-Sat: 10:00 AM - 4:00 PM',
        'contact_email' => 'plasticsurgery@hms.com'
    ],
    'physiotherapy' => [
        'name' => 'Physiotherapy',
        'icon' => 'fas fa-wheelchair',
        'description' => 'Comprehensive rehabilitation and physical therapy services including post-surgical rehab and sports injury management.',
        'full_description' => 'Our Physiotherapy department provides comprehensive rehabilitation services to help patients regain mobility, reduce pain, and improve quality of life. We offer personalized treatment plans and home visit services.',
        'services' => [
            'Post-Surgical Rehabilitation',
            'Sports Physiotherapy',
            'Pain Management',
            'Neurological Rehabilitation',
            'Pediatric Physiotherapy',
            'Geriatric Care',
            'Home Visits Available'
        ],
        'doctors_count' => 4,
        'next_available' => 'Today',
        'emergency_services' => false,
        'opd_timings' => 'Mon-Sun: 7:00 AM - 8:00 PM',
        'contact_email' => 'physiotherapy@hms.com'
    ],
    'general_medicine' => [
        'name' => 'General Medicine',
        'icon' => 'fas fa-stethoscope',
        'description' => 'Comprehensive medical care for various health conditions including chronic disease management and preventive healthcare.',
        'full_description' => 'Our General Medicine department provides comprehensive primary care for adults, focusing on prevention, diagnosis, and treatment of a wide range of medical conditions. We coordinate care with specialists when needed.',
        'services' => [
            'Chronic Disease Management',
            'Preventive Healthcare',
            'Health Check-ups',
            'Multi-specialty Consultations',
            'Acute Illness Care',
            'Vaccinations',
            'Executive Health Programs'
        ],
        'doctors_count' => 5,
        'next_available' => 'Today',
        'emergency_services' => true,
        'opd_timings' => 'Mon-Sun: 8:00 AM - 8:00 PM',
        'contact_email' => 'generalmedicine@hms.com'
    ]
];

// Check if department exists
if (!array_key_exists($department, $departmentData)) {
    header('Location: departments.php');
    exit;
}

$dept = $departmentData[$department];
?>

<div class="container py-5">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item"><a href="departments.php">Departments</a></li>
            <li class="breadcrumb-item active"><?php echo $dept['name']; ?></li>
        </ol>
    </nav>

    <!-- Department Header -->
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <div class="d-flex align-items-center mb-3">
                <i class="<?php echo $dept['icon']; ?> fa-3x text-primary me-3"></i>
                <div>
                    <h1 class="display-5 fw-bold text-primary mb-1"><?php echo $dept['name']; ?></h1>
                    <p class="lead text-muted mb-0"><?php echo $dept['description']; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="availability-card bg-light p-3 rounded">
                <div class="row text-center">
                    <div class="col-6">
                        <h4 class="text-primary mb-1"><?php echo $dept['doctors_count']; ?></h4>
                        <small class="text-muted">Doctors</small>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success mb-1"><?php echo $dept['next_available']; ?></h4>
                        <small class="text-muted">Next Available</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Department Overview -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Department Overview</h5>
                </div>
                <div class="card-body">
                    <p class="card-text"><?php echo $dept['full_description']; ?></p>
                    
                    <!-- Services -->
                    <h6 class="mt-4 mb-3 text-primary"><i class="fas fa-list me-2"></i>Services Offered</h6>
                    <div class="row">
                        <?php foreach (array_chunk($dept['services'], ceil(count($dept['services']) / 2)) as $serviceColumn): ?>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <?php foreach ($serviceColumn as $service): ?>
                                        <li class="mb-2">
                                            <i class="fas fa-check text-success me-2"></i>
                                            <?php echo $service; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Department Information -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-clock me-2"></i>OPD Timings</h6>
                        </div>
                        <div class="card-body text-center">
                            <h4 class="text-primary"><?php echo $dept['opd_timings']; ?></h4>
                            <?php if ($dept['emergency_services']): ?>
                                <span class="badge bg-success mt-2">24/7 Emergency Services</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-envelope me-2"></i>Contact Information</h6>
                        </div>
                        <div class="card-body text-center">
                            <p class="mb-2">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                <?php echo $dept['contact_email']; ?>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-phone text-primary me-2"></i>
                                +1 (555) 123-4567
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar - Quick Actions -->
        <div class="col-lg-4">
            <!-- Quick Appointment -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white text-center">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Book Appointment</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text">Schedule your consultation with our specialist doctors</p>
                    <a href="book-appointment.php?department=<?php echo $department; ?>" class="btn btn-success btn-lg w-100 mb-2">
                        <i class="fas fa-calendar-plus me-2"></i>Book Now
                    </a>
                    <small class="text-muted">Next available: <?php echo $dept['next_available']; ?></small>
                </div>
            </div>

            <!-- Emergency Services -->
            <?php if ($dept['emergency_services']): ?>
            <div class="card mb-4">
                <div class="card-header bg-danger text-white text-center">
                    <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Emergency Care</h5>
                </div>
                <div class="card-body text-center">
                    <p class="card-text">24/7 emergency services available</p>
                    <a href="ambulances.php" class="btn btn-danger w-100 mb-2">
                        <i class="fas fa-ambulance me-2"></i>Emergency Ambulance
                    </a>
                    <a href="book-appointment.php?emergency=1&department=<?php echo $department; ?>" class="btn btn-warning w-100">
                        <i class="fas fa-first-aid me-2"></i>Emergency Appointment
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Related Services -->
            <div class="card">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0"><i class="fas fa-link me-2"></i>Related Services</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <a href="physiotherapy.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-wheelchair me-2"></i>Physiotherapy Services
                        </a>
                        <a href="diagnostics.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-x-ray me-2"></i>Diagnostic Services
                        </a>
                        <a href="emergency.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-ambulance me-2"></i>Emergency Department
                        </a>
                        <a href="contact.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-map-marker-alt me-2"></i>Location & Directions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Call to Action -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body text-center py-5">
                    <h3 class="mb-3">Ready to Schedule Your Visit?</h3>
                    <p class="lead mb-4">Book your appointment today and take the first step towards better health</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="book-appointment.php?department=<?php echo $department; ?>" class="btn btn-light btn-lg">
                            <i class="fas fa-calendar-check me-2"></i>Book Appointment
                        </a>
                        <a href="contact.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-phone me-2"></i>Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.breadcrumb {
    background-color: transparent;
    padding: 0;
}

.availability-card {
    border-left: 4px solid #007bff;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 25px rgba(0,0,0,0.15);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.list-group-item {
    border: none;
    padding: 1rem 1.25rem;
    transition: all 0.3s ease;
}

.list-group-item:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.btn {
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add loading state to appointment buttons
    const appointmentButtons = document.querySelectorAll('a[href*="book-appointment"]');
    appointmentButtons.forEach(button => {
        button.addEventListener('click', function() {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
            this.disabled = true;
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.disabled = false;
            }, 3000);
        });
    });

    // Animation for cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('animate__animated', 'animate__fadeInUp');
    });
});
</script>

<?php include 'includes/footer.php'; ?>