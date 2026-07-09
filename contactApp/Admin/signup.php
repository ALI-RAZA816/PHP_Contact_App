<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ContactHub — Create Account</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="./css/style.css" rel="stylesheet">

</head>
<body>

<div class="page-wrap border">
  <div class="signup-card">
    <div class="logo-icon"><i class="bi bi-diagram-3-fill"></i></div>
    <h1 class="brand-title">ContactHub</h1>
    <p class="brand-sub">Join our professional community</p>

    <form>
      <label class="field-label text-dark fw-normal" style="font-size:13px;">Full Name</label>
      <input type="text" class="form-control field-input account-name" placeholder="Alex Johnson">

      <label class="field-label text-dark fw-normal" style="font-size:13px;">Email Address</label>
      <input type="email" class="form-control field-input account-email" placeholder="alex@company.com">

      <label class="field-label text-dark fw-normal" style="font-size:13px;">Password</label>
      <div class="password-wrap">
        <input type="password" class="form-control field-input account-password" value="" placeholder="Password" style="margin-bottom:0;">
        <i class="bi bi-eye toggle-eye"></i>
      </div>
      <button type='button' id='create-account' class="btn mt-2 btn-create">Create Account</button>
      <p class="signin-text">Already have an account? <a href="index.php">Sign In</a></p>
    </form>
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src='../js/app.js'></script>
</body>
</html>