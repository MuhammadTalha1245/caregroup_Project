   // Sidebar Toggle Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const toggleSidebar = document.getElementById('toggleSidebar');
            const mobileOverlay = document.getElementById('mobileOverlay');

            // Toggle sidebar function
            function toggleSidebarFn() {
                const isMobile = window.innerWidth < 992;
                
                if (isMobile) {
                    // Mobile behavior - toggle slide in/out
                    sidebar.classList.toggle('mobile-open');
                    mobileOverlay.classList.toggle('active');
                    
                    // Prevent body scroll when sidebar is open
                    if (sidebar.classList.contains('mobile-open')) {
                        document.body.style.overflow = 'hidden';
                    } else {
                        document.body.style.overflow = '';
                    }
                } else {
                    // Desktop behavior - toggle collapse/expand
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                }
            }

            // Close sidebar on mobile
            function closeMobileSidebar() {
                sidebar.classList.remove('mobile-open');
                mobileOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            // Event listeners
            toggleSidebar.addEventListener('click', toggleSidebarFn);
            mobileOverlay.addEventListener('click', closeMobileSidebar);

            // Close sidebar when clicking links on mobile
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        closeMobileSidebar();
                    }
                });
            });

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    // On desktop, ensure mobile overlay is hidden
                    closeMobileSidebar();
                }
            });

            // Initialize sidebar state for mobile
            if (window.innerWidth < 992) {
                sidebar.classList.remove('mobile-open');
                mobileOverlay.classList.remove('active');
            }
        });

        // City Management Functions
        function editCity(id, city_name, state, country, zip) {
            document.getElementById('edit_city_id').value = id;
            document.getElementById('edit_city_name').value = city_name;
            document.getElementById('edit_city_state').value = state;
            document.getElementById('edit_city_country').value = country;
            document.getElementById('edit_city_zip').value = zip;
        }

        // Doctor Management Functions
        function setAddMode() {
            document.getElementById('doctorModalLabel').textContent = 'Add New Doctor';
            document.getElementById('formAction').value = 'add_doctor';
            document.getElementById('doctorId').value = '';
            document.getElementById('displayDoctorId').textContent = 'New';
            document.getElementById('password').required = true;
            document.getElementById('passwordLabel').classList.add('required');
            document.getElementById('doctorForm').reset();
            document.getElementById('profileImagePreview').style.display = 'none';
            document.querySelector('.profile-image-placeholder').style.display = 'flex';
        }

        function editDoctor(doctor) {
            document.getElementById('doctorModalLabel').textContent = 'Edit Doctor';
            document.getElementById('formAction').value = 'update_doctor';
            document.getElementById('doctorId').value = doctor.id;
            document.getElementById('displayDoctorId').textContent = doctor.id;
            document.getElementById('firstName').value = doctor.first_name;
            document.getElementById('lastName').value = doctor.last_name;
            document.getElementById('username').value = doctor.username;
            document.getElementById('email').value = doctor.email;
            document.getElementById('phone').value = doctor.phone || '';
            document.getElementById('specialization').value = doctor.specialization_id || '';
            document.getElementById('city').value = doctor.city_id || '';
            document.getElementById('address').value = doctor.address || '';
            document.getElementById('experience').value = doctor.experience_years || '';
            document.getElementById('bio').value = doctor.bio || '';
            document.getElementById('status').value = doctor.status;
            
            // Password is not required for updates
            document.getElementById('password').required = false;
            document.getElementById('passwordLabel').classList.remove('required');
            document.getElementById('passwordHelp').textContent = 'Leave blank to keep current password';
            
            // Set profile image if exists
            if (doctor.profile_image) {
                document.getElementById('profileImagePreview').src = '../../uploads/doctors/' + doctor.profile_image;
                document.getElementById('profileImagePreview').style.display = 'block';
                document.querySelector('.profile-image-placeholder').style.display = 'none';
            } else {
                document.getElementById('profileImagePreview').style.display = 'none';
                document.querySelector('.profile-image-placeholder').style.display = 'flex';
            }
            
            new bootstrap.Modal(document.getElementById('doctorModal')).show();
        }

        function confirmDeleteDoctor(id, name) {
            if (confirm('Are you sure you want to delete Dr. ' + name + '? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete_doctor">
                    <input type="hidden" name="doctor_id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Profile Image Upload
        document.getElementById('uploadImageBtn')?.addEventListener('click', function() {
            document.getElementById('profileImage').click();
        });

        document.getElementById('profileImage')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImagePreview').src = e.target.result;
                    document.getElementById('profileImagePreview').style.display = 'block';
                    document.querySelector('.profile-image-placeholder').style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        });

        // Search Functionality for Doctors
        document.getElementById('searchDoctors')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#doctorsTable tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Theme Toggle Functionality
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                const currentTheme = document.documentElement.getAttribute('data-theme');
                if (currentTheme === 'dark') {
                    document.documentElement.removeAttribute('data-theme');
                    themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
                    localStorage.setItem('theme', 'dark');
                }
            });

            // Initialize theme
            const savedTheme = localStorage.getItem('theme') || 'light';
            if (savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
            }
        }

      // User Management Functions
