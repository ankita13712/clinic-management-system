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
                <div class="form-container" style="width: 350px;">
                    <h3>Disease Details</h3>
                    <form id="diseaseForm">
                        <input type="hidden" id="diseaseId" name="id">
                        <div class="form-group">
                            <label for="disease_name">Disease Name</label>
                            <input type="text" id="disease_name" name="disease_name" required>
                        </div>
                    </form>
                </div>
                <div class="data-container">
                    <div class="controls">
                        <button id="addBtn"><i class="fas fa-plus"></i> ADD</button>
                        <button id="saveBtn"><i class="fas fa-save"></i> SAVE</button>
                        <button id="deleteBtn"><i class="fas fa-trash"></i> DELETE</button>
                        <input type="text" id="searchInput" placeholder="Search Diseases...">
                    </div>
                    <div class="table-wrapper">
                        <table id="diseaseTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Disease</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Data will be loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/js/diseases.js"></script>
</body>
</html>

