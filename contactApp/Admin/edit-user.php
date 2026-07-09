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
            <div class="col-2 vh-100 p-0">
                <?php include "sidebar.php" ?>
            </div>
                <div class="col-10 p-4 d-flex flex-column justify-content-between mb-0 vh-100">
                    <div class="main-content editUser"></div>
                    <?php include "footer.php" ?>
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