document.addEventListener('DOMContentLoaded', function () {
    const loadReportBtn = document.getElementById('loadReportBtn');
    const reportTableBody = document.querySelector('#reportTable tbody');
    const reportDateRange = document.getElementById('reportDateRange');

    loadReportBtn.addEventListener('click', function() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;

        if (!startDate || !endDate) {
            alert('Please select both a start and end date.');
            return;
        }

        fetch(`api/reports_api.php?start=${startDate}&end=${endDate}`)
            .then(response => response.json())
            .then(data => {
                reportTableBody.innerHTML = '';
                if(data.status === 'success') {
                    reportDateRange.textContent = `Report from ${startDate} to ${endDate}`;
                    data.records.forEach((record, index) => {
                         const row = reportTableBody.insertRow();
                         row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${record.name}</td>
                            <td>${record.age}</td>
                            <td>${record.gender}</td>
                            <td>${record.fees || '0.00'}</td>
                            <td>${record.discount || '0.00'}</td>
                            <td>${(record.fees - record.discount).toFixed(2) || '0.00'}</td>
                            <td>${new Date(record.appointment_date).toLocaleString()}</td>
                            <td>${record.status}</td>
                         `;
                    });
                } else {
                    reportDateRange.textContent = '';
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error fetching report:', error));
    });
});
