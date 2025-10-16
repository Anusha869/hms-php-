<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psychiatry Clinic - Book Appointment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            text-align: center;
            margin-bottom: 40px;
            padding: 20px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        h1 {
            color: #2c3e50;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .nav-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            border-bottom: 1px solid #ddd;
        }
        
        .nav-tab {
            padding: 12px 24px;
            background: none;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }
        
        .nav-tab.active {
            border-bottom: 3px solid #3498db;
            color: #3498db;
            font-weight: 600;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .psychiatrists-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .psychiatrist-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .psychiatrist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .card-header {
            background: #3498db;
            color: white;
            padding: 20px;
            position: relative;
        }
        
        .card-header h2 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        
        .specialty {
            font-style: italic;
            opacity: 0.9;
            font-size: 0.95rem;
        }
        
        .rating {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        
        .rating .stars {
            color: #ffd700;
            margin-right: 5px;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .detail {
            margin-bottom: 10px;
            display: flex;
        }
        
        .detail-label {
            font-weight: 600;
            width: 120px;
            color: #555;
            flex-shrink: 0;
        }
        
        .availability-days {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 5px;
        }
        
        .day-tag {
            background: #e3f2fd;
            color: #1976d2;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
        }
        
        .availability {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-top: 10px;
        }
        
        .available {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .not-available {
            background-color: #ffebee;
            color: #c62828;
        }
        
        .contact-info {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #e0e0e0;
        }
        
        .book-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 20px;
        }
        
        .book-btn:hover {
            background: #27ae60;
        }
        
        .book-btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
        }
        
        .booking-form-container, .appointments-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .form-title, .section-title {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
            font-size: 1.8rem;
        }
        
        .selected-doctor {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #2ecc71;
        }
        
        .selected-doctor h3 {
            color: #2e7d32;
            margin-bottom: 5px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border 0.3s ease;
        }
        
        input:focus, select:focus, textarea:focus {
            border-color: #3498db;
            outline: none;
        }
        
        textarea {
            min-height: 100px;
            resize: vertical;
        }
        
        .submit-btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: #2ecc71;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 20px;
        }
        
        .submit-btn:hover {
            background: #27ae60;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }
        
        .error {
            background-color: #ffebee;
            color: #c62828;
            border: 1px solid #ffcdd2;
        }
        
        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .appointments-table th, .appointments-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .appointments-table th {
            background-color: #3498db;
            color: white;
            font-weight: 600;
        }
        
        .appointments-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background-color: #d1ecf1;
            color: #0c5460;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            margin-right: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-confirm {
            background-color: #28a745;
            color: white;
        }
        
        .btn-cancel {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-confirm:hover {
            background-color: #218838;
        }
        
        .btn-cancel:hover {
            background-color: #c82333;
        }
        
        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .search-filter input, .search-filter select {
            flex: 1;
            min-width: 200px;
        }
        
        .no-appointments {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
            font-style: italic;
        }
        
        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .psychiatrists-grid {
                grid-template-columns: 1fr;
            }
            
            .detail {
                flex-direction: column;
            }
            
            .detail-label {
                width: 100%;
                margin-bottom: 2px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .appointments-table {
                display: block;
                overflow-x: auto;
            }
            
            .search-filter {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Psychiatry Clinic</h1>
            <p>Professional Mental Health Care Services</p>
        </header>
        
        <div class="nav-tabs">
            <button class="nav-tab active" onclick="switchTab('doctors')">Our Psychiatrists</button>
            <button class="nav-tab" onclick="switchTab('booking')">Book Appointment</button>
            <button class="nav-tab" onclick="switchTab('appointments')">View Appointments</button>
        </div>
        
        <div id="doctors" class="tab-content active">
            <h2 class="section-title">Our Psychiatrists</h2>
            
            <div class="psychiatrists-grid">
                <?php
                // Database connection
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "hospital";
                
                // Create connection
                $conn = new mysqli($servername, $username, $password, $dbname);
                
                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }
                
                // SQL query to fetch active psychiatrists
                $sql = "SELECT * FROM psychiatrists WHERE is_active = 1 ORDER BY experience_years DESC";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    // Output data of each row
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="psychiatrist-card">';
                        echo '<div class="card-header">';
                        echo '<h2>' . $row["name"] . '</h2>';
                        echo '<p class="specialty">' . $row["specialization"] . '</p>';
                        
                        // Display rating if available
                        if ($row["rating"] > 0) {
                            echo '<div class="rating">';
                            echo '<span class="stars">★</span> ' . number_format($row["rating"], 1);
                            if ($row["total_ratings"] > 0) {
                                echo ' (' . $row["total_ratings"] . ')';
                            }
                            echo '</div>';
                        }
                        
                        echo '</div>';
                        echo '<div class="card-body">';
                        echo '<div class="detail"><span class="detail-label">License:</span> ' . $row["license_number"] . '</div>';
                        echo '<div class="detail"><span class="detail-label">Experience:</span> ' . $row["experience_years"] . ' years</div>';
                        echo '<div class="detail"><span class="detail-label">Fee:</span> $' . $row["consultation_fee"] . '</div>';
                        
                        // Display qualification if available
                        if (!empty($row["qualification"])) {
                            echo '<div class="detail"><span class="detail-label">Qualification:</span> ' . $row["qualification"] . '</div>';
                        }
                        
                        // Display bio if available
                        if (!empty($row["bio"])) {
                            echo '<div class="detail"><span class="detail-label">About:</span> ' . $row["bio"] . '</div>';
                        }
                        
                        // Display availability days if available
                        if (!empty($row["availability_days"])) {
                            echo '<div class="detail"><span class="detail-label">Available:</span>';
                            echo '<div class="availability-days">';
                            $days = explode(',', $row["availability_days"]);
                            foreach($days as $day) {
                                echo '<span class="day-tag">' . trim($day) . '</span>';
                            }
                            echo '</div>';
                            echo '</div>';
                        }
                        
                        // Display contact information if available
                        if (!empty($row["email"]) || !empty($row["phone"])) {
                            echo '<div class="contact-info">';
                            if (!empty($row["email"])) {
                                echo '<div class="detail"><span class="detail-label">Email:</span> ' . $row["email"] . '</div>';
                            }
                            if (!empty($row["phone"])) {
                                echo '<div class="detail"><span class="detail-label">Phone:</span> ' . $row["phone"] . '</div>';
                            }
                            echo '</div>';
                        }
                        
                        // Availability status
                        if ($row["is_active"] == 1) {
                            echo '<span class="availability available">Available for Appointments</span>';
                            echo '<button class="book-btn" onclick="openBookingForm(' . $row["id"] . ', \'' . $row["name"] . '\', \'' . $row["specialization"] . '\')">Book Appointment</button>';
                        } else {
                            echo '<span class="availability not-available">Not Available</span>';
                            echo '<button class="book-btn" disabled>Currently Not Accepting Patients</button>';
                        }
                        
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo "<p>No psychiatrists found in the database.</p>";
                }
                
                $conn->close();
                ?>
            </div>
        </div>
        
        <div id="booking" class="tab-content">
            <div class="booking-form-container">
                <h2 class="form-title">Book an Appointment</h2>
                
                <?php
                // Process form submission
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['book_appointment'])) {
                    // Database connection
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "hospital";
                    
                    // Create connection
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    
                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    
                    // Get form data
                    $patient_name = $conn->real_escape_string($_POST['patient_name']);
                    $patient_email = $conn->real_escape_string($_POST['patient_email']);
                    $patient_phone = $conn->real_escape_string($_POST['patient_phone']);
                    $patient_dob = $conn->real_escape_string($_POST['patient_dob']);
                    $doctor_id = $conn->real_escape_string($_POST['doctor_id']);
                    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
                    $appointment_time = $conn->real_escape_string($_POST['appointment_time']);
                    $concerns = $conn->real_escape_string($_POST['concerns']);
                    
                    // Insert into database
                    $sql = "INSERT INTO appointment (patient_name, patient_email, patient_phone, patient_dob, doctor_id, appointment_date, appointment_time, concerns, status) 
                            VALUES ('$patient_name', '$patient_email', '$patient_phone', '$patient_dob', '$doctor_id', '$appointment_date', '$appointment_time', '$concerns', 'pending')";
                    
                    if ($conn->query($sql) === TRUE) {
                        echo '<div class="message success">Appointment booked successfully! We will contact you shortly to confirm.</div>';
                    } else {
                        echo '<div class="message error">Error: ' . $conn->error . '</div>';
                    }
                    
                    $conn->close();
                }
                ?>
                
                <div id="selected-doctor-info" class="selected-doctor" style="display: none;">
                    <h3>Selected Psychiatrist</h3>
                    <p id="selected-doctor-text">You are booking an appointment with: <strong id="doctor-name"></strong> - <span id="doctor-specialization"></span></p>
                </div>
                
                <form method="POST" action="">
                    <input type="hidden" name="book_appointment" value="1">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_name">Full Name *</label>
                            <input type="text" id="patient_name" name="patient_name" required>
                        </div>
                        <div class="form-group">
                            <label for="patient_email">Email *</label>
                            <input type="email" id="patient_email" name="patient_email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_phone">Phone Number *</label>
                            <input type="tel" id="patient_phone" name="patient_phone" required>
                        </div>
                        <div class="form-group">
                            <label for="patient_dob">Date of Birth *</label>
                            <input type="date" id="patient_dob" name="patient_dob" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="doctor_id">Select Psychiatrist *</label>
                            <select id="doctor_id" name="doctor_id" required onchange="updateSelectedDoctor()">
                                <option value="">-- Choose a Psychiatrist --</option>
                                <?php
                                // Database connection
                                $servername = "localhost";
                                $username = "root";
                                $password = "";
                                $dbname = "hospital";
                                
                                // Create connection
                                $conn = new mysqli($servername, $username, $password, $dbname);
                                
                                // Check connection
                                if ($conn->connect_error) {
                                    die("Connection failed: " . $conn->connect_error);
                                }
                                
                                // Fetch active psychiatrists
                                $sql = "SELECT id, name, specialization FROM psychiatrists WHERE is_active = 1 ORDER BY name";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()) {
                                        echo '<option value="' . $row["id"] . '" data-name="' . $row["name"] . '" data-specialization="' . $row["specialization"] . '">' . $row["name"] . ' - ' . $row["specialization"] . '</option>';
                                    }
                                }
                                
                                $conn->close();
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Preferred Date *</label>
                            <input type="date" id="appointment_date" name="appointment_date" required>
                        </div>
                        <div class="form-group">
                            <label for="appointment_time">Preferred Time *</label>
                            <select id="appointment_time" name="appointment_time" required>
                                <option value="">-- Select Time --</option>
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
                        <label for="concerns">Brief Description of Concerns</label>
                        <textarea id="concerns" name="concerns" placeholder="Please briefly describe the reason for your visit..."></textarea>
                    </div>
                    
                    <button type="submit" class="submit-btn">Book Appointment</button>
                </form>
            </div>
        </div>
        
        <div id="appointments" class="tab-content">
            <div class="appointments-container">
                <h2 class="section-title">Appointment Management</h2>
                
                <?php
                // Handle appointment status updates
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
                    // Database connection
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "hospital";
                    
                    // Create connection
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    
                    // Check connection
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    
                    $appointment_id = $conn->real_escape_string($_POST['appointment_id']);
                    $new_status = $conn->real_escape_string($_POST['new_status']);
                    
                    // Update appointment status
                    $sql = "UPDATE appointment SET status = '$new_status' WHERE id = '$appointment_id'";
                    
                    if ($conn->query($sql) === TRUE) {
                        echo '<div class="message success">Appointment status updated successfully!</div>';
                    } else {
                        echo '<div class="message error">Error updating appointment: ' . $conn->error . '</div>';
                    }
                    
                    $conn->close();
                }
                ?>
                
                <div class="search-filter">
                    <input type="text" id="searchAppointments" placeholder="Search by patient name or email...">
                    <select id="filterStatus">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                    <select id="filterDoctor">
                        <option value="">All Psychiatrists</option>
                        <?php
                        // Database connection
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "hospital";
                        
                        // Create connection
                        $conn = new mysqli($servername, $username, $password, $dbname);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        
                        // Fetch psychiatrists for filter
                        $sql = "SELECT id, name FROM psychiatrists ORDER BY name";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<option value="' . $row["id"] . '">' . $row["name"] . '</option>';
                            }
                        }
                        
                        $conn->close();
                        ?>
                    </select>
                </div>
                
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Psychiatrist</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Database connection
                        $servername = "localhost";
                        $username = "root";
                        $password = "";
                        $dbname = "hospital";
                        
                        // Create connection
                        $conn = new mysqli($servername, $username, $password, $dbname);
                        
                        // Check connection
                        if ($conn->connect_error) {
                            die("Connection failed: " . $conn->connect_error);
                        }
                        
                        // Fetch appointments with psychiatrist names
                        $sql = "SELECT a.*, p.name as doctor_name 
                                FROM appointment a 
                                JOIN psychiatrists p ON a.doctor_id = p.id 
                                ORDER BY a.appointment_date DESC, a.appointment_time DESC";
                        $result = $conn->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo '<tr data-doctor-id="' . $row["doctor_id"] . '">';
                                echo '<td>' . $row["id"] . '</td>';
                                echo '<td>' . $row["patient_name"] . '</td>';
                                echo '<td>' . $row["patient_email"] . '</td>';
                                echo '<td>' . $row["patient_phone"] . '</td>';
                                echo '<td>' . $row["doctor_name"] . '</td>';
                                echo '<td>' . $row["appointment_date"] . ' ' . $row["appointment_time"] . '</td>';
                                
                                // Status badge
                                $status_class = 'status-' . $row["status"];
                                echo '<td><span class="status-badge ' . $status_class . '">' . ucfirst($row["status"]) . '</span></td>';
                                
                                // Actions
                                echo '<td>';
                                if ($row["status"] == 'pending') {
                                    echo '<form method="POST" action="" style="display:inline;">';
                                    echo '<input type="hidden" name="appointment_id" value="' . $row["id"] . '">';
                                    echo '<input type="hidden" name="new_status" value="confirmed">';
                                    echo '<input type="hidden" name="update_status" value="1">';
                                    echo '<button type="submit" class="action-btn btn-confirm">Confirm</button>';
                                    echo '</form>';
                                    
                                    echo '<form method="POST" action="" style="display:inline;">';
                                    echo '<input type="hidden" name="appointment_id" value="' . $row["id"] . '">';
                                    echo '<input type="hidden" name="new_status" value="cancelled">';
                                    echo '<input type="hidden" name="update_status" value="1">';
                                    echo '<button type="submit" class="action-btn btn-cancel">Cancel</button>';
                                    echo '</form>';
                                } else if ($row["status"] == 'confirmed') {
                                    echo '<form method="POST" action="" style="display:inline;">';
                                    echo '<input type="hidden" name="appointment_id" value="' . $row["id"] . '">';
                                    echo '<input type="hidden" name="new_status" value="cancelled">';
                                    echo '<input type="hidden" name="update_status" value="1">';
                                    echo '<button type="submit" class="action-btn btn-cancel">Cancel</button>';
                                    echo '</form>';
                                }
                                echo '</td>';
                                echo '</tr>';
                            }
                        } else {
                            echo '<tr><td colspan="8" class="no-appointments">No appointments found.</td></tr>';
                        }
                        
                        $conn->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <footer>
            <p>&copy; 2025 Psychiatry Clinic. All rights reserved.</p>
        </footer>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            
            // Update active tab button
            document.querySelectorAll('.nav-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            event.target.classList.add('active');
        }
        
        function openBookingForm(doctorId, doctorName, doctorSpecialization) {
            // Switch to booking tab
            switchTab('booking');
            
            // Set the selected doctor
            document.getElementById('doctor_id').value = doctorId;
            
            // Update the selected doctor info display
            document.getElementById('selected-doctor-info').style.display = 'block';
            document.getElementById('doctor-name').textContent = doctorName;
            document.getElementById('doctor-specialization').textContent = doctorSpecialization;
            
            // Scroll to form
            document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
        }
        
        function updateSelectedDoctor() {
            const doctorSelect = document.getElementById('doctor_id');
            const selectedOption = doctorSelect.options[doctorSelect.selectedIndex];
            
            if (selectedOption.value !== "") {
                document.getElementById('selected-doctor-info').style.display = 'block';
                document.getElementById('doctor-name').textContent = selectedOption.getAttribute('data-name');
                document.getElementById('doctor-specialization').textContent = selectedOption.getAttribute('data-specialization');
            } else {
                document.getElementById('selected-doctor-info').style.display = 'none';
            }
        }
        
        // Set minimum date for appointment to today
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('appointment_date').min = today;
            
            // Check if there's a doctor ID in URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const doctorId = urlParams.get('doctor_id');
            if (doctorId) {
                // Find the option with this value and select it
                const doctorSelect = document.getElementById('doctor_id');
                for (let i = 0; i < doctorSelect.options.length; i++) {
                    if (doctorSelect.options[i].value === doctorId) {
                        doctorSelect.selectedIndex = i;
                        updateSelectedDoctor();
                        break;
                    }
                }
            }
            
            // Add search and filter functionality for appointments
            const searchInput = document.getElementById('searchAppointments');
            const statusFilter = document.getElementById('filterStatus');
            const doctorFilter = document.getElementById('filterDoctor');
            const tableRows = document.querySelectorAll('.appointments-table tbody tr');
            
            function filterAppointments() {
                const searchTerm = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                const doctorValue = doctorFilter.value;
                
                tableRows.forEach(row => {
                    const patientName = row.cells[1].textContent.toLowerCase();
                    const patientEmail = row.cells[2].textContent.toLowerCase();
                    const status = row.cells[6].querySelector('.status-badge').textContent.toLowerCase();
                    const doctorId = row.getAttribute('data-doctor-id') || '';
                    
                    const matchesSearch = patientName.includes(searchTerm) || patientEmail.includes(searchTerm);
                    const matchesStatus = statusValue === '' || status === statusValue;
                    const matchesDoctor = doctorValue === '' || doctorId === doctorValue;
                    
                    if (matchesSearch && matchesStatus && matchesDoctor) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            if (searchInput && statusFilter && doctorFilter) {
                searchInput.addEventListener('input', filterAppointments);
                statusFilter.addEventListener('change', filterAppointments);
                doctorFilter.addEventListener('change', filterAppointments);
            }
        });
    </script>
</body>
</html>