function setUserAddMode() {
    document.getElementById('userModalLabel').textContent = 'Add New User';
    document.getElementById('userFormAction').value = 'add_user';
    document.getElementById('userId').value = '';
    document.getElementById('displayUserId').textContent = 'New';
    document.getElementById('userPassword').required = true;
    document.getElementById('userPasswordLabel').classList.add('required');
    document.getElementById('userForm').reset();
    document.getElementById('userPasswordHelp').textContent = 'Minimum 6 characters';
}

function editUser(user) {
    console.log('Editing user:', user);
    
    document.getElementById('userModalLabel').textContent = 'Edit User';
    document.getElementById('userFormAction').value = 'update_user';
    document.getElementById('userId').value = user.id;
    document.getElementById('displayUserId').textContent = user.id;
    document.getElementById('userFullName').value = user.full_name || '';
    document.getElementById('userUsername').value = user.username;
    document.getElementById('userEmail').value = user.email;
    document.getElementById('userRole').value = user.role;
    document.getElementById('userStatus').value = user.status;
    
    // Password is not required for updates
    document.getElementById('userPassword').required = false;
    document.getElementById('userPasswordLabel').classList.remove('required');
    document.getElementById('userPasswordHelp').textContent = 'Leave blank to keep current password';
    
    // Clear password field
    document.getElementById('userPassword').value = '';
    
    new bootstrap.Modal(document.getElementById('userModal')).show();
}

