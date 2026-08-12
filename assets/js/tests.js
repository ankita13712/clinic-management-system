document.addEventListener('DOMContentLoaded', function() {
    const API_URL = 'api/tests_api.php';
    const testForm = document.getElementById('testForm');
    const testTableBody = document.querySelector('#testsTable tbody');
    const testIdInput = document.getElementById('testId');
    const testNameInput = document.getElementById('testName');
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

    function fetchTests() {
        fetch(`${API_URL}?action=getAll`)
            .then(res => res.json())
            .then(data => {
                testTableBody.innerHTML = '';
                if (data.status === 'success') {
                    data.tests.forEach((test, index) => {
                        const row = testTableBody.insertRow();
                        row.innerHTML = `
                            <td>${index + 1}</td>
                            <td>${test.test_name}</td>
                            <td>
                                <button class="edit-btn" data-id="${test.id}" data-name="${test.test_name}">Edit</button>
                                <button class="delete-btn" data-id="${test.id}">Delete</button>
                            </td>
                        `;
                    });
                }
            });
    }

    testForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(testForm);
        formData.append('action', testIdInput.value ? 'update' : 'create');
        fetch(API_URL, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                showNotification(data.message, data.status);
                if (data.status === 'success') {
                    clearForm();
                    fetchTests();
                }
            });
    });
    
    testTableBody.addEventListener('click', function(e) {
        if (e.target.classList.contains('edit-btn')) {
            testIdInput.value = e.target.dataset.id;
            testNameInput.value = e.target.dataset.name;
        }
        if (e.target.classList.contains('delete-btn')) {
            if (confirm('Are you sure you want to delete this test?')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', e.target.dataset.id);
                fetch(API_URL, { method: 'POST', body: formData })
                    .then(res => res.json())
                    .then(data => {
                        showNotification(data.message, data.status);
                        if(data.status === 'success') fetchTests();
                    });
            }
        }
    });

    function clearForm() {
        testForm.reset();
        testIdInput.value = '';
    }
    
    clearBtn.addEventListener('click', clearForm);
    searchInput.addEventListener('keyup', () => {
        const filter = searchInput.value.toLowerCase();
        testTableBody.querySelectorAll('tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
    });

    fetchTests();
});