/**
 * SWMS - Login Client-Side Script
 * Handles role clicks, dynamic captcha refreshes, input validation,
 * and handles login process AJAX requests.
 */

document.addEventListener('DOMContentLoaded', function () {
    const roleCards    = document.querySelectorAll('.role-card');
    const roleInput    = document.getElementById('selected-role');
    const loginForm    = document.getElementById('swms-login-form');
    const usernameInput= document.getElementById('login-username');
    const passwordInput= document.getElementById('login-password');
    const pwdToggleBtn = document.getElementById('pwd-toggle');
    const captchaInput = document.getElementById('login-captcha');
    const captchaImg   = document.getElementById('captcha-image');
    const refreshBtn   = document.getElementById('refresh-captcha');
    const alertWrap    = document.getElementById('login-alerts-wrap');

    // ── 1. Role Selector Card Interaction ──────────────────────
    roleCards.forEach(card => {
        card.addEventListener('click', function () {
            // Reset active selection highlights
            roleCards.forEach(c => c.classList.remove('selected'));

            // Toggle highlight on selection
            this.classList.add('selected');

            // Save role tag in the form hidden field
            const selectedRole = this.dataset.role;
            roleInput.value = selectedRole;

            // Clear any active alert boxes
            clearAlert();
        });
    });

    // ── 2. Password Visibility Handler ──────────────────────────
    if (pwdToggleBtn && passwordInput) {
        pwdToggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

            const icon = this.querySelector('i');
            if (icon) {
                icon.className = isPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            }
        });
    }

    // ── 3. CAPTCHA Image Refresh Toggler ─────────────────────────
    function refreshCaptcha() {
        if (captchaImg) {
            // Append dynamic timestamp to skip browser memory cache blocks
            captchaImg.src = 'captcha.php?t=' + new Date().getTime();
        }
        if (captchaInput) {
            captchaInput.value = '';
        }
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', function (e) {
            e.preventDefault();
            refreshCaptcha();
        });
    }

    // ── 4. Bootstrap Alert Rendering ──────────────────────────
    function displayAlert(message, type = 'danger') {
        if (!alertWrap) return;

        const iconClass = type === 'danger' 
            ? 'fa-solid fa-triangle-exclamation' 
            : 'fa-solid fa-circle-info';

        alertWrap.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="${iconClass} fs-5"></i>
                <div>${message}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
    }

    function clearAlert() {
        if (alertWrap) {
            alertWrap.innerHTML = '';
        }
    }

    // ── 5. Form POST Request Handling (AJAX Submission) ──────────
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault(); // Intercept default reload submit

            const role     = roleInput.value;
            const username = usernameInput.value.trim();
            const password = passwordInput.value;
            const captcha  = captchaInput.value.trim();

            // Client Validation check before submission
            if (!role) {
                displayAlert('Please select your user role card above before logging in.');
                return;
            }
            if (!username) {
                displayAlert('Username or Institutional Email is required.');
                usernameInput.focus();
                return;
            }
            if (!password) {
                displayAlert('Please enter your account password.');
                passwordInput.focus();
                return;
            }
            if (!captcha) {
                displayAlert('Please enter the CAPTCHA verification code.');
                captchaInput.focus();
                return;
            }

            clearAlert();

            // Render Loader state on login button
            const submitBtn = loginForm.querySelector('.btn-login-submit');
            const origHTML  = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin me-2"></i>Verifying Credentials...';

            const formData = new FormData(loginForm);

            // POST form values to the modular logic php script
            fetch('login_process.php', {
                method: 'POST',
                body: formData
            })
            .then(res => {
                if (!res.ok) {
                    throw new Error('Server connection issue.');
                }
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    if (data.type === 'redirect') {
                        // Success verification redirection routing
                        window.location.href = data.destination;
                    } else {
                        // Success informational verification warning message
                        displayAlert(data.message, 'info');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = origHTML;
                        refreshCaptcha();
                    }
                } else {
                    // Credentials or Captcha validation issue
                    displayAlert(data.message, 'danger');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = origHTML;
                    refreshCaptcha(); // Force refresh CAPTCHA code
                }
            })
            .catch(err => {
                displayAlert('Network error occurred. Please check database connectivity.', 'danger');
                submitBtn.disabled = false;
                submitBtn.innerHTML = origHTML;
                refreshCaptcha();
            });
        });
    }
});
