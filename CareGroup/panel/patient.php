<?php
session_start();

// =============================
// SECURITY CONFIGURATION
// =============================
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

// =============================
// APPLICATION CONFIGURATION
// =============================
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes
define('MIN_PASSWORD_LENGTH', 6);

// =============================
// DATABASE CONFIGURATION
// =============================
require_once '../db/dbpdo.php';

// =============================
// INITIAL VARIABLES
// =============================
$isLoggedIn = false;
$patientName = 'Guest';
$patientInitials = 'GU';
$loginError = '';
$registerError = '';
$databaseError = '';
$successMessage = '';

// Arrays for data
$upcomingAppointments = [];
$appointmentHistory = [];
$doctors = [];
$patientProfile = [];
$patientStats = [];
$cities = [];
$specializations = [];
$doctorStats = [];
$popularDoctors = [];
$notifications = [];

// CSRF Token Generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// =============================
// HELPER FUNCTIONS
// =============================
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validatePassword($password) {
    return strlen($password) >= MIN_PASSWORD_LENGTH;
}

function checkRateLimit($identifier) {
    $key = "rate_limit_{$identifier}";
    $attempts = $_SESSION[$key] ?? [];
    $now = time();
    
    // Remove old attempts
    $attempts = array_filter($attempts, function($time) use ($now) {
        return $time > ($now - LOGIN_TIMEOUT);
    });
    
    if (count($attempts) >= MAX_LOGIN_ATTEMPTS) {
        return false;
    }
    
    $attempts[] = $now;
    $_SESSION[$key] = $attempts;
    return true;
}

function generateInitials($name) {
    if (empty($name)) return 'GU';
    
    $names = explode(' ', $name);
    $initials = '';
    $count = 0;
    
    foreach ($names as $n) {
        if (!empty(trim($n)) && $count < 2) {
            $initials .= strtoupper(substr(trim($n), 0, 1));
            $count++;
        }
    }
    
    return $initials ?: 'GU';
}

function formatDate($date) {
    if (empty($date) || $date == '0000-00-00') return 'N/A';
    return date('M j, Y', strtotime($date));
}

function formatTime($time) {
    if (empty($time)) return 'N/A';
    return date('g:i A', strtotime($time));
}

// =============================
// LOGOUT HANDLER
// =============================
if (isset($_GET['logout'])) {
    // Validate CSRF token for logout
    if (isset($_GET['csrf_token']) && hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
        // Clear all session variables
        $_SESSION = array();
        
        // Delete the session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Destroy the session
        session_destroy();
        
        // Redirect to login page
        header('Location: patient.php');
        exit;
    } else {
        die('Invalid CSRF token');
    }
}

// =============================
// CHECK DATABASE CONNECTION
// =============================
if (!isset($pdo) || !$pdo) {
    $databaseError = "Database connection not available. Please check your database configuration.";
}

// Include patients functions
$functionPath = '../includes/p_function.php';
if (file_exists($functionPath)) {
    require_once $functionPath;
} else {
    // Try alternative path
    $functionPath = 'includes/p_function.php';
    if (file_exists($functionPath)) {
        require_once $functionPath;
    } else {
        die("Error: Cannot find p_function.php file. Looked in: ../includes/p_function.php and includes/p_function.php");
    }
}

if (isset($pdo)) {
    $patientManager = new PatientManager($pdo);
} else {
    $databaseError = "Cannot initialize patient manager. Database connection failed.";
}

// =============================
// CHECK LOGIN STATUS
// =============================
if (isset($_SESSION['patient_id'])) {
    $isLoggedIn = true;
    $patientName = $_SESSION['patient_name'] ?? 'Guest';
    $patientInitials = generateInitials($patientName);
}

// =============================
// LOGIN HANDLER
// =============================
if (isset($_POST['login'])) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $loginError = "Security validation failed. Please try again.";
    } else {
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!empty($username) && !empty($password)) {
            // Rate limiting
            if (!checkRateLimit($username)) {
                $loginError = "Too many login attempts. Please try again in 15 minutes.";
            } elseif (isset($patientManager)) {
                $result = $patientManager->loginPatient($username, $password);
                
                if ($result['success']) {
                    // Clear rate limit on successful login
                    unset($_SESSION["rate_limit_{$username}"]);
                    
                    $_SESSION['patient_id'] = $result['patient']['id'];
                    $_SESSION['patient_name'] = $result['patient']['full_name'];
                    $_SESSION['patient_email'] = $result['patient']['email'];
                    $isLoggedIn = true;
                    $patientName = $result['patient']['full_name'];
                    $patientInitials = generateInitials($patientName);
                    
                    // Regenerate session ID for security
                    session_regenerate_id(true);
                    
                    // Redirect to prevent form resubmission
                    header('Location: patient.php');
                    exit;
                } else {
                    $loginError = $result['error'];
                }
            } else {
                $loginError = "System error. Please try again later.";
            }
        } else {
            $loginError = "Please enter both username and password";
        }
    }
}

