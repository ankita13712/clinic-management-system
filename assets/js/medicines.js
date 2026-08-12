document.addEventListener('DOMContentLoaded', function () {
    const medicineForm = document.getElementById('medicineForm');
    const medicineTableBody = document.querySelector('#medicineTable tbody');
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

    function loadMedicines() {
        fetch('api/medicines_api.php?action=read')
            .then(response => response.json())
            .then(data => {
                medicineTableBody.innerHTML = '';
                data.forEach((medicine, index) => {
                    const row = medicineTableBody.insertRow();
                    row.setAttribute('data-id', medicine.id);
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${medicine.medicine_name}</td>
                        <td>${medicine.company || 'N/A'}</td>
                        <td>${medicine.type}</td>
                    `;
                    row.addEventListener('click', () => selectRow(row, medicine));
                });
            })
            .catch(error => console.error('Error fetching medicines:', error));
    }

    function selectRow(row, medicine) {
        if (selectedRow) selectedRow.classList.remove('selected');
        selectedRow = row;
        selectedRow.classList.add('selected');
        document.getElementById('medicineId').value = medicine.id;
        document.getElementById('medicine_name').value = medicine.medicine_name;
        document.getElementById('company').value = medicine.company;
        document.getElementById('type').value = medicine.type;
    }

    function clearForm() {
        medicineForm.reset();
        document.getElementById('medicineId').value = '';
        if (selectedRow) {
            selectedRow.classList.remove('selected');
            selectedRow = null;
        }
    }

    addBtn.addEventListener('click', clearForm);

    saveBtn.addEventListener('click', function () {
        const formData = new FormData(medicineForm);
        const id = document.getElementById('medicineId').value;
        formData.append('action', id ? 'update' : 'create');
        fetch('api/medicines_api.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    loadMedicines();
                    clearForm();
                }
            });
    });

    deleteBtn.addEventListener('click', function () {
        const id = document.getElementById('medicineId').value;
        if (!id) {
            return showNotification('Please select a medicine to delete.', 'error');
        }
        if (confirm('Are you sure you want to delete this medicine?')) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            fetch('api/medicines_api.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    showNotification(data.message, data.status);
                    if (data.status === 'success') {
                        loadMedicines();
                        clearForm();
                    }
                });
        }
    });
    
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = medicineTableBody.getElementsByTagName('tr');
        for (let row of rows) {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        }
    });

    loadMedicines();
});