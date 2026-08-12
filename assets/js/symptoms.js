document.addEventListener('DOMContentLoaded', function() {
    const API_URL = 'api/symptoms_api.php';
    const symptomForm = document.getElementById('symptomForm');
    const symptomTableBody = document.querySelector('#symptomsTable tbody');
    const symptomIdInput = document.getElementById('symptomId');
    const symptomNameInput = document.getElementById('symptomName');
    const searchInput = document.getElementById('searchInput');
    const clearBtn = document.getElementById('clearBtn');
    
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

    function fetchSymptoms() {
        fetch(`${API_URL}?action=getAll`)
            .then(res => res.json())
            .then(data => {
                symptomTableBody.innerHTML = '';
                if (data.status === 'success') {
                    data.symptoms.forEach((symptom, index) => {
                        const row = symptomTableBody.insertRow();
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${symptom.symptom_name}</td>
                            <td>
                                <button class="edit-btn" data-id="${symptom.id}" data-name="${symptom.symptom_name}">Edit</button>
                                <button class="delete-btn" data-id="${symptom.id}">Delete</button>
                            </td>
                        `;
                    });
                }
            });
    }

    symptomForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(symptomForm);
        formData.append('action', symptomIdInput.value ? 'update' : 'create');
        fetch(API_URL, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    clearForm();
                    fetchSymptoms();
                }
            });
    });
    
    symptomTableBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-btn')) {
            symptomIdInput.value = e.target.dataset.id;
            symptomNameInput.value = e.target.dataset.name;
        }
        if (e.target.classList.contains('delete-btn')) {
            if (confirm('Are you sure you want to delete this symptom?')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', e.target.dataset.id);
                fetch(API_URL, { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        showNotification(data.message, data.status);
                        if(data.status === 'success') fetchSymptoms();
                    });
            }
        }
    });

    function clearForm() {
        symptomForm.reset();
        symptomIdInput.value = '';
    }
    
    clearBtn.addEventListener('click', clearForm);
    searchInput.addEventListener('keyup', () => {
        const filter = searchInput.value.toLowerCase();
        symptomTableBody.querySelectorAll('tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
    });

    fetchSymptoms();
});