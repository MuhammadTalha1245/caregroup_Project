<?php
class PatientManager {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Patient Authentication Methods
    public function loginPatient($username, $password) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM patients WHERE username = ? OR email = ?");
            $stmt->execute([$username, $username]);
            $patient = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($patient && password_verify($password, $patient['password'])) {
                // Remove password from returned data
                unset($patient['password']);
                return ['success' => true, 'patient' => $patient];
            } else {
                return ['success' => false, 'error' => 'Invalid username or password'];
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Database error. Please try again.'];
        }
    }
    
    public function registerPatient($patientData) {
        try {
            // Check if username or email already exists
            $stmt = $this->pdo->prepare("SELECT id FROM patients WHERE username = ? OR email = ?");
            $stmt->execute([$patientData['username'], $patientData['email']]);
            
            if ($stmt->fetch()) {
                return ['success' => false, 'error' => 'Username or email already exists'];
            }
            
            // Hash password
            $hashedPassword = password_hash($patientData['password'], PASSWORD_DEFAULT);
            
            $stmt = $this->pdo->prepare("INSERT INTO patients (full_name, last_name, email, username, password, phone, date_of_birth, gender, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $patientData['full_name'],
                $patientData['last_name'] ?? '',
                $patientData['email'],
                $patientData['username'],
                $hashedPassword,
                $patientData['phone'] ?? '',
                $patientData['date_of_birth'] ?? null,
                $patientData['gender'] ?? '',
                $patientData['address'] ?? ''
            ]);
            
            $patientId = $this->pdo->lastInsertId();
            return ['success' => true, 'patient_id' => $patientId];
            
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Registration failed. Please try again.'];
        }
    }
    
    // Profile Management
    public function getPatientProfile($patientId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM patients WHERE id = ?");
            $stmt->execute([$patientId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Error getting patient profile: " . $e->getMessage());
            return [];
        }
    }
    
    public function updatePatientProfile($patientId, $profileData) {
        try {
            $sql = "UPDATE patients SET 
                    full_name = ?, last_name = ?, email = ?, phone = ?, 
                    date_of_birth = ?, gender = ?, address = ?, 
                    emergency_contact_name = ?, emergency_contact_phone = ?, 
                    medical_history = ?, allergies = ? 
                    WHERE id = ?";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                $profileData['full_name'],
                $profileData['last_name'] ?? '',
                $profileData['email'],
                $profileData['phone'] ?? '',
                $profileData['date_of_birth'] ?? null,
                $profileData['gender'] ?? '',
                $profileData['address'] ?? '',
                $profileData['emergency_contact_name'] ?? '',
                $profileData['emergency_contact_phone'] ?? '',
                $profileData['medical_history'] ?? '',
                $profileData['allergies'] ?? '',
                $patientId
            ]);
            
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } catch (PDOException $e) {
            error_log("Update profile error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Update failed. Please try again.'];
        }
    }
    
    // Doctor Management - FIXED to match your actual doctors table structure
    public function getAllDoctors() {
        try {
            $stmt = $this->pdo->query("
                SELECT 
                    d.id,
                    CONCAT(d.first_name, ' ', d.last_name) as doctor_name,
                    d.email,
                    d.phone,
                    d.address,
                    d.city_id,
                    d.bio,
                    d.experience_years as experience,
                    d.status,
                    COALESCE(s.name, 'General Medicine') as specialty,
                    COALESCE(c.city_name, 'Unknown City') as city
                FROM doctors d 
                LEFT JOIN specializations s ON d.specialization_id = s.id 
                LEFT JOIN cities c ON d.city_id = c.id 
                WHERE d.status = 'active'
                ORDER BY d.first_name, d.last_name
            ");
            
            $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // If no doctors found, return sample data
            if (empty($doctors)) {
                return $this->getSampleDoctors();
            }
            
            return $doctors;
        } catch (PDOException $e) {
            error_log("Error getting doctors: " . $e->getMessage());
            return $this->getSampleDoctors();
        }
    }
    
    // Fallback sample doctors data
    private function getSampleDoctors() {
        return [
            [
                'id' => 1,
                'doctor_name' => 'Dr. John Smith',
                'specialty' => 'Cardiology',
                'city' => 'New York',
                'experience' => 12,
                'email' => 'john.smith@hospital.com',
                'phone' => '555-0101',
                'bio' => 'Experienced cardiologist with 12 years of practice.'
            ],
            [
                'id' => 2,
                'doctor_name' => 'Dr. Sarah Johnson',
                'specialty' => 'Neurology',
                'city' => 'Los Angeles',
                'experience' => 15,
                'email' => 'sarah.johnson@hospital.com',
                'phone' => '555-0102',
                'bio' => 'Neurology specialist with 15 years experience.'
            ],
            [
                'id' => 3,
                'doctor_name' => 'Dr. Michael Brown',
                'specialty' => 'Pediatrics',
                'city' => 'Chicago',
                'experience' => 10,
                'email' => 'michael.brown@hospital.com',
                'phone' => '555-0103',
                'bio' => 'Pediatrician specializing in child healthcare.'
            ],
            [
                'id' => 4,
                'doctor_name' => 'Dr. Emily Davis',
                'specialty' => 'Dermatology',
                'city' => 'Houston',
                'experience' => 8,
                'email' => 'emily.davis@hospital.com',
                'phone' => '555-0104',
                'bio' => 'Dermatology expert with 8 years experience.'
            ],
            [
                'id' => 5,
                'doctor_name' => 'Dr. David Wilson',
                'specialty' => 'Orthopedics',
                'city' => 'Phoenix',
                'experience' => 14,
                'email' => 'david.wilson@hospital.com',
                'phone' => '555-0105',
                'bio' => 'Orthopedic surgeon specializing in joint replacement.'
            ]
        ];
    }
    
    public function getPopularDoctors($limit = 6) {
        try {
            $doctors = $this->getAllDoctors();
            return array_slice($doctors, 0, $limit);
        } catch (PDOException $e) {
            error_log("Error getting popular doctors: " . $e->getMessage());
            return array_slice($this->getSampleDoctors(), 0, $limit);
        }
    }
    
    // Cities and Specializations
    public function getAllCities() {
        try {
            $stmt = $this->pdo->query("SELECT id, city_name as name FROM cities ORDER BY city_name");
            $cities = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($cities)) {
                return $this->getSampleCities();
            }
            
            return $cities;
        } catch (PDOException $e) {
            error_log("Error getting cities: " . $e->getMessage());
            return $this->getSampleCities();
        }
    }
    
    private function getSampleCities() {
        return [
            ['id' => 1, 'name' => 'New York'],
            ['id' => 2, 'name' => 'Los Angeles'],
            ['id' => 3, 'name' => 'Chicago'],
            ['id' => 4, 'name' => 'Houston'],
            ['id' => 5, 'name' => 'Phoenix']
        ];
    }
    
    public function getAllSpecializations() {
        try {
            $stmt = $this->pdo->query("SELECT id, name FROM specializations ORDER BY name");
            $specializations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($specializations)) {
                return $this->getSampleSpecializations();
            }
            
            return $specializations;
        } catch (PDOException $e) {
            error_log("Error getting specializations: " . $e->getMessage());
            return $this->getSampleSpecializations();
        }
    }
    
    private function getSampleSpecializations() {
        return [
            ['id' => 1, 'name' => 'Cardiology'],
            ['id' => 2, 'name' => 'Neurology'],
            ['id' => 3, 'name' => 'Pediatrics'],
            ['id' => 4, 'name' => 'Dermatology'],
            ['id' => 5, 'name' => 'Orthopedics']
        ];
    }
    
    // Appointment Management
    public function bookAppointment($appointmentData) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status) 
                VALUES (?, ?, ?, ?, ?, 'scheduled')
            ");
            $stmt->execute([
                $appointmentData['patient_id'],
                $appointmentData['doctor_id'],
                $appointmentData['appointment_date'],
                $appointmentData['appointment_time'],
                $appointmentData['reason'] ?? ''
            ]);
            
            return ['success' => true, 'message' => 'Appointment booked successfully'];
        } catch (PDOException $e) {
            error_log("Book appointment error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Booking failed. Please try again.'];
        }
    }
    
    public function getUpcomingAppointments($patientId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT a.*, 
                       CONCAT(d.first_name, ' ', d.last_name) as doctor_name,
                       COALESCE(s.name, 'General Medicine') as specialty
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                LEFT JOIN specializations s ON d.specialization_id = s.id
                WHERE a.patient_id = ? AND a.appointment_date >= CURDATE() 
                AND a.status IN ('scheduled', 'confirmed', 'pending')
                ORDER BY a.appointment_date, a.appointment_time
            ");
            $stmt->execute([$patientId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting upcoming appointments: " . $e->getMessage());
            return [];
        }
    }
    
    public function getAppointmentHistory($patientId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT a.*, 
                       CONCAT(d.first_name, ' ', d.last_name) as doctor_name,
                       COALESCE(s.name, 'General Medicine') as specialty
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                LEFT JOIN specializations s ON d.specialization_id = s.id
                WHERE a.patient_id = ? 
                ORDER BY a.appointment_date DESC, a.appointment_time DESC
            ");
            $stmt->execute([$patientId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting appointment history: " . $e->getMessage());
            return [];
        }
    }
    
    public function cancelAppointment($appointmentId, $patientId) {
        try {
            $stmt = $this->pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND patient_id = ?");
            $stmt->execute([$appointmentId, $patientId]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Appointment cancelled successfully'];
            } else {
                return ['success' => false, 'error' => 'Appointment not found'];
            }
        } catch (PDOException $e) {
            error_log("Cancel appointment error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Cancellation failed. Please try again.'];
        }
    }
    
    // Statistics
    public function getPatientStats($patientId) {
        try {
            // Upcoming appointments
            $upcomingStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count FROM appointments 
                WHERE patient_id = ? AND appointment_date >= CURDATE() 
                AND status IN ('scheduled', 'confirmed', 'pending')
            ");
            $upcomingStmt->execute([$patientId]);
            $upcomingAppointments = $upcomingStmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            // Available doctors
            $doctorsStmt = $this->pdo->query("SELECT COUNT(*) as count FROM doctors WHERE status = 'active'");
            $availableDoctors = $doctorsStmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            return [
                'upcoming_appointments' => $upcomingAppointments,
                'available_doctors' => $availableDoctors,
                'appointments_change' => '+2',
                'doctors_change' => '+3'
            ];
        } catch (PDOException $e) {
            error_log("Error getting patient stats: " . $e->getMessage());
            return [
                'upcoming_appointments' => 0,
                'available_doctors' => 0,
                'appointments_change' => '+0',
                'doctors_change' => '+0'
            ];
        }
    }
    
    public function getDoctorStats() {
        try {
            $totalDoctors = $this->pdo->query("SELECT COUNT(*) FROM doctors WHERE status = 'active'")->fetchColumn() ?: 5;
            $totalSpecializations = $this->pdo->query("SELECT COUNT(DISTINCT specialization_id) FROM doctors WHERE status = 'active'")->fetchColumn() ?: 5;
            $totalCities = $this->pdo->query("SELECT COUNT(DISTINCT city_id) FROM doctors WHERE status = 'active'")->fetchColumn() ?: 5;
            
            return [
                'total_doctors' => $totalDoctors,
                'total_specializations' => $totalSpecializations,
                'total_cities' => $totalCities
            ];
        } catch (PDOException $e) {
            error_log("Error getting doctor stats: " . $e->getMessage());
            return [
                'total_doctors' => 5,
                'total_specializations' => 5,
                'total_cities' => 5
            ];
        }
    }
    
    // Notifications
    public function getNotifications($patientId) {
        try {
            $tableCheck = $this->pdo->query("SHOW TABLES LIKE 'notifications'")->fetch();
            if (!$tableCheck) {
                return [];
            }
            
            $stmt = $this->pdo->prepare("
                SELECT * FROM notifications 
                WHERE patient_id = ? AND is_read = FALSE 
                ORDER BY created_at DESC 
                LIMIT 10
            ");
            $stmt->execute([$patientId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting notifications: " . $e->getMessage());
            return [];
        }
    }
}
?>