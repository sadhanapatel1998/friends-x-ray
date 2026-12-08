  <!-- Sticky Overlay Header (Transparent over Hero, Solid White when Sticky) -->
  <header id="siteHeader" class="site-header header-friends-overlay">
    <nav class="navbar navbar-expand-xl py-2">
      <div class="container">
        <a class="navbar-brand navbar-brand-fx" href="index.php">
          <img src="assets/images/logo/logo.png" alt="Friends X-Ray Centre Logo" class="header-logo">
        </a>

        <button class="navbar-toggler friends-mobile-toggle border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar" aria-label="Open navigation menu">
          <i class="bi bi-list fs-4"></i>
        </button>

        <div class="offcanvas-xl offcanvas-start offcanvas-fx flex-grow-1" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
          <div class="offcanvas-header d-xl-none border-0 pb-2">
            <div class="d-flex align-items-center" id="mobileSidebarLabel">
              <img src="assets/images/logo/logo.png" alt="Friends X-Ray Centre Logo" class="header-logo">
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" data-bs-target="#mobileSidebar" aria-label="Close"></button>
          </div>

          <div class="offcanvas-body d-flex flex-column flex-xl-row align-items-xl-center justify-content-xl-between pt-2 pt-xl-0">
            <div class="friends-nav-pill mx-xl-auto mb-3 mb-xl-0">
              <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle d-flex align-items-center justify-content-between" href="services.php" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span>Services</span>
                    <span class="mobile-plus-box d-xl-none"><i class="bi bi-plus"></i></span>
                  </a>
                  <ul class="dropdown-menu">
                    <li><a class="dropdown-item fw-semibold" href="services.php">All Services</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="x-ray.php">X-Ray</a></li>
                    <li><a class="dropdown-item" href="ultrasound.php">Ultrasound</a></li>
                    <li><a class="dropdown-item" href="ct-scan.php">CT Scan</a></li>
                    <li><a class="dropdown-item" href="mri.php">MRI</a></li>
                    <li><a class="dropdown-item" href="pathology.php">Pathology</a></li>
                    <li><a class="dropdown-item" href="ecg.php">ECG</a></li>
                    <li><a class="dropdown-item" href="digital-imaging.php">Digital Imaging</a></li>
                    <li><a class="dropdown-item" href="health-checkups.php">Health Checkups</a></li>
                  </ul>
                </li>
                <li class="nav-item"><a class="nav-link" href="accreditations.php">Accreditations</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
              </ul>
            </div>

            <div class="d-flex flex-column flex-xl-row align-items-stretch align-items-xl-center gap-3 mt-auto mt-xl-0 pt-3 pt-xl-0  flex-shrink-0">
              <a href="tel:+919810533520" class="header-phone-link d-xl-none d-xxl-inline-flex">
                <i class="bi bi-telephone-fill"></i>
                <span>+91 98105 33520</span>
              </a>
              <a href="contact.php" class="btn-fx btn-fx-teal">
                Get Appointment
              </a>
            </div>
          </div>
        </div>
      </div>
    </nav>
  </header>
