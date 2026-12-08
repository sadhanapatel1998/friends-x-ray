/**
 * Friends X-Ray Centre – Diagnostics & Imaging
 * Main JavaScript (ES6+)
 */

document.addEventListener('DOMContentLoaded', () => {
  initStickyHeader();
  initBackToTop();
  initAOS();
  initSwiperCarousels();
  initHeroTypedTitle();
  initGLightbox();
  initCounters();
  initFormValidation();
  initServiceDetails();
});

/**
 * Sticky Header on Scroll
 */
function initStickyHeader() {
  const header = document.getElementById('siteHeader');
  if (!header) return;
  const nav = header.querySelector('.navbar');

  const toggleSticky = () => {
    if (window.scrollY > 48) {
      header.classList.add('is-sticky');
      if (nav) {
        nav.classList.remove('py-2');
        nav.classList.add('py-0');
      }
    } else {
      header.classList.remove('is-sticky');
      if (nav) {
        nav.classList.remove('py-0');
        nav.classList.add('py-2');
      }
    }
  };

  window.addEventListener('scroll', toggleSticky, { passive: true });
  toggleSticky();
}

/**
 * Back to Top Button
 */
function initBackToTop() {
  const btn = document.getElementById('backToTopBtn');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    if (window.scrollY > 360) {
      btn.classList.add('show');
    } else {
      btn.classList.remove('show');
    }
  }, { passive: true });

  btn.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

/**
 * Initialize AOS (Animate On Scroll)
 */
function initAOS() {
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 700,
      easing: 'ease-out-cubic',
      once: true,
      offset: 60
    });
  }
}

/**
 * Initialize Swiper.js Sliders
 */
function initSwiperCarousels() {
  if (typeof Swiper === 'undefined') return;

  const heroEl = document.querySelector('.hero-banner-swiper');
  if (heroEl) {
    new Swiper(heroEl, {
      slidesPerView: 1,
      loop: true,
      effect: 'fade',
      fadeEffect: { crossFade: true },
      speed: 900,
      autoplay: {
        delay: 4800,
        disableOnInteraction: false
      },
      pagination: {
        el: '.hero-banner-pagination',
        clickable: true
      },
      navigation: {
        nextEl: '.hero-banner-next',
        prevEl: '.hero-banner-prev'
      }
    });
  }

  const servicesEl = document.querySelector('.services-swiper');
  if (servicesEl) {
    new Swiper(servicesEl, {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: false,
      pagination: {
        el: '.services-pagination',
        clickable: true
      },
      navigation: {
        nextEl: '.services-next',
        prevEl: '.services-prev'
      },
      breakpoints: {
        576: { slidesPerView: 1 },
        768: { slidesPerView: 2 },
        1200: { slidesPerView: 3 }
      }
    });
  }

  const testimonialsEl = document.querySelector('.testimonials-swiper');
  if (testimonialsEl) {
    new Swiper(testimonialsEl, {
      slidesPerView: 1,
      spaceBetween: 24,
      pagination: {
        el: '.testimonials-pagination',
        clickable: true
      },
      breakpoints: {
        768: { slidesPerView: 2 },
        1200: { slidesPerView: 3 }
      }
    });
  }
}

/**
 * Typewriter + Delete Rotating Hero Headings
 */
function initHeroTypedTitle() {
  const titleEl = document.querySelector('.friends-hero-title[data-typed-headings]');
  if (!titleEl) return;

  const textEl = titleEl.querySelector('.hero-typed-text');
  if (!textEl) return;

  let headings = [];
  try {
    headings = JSON.parse(titleEl.dataset.typedHeadings);
  } catch (e) {
    return;
  }
  if (!Array.isArray(headings) || headings.length === 0) return;

  let headingIdx = 0;
  let charIdx = headings[0].length;
  let isDeleting = true;

  const renderText = (str) => {
    textEl.innerHTML = str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/\n/g, '<br>');
  };

  const tick = () => {
    const current = headings[headingIdx];
    let delay = isDeleting ? 55 : 95;

    if (isDeleting) {
      charIdx = Math.max(0, charIdx - 1);
      renderText(current.slice(0, charIdx));

      if (charIdx === 0) {
        isDeleting = false;
        headingIdx = (headingIdx + 1) % headings.length;
        delay = 600;
      }
    } else {
      charIdx = Math.min(current.length, charIdx + 1);
      renderText(current.slice(0, charIdx));

      if (charIdx === current.length) {
        isDeleting = true;
        delay = 2800;
      }
    }

    setTimeout(tick, delay);
  };

  setTimeout(tick, 2800);
}

