document.addEventListener('DOMContentLoaded', function () {
    const bookingForm = document.getElementById('bookingForm');
    const messageBox = document.getElementById('message');
    const logoutBtn = document.getElementById('logoutBtn');
    const historyList = document.getElementById('appointmentHistoryList');
    const doctorSelect = document.getElementById('doctorSelect');
    const API_URL = 'api/auth_api.php';

    function showMessage(message, type) {
        messageBox.textContent = message;
        messageBox.className = type;
        messageBox.style.display = 'block';
    }

    function loadDoctors() {
        fetch(`${API_URL}?action=getDoctors`)
            .then(response => response.json())
            .then(data => {
                doctorSelect.innerHTML = '<option value="">Select a Doctor</option>';
                if (data.status === 'success') {
                    data.doctors.forEach(doctor => {
                        doctorSelect.add(new Option(doctor.name, doctor.id));
                    });
                }
            });
    }

    function loadAppointmentHistory() {
        fetch(`${API_URL}?action=getAppointmentHistory`)
            .then(response => response.json())
            .then(data => {
                historyList.innerHTML = '';
                if (data.status === 'success' && data.history.length > 0) {
                    const table = document.createElement('table');
                    table.innerHTML = `<thead><tr><th>Date</th><th>Doctor</th><th>Status</th></tr></thead><tbody>
                        ${data.history.map(appt => `
                            <tr>
                                <td>${new Date(appt.appointment_date).toLocaleString()}</td>
                                <td>${appt.doctor_name}</td>
                                <td><span class="status-${appt.status.toLowerCase()}">${appt.status}</span></td>
                            </tr>`).join('')}
                    </tbody>`;
                    historyList.appendChild(table);
                } else {
                    historyList.innerHTML = '<p>You have no past or upcoming appointments.</p>';
                }
            });
    }

    if (bookingForm) {
        bookingForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const formData = new FormData(bookingForm);
            formData.append('action', 'bookAppointment');
            fetch(API_URL, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => {
                    showMessage(data.message, data.status);
                    if (data.status === 'success') {
                        bookingForm.reset();
                        loadAppointmentHistory();
                    }
                });
        });
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('action', 'logout');
            fetch(API_URL, { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') window.location.href = data.redirect;
                });
        });
    }

    window.openTab = function(evt, tabName) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
        document.querySelectorAll('.tab-link').forEach(link => link.classList.remove('active'));
        document.getElementById(tabName).style.display = 'block';
        evt.currentTarget.classList.add('active');
    }
    
    loadDoctors();
    loadAppointmentHistory();
});