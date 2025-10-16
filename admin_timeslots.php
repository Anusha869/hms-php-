<?php
include 'includes/header.php';

// Simple admin authentication (in real app, use proper authentication)
if ($_POST['admin_login'] ?? false) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
    }
}

if (!($_SESSION['admin_logged_in'] ?? false)) {
    ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Admin Login</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" name="admin_login" class="btn btn-primary">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    include 'includes/footer.php';
    exit;
}

// Handle time slot management
if ($_POST['add_slot'] ?? false) {
    $doctor_id = $_POST['doctor_id'];
    $day_of_week = $_POST['day_of_week'];
    $time_slot = $_POST['time_slot'];
    
    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "INSERT INTO time_slots (doctor_id, day_of_week, time_slot) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute([$doctor_id, $day_of_week, $time_slot]);
    
    $success = "Time slot added successfully!";
}

// Get all doctors
$database = new Database();
$conn = $database->getConnection();
$doctors = $conn->query("SELECT * FROM doctors WHERE status = 'active'")->fetchAll(PDO::FETCH_ASSOC);
$time_slots = $conn->query("SELECT ts.*, d.name as doctor_name FROM time_slots ts JOIN doctors d ON ts.doctor_id = d.id")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <h2>Manage Time Slots</h2>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Add Time Slot</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Doctor</label>
                            <select name="doctor_id" class="form-select" required>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?php echo $doctor['id']; ?>">
                                        <?php echo $doctor['name']; ?> - <?php echo $doctor['department']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Day of Week</label>
                            <select name="day_of_week" class="form-select" required>
                                <option value="1">Monday</option>
                                <option value="2">Tuesday</option>
                                <option value="3">Wednesday</option>
                                <option value="4">Thursday</option>
                                <option value="5">Friday</option>
                                <option value="6">Saturday</option>
                                <option value="7">Sunday</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Time Slot</label>
                            <input type="text" name="time_slot" class="form-control" placeholder="e.g., 09:00-10:00" required>
                        </div>
                        <button type="submit" name="add_slot" class="btn btn-primary">Add Slot</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Existing Time Slots</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Doctor</th>
                                    <th>Day</th>
                                    <th>Time Slot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($time_slots as $slot): ?>
                                    <tr>
                                        <td><?php echo $slot['doctor_name']; ?></td>
                                        <td><?php echo date('l', strtotime("Sunday +{$slot['day_of_week']} days")); ?></td>
                                        <td><?php echo $slot['time_slot']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>