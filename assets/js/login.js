document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    const messageDiv = document.getElementById('message');

    loginForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(loginForm);
        formData.append('action', 'login');

        fetch('api/auth_api.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            messageDiv.style.display = 'block';
            messageDiv.textContent = data.message;
            if (data.status === 'success') {
                messageDiv.className = 'success';
                // Redirect to the URL provided by the server
                window.location.href = data.redirect;
            } else {
                messageDiv.className = 'error';
            }
        })
        .catch(error => {
            messageDiv.style.display = 'block';
            messageDiv.textContent = 'An error occurred. Please try again.';
            messageDiv.className = 'error';
            console.error('Login Error:', error);
        });
    });
});