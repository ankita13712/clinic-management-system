document.addEventListener('DOMContentLoaded', function () {
    const patientForm = document.getElementById('patientForm');
    const patientTableBody = document.querySelector('#patientTable tbody');
    const addBtn = document.getElementById('addBtn');
    const saveBtn = document.getElementById('saveBtn');
    const deleteBtn = document.getElementById('deleteBtn');
    const searchInput = document.getElementById('searchInput');
    let selectedRow = null;

    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification-banner ${type}`;
        notification.textContent = message;
        document.body.appendChild(notification);
        setTimeout(() => { notification.classList.add('show'); }, 10);
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => { document.body.removeChild(notification); }, 500);
        }, 3000);
    }

    function loadPatients() {
        fetch('api/patients_api.php?action=read')
            .then(response => response.json())
            .then(data => {
                patientTableBody.innerHTML = '';
                data.forEach((patient, index) => {
                    const row = patientTableBody.insertRow();
                    row.setAttribute('data-id', patient.id);
                    const apptDate = patient.appointment_date ? new Date(patient.appointment_date).toLocaleString() : 'N/A';
                    const status = patient.status || 'N/A';
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${patient.name}</td>
                        <td>${patient.guardian || 'N/A'}</td>
                        <td>${patient.age || 'N/A'}</td>
                        <td>${patient.gender || 'N/A'}</td>
                        <td>${patient.phone || 'N/A'}</td>
                        <td>${apptDate}</td>
                        <td><span class="status-${status.toLowerCase()}">${status}</span></td>
                    `;
                    row.addEventListener('click', () => selectRow(row, patient));
                });
            })
            .catch(error => console.error('Error fetching patients:', error));
    }

    function selectRow(row, patient) {
        if (selectedRow) selectedRow.classList.remove('selected');
        selectedRow = row;
        selectedRow.classList.add('selected');

        document.getElementById('patientId').value = patient.id;
        document.getElementById('name').value = patient.name;
        document.getElementById('guardian').value = patient.guardian;
        document.getElementById('gender').value = patient.gender;
        document.getElementById('age').value = patient.age;
        document.getElementById('phone').value = patient.phone;
        
        // --- UPDATED LOGIC ---
        // Populate appointment fields if they exist
        if (patient.appointment_id) {
            document.getElementById('appointmentId').value = patient.appointment_id;
            // Format the date correctly for the datetime-local input
            const localDateTime = new Date(new Date(patient.appointment_date).getTime() - (new Date().getTimezoneOffset() * 60000)).toISOString().slice(0, 16);
            document.getElementById('appointment_date').value = localDateTime;
            document.getElementById('status').value = patient.status;
        } else {
             // If no appointment exists, clear the fields
            document.getElementById('appointmentId').value = '';
            document.getElementById('appointment_date').value = '';
            document.getElementById('status').value = 'Pending';
        }
    }

    function clearForm() {
        patientForm.reset();
        document.getElementById('patientId').value = '';
        document.getElementById('appointmentId').value = ''; // Also clear appointmentId
        if (selectedRow) {
            selectedRow.classList.remove('selected');
            selectedRow = null;
        }
    }

    addBtn.addEventListener('click', clearForm);

    saveBtn.addEventListener('click', function () {
        const formData = new FormData(patientForm);
        const id = document.getElementById('patientId').value;
        formData.append('action', id ? 'update' : 'create');
        fetch('api/patients_api.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    loadPatients();
                    clearForm();
                }
            });
    });

    deleteBtn.addEventListener('click', function () {
        const id = document.getElementById('patientId').value;
        if (!id) return showNotification('Please select a patient to delete.', 'error');
        if (confirm('Are you sure you want to delete this patient and all their records?')) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            fetch('api/patients_api.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    showNotification(data.message, data.status);
                    if (data.status === 'success') {
                        loadPatients();
                        clearForm();
                    }
                });
        }
    });
    
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = patientTableBody.getElementsByTagName('tr');
        for (let row of rows) {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        }
    });

    loadPatients();
});