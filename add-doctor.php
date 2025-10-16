<?php
include 'includes/header.php';
require_once 'config/database.php';

// Check if user is admin (you can implement proper authentication)
$isAdmin = true; // This should come from your session/auth system

if (!$isAdmin) {
    header('Location: index.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $query = "INSERT INTO doctors (name, specialization, qualification, experience, available_days, email, phone, consultation_fee, bio) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($query);
        
        $availableDays = isset($_POST['available_days']) ? implode(',', $_POST['available_days']) : '';
        
        $stmt->execute([
            $_POST['name'],
            $_POST['specialization'],
            $_POST['qualification'],
            $_POST['experience'],
            $availableDays,
            $_POST['email'],
            $_POST['phone'],
            $_POST['consultation_fee'],
            $_POST['bio']
        ]);
        
        $success = 'Doctor added successfully!';
        
    } catch (PDOException $e) {
        $error = 'Error adding doctor: ' . $e->getMessage();
    }
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="doctors.php">Doctors</a></li>
                    <li class="breadcrumb-item active">Add Doctor</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="display-5 fw-bold text-primary">Add New Doctor</h1>
                    <p class="lead">Add a new doctor to the healthcare system</p>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Add Doctor Form -->
            <div class="card">
                <div class="card-body">
                    <form method="POST" id="addDoctorForm">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="specialization" class="form-label">Specialization *</label>
                                    <input type="text" class="form-control" id="specialization" name="specialization" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="qualification" class="form-label">Qualification</label>
                                    <input type="text" class="form-control" id="qualification" name="qualification">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="experience" class="form-label">Experience</label>
                                    <input type="text" class="form-control" id="experience" name="experience" placeholder="e.g., 5 years experience">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="consultation_fee" class="form-label">Consultation Fee (₹)</label>
                            <input type="number" class="form-control" id="consultation_fee" name="consultation_fee" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Available Days</label>
                            <div class="row">
                                <?php 
                                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                                foreach ($days as $day): 
                                ?>
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="available_days[]" value="<?php echo $day; ?>" id="day<?php echo $day; ?>">
                                        <label class="form-check-label" for="day<?php echo $day; ?>">
                                            <?php echo $day; ?>
                                        </label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio/Description</label>
                            <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Brief description about the doctor's expertise and experience"></textarea>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="doctors.php" class="btn btn-outline-secondary me-md-2">Cancel</a>
                            <button type="submit" class="btn btn-primary">Add Doctor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: none;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    border-radius: 15px;
}

.form-control, .form-select {
    border-radius: 8px;
    padding: 10px 15px;
}

.btn {
    border-radius: 8px;
    padding: 10px 20px;
}

.alert {
    border-radius: 10px;
    border: none;
}
</style>

<?php include 'includes/footer.php'; ?>