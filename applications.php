<?php
$page_title = 'Review Applications';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// Department definition
$dept = 'CSE';
$applications = MockDB::getWelfareApplications();

// Filter applications for this HOD's department (CSE)
$dept_apps = array_filter($applications, function($app) use ($dept) {
    return $app['department'] === $dept;
});
?>

<!-- Page Header -->
<div class="page-title-box">
    <h3>Department Applications Review</h3>
    <p>Examine and record department recommendations for CSE welfare candidates before routing to Admin approvals.</p>
</div>

<!-- Welfare Applications Table -->
<div class="card dashboard-card">
    <div class="custom-card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
        <h5 class="mb-0">CSE Student Welfare Requests</h5>
        <span class="text-muted small">Showing <?php echo count($dept_apps); ?> candidates</span>
    </div>
    
    <div class="custom-card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name & Roll</th>
                        <th>GPA</th>
                        <th>Family Income</th>
                        <th>Requested Scheme</th>
                        <th>HOD Recommendation</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dept_apps as $app): ?>
                        <tr>
                            <td>#<?php echo $app['id']; ?></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($app['student_name']); ?></span>
                                    <span class="text-muted small"><?php echo htmlspecialchars($app['roll_number']); ?></span>
                                </div>
                            </td>
                            <td class="fw-bold text-success"><?php echo htmlspecialchars($app['gpa']); ?></td>
                            <td class="fw-bold text-danger"><?php echo htmlspecialchars($app['income']); ?></td>
                            <td><?php echo htmlspecialchars($app['scheme_name']); ?></td>
                            <td>
                                <?php if ($app['hod_status'] == 'Recommended'): ?>
                                    <span class="badge-pill-custom bg-success-light text-success">Recommended</span>
                                <?php elseif ($app['hod_status'] == 'Not Recommended'): ?>
                                    <span class="badge-pill-custom bg-danger-light text-danger">Not Recommended</span>
                                <?php else: ?>
                                    <span class="badge-pill-custom bg-warning-light text-warning">Awaiting Evaluation</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end hod-action-cell">
                                <?php if ($app['hod_status'] == 'Pending'): ?>
                                    <button class="btn btn-custom-sm btn-primary-gradient" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#recommendationModal" 
                                            data-student="<?php echo htmlspecialchars($app['student_name']); ?>" 
                                            data-scheme="<?php echo htmlspecialchars($app['scheme_name']); ?>">
                                        Evaluate Request
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-custom-sm btn-outline-secondary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#recommendationModal" 
                                            data-student="<?php echo htmlspecialchars($app['student_name']); ?>" 
                                            data-scheme="<?php echo htmlspecialchars($app['scheme_name']); ?>">
                                        Modify Remarks
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Evaluate Recommendation Modal (shared with dashboard trigger definitions) -->
<div class="modal fade" id="recommendationModal" tabindex="-1" aria-labelledby="recommendationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom bg-light">
                <h5 class="modal-title fw-bold" id="recommendationModalLabel">
                    <i class="fa-solid fa-stamp me-2 text-primary"></i> Evaluate Welfare Request
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="mockRecommendationForm">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <small class="text-muted d-block">STUDENT PROFILE</small>
                        <h6 class="fw-bold text-dark mb-1" id="recStudentName">Alice Johnson</h6>
                        <span class="badge bg-light text-secondary" id="recSchemeName">Post-Matric Tuition Fee Waiver</span>
                    </div>
                    
                    <div class="mb-3">
                        <label for="recStatus" class="form-label form-label-custom">Recommendation Status</label>
                        <select class="form-select form-control-custom" id="recStatus" required>
                            <option value="Recommended">Recommended (Meets all parameters)</option>
                            <option value="Not Recommended">Not Recommended (Does not meet criteria)</option>
                            <option value="Under Review">Under Review (Requires further verification)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="recNotes" class="form-label form-label-custom">Evaluation Remarks</label>
                        <textarea class="form-control form-control-custom" id="recNotes" rows="3" required placeholder="Write your assessment remarks here..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer modal-footer-custom bg-light">
                    <button type="button" class="btn btn-custom btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-custom btn-primary-gradient">Submit Recommendation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
