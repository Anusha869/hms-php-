<?php
// appointment.php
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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {
    try {
        $database = new Database();
        $db = $database->getConnection();

        // Get form data
        $patient_name = $_POST['patient_name'];
        $patient_email = $_POST['patient_email'];
        $phone = $_POST['phone'];
        $patient_dob = $_POST['patient_dob'];
        $doctor_id = $_POST['doctor_id'];
        $appointment_date = $_POST['appointment_date'];
        $appointment_time = $_POST['appointment_time'];
        $concerns = $_POST['concerns'];

        // Insert into database
        $sql = "INSERT INTO appointments (patient_name, patient_email, phone, patient_dob, doctor_id, appointment_date, appointment_time, concerns, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $db->prepare($sql);
        
        if ($stmt->execute([$patient_name, $patient_email, $phone, $patient_dob, $doctor_id, $appointment_date, $appointment_time, $concerns])) {
            $_SESSION['success_message'] = "Appointment booked successfully! We will contact you shortly to confirm.";
        } else {
            $_SESSION['error_message'] = "Error booking appointment. Please try again.";
        }
        
        // Redirect to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Helper function to convert day numbers to names
function getDayName($dayNumber) {
    $days = [
        '1' => 'Monday',
        '2' => 'Tuesday', 
        '3' => 'Wednesday',
        '4' => 'Thursday',
        '5' => 'Friday',
        '6' => 'Saturday',
        '7' => 'Sunday'
    ];
    return $days[$dayNumber] ?? $dayNumber;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Hospital Management</title>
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
        
        .main-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            align-items: start;
        }
        
        .doctors-section {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .booking-section {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 30px;
            position: sticky;
            top: 20px;
            transition: all 0.3s ease;
        }
        
        .booking-section.hidden {
            opacity: 0.3;
            transform: scale(0.98);
        }
        
        .section-title {
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: #3498db;
            margin: 10px auto;
            border-radius: 2px;
        }
        
        .doctors-grid {
            display: grid;
            gap: 20px;
        }
        
        .doctor-card {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
            cursor: pointer;
        }
        
        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .doctor-card.selected {
            border-color: #3498db;
            background: #e3f2fd;
            transform: translateY(-2px);
        }
        
        .doctor-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }
        
        .doctor-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .doctor-specialty {
            color: #7f8c8d;
            font-style: italic;
            margin-bottom: 10px;
        }
        
        .doctor-info {
            margin-bottom: 15px;
            color: #555;
            line-height: 1.5;
        }
        
        .availability {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 15px 0;
        }
        
        .day-tag {
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .doctor-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            flex: 1;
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
        
        .booking-form {
            background: white;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }
        
        .submit-btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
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
        
        .selected-doctor {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #2ecc71;
        }
        
        .info-message {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #17a2b8;
        }
        
        .no-doctor-selected {
            text-align: center;
            padding: 60px 20px;
            color: #7f8c8d;
        }
        
        .no-doctor-selected h3 {
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .no-doctor-selected p {
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .view-appointments-btn {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
        }

        @media (max-width: 1024px) {
            .main-container {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .booking-section {
                position: static;
            }
            
            .doctors-section {
                max-height: none;
            }
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .doctor-actions {
                flex-direction: column;
            }
            
            body {
                padding: 10px;
            }
            
            .doctors-section, .booking-section {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="doctors-section">
            <h2 class="section-title">Our Specialist Doctors</h2>
            
            <div class="doctors-grid">
                <?php
                try {
                    $database = new Database();
                    $db = $database->getConnection();
                    
                    // Fetch active doctors
                    $sql = "SELECT * FROM doctors WHERE status = 'active' ORDER BY name";
                    $stmt = $db->prepare($sql);
                    $stmt->execute();
                    
                    if ($stmt->rowCount() > 0) {
                        while($doctor = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<div class="doctor-card" onclick="selectDoctor(' . $doctor['id'] . ', \'' . htmlspecialchars($doctor['name']) . '\', \'' . htmlspecialchars($doctor['specialization']) . '\', this)">';
                            echo '<div class="doctor-header">';
                            echo '<div>';
                            echo '<div class="doctor-name">' . htmlspecialchars($doctor['name']) . '</div>';
                            echo '<div class="doctor-specialty">' . htmlspecialchars($doctor['specialization']) . '</div>';
                            echo '</div>';
                            echo '</div>';
                            
                            // Display qualification and experience if available
                            echo '<div class="doctor-info">';
                            if (!empty($doctor['qualification'])) {
                                echo htmlspecialchars($doctor['qualification']);
                                if (!empty($doctor['experience'])) {
                                    echo ' • ' . htmlspecialchars($doctor['experience']) . ' years experience';
                                }
                            }
                            echo '</div>';
                            
                            // Display availability
                            if (!empty($doctor['availability_days'])) {
                                echo '<div class="availability">';
                                $days = explode(',', $doctor['availability_days']);
                                foreach($days as $day) {
                                    $dayName = getDayName(trim($day));
                                    echo '<span class="day-tag">' . $dayName . '</span>';
                                }
                                echo '</div>';
                            }
                            
                            echo '<div class="doctor-actions">';
                            echo '<button class="btn btn-primary" onclick="event.stopPropagation(); selectDoctor(' . $doctor['id'] . ', \'' . htmlspecialchars($doctor['name']) . '\', \'' . htmlspecialchars($doctor['specialization']) . '\', this.parentElement.parentElement)">Book Appointment</button>';
                            echo '<button class="btn btn-secondary" onclick="event.stopPropagation(); viewProfile(' . $doctor['id'] . ')">View Profile</button>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        // If no doctors in database, show sample doctors
                        echo '<div class="info-message">Displaying sample doctors. Add doctors to your database to see them here.</div>';
                        
                        $sampleDoctors = [
                            ['id' => 1, 'name' => 'Dr. Amit Verma', 'specialization' => 'Brain & Spine Specialist', 'qualification' => 'MBBS, MD - Neurology', 'experience' => '12', 'availability_days' => '1,3,5,6'],
                            ['id' => 2, 'name' => 'Dr. Anjali Singh', 'specialization' => 'Internal Medicine', 'qualification' => 'MBBS, MD - Medicine', 'experience' => '8', 'availability_days' => '1,2,3,4,5'],
                            ['id' => 3, 'name' => 'Dr. Ankit Verma', 'specialization' => 'Neurological Rehabilitation', 'qualification' => 'MPT, NDT Certified', 'experience' => '7', 'availability_days' => '2,3,4,5,6']
                        ];
                        
                        foreach($sampleDoctors as $doctor) {
                            echo '<div class="doctor-card" onclick="selectDoctor(' . $doctor['id'] . ', \'' . $doctor['name'] . '\', \'' . $doctor['specialization'] . '\', this)">';
                            echo '<div class="doctor-header">';
                            echo '<div>';
                            echo '<div class="doctor-name">' . $doctor['name'] . '</div>';
                            echo '<div class="doctor-specialty">' . $doctor['specialization'] . '</div>';
                            echo '</div>';
                            echo '</div>';
                            
                            echo '<div class="doctor-info">';
                            echo $doctor['qualification'] . ' • ' . $doctor['experience'] . ' years experience';
                            echo '</div>';
                            
                            if (!empty($doctor['availability_days'])) {
                                echo '<div class="availability">';
                                $days = explode(',', $doctor['availability_days']);
                                foreach($days as $day) {
                                    $dayName = getDayName(trim($day));
                                    echo '<span class="day-tag">' . $dayName . '</span>';
                                }
                                echo '</div>';
                            }
                            
                            echo '<div class="doctor-actions">';
                            echo '<button class="btn btn-primary" onclick="event.stopPropagation(); selectDoctor(' . $doctor['id'] . ', \'' . $doctor['name'] . '\', \'' . $doctor['specialization'] . '\', this.parentElement.parentElement)">Book Appointment</button>';
                            echo '<button class="btn btn-secondary" onclick="event.stopPropagation(); viewProfile(' . $doctor['id'] . ')">View Profile</button>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                } catch (Exception $e) {
                    echo '<div class="info-message">Database connection issue. Showing sample doctors.</div>';
                    
                    // Show sample doctors if database connection fails
                    $sampleDoctors = [
                        ['id' => 1, 'name' => 'Dr. Amit Verma', 'specialization' => 'Brain & Spine Specialist', 'qualification' => 'MBBS, MD - Neurology', 'experience' => '12', 'availability_days' => '1,3,5,6'],
                        ['id' => 2, 'name' => 'Dr. Anjali Singh', 'specialization' => 'Internal Medicine', 'qualification' => 'MBBS, MD - Medicine', 'experience' => '8', 'availability_days' => '1,2,3,4,5'],
                        ['id' => 3, 'name' => 'Dr. Ankit Verma', 'specialization' => 'Neurological Rehabilitation', 'qualification' => 'MPT, NDT Certified', 'experience' => '7', 'availability_days' => '2,3,4,5,6']
                    ];
                    
                    foreach($sampleDoctors as $doctor) {
                        echo '<div class="doctor-card" onclick="selectDoctor(' . $doctor['id'] . ', \'' . $doctor['name'] . '\', \'' . $doctor['specialization'] . '\', this)">';
                        echo '<div class="doctor-header">';
                        echo '<div>';
                        echo '<div class="doctor-name">' . $doctor['name'] . '</div>';
                        echo '<div class="doctor-specialty">' . $doctor['specialization'] . '</div>';
                        echo '</div>';
                        echo '</div>';
                        
                        echo '<div class="doctor-info">';
                        echo $doctor['qualification'] . ' • ' . $doctor['experience'] . ' years experience';
                        echo '</div>';
                        
                        if (!empty($doctor['availability_days'])) {
                            echo '<div class="availability">';
                            $days = explode(',', $doctor['availability_days']);
                            foreach($days as $day) {
                                $dayName = getDayName(trim($day));
                                echo '<span class="day-tag">' . $dayName . '</span>';
                            }
                            echo '</div>';
                        }
                        
                        echo '<div class="doctor-actions">';
                        echo '<button class="btn btn-primary" onclick="event.stopPropagation(); selectDoctor(' . $doctor['id'] . ', \'' . $doctor['name'] . '\', \'' . $doctor['specialization'] . '\', this.parentElement.parentElement)">Book Appointment</button>';
                        echo '<button class="btn btn-secondary" onclick="event.stopPropagation(); viewProfile(' . $doctor['id'] . ')">View Profile</button>';
                        echo '</div>';
                        echo '</div>';
                    }
                }
                ?>
            </div>
            
            <div class="view-appointments-btn">
                <a href="view_appointments.php" class="btn btn-success" style="display: inline-block; width: auto; padding: 12px 25px;">
                    View My Appointments
                </a>
            </div>
        </div>
        
        <div class="booking-section hidden" id="bookingSection">
            <h2 class="section-title">Book Your Appointment</h2>
            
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
            
            <div id="no-doctor-selected" class="no-doctor-selected">
                <h3>Select a Doctor</h3>
                <p>Please click on a doctor from the list to start booking your appointment.</p>
            </div>
            
            <div id="selected-doctor-info" class="selected-doctor" style="display: none;">
                <h3>Selected Doctor</h3>
                <p>You are booking an appointment with: <strong id="doctor-name-display"></strong> - <span id="doctor-specialization-display"></span></p>
            </div>
            
            <form class="booking-form" method="POST" action="" onsubmit="return validateForm()" id="bookingForm" style="display: none;">
                <input type="hidden" name="book_appointment" value="1">
                <input type="hidden" id="selected_doctor_id" name="doctor_id" required>
                
                <div class="form-group">
                    <label for="patient_name">Full Name *</label>
                    <input type="text" id="patient_name" name="patient_name" required placeholder="Enter your full name">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="patient_email">Email Address *</label>
                        <input type="email" id="patient_email" name="patient_email" required placeholder="Enter your email">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="patient_dob">Date of Birth *</label>
                    <input type="date" id="patient_dob" name="patient_dob" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="appointment_date">Preferred Date *</label>
                        <input type="date" id="appointment_date" name="appointment_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="appointment_time">Preferred Time *</label>
                        <select id="appointment_time" name="appointment_time" required>
                            <option value="">Select Time</option>
                            <option value="09:00">09:00 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="12:00">12:00 PM</option>
                            <option value="14:00">02:00 PM</option>
                            <option value="15:00">03:00 PM</option>
                            <option value="16:00">04:00 PM</option>
                            <option value="17:00">05:00 PM</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="concerns">Medical Concerns</label>
                    <textarea id="concerns" name="concerns" placeholder="Please describe your medical concerns or symptoms..."></textarea>
                </div>
                
                <button type="submit" class="submit-btn" id="submit-btn">Book Appointment Now</button>
            </form>
        </div>
    </div>

    <script>
        let selectedCard = null;
        
        function selectDoctor(doctorId, doctorName, doctorSpecialization, cardElement) {
            // Remove selected class from previously selected card
            if (selectedCard) {
                selectedCard.classList.remove('selected');
            }
            
            // Add selected class to current card
            cardElement.classList.add('selected');
            selectedCard = cardElement;
            
            // Update form fields
            document.getElementById('selected_doctor_id').value = doctorId;
            document.getElementById('doctor-name-display').textContent = doctorName;
            document.getElementById('doctor-specialization-display').textContent = doctorSpecialization;
            
            // Show booking section and form, hide no-doctor message
            document.getElementById('bookingSection').classList.remove('hidden');
            document.getElementById('no-doctor-selected').style.display = 'none';
            document.getElementById('selected-doctor-info').style.display = 'block';
            document.getElementById('bookingForm').style.display = 'block';
            
            // Add a smooth highlight effect to the booking section
            const bookingSection = document.getElementById('bookingSection');
            bookingSection.style.transform = 'scale(1.02)';
            bookingSection.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.15)';
            setTimeout(() => {
                bookingSection.style.transform = 'scale(1)';
                bookingSection.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.1)';
            }, 300);
        }
        
        function viewProfile(doctorId) {
            alert('Viewing profile for doctor ID: ' + doctorId + '\n\nThis would typically open a detailed doctor profile page.');
        }
        
        function validateForm() {
            const doctorId = document.getElementById('selected_doctor_id').value;
            if (!doctorId) {
                alert('Please select a doctor first by clicking on a doctor card.');
                return false;
            }
            return true;
        }
        
        // Set minimum date for appointment to today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('appointment_date').min = today;
            
            // Set max date to 3 months from now
            const maxDate = new Date();
            maxDate.setMonth(maxDate.getMonth() + 3);
            document.getElementById('appointment_date').max = maxDate.toISOString().split('T')[0];
            
            // Set default date of birth to 30 years ago
            const defaultDob = new Date();
            defaultDob.setFullYear(defaultDob.getFullYear() - 30);
            document.getElementById('patient_dob').value = defaultDob.toISOString().split('T')[0];
        });
    </script>
</body>
</html>