document.addEventListener('DOMContentLoaded', function () {
    // --- ELEMENT SELECTION ---
    const roleForm = document.getElementById('roleForm');
    const roleTableBody = document.querySelector('#rolesTable tbody');
    const addBtn = document.getElementById('addBtn');
    const saveBtn = document.getElementById('saveBtn');
    const deleteBtn = document.getElementById('deleteBtn');
    const searchInput = document.getElementById('searchInput');
    let selectedRow = null;

    // --- NEW: NOTIFICATION FUNCTION ---
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `notification-banner ${type}`;
        notification.textContent = message;
        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);

        // Animate out and remove after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 500);
        }, 3000);
    }

    // --- DATA LOADING ---
    function loadRoles() {
        fetch('api/roles_api.php?action=read')
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Network response was not ok: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                roleTableBody.innerHTML = ''; 
                data.forEach((role, index) => {
                    const row = roleTableBody.insertRow();
                    row.setAttribute('data-id', role.id);
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${role.role_name}</td>
                    `;
                    row.addEventListener('click', () => selectRow(row, role));
                });
            })
            .catch(error => {
                console.error('Error loading roles:', error);
                showNotification('Could not load roles. Please check the console.', 'error');
            });
    }

    // --- UI INTERACTION ---
    function selectRow(row, role) {
        if (selectedRow) {
            selectedRow.classList.remove('selected');
        }
        selectedRow = row;
        selectedRow.classList.add('selected');

        const roleIdInput = document.getElementById('roleId');
        const roleNameInput = document.getElementById('role_name');

        if (roleIdInput && roleNameInput) {
            roleIdInput.value = role.id;
            roleNameInput.value = role.role_name;
        } else {
            console.error("Could not find 'roleId' or 'role_name' input fields in the form.");
        }
    }

    function clearForm() {
        roleForm.reset();
        document.getElementById('roleId').value = '';
        if (selectedRow) {
            selectedRow.classList.remove('selected');
            selectedRow = null;
        }
    }

    addBtn.addEventListener('click', clearForm);
    
    // --- CRUD OPERATIONS ---
    saveBtn.addEventListener('click', function () {
        const formData = new FormData(roleForm);
        const id = document.getElementById('roleId').value;
        formData.append('action', id ? 'update' : 'create');

        fetch('api/roles_api.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                // REPLACED ALERT
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    loadRoles(); 
                    clearForm();
                }
            });
    });

    deleteBtn.addEventListener('click', function () {
        const id = document.getElementById('roleId').value;
        if (!id) {
            showNotification('Please select a role to delete.', 'error');
            return;
        }
        
        if (confirm('Are you sure you want to delete this role?')) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);
            fetch('api/roles_api.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    // REPLACED ALERT
                    showNotification(data.message, data.status);
                    if (data.status === 'success') {
                        loadRoles();
                        clearForm();
                    }
                });
        }
    });
    
    // --- SEARCH ---
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = roleTableBody.getElementsByTagName('tr');
        for (let row of rows) {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        }
    });

    // --- INITIALIZE ---
    loadRoles();
});