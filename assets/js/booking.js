document.addEventListener('DOMContentLoaded', function () {
    const bookingForm = document.getElementById('bookingForm');
    const messageBox = document.getElementById('message');
    const logoutBtn = document.getElementById('logoutBtn');
    const appointmentList = document.getElementById('appointmentList');
    const welcomeMessage = document.getElementById('welcomeMessage');

    // --- HELPER FUNCTION TO DISPLAY MESSAGES ---
    function showMessage(message, type) {
        messageBox.textContent = message;
        messageBox.className = type; // 'success' or 'error'
        messageBox.style.display = 'block';
    }

    // --- LOAD APPOINTMENT HISTORY ---
    function loadAppointments() {
        fetch('api/patient_auth_api.php?action=getAppointments')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    appointmentList.innerHTML = ''; // Clear previous list
                    
                    let hasAppointments = false;

                    // Display upcoming appointment
                    if (data.upcoming && data.upcoming.appointment_date) {
                        hasAppointments = true;
                        const upcomingDate = new Date(data.upcoming.appointment_date).toLocaleString();
                        appointmentList.innerHTML += `
                            <h4>Upcoming Appointment</h4>
                            <li>
                                <strong>Date:</strong> ${upcomingDate}<br>
                                <strong>Status:</strong> <span class="status">${data.upcoming.status}</span>
                            </li>`;
                    }

                    // Display past appointments
                    if (data.history && data.history.length > 0) {
                         hasAppointments = true;
                         let historyHtml = '<h4>Appointment History</h4><ul>';
                         data.history.forEach(appt => {
                             const pastDate = new Date(appt.created_at).toLocaleDateString();
                             historyHtml += `<li><strong>${pastDate}:</strong> Consulted - Fee: ${appt.fees}</li>`;
                         });
                         historyHtml += '</ul>';
                         appointmentList.innerHTML += historyHtml;
                    }

                    if (!hasAppointments) {
                        appointmentList.innerHTML = '<p>You have no upcoming or past appointments.</p>';
                    }

                } else {
                    // This could happen if the session expires
                    window.location.href = 'patient_login.php';
                }
            })
            .catch(error => console.error('Error fetching appointments:', error));
    }


    // --- BOOK APPOINTMENT FORM LOGIC ---
    if (bookingForm) {
        bookingForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const formData = new FormData(bookingForm);
            formData.append('action', 'bookAppointment');

            fetch('api/patient_auth_api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                showMessage(data.message, data.status);
                if (data.status === 'success') {
                    bookingForm.reset();
                    // Reload the appointment list to show the new booking
                    loadAppointments(); 
                }
            })
            .catch(error => {
                console.error('Booking error:', error);
                showMessage('An unexpected error occurred. Please try again.', 'error');
            });
        });
    }

    // --- LOGOUT BUTTON LOGIC ---
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function() {
            fetch('api/patient_auth_api.php?action=logout')
                .then(() => {
                    // Redirect to login page after successful logout
                    window.location.href = 'patient_login.php';
                });
        });
    }

    // --- INITIALIZE THE PAGE ---
    loadAppointments();
});

