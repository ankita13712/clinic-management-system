document.addEventListener('DOMContentLoaded', function () {
    const diseaseForm = document.getElementById('diseaseForm');
    const diseaseTableBody = document.querySelector('#diseaseTable tbody');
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

    function loadDiseases() {
        fetch('api/diseases_api.php?action=read')
            .then(response => response.json())
            .then(data => {
                diseaseTableBody.innerHTML = '';
                data.forEach((disease, index) => {
                    const row = diseaseTableBody.insertRow();
                    row.setAttribute('data-id', disease.id);
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${disease.disease_name}</td>
                    `;
                    row.addEventListener('click', () => selectRow(row, disease));
                });
            })
            .catch(error => console.error('Error fetching diseases:', error));
    }

    function selectRow(row, disease) {
        if (selectedRow) selectedRow.classList.remove('selected');
        selectedRow = row;
        selectedRow.classList.add('selected');
        document.getElementById('diseaseId').value = disease.id;
        document.getElementById('disease_name').value = disease.disease_name;
    }

    function clearForm() {
        diseaseForm.reset();
        document.getElementById('diseaseId').value = '';
        if (selectedRow) {
            selectedRow.classList.remove('selected');
            selectedRow = null;
        }
    }

    addBtn.addEventListener('click', clearForm);

    saveBtn.addEventListener('click', function () {
        const formData = new FormData(diseaseForm);
        const id = document.getElementById('diseaseId').value;
        formData.append('action', id ? 'update' : 'create');
        fetch('api/diseases_api.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    loadDiseases();
                    clearForm();
                }
            });
    });

    deleteBtn.addEventListener('click', function () {
        const id = document.getElementById('diseaseId').value;
        if (!id) {
            return showNotification('Please select a disease to delete.', 'error');
        }
        if (confirm('Are you sure you want to delete this disease?')) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            fetch('api/diseases_api.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    showNotification(data.message, data.status);
                    if (data.status === 'success') {
                        loadDiseases();
                        clearForm();
                    }
                });
        }
    });
    
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = diseaseTableBody.getElementsByTagName('tr');
        for (let row of rows) {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        }
    });

    loadDiseases();
});