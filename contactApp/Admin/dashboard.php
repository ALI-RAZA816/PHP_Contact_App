<?php 

    // session_start();
    // if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin'){
    //     header('Location: http://localhost/contactApp/Admin/index.php');
    //     die();
    // }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard· ContactHub</title>

    <!-- Bootstrap 5 + Icons -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="./css/style.css" />
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-2 border vh-100 p-0">
                <?php include "sidebar.php" ?>
            </div>
            <div class="col-10 px-0 d-flex flex-column justify-content-between mb-0 vh-100">
                <div class='p-5'>
                    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                        <div>
                            <h1 class="page-title">Message Center</h1>
                            <p class="page-subtitle">Manage and respond to all incoming communications.</p>
                        </div>
                    </div>
                    <div class="table-card">
                        <div class="d-flex gap-3 flex-wrap">
                            <div class="search-input-wrap">
                                <i class="bi bi-search"></i>
                                <input type="text" class="form-control search-input" placeholder="Search by name, email or subject...">
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="msg-table">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Sender</th>
                                    <th>Contact Info</th>
                                    <th>Subject</th>
                                    <th>Message Preview</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                                </thead>
                                <tbody id='tbody'>
                               
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php include "footer.php" ?>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS (optional, but included for any toggles) -->
    <script src="../js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>