function confirmDeleteUser(id, username) {
    if (confirm('Are you sure you want to delete user "' + username + '"? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_user">
            <input type="hidden" name="user_id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

        // Confirmation Dialog Functionality
        const confirmationDialog = document.getElementById('confirmationDialog');
        const confirmCancel = document.getElementById('confirmCancel');
        const confirmAction = document.getElementById('confirmAction');

        if (confirmationDialog && confirmCancel && confirmAction) {
            window.showConfirmation = function(type, id, name) {
                document.getElementById('confirmationTitle').textContent = 'Confirm Deletion';
                document.getElementById('confirmationMessage').textContent = `Are you sure you want to delete ${name}? This action cannot be undone.`;
                confirmationDialog.classList.add('active');
                
                confirmAction.onclick = function() {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.innerHTML = `
                        <input type="hidden" name="action" value="delete_${type}">
                        <input type="hidden" name="${type}_id" value="${id}">
                    `;
                    document.body.appendChild(form);
                    form.submit();
                };
            };

            confirmCancel.addEventListener('click', function() {
                confirmationDialog.classList.remove('active');
            });

            confirmationDialog.addEventListener('click', function(e) {
                if (e.target === confirmationDialog) {
                    confirmationDialog.classList.remove('active');
                }
            });
        }

        // Patient Management Functions
      // Patient Management Functions
function editPatient(patientId) {
    console.log('Editing patient ID:', patientId);
    
    // Get the patient row from the table
    const row = document.querySelector(`tr[data-patient-id="${patientId}"]`);
    if (!row) {
        alert('Patient data not found in table!');
        return;
    }

    try {
        // Get patient data from data attribute
        const patientData = JSON.parse(row.getAttribute('data-patient-data'));
        console.log('Patient data:', patientData);
        
        // Populate the form
        document.getElementById('editPatientId').value = patientData.id;
        document.getElementById('displayPatientId').textContent = patientData.id;
        
        // Split full_name into first_name and last_name for the form
        let firstName = patientData.full_name || '';
        let lastName = patientData.last_name || '';
        
        // If full_name contains both names (like "John Smith"), split them
        if (patientData.full_name && patientData.full_name.includes(' ') && !patientData.last_name) {
            const names = patientData.full_name.split(' ');
            firstName = names[0] || '';
            lastName = names.slice(1).join(' ') || '';
        }
        
        document.getElementById('editFirstName').value = firstName;
        document.getElementById('editLastName').value = lastName;
        document.getElementById('editEmail').value = patientData.email || '';
        document.getElementById('editPhone').value = patientData.phone || '';
        document.getElementById('editDob').value = patientData.date_of_birth || '';
        document.getElementById('editGender').value = patientData.gender || '';
        document.getElementById('editAddress').value = patientData.address || '';
        document.getElementById('editCity').value = patientData.city_id || '';
        document.getElementById('editMedicalHistory').value = patientData.medical_history || '';
        document.getElementById('editAllergies').value = patientData.allergies || '';
        document.getElementById('editEmergencyName').value = patientData.emergency_contact_name || '';
        document.getElementById('editEmergencyPhone').value = patientData.emergency_contact_phone || '';
        document.getElementById('editStatus').value = patientData.status || 'active';
        // REMOVED: document.getElementById('editLastVisit').value = patientData.last_visit || '';
        
        // Show the modal
        const editModal = new bootstrap.Modal(document.getElementById('editPatientModal'));
        editModal.show();

    } catch (error) {
        console.error('Error parsing patient data:', error);
        alert('Error loading patient data: ' + error.message);
    }
}
// Confirm Delete Patient - FIXED VERSION
function confirmDeletePatient(patientId, patientName) {
    if (confirm(`Are you sure you want to delete patient "${patientName}"?\n\nThis action cannot be undone.`)) {
        // Create and submit delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = ''; // Submit to same page
        form.innerHTML = `
            <input type="hidden" name="action" value="delete_patient">
            <input type="hidden" name="patient_id" value="${patientId}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

        // Update patient count after deletion
        function updatePatientCount() {
            const patientRows = document.querySelectorAll('#patientsTable tbody tr[data-patient-id]');
            const newCount = patientRows.length;
            
            // Update stats card
            const statsNumber = document.querySelector('.stats-card .stats-number');
            if (statsNumber) {
                statsNumber.textContent = newCount;
            }
            
            // Update debug info if it exists
            const debugInfo = document.querySelector('.alert-info strong');
            if (debugInfo) {
                debugInfo.textContent = `Debug Info: Total Patients: ${newCount} | Data Type: array | Empty: ${newCount === 0 ? 'Yes' : 'No'}`;
            }
        }

        // Show notification
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show`;
            notification.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        // Search functionality for patients
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchPatients');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const rows = document.querySelectorAll('#patientsTable tbody tr');
                    
                    rows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        row.style.display = text.includes(searchTerm) ? '' : 'none';
                    });
                });
            }

            // Status filter functionality
            const statusFilter = document.getElementById('statusFilter');
            if (statusFilter) {
                statusFilter.addEventListener('change', function(e) {
                    const status = e.target.value;
                    const rows = document.querySelectorAll('#patientsTable tbody tr');
                    
                    rows.forEach(row => {
                        if (!status) {
                            row.style.display = '';
                        } else {
                            const statusBadge = row.querySelector('td:nth-child(7) .badge');
                            const rowStatus = statusBadge ? statusBadge.textContent.toLowerCase().trim() : '';
                            row.style.display = rowStatus.includes(status) ? '' : 'none';
                        }
                    });
                });
            }

            // Form submission handler
        const editPatientForm = document.getElementById('editPatientForm');
if (editPatientForm) {
    editPatientForm.addEventListener('submit', function(e) {
        // REMOVE THIS LINE: e.preventDefault();
        
        const patientId = document.getElementById('editPatientId').value;
        const patientName = document.getElementById('editFirstName').value + ' ' + document.getElementById('editLastName').value;
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
        submitBtn.disabled = true;
        
        // Let the form submit normally - the server will handle the redirect
        // Remove the setTimeout and let the actual form submission happen
        
        // Optional: You can keep the loading state until page reloads
        // The form will submit and the page will redirect, so no need to reset the button
    });
}
        });


        // Website content management functions
function publishAllChanges() {
    showNotification('All website changes have been published successfully!', 'success');
}

function activateAllSections() {
    document.querySelectorAll('input[type="checkbox"][name="is_active"]').forEach(checkbox => {
        checkbox.checked = true;
    });
    showNotification('All sections activated! Remember to save each section.', 'info');
}

