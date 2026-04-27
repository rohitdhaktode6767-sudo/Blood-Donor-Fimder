// ============================================================
// script.js - Client-Side Validation & Interactivity
// ============================================================
// Handles form validation for donor registration and search,
// plus UI interactions like animations and contact modals.
// ============================================================

/**
 * Validate the Donor Registration Form
 * Checks all required fields and shows error messages.
 * @returns {boolean} true if form is valid, false otherwise
 */
function validateRegistrationForm() {
  // Get all form field values
  const name     = document.getElementById('name').value.trim();
  const age      = document.getElementById('age').value.trim();
  const gender   = document.getElementById('gender').value;
  const blood    = document.getElementById('blood_group').value;
  const phone    = document.getElementById('phone').value.trim();
  const email    = document.getElementById('email').value.trim();
  const location = document.getElementById('location').value.trim();

  // Array to collect error messages
  let errors = [];

  // --- Name validation ---
  if (name === '') {
    errors.push('Full Name is required.');
  } else if (name.length < 2) {
    errors.push('Name must be at least 2 characters.');
  }

  // --- Age validation ---
  if (age === '') {
    errors.push('Age is required.');
  } else if (isNaN(age) || parseInt(age) < 18 || parseInt(age) > 65) {
    errors.push('Age must be a number between 18 and 65.');
  }

  // --- Gender validation ---
  if (gender === '') {
    errors.push('Please select your gender.');
  }

  // --- Blood Group validation ---
  if (blood === '') {
    errors.push('Please select your blood group.');
  }

  // --- Phone validation ---
  const phoneRegex = /^[0-9]{10}$/;
  if (phone === '') {
    errors.push('Phone number is required.');
  } else if (!phoneRegex.test(phone)) {
    errors.push('Phone number must be exactly 10 digits.');
  }

  // --- Email validation ---
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  if (email === '') {
    errors.push('Email is required.');
  } else if (!emailRegex.test(email)) {
    errors.push('Please enter a valid email address.');
  }

  // --- Location validation ---
  if (location === '') {
    errors.push('Location (City/Area) is required.');
  }

  // Show errors or allow submission
  const errorDiv = document.getElementById('form-errors');
  if (errors.length > 0) {
    errorDiv.innerHTML = '<div class="alert-custom-error">' +
      '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
      '<strong>Please fix the following:</strong><ul class="mb-0 mt-2">' +
      errors.map(e => '<li>' + e + '</li>').join('') +
      '</ul></div>';
    errorDiv.style.display = 'block';
    // Scroll to errors
    errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    return false; // Prevent form submission
  }

  // No errors — allow submission
  errorDiv.style.display = 'none';
  return true;
}

/**
 * Validate the Search Form
 * At least one search criterion should be provided.
 * @returns {boolean} true if form is valid
 */
function validateSearchForm() {
  const blood    = document.getElementById('search_blood').value;
  const location = document.getElementById('search_location').value.trim();

  if (blood === '' && location === '') {
    const errorDiv = document.getElementById('search-errors');
    errorDiv.innerHTML = '<div class="alert-custom-error">' +
      '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
      'Please select a blood group or enter a location to search.</div>';
    errorDiv.style.display = 'block';
    return false;
  }

  return true;
}

/**
 * Show Contact Modal with donor info
 * Populates and opens a Bootstrap modal with donor details.
 */
function showContactModal(name, phone, email, bloodGroup) {
  document.getElementById('modal-donor-name').textContent = name;
  document.getElementById('modal-donor-phone').textContent = phone;
  document.getElementById('modal-donor-phone').href = 'tel:' + phone;
  document.getElementById('modal-donor-email').textContent = email;
  document.getElementById('modal-donor-email').href = 'mailto:' + email;
  document.getElementById('modal-donor-blood').textContent = bloodGroup;

  // Open the Bootstrap modal
  const modal = new bootstrap.Modal(document.getElementById('contactModal'));
  modal.show();
}

/**
 * Auto-dismiss success alerts after 5 seconds
 */
document.addEventListener('DOMContentLoaded', function() {
  const successAlert = document.querySelector('.alert-custom-success');
  if (successAlert) {
    setTimeout(function() {
      successAlert.style.transition = 'opacity 0.5s ease';
      successAlert.style.opacity = '0';
      setTimeout(function() {
        successAlert.style.display = 'none';
      }, 500);
    }, 5000);
  }

  // Add fade-in animation to elements with .animate-on-scroll class
  const observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.animate-on-scroll').forEach(function(el) {
    observer.observe(el);
  });
});
