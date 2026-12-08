<?php
ob_start();
?>

<section class="page-hero">
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <span class="page-hero-kicker">
                <i class="bi bi-hospital-fill"></i> Friends X-Ray Centre
            </span>
            <h1>Contact Us</h1>
            <p class="page-hero-subtitle">
                Get in touch with Friends X-Ray Centre in Shakurpur, New Delhi,
                for appointments, test enquiries, and help with your reports.
            </p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb page-breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

<main>
    <section class="section-pad bg-light-fx">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="contact-card">
                        <h2 class="h4 mb-3">Friends X- Ray Center Diagnostic & Imaging</h2>
                        <p class="mb-4">Friends X-Ray Centre – Diagnostics &amp; Imaging</p>

                        <div class="d-flex gap-3 mb-3">
                            <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
                            <div>
                                <strong class="d-block text-dark">Address</strong>
                                <p class="mb-0">
                                    Yadav Market, WZ 2, Road No. 43,<br>
                                    Shakurpur Village, Shakurpur,<br>
                                    New Delhi, Delhi – 110034   
                                </p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <i class="bi bi-telephone-fill text-primary fs-5"></i>
                            <div>
                                <strong class="d-block text-dark">Phone</strong>
                                <a href="tel:+919810533520" class="fw-semibold fs-5">+91 98105 33520</a>
                            </div>
                        </div>

                        <a href="https://maps.app.goo.gl/RJXuGxUz1ohsRw5S9"
                            target="_blank" rel="noopener noreferrer" class="btn-fx btn-fx-outline w-100 mb-4">
                            <i class="bi bi-map"></i> Get Directions
                        </a>

                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden border">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3500.149289284701!2d77.1416875!3d28.685180499999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d03b7f9e753b9%3A0x53dfa19e0cadfc12!2sFriends%20X-%20Ray%20Center%20Diagnostic%20%26%20Imaging!5e0!3m2!1sen!2sin!4v1796715802254!5m2!1sen!2sin"
                                loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7" data-aos="fade-left">
                    <div class="contact-card">
                        <h2 class="h4 mb-2">Send a Message or Enquiry</h2>
                        <p class="small text-muted mb-4">Complete the form below or call <a href="tel:+919810533520">+91
                                98105 33520</a>.</p>

                        <form class="needs-validation-fx" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactName" class="form-label fw-medium">Full Name *</label>
                                    <input type="text" class="form-control" id="contactName" required
                                        placeholder="Enter your full name">
                                    <div class="invalid-feedback">Please enter your full name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactPhone" class="form-label fw-medium">Phone Number *</label>
                                    <input type="tel" class="form-control" id="contactPhone" required
                                        placeholder="+91 98105 33520">
                                    <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label fw-medium">Email Address</label>
                                    <input type="email" class="form-control" id="contactEmail"
                                        placeholder="name@example.com">
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactService" class="form-label fw-medium">Select Diagnostic Service
                                        *</label>
                                    <select class="form-select" id="contactService" required>
                                        <option value="" selected disabled>Choose a service...</option>
                                        <option value="X-Ray">X-Ray (Proposed Category)</option>
                                        <option value="Ultrasound">Ultrasound (Proposed Category)</option>
                                        <option value="CT Scan">CT Scan (Proposed Category)</option>
                                        <option value="MRI">MRI (Proposed Category)</option>
                                        <option value="Pathology">Pathology (Proposed Category)</option>
                                        <option value="ECG">ECG (Proposed Category)</option>
                                        <option value="Digital Imaging">Digital Imaging (Proposed Category)</option>
                                        <option value="Health Checkups">Health Checkups (Proposed Category)</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a diagnostic service.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactDate" class="form-label fw-medium">Preferred Date *</label>
                                    <input type="date" class="form-control" id="contactDate" required>
                                    <div class="invalid-feedback">Please select a preferred date.</div>
                                </div>
                                <div class="col-12">
                                    <label for="contactMessage" class="form-label fw-medium">Message</label>
                                    <textarea class="form-control" id="contactMessage" rows="4"
                                        placeholder="Write your message..."></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-fx btn-fx-primary">
                                        <i class="bi bi-send"></i> Submit Enquiry
                                    </button>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0 d-none form-integration-notice" role="alert">
                                <strong>Validation Passed — Backend Integration Required:</strong> Connect a backend
                                endpoint or email API to process live form submissions, or call <a
                                    href="tel:+919810533520" class="alert-link">+91 98105 33520</a> for direct
                                assistance.
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>





<?php
$content = ob_get_clean();
require 'layout.php';
?>