// =============================
// REGISTRATION HANDLER
// =============================
if (isset($_POST['register'])) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $registerError = "Security validation failed. Please try again.";
    } else {
        $fullName = sanitizeInput($_POST['full_name'] ?? '');
        $lastName = sanitizeInput($_POST['last_name'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $username = sanitizeInput($_POST['reg_username'] ?? '');
        $password = $_POST['reg_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $phone = sanitizeInput($_POST['phone'] ?? '');
        $dateOfBirth = sanitizeInput($_POST['date_of_birth'] ?? '');
        $gender = sanitizeInput($_POST['gender'] ?? '');
        $address = sanitizeInput($_POST['address'] ?? '');

        // Validation
        $errors = [];
        
        if (empty($fullName) || empty($email) || empty($username) || empty($password)) {
            $errors[] = "Please fill in all required fields";
        }
        
        if (!validateEmail($email)) {
            $errors[] = "Please enter a valid email address";
        }
        
        if (!validatePassword($password)) {
            $errors[] = "Password must be at least " . MIN_PASSWORD_LENGTH . " characters long";
        }
        
        if ($password !== $confirmPassword) {
            $errors[] = "Passwords do not match";
        }
        
        if (empty($errors)) {
            $patientData = [
                'full_name' => $fullName,
                'last_name' => $lastName,
                'email' => $email,
                'username' => $username,
                'password' => $password,
                'phone' => $phone,
                'date_of_birth' => $dateOfBirth,
                'gender' => $gender,
                'address' => $address
            ];
            
            if (isset($patientManager)) {
                $result = $patientManager->registerPatient($patientData);
                
                if ($result['success']) {
                    $_SESSION['patient_id'] = $result['patient_id'];
                    $_SESSION['patient_name'] = $fullName;
                    $_SESSION['patient_email'] = $email;
                    $isLoggedIn = true;
                    $patientName = $fullName;
                    $patientInitials = generateInitials($patientName);
                    
                    // Regenerate session ID for security
                    session_regenerate_id(true);
                    
                    header('Location: patient.php');
                    exit;
                } else {
                    $registerError = $result['error'];
                }
            } else {
                $registerError = "System error. Please try again later.";
            }
        } else {
            $registerError = implode("<br>", $errors);
        }
    }
}

// =============================
// HANDLE NEW APPOINTMENT BOOKING
// =============================
if (isset($_POST['book_appointment']) && $isLoggedIn) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $registerError = "Security validation failed. Please try again.";
    } else {
        $doctorId = (int) ($_POST['doctor_id'] ?? 0);
        $appointmentDate = sanitizeInput($_POST['appointment_date'] ?? '');
        $appointmentTime = sanitizeInput($_POST['appointment_time'] ?? '');
        $reason = sanitizeInput($_POST['reason'] ?? '');

        if ($doctorId > 0 && !empty($appointmentDate) && !empty($appointmentTime)) {
            // Validate date is not in the past
            if (strtotime($appointmentDate) < strtotime(date('Y-m-d'))) {
                $registerError = "Appointment date cannot be in the past.";
            } else {
                $appointmentData = [
                    'patient_id' => $_SESSION['patient_id'],
                    'doctor_id' => $doctorId,
                    'appointment_date' => $appointmentDate,
                    'appointment_time' => $appointmentTime,
                    'reason' => $reason
                ];
                
                $result = $patientManager->bookAppointment($appointmentData);
                
                if ($result['success']) {
                    $successMessage = "Appointment booked successfully!";
                    // Refresh to show updated data
                    header('Location: patient.php?success=appointment_booked');
                    exit;
                } else {
                    $registerError = $result['error'];
                }
            }
        } else {
            $registerError = "Please fill all required fields.";
        }
    }
}

// =============================
// UPDATE PROFILE HANDLER
// =============================
if (isset($_POST['update_profile']) && $isLoggedIn) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $registerError = "Security validation failed. Please try again.";
    } else {
        $profileData = [
            'full_name' => sanitizeInput($_POST['full_name'] ?? ''),
            'last_name' => sanitizeInput($_POST['last_name'] ?? ''),
            'email' => sanitizeInput($_POST['email'] ?? ''),
            'phone' => sanitizeInput($_POST['phone'] ?? ''),
            'date_of_birth' => sanitizeInput($_POST['date_of_birth'] ?? ''),
            'gender' => sanitizeInput($_POST['gender'] ?? ''),
            'address' => sanitizeInput($_POST['address'] ?? ''),
            'emergency_contact_name' => sanitizeInput($_POST['emergency_contact_name'] ?? ''),
            'emergency_contact_phone' => sanitizeInput($_POST['emergency_contact_phone'] ?? ''),
            'medical_history' => sanitizeInput($_POST['medical_history'] ?? ''),
            'allergies' => sanitizeInput($_POST['allergies'] ?? '')
        ];
        
        // Validate email
        if (!validateEmail($profileData['email'])) {
            $registerError = "Please enter a valid email address";
        } else {
            $result = $patientManager->updatePatientProfile($_SESSION['patient_id'], $profileData);
            
            if ($result['success']) {
                $_SESSION['patient_name'] = $profileData['full_name'];
                $patientName = $profileData['full_name'];
                $patientInitials = generateInitials($profileData['full_name']);
                $successMessage = "Profile updated successfully!";
            } else {
                $registerError = $result['error'];
            }
        }
    }
}

