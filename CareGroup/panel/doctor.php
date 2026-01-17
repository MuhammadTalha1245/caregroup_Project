<?php
// doctor.php - Complete Doctor Panel with DoctorManager Class

session_start();

// Include required files
require_once '../db/dbpdo.php'; // Your PDO connection file
require_once '../includes/d_function.php'; // Your DoctorManager class

// Check if doctor is logged in
if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../auth/doctorsignin.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];

// Initialize DoctorManager
$doctorManager = new DoctorManager($pdo);

// Initialize variables
$current_theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'light';
$doctor_name = "Doctor";
$doctor_specialty = "Specialist";
$appointment_stats = [];
$today_appointments = [];
$patients = [];
$all_appointments = [];
$doctor_details = [];
$recent_activities = [];

try {
    // Get doctor information
    $stmt = $pdo->prepare("
        SELECT d.*, s.name as specialty_name 
        FROM doctors d 
        LEFT JOIN specializations s ON d.specialization_id = s.id 
        WHERE d.id = ?
    ");
    $stmt->execute([$doctor_id]);
    $doctor_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($doctor_data) {
        $doctor_name = $doctor_data['first_name'] . ' ' . $doctor_data['last_name'];
        $doctor_specialty = $doctor_data['specialty_name'] ?? 'General Practitioner';
        $doctor_details = $doctor_data;
    }

    // Get data using DoctorManager
    $appointment_stats = $doctorManager->getAppointmentStats($doctor_id);
    $today_appointments = $doctorManager->getTodayAppointments($doctor_id);
    $patients = $doctorManager->getDoctorPatients($doctor_id);
    $all_appointments = $doctorManager->getAllAppointments($doctor_id);
    $recent_activities = $doctorManager->getRecentActivities($doctor_id, 5);

    // Handle theme preference update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme'])) {
        $_SESSION['theme'] = $_POST['theme'];
        $current_theme = $_POST['theme'];
        
        // AJAX response
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'theme' => $current_theme]);
            exit();
        }
    }

    // Handle appointment status updates
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_appointment_status'])) {
        $appointment_id = $_POST['appointment_id'];
        $status = $_POST['status'];
        $notes = $_POST['notes'] ?? '';
        
        $result = $doctorManager->updateAppointmentStatus($appointment_id, $doctor_id, $status, $notes);
        
        if ($result['success']) {
            $_SESSION['success_message'] = $result['message'];
        } else {
            $_SESSION['error_message'] = $result['error'];
        }
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    // Handle appointment cancellation
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        $cancellation_reason = $_POST['cancellation_reason'] ?? '';
        
        $result = $doctorManager->cancelAppointment($appointment_id, $doctor_id, $cancellation_reason);
        
        if ($result['success']) {
            $_SESSION['success_message'] = $result['message'];
        } else {
            $_SESSION['error_message'] = $result['error'];
        }
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    // Handle appointment rescheduling
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reschedule_appointment'])) {
        $appointment_id = $_POST['appointment_id'];
        $new_date = $_POST['new_date'];
        $new_time = $_POST['new_time'];
        $reason = $_POST['reschedule_reason'] ?? '';
        
        $result = $doctorManager->rescheduleAppointment($appointment_id, $doctor_id, $new_date, $new_time, $reason);
        
        if ($result['success']) {
            $_SESSION['success_message'] = $result['message'];
        } else {
            $_SESSION['error_message'] = $result['error'];
        }
        
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    // Handle patient search
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search_patients'])) {
        $search_term = $_POST['search_term'] ?? '';
        if (!empty($search_term)) {
            $patients = $doctorManager->searchPatients($doctor_id, $search_term);
        }
    }

    // Handle profile update
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
        $first_name = $_POST['first_name'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $bio = $_POST['bio'] ?? '';
        
        // Update in database
        $stmt = $pdo->prepare("
            UPDATE doctors SET 
            first_name = ?, 
            last_name = ?, 
            email = ?, 
            phone = ?, 
            bio = ?,
            updated_at = NOW()
            WHERE id = ?
        ");
        
        if ($stmt->execute([$first_name, $last_name, $email, $phone, $bio, $doctor_id])) {
            $_SESSION['success_message'] = "Profile updated successfully!";
            $_SESSION['doctor_name'] = $first_name . ' ' . $last_name;
            $doctor_name = $_SESSION['doctor_name'];
            // Refresh doctor data
            $stmt = $pdo->prepare("SELECT * FROM doctors WHERE id = ?");
            $stmt->execute([$doctor_id]);
            $doctor_details = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $_SESSION['error_message'] = "Failed to update profile. Please try again.";
        }
        
        header("Location: " . $_SERVER['PHP_SELF'] . "#profileSection");
        exit();
    }

    // Handle logout
    if (isset($_GET['logout'])) {
        session_destroy();
        header("Location: ../auth/doctorsignin.php");
        exit();
    }

} catch (Exception $e) {
    error_log("Error in doctor panel: " . $e->getMessage());
    $_SESSION['error_message'] = "An error occurred. Please try again.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Clinic | Doctor Panel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FullCalendar CSS -->
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../styles/doctor.css">
</head>
<body data-theme="<?php echo $current_theme; ?>">
    <!-- Main Dashboard -->
    <div id="dashboard">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-stethoscope"></i>
                    </div>
                    <div class="logo-text">MediCare</div>
                </div>
            </div>
            
            <nav class="sidebar-menu">
                <ul>
                    <li>
                        <a href="#" class="active" data-section="dashboardSection">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="appointmentsSection">
                            <i class="fas fa-calendar-check"></i>
                            <span>Appointments</span>
                            <?php if (isset($appointment_stats['pending_appointments']) && $appointment_stats['pending_appointments'] > 0): ?>
                                <span class="menu-badge"><?php echo $appointment_stats['pending_appointments']; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="patientsSection">
                            <i class="fas fa-user-injured"></i>
                            <span>My Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" data-section="profileSection">
                            <i class="fas fa-user-md"></i>
                            <span>Profile</span>
                        </a>
                    </li>
                    <li>
                        <a href="?logout=true">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        
        <div class="mobile-overlay" id="mobileOverlay"></div>
        
        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Top Navigation -->
            <div class="top-navbar">
                <div class="nav-left">
                    <button class="toggle-sidebar" id="toggleSidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" class="form-control" placeholder="Search patients, appointments...">
                    </div>
                </div>
                
                <div class="nav-right">
                    <button class="theme-toggle" id="themeToggle">
                        <i class="fas <?php echo $current_theme === 'dark' ? 'fa-sun' : 'fa-moon'; ?>"></i>
                    </button>
                    
                    <button class="nav-icon" style="position: relative;">
                        <i class="fas fa-bell"></i>
                        <?php if (isset($appointment_stats['pending_appointments']) && $appointment_stats['pending_appointments'] > 0): ?>
                            <span class="notification-badge"><?php echo $appointment_stats['pending_appointments']; ?></span>
                        <?php endif; ?>
                    </button>
                    
                    <div class="user-menu">
                        <div class="user-avatar">
                            <?php echo substr($doctor_name, 0, 1); ?>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?php echo htmlspecialchars($doctor_name); ?></div>
                            <div class="user-role"><?php echo htmlspecialchars($doctor_specialty); ?></div>
                        </div>
                     <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" data-section="profile"><i class="fas fa-user me-2"></i> My Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" id="logoutBtn"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                    </div>
                </div>
            </div>
            
            <!-- Success/Error Messages -->
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['success_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['error_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>
            
            <!-- Dashboard Section -->
            <div class="content-section" id="dashboardSection">
                <div class="page-header">
                    <h1 class="page-title">Dashboard</h1>
                    <div class="page-actions">
                        <button class="btn btn-outline-secondary">
                            <i class="fas fa-download"></i> Export Report
                        </button>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="stats-icon appointments">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <h3 class="stats-number"><?php echo $appointment_stats['today_count'] ?? 0; ?></h3>
                                <p class="stats-label">Today's Appointments</p>
                                <div class="stats-change positive">
                                    <i class="fas fa-arrow-up"></i> Ready for today
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="stats-icon patients">
                                    <i class="fas fa-user-injured"></i>
                                </div>
                                <h3 class="stats-number"><?php echo $appointment_stats['total_patients'] ?? 0; ?></h3>
                                <p class="stats-label">Total Patients</p>
                                <div class="stats-change positive">
                                    <i class="fas fa-arrow-up"></i> Under your care
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="stats-icon availability">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h3 class="stats-number"><?php echo $appointment_stats['pending_appointments'] ?? 0; ?></h3>
                                <p class="stats-label">Pending Appointments</p>
                                <div class="stats-change <?php echo ($appointment_stats['pending_appointments'] ?? 0) > 0 ? 'negative' : 'positive'; ?>">
                                    <i class="fas fa-<?php echo ($appointment_stats['pending_appointments'] ?? 0) > 0 ? 'arrow-up' : 'check'; ?>"></i>
                                    <?php echo ($appointment_stats['pending_appointments'] ?? 0) > 0 ? 'Need attention' : 'All clear'; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6">
                        <div class="card stats-card">
                            <div class="card-body">
                                <div class="stats-icon rating">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h3 class="stats-number"><?php echo $appointment_stats['completed_appointments'] ?? 0; ?></h3>
                                <p class="stats-label">Completed (30 days)</p>
                                <div class="stats-change positive">
                                    <i class="fas fa-arrow-up"></i> Successful treatments
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Today's Appointments</h5>
                                <div class="card-header-actions">
                                    <button class="btn btn-sm btn-primary" onclick="showSection('appointmentsSection')">View All</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php if (count($today_appointments) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Patient</th>
                                                    <th>Time</th>
                                                    <th>Reason</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($today_appointments as $appointment): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="user-avatar me-3"><?php echo substr($appointment['patient_name'], 0, 1); ?></div>
                                                                <div>
                                                                    <div class="fw-bold"><?php echo htmlspecialchars($appointment['patient_name']); ?></div>
                                                                    <div class="text-muted small"><?php echo htmlspecialchars($appointment['patient_phone']); ?></div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                                        <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                                                        <td>
                                                            <?php 
                                                            $status_class = '';
                                                            switch($appointment['status']) {
                                                                case 'scheduled': $status_class = 'bg-primary'; break;
                                                                case 'completed': $status_class = 'bg-success'; break;
                                                                case 'cancelled': $status_class = 'bg-danger'; break;
                                                                case 'no_show': $status_class = 'bg-warning'; break;
                                                                default: $status_class = 'bg-secondary';
                                                            }
                                                            ?>
                                                            <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst(str_replace('_', ' ', $appointment['status'])); ?></span>
                                                        </td>
                                                        <td>
                                                            <div class="action-buttons">
                                                                <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment(<?php echo $appointment['id']; ?>)">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                                <?php if ($appointment['status'] == 'scheduled'): ?>
                                                                    <form method="POST" action="" style="display: inline;">
                                                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                                        <input type="hidden" name="status" value="completed">
                                                                        <input type="hidden" name="update_appointment_status" value="1">
                                                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                                                            <i class="fas fa-check"></i>
                                                                        </button>
                                                                    </form>
                                                                    <button class="btn btn-sm btn-outline-danger" onclick="cancelAppointment(<?php echo $appointment['id']; ?>)">
                                                                        <i class="fas fa-times"></i>
                                                                    </button>
                                                                    <button class="btn btn-sm btn-outline-warning" onclick="rescheduleAppointment(<?php echo $appointment['id']; ?>)">
                                                                        <i class="fas fa-calendar-alt"></i>
                                                                    </button>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                        <h5>No appointments scheduled for today</h5>
                                        <p class="text-muted">You're all caught up! Enjoy your day.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Recent Activities -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Activities</h5>
                            </div>
                            <div class="card-body">
                                <?php if (count($recent_activities) > 0): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_activities as $activity): ?>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="fw-bold">
                                                        <?php echo htmlspecialchars($activity['patient_name']); ?>
                                                        <span class="badge bg-<?php echo $activity['type'] == 'appointment' ? 'primary' : 'success'; ?>">
                                                            <?php echo ucfirst($activity['type']); ?>
                                                        </span>
                                                    </div>
                                                    <div class="text-muted small"><?php echo htmlspecialchars($activity['reason']); ?></div>
                                                </div>
                                                <div class="text-end">
                                                    <div class="text-muted small">
                                                        <?php echo date('M j, g:i A', strtotime($activity['updated_at'])); ?>
                                                    </div>
                                                    <span class="badge bg-<?php 
                                                        switch($activity['status']) {
                                                            case 'completed': echo 'success'; break;
                                                            case 'scheduled': echo 'primary'; break;
                                                            case 'cancelled': echo 'danger'; break;
                                                            case 'registered': echo 'info'; break;
                                                            default: echo 'secondary';
                                                        }
                                                    ?>">
                                                        <?php echo ucfirst($activity['status']); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                                        <h5>No recent activities</h5>
                                        <p class="text-muted">Activities will appear here as they occur.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Upcoming Schedule</h5>
                            </div>
                            <div class="card-body">
                                <div id="calendar"></div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary" onclick="showSection('appointmentsSection')">
                                        <i class="fas fa-calendar-plus me-2"></i>Manage Appointments
                                    </button>
                                    <button class="btn btn-success" onclick="showSection('patientsSection')">
                                        <i class="fas fa-users me-2"></i>View Patients
                                    </button>
                                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                        <i class="fas fa-user-edit me-2"></i>Update Profile
                                    </button>
                                    <button class="btn btn-warning">
                                        <i class="fas fa-file-medical me-2"></i>Medical Records
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Appointments Section -->
            <div class="content-section" id="appointmentsSection" style="display: none;">
                <div class="page-header">
                    <h1 class="page-title">All Appointments</h1>
                    <div class="page-actions">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                Filter
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="filterAppointments('all')">All Appointments</a></li>
                                <li><a class="dropdown-item" href="#" onclick="filterAppointments('scheduled')">Scheduled</a></li>
                                <li><a class="dropdown-item" href="#" onclick="filterAppointments('completed')">Completed</a></li>
                                <li><a class="dropdown-item" href="#" onclick="filterAppointments('cancelled')">Cancelled</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="appointmentsTable">
                                <thead>
                                    <tr>
                                        <th>Patient</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_appointments as $appointment): ?>
                                        <tr data-status="<?php echo $appointment['status']; ?>">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar me-3"><?php echo substr($appointment['patient_name'], 0, 1); ?></div>
                                                    <div>
                                                        <div class="fw-bold"><?php echo htmlspecialchars($appointment['patient_name']); ?></div>
                                                        <div class="text-muted small"><?php echo htmlspecialchars($appointment['patient_phone']); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo date('M j, Y', strtotime($appointment['appointment_date'])); ?></td>
                                            <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                                            <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                                            <td>
                                                <?php 
                                                $status_class = '';
                                                switch($appointment['status']) {
                                                    case 'scheduled': $status_class = 'bg-primary'; break;
                                                    case 'completed': $status_class = 'bg-success'; break;
                                                    case 'cancelled': $status_class = 'bg-danger'; break;
                                                    case 'no_show': $status_class = 'bg-warning'; break;
                                                    default: $status_class = 'bg-secondary';
                                                }
                                                ?>
                                                <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst(str_replace('_', ' ', $appointment['status'])); ?></span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <button class="btn btn-sm btn-outline-primary" onclick="viewAppointment(<?php echo $appointment['id']; ?>)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <?php if ($appointment['status'] == 'scheduled'): ?>
                                                        <form method="POST" action="" style="display: inline;">
                                                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                            <input type="hidden" name="status" value="completed">
                                                            <input type="hidden" name="update_appointment_status" value="1">
                                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                        <button class="btn btn-sm btn-outline-danger" onclick="cancelAppointment(<?php echo $appointment['id']; ?>)">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-warning" onclick="rescheduleAppointment(<?php echo $appointment['id']; ?>)">
                                                            <i class="fas fa-calendar-alt"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Patients Section -->
            <div class="content-section" id="patientsSection" style="display: none;">
                <div class="page-header">
                    <h1 class="page-title">My Patients</h1>
                    <div class="page-actions">
                        <form method="POST" class="d-flex gap-2">
                            <div class="search-box" style="width: 250px;">
                                <i class="fas fa-search"></i>
                                <input type="text" name="search_term" class="form-control" placeholder="Search patients..." value="<?php echo $_POST['search_term'] ?? ''; ?>">
                            </div>
                            <button type="submit" name="search_patients" class="btn btn-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        Patient List
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Total Appointments</th>
                                        <th>Last Visit</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($patients as $patient): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                                        <span><?php echo substr($patient['full_name'], 0, 1); ?></span>
                                                    </div>
                                                    <div><?php echo htmlspecialchars($patient['full_name']); ?></div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($patient['phone']); ?></td>
                                            <td><?php echo htmlspecialchars($patient['email']); ?></td>
                                            <td><?php echo $patient['total_appointments']; ?></td>
                                            <td><?php echo $patient['last_visit'] ? date('M j, Y', strtotime($patient['last_visit'])) : 'Never'; ?></td>
                                            <td class="action-buttons">
                                                <button class="btn btn-sm btn-outline-primary" onclick="viewPatient(<?php echo $patient['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-file-medical"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Profile Section -->
            <div class="content-section" id="profileSection" style="display: none;">
                <div class="page-header">
                    <h1 class="page-title">My Profile</h1>
                    <div class="page-actions">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-edit"></i> Edit Profile
                        </button>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="profile-header">
                                <div class="profile-avatar">
                                    <?php echo substr($doctor_name, 0, 1); ?>
                                </div>
                                <h2 class="profile-name"><?php echo htmlspecialchars($doctor_name); ?></h2>
                                <p class="profile-specialty"><?php echo htmlspecialchars($doctor_specialty); ?></p>
                                
                                <div class="profile-stats">
                                    <div class="profile-stat">
                                        <div class="profile-stat-value"><?php echo $appointment_stats['total_patients'] ?? 0; ?></div>
                                        <div class="profile-stat-label">Patients</div>
                                    </div>
                                    <div class="profile-stat">
                                        <div class="profile-stat-value"><?php echo $appointment_stats['completed_appointments'] ?? 0; ?></div>
                                        <div class="profile-stat-label">Completed</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <p class="form-control-static"><?php echo htmlspecialchars($doctor_details['email'] ?? 'Not provided'); ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <p class="form-control-static"><?php echo htmlspecialchars($doctor_details['phone'] ?? 'Not provided'); ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Specialization</label>
                                    <p class="form-control-static"><?php echo htmlspecialchars($doctor_specialty); ?></p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Experience</label>
                                    <p class="form-control-static"><?php echo htmlspecialchars($doctor_details['experience_years'] ?? '0'); ?> years</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Bio</h5>
                            </div>
                            <div class="card-body">
                                <p><?php echo htmlspecialchars($doctor_details['bio'] ?? 'No bio information available.'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cancel Appointment Modal -->
    <div class="modal fade" id="cancelAppointmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="appointment_id" id="cancelAppointmentId">
                        <input type="hidden" name="cancel_appointment" value="1">
                        <p>Are you sure you want to cancel this appointment?</p>
                        <div class="mb-3">
                            <label for="cancellationReason" class="form-label">Reason for cancellation (optional)</label>
                            <textarea class="form-control" id="cancellationReason" name="cancellation_reason" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No, Keep It</button>
                        <button type="submit" class="btn btn-danger">Yes, Cancel Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reschedule Appointment Modal -->
    <div class="modal fade" id="rescheduleAppointmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reschedule Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="appointment_id" id="rescheduleAppointmentId">
                        <input type="hidden" name="reschedule_appointment" value="1">
                        <div class="mb-3">
                            <label for="new_date" class="form-label">New Date</label>
                            <input type="date" class="form-control" id="new_date" name="new_date" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_time" class="form-label">New Time</label>
                            <input type="time" class="form-control" id="new_time" name="new_time" required>
                        </div>
                        <div class="mb-3">
                            <label for="reschedule_reason" class="form-label">Reason for rescheduling (optional)</label>
                            <textarea class="form-control" id="reschedule_reason" name="reschedule_reason" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Reschedule Appointment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="update_profile" value="1">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($doctor_details['first_name'] ?? ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($doctor_details['last_name'] ?? ''); ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($doctor_details['email'] ?? ''); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($doctor_details['phone'] ?? ''); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio</label>
                            <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo htmlspecialchars($doctor_details['bio'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap & jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    

<script src="../js/doctor.js"></script>
</body>
</html>
<?php
// Close database connection
if (isset($pdo)) {
    $pdo = null;
}
?>