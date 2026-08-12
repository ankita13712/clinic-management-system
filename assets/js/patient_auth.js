document.addEventListener('DOMContentLoaded', function () {
    const registerForm = document.getElementById('registerForm');
    const messageBox = document.getElementById('message');
    const API_URL = 'api/auth_api.php'; // Define the correct API URL once

    // --- HELPER FUNCTION TO DISPLAY MESSAGES ---
    function showMessage(message, type) {
        if (messageBox) {
            messageBox.textContent = message;
            messageBox.className = type; // 'success' or 'error'
            messageBox.style.display = 'block';
        }
    }

    // --- REGISTRATION FORM LOGIC ---
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const formData = new FormData(registerForm);
            formData.append('action', 'register');
            
            // Fetch from the correct API URL
            fetch(API_URL, {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Check if the response is valid JSON before trying to parse it
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                showMessage(data.message, data.status);
                if (data.status === 'success') {
                    setTimeout(() => {
                        window.location.href = 'login.php';
                    }, 2000);
                }
            })
            .catch(error => {
                // This is the line that shows the error in your console
                console.error('Registration error:', error);
                showMessage('A technical error occurred. Please try again later.', 'error');
            });
        });
    }
});