// =============================
// CANCEL APPOINTMENT HANDLER
// =============================
if (isset($_POST['cancel_appointment']) && $isLoggedIn) {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $registerError = "Security validation failed. Please try again.";
    } else {
        $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
        
        if ($appointmentId > 0) {
            $result = $patientManager->cancelAppointment($appointmentId, $_SESSION['patient_id']);
            
            if ($result['success']) {
                $successMessage = "Appointment cancelled successfully!";
                header('Location: patient.php?success=appointment_cancelled');
                exit;
            } else {
                $registerError = $result['error'];
            }
        }
    }
}

// =============================
// FETCH PATIENT DATA
// =============================
if ($isLoggedIn && isset($patientManager)) {
    try {
        // Get patient profile
        $patientProfile = $patientManager->getPatientProfile($_SESSION['patient_id']);
        
        // Get upcoming appointments
        $upcomingAppointments = $patientManager->getUpcomingAppointments($_SESSION['patient_id']);
        
        // Get appointment history
        $appointmentHistory = $patientManager->getAppointmentHistory($_SESSION['patient_id']);
        
        // Get all doctors
        $doctors = $patientManager->getAllDoctors();
        
        // Get patient statistics
        $patientStats = $patientManager->getPatientStats($_SESSION['patient_id']);
        
        // Get cities and specializations
        $cities = $patientManager->getAllCities();
        $specializations = $patientManager->getAllSpecializations();
        $doctorStats = $patientManager->getDoctorStats();
        $popularDoctors = $patientManager->getPopularDoctors(6);
        
        // Get notifications
        $notifications = $patientManager->getNotifications($_SESSION['patient_id']);
        
    } catch (Exception $e) {
        $databaseError = "Error loading data: " . $e->getMessage();
        error_log("Patient data loading error: " . $e->getMessage());
    }
}

// Check for success messages in URL
if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'appointment_booked':
            $successMessage = "Appointment booked successfully!";
            break;
        case 'appointment_cancelled':
            $successMessage = "Appointment cancelled successfully!";
            break;
        case 'profile_updated':
            $successMessage = "Profile updated successfully!";
            break;
    }
}

