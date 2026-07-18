<?php
/**
 * SWMS - University Portal Login Entry Page
 */
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Welfare Management System (SWMS) Login. Secure administration and department portal access.">
    <title>SWMS Portal Login - Student Welfare Management System</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Inter (matching Admin dashboard) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6.4.0 (matching Admin dashboard) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Login CSS -->
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body class="login-page-body">

    <!-- Ambient design dots grid -->
    <div class="login-bg-grid"></div>

    <div class="login-container">
        <div class="login-card">
            
            <!-- ERP Header Section -->
            <div class="text-center mb-4">
                <div class="login-header-logo" aria-hidden="true">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h4 class="login-title-main mb-1">Student Welfare Management System</h4>
                <p class="login-subtitle">One Portal for Students, Faculty and Administration</p>
            </div>

            <!-- Dynamic Alert Container Zone -->
            <div id="login-alerts-wrap" class="mb-3"></div>

            <!-- Portal Login Form -->
            <form id="swms-login-form" method="POST" novalidate>
                
                <!-- Hidden Input to Capture Selected Role -->
                <input type="hidden" name="role" id="selected-role" value="">

                <!-- 1. Selection Role Grid -->
                <div class="mb-4">
                    <label class="form-label text-muted fw-bold d-block text-center mb-3" style="font-size: 0.72rem; letter-spacing: 0.8px; text-transform: uppercase;">
                        Select User Role
                    </label>
                    <div class="role-grid">
                        
                        <!-- Student Option -->
                        <div class="role-card" data-role="Student" role="button" aria-label="Select Student Role">
                            <div class="role-icon-box">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                            <span class="role-label-text">Student</span>
                        </div>
                        
                        <!-- Faculty Option -->
                        <div class="role-card" data-role="Faculty" role="button" aria-label="Select Faculty Role">
                            <div class="role-icon-box">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </div>
                            <span class="role-label-text">Faculty</span>
                        </div>

                        <!-- HOD Option -->
                        <div class="role-card" data-role="HOD" role="button" aria-label="Select HOD Role">
                            <div class="role-icon-box">
                                <i class="fa-solid fa-user-tie"></i>
                            </div>
                            <span class="role-label-text">HOD</span>
                        </div>

                        <!-- Admin Option -->
                        <div class="role-card" data-role="Admin" role="button" aria-label="Select Admin Role">
                            <div class="role-icon-box">
                                <i class="fa-solid fa-user-shield"></i>
                            </div>
                            <span class="role-label-text">Admin</span>
                        </div>

                    </div>
                </div>

                <!-- 2. Username / Email Field -->
                <div class="form-input-group">
                    <input type="text" id="login-username" name="username" class="login-form-input" placeholder="Username or Email" autocomplete="username" required>
                    <span class="form-input-icon"><i class="fa-regular fa-user"></i></span>
                </div>

                <!-- 3. Password Field -->
                <div class="form-input-group">
                    <input type="password" id="login-password" name="password" class="login-form-input" placeholder="Password" autocomplete="current-password" required>
                    <span class="form-input-icon"><i class="fa-solid fa-lock"></i></span>
                    <button type="button" id="pwd-toggle" class="pwd-toggle-btn" aria-label="Toggle password visibility">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>

                <!-- 4. CAPTCHA Security Verification -->
                <label class="form-label text-muted fw-bold mb-2" style="font-size: 0.72rem; letter-spacing: 0.5px; text-transform: uppercase;">
                    Security Verification
                </label>
                <div class="captcha-container-box">
                    <div class="captcha-image-wrapper">
                        <!-- Points to our GD Generator -->
                        <img src="captcha.php" id="captcha-image" alt="Security CAPTCHA Image">
                    </div>
                    <button type="button" id="refresh-captcha" class="btn-captcha-refresh" title="Refresh Security Code" aria-label="Refresh Captcha">
                        <i class="fa-solid fa-rotate"></i>
                    </button>
                    <input type="text" id="login-captcha" name="captcha" class="captcha-input-field" placeholder="Enter Code" maxlength="6" autocomplete="off" required>
                </div>

                <!-- 5. Remember & Forgot Links -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="login-remember" style="border-radius: 4px; border-color: #cbd5e1; cursor: pointer;">
                        <label class="form-check-label text-muted" for="login-remember" style="font-size: 0.82rem; cursor: pointer; user-select: none;">
                            Remember Me
                        </label>
                    </div>
                    <a href="#" class="form-link-action" onclick="alert('Forgot password workflow triggered. Please contact campus IT administrators.'); return false;">
                        Forgot Password?
                    </a>
                </div>

                <!-- 6. Submit Button -->
                <button type="submit" class="btn btn-login-submit">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Portal
                </button>

            </form>

            <!-- Institutional Branding Footer -->
            <div class="text-center">
                <span class="login-footer-copy">&copy; 2026 Student Welfare Portal &bull; University ERP System</span>
            </div>

        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Login JS -->
    <script src="assets/js/login.js"></script>
</body>
</html>
