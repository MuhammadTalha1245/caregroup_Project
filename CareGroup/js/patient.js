        $(document).ready(function() {
            // Theme Toggle
            $('#themeToggle').click(function() {
                $('body').attr('data-theme', 
                    $('body').attr('data-theme') === 'dark' ? 'light' : 'dark'
                );
                $(this).find('i').toggleClass('fa-moon fa-sun');
                
                // Save theme preference
                localStorage.setItem('theme', $('body').attr('data-theme'));
            });
            
            // Load saved theme
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                $('body').attr('data-theme', savedTheme);
                if (savedTheme === 'dark') {
                    $('#themeToggle').find('i').removeClass('fa-moon').addClass('fa-sun');
                }
            }
            
            // Sidebar Toggle
            $('#toggleSidebar').click(function() {
                $('#sidebar').toggleClass('collapsed');
                $('#mainContent').toggleClass('expanded');
                
                // For mobile
                if ($(window).width() <= 992) {
                    $('#sidebar').toggleClass('mobile-open');
                    $('#mobileOverlay').toggleClass('active');
                }
                
                // Save sidebar state
                localStorage.setItem('sidebarCollapsed', $('#sidebar').hasClass('collapsed'));
            });
            
            // Load saved sidebar state
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (sidebarCollapsed) {
                $('#sidebar').addClass('collapsed');
                $('#mainContent').addClass('expanded');
            }
            
            // Mobile overlay close sidebar
            $('#mobileOverlay').click(function() {
                $('#sidebar').removeClass('mobile-open');
                $(this).removeClass('active');
            });
            
            // Menu navigation
            $('.sidebar-menu a').click(function(e) {
                if ($(this).attr('href') === '#' || $(this).data('section')) {
                    e.preventDefault();
                    
                    // Remove active class from all menu items
                    $('.sidebar-menu a').removeClass('active');
                    
                    // Add active class to clicked menu item
                    $(this).addClass('active');
                    
                    // Get the target section
                    const targetSection = $(this).data('section');
                    
                    // Hide all content sections
                    $('.content-section').hide();
                    
                    // Show the target section
                    $('#' + targetSection).show();
                    
                    // Update page title
                    $('.page-title').text(capitalizeFirstLetter(targetSection));
                    
                    // Close sidebar on mobile after selection
                    if ($(window).width() <= 992) {
                        $('#sidebar').removeClass('mobile-open');
                        $('#mobileOverlay').removeClass('active');
                    }
                }
            });
            
            // Time slot selection
            $('.time-slot').click(function() {
                if (!$(this).hasClass('unavailable')) {
                    $('.time-slot').removeClass('selected bg-primary text-white');
                    $(this).addClass('selected bg-primary text-white');
                    $('#selectedTimeSlot').val($(this).data('time'));
                    $('#timeSlotError').hide();
                }
            });
            
            // Login/Register Tabs
            $('#login-tab').click(function() {
                $(this).addClass('active');
                $('#register-tab').removeClass('active');
                $('#login-form').show();
                $('#register-form').hide();
            });
            
            $('#register-tab').click(function() {
                $(this).addClass('active');
                $('#login-tab').removeClass('active');
                $('#register-form').show();
                $('#login-form').hide();
            });
            
            // Form validation for appointment booking
            $('#appointmentForm').submit(function(e) {
                let isValid = true;
                
                // Check doctor selection
                if ($('#doctorSelect').val() === '') {
                    isValid = false;
                    $('#doctorSelect').addClass('is-invalid');
                } else {
                    $('#doctorSelect').removeClass('is-invalid');
                }
                
                // Check date selection
                if ($('#appointmentDate').val() === '') {
                    isValid = false;
                    $('#appointmentDate').addClass('is-invalid');
                } else {
                    $('#appointmentDate').removeClass('is-invalid');
                }
                
                // Check time slot selection
                if ($('#selectedTimeSlot').val() === '') {
                    isValid = false;
                    $('#timeSlotError').show();
                } else {
                    $('#timeSlotError').hide();
                }
                
                if (!isValid) {
                    e.preventDefault();
                    // Scroll to first error
                    $('.is-invalid').first().focus();
                }
            });

            // Clear validation on input
            $('select, input').on('input change', function() {
                $(this).removeClass('is-invalid');
            });

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            $('#appointmentDate').attr('min', today);
            
            // Auto-hide alerts after 5 seconds
            $('.alert').delay(5000).fadeOut(300);
            
            // Password confirmation validation
            $('#confirm_password').on('input', function() {
                const password = $('#reg_password').val();
                const confirmPassword = $(this).val();
                
                if (confirmPassword !== '' && password !== confirmPassword) {
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
        });
        
        // Helper function to capitalize first letter
        function capitalizeFirstLetter(string) {
            return string.charAt(0).toUpperCase() + string.slice(1);
        }
        
        // Logout confirmation
        function confirmLogout() {
            return confirm('Are you sure you want to logout?');
        }
        
        // Select doctor for appointment
        function selectDoctor(doctorId) {
            $('#doctorSelect').val(doctorId);
            $('#bookAppointmentModal').modal('show');
        }
        
        // Filter doctors
        function filterDoctors() {
            const specialty = $('#specialtyFilter').val().toLowerCase();
            const location = $('#locationFilter').val().toLowerCase();
            const search = $('#doctorSearch').val().toLowerCase();
            
            $('.doctor-card').each(function() {
                const cardSpecialty = $(this).data('specialty').toLowerCase();
                const cardLocation = $(this).data('location').toLowerCase();
                const cardName = $(this).data('name');
                
                const showCard = 
                    (specialty === '' || cardSpecialty.includes(specialty)) &&
                    (location === '' || cardLocation.includes(location)) &&
                    (search === '' || cardName.includes(search));
                
                $(this).toggle(showCard);
            });
        }
        
        // Initialize filter on page load for doctors section
        $(document).ready(function() {
            $('#specialtyFilter, #locationFilter, #doctorSearch').on('input change', filterDoctors);
        });

// Doctor Search and Filter Functions
function filterDoctors() {
    const specialty = $('#specialtyFilter').val().toLowerCase();
    const location = $('#locationFilter').val().toLowerCase();
    const experience = $('#experienceFilter').val();
    const search = $('#doctorSearch').val().toLowerCase();
    
    let visibleCount = 0;
    
    $('.doctor-card').each(function() {
        const cardSpecialty = $(this).data('specialty').toLowerCase();
        const cardLocation = $(this).data('location').toLowerCase();
        const cardExperience = parseInt($(this).data('experience')) || 0;
        const cardName = $(this).data('name');
        
        const specialtyMatch = specialty === '' || cardSpecialty.includes(specialty);
        const locationMatch = location === '' || cardLocation.includes(location);
        const experienceMatch = experience === '' || cardExperience >= parseInt(experience);
        const searchMatch = search === '' || 
                           cardName.includes(search) || 
                           cardSpecialty.includes(search);
        
        const showCard = specialtyMatch && locationMatch && experienceMatch && searchMatch;
        
        $(this).toggle(showCard);
        
        if (showCard) {
            visibleCount++;
        }
    });
    
    // Update results count
    const resultsInfo = $('.search-results-info');
    const resultsCount = $('#resultsCount');
    
    if (specialty || location || experience || search) {
        resultsInfo.show();
        resultsCount.text(`${visibleCount} doctors found matching your criteria`);
    } else {
        resultsInfo.hide();
    }
    
    // Show no results message if needed
    if (visibleCount === 0 && (specialty || location || experience || search)) {
        $('#doctorsList').append(`
            <div class="col-12 text-center py-4 no-results-message">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h5>No Doctors Found</h5>
                <p class="text-muted">No doctors match your search criteria. Try adjusting your filters.</p>
                <button class="btn btn-primary" onclick="resetFilters()">
                    <i class="fas fa-refresh me-2"></i> Reset Filters
                </button>
            </div>
        `);
    } else {
        $('.no-results-message').remove();
    }
}

function resetFilters() {
    $('#specialtyFilter').val('');
    $('#locationFilter').val('');
    $('#experienceFilter').val('');
    $('#doctorSearch').val('');
    $('#sortFilter').val('name');
    
    $('.doctor-card').show();
    $('.search-results-info').hide();
    $('.no-results-message').remove();
    
    // Re-sort by name
    sortDoctors();
}

function sortDoctors() {
    const sortBy = $('#sortFilter').val();
    const container = $('#doctorsList');
    const cards = $('.doctor-card').get();
    
    cards.sort(function(a, b) {
        const aData = $(a).data();
        const bData = $(b).data();
        
        switch(sortBy) {
            case 'experience':
                return (bData.experience || 0) - (aData.experience || 0);
            case 'specialty':
                return (aData.specialty || '').localeCompare(bData.specialty || '');
            case 'name':
            default:
                return (aData.name || '').localeCompare(bData.name || '');
        }
    });
    
    // Re-append cards in sorted order
    $.each(cards, function(idx, card) {
        container.append(card);
    });
}

// Initialize filters when doctors section is shown
$(document).ready(function() {
    // Auto-filter when any filter changes
    $('#specialtyFilter, #locationFilter, #experienceFilter').on('change', filterDoctors);
    
    // Auto-search as user types (with delay)
    let searchTimer;
    $('#doctorSearch').on('input', function() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(filterDoctors, 300);
    });
    
    // Initialize doctor cards with data attributes
    $('.doctor-card').each(function() {
        const card = $(this);
        const doctorName = card.find('.card-title').text();
        const specialty = card.find('.text-primary').text().replace('🩺 ', '');
        const location = card.find('.fa-map-marker-alt').parent().find('span').text();
        const experienceText = card.find('.fa-graduation-cap').parent().find('span').text();
        const experience = parseInt(experienceText) || 0;
        
        card.data({
            'name': doctorName.toLowerCase(),
            'specialty': specialty.toLowerCase(),
            'location': location.toLowerCase(),
            'experience': experience
        });
    });
});

// Enhanced selectDoctor function
function selectDoctor(doctorId) {
    $('#doctorSelect').val(doctorId);
    
    // Get doctor info for better UX
    const doctorCard = $(`.doctor-card[data-id="${doctorId}"]`);
    if (doctorCard.length) {
        const doctorName = doctorCard.find('.card-title').text();
        const specialty = doctorCard.find('.text-primary').text();
        
        // Show confirmation message
        const modal = $('#bookAppointmentModal');
        modal.find('.modal-title').html(`Book Appointment with <strong>${doctorName}</strong>`);
        
        // Add doctor info to modal
        let doctorInfo = modal.find('.doctor-info');
        if (doctorInfo.length === 0) {
            modal.find('.modal-body').prepend(`
                <div class="doctor-info alert alert-info mb-3">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle me-2"></i>
                        <div>
                            <strong>${doctorName}</strong> - ${specialty}
                        </div>
                    </div>
                </div>
            `);
        } else {
            doctorInfo.html(`
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle me-2"></i>
                    <div>
                        <strong>${doctorName}</strong> - ${specialty}
                    </div>
                </div>
            `);
        }
    }
    
    $('#bookAppointmentModal').modal('show');
}