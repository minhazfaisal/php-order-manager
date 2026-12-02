/**
 * Modern Glassmorphism Form Interactions
 * Bootstrap 6 JS Integration
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Password Visibility Toggle
  const passwordInput = document.getElementById('password');
  const toggleBtn = document.getElementById('togglePassword');
  const eyeIcon = document.getElementById('eyeIcon');
  const eyeOffIcon = document.getElementById('eyeOffIcon');

  if (toggleBtn && passwordInput) {
    toggleBtn.addEventListener('click', () => {
      const isPassword = passwordInput.getAttribute('type') === 'password';
      passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
      eyeIcon.classList.toggle('d-none', !isPassword);
      eyeOffIcon.classList.toggle('d-none', isPassword);
      passwordInput.focus();
    });
  }

  // 2. Interactive 3D Card Tilt Effect on Mouse Move (Desktop / Fine Pointer)
  const card = document.getElementById('glassCard');
  const wrapper = document.getElementById('glassWrapper');

  if (card && wrapper && window.matchMedia('(pointer: fine)').matches) {
    wrapper.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      const centerX = rect.width / 2;
      const centerY = rect.height / 2;

      const rotateX = ((y - centerY) / centerY) * -6;
      const rotateY = ((x - centerX) / centerX) * 6;

      card.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) scale3d(1.01, 1.01, 1.01)`;
    });

    wrapper.addEventListener('mouseleave', () => {
      card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
    });
  }

  // 3. Form Submission with Bootstrap 6 Validation & Toast API
  const loginForm = document.getElementById('loginForm');
  const submitBtn = document.getElementById('submitBtn');
  const toastEl = document.getElementById('loginToast');

  if (loginForm && submitBtn && toastEl) {
    loginForm.addEventListener('submit', (e) => {
      e.preventDefault();

      // Bootstrap Native Form Validation
      if (!loginForm.checkValidity()) {
        e.stopPropagation();
        loginForm.classList.add('was-validated');
        return;
      }

      loginForm.classList.remove('was-validated');

      // Submit Button Loading State
      const originalText = submitBtn.textContent;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Authenticating...';
      submitBtn.style.opacity = '0.8';

      setTimeout(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
        submitBtn.style.opacity = '1';

        // Trigger Bootstrap Toast instance
        if (window.bootstrap && window.bootstrap.Toast) {
          const toast = window.bootstrap.Toast.getOrCreateInstance(toastEl);
          toast.show();
        } else {
          // Fallback if Toast API is loading
          toastEl.classList.add('show');
          setTimeout(() => toastEl.classList.remove('show'), 4000);
        }
      }, 1200);
    });
  }
});
