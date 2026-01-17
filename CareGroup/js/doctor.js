      // Section navigation
        function showSection(sectionId) {
            document.querySelectorAll('.content-section').forEach(section => {
                section.style.display = 'none';
            });
            document.getElementById(sectionId).style.display = 'block';
            
            // Update active menu item
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.classList.remove('active');
            });
            document.querySelector(`[data-section="${sectionId}"]`).classList.add('active');
        }

        // Appointment actions
        function viewAppointment(appointmentId) {
            alert('Viewing appointment details for ID: ' + appointmentId);
            // In a real application, this would fetch and display appointment details
        }

        function cancelAppointment(appointmentId) {
            document.getElementById('cancelAppointmentId').value = appointmentId;
            new bootstrap.Modal(document.getElementById('cancelAppointmentModal')).show();
        }

        function rescheduleAppointment(appointmentId) {
            document.getElementById('rescheduleAppointmentId').value = appointmentId;
            new bootstrap.Modal(document.getElementById('rescheduleAppointmentModal')).show();
        }

        function viewPatient(patientId) {
            alert('Viewing patient details for ID: ' + patientId);
            // In a real application, this would fetch and display patient details
        }

        function filterAppointments(status) {
            const rows = document.querySelectorAll('#appointmentsTable tbody tr');
            rows.forEach(row => {
                if (status === 'all' || row.getAttribute('data-status') === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Toggle theme
            document.getElementById('themeToggle').addEventListener('click', function() {
                const body = document.body;
                const icon = this.querySelector('i');
                const currentTheme = body.getAttribute('data-theme');
                const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                
                body.setAttribute('data-theme', newTheme);
                icon.classList.toggle('fa-sun');
                icon.classList.toggle('fa-moon');
                
                // Send AJAX request to update theme preference
                fetch('', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'theme=' + newTheme
                });
            });
            
            // Toggle sidebar
            document.getElementById('toggleSidebar').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('mainContent');
                
                if (window.innerWidth < 992) {
                    sidebar.classList.toggle('mobile-open');
                    document.getElementById('mobileOverlay').classList.toggle('active');
                } else {
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('expanded');
                }
            });
            
            // Mobile overlay click
            document.getElementById('mobileOverlay').addEventListener('click', function() {
                document.getElementById('sidebar').classList.remove('mobile-open');
                this.classList.remove('active');
            });
            
            // Handle sidebar menu clicks
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Handle logout separately
                    if (this.getAttribute('href') === '?logout=true') {
                        window.location.href = '?logout=true';
                        return;
                    }
                    
                    // Update active menu item
                    document.querySelectorAll('.sidebar-menu a').forEach(item => {
                        item.classList.remove('active');
                    });
                    this.classList.add('active');
                    
                    // Show corresponding section
                    const sectionId = this.getAttribute('data-section');
                    showSection(sectionId);
                    
                    // Close sidebar on mobile
                    if (window.innerWidth < 992) {
                        document.getElementById('sidebar').classList.remove('mobile-open');
                        document.getElementById('mobileOverlay').classList.remove('active');
                    }
                });
            });
            
            // Initialize FullCalendar
            const calendarEl = document.getElementById('calendar');
            if (calendarEl) {
                const calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: [
                        {
                            title: 'Sample Appointment',
                            start: new Date(),
                            end: new Date(new Date().getTime() + 60 * 60 * 1000),
                            color: '#4361ee'
                        }
                    ],
                    height: 'auto'
                });
                calendar.render();
            }

            // Handle search functionality
            const searchBox = document.querySelector('.search-box input');
            if (searchBox) {
                searchBox.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        const searchTerm = this.value.trim();
                        if (searchTerm) {
                            // Implement search functionality
                            alert('Searching for: ' + searchTerm);
                        }
                    }
                });
            }
        });