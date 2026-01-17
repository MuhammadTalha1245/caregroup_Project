<?php
session_start();
include('../db/dbconnect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['uname'] ?? '');
    $pass = trim($_POST['pas'] ?? '');
    
    if (!empty($user) && !empty($pass)) {
        $sql = "SELECT * FROM doctors WHERE username = '$user' AND passwords = '$pass'";
        $result = $con->query($sql);
        
        if ($result->num_rows > 0) {
            $doctor = $result->fetch_assoc();
            
            $_SESSION['doctor_logged_in'] = true;
            $_SESSION['doctor_id'] = $doctor['id'];
            $_SESSION['doctor_name'] = $doctor['first_name'] . ' ' . ($doctor['last_name'] ?? 'Doctor');
            $_SESSION['doctor_specialty'] = $doctor['specialization'] ?? 'General Practitioner';
            
            header('Location: ../panel/doctor.php');
            exit;
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Please fill in all fields!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Sign In - CareGroup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }
        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .login-header {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .login-body {
            padding: 30px;
        }
        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #4361ee;
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            width: 100%;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.3);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h3><i class="fas fa-stethoscope"></i> Doctor Login</h3>
            <p class="mb-0">Access your medical dashboard</p>
        </div>
        <div class="login-body">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <input type="text" class="form-control" name="uname" placeholder="Username" required value="<?php echo $_POST['uname'] ?? ''; ?>">
                </div>
                <div class="mb-3">
                    <input type="password" class="form-control" name="pas" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-login">Sign In</button>
            </form>
            
            <div class="text-center mt-3">
                <a href="../index.php" class="text-decoration-none">← Back to Home</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>