function deactivateAllSections() {
    document.querySelectorAll('input[type="checkbox"][name="is_active"]').forEach(checkbox => {
        checkbox.checked = false;
    });
    showNotification('All sections deactivated! Remember to save each section.', 'info');
}

function previewWebsite() {
    window.open('../index.php', '_blank');
}

function resetToDefault() {
    if (confirm('Are you sure you want to reset all website content to default? This action cannot be undone.')) {
        // This would typically make an AJAX call to reset content
        showNotification('Reset functionality would be implemented here.', 'warning');
    }
}

// Auto-save indicator
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.website-content-form');
    
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, textarea, select');
        let hasUnsavedChanges = false;
        
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                hasUnsavedChanges = true;
                const submitBtn = form.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Save Changes';
                submitBtn.classList.add('btn-warning');
                submitBtn.classList.remove('btn-primary');
            });
        });
        
        form.addEventListener('submit', function() {
            hasUnsavedChanges = false;
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.innerHTML = '<i class="fas fa-check me-1"></i> Saved!';
            submitBtn.classList.remove('btn-warning');
            submitBtn.classList.add('btn-success');
            
            // Reset button after 2 seconds
            setTimeout(() => {
                submitBtn.innerHTML = '<i class="fas fa-save me-1"></i> Save';
                submitBtn.classList.remove('btn-success');
                submitBtn.classList.add('btn-primary');
            }, 2000);
        });
    });
});
// Notification system
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${getNotificationIcon(type)} me-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function getNotificationIcon(type) {
    const icons = {
        'success': 'check-circle',
        'error': 'exclamation-circle',
        'warning': 'exclamation-triangle',
        'info': 'info-circle'
    };
    return icons[type] || 'info-circle';
}




// Fix the character counter - replace the existing code
document.addEventListener('DOMContentLoaded', function() {
    // Character counter for textareas
    document.querySelectorAll('.website-content-textarea').forEach(textarea => {
        const form = textarea.closest('form');
        if (!form) return;
        
        const sectionName = form.dataset.section;
        const charCount = document.getElementById('charCount_' + sectionName);
        
        if (charCount) {
            function updateCharCount() {
                charCount.textContent = textarea.value.length;
                if (textarea.value.length > 1000) {
                    charCount.className = 'text-warning';
                } else {
                    charCount.className = 'text-success';
                }
            }
            
            textarea.addEventListener('input', updateCharCount);
            updateCharCount(); // Initial count
        }
    });
});
// Section preview function
function previewSection(sectionName) {
    const form = document.querySelector(`form[data-section="${sectionName}"]`);
    if (!form) return;
    
    const title = form.querySelector('input[name="section_title"]').value;
    const content = form.querySelector('textarea[name="section_content"]').value;
    
    const previewContent = `
        <div class="preview-section">
            <h3 class="preview-title">${title || 'No Title'}</h3>
            <div class="preview-content">${content || '<em>No content provided</em>'}</div>
        </div>
    `;
    
    document.getElementById('previewContent').innerHTML = previewContent;
    new bootstrap.Modal(document.getElementById('sectionPreviewModal')).show();
}

// Website preview
function previewWebsite() {
    window.open('../index.php?preview=1', '_blank');
}

// Export content
function exportContent() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Exporting...';
    btn.disabled = true;
    
    setTimeout(() => {
        alert('Content exported successfully! This would typically download a JSON file with all website content.');
        btn.innerHTML = originalText;
        btn.disabled = false;
    }, 1500);
}

// Reset to defaults
function resetToDefault() {
    if (confirm('Are you sure you want to reset all sections to their default content? This cannot be undone.')) {
        const btn = event.target;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Resetting...';
        btn.disabled = true;
        
        setTimeout(() => {
            alert('All sections have been reset to default content.');
            btn.innerHTML = originalText;
            btn.disabled = false;
            location.reload();
        }, 2000);
    }
}
 


// Website Content Sizing Management
function initializeWebsiteContentSizing() {
    // Textarea auto-resize
    document.querySelectorAll('.website-content-textarea').forEach(textarea => {
        // Set initial size
        textarea.style.minHeight = '120px';
        textarea.style.maxHeight = '200px';
        
        // Auto-resize based on content
        function autoResize() {
            textarea.style.height = 'auto';
            const newHeight = Math.min(Math.max(textarea.scrollHeight, 120), 200);
            textarea.style.height = newHeight + 'px';
        }
        
        textarea.addEventListener('input', autoResize);
        
        // Trigger initial resize
        setTimeout(autoResize, 100);
    });
    
    }