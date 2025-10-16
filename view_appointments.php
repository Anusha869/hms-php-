<?php
// view-appointments.php
session_start();

// Check if config.php exists, if not create it dynamically
if (!file_exists('config.php')) {
    file_put_contents('config.php', '<?php
class Database {
    private $host = "localhost";
    private $db_name = "hospital";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            throw new Exception("Connection error: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
?>');
}

// Include config file
require_once 'config.php';

// Initialize variables
$appointments = [];
$search_term = '';
$filter_status = '';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Handle search and filter
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $search_term = $_POST['search_term'] ?? '';
        $filter_status = $_POST['filter_status'] ?? '';
    }

    // Build query with filters
    $sql = "SELECT a.*, d.name as doctor_name, d.specialization 
            FROM appointments a 
            LEFT JOIN doctors d ON a.doctor_id = d.id 
            WHERE 1=1";
    
    $params = [];
    
    if (!empty($search_term)) {
        $sql .= " AND (a.patient_name LIKE ? OR a.patient_email LIKE ? OR a.phone LIKE ?)";
        $search_param = "%$search_term%";
        $params[] = $search_param;
        $params[] = $search_param;
        $params[] = $search_param;
    }
    
    if (!empty($filter_status)) {
        $sql .= " AND a.status = ?";
        $params[] = $filter_status;
    }
    
    $sql .= " ORDER BY a.created_at DESC, a.appointment_date DESC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    $_SESSION['error_message'] = "Database error: " . $e->getMessage();
}

// Helper function for status badge
function getStatusBadge($status) {
    $statusClasses = [
        'pending' => 'status-pending',
        'confirmed' => 'status-confirmed',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled'
    ];
    
    $class = $statusClasses[$status] ?? 'status-pending';
    return '<span class="status ' . $class . '">' . ucfirst($status) . '</span>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Hospital Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .header {
            background: #2c3e50;
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .nav {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
        }
        
        .btn-success {
            background: #27ae60;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        
        .btn-success:hover {
            background: #219653;
            transform: translateY(-2px);
        }
        
        .content {
            padding: 30px;
        }
        
        .filters {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input, select {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .submit-btn {
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            background: #2980b9;
        }
        
        .appointments-list {
            display: grid;
            gap: 20px;
        }
        
        .appointment-item {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border-left: 4px solid #3498db;
        }
        
        .appointment-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .appointment-id {
            font-weight: 600;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .appointment-doctor {
            font-weight: 600;
            color: #3498db;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        
        .appointment-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .appointment-meta {
            font-size: 0.95rem;
            color: #555;
            line-height: 1.5;
        }
        
        .appointment-meta strong {
            color: #2c3e50;
        }
        
        .appointment-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn-sm {
            padding: 8px 16px;
            font-size: 0.9rem;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-align: center;
            display: inline-block;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background: #d1edff;
            color: #004085;
        }
        
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .no-appointments {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }
        
        .no-appointments h3 {
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .no-appointments p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .filters {
                grid-template-columns: 1fr;
            }
            
            .appointment-details {
                grid-template-columns: 1fr;
            }
            
            .appointment-actions {
                flex-direction: column;
            }
            
            .nav {
                flex-direction: column;
                align-items: center;
            }
            
            .header {
                padding: 20px;
            }
            
            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>My Appointments</h1>
            <p>View and manage all your appointments</p>
            
            <div class="nav">
                <a href="appointment.php" class="btn btn-primary">Book New Appointment</a>
                <a href="appointment.php" class="btn btn-secondary">Back to Home</a>
            </div>
        </div>
        
        <div class="content">
            <?php
            // Display success/error messages
            if (isset($_SESSION['success_message'])) {
                echo '<div class="message success">' . $_SESSION['success_message'] . '</div>';
                unset($_SESSION['success_message']);
            }
            
            if (isset($_SESSION['error_message'])) {
                echo '<div class="message error">' . $_SESSION['error_message'] . '</div>';
                unset($_SESSION['error_message']);
            }
            ?>
            
            <!-- Search and Filter Form -->
            <form method="POST" class="filters">
                <div class="form-group">
                    <label for="search_term">Search by Name, Email or Phone</label>
                    <input type="text" id="search_term" name="search_term" value="<?php echo htmlspecialchars($search_term); ?>" placeholder="Enter search term...">
                </div>
                
                <div class="form-group">
                    <label for="filter_status">Filter by Status</label>
                    <select id="filter_status" name="filter_status">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo $filter_status == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $filter_status == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="completed" <?php echo $filter_status == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo $filter_status == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="submit-btn">Search</button>
                </div>
            </form>
            
            <!-- Appointments List -->
            <div class="appointments-list">
                <?php if (count($appointments) > 0): ?>
                    <?php foreach ($appointments as $appointment): ?>
                        <div class="appointment-item">
                            <div class="appointment-header">
                                <div class="appointment-id">#<?php echo str_pad($appointment['id'], 6, '0', STR_PAD_LEFT); ?></div>
                                <div class="appointment-status">
                                    <?php echo getStatusBadge($appointment['status']); ?>
                                </div>
                            </div>
                            
                            <div class="appointment-doctor">
                                <?php if (!empty($appointment['doctor_name'])): ?>
                                    <?php echo htmlspecialchars($appointment['doctor_name']); ?> - <?php echo htmlspecialchars($appointment['specialization']); ?>
                                <?php else: ?>
                                    <em>Doctor information not available</em>
                                <?php endif; ?>
                            </div>
                            
                            <div class="appointment-details">
                                <div class="appointment-meta">
                                    <strong>Patient:</strong> <?php echo htmlspecialchars($appointment['patient_name']); ?><br>
                                    <strong>Email:</strong> <?php echo htmlspecialchars($appointment['patient_email']); ?><br>
                                    <strong>Phone:</strong> <?php echo htmlspecialchars($appointment['phone']); ?>
                                </div>
                                <div class="appointment-meta">
                                    <strong>Date:</strong> <?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?><br>
                                    <strong>Time:</strong> <?php echo date('g:i A', strtotime($appointment['appointment_time'])); ?><br>
                                    <strong>Booked:</strong> <?php echo date('M j, Y g:i A', strtotime($appointment['created_at'])); ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($appointment['concerns'])): ?>
                                <div class="appointment-meta">
                                    <strong>Medical Concerns:</strong> <?php echo htmlspecialchars($appointment['concerns']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="appointment-actions">
                                <button class="btn btn-primary btn-sm" onclick="viewAppointment(<?php echo $appointment['id']; ?>)">
                                    View Details
                                </button>
                                <?php if ($appointment['status'] == 'pending' || $appointment['status'] == 'confirmed'): ?>
                                    <button class="btn btn-danger btn-sm" onclick="cancelAppointment(<?php echo $appointment['id']; ?>)">
                                        Cancel Appointment
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-appointments">
                        <h3>No Appointments Found</h3>
                        <p>You don't have any appointments matching your criteria.</p>
                        <a href="appointment.php" class="btn btn-success">Book Your First Appointment</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function viewAppointment(appointmentId) {
            alert('Viewing details for appointment #' + appointmentId + '\n\nThis would typically open a detailed view with complete appointment information.');
        }
        
        function cancelAppointment(appointmentId) {
            if (confirm('Are you sure you want to cancel appointment #' + appointmentId + '?')) {
                alert('Appointment #' + appointmentId + ' cancellation request sent.\n\nIn a real application, this would update the appointment status to cancelled.');
                // Here you would typically make an AJAX call to update the appointment status
            }
        }
    </script>
</body>
</html>