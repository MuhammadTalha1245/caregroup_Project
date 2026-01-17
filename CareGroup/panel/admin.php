<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
// include('../db/dbpdo.php');

checkAuth();

// Create missing tables if they don't exist
createMissingTables($pdo);
createUploadsDirectory();
// Get current section from URL or default to dashboard
$currentSection = isset($_GET['section']) ? $_GET['section'] : 'dashboard';

// Get the data
$totalDoctors = getTotalDoctors($pdo);
$totalPatients = getTotalPatients($pdo);
$totalCities = getTotalCities($pdo);
$totalUsers = getTotalUsers($pdo);
$recentAppointments = getRecentAppointments($pdo);
$cities = getCities($pdo);
$doctors = getDoctors($pdo);
$patients = getPatients($pdo);
$users = getUsers($pdo);
$specializations = getSpecializations($pdo);

// Handle form submissions
// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_city':
                try {
                    $stmt = $pdo->prepare("INSERT INTO cities (city_name, state, country, zip_code) VALUES (?, ?, ?, ?)");
                    $stmt->execute([
                        htmlspecialchars($_POST['city_name']), 
                        htmlspecialchars($_POST['state']), 
                        htmlspecialchars($_POST['country']), 
                        htmlspecialchars($_POST['zip_code'])
                    ]);
                    header('Location: admin.php?section=cities&success=City added successfully');
                    exit();
                } catch (PDOException $e) {
                    header('Location: admin.php?section=cities&error=Error adding city: ' . $e->getMessage());
                    exit();
                }
                break;
                
            case 'delete_city':
                try {
                    $stmt = $pdo->prepare("DELETE FROM cities WHERE id = ?");
                    $stmt->execute([$_POST['city_id']]);
                    header('Location: admin.php?section=cities&success=City deleted successfully');
                    exit();
                } catch (PDOException $e) {
                    header('Location: admin.php?section=cities&error=Error deleting city: ' . $e->getMessage());
                    exit();
                }
                break;
                
            case 'update_city':
                try {
                    $stmt = $pdo->prepare("UPDATE cities SET city_name = ?, state = ?, country = ?, zip_code = ? WHERE id = ?");
                    $stmt->execute([
                        htmlspecialchars($_POST['city_name']), 
                        htmlspecialchars($_POST['state']), 
                        htmlspecialchars($_POST['country']), 
                        htmlspecialchars($_POST['zip_code']), 
                        $_POST['city_id']
                    ]);
                    header('Location: admin.php?section=cities&success=City updated successfully');
                    exit();
                } catch (PDOException $e) {
                    header('Location: admin.php?section=cities&error=Error updating city: ' . $e->getMessage());
                    exit();
                }
                break;

            case 'add_doctor':
                try {
                    if (addDoctor($pdo, $_POST)) {
                        header('Location: admin.php?section=doctors&success=Doctor added successfully');
                        exit();
                    } else {
                        throw new Exception('Failed to add doctor');
                    }
                } catch (PDOException $e) {
                    header('Location: admin.php?section=doctors&error=Error adding doctor: ' . $e->getMessage());
                    exit();
                }
                break;

            case 'update_doctor':
                try {
                    if (updateDoctor($pdo, $_POST)) {
                        header('Location: admin.php?section=doctors&success=Doctor updated successfully');
                        exit();
                    } else {
                        throw new Exception('Failed to update doctor');
                    }
                } catch (PDOException $e) {
                    header('Location: admin.php?section=doctors&error=Error updating doctor: ' . $e->getMessage());
                    exit();
                }
                break;

            case 'delete_doctor':
                try {
                    if (deleteDoctor($pdo, $_POST['doctor_id'])) {
                        header('Location: admin.php?section=doctors&success=Doctor deleted successfully');
                        exit();
                    } else {
                        throw new Exception('Failed to delete doctor');
                    }
                } catch (PDOException $e) {
                    header('Location: admin.php?section=doctors&error=Error deleting doctor: ' . $e->getMessage());
                    exit();
                }
                break;

            case 'add_user':
                try {
                    if (addUser($pdo, $_POST)) {
                        header('Location: admin.php?section=users&success=User added successfully');
                        exit();
                    } else {
                        throw new Exception('Failed to add user');
                    }
                } catch (PDOException $e) {
                    header('Location: admin.php?section=users&error=Error adding user: ' . $e->getMessage());
                    exit();
                }
                break;

            case 'update_user':
                try {
                    if (updateUser($pdo, $_POST)) {
                        header('Location: admin.php?section=users&success=User updated successfully');
                        exit();
                    } else {
                        throw new Exception('Failed to update user');
                    }
                } catch (PDOException $e) {
                    header('Location: admin.php?section=users&error=Error updating user: ' . $e->getMessage());
                    exit();
                }
                break;

            case 'delete_user':
                try {
                    if (deleteUser($pdo, $_POST['user_id'])) {
                        header('Location: admin.php?section=users&success=User deleted successfully');
                        exit();
                    } else {
                        throw new Exception('Failed to delete user');
                    }
                } catch (PDOException $e) {
                    header('Location: admin.php?section=users&error=Error deleting user: ' . $e->getMessage());
                    exit();
                }
                break;

            // Add patient cases
         case 'update_patient':
    try {
        error_log("=== UPDATE PATIENT REQUEST ===");
        error_log("POST data: " . print_r($_POST, true));
        
        if (updatePatient($pdo, $_POST)) {
            error_log("Patient update successful");
            header('Location: admin.php?section=patients&success=Patient updated successfully');
            exit();
        } else {
            error_log("Patient update returned false");
            throw new Exception('Failed to update patient');
        }
    } catch (Exception $e) {
        error_log("Patient update error: " . $e->getMessage());
        header('Location: admin.php?section=patients&error=Error updating patient: ' . $e->getMessage());
        exit();
    }
    break;

            case 'delete_patient':
                try {
                    if (deletePatient($pdo, $_POST['patient_id'])) {
                        header('Location: admin.php?section=patients&success=Patient deleted successfully');
                        exit();
                    } else {
                        throw new Exception('Failed to delete patient');
                    }
                } catch (Exception $e) {
                    header('Location: admin.php?section=patients&error=Error deleting patient: ' . $e->getMessage());
                    exit();
                }
                break; // <-- THIS WAS MISSING

       
       
       // Add this to your existing POST handling switch statement
