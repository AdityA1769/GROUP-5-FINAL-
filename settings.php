<?php
$page_title = 'System Configuration Settings';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// Fetch settings from mock DB helper
$settings = MockDB::getSystemSettings();
?>

<!-- Page Header -->
<div class="page-title-box">
    <h3>System Portal Settings</h3>
    <p>Configure active academic terms, baseline GPA requirements, global welfare budgets, and system notification rules.</p>
</div>

<!-- Settings Panels -->
<form onsubmit="event.preventDefault(); saveSystemSettings();">
    <div class="row g-4 mb-4">
        <!-- Academic & Scheme Threshold parameters -->
        <div class="col-lg-6">
            <div class="card dashboard-card h-100">
                <div class="custom-card-header">
                    <h5><i class="fa-solid fa-graduation-cap text-primary me-2"></i>Welfare Verification Rules</h5>
                </div>
                <div class="custom-card-body">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.82rem;">Active Academic Term Name</label>
                        <input type="text" class="form-control text-dark fw-semibold" style="border-radius: 8px;" value="<?php echo htmlspecialchars($settings['academic_term']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label text-muted fw-semibold" style="font-size: 0.82rem;">Application Close Deadline</label>
                        <input type="date" class="form-control text-dark fw-semibold" style="border-radius: 8px;" value="<?php echo htmlspecialchars($settings['application_deadline']); ?>" required>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.82rem;">Minimum CGPA Criteria</label>
                            <input type="number" step="0.01" min="0.00" max="4.00" class="form-control text-dark fw-semibold" style="border-radius: 8px;" value="<?php echo htmlspecialchars($settings['min_gpa_requirement']); ?>" required>
                            <small class="text-muted" style="font-size: 0.75rem;">Requires CGPA >= threshold.</small>
                        </div>
                        
                        <div class="col-sm-6">
                            <label class="form-label text-muted fw-semibold" style="font-size: 0.82rem;">Global Budget Cap ($)</label>
                            <input type="number" min="0" class="form-control text-dark fw-semibold" style="border-radius: 8px;" value="<?php echo htmlspecialchars($settings['global_budget_limit']); ?>" required>
                            <small class="text-muted" style="font-size: 0.75rem;">Portal total budget ceiling limit.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Toggle switches and policies -->
        <div class="col-lg-6">
            <div class="card dashboard-card h-100">
                <div class="custom-card-header">
                    <h5><i class="fa-solid fa-server text-primary me-2"></i>Automation & Communication Policy</h5>
                </div>
                <div class="custom-card-body d-flex flex-column justify-content-between">
                    <div>
                        <!-- Switch 1: Emails -->
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">Automated Email Alerts</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">Email notifications to students/HODs on status updates.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" style="width: 2.8em; height: 1.4em; cursor: pointer;" <?php echo $settings['notification_emails'] ? 'checked' : ''; ?>>
                            </div>
                        </div>
                        
                        <!-- Switch 2: Auto Escalation -->
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">Auto-Escalate Delay Warnings</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">Flag cases pending in HOD boxes for more than 5 business days.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" style="width: 2.8em; height: 1.4em; cursor: pointer;" <?php echo $settings['auto_escalation'] ? 'checked' : ''; ?>>
                            </div>
                        </div>
                        
                        <!-- Switch 3: Daily Backup -->
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <h6 class="mb-1 fw-bold text-dark">Daily Database Backup Sync</h6>
                                <p class="text-muted mb-0" style="font-size: 0.78rem;">Auto-archive records to administrative mirrors daily at 02:00 AM.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" style="width: 2.8em; height: 1.4em; cursor: pointer;" <?php echo $settings['backup_db_daily'] ? 'checked' : ''; ?>>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary" style="height: 42px;">
                            <i class="fa-solid fa-cloud-arrow-up me-1.5"></i> Save Settings Configuration
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function saveSystemSettings() {
    if (typeof window.showToast === 'function') {
        window.showToast('Configurations Saved', 'The system configurations were written successfully.', 'success');
    } else {
        alert('Settings saved successfully!');
    }
}
</script>

<?php
include '../includes/footer.php';
?>
