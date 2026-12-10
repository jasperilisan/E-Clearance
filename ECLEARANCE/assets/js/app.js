const toast = document.getElementById('toast');

function showToast(message) {
  if (!toast) return;
  toast.textContent = message;
  toast.classList.add('show');
  clearTimeout(window.__toastTimer);
  window.__toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
}

document.querySelectorAll('.password-toggle').forEach((button) => {
  button.addEventListener('click', () => {
    const input = button.parentElement.querySelector('input');
    if (!input) return;
    const showing = input.type === 'text';
    input.type = showing ? 'password' : 'text';
    button.textContent = showing ? 'Show' : 'Hide';
  });
});

document.querySelectorAll('[data-toast]').forEach((element) => {
  element.addEventListener('click', (event) => {
    if (element.tagName === 'A' && element.getAttribute('href') === '#') event.preventDefault();
    showToast(element.dataset.toast);
  });
});

const forgotPasswordDialog = document.getElementById('forgot-password-dialog');
if (forgotPasswordDialog) {
  document.querySelectorAll('.forgot-password-trigger').forEach((button) => {
    button.addEventListener('click', () => {
      forgotPasswordDialog.showModal();
      forgotPasswordDialog.querySelector('#reset-email').focus();
    });
  });

  document.querySelectorAll('[data-close-forgot-password]').forEach((button) => {
    button.addEventListener('click', () => forgotPasswordDialog.close());
  });

  forgotPasswordDialog.addEventListener('click', (event) => {
    if (event.target === forgotPasswordDialog) forgotPasswordDialog.close();
  });

  document.getElementById('forgot-password-form').addEventListener('submit', (event) => {
    event.preventDefault();
    showToast('OTP sending is not connected in this demo.');
  });
}

document.querySelectorAll('.demo-form').forEach((form) => {
  form.addEventListener('submit', (event) => {
    event.preventDefault();

    const submitButton = form.querySelector('button[type="submit"]');
    const userTypeInput = form.querySelector('[name="user_type"]:checked') || form.querySelector('[name="user_type"]');
    const role = userTypeInput ? userTypeInput.value : 'student';
    const destinations = {
      admin: 'admin_dashboard.php',
      officer: 'staff_dashboard.php?role=officer',
      faculty: 'staff_dashboard.php?role=faculty',
    };
    const redirect = destinations[role] || form.dataset.redirect || 'dashboard.php';
    if (submitButton) {
      submitButton.disabled = true;
      submitButton.dataset.originalText = submitButton.innerHTML;
      submitButton.innerHTML = 'Opening demo…';
    }

    setTimeout(() => {
      window.location.href = redirect;
    }, 550);
  });
});

const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');
if (menuToggle && sidebar) {
  menuToggle.addEventListener('click', () => sidebar.classList.toggle('open'));

  document.addEventListener('click', (event) => {
    const mobile = window.matchMedia('(max-width: 960px)').matches;
    if (mobile && sidebar.classList.contains('open') && !sidebar.contains(event.target) && event.target !== menuToggle) {
      sidebar.classList.remove('open');
    }
  });
}

document.querySelectorAll('.nav-item[href^="#"]').forEach((link) => {
  link.addEventListener('click', () => {
    document.querySelectorAll('.nav-item').forEach((item) => item.classList.remove('active'));
    link.classList.add('active');
    if (sidebar) sidebar.classList.remove('open');
  });
});

const adminSections = document.querySelectorAll('.admin-nav-section[id]');
if (adminSections.length && 'IntersectionObserver' in window) {
  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      document.querySelectorAll('.sidebar-nav .nav-item[href^="#"]').forEach((link) => {
        const active = link.hash === `#${entry.target.id}`;
        link.classList.toggle('active', active);
        if (active) {
          link.setAttribute('aria-current', 'location');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    });
  }, { rootMargin: '-15% 0px -70% 0px' });

  adminSections.forEach((section) => sectionObserver.observe(section));
}
