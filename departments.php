<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h1 class="h3 mb-0"><i class="fas fa-calendar-check me-2"></i>Book an Appointment</h1>
                    <p class="mb-0 mt-2">Select your department to see available doctors and time slots</p>
                </div>
                <div class="card-body p-4">
                    <!-- Department Selection -->
                    <div class="mb-4">
                        <h5 class="text-center mb-4">Select Department</h5>
                        <div class="row g-3" id="departmentGrid">
                            <!-- Orthopaedics -->
                            <div class="col-md-6">
                                <div class="department-option" onclick="selectDepartment('orthopaedics')">
                                    <div class="btn btn-outline-primary w-100 h-100 p-3 department-card">
                                        <div class="text-center">
                                            <i class="fas fa-bone fa-2x mb-2 d-block"></i>
                                            <h6 class="mb-1">Orthopaedics</h6>
                                            <small class="text-muted">Bone & Joint Care</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Oral Surgery -->
                            <div class="col-md-6">
                                <div class="department-option" onclick="selectDepartment('oral_surgery')">
                                    <div class="btn btn-outline-primary w-100 h-100 p-3 department-card">
                                        <div class="text-center">
                                            <i class="fas fa-tooth fa-2x mb-2 d-block"></i>
                                            <h6 class="mb-1">Oral Surgery</h6>
                                            <small class="text-muted">Face & Jaw Surgery</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Neurosurgery -->
                            <div class="col-md-6">
                                <div class="department-option" onclick="selectDepartment('neurosurgery')">
                                    <div class="btn btn-outline-primary w-100 h-100 p-3 department-card">
                                        <div class="text-center">
                                            <i class="fas fa-brain fa-2x mb-2 d-block"></i>
                                            <h6 class="mb-1">Neurosurgery</h6>
                                            <small class="text-muted">Brain & Spine Care</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Plastic Surgery -->
                            <div class="col-md-6">
                                <div class="department-option" onclick="selectDepartment('plastic_surgery')">
                                    <div class="btn btn-outline-primary w-100 h-100 p-3 department-card">
                                        <div class="text-center">
                                            <i class="fas fa-hand-holding-medical fa-2x mb-2 d-block"></i>
                                            <h6 class="mb-1">Plastic Surgery</h6>
                                            <small class="text-muted">Reconstructive Surgery</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Physiotherapy -->
                            <div class="col-md-6">
                                <div class="department-option" onclick="selectDepartment('physiotherapy')">
                                    <div class="btn btn-outline-primary w-100 h-100 p-3 department-card">
                                        <div class="text-center">
                                            <i class="fas fa-wheelchair fa-2x mb-2 d-block"></i>
                                            <h6 class="mb-1">Physiotherapy</h6>
                                            <small class="text-muted">Rehabilitation Care</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- General Medicine -->
                            <div class="col-md-6">
                                <div class="department-option" onclick="selectDepartment('general_medicine')">
                                    <div class="btn btn-outline-primary w-100 h-100 p-3 department-card">
                                        <div class="text-center">
                                            <i class="fas fa-stethoscope fa-2x mb-2 d-block"></i>
                                            <h6 class="mb-1">General Medicine</h6>
                                            <small class="text-muted">Comprehensive Care</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Continue Button -->
                    <div class="text-center mt-4">
                        <button type="button" id="continueBtn" class="btn btn-primary btn-lg px-5" onclick="redirectToAppointment()" disabled>
                            <i class="fas fa-arrow-right me-2"></i>Continue to Time Slots
                        </button>
                    </div>

                    <!-- Emergency Section -->
                    <div class="mt-5 pt-4 border-top">
                        <div class="text-center">
                            <h6 class="text-danger mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>Emergency?
                            </h6>
                            <a href="appointments.php?emergency=1" class="btn btn-outline-danger me-2">
                                <i class="fas fa-first-aid me-1"></i>Emergency Appointment
                            </a>
                            <a href="ambulances.php" class="btn btn-danger">
                                <i class="fas fa-ambulance me-1"></i>Book Ambulance
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Info Cards (Hidden by default) -->
            <div class="row mt-4" id="departmentInfo" style="display: none;">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h6 id="selectedDeptName" class="text-primary mb-3"></h6>
                            <p id="selectedDeptDesc" class="mb-2"></p>
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-user-md me-1"></i>
                                        <span id="doctorCount">0</span> Doctors Available
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Next Available: <span id="nextAvailable">Loading...</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.department-option {
    cursor: pointer;
}

.department-card {
    border: 2px solid #dee2e6;
    border-radius: 12px;
    transition: all 0.3s ease;
    min-height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.department-card:hover {
    border-color: #007bff;
    background-color: #f8f9fa;
    transform: translateY(-2px);
}

.department-card.selected {
    border-color: #007bff;
    background-color: #007bff;
    color: white;
    transform: scale(1.02);
}

.department-card.selected .text-muted {
    color: rgba(255,255,255,0.8) !important;
}

#continueBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

#continueBtn:not(:disabled):hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

.card {
    border: none;
    border-radius: 15px;
}

.card-header {
    border-radius: 15px 15px 0 0 !important;
}

/* Animation for selection */
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.02); }
    100% { transform: scale(1); }
}

.department-card.selected {
    animation: pulse 0.3s ease-in-out;
}
</style>

<script>
// Global variable to store selected department
let selectedDepartment = '';