// Debug information (remove in production)
if (isset($_GET['debug'])) {
    echo "<pre>";
    echo "Session: "; print_r($_SESSION);
    echo "Database Error: " . $databaseError . "\n";
    echo "Is Logged In: " . ($isLoggedIn ? 'Yes' : 'No') . "\n";
    echo "Patient Manager: " . (isset($patientManager) ? 'Set' : 'Not Set') . "\n";
    echo "</pre>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Group | Patient Portal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/patient.css">
</head>
<body>
    <?php if (!empty($databaseError)): ?>
    <div class="database-error alert alert-danger">
        <strong>Database Error:</strong> <?php echo $databaseError; ?>
    </div>
    <?php endif; ?>

    <?php if (!$isLoggedIn): ?>
    <!-- Login/Register Page -->
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <div class="auth-logo-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div>
                        <h1 class="auth-title">Care Group</h1>
                        <p class="auth-subtitle">Patient Portal</p>
                    </div>
                </div>
            </div>
            
            <div class="auth-tabs">
                <div class="auth-tab active" id="login-tab">Login</div>
                <div class="auth-tab" id="register-tab">Register</div>
            </div>
            
            <!-- Login Form -->
            <div id="login-form">
                <?php if (!empty($loginError)): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $loginError; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="login" value="1">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="mb-3">
                        <label for="login_username" class="form-label">Username or Email</label>
                        <input type="text" class="form-control" id="login_username" name="username" 
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                               placeholder="Enter your username or email" required>
                    </div>
                    <div class="mb-3">
                        <label for="login_password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="login_password" name="password" 
                               placeholder="Enter your password" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                
                <div class="text-center mt-3">
                    <a href="#" class="text-decoration-none">Forgot your password?</a>
                </div>
            </div>
            
            <!-- Register Form -->
            <div id="register-form" style="display: none;">
                <?php if (!empty($registerError)): ?>
                <div class="alert alert-danger"><?php echo $registerError; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <input type="hidden" name="register" value="1">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">First Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="full_name" name="full_name" 
                                   value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" 
                                   placeholder="Enter your first name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                   value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" 
                                   placeholder="Enter your last name">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                               placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                        <label for="reg_username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="reg_username" name="reg_username" 
                               value="<?php echo htmlspecialchars($_POST['reg_username'] ?? ''); ?>" 
                               placeholder="Choose a username" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" 
                               placeholder="Enter your phone number">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" 
                                   value="<?php echo htmlspecialchars($_POST['date_of_birth'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select class="form-select" id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo ($_POST['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($_POST['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo ($_POST['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2" 
                                  placeholder="Enter your address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="reg_password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="reg_password" name="reg_password" 
                               placeholder="Create a password (min. 6 characters)" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                               placeholder="Confirm your password" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label class="form-check-label" for="terms">I agree to the <a href="#" class="text-decoration-none">Terms and Conditions</a></label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- Main Application -->
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="logo-text">CareGroup</div>
            </div>
        </div>
        
        <div class="sidebar-menu">
            <ul>
                <li>
                    <a href="#" class="active" data-section="dashboard">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="#" data-section="appointments">
                        <i class="fas fa-calendar-check"></i>
                        <span>Appointments</span>
                        <?php if (count($upcomingAppointments) > 0): ?>
                        <span class="menu-badge"><?php echo count($upcomingAppointments); ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="#" data-section="doctors">
                        <i class="fas fa-user-md"></i>
                        <span>Doctors</span>
                    </a>
                </li>
                <li>
                    <a href="#" data-section="profile">
                        <i class="fas fa-user-circle"></i>
                        <span>My Profile</span>
                    </a>
                </li>
                <!-- LOGOUT BUTTON -->
                <li>
                    <a href="?logout=1&csrf_token=<?php echo urlencode($_SESSION['csrf_token']); ?>" class="text-danger" onclick="return confirmLogout()">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Mobile Overlay -->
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
                    <input type="text" class="form-control" placeholder="Search...">
                </div>
            </div>
            
            <div class="nav-right">
                <button class="theme-toggle" id="themeToggle">
                    <i class="fas fa-moon"></i>
                </button>
                <button class="nav-icon" id="notificationsBtn">
                    <i class="fas fa-bell"></i>
                    <?php if (count($notifications) > 0): ?>
                    <span class="notification-badge"><?php echo count($notifications); ?></span>
                    <?php endif; ?>
                </button>
                
                <!-- User Menu with Dropdown -->
                <div class="dropdown">
                    <div class="user-menu dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            <?php echo $patientInitials; ?>
                        </div>
                        <div class="user-info">
                            <div class="user-name"><?php echo $patientName; ?></div>
                            <div class="user-role">Patient</div>
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" data-section="profile"><i class="fas fa-user me-2"></i> My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="?logout=1&csrf_token=<?php echo urlencode($_SESSION['csrf_token']); ?>" onclick="return confirmLogout()"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Success/Error Messages -->
        <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo $successMessage; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($registerError)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo $registerError; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Dashboard Content -->
        <div class="content-section" id="dashboard">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Dashboard</h1>
                <div class="page-actions">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                        <i class="fas fa-plus"></i> Book Appointment
                    </button>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row">
                <div class="col-xl-4 col-md-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="stats-icon appointments">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <h3 class="stats-number"><?php echo $patientStats['upcoming_appointments'] ?? 0; ?></h3>
                            <p class="stats-label">Upcoming Appointments</p>
                            <div class="stats-change positive">
                                <i class="fas fa-arrow-up"></i>
                                <span><?php echo $patientStats['appointments_change'] ?? '0'; ?> from last week</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="stats-icon doctors">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <h3 class="stats-number"><?php echo $patientStats['available_doctors'] ?? 0; ?></h3>
                            <p class="stats-label">Available Doctors</p>
                            <div class="stats-change positive">
                                <i class="fas fa-arrow-up"></i>
                                <span><?php echo $patientStats['doctors_change'] ?? '0'; ?> new this month</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6">
                    <div class="card stats-card">
                        <div class="card-body">
                            <div class="stats-icon specialties">
                                <i class="fas fa-stethoscope"></i>
                            </div>
                            <h3 class="stats-number"><?php echo $doctorStats['total_specializations'] ?? 0; ?></h3>
                            <p class="stats-label">Specializations</p>
                            <div class="stats-change positive">
                                <i class="fas fa-arrow-up"></i>
                                <span>Available for consultation</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Upcoming Appointments & Quick Actions -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            Upcoming Appointments
                            <div class="card-header-actions">
                                <button class="btn btn-sm btn-primary" data-section="appointments">View All</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (count($upcomingAppointments) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Doctor</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Department</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($upcomingAppointments as $appointment): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar me-3" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                                        <?php echo generateInitials($appointment['doctor_name'] ?? 'DR'); ?>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold"><?php echo $appointment['doctor_name'] ?? 'Unknown Doctor'; ?></div>
                                                        <div class="text-muted small"><?php echo $appointment['specialty'] ?? 'General'; ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo formatDate($appointment['appointment_date'] ?? 'now'); ?></td>
                                            <td><?php echo formatTime($appointment['appointment_time'] ?? 'now'); ?></td>
                                            <td><?php echo $appointment['specialty'] ?? 'General'; ?></td>
                                            <td>
                                                <?php
                                                $status = $appointment['status'] ?? 'pending';
                                                $badgeClass = [
                                                    'pending' => 'bg-warning',
                                                    'confirmed' => 'bg-success',
                                                    'completed' => 'bg-info',
                                                    'cancelled' => 'bg-danger',
                                                    'rejected' => 'bg-secondary'
                                                ][$status] ?? 'bg-secondary';
                                                ?>
                                                <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($status); ?></span>
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <?php if ($status == 'pending' || $status == 'confirmed'): ?>
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                                        <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                                        <button type="submit" name="cancel_appointment" class="btn btn-sm btn-outline-danger" title="Cancel Appointment">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                    <?php endif; ?>
                                                    <button class="btn btn-sm btn-outline-primary" title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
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
                                <h5>No Upcoming Appointments</h5>
                                <p class="text-muted">You don't have any upcoming appointments scheduled.</p>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                                    <i class="fas fa-plus me-2"></i> Book Your First Appointment
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Actions & Recent Activity -->
                <div class="col-lg-4">
                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            Quick Actions
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary text-start" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                                    <i class="fas fa-calendar-plus me-2"></i> Book Appointment
                                </button>
                                <button class="btn btn-outline-primary text-start" data-section="doctors">
                                    <i class="fas fa-user-md me-2"></i> Find Doctors
                                </button>
                                <button class="btn btn-outline-primary text-start" data-section="profile">
                                    <i class="fas fa-user-edit me-2"></i> Update Profile
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity -->
                    <div class="card mt-4">
                        <div class="card-header">
                            Recent Activity
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <?php if (count($appointmentHistory) > 0): ?>
                                    <?php foreach(array_slice($appointmentHistory, 0, 5) as $activity): ?>
                                    <div class="timeline-item mb-3">
                                        <div class="d-flex">
                                            <div class="timeline-badge bg-primary me-3">
                                                <i class="fas fa-calendar-check"></i>
                                            </div>
                                            <div class="timeline-content">
                                                <h6 class="mb-1">Appointment with Dr. <?php echo $activity['doctor_name']; ?></h6>
                                                <p class="text-muted mb-0 small">
                                                    <?php echo formatDate($activity['appointment_date']); ?> at 
                                                    <?php echo formatTime($activity['appointment_time']); ?>
                                                </p>
                                                <span class="badge bg-<?php echo $activity['status'] == 'completed' ? 'success' : 'warning'; ?>">
                                                    <?php echo ucfirst($activity['status']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="text-center py-3">
                                        <i class="fas fa-history fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">No recent activity</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Popular Doctors Section -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            Recommended Doctors
                            <div class="card-header-actions">
                                <button class="btn btn-sm btn-primary" data-section="doctors">View All Doctors</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php if (count($popularDoctors) > 0): ?>
                                    <?php foreach(array_slice($popularDoctors, 0, 3) as $doctor): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="doctor-card card h-100">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start">
                                                    <div class="user-avatar me-3" style="width: 50px; height: 50px; font-size: 1rem;">
                                                        <?php echo generateInitials($doctor['doctor_name']); ?>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="mb-1"><?php echo $doctor['doctor_name']; ?></h6>
                                                        <p class="text-primary small mb-1"><?php echo $doctor['specialty']; ?></p>
                                                        <p class="text-muted small mb-2">
                                                            <i class="fas fa-map-marker-alt me-1"></i> <?php echo $doctor['city']; ?>
                                                        </p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="badge bg-light text-dark">
                                                                <i class="fas fa-star text-warning me-1"></i> 4.5
                                                            </span>
                                                            <button class="btn btn-sm btn-outline-primary" onclick="selectDoctor(<?php echo $doctor['id']; ?>)">
                                                                Book
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-12 text-center py-4">
                                        <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                                        <h5>No Doctors Available</h5>
                                        <p class="text-muted">Please check back later for available doctors.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Appointments Section -->
        <div class="content-section" id="appointments" style="display: none;">
            <div class="page-header">
                <h2 class="page-title">My Appointments</h2>
                <div class="page-actions">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                        <i class="fas fa-plus me-2"></i> Book New Appointment
                    </button>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    Appointment History
                </div>
                <div class="card-body">
                    <?php if (count($appointmentHistory) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Doctor</th>
                                    <th>Specialty</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($appointmentHistory as $appointment): ?>
                                <tr>
                                    <td>
                                        <div><?php echo formatDate($appointment['appointment_date']); ?></div>
                                        <small class="text-muted"><?php echo formatTime($appointment['appointment_time']); ?></small>
                                    </td>
                                    <td><?php echo $appointment['doctor_name']; ?></td>
                                    <td><?php echo $appointment['specialty']; ?></td>
                                    <td><?php echo $appointment['reason'] ?: 'General Consultation'; ?></td>
                                    <td>
                                        <?php
                                        $status = $appointment['status'] ?? 'pending';
                                        $badgeClass = [
                                            'pending' => 'bg-warning',
                                            'confirmed' => 'bg-success',
                                            'completed' => 'bg-info',
                                            'cancelled' => 'bg-danger',
                                            'rejected' => 'bg-secondary'
                                        ][$status] ?? 'bg-secondary';
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($status); ?></span>
                                    </td>
                                    <td class="action-buttons">
                                        <?php if ($status == 'pending' || $status == 'confirmed'): ?>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this appointment?')">
                                            <input type="hidden" name="appointment_id" value="<?php echo $appointment['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <button type="submit" name="cancel_appointment" class="btn btn-sm btn-outline-danger" title="Cancel Appointment">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h5>No Appointment History</h5>
                        <p class="text-muted">You haven't booked any appointments yet.</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                            <i class="fas fa-plus me-2"></i> Book Your First Appointment
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
<!-- Doctors Section -->
<div class="content-section" id="doctors" style="display: none;">
    <div class="page-header">
        <h2 class="page-title">Find a Doctor</h2>
        <div class="page-actions">
            <button class="btn btn-primary" onclick="resetFilters()">
                <i class="fas fa-refresh me-2"></i> Reset Filters
            </button>
        </div>
    </div>

    <!-- Search Filters -->
    <div class="search-filters">
        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Specialty</label>
                <select class="form-select" id="specialtyFilter">
                    <option value="">All Specialties</option>
                    <?php foreach($specializations as $specialty): ?>
                    <option value="<?php echo htmlspecialchars($specialty['name']); ?>">
                        <?php echo htmlspecialchars($specialty['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Location</label>
                <select class="form-select" id="locationFilter">
                    <option value="">All Locations</option>
                    <?php foreach($cities as $city): ?>
                    <option value="<?php echo htmlspecialchars($city['name']); ?>">
                        <?php echo htmlspecialchars($city['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Experience</label>
                <select class="form-select" id="experienceFilter">
                    <option value="">Any Experience</option>
                    <option value="5">5+ years</option>
                    <option value="10">10+ years</option>
                    <option value="15">15+ years</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Sort By</label>
                <select class="form-select" id="sortFilter" onchange="sortDoctors()">
                    <option value="name">Name A-Z</option>
                    <option value="experience">Experience (High to Low)</option>
                    <option value="specialty">Specialty</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-8 mb-3">
                <label class="form-label">Search by Name or Specialty</label>
                <input type="text" class="form-control" id="doctorSearch" placeholder="Search for a doctor by name or specialty" onkeyup="filterDoctors()">
            </div>
            <div class="col-md-4 mb-3 d-flex align-items-end">
                <div class="d-flex w-100 gap-2">
                    <button class="btn btn-primary flex-grow-1" onclick="filterDoctors()">
                        <i class="fas fa-search me-2"></i> Search
                    </button>
                    <button class="btn btn-outline-secondary" onclick="resetFilters()" title="Reset Filters">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="search-results-info alert alert-info py-2" style="display: none;">
                    <small id="resultsCount">0 doctors found</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Doctors List -->
    <div class="row" id="doctorsList">
        <?php if (count($doctors) > 0): ?>
            <?php foreach($doctors as $doctor): ?>
            <div class="col-lg-4 col-md-6 mb-4 doctor-card" 
                 data-specialty="<?php echo htmlspecialchars($doctor['specialty'] ?? ''); ?>" 
                 data-location="<?php echo htmlspecialchars($doctor['city'] ?? ''); ?>"
                 data-experience="<?php echo $doctor['experience'] ?? 0; ?>"
                 data-name="<?php echo htmlspecialchars(strtolower($doctor['doctor_name'])); ?>">
                <div class="card h-100 doctor-card-item">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div class="user-avatar me-3" style="width: 60px; height: 60px; font-size: 1.2rem;">
                                <?php echo generateInitials($doctor['doctor_name']); ?>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1"><?php echo htmlspecialchars($doctor['doctor_name']); ?></h5>
                                <p class="text-primary mb-2">
                                    <i class="fas fa-stethoscope me-1"></i>
                                    <?php echo htmlspecialchars($doctor['specialty'] ?? 'General Medicine'); ?>
                                </p>
                                <div class="doctor-details">
                                    <div class="doctor-detail mb-1">
                                        <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                        <span class="small"><?php echo htmlspecialchars($doctor['city'] ?? 'Location not specified'); ?></span>
                                    </div>
                                    <div class="doctor-detail mb-1">
                                        <i class="fas fa-graduation-cap text-muted me-2"></i>
                                        <span class="small"><?php echo ($doctor['experience'] ?? 0) . ' years experience'; ?></span>
                                    </div>
                                    <?php if (!empty($doctor['email'])): ?>
                                    <div class="doctor-detail mb-1">
                                        <i class="fas fa-envelope text-muted me-2"></i>
                                        <span class="small"><?php echo htmlspecialchars($doctor['email']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if (!empty($doctor['phone'])): ?>
                                    <div class="doctor-detail mb-3">
                                        <i class="fas fa-phone text-muted me-2"></i>
                                        <span class="small"><?php echo htmlspecialchars($doctor['phone']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="d-grid">
                                    <button class="btn btn-primary" onclick="selectDoctor(<?php echo $doctor['id']; ?>)">
                                        <i class="fas fa-calendar-plus me-2"></i> Book Appointment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-user-md fa-4x text-muted mb-3"></i>
                <h4>No Doctors Available</h4>
                <p class="text-muted">Please check back later for available doctors.</p>
                <button class="btn btn-primary" onclick="location.reload()">
                    <i class="fas fa-refresh me-2"></i> Refresh Page
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>
        <!-- Profile Section -->
     <!-- Profile Section -->
<div class="content-section" id="profile" style="display: none;">
    <div class="page-header">
        <h2 class="page-title">My Profile</h2>
        <div class="page-actions">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="fas fa-edit me-2"></i> Edit Profile
            </button>
            <button class="btn btn-outline-secondary" onclick="refreshProfile()">
                <i class="fas fa-sync-alt me-2"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Profile Header -->
    <div class="profile-header text-center mb-5">
        <div class="user-avatar mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2rem; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);">
            <?php echo $patientInitials; ?>
        </div>
        <h1 class="profile-name mb-2"><?php echo htmlspecialchars($patientName); ?></h1>
        <p class="profile-email text-muted">
            <i class="fas fa-envelope me-2"></i><?php echo htmlspecialchars($_SESSION['patient_email'] ?? 'No email'); ?>
        </p>
        <div class="profile-stats d-flex justify-content-center gap-5 mt-4">
            <div class="profile-stat text-center">
                <div class="profile-stat-value text-primary"><?php echo $patientStats['upcoming_appointments'] ?? 0; ?></div>
                <div class="profile-stat-label text-muted small">Upcoming Appointments</div>
            </div>
            <div class="profile-stat text-center">
                <div class="profile-stat-value text-success"><?php echo $patientStats['completed_appointments'] ?? 0; ?></div>
                <div class="profile-stat-label text-muted small">Completed Visits</div>
            </div>
            <div class="profile-stat text-center">
                <div class="profile-stat-value text-info"><?php echo count($doctors); ?></div>
                <div class="profile-stat-label text-muted small">Available Doctors</div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="row">
        <!-- Personal Information -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center">
                    <i class="fas fa-user-circle me-2 text-primary"></i>
                    <span>Personal Information</span>
                    <button class="btn btn-sm btn-outline-primary ms-auto" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="fas fa-edit me-1"></i> Edit
                    </button>
                </div>
                <div class="card-body">
                    <?php if (!empty($patientProfile)): ?>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-user me-2 text-muted"></i>Full Name
                            </div>
                            <div class="info-value"><?php echo htmlspecialchars($patientProfile['full_name'] . ' ' . ($patientProfile['last_name'] ?? '')); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-envelope me-2 text-muted"></i>Email
                            </div>
                            <div class="info-value"><?php echo htmlspecialchars($patientProfile['email'] ?? 'Not provided'); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-phone me-2 text-muted"></i>Phone
                            </div>
                            <div class="info-value"><?php echo !empty($patientProfile['phone']) ? htmlspecialchars($patientProfile['phone']) : '<span class="text-muted">Not provided</span>'; ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-birthday-cake me-2 text-muted"></i>Date of Birth
                            </div>
                            <div class="info-value"><?php echo !empty($patientProfile['date_of_birth']) ? formatDate($patientProfile['date_of_birth']) : '<span class="text-muted">Not provided</span>'; ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-venus-mars me-2 text-muted"></i>Gender
                            </div>
                            <div class="info-value"><?php echo !empty($patientProfile['gender']) ? htmlspecialchars($patientProfile['gender']) : '<span class="text-muted">Not specified</span>'; ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-map-marker-alt me-2 text-muted"></i>Address
                            </div>
                            <div class="info-value"><?php echo !empty($patientProfile['address']) ? htmlspecialchars($patientProfile['address']) : '<span class="text-muted">Not provided</span>'; ?></div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                        <h5>Profile Not Found</h5>
                        <p class="text-muted">Unable to load profile information.</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="fas fa-plus me-2"></i> Create Profile
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Medical Information -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center">
                    <i class="fas fa-heartbeat me-2 text-danger"></i>
                    <span>Medical Information</span>
                    <button class="btn btn-sm btn-outline-danger ms-auto" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="fas fa-edit me-1"></i> Update
                    </button>
                </div>
                <div class="card-body">
                    <?php if (!empty($patientProfile)): ?>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-user-shield me-2 text-muted"></i>Emergency Contact
                            </div>
                            <div class="info-value"><?php echo !empty($patientProfile['emergency_contact_name']) ? htmlspecialchars($patientProfile['emergency_contact_name']) : '<span class="text-muted">Not set</span>'; ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-phone-alt me-2 text-muted"></i>Emergency Phone
                            </div>
                            <div class="info-value"><?php echo !empty($patientProfile['emergency_contact_phone']) ? htmlspecialchars($patientProfile['emergency_contact_phone']) : '<span class="text-muted">Not set</span>'; ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-allergies me-2 text-muted"></i>Allergies
                            </div>
                            <div class="info-value">
                                <?php if (!empty($patientProfile['allergies'])): ?>
                                    <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($patientProfile['allergies']); ?></span>
                                <?php else: ?>
                                    <span class="text-success"><i class="fas fa-check me-1"></i>No known allergies</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-file-medical me-2 text-muted"></i>Medical History
                            </div>
                            <div class="info-value">
                                <?php if (!empty($patientProfile['medical_history'])): ?>
                                    <div class="medical-history"><?php echo nl2br(htmlspecialchars($patientProfile['medical_history'])); ?></div>
                                <?php else: ?>
                                    <span class="text-muted">No medical history recorded</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-calendar-plus me-2 text-muted"></i>Member Since
                            </div>
                            <div class="info-value"><?php echo formatDate($patientProfile['created_at'] ?? ''); ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">
                                <i class="fas fa-calendar-check me-2 text-muted"></i>Last Updated
                            </div>
                            <div class="info-value"><?php echo !empty($patientProfile['updated_at']) ? formatDate($patientProfile['updated_at']) : 'Never'; ?></div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-heartbeat fa-3x text-muted mb-3"></i>
                        <h5>Medical Info Not Available</h5>
                        <p class="text-muted">Please complete your profile to add medical information.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-bolt me-2 text-warning"></i>Quick Actions
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <button class="btn btn-outline-primary w-100 h-100 py-3" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                                Update Profile
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-success w-100 h-100 py-3" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
                                <i class="fas fa-calendar-plus fa-2x mb-2"></i><br>
                                Book Appointment
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-info w-100 h-100 py-3" data-section="appointments">
                                <i class="fas fa-history fa-2x mb-2"></i><br>
                                View History
                            </button>
                        </div>
                        <div class="col-md-3">
                            <button class="btn btn-outline-warning w-100 h-100 py-3" onclick="refreshProfile()">
                                <i class="fas fa-sync-alt fa-2x mb-2"></i><br>
                                Refresh Data
                            </button>
                        </div>
                    </div>
                </div>
            </div>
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
                <div class="modal-body">
                    <form method="POST" id="editProfileForm">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="form-section">
                            <div class="form-section-title">Personal Information</div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="full_name" 
                                           value="<?php echo $patientProfile['full_name'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" 
                                           value="<?php echo $patientProfile['last_name'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?php echo $patientProfile['email'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" class="form-control" name="phone" 
                                           value="<?php echo $patientProfile['phone'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control" name="date_of_birth" 
                                           value="<?php echo $patientProfile['date_of_birth'] ?? ''; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender</label>
                                    <select class="form-select" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="Male" <?php echo ($patientProfile['gender'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo ($patientProfile['gender'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                                        <option value="Other" <?php echo ($patientProfile['gender'] ?? '') == 'Other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2"><?php echo $patientProfile['address'] ?? ''; ?></textarea>
                            </div>
                        </div>
                        
                        <div class="form-section">
                            <div class="form-section-title">Emergency & Medical Information</div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Emergency Contact Name</label>
                                    <input type="text" class="form-control" name="emergency_contact_name" 
                                           value="<?php echo $patientProfile['emergency_contact_name'] ?? ''; ?>">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Emergency Contact Phone</label>
                                    <input type="tel" class="form-control" name="emergency_contact_phone" 
                                           value="<?php echo $patientProfile['emergency_contact_phone'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Allergies</label>
                                <input type="text" class="form-control" name="allergies" 
                                       value="<?php echo $patientProfile['allergies'] ?? ''; ?>" 
                                       placeholder="List any allergies (separate with commas)">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Medical History</label>
                                <textarea class="form-control" name="medical_history" rows="3" 
                                          placeholder="Describe any relevant medical history"><?php echo $patientProfile['medical_history'] ?? ''; ?></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="editProfileForm" name="update_profile" class="btn btn-primary">Update Profile</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Book Appointment Modal -->
    <div class="modal fade" id="bookAppointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Book New Appointment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="appointmentForm" method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="doctorSelect" class="form-label">Choose Doctor <span class="text-danger">*</span></label>
                                <select class="form-select" id="doctorSelect" name="doctor_id" required>
                                    <option value="">Select a doctor</option>
                                    <?php if (count($doctors) > 0): ?>
                                        <?php foreach ($doctors as $doctor): ?>
                                            <option value="<?php echo htmlspecialchars($doctor['id']); ?>">
                                                Dr. <?php echo htmlspecialchars($doctor['doctor_name']); ?> 
                                                (<?php echo htmlspecialchars($doctor['specialty'] ?? 'General'); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="">No doctors available</option>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="appointmentDate" class="form-label">Appointment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="appointmentDate" name="appointment_date" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Available Time Slots <span class="text-danger">*</span></label>
                            <div class="availability-slots">
                                <?php 
                                $times = ['09:00','09:30','10:00','10:30','11:00','11:30','14:00','14:30','15:00','15:30','16:00','16:30'];
                                foreach ($times as $time): 
                                    $displayTime = date('g:i A', strtotime($time));
                                ?>
                                    <div class="time-slot" data-time="<?php echo $time; ?>">
                                        <?php echo $displayTime; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="hidden" id="selectedTimeSlot" name="appointment_time" required>
                            <div class="invalid-feedback" id="timeSlotError" style="display: none;">Please select a time slot</div>
                        </div>

                        <div class="mb-3">
                            <label for="appointmentReason" class="form-label">Reason for Visit</label>
                            <textarea class="form-control" id="appointmentReason" name="reason" rows="3" placeholder="Describe your symptoms or reason for the appointment"></textarea>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" name="book_appointment" class="btn btn-primary">Book Appointment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>


    </script>
<script src="../js/patient.js"></script>

</body>
</html>