/**
 * Initialize GLightbox for Image Gallery
 */
function initGLightbox() {
  if (typeof GLightbox !== 'undefined') {
    GLightbox({
      selector: '.glightbox',
      touchNavigation: true,
      loop: true
    });
  }
}

/**
 * Animated Counters (Only for verified/client-provided figures with [data-counter])
 */
function initCounters() {
  const counters = document.querySelectorAll('[data-counter]');
  if (!counters.length) return;

  const animateCounter = (el) => {
    const target = parseFloat(el.dataset.counter);
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const duration = 1200;
    const startTime = performance.now();

    const step = (now) => {
      const progress = Math.min((now - startTime) / duration, 1);
      const current = target * (1 - Math.pow(1 - progress, 3));
      el.textContent = decimals > 0 ? current.toFixed(decimals) : Math.round(current).toString();
      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = decimals > 0 ? target.toFixed(decimals) : target.toString();
      }
    };

    requestAnimationFrame(step);
  };

  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });

    counters.forEach((c) => observer.observe(c));
  } else {
    counters.forEach(animateCounter);
  }
}

/**
 * Strong Client-Side Validation & PHP Backend Integration
 */
function initFormValidation() {
  const forms = document.querySelectorAll('.needs-validation-fx');
  if (!forms.length) return;

  const validateField = (input) => {
    const nameAttr = input.getAttribute('name') || '';
    const val = input.value.trim();

    if (nameAttr === 'name' || input.id.toLowerCase().includes('name')) {
      if (!/^[a-zA-Z\s.'-]{2,80}$/.test(val)) {
        input.setCustomValidity('Please enter a valid full name (2–80 letters only).');
        return false;
      }
      input.setCustomValidity('');
      return true;
    }

    if (input.type === 'tel' || nameAttr === 'phone') {
      let digits = val.replace(/\D/g, '');
      if (digits.length === 12 && digits.startsWith('91')) digits = digits.slice(2);
      else if (digits.length === 11 && digits.startsWith('0')) digits = digits.slice(1);

      if (!/^[6-9]\d{9}$/.test(digits) || /^(\d)\1{9}$/.test(digits)) {
        input.setCustomValidity('Please enter a valid 10-digit mobile number starting with 6–9.');
        return false;
      }
      input.setCustomValidity('');
      return true;
    }

    if (input.type === 'email' || nameAttr === 'email') {
      if (val === '' && !input.required) {
        input.setCustomValidity('');
        return true;
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
        input.setCustomValidity('Please enter a valid email address.');
        return false;
      }
      input.setCustomValidity('');
      return true;
    }

    input.setCustomValidity('');
    return input.checkValidity();
  };

  forms.forEach((form) => {
    const inputs = form.querySelectorAll('input:not([type="hidden"]), select, textarea');
    inputs.forEach((el) => {
      el.addEventListener('input', () => validateField(el));
      el.addEventListener('change', () => validateField(el));
    });

    form.addEventListener('submit', async (event) => {
      event.preventDefault();
      event.stopPropagation();

      inputs.forEach((el) => validateField(el));
      form.classList.add('was-validated');

      if (!form.checkValidity()) return;

      const noticeBox = form.querySelector('.form-integration-notice');
      const formData = new FormData(form);
      const actionUrl = form.getAttribute('action');

      const nameVal = (formData.get('name') || '').toString().trim();
      const phoneVal = (formData.get('phone') || '').toString().trim();
      const emailVal = (formData.get('email') || '').toString().trim();
      const serviceVal = (formData.get('service') || '').toString().trim();
      const messageVal = (formData.get('message') || '').toString().trim();
      const formType = (formData.get('form_type') || 'contact').toString().trim();

      const lines = [
        formType === 'callback'
          ? 'Hello Friends X-Ray Centre, please call me back:'
          : 'Hello Friends X-Ray Centre, I have a diagnostic enquiry:',
        `Name: ${nameVal}`,
        `Phone: ${phoneVal}`
      ];
      if (emailVal) lines.push(`Email: ${emailVal}`);
      if (serviceVal) lines.push(`Service: ${serviceVal}`);
      if (messageVal) lines.push(`Message: ${messageVal}`);

      const waUrl = `https://wa.me/919810533520?text=${encodeURIComponent(lines.join('\n'))}`;

      // Save enquiry to PHP backend without blocking the synchronous WhatsApp redirect
      if (actionUrl) {
        fetch(actionUrl, {
          method: 'POST',
          body: formData,
          keepalive: true
        }).catch(() => {});
      }

      if (noticeBox) {
        noticeBox.className = 'alert alert-success mt-3 mb-0 form-integration-notice';
        noticeBox.innerHTML = `Redirecting to WhatsApp... If it does not open automatically, <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="alert-link">click here to send on WhatsApp</a>.`;
        noticeBox.classList.remove('d-none');
      }

      const waWin = window.open(waUrl, '_blank');
      if (waWin) {
        waWin.opener = null;
      } else {
        window.location.href = waUrl;
      }

      form.reset();
      form.classList.remove('was-validated');
    });
  });
}

/**
 * Dynamic Service Details Helper (for service-details.html?service=...)
 */
function initServiceDetails() {
  const titleEl = document.getElementById('serviceDetailTitle');
  if (!titleEl) return;

  const params = new URLSearchParams(window.location.search);
  const serviceKey = (params.get('service') || 'x-ray').toLowerCase();

  const serviceCatalog = {
    'x-ray': {
      title: 'Digital X-Ray Imaging',
      category: 'Proposed Diagnostic Category',
      summary: 'High-clarity radiographic imaging designed to support accurate skeletal, chest, and general diagnostic evaluation.',
      prep: 'Wear comfortable clothing without metal zippers or jewellery over the examination area. Inform staff if you may be pregnant.'
    },
    'ultrasound': {
      title: 'Ultrasound & Sonography',
      category: 'Proposed Diagnostic Category',
      summary: 'Non-invasive sound-wave imaging for abdominal, pelvic, and soft-tissue diagnostic assessments.',
      prep: 'Preparation depends on the scan type (for example, fasting or a full bladder). Specific instructions are shared upon appointment confirmation.'
    },
    'ct-scan': {
      title: 'CT Scan Services',
      category: 'Proposed Diagnostic Category',
      summary: 'Cross-sectional computed tomography imaging to assist clinicians in detailed internal evaluation.',
      prep: 'Certain contrast-enhanced scans may require recent kidney function tests and fasting. Please confirm requirements when booking.'
    },
    'mri': {
      title: 'MRI Diagnostics',
      category: 'Proposed Diagnostic Category',
      summary: 'Magnetic resonance imaging for detailed soft-tissue, neurological, and musculoskeletal assessment.',
      prep: 'All metallic objects must be removed prior to entry. Inform our team about any implants, pacemakers, or medical devices.'
    },
    'pathology': {
      title: 'Clinical Pathology Laboratory',
      category: 'Proposed Diagnostic Category',
      summary: 'Laboratory testing and sample analysis conducted under quality-focused diagnostic protocols.',
      prep: 'Some blood tests require 8–12 hours of overnight fasting. Confirm fasting guidelines with our desk prior to your visit.'
    },
    'ecg': {
      title: 'ECG (Electrocardiogram)',
      category: 'Proposed Diagnostic Category',
      summary: 'Quick, painless cardiac rhythm recording to support heart health evaluation.',
      prep: 'No special fasting is typically required. Avoid applying oily lotions on the chest before the test.'
    },
    'digital-imaging': {
      title: 'Digital Imaging Solutions',
      category: 'Proposed Diagnostic Category',
      summary: 'Modern digital diagnostic capture supporting clear visualization and streamlined report sharing.',
      prep: 'Bring any previous imaging films or physician prescriptions for accurate clinical comparison.'
    },
    'health-checkups': {
      title: 'Preventive Health Checkups',
      category: 'Proposed Diagnostic Category',
      summary: 'Structured preventive screening packages tailored for routine wellness monitoring.',
      prep: 'Overnight fasting may be advised depending on the selected package. Enquire with our team for package specifics.'
    }
  };

  const data = serviceCatalog[serviceKey] || serviceCatalog['x-ray'];
  titleEl.textContent = data.title;
  const catEl = document.getElementById('serviceDetailCategory');
  const sumEl = document.getElementById('serviceDetailSummary');
  const prepEl = document.getElementById('serviceDetailPrep');
  const crumbEl = document.getElementById('serviceDetailBreadcrumb');

  if (catEl) catEl.textContent = data.category;
  if (sumEl) sumEl.textContent = data.summary;
  if (prepEl) prepEl.textContent = data.prep;
  if (crumbEl) crumbEl.textContent = data.title;
}
