<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign In · ContactHub</title>

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="./css/style.css" />
</head>
<body>
    <div class='d-flex vh-100 justify-content-center align-items-center'>
        <div class="card-signin">
            <div class="logo-icon"><i class="bi bi-diagram-3-fill"></i></div>
            <h1 class="brand-title">ContactHub</h1>
            <p class="brand-sub">Join our professional community</p>
          
            <!-- form -->
            <form novalidate>
    
                <!-- email -->
                <div class="mb-3">
                    <label for="emailInput" class="form-label">Email Address</label>
                    <input type="email" class="form-control loginEmail" id="emailInput" placeholder="name@company.com" value="" />
                </div>
    
                <!-- password -->
                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="passwordInput" class="form-label loginPassword">Password</label>
                    </div>
                    <div class="password-wrap">
                        <input type="password" id='loginPassword' class="form-control field-input account-password" value="" placeholder="Password" style="margin-bottom:0;">
                        <i class="bi bi-eye toggle-eye"></i>
                    </div>
                </div>

                <!-- sign in button -->
                <button type="submit" id='loginAccount' class="btn btn-primary">Sign In</button>
                <p class="signin-text mt-3 mb-0">Don't have an account? <a href="signup.php">Sign Up</a></p>
            </form>
    
            <!-- footer -->
            <div class="mt-4 pt-1 text-center">
                <p class="copyright mb-1">
                    &copy; 2024 ContactHub. All rights reserved.
                </p>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <span class="separator">·</span>
                    <a href="#">Terms of Service</a>
                    <span class="separator">·</span>
                    <a href="#">Legal Notice</a>
                </div>
            </div>
    
        </div>
    </div>

    <!-- Bootstrap JS (optional, but included for any toggles) -->
     <script src='../js/app.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
    </script>
</body>
</html>