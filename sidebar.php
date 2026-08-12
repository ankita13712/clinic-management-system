<div class="sidebar">
    <div class="logo">
        <i class="fas fa-heartbeat"></i>
        <h2>Clinic MS</h2>
    </div>
    <ul class="nav-links">
        <li>
            <a href="index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="roles.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'roles.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-shield"></i> Roles
            </a>
        </li>
        <li>
            <a href="staff.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'staff.php') ? 'active' : ''; ?>">
                <i class="fas fa-users-cog"></i> Staff
            </a>
        </li>
        <li>
            <a href="patients.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'patients.php') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Patients
            </a>
        </li>
        <li>
            <a href="medicines.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'medicines.php' || basename($_SERVER['PHP_SELF']) == 'medical_management.php') ? 'active' : ''; ?>">
                <i class="fas fa-pills"></i> Medicine
            </a>
        </li>
        <li>
            <a href="symptoms.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'symptoms.php') ? 'active' : ''; ?>">
                <i class="fas fa-head-side-cough"></i> Symptoms
            </a>
        </li>
        <li>
            <a href="diseases.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'diseases.php') ? 'active' : ''; ?>">
                <i class="fas fa-viruses"></i> Disease
            </a>
        </li>
        <li>
            <a href="tests.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'tests.php'  || basename($_SERVER['PHP_SELF']) == 'test.php') ? 'active' : ''; ?>">
                <i class="fas fa-vial"></i> Tests
            </a>
        </li>
        <li>
            <a href="checkup.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'checkup.php') ? 'active' : ''; ?>">
                <i class="fas fa-stethoscope"></i> Check Up
            </a>
        </li>
        <li>
            <a href="payments.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'payments.php') ? 'active' : ''; ?>">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
        </li>
        <li>
            <a href="reports.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'reports.php') ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
        </li>
        <li>
            <a href="#" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault(); // Prevent the link from navigating

            // Confirm before logging out
            if (confirm('Are you sure you want to log out?')) {
                const formData = new FormData();
                formData.append('action', 'logout');

                fetch('api/auth_api.php', { 
                    method: 'POST', 
                    body: formData 
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Redirect to the login page
                        window.location.href = data.redirect;
                    } else {
                        alert('Logout failed. Please try again.');
                    }
                });
            }
        });
    }
});
</script>