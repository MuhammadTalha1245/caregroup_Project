
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome (optional, for icons) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<!-- Bootstrap 5 JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom CSS -->
<link rel="stylesheet" href="../../styles/admin.css">

</head>
<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar" id="sidebar">
    <h4><i class="fa-solid fa-user-shield me-2"></i>Admin Panel</h4>
    <a href="admin.php" class="active"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
    <a href="cities.php"><i class="fa-solid fa-city me-2"></i> Manage Cities</a>
    <a href="doctor.php"><i class="fa-solid fa-user-doctor me-2"></i> Manage Doctors</a>
    <a href="patients.php"><i class="fa-solid fa-bed me-2"></i> Manage Patients</a>
    <a href="users.php"><i class="fa-solid fa-users me-2"></i> Manage Users</a>
    <a href="website.php"><i class="fa-solid fa-globe me-2"></i> Website Content</a>
    <a href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
</div>

<!-- ===== OVERLAY (for mobile) ===== -->
<div class="overlay" id="overlay"></div>

<!-- ===== HEADER ===== -->
<div class="header">
    <div class="d-flex align-items-center gap-3">
        <!-- Sidebar Toggle Button -->
        <button class="btn btn-outline-primary d-lg-none" id="toggleSidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h4>Admin Panel</h4>
    </div>
    <div class="header-right">
        ...
    </div>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div class="main-content">
    ...
</div>
