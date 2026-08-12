document.addEventListener('DOMContentLoaded', function () {
    const paymentDateInput = document.getElementById('paymentDate');
    const loadPaymentsBtn = document.getElementById('loadPaymentsBtn');
    const paymentsTableBody = document.querySelector('#paymentsTable tbody');
    const searchInput = document.getElementById('searchInput');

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

    function loadPayments() {
        const selectedDate = paymentDateInput.value;
        if (!selectedDate) return showNotification('Please select a date.', 'error');

        fetch(`api/payments_api.php?action=getConsultedPatients&date=${selectedDate}`)
            .then(response => response.json())
            .then(data => {
                paymentsTableBody.innerHTML = '';
                if (data.status === 'success' && data.patients.length > 0) {
                    data.patients.forEach((patient, index) => {
                        const fees = parseFloat(patient.fees || 0);
                        const discount = parseFloat(patient.discount || 0);
                        const totalFees = (fees - (fees * (discount / 100))).toFixed(2);
                        const row = paymentsTableBody.insertRow();
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${patient.patient_name}</td>
                            <td>${patient.guardian || 'N/A'}</td>
                            <td>${patient.phone || 'N/A'}</td>
                            <td>${new Date(patient.appointment_date).toLocaleString()}</td>
                            <td><span class="status-${patient.status.toLowerCase()}">${patient.status}</span></td>
                            <td>${fees.toFixed(2)}</td>
                            <td>${discount}</td>
                            <td>${totalFees}</td>
                            <td>
                                ${patient.status !== 'Completed' ? `<button class="save-payment-btn" data-appointment-id="${patient.appointment_id}">SAVE</button>` : 'Paid'}
                            </td>
                        `;
                    });
                } else {
                    paymentsTableBody.innerHTML = `<tr><td colspan="10">No consulted patients found for this date.</td></tr>`;
                }
            })
            .catch(error => console.error('Error:', error));
    }

    loadPaymentsBtn.addEventListener('click', loadPayments);

    paymentsTableBody.addEventListener('click', function(event) {
        if (event.target && event.target.classList.contains('save-payment-btn')) {
            const appointmentId = event.target.dataset.appointmentId;
            if (confirm('Are you sure you want to mark this payment as completed?')) {
                const formData = new FormData();
                formData.append('action', 'completePayment');
                formData.append('appointment_id', appointmentId);
                fetch('api/payments_api.php', { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        showNotification(data.message, data.status);
                        if (data.status === 'success') {
                            loadPayments();
                        }
                    });
            }
        }
    });

    loadPayments();
});