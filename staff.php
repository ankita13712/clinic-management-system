<?php include 'auth_check.php'; ?>
<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Comprehensive Clinic Management System for managing patients, appointments, and medical records.">

    <title>Clinic Management System - Dashboard</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" media="print" onload="this.media='all'">
    
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"></noscript>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="main-container">
        <?php include 'sidebar.php'; ?>
        <div class="main-content">
            <header>
                <h2>Welcome Administrator</h2>
            </header>
            <div class="page-content">
                <div class="form-container">
                    <h3>Staff Details</h3>
                    <form id="staffForm">
                        <input type="hidden" id="staffId" name="id">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="Password is required">
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone #</label>
<input type="text" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" title="Please enter a 10-digit mobile number.">                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address">
                        </div>
                        <div class="form-group">
                            <label for="role_id">Role</label>
                            <select id="role_id" name="role_id" required>
                                <option value="">Loading Roles...</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="data-container">
                    <div class="controls">
                        <button id="addBtn"><i class="fas fa-plus"></i> ADD</button>
                        <button id="saveBtn"><i class="fas fa-save"></i> SAVE</button>
                        <button id="deleteBtn"><i class="fas fa-trash"></i> DELETE</button>
                        <input type="text" id="searchInput" placeholder="Search...">
                    </div>
                    <div class="table-wrapper">
                        <table id="staffTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Username</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data loads here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/staff.js"></script>
</body>
</html>

