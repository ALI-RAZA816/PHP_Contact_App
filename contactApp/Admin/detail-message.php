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
            <div class="col-10 p-5 d-flex flex-column justify-content-between mb-0 vh-100">
                <div class="main-content">
                    <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
                        <div>
                        <h1 class="page-title">Message Details</h1>
                        <p class="page-subtitle">Reviewing inquiry from Jonathan Miller</p>
                        </div>
                        <span class="date-pill"><i class="bi bi-clock-history"></i> OCTOBER 24, 2024</span>
                    </div>
                    <div class="row g-4 detailMessage">
                        <!-- Left column -->
                        <!-- <div class="col-12 col-lg-4">
                            <div class="info-card">
                                <div class="info-icon"><i class="bi bi-person-fill"></i></div>

                                <p class="field-label">Full Name</p>
                                <p class="field-value m-name">Jonathan Miller</p>

                                <p class="field-label">Email Address</p>
                                <p class="field-value m-email contact-line"><i class="bi bi-envelope-fill"></i>j.miller@enterprise-solutions.com</p>

                                <p class="field-label mb-1">Phone Number</p>
                                <p class="field-value m-phone contact-line mb-0"><i class="bi bi-telephone-fill"></i>+1 (555) 012-3456</p>
                            </div>
                        </div> -->

                        <!-- Right column -->
                        <!-- <div class="col-12 col-lg-8">
                            <div class="message-card">
                                <p class="subject-label">Subject Line</p>
                                <h2 class="subject-title">Inquiry regarding Enterprise API integration and tiered pricing models</h2>

                                <hr class="divider">

                                <p class="complete-label">Complete Message</p>
                                <div class="message-body">
                                <p>Dear Support Team,</p>
                                <p>I hope this message finds you well. I am reaching out from Enterprise Solutions to discuss a potential large-scale integration of your ContactHub API into our existing CRM workflow.</p>
                                <p>We are particularly interested in understanding the rate limits for the 'Professional' tier versus the 'Enterprise' tier, and whether there are dedicated account management resources available for organizations managing over 50,000 unique contact touchpoints monthly.</p>
                                <p>Additionally, could you provide some clarification on your data retention policies regarding historical message logs? Our compliance department requires a minimum of 24 months of archived data visibility.</p>
                                <p>I look forward to hearing from your team soon to schedule a brief introductory call. Thank you for your assistance.</p>
                                <p class="mb-0">Best regards,<br><b>Jonathan Miller</b><br>Head of Operations</p>
                                </div>

                                <div class="action-row">
                                <button class="btn btn-back"><i class="bi bi-arrow-left-circle me-1"></i> Back</button>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-archive"><i class="bi bi-box-arrow-in-down me-1"></i> Archive</button>
                                    <button class="btn btn-delete"><i class="bi bi-trash-fill me-1"></i> Delete</button>
                                </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                </div>
                <?php include "footer.php" ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">
        </script>
    <script src='../js/app.js'></script>
</body>
</html>