// Department data
const departmentData = {
    'orthopaedics': {
        name: 'Orthopaedics',
        description: 'Comprehensive bone and joint care with advanced surgical and non-surgical treatments including joint replacement, arthroscopy, and fracture management.',
        doctors: 3,
        nextDate: 'Tomorrow'
    },
    'oral_surgery': {
        name: 'Oral & Maxillofacial Surgery',
        description: 'Advanced surgical procedures for face, jaw, and oral structures including dental implants, jaw surgery, and facial trauma repair.',
        doctors: 2,
        nextDate: 'Today'
    },
    'neurosurgery': {
        name: 'Neurosurgery',
        description: 'Specialized care for brain, spine, and nervous system disorders including brain tumor surgery and spinal procedures.',
        doctors: 2,
        nextDate: 'Tomorrow'
    },
    'plastic_surgery': {
        name: 'Plastic Surgery',
        description: 'Reconstructive and cosmetic surgical procedures including burn treatment and microsurgery.',
        doctors: 1,
        nextDate: 'Monday'
    },
    'physiotherapy': {
        name: 'Physiotherapy',
        description: 'Comprehensive rehabilitation and physical therapy services including post-surgical rehab and sports injury management.',
        doctors: 4,
        nextDate: 'Today'
    },
    'general_medicine': {
        name: 'General Medicine',
        description: 'Comprehensive medical care for various health conditions including chronic disease management and preventive healthcare.',
        doctors: 5,
        nextDate: 'Today'
    }
};

// Function to handle department selection
function selectDepartment(dept) {
    // Remove selected class from all cards
    document.querySelectorAll('.department-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    // Add selected class to clicked card
    event.currentTarget.querySelector('.department-card').classList.add('selected');
    
    // Store selected department
    selectedDepartment = dept;
    
    // Enable continue button
    const continueBtn = document.getElementById('continueBtn');
    continueBtn.disabled = false;
    
    // Show department info
    const data = departmentData[dept];
    const selectedDeptName = document.getElementById('selectedDeptName');
    const selectedDeptDesc = document.getElementById('selectedDeptDesc');
    const doctorCount = document.getElementById('doctorCount');
    const nextAvailable = document.getElementById('nextAvailable');
    const departmentInfo = document.getElementById('departmentInfo');
    
    selectedDeptName.textContent = data.name;
    selectedDeptDesc.textContent = data.description;
    doctorCount.textContent = data.doctors;
    nextAvailable.textContent = data.nextDate;
    
    departmentInfo.style.display = 'block';
    
    // Add smooth scroll to info
    departmentInfo.scrollIntoView({ 
        behavior: 'smooth', 
        block: 'center' 
    });
}

// Function to redirect to appointment page
function redirectToAppointment() {
    if (!selectedDepartment) {
        alert('Please select a department to continue.');
        return;
    }
    
    const continueBtn = document.getElementById('continueBtn');
    
    // Add loading state
    continueBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Redirecting...';
    continueBtn.disabled = true;
    
    // Redirect to appointments page with selected department
    window.location.href = `appointments.php?department=${selectedDepartment}`;
}

document.addEventListener('DOMContentLoaded', function() {
    // Add click event listeners to department cards
    const departmentOptions = document.querySelectorAll('.department-option');
    
    departmentOptions.forEach(option => {
        // Add hover effects
        option.addEventListener('mouseenter', function() {
            if (!this.querySelector('.department-card').classList.contains('selected')) {
                this.querySelector('.department-card').style.transform = 'translateY(-2px)';
            }
        });
        
        option.addEventListener('mouseleave', function() {
            if (!this.querySelector('.department-card').classList.contains('selected')) {
                this.querySelector('.department-card').style.transform = 'translateY(0)';
            }
        });
    });

    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        const departmentOptions = document.querySelectorAll('.department-option');
        
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft' || e.key === 'ArrowUp' || e.key === 'ArrowDown') {
            e.preventDefault();
            
            const currentIndex = Array.from(departmentOptions).findIndex(option => 
                option.querySelector('.department-card').classList.contains('selected')
            );
            
            let nextIndex;
            if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                nextIndex = (currentIndex + 1) % departmentOptions.length;
            } else {
                nextIndex = (currentIndex - 1 + departmentOptions.length) % departmentOptions.length;
            }
            
            // Get the department value from the onclick attribute
            const nextDept = departmentOptions[nextIndex].getAttribute('onclick').match(/'([^']+)'/)[1];
            selectDepartment(nextDept);
        }
        
        // Enter key to submit
        if (e.key === 'Enter' && !document.getElementById('continueBtn').disabled) {
            redirectToAppointment();
        }
    });

    // Auto-select first department for better UX (optional)
    // setTimeout(() => {
    //     if (!selectedDepartment) {
    //         selectDepartment('orthopaedics');
    //     }
    // }, 500);
});

// Quick selection functions for direct access
function quickSelectOrthopaedics() {
    window.location.href = 'appointments.php?department=orthopaedics';
}

function quickSelectOralSurgery() {
    window.location.href = 'appointments.php?department=oral_surgery';
}

function quickSelectNeurosurgery() {
    window.location.href = 'appointments.php?department=neurosurgery';
}

function quickSelectPlasticSurgery() {
    window.location.href = 'appointments.php?department=plastic_surgery';
}

function quickSelectPhysiotherapy() {
    window.location.href = 'appointments.php?department=physiotherapy.php';
}

function quickSelectGeneralMedicine() {
    window.location.href = 'appointments.php?department=general_medicine';
}
</script>

<?php include 'includes/footer.php'; ?>