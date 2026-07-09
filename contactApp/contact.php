<?php include "header.php" ?>
<!-- ─── CONTACT HERO ─── -->
<section class="contact-hero" style="margin-top: 68px;">
    <div class="container">
        <div class="row g-4 align-items-start">
            <div class="alert alert-success d-none successMessage" role="alert">
                A simple success alert—check it out!
            </div>
            <!-- left: intro + contact info -->
            <div class="col-lg-5">
                <h1>Let's start a conversation.</h1>
                <p class="subhead">
                    We'd love to hear from you. Fill out the form below and we'll get back to
                    you within 24 hours. Our team is here to help you manage your professional
                    networks seamlessly.
                </p>

                <!-- email -->
                <div class="contact-info-card">
                    <div class="label">Email</div>
                    <div class="value">
                        <i class="bi bi-envelope"></i> hello@contacthub.pro
                    </div>
                </div>

                <!-- office -->
                <div class="contact-info-card">
                    <div class="label">Office</div>
                    <div class="value">
                        <i class="bi bi-geo-alt"></i> San Francisco, CA
                    </div>
                </div>
            </div>

            <!-- right: form -->
            <div class="col-lg-7">
                <div class="contact-form-card">
                    <form novalidate>
                        <!-- row: full name + email -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fullName" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="fullName" placeholder="John Doe" value="" />
                                <span class='text-danger error name' style='font-size:14px;text-align:left;'>Field is required</span>
                            </div>
                            <div class="col-md-6">
                                <label for="emailAddress" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="emailAddress" placeholder="john@example.com" value="" />
                                <span class='text-danger error email' style='font-size:14px;text-align:left;'>Field is required</span>
                            </div>
                        </div>
                        
                        <!-- phone -->
                        <div class="mt-3">
                            <label for="phoneNumber" class="form-label">Phone Number (Optional)</label>
                            <input type="tel" class="form-control" id="phoneNumber" placeholder="+1 (555) 000-0000" value="" />
                        </div>

                        <!-- subject -->
                        <div class="mt-3">
                            <label for="subjectSelect" class="form-label">Subject</label>
                            <select class="form-select" id="subjectSelect">
                                <option value="" selected disabled>Select a topic</option>
                                <option value="general">General Inquiry</option>
                                <option value="support">Technical Support</option>
                                <option value="sales">Sales / Partnership</option>
                                <option value="feedback">Feedback</option>
                                <option value="other">Other</option>
                            </select>
                            <span class='text-danger error role' style='font-size:14px;text-align:left;'>Field is required</span>
                        </div>
                        
                        <!-- message -->
                        <div class="mt-3">
                            <label for="messageText" class="form-label">Message</label>
                            <textarea class="form-control" id="messageText" placeholder="How can we help you today?"></textarea>
                            <span class='text-danger error message' style='font-size:14px;text-align:left;'>Field is required</span>
                        </div>

                        <!-- buttons -->
                        <div class="row g-3 mt-2">
                            <div class="col-sm-7">
                                <button id="submitbtn" type="submit" class="btn-submit">
                                    <i class="bi bi-send me-1"></i> Submit Message
                                </button>
                            </div>
                            <div class="col-sm-5">
                                <button type="reset" class="btn-reset">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Form
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include "footer.php" ?>