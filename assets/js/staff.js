document.addEventListener('DOMContentLoaded', function () {
    const staffForm = document.getElementById('staffForm');
    const staffTableBody = document.querySelector('#staffTable tbody');
    const roleSelect = document.getElementById('role_id');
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

    // --- INITIAL DATA LOADING ---
    function loadInitialData() {
        loadRoles();
        loadStaff();
    }

    function loadRoles() {
        fetch('api/staff_api.php?action=getRoles')
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok for getRoles');
                return response.json();
            })
            .then(data => {
                roleSelect.innerHTML = '<option value="">Select Role</option>';
                data.forEach(role => {
                    const option = new Option(role.role_name, role.id);
                    roleSelect.add(option);
                });
            })
            .catch(error => console.error('Error fetching roles:', error));
    }

    function loadStaff() {
        fetch('api/staff_api.php?action=read')
            .then(response => {
                 if (!response.ok) throw new Error('Network response was not ok for read');
                return response.json();
            })
            .then(data => {
                staffTableBody.innerHTML = '';
                data.forEach((staff, index) => {
                    const row = staffTableBody.insertRow();
                    row.setAttribute('data-id', staff.id);
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${staff.name}</td>
                        <td>${staff.username}</td>
                        <td>${staff.phone}</td>
                        <td>${staff.address}</td>
                        <td>${staff.role_name || 'N/A'}</td>
                    `;
                    row.addEventListener('click', () => selectRow(row, staff));
                });
            })
             .catch(error => console.error('Error fetching staff:', error));
    }

    // --- FORM AND TABLE INTERACTION ---
    function selectRow(row, staff) {
        if (selectedRow) {
            selectedRow.classList.remove('selected');
        }
        selectedRow = row;
        selectedRow.classList.add('selected');

        document.getElementById('staffId').value = staff.id;
        document.getElementById('name').value = staff.name;
        document.getElementById('username').value = staff.username;
        document.getElementById('phone').value = staff.phone;
        document.getElementById('address').value = staff.address;
        document.getElementById('role_id').value = staff.role_id;
        document.getElementById('password').value = '';
        document.getElementById('password').placeholder = 'Leave blank to keep unchanged';
    }

    function clearForm() {
        staffForm.reset();
        document.getElementById('staffId').value = '';
        if (selectedRow) {
            selectedRow.classList.remove('selected');
            selectedRow = null;
        }
        document.getElementById('password').placeholder = 'Password is required';
    }

    addBtn.addEventListener('click', clearForm);

    // --- CRUD OPERATIONS ---
    saveBtn.addEventListener('click', function () {
        const formData = new FormData(staffForm);
        const id = document.getElementById('staffId').value;
        formData.append('action', id ? 'update' : 'create');

        fetch('api/staff_api.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            // REPLACED ALERT
            showNotification(data.message, data.status);
            if (data.status === 'success') {
                loadStaff();
                clearForm();
            }
        });
    });

    deleteBtn.addEventListener('click', function () {
        const id = document.getElementById('staffId').value;
        if (!id) {
            showNotification('Please select a staff member to delete.', 'error');
            return;
        }
        if (confirm('Are you sure you want to delete this staff member?')) {
            const formData = new FormData();
            formData.append('action', 'delete');
            formData.append('id', id);

            fetch('api/staff_api.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                // REPLACED ALERT
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    loadStaff();

                    clearForm();
                }
            });
        }
    });
    
    // --- SEARCH FUNCTIONALITY ---
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase();
        const rows = staffTableBody.getElementsByTagName('tr');
        for (let row of rows) {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        }
    });

    // --- INITIALIZE THE PAGE ---
    loadInitialData();
});