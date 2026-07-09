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
            <div class="col-10 px-0 d-flex flex-column justify-content-between mb-0 vh-100">
                <div class='p-5'>
                    <!-- Main content -->
                    <div class="main-content w-100">

                    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                        <div>
                        <h1 class="page-title">Settings</h1>
                        <p class="page-subtitle">Manage your system preferences, security, and notification triggers.</p>
                        </div>
                        <div class="d-flex gap-2">
                        <button class="btn btn-discard">Discard Changes</button>
                        <button class="btn btn-save">Save All Changes</button>
                        </div>
                    </div>
                    <div class="row g-4">
                        <!-- Right content -->
                        <div class="col-12 col-lg-9">

                        <!-- General Settings -->
                        <div class="section-card">
                            <div class="section-header">
                            <div class="icon-box icon-blue"><i class="bi bi-sliders"></i></div>
                            <h2 class="section-title">General Settings</h2>
                            </div>
                            <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">Site Name</label>
                                <input type="text" class="form-control form-control-custom" value="ContactHub">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Timezone</label>
                                <select class="form-select form-control-custom">
                                <option>PST (Pacific Standard Time)</option>
                                <option>EST (Eastern Standard Time)</option>
                                <option>UTC</option>
                                </select>
                            </div>
                            </div>
                            <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label-custom">Public Support Email</label>
                                <input type="email" class="form-control form-control-custom" value="support@contacthub.com">
                            </div>
                            </div>
                        </div>

                        <!-- Notification Preferences -->
                        <div class="section-card">
                            <div class="section-header">
                            <div class="icon-box icon-orange"><i class="bi bi-bell-fill"></i></div>
                            <h2 class="section-title">Notification Preferences</h2>
                            </div>

                            <div class="notif-row">
                            <div>
                                <p class="notif-title">New Message Alerts</p>
                                <p class="notif-desc">Receive email notifications when a customer sends a new message.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                            </div>

                            <div class="notif-row">
                            <div>
                                <p class="notif-title">System Reports</p>
                                <p class="notif-desc">Weekly summary reports of traffic and conversion metrics.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox">
                            </div>
                            </div>

                            <div class="notif-row">
                            <div>
                                <p class="notif-title">Security Alerts</p>
                                <p class="notif-desc">Immediate alerts for failed login attempts or new device connections.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" checked>
                            </div>
                            </div>
                        </div>

                        <!-- Account Management -->
                        <div class="section-card">
                            <div class="section-header">
                            <div class="icon-box icon-gray"><i class="bi bi-person-fill"></i></div>
                            <h2 class="section-title">Account Management</h2>
                            </div>

                            <div class="d-flex align-items-center gap-4 flex-wrap mb-4">
                            <div class="avatar-wrap">
                                <img src="https://i.pravatar.cc/150?img=12" alt="Admin User">
                                <div class="avatar-cam"><i class="bi bi-camera-fill"></i></div>
                            </div>
                            <div class="row g-3 flex-grow-1">
                                <div class="col-md-6">
                                <label class="form-label-custom">Display Name</label>
                                <input type="text" class="form-control form-control-custom" value="Admin User">
                                </div>
                                <div class="col-md-6">
                                <label class="form-label-custom">Email Address</label>
                                <input type="email" class="form-control form-control-custom" value="admin@contacthub.com">
                                </div>
                            </div>
                            </div>

                            <hr class="divider">

                            <p class="security-label mb-3">Security Update</p>
                            <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label-custom">New Password</label>
                                <input type="password" class="form-control form-control-custom" value="password">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-custom">Confirm Password</label>
                                <input type="password" class="form-control form-control-custom" value="password">
                            </div>
                            </div>
                        </div>

                        </div>
                    </div>
                    </div>
                </div>
                <?php include "footer.php" ?>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS (optional, but included for any toggles) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>