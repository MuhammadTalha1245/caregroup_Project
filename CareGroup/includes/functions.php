<?php
// Function to handle table creation (empty since tables already exist)



function debugPatients($pdo) {
    try {
        // Check if patients table exists and has data
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM patients");
        $count = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($count['count'] == 0) {
            // Create sample patients
            $samplePatients = [
                ['John', 'Smith', 'john.smith@example.com', '+1234567890', '1985-03-15', 'male', 1],
                ['Maria', 'Garcia', 'maria.garcia@example.com', '+1234567891', '1990-07-22', 'female', 2],
                ['Robert', 'Johnson', 'robert.johnson@example.com', '+1234567892', '1978-11-30', 'male', 3]
            ];
            
            $stmt = $pdo->prepare("INSERT INTO patients (full_name, last_name, email, phone, date_of_birth, gender, city_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            foreach ($samplePatients as $patient) {
                $stmt->execute($patient);
            }
            
            return "Created " . count($samplePatients) . " sample patients";
        }
        
        return "Patients table has " . $count['count'] . " records";
    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}



function createMissingTables($pdo) {
    return true;
}

// Create uploads directory if it doesn't exist
function createUploadsDirectory() {
    $uploadsDir = $_SERVER['DOCUMENT_ROOT'] . '/CareGroup/uploads/doctors/';
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }
}

// Get total doctors count
function getTotalDoctors($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM doctors WHERE status = 'active'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

// Get total patients count
function getTotalPatients($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM patients WHERE status = 'active'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

// Get total cities count
function getTotalCities($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM cities");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

// Get total users count
function getTotalUsers($pdo) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE status = 'active'");
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}

// Get recent appointments (with error handling)
function getRecentAppointments($pdo, $limit = 5) {
    try {
        $stmt = $pdo->prepare("SHOW TABLES LIKE 'appointments'");
        $stmt->execute();
        $tableExists = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$tableExists) {
            return [];
        }
        
        $safeLimit = (int)$limit;
        $stmt = $pdo->prepare("
            SELECT a.*, 
                   p.first_name as patient_first, p.last_name as patient_last,
                   d.first_name as doctor_first, d.last_name as doctor_last
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN doctors d ON a.doctor_id = d.id
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
            LIMIT $safeLimit
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching appointments: " . $e->getMessage());
        return [];
    }
}

// Get all cities
function getCities($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM cities ORDER BY city_name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching cities: " . $e->getMessage());
        return [];
    }
}

// Get all doctors with city and specialization info
function getDoctors($pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT d.*, 
                   c.city_name as city_name,
                   s.name as specialization_name
            FROM doctors d 
            LEFT JOIN cities c ON d.city_id = c.id 
            LEFT JOIN specializations s ON d.specialization_id = s.id 
            ORDER BY d.first_name, d.last_name
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching doctors: " . $e->getMessage());
        return [];
    }
}

// Get all patients - ADDED THIS MISSING FUNCTION
function getPatients($pdo) {
    try {
        // Simple query without JOIN first
        $stmt = $pdo->query("SELECT * FROM patients ORDER BY created_at DESC");
        $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        error_log("Simple patients query result: " . print_r($patients, true));
        
        // If we have patients, try to get city names separately
        if (!empty($patients)) {
            foreach ($patients as &$patient) {
                if (!empty($patient['city_id'])) {
                    $cityStmt = $pdo->prepare("SELECT city_name FROM cities WHERE id = ?");
                    $cityStmt->execute([$patient['city_id']]);
                    $city = $cityStmt->fetch(PDO::FETCH_ASSOC);
                    $patient['city_name'] = $city['city_name'] ?? 'N/A';
                } else {
                    $patient['city_name'] = 'N/A';
                }
            }
        }
        
        return $patients;
        
    } catch (PDOException $e) {
        error_log("Error fetching patients: " . $e->getMessage());
        return [];
    }
}
function getPatientById($pdo, $patientId) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                p.*,
                c.city_name 
            FROM patients p 
            LEFT JOIN cities c ON p.city_id = c.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$patientId]);
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($patient) {
            return ['success' => true, 'data' => $patient];
        } else {
            return ['success' => false, 'message' => 'Patient not found'];
        }
    } catch (PDOException $e) {
        error_log("Error fetching patient by ID: " . $e->getMessage());
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// Get all users
function getUsers($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users ORDER BY username");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching users: " . $e->getMessage());
        return [];
    }
}

// Get specializations
function getSpecializations($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM specializations WHERE status = 'active' ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Add a new doctor
function addDoctor($pdo, $data) {
    $stmt = $pdo->prepare("
        INSERT INTO doctors (first_name, last_name, username, email, passwords, phone, specialization_id, city_id, address, experience_years, bio, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $data['first_name'],
        $data['last_name'],
        $data['username'],
        $data['email'],
        password_hash($data['passwords'], PASSWORD_DEFAULT),
        $data['phone'],
        $data['specialization_id'],
        $data['city_id'],
        $data['address'],
        $data['experience_years'],
        $data['bio'],
        $data['status']
    ]);
}

// Update doctor
function updateDoctor($pdo, $data) {
    $sql = "UPDATE doctors SET first_name=?, last_name=?, username=?, email=?, phone=?, specialization_id=?, city_id=?, address=?, experience_years=?, bio=?, status=?";
    $params = [
        $data['first_name'],
        $data['last_name'],
        $data['username'],
        $data['email'],
        $data['phone'],
        $data['specialization_id'],
        $data['city_id'],
        $data['address'],
        $data['experience_years'],
        $data['bio'],
        $data['status']
    ];
    
    if (!empty($data['passwords'])) {
        $sql .= ", passwords=?";
        $params[] = password_hash($data['passwords'], PASSWORD_DEFAULT);
    }
    
    $sql .= " WHERE id=?";
    $params[] = $data['id'];
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($params);
}

// Delete doctor
function deleteDoctor($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id = ?");
    return $stmt->execute([$id]);
}

// Add a new user
function addUser($pdo, $data) {
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password, full_name, role, status) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([
        $data['username'],
        $data['email'],
        password_hash($data['password'], PASSWORD_DEFAULT),
        $data['full_name'],
        $data['role'],
        $data['status']
    ]);
}

// Update user
function updateUser($pdo, $data) {
    $sql = "UPDATE users SET username=?, email=?, full_name=?, role=?, status=?";
    $params = [
        $data['username'],
        $data['email'],
        $data['full_name'],
        $data['role'],
        $data['status']
    ];
    
    if (!empty($data['password'])) {
        $sql .= ", password=?";
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
    }
    
    $sql .= " WHERE id=?";
    $params[] = $data['id'];
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute($params);
}
function updatePatient($pdo, $patientData) {
    try {
        error_log("Updating patient with data: " . print_r($patientData, true));
        
        // Combine first_name and last_name for the full_name column
        $fullName = trim(($patientData['first_name'] ?? '') . ' ' . ($patientData['last_name'] ?? ''));
        
        $sql = "UPDATE patients SET 
                full_name = ?,
                last_name = ?,
                email = ?,
                phone = ?,
                address = ?,
                city_id = ?,
                date_of_birth = ?,
                gender = ?,
                emergency_contact_name = ?,
                emergency_contact_phone = ?,
                medical_history = ?,
                allergies = ?,
                status = ?,
                updated_at = NOW()
                WHERE id = ?";
        
        $stmt = $pdo->prepare($sql);
        
        $params = [
            $fullName, // Combined full_name
            $patientData['last_name'] ?? '', // Separate last_name
            $patientData['email'] ?? '',
            $patientData['phone'] ?? null,
            $patientData['address'] ?? null,
            $patientData['city_id'] ?? null,
            $patientData['date_of_birth'] ?? null,
            $patientData['gender'] ?? null,
            $patientData['emergency_contact_name'] ?? null,
            $patientData['emergency_contact_phone'] ?? null,
            $patientData['medical_history'] ?? null,
            $patientData['allergies'] ?? null,
            $patientData['status'] ?? 'active',
            $patientData['patient_id']
        ];
        
        error_log("Executing update with params: " . print_r($params, true));
        
        $result = $stmt->execute($params);
        
        if ($result) {
            error_log("Patient updated successfully");
            return true;
        } else {
            $errorInfo = $stmt->errorInfo();
            error_log("Patient update failed: " . print_r($errorInfo, true));
            throw new Exception("Database error: " . $errorInfo[2]);
        }
        
    } catch (PDOException $e) {
        error_log("Error updating patient: " . $e->getMessage());
        throw new Exception("Database error: " . $e->getMessage());
    }
}
// Delete user
function deleteUser($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    return $stmt->execute([$id]);
}

// Delete patient
function deletePatient($pdo, $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
        return $stmt->execute([$id]);
    } catch (PDOException $e) {
        error_log("Error deleting patient: " . $e->getMessage());
        return false;
    }
}
?>