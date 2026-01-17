<?php
class DoctorManager {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // Get today's appointments with patient details
    public function getTodayAppointments($doctorId) {
        try {
            $today = date('Y-m-d');
            $stmt = $this->pdo->prepare("
                SELECT 
                    a.id,
                    a.patient_id,
                    a.doctor_id,
                    a.appointment_date,
                    a.appointment_time,
                    a.reason,
                    a.status,
                    a.notes,
                    a.created_at,
                    p.full_name as patient_name,
                    p.email as patient_email,
                    p.phone as patient_phone,
                    p.date_of_birth,
                    p.gender,
                    p.address,
                    p.emergency_contact_name,
                    p.emergency_contact_phone
                FROM appointments a 
                JOIN patients p ON a.patient_id = p.id 
                WHERE a.doctor_id = ? AND DATE(a.appointment_date) = ? 
                ORDER BY a.appointment_time ASC
            ");
            $stmt->execute([$doctorId, $today]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting today's appointments: " . $e->getMessage());
            return [];
        }
    }
    
    // Get all appointments with patient details
    public function getAllAppointments($doctorId, $status = null, $date = null, $limit = null) {
        try {
            $query = "
                SELECT 
                    a.id,
                    a.patient_id,
                    a.doctor_id,
                    a.appointment_date,
                    a.appointment_time,
                    a.reason,
                    a.status,
                    a.notes,
                    a.created_at,
                    p.full_name as patient_name,
                    p.email as patient_email,
                    p.phone as patient_phone,
                    p.date_of_birth,
                    p.gender,
                    p.address
                FROM appointments a 
                JOIN patients p ON a.patient_id = p.id 
                WHERE a.doctor_id = ?
            ";
            
            $params = [$doctorId];
            
            if ($status) {
                $query .= " AND a.status = ?";
                $params[] = $status;
            }
            
            if ($date) {
                $query .= " AND DATE(a.appointment_date) = ?";
                $params[] = $date;
            }
            
            $query .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC";
            
            if ($limit) {
                $query .= " LIMIT ?";
                $params[] = $limit;
            }
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting all appointments: " . $e->getMessage());
            return [];
        }
    }
    
    // Get all patients who have appointments with this doctor
    public function getDoctorPatients($doctorId, $limit = null) {
        try {
            $query = "
                SELECT DISTINCT 
                    p.id,
                    p.full_name,
                    p.last_name,
                    p.email,
                    p.phone,
                    p.address,
                    p.date_of_birth,
                    p.gender,
                    p.emergency_contact_name,
                    p.emergency_contact_phone,
                    p.medical_history,
                    p.allergies,
                    p.status,
                    p.created_at,
                    COUNT(a.id) as total_appointments,
                    MAX(a.appointment_date) as last_visit,
                    MIN(a.appointment_date) as first_visit
                FROM patients p 
                JOIN appointments a ON p.id = a.patient_id 
                WHERE a.doctor_id = ? 
                GROUP BY p.id
                ORDER BY p.full_name ASC
            ";
            
            $params = [$doctorId];
            
            if ($limit) {
                $query .= " LIMIT ?";
                $params[] = $limit;
            }
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting doctor patients: " . $e->getMessage());
            return [];
        }
    }
    
    // Get patient details with appointment history
    public function getPatientDetails($patientId, $doctorId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    p.*,
                    COUNT(a.id) as total_appointments,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed_appointments,
                    SUM(CASE WHEN a.status = 'scheduled' THEN 1 ELSE 0 END) as scheduled_appointments,
                    SUM(CASE WHEN a.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_appointments,
                    MAX(a.appointment_date) as last_visit,
                    MIN(a.appointment_date) as first_visit
                FROM patients p 
                LEFT JOIN appointments a ON p.id = a.patient_id AND a.doctor_id = ?
                WHERE p.id = ?
                GROUP BY p.id
            ");
            $stmt->execute([$doctorId, $patientId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            error_log("Error getting patient details: " . $e->getMessage());
            return null;
        }
    }
    
    // Get patient appointment history
    public function getPatientAppointments($patientId, $doctorId, $limit = null) {
        try {
            $query = "
                SELECT 
                    a.*,
                    d.first_name as doctor_first_name,
                    d.last_name as doctor_last_name,
                    s.name as specialty
                FROM appointments a 
                JOIN doctors d ON a.doctor_id = d.id 
                LEFT JOIN specializations s ON d.specialization_id = s.id
                WHERE a.patient_id = ? AND a.doctor_id = ?
                ORDER BY a.appointment_date DESC, a.appointment_time DESC
            ";
            
            $params = [$patientId, $doctorId];
            
            if ($limit) {
                $query .= " LIMIT ?";
                $params[] = $limit;
            }
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting patient appointments: " . $e->getMessage());
            return [];
        }
    }
    
    // Search patients by name, email, or phone
    public function searchPatients($doctorId, $searchTerm, $limit = null) {
        try {
            $query = "
                SELECT DISTINCT 
                    p.*,
                    COUNT(a.id) as total_appointments,
                    MAX(a.appointment_date) as last_visit
                FROM patients p 
                JOIN appointments a ON p.id = a.patient_id 
                WHERE a.doctor_id = ? AND 
                (p.full_name LIKE ? OR p.email LIKE ? OR p.phone LIKE ?)
                GROUP BY p.id
                ORDER BY p.full_name ASC
            ";
            
            $params = [$doctorId, "%$searchTerm%", "%$searchTerm%", "%$searchTerm%"];
            
            if ($limit) {
                $query .= " LIMIT ?";
                $params[] = $limit;
            }
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error searching patients: " . $e->getMessage());
            return [];
        }
    }
    
    // Get appointment statistics
    public function getAppointmentStats($doctorId) {
        try {
            $today = date('Y-m-d');
            $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
            
            // Today's appointments count
            $todayStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count FROM appointments 
                WHERE doctor_id = ? AND DATE(appointment_date) = ?
            ");
            $todayStmt->execute([$doctorId, $today]);
            $todayCount = $todayStmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            // Total patients count
            $patientsStmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT patient_id) as count FROM appointments 
                WHERE doctor_id = ?
            ");
            $patientsStmt->execute([$doctorId]);
            $totalPatients = $patientsStmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            // Pending appointments count
            $pendingStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count FROM appointments 
                WHERE doctor_id = ? AND status = 'scheduled' AND appointment_date >= ?
            ");
            $pendingStmt->execute([$doctorId, $today]);
            $pendingAppointments = $pendingStmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            // Completed appointments count (last 30 days)
            $completedStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count FROM appointments 
                WHERE doctor_id = ? AND status = 'completed' 
                AND appointment_date >= ?
            ");
            $completedStmt->execute([$doctorId, $thirtyDaysAgo]);
            $completedAppointments = $completedStmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            // Upcoming appointments (next 7 days)
            $nextWeek = date('Y-m-d', strtotime('+7 days'));
            $upcomingStmt = $this->pdo->prepare("
                SELECT COUNT(*) as count FROM appointments 
                WHERE doctor_id = ? AND status = 'scheduled' 
                AND appointment_date BETWEEN ? AND ?
            ");
            $upcomingStmt->execute([$doctorId, $today, $nextWeek]);
            $upcomingAppointments = $upcomingStmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            return [
                'today_count' => $todayCount,
                'total_patients' => $totalPatients,
                'pending_appointments' => $pendingAppointments,
                'completed_appointments' => $completedAppointments,
                'upcoming_appointments' => $upcomingAppointments
            ];
        } catch (PDOException $e) {
            error_log("Error getting appointment stats: " . $e->getMessage());
            return $this->getDefaultStats();
        }
    }
    
    // Update appointment status
    public function updateAppointmentStatus($appointmentId, $doctorId, $status, $notes = null) {
        try {
            if ($notes) {
                $stmt = $this->pdo->prepare("
                    UPDATE appointments SET status = ?, notes = CONCAT(IFNULL(notes, ''), ?), updated_at = NOW()
                    WHERE id = ? AND doctor_id = ?
                ");
                $notes_text = "\nStatus updated: " . date('Y-m-d H:i:s') . " - " . $notes;
                $stmt->execute([$status, $notes_text, $appointmentId, $doctorId]);
            } else {
                $stmt = $this->pdo->prepare("
                    UPDATE appointments SET status = ?, updated_at = NOW()
                    WHERE id = ? AND doctor_id = ?
                ");
                $stmt->execute([$status, $appointmentId, $doctorId]);
            }
            
            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Appointment status updated successfully'];
            } else {
                return ['success' => false, 'error' => 'Appointment not found or no changes made'];
            }
        } catch (PDOException $e) {
            error_log("Update appointment status error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Update failed. Please try again.'];
        }
    }
    
    // Cancel appointment
    public function cancelAppointment($appointmentId, $doctorId, $reason = '') {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE appointments SET status = 'cancelled', 
                notes = CONCAT(IFNULL(notes, ''), ?), 
                updated_at = NOW()
                WHERE id = ? AND doctor_id = ?
            ");
            $reason_text = "\nCancelled on " . date('Y-m-d H:i:s') . " - Reason: " . ($reason ?: 'Not specified');
            $stmt->execute([$reason_text, $appointmentId, $doctorId]);
            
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
    
    // Reschedule appointment
    public function rescheduleAppointment($appointmentId, $doctorId, $newDate, $newTime, $reason = '') {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE appointments SET 
                appointment_date = ?, 
                appointment_time = ?, 
                notes = CONCAT(IFNULL(notes, ''), ?), 
                updated_at = NOW()
                WHERE id = ? AND doctor_id = ? AND status = 'scheduled'
            ");
            $reason_text = "\nRescheduled on " . date('Y-m-d H:i:s') . " to $newDate $newTime" . ($reason ? " - Reason: $reason" : '');
            $stmt->execute([$newDate, $newTime, $reason_text, $appointmentId, $doctorId]);
            
            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Appointment rescheduled successfully'];
            } else {
                return ['success' => false, 'error' => 'Appointment not found or cannot be rescheduled'];
            }
        } catch (PDOException $e) {
            error_log("Reschedule appointment error: " . $e->getMessage());
            return ['success' => false, 'error' => 'Reschedule failed. Please try again.'];
        }
    }
    
    // Get doctor's weekly schedule
    public function getDoctorSchedule($doctorId, $startDate, $endDate) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    appointment_date,
                    appointment_time,
                    status,
                    patient_name,
                    reason
                FROM appointments a
                JOIN patients p ON a.patient_id = p.id
                WHERE doctor_id = ? 
                AND appointment_date BETWEEN ? AND ?
                ORDER BY appointment_date, appointment_time
            ");
            $stmt->execute([$doctorId, $startDate, $endDate]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting doctor schedule: " . $e->getMessage());
            return [];
        }
    }
    
    // Get recent activities
    public function getRecentActivities($doctorId, $limit = 10) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    'appointment' as type,
                    a.status,
                    a.appointment_date,
                    a.appointment_time,
                    p.full_name as patient_name,
                    a.reason,
                    a.updated_at
                FROM appointments a
                JOIN patients p ON a.patient_id = p.id
                WHERE a.doctor_id = ?
                UNION ALL
                SELECT 
                    'patient' as type,
                    'registered' as status,
                    p.created_at as appointment_date,
                    NULL as appointment_time,
                    p.full_name as patient_name,
                    'New patient registration' as reason,
                    p.created_at as updated_at
                FROM patients p
                JOIN appointments a ON p.id = a.patient_id
                WHERE a.doctor_id = ?
                ORDER BY updated_at DESC
                LIMIT ?
            ");
            $stmt->execute([$doctorId, $doctorId, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting recent activities: " . $e->getMessage());
            return [];
        }
    }
    
    // Check appointment availability
    public function checkAppointmentAvailability($doctorId, $date, $time) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) as count 
                FROM appointments 
                WHERE doctor_id = ? 
                AND appointment_date = ? 
                AND appointment_time = ? 
                AND status IN ('scheduled', 'confirmed')
            ");
            $stmt->execute([$doctorId, $date, $time]);
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;
            
            return $count === 0;
        } catch (PDOException $e) {
            error_log("Error checking appointment availability: " . $e->getMessage());
            return false;
        }
    }
    
    // Get appointment trends (monthly)
    public function getAppointmentTrends($doctorId, $months = 6) {
        try {
            $startDate = date('Y-m-01', strtotime("-$months months"));
            $stmt = $this->pdo->prepare("
                SELECT 
                    DATE_FORMAT(appointment_date, '%Y-%m') as month,
                    COUNT(*) as total_appointments,
                    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                    SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled
                FROM appointments 
                WHERE doctor_id = ? 
                AND appointment_date >= ?
                GROUP BY DATE_FORMAT(appointment_date, '%Y-%m')
                ORDER BY month ASC
            ");
            $stmt->execute([$doctorId, $startDate]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting appointment trends: " . $e->getMessage());
            return [];
        }
    }
    
    // Default stats when database is unavailable
    private function getDefaultStats() {
        return [
            'today_count' => 0,
            'total_patients' => 0,
            'pending_appointments' => 0,
            'completed_appointments' => 0,
            'upcoming_appointments' => 0
        ];
    }
}
?>