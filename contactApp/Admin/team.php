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
            <div class="col-2 vh-100 p-0"><?php include "sidebar.php" ?></div>
            <div class="col-10 px-0 d-flex justify-content-between flex-column">   
                <div class="p-5 layout">
                    <!-- Main content -->
                    <div class="main-content w-100">
                        <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                            <div>
                                <h1 class="page-title">Team Management</h1>
                                <p class="page-subtitle">Manage your organization's members and their access permissions.</p>
                            </div>
                        </div>
                        <!-- Filter bar -->
                        <div class="filter-card">
                            <div class="search-input-wrap">
                                <i class="bi bi-search"></i>
                                <input type="text" class="form-control search-input user-search" placeholder="Search by name or email...">
                            </div>
                        </div>
                        <!-- Table -->
                        <div class="table-card">
                            <div class="table-responsive">
                                <table class="team-table">
                                <thead>
                                    <tr>
                                    <th>Member</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Join</th>
                                    <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id='userOutput'>
                                    <!-- <tr>
                                        <td>
                                            <div class="member-wrap">
                                            <img src="https://i.pravatar.cc/100?img=32" alt="Elena Rodriguez">
                                            <div>
                                                <p class="member-name">Elena Rodriguez</p>
                                                <p class="member-email mb-0">elena.r@contacthub.io</p>
                                            </div>
                                            </div>
                                        </td>
                                        <td><span class="role-badge role-member">MEMBER</span></td>
                                        <td class="status-suspended"><span class="status-dot dot-red"></span>Suspended</td>
                                      <td class="actions-cell"><a href="edit-user.php"><i class="fa-regular text-primary fa-eye me-3"></i></a><i class="fa-regular fa-trash-can text-danger"></i></td>
                                    </tr> -->
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include "footer.php" ?>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS (optional, but included for any toggles) -->
     <script src='../js/app.js'></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>