case 'update_website_content':
    try {
        if (updateWebsiteContent($pdo, $_POST)) {
            header('Location: admin.php?section=website&success=Website content updated successfully');
            exit();
        } else {
            throw new Exception('Failed to update website content');
        }
    } catch (Exception $e) {
        header('Location: admin.php?section=website&error=Error updating website content: ' . $e->getMessage());
        exit();
    }
    break;
       
            } // This closes the switch statement
    } // This closes the if(isset($_POST['action']))
} // This closes the if($_SERVER['REQUEST_METHOD'] === 'POST')
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Group | Advanced Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="../styles/admin.css">
</head>
<body>
    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay"></div>

    <!-- Confirmation Dialog -->
    <div class="confirmation-dialog" id="confirmationDialog">
        <div class="confirmation-content">
            <h4 class="mb-3" id="confirmationTitle">Confirm Action</h4>
            <p id="confirmationMessage">Are you sure you want to perform this action?</p>
            <div class="confirmation-actions">
                <button class="btn btn-secondary" id="confirmCancel">Cancel</button>
                <button class="btn btn-danger" id="confirmAction">Delete</button>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-stethoscope"></i>
                </div>
                <div class="logo-text">CareGroup Admin</div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul>
                <li><a href="?section=dashboard" class="<?php echo $currentSection === 'dashboard' ? 'active' : ''; ?>" data-section="dashboard"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li><a href="?section=cities" class="<?php echo $currentSection === 'cities' ? 'active' : ''; ?>" data-section="cities"><i class="fas fa-city"></i> <span>Manage Cities</span> <span class="menu-badge"><?php echo count($cities); ?></span></a></li>
                <li><a href="?section=doctors" class="<?php echo $currentSection === 'doctors' ? 'active' : ''; ?>" data-section="doctors"><i class="fas fa-user-md"></i> <span>Manage Doctors</span> <span class="menu-badge"><?php echo count($doctors); ?></span></a></li>
                <li><a href="?section=patients" class="<?php echo $currentSection === 'patients' ? 'active' : ''; ?>" data-section="patients"><i class="fas fa-user-injured"></i> <span>Manage Patients</span></a></li>
                <li><a href="?section=users" class="<?php echo $currentSection === 'users' ? 'active' : ''; ?>" data-section="users"><i class="fas fa-users"></i> <span>Manage Users</span></a></li>
                
<li><a href="?section=website" class="<?php echo $currentSection === 'website' ? 'active' : ''; ?>" data-section="website">
    <i class="fas fa-globe"></i> <span>Website Content</span>
</a></li>
               
                <li><a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Success/Error Messages -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_GET['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Top Navigation -->
        <nav class="top-navbar">
            <div class="nav-left">
                <button class="toggle-sidebar" id="toggleSidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Search patients, doctors, appointments...">
                </div>
            </div>
            <div class="nav-right">
                <!-- <button class="theme-toggle" id="themeToggle">
                    <i class="fas fa-moon"></i>
                </button> -->
                <button class="nav-icon">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">5</span>
                </button>
                <button class="nav-icon">
                    <i class="fas fa-envelope"></i>
                    <span class="notification-badge">3</span>
                </button>
                <div class="user-menu" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <span><?php echo strtoupper(substr($_SESSION['admin_name'], 0, 2)); ?></span>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                        <div class="user-role"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['admin_role'])); ?></div>
                    </div>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../auth/logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </nav>

        <!-- Dashboard Section -->
        <?php if ($currentSection === 'dashboard'): ?>
        <div id="dashboard" class="content-section">
            <div class="page-header">
                <h2 class="page-title">Dashboard Overview</h2>
                <div class="page-actions">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> New Appointment
                    </button>
                    <div class="date-selector">
                        <select class="form-select form-select-sm w-auto d-inline-block">
                            <option>Today</option>
                            <option>This Week</option>
                            <option selected>This Month</option>
                            <option>This Year</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
                    <div class="card stats-card animate__animated animate__fadeInUp">
                        <div class="stats-icon doctor">
                            <i class="fas fa-user-md"></i>
                        </div>
                        <div class="stats-number"><?php echo $totalDoctors; ?></div>
                        <div class="stats-label">Total Doctors</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> 12% increase
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
                    <div class="card stats-card animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="stats-icon patient">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <div class="stats-number"><?php echo $totalPatients; ?></div>
                        <div class="stats-label">Total Patients</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> 8% increase
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
                    <div class="card stats-card animate__animated animate__fadeInUp animate__delay-2s">
                        <div class="stats-icon city">
                            <i class="fas fa-city"></i>
                        </div>
                        <div class="stats-number"><?php echo $totalCities; ?></div>
                        <div class="stats-label">Cities</div>
                        <div class="stats-change positive">
                            <i class="fas fa-arrow-up"></i> 2 new
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 mb-4">
                    <div class="card stats-card animate__animated animate__fadeInUp animate__delay-3s">
                        <div class="stats-icon user">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-number"><?php echo $totalUsers; ?></div>
                        <div class="stats-label">System Users</div>
                        <div class="stats-change negative">
                            <i class="fas fa-arrow-down"></i> 1 less
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row mt-4">
                <div class="col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-header">
                            Recent Appointments
                            <div class="card-header-actions">
                                <button class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-1"></i> New
                                </button>
                                <button class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Patient</th>
                                            <th>Doctor</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentAppointments as $appointment): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                                        <span><?php echo substr($appointment['patient_first'], 0, 1) . substr($appointment['patient_last'], 0, 1); ?></span>
                                                    </div>
                                                    <div><?php echo htmlspecialchars($appointment['patient_first'] . ' ' . $appointment['patient_last']); ?></div>
                                                </div>
                                            </td>
                                            <td>Dr. <?php echo htmlspecialchars($appointment['doctor_first'] . ' ' . $appointment['doctor_last']); ?></td>
                                            <td><?php echo htmlspecialchars($appointment['appointment_date']); ?></td>
                                            <td><?php echo htmlspecialchars($appointment['appointment_time']); ?></td>
                                            <td><span class="badge bg-success"><?php echo htmlspecialchars($appointment['status']); ?></span></td>
                                            <td class="action-buttons">
                                                <button class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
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
                <div class="col-lg-4 mb-4">
                    <div class="card">
                        <div class="card-header">
                            Quick Actions
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary mb-2">
                                    <i class="fas fa-user-plus me-2"></i> Add New Patient
                                </button>
                                <button class="btn btn-success mb-2">
                                    <i class="fas fa-calendar-plus me-2"></i> Schedule Appointment
                                </button>
                                <button class="btn btn-info mb-2">
                                    <i class="fas fa-file-medical me-2"></i> Generate Report
                                </button>
                                <button class="btn btn-warning">
                                    <i class="fas fa-bell me-2"></i> Send Notifications
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Cities Management -->
        <?php if ($currentSection === 'cities'): ?>
        <div id="cities" class="content-section">
            <div class="page-header">
                <h2 class="page-title">Manage Cities</h2>
                <div class="page-actions">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCityModal">
                        <i class="fas fa-plus me-2"></i> Add City
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    Cities List
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>City Name</th>
                                    <th>State</th>
                                    <th>Country</th>
                                    <th>Zip Code</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cities as $city): ?>
                                <tr>
                                    <td><?php echo $city['id']; ?></td>
                                    <td><?php echo htmlspecialchars($city['city_name']); ?></td>
                                    <td><?php echo htmlspecialchars($city['state']); ?></td>
                                    <td><?php echo htmlspecialchars($city['country']); ?></td>
                                    <td><?php echo htmlspecialchars($city['zip_code']); ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $city['status'] === 'active' ? 'success' : 'danger'; ?>">
                                            <?php echo ucfirst($city['status']); ?>
                                        </span>
                                    </td>
                                    <td class="action-buttons">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCityModal" 
                                                onclick="editCity(<?php echo $city['id']; ?>, '<?php echo addslashes($city['city_name']); ?>', '<?php echo addslashes($city['state']); ?>', '<?php echo addslashes($city['country']); ?>', '<?php echo addslashes($city['zip_code']); ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this city?')">
                                            <input type="hidden" name="action" value="delete_city">
                                            <input type="hidden" name="city_id" value="<?php echo $city['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Doctors Management -->
        <?php if ($currentSection === 'doctors'): ?>
        <div id="doctors" class="content-section">
            <div class="page-header">
                <h2 class="page-title">Manage Doctors</h2>
                <div class="page-actions">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#doctorModal" onclick="setAddMode()">
                        <i class="fas fa-plus me-2"></i> Add Doctor
                    </button>
                </div>
            </div>

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Doctors List</h5>
                    <div class="input-group" style="width: 250px;">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchDoctors" placeholder="Search doctors...">
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover" id="doctorsTable">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Contact</th>
                                <th>City</th>
                                <th>Experience</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($doctors)): ?>
                                <?php foreach($doctors as $doctor): ?>
                                    <tr id="doctor-row-<?= $doctor['id'] ?>">
                                        <td><?= $doctor['id'] ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="doctor-avatar me-2">
                                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                                                        <i class="fas fa-user-md"></i>
                                                    </div>
                                                </div>
                                                <div>
                                                    <strong>Dr. <?= htmlspecialchars($doctor['first_name'].' '.$doctor['last_name']) ?></strong><br>
                                                    <small class="text-muted">@<?= htmlspecialchars($doctor['username']) ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-info"><?= $doctor['specialization_name'] ?? 'N/A' ?></span></td>
                                        <td><?= htmlspecialchars($doctor['email']) ?><br><small class="text-muted"><?= htmlspecialchars($doctor['phone']) ?></small></td>
                                        <td><?= htmlspecialchars($doctor['city_name'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($doctor['experience_years'] ?: 'N/A') ?> yrs</td>
                                        <td>
                                            <span class="badge bg-<?= $doctor['status']=='active'?'success':($doctor['status']=='inactive'?'danger':'warning') ?>">
                                                <?= ucfirst($doctor['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-primary" onclick='editDoctor(<?= json_encode($doctor) ?>)'><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="confirmDeleteDoctor(<?= $doctor['id'] ?>, '<?= htmlspecialchars($doctor['first_name']) ?>')"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="8" class="text-center py-4 text-muted">No Doctors Found</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>



<!-- Patients Management -->
<?php if ($currentSection === 'patients'): ?>
<div id="patients" class="content-section">
    <div class="page-header">
        <h2 class="page-title">Manage Patients</h2>
        <div class="page-actions">
            <!-- Add patient button can go here if needed -->
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Patients List</h5>
            <div class="d-flex gap-2">
                <div class="input-group" style="width: 300px;">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchPatients" placeholder="Search patients...">
                </div>
                <select class="form-select form-select-sm" style="width: 150px;" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="patientsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Patient Information</th>
                            <th>Contact Details</th>
                            <th>Age</th>
                            <th>Location</th>
                            <th>Last Visit</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($patients) && is_array($patients)): ?>
                            <?php foreach($patients as $patient): ?>
                                <?php
                                // Calculate age from date of birth
                                $age = 'N/A';
                                if (!empty($patient['date_of_birth'])) {
                                    try {
                                        $dob = new DateTime($patient['date_of_birth']);
                                        $today = new DateTime();
                                        $age = $today->diff($dob)->y;
                                    } catch (Exception $e) {
                                        $age = 'N/A';
                                    }
                                }
                                
                                // Format last visit date
                                $lastVisit = !empty($patient['last_visit']) ? 
                                    date('M j, Y', strtotime($patient['last_visit'])) : 'Never';
                                
                                // Get patient initials for avatar
                                $initials = 'PT';
                                if (!empty($patient['full_name'])) {
                                    $nameParts = array_filter(explode(' ', $patient['full_name']));
                                    $initials = '';
                                    foreach ($nameParts as $part) {
                                        $initials .= strtoupper(substr(trim($part), 0, 1));
                                    }
                                    $initials = substr($initials, 0, 2);
                                }
                                ?>
                                <tr data-patient-id="<?= $patient['id'] ?>" 
                                    data-patient-data='<?= htmlspecialchars(json_encode($patient), ENT_QUOTES, 'UTF-8') ?>'>
                                    <td><strong>#<?= str_pad($patient['id'], 4, '0', STR_PAD_LEFT) ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3" style="width: 45px; height: 45px; font-size: 1rem; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);">
                                                <span><?= $initials ?></span>
                                            </div>
                                            <div>
                                                <strong class="d-block">
                                                    <?= htmlspecialchars($patient['full_name'] . ' ' . $patient['last_name']) ?>
                                                </strong>
                                                <small class="text-muted">
                                                    <?= !empty($patient['gender']) ? ucfirst($patient['gender']) : 'Not specified' ?> 
                                                    <?= $age !== 'N/A' ? " • {$age} yrs" : '' ?>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            <i class="fas fa-envelope text-muted me-1"></i>
                                            <?= htmlspecialchars($patient['email'] ?? 'N/A') ?>
                                        </div>
                                        <div class="text-nowrap">
                                            <i class="fas fa-phone text-muted me-1"></i>
                                            <?= htmlspecialchars($patient['phone'] ?? 'N/A') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-bold"><?= $age ?></span>
                                    </td>
                                    <td>
                                        <div class="text-nowrap">
                                            <i class="fas fa-map-marker-alt text-muted me-1"></i>
                                            <?= htmlspecialchars($patient['city_name'] ?? 'N/A') ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?= $lastVisit ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= ($patient['status'] ?? 'active') == 'active' ? 'success' : 'secondary' ?>">
                                            <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                            <?= ucfirst($patient['status'] ?? 'active') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-outline-warning" onclick="editPatient(<?= $patient['id'] ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="confirmDeletePatient(<?= $patient['id'] ?>, '<?= htmlspecialchars($patient['full_name'] . ' ' . $patient['last_name']) ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="fas fa-user-injured fa-3x mb-3 d-block"></i>
                                    <h5>No Patients Found</h5>
                                    <p class="mb-0">No patient records available in the system.</p>
                                    <div class="mt-3">
                                        <button class="btn btn-primary" onclick="createSamplePatients()">
                                            <i class="fas fa-plus me-2"></i>Create Sample Patients
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
    <!-- Edit Patient Modal -->
<div class="modal fade" id="editPatientModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Edit Patient Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="editPatientForm" method="POST" action="">
                <input type="hidden" name="action" value="update_patient">
                <input type="hidden" name="patient_id" id="editPatientId">
                
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0"><i class="fas fa-user-injured me-2"></i>Personal Information</h6>
                        <span class="badge bg-light text-dark">Patient ID: <span id="displayPatientId">-</span></span>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">First Name</label>
                            <input type="text" class="form-control" id="editFirstName" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Last Name</label>
                            <input type="text" class="form-control" id="editLastName" name="last_name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Email</label>
                            <input type="email" class="form-control" id="editEmail" name="email" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" id="editPhone" name="phone">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="editDob" name="date_of_birth">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-select" id="editGender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" id="editAddress" name="address" rows="2" placeholder="Enter complete address"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">City</label>
                            <select class="form-select" id="editCity" name="city_id" required>
                                <option value="">Select City</option>
                                <?php foreach ($cities as $city): ?>
                                    <option value="<?php echo $city['id']; ?>"><?php echo htmlspecialchars($city['city_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <!-- REMOVED BLOOD TYPE FIELD - Not in your database schema -->
                    </div>

                    <hr class="my-4">
                    
                    <h6 class="mb-3"><i class="fas fa-file-medical me-2"></i>Medical Information</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Medical History</label>
                        <textarea class="form-control" id="editMedicalHistory" name="medical_history" rows="3" placeholder="Any pre-existing conditions, allergies, or previous treatments"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Allergies</label>
                        <textarea class="form-control" id="editAllergies" name="allergies" rows="2" placeholder="List any allergies"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Emergency Contact</label>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type="text" class="form-control" id="editEmergencyName" name="emergency_contact_name" placeholder="Contact Name">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="tel" class="form-control" id="editEmergencyPhone" name="emergency_contact_phone" placeholder="Contact Phone">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" id="editStatus" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <!-- <div class="col-md-6 mb-3">
                            <label class="form-label">Last Visit Date</label>
                            <input type="date" class="form-control" id="editLastVisit" name="last_visit">
                        </div> -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Patient
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
   <!-- Users Management -->
     <?php if ($currentSection === 'users'): ?>
<div id="users" class="content-section">
    <div class="page-header">
        <h2 class="page-title">Manage Users</h2>
        <div class="page-actions">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal" onclick="setUserAddMode()">
                <i class="fas fa-plus me-2"></i> Add User
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">System Users</h5>
            <div class="d-flex gap-2">
                <div class="input-group" style="width: 250px;">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchUsers" placeholder="Search users...">
                </div>
                <select class="form-select form-select-sm" style="width: 150px;" id="userStatusFilter">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
              <!-- In the users table section, remove the phone column -->
<table class="table table-hover" id="usersTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Email</th>
            <th>Role</th>
            <!-- REMOVED PHONE COLUMN -->
            <th>Status</th>
            <th>Last Login</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td>
                <div class="d-flex align-items-center">
                    <div class="user-avatar me-2" style="width: 35px; height: 35px; font-size: 0.8rem;">
                        <span>
                            <?php 
                            if (!empty($user['full_name'])) {
                                $nameParts = explode(' ', $user['full_name']);
                                $initials = '';
                                foreach ($nameParts as $part) {
                                    $initials .= strtoupper(substr($part, 0, 1));
                                }
                                echo substr($initials, 0, 2);
                            } else {
                                echo strtoupper(substr($user['username'], 0, 2));
                            }
                            ?>
                        </span>
                    </div>
                    <div>
                        <strong><?php echo htmlspecialchars($user['full_name'] ?: $user['username']); ?></strong><br>
                        <small class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></small>
                    </div>
                </div>
            </td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><span class="badge bg-info"><?php echo ucfirst($user['role']); ?></span></td>
            <!-- REMOVED PHONE CELL -->
            <td>
                <span class="badge bg-<?php echo $user['status'] === 'active' ? 'success' : 'danger'; ?>">
                    <?php echo ucfirst($user['status']); ?>
                </span>
            </td>
            <td><?php echo $user['last_login'] ? date('M j, Y g:i A', strtotime($user['last_login'])) : 'Never'; ?></td>
            <td class="action-buttons">
                <button class="btn btn-sm btn-outline-primary" onclick='editUser(<?= json_encode($user) ?>)'>
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmDeleteUser(<?= $user['id'] ?>, '<?= addslashes($user['username']) ?>')">
                    <i class="fas fa-trash"></i>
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
<?php endif; ?>

    </div>
    <!-- User Modal -->
 <!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="userModalLabel">Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="userForm" action="" method="POST">
                <input type="hidden" name="action" id="userFormAction" value="add_user">
                <input type="hidden" name="id" id="userId" value="">
                
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0"><i class="fas fa-user me-2"></i>User Information</h4>
                        <span class="badge bg-light text-dark fs-6">ID: <span id="displayUserId">New</span></span>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="userFullName" class="form-label required">Full Name</label>
                            <input type="text" class="form-control" id="userFullName" name="full_name" placeholder="Enter full name" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="userUsername" class="form-label required">Username</label>
                            <input type="text" class="form-control" id="userUsername" name="username" placeholder="Enter username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="userEmail" class="form-label required">Email</label>
                            <input type="email" class="form-control" id="userEmail" name="email" placeholder="Enter email address" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="userPassword" class="form-label required" id="userPasswordLabel">Password</label>
                            <input type="password" class="form-control" id="userPassword" name="password" placeholder="Enter password" required>
                            <div class="form-text" id="userPasswordHelp">Minimum 6 characters</div>
                        </div>
                        <!-- REMOVED PHONE FIELD -->
                        <div class="col-md-6 mb-3">
                            <label for="userRole" class="form-label required">Role</label>
                            <select class="form-select" id="userRole" name="role" required>
                                <option value="">Select Role</option>
                                <option value="super_admin">Super Admin</option>
                                <option value="manager">Manager</option>
                                <option value="content_editor">Content Editor</option>
                                <option value="viewer">Viewer</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="userStatus" class="form-label">Status</label>
                            <select class="form-select" id="userStatus" name="status">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="userSubmitButton">
                        <i class="fas fa-save me-2"></i>Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


    <!-- Add City Modal -->
    <div class="modal fade" id="addCityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New City</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_city">
                        <div class="mb-3">
                            <label class="form-label">City Name</label>
                            <input type="text" class="form-control" name="city_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" name="state" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" name="country" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Zip Code</label>
                            <input type="text" class="form-control" name="zip_code">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add City</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit City Modal -->
    <div class="modal fade" id="editCityModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit City</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editCityForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_city">
                        <input type="hidden" name="city_id" id="edit_city_id">
                        <div class="mb-3">
                            <label class="form-label">City Name</label>
                            <input type="text" class="form-control" id="edit_city_name" name="city_name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" id="edit_city_state" name="state" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" id="edit_city_country" name="country" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Zip Code</label>
                            <input type="text" class="form-control" id="edit_city_zip" name="zip_code">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update City</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Doctor Modal -->
    <div class="modal fade" id="doctorModal" tabindex="-1" aria-labelledby="doctorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="doctorModalLabel">Add New Doctor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="doctorForm" action="" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" id="formAction" value="add_doctor">
                    <input type="hidden" name="id" id="doctorId" value="">
                    
                    <div class="modal-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="mb-0"><i class="fas fa-user-md me-2"></i>Doctor Information</h4>
                            <span class="badge bg-light text-dark fs-6">ID: <span id="displayDoctorId">New</span></span>
                        </div>
                        
                        <!-- Profile Image Section -->
                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <div class="profile-image-container mx-auto" id="profileImageContainer">
                                    <img id="profileImagePreview" class="profile-image-preview" src="" alt="Profile Preview" style="display: none; width: 150px; height: 150px; object-fit: cover; border-radius: 10px;">
                                    <div class="profile-image-placeholder" style="width: 150px; height: 150px; background: #f8f9fa; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 3rem; color: #6c757d;">
                                        <i class="fas fa-user-md"></i>
                                    </div>
                                </div>
                                <input type="file" id="profileImage" name="profile_image" accept="image/*" class="d-none">
                                <button type="button" class="btn btn-outline-primary btn-sm mt-2 w-100" id="uploadImageBtn">
                                    <i class="fas fa-upload me-1"></i>Upload Image
                                </button>
                                <div class="form-text text-center">Recommended: 150x150 px, JPG or PNG</div>
                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="firstName" class="form-label required">First Name</label>
                                        <input type="text" class="form-control" id="firstName" name="first_name" placeholder="Enter first name" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="lastName" class="form-label required">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" name="last_name" placeholder="Enter last name" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label required">Username</label>
                                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter username" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label required">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email address" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label required" id="passwordLabel">Password</label>
                                        <input type="password" class="form-control" id="password" name="passwords" placeholder="Enter password" required>
                                        <div class="form-text" id="passwordHelp">Minimum 6 characters</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter phone number">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="border-bottom pb-2 mb-3"><i class="fas fa-briefcase-medical me-2"></i>Professional Information</h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="specialization" class="form-label required">Specialization</label>
                                <select class="form-select" id="specialization" name="specialization_id" required>
                                    <option value="">Select Specialization</option>
                                    <?php foreach ($specializations as $spec): ?>
                                        <option value="<?php echo $spec['id']; ?>"><?php echo htmlspecialchars($spec['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="experience" class="form-label">Experience (Years)</label>
                                <input type="number" class="form-control" id="experience" name="experience_years" placeholder="Years of experience" min="0" max="50">
                            </div>
                        </div>

                        <!-- Location & Status -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label required">City</label>
                                <select class="form-select" id="city" name="city_id" required>
                                    <option value="">Select City</option>
                                    <?php foreach ($cities as $city): ?>
                                        <option value="<?php echo $city['id']; ?>"><?php echo htmlspecialchars($city['city_name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="active" selected>Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="on_leave">On Leave</option>
                                </select>
                            </div>
                        </div>

                        <!-- Additional Information -->
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter full address"></textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Enter doctor's biography"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitButton">
                            <i class="fas fa-save me-2"></i>Save Doctor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
<script src="../js/admin.js"></script>
</body>
</html>