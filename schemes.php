<?php
$page_title = 'Welfare Schemes';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// Fetch schemes from mock DB
$schemes = MockDB::getWelfareSchemes();
?>

<!-- Page Header -->
<div class="page-title-box d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
    <div>
        <h3>Welfare Schemes Management</h3>
        <p>Define student welfare programs, configure budgets, and manage application parameters.</p>
    </div>
    <button type="button" class="btn btn-custom btn-primary-gradient shadow-sm" data-bs-toggle="modal" data-bs-target="#createSchemeModal">
        <i class="fa-solid fa-plus me-2"></i> Create New Scheme
    </button>
</div>

<!-- Schemes Listing Grid -->
<div class="row g-4 mb-4">
    <?php foreach ($schemes as $scheme): ?>
        <div class="col-md-6 col-xxl-4">
            <div class="card dashboard-card h-100">
                <div class="custom-card-header d-flex align-items-center justify-content-between">
                    <span class="badge rounded-pill <?php echo ($scheme['status'] == 'Active') ? 'bg-success' : 'bg-secondary'; ?>">
                        <?php echo $scheme['status']; ?>
                    </span>
                    <div class="dropdown">
                        <button class="btn btn-link text-muted p-0" type="button" id="schemeMenu<?php echo $scheme['id']; ?>" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-ellipsis-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow" aria-labelledby="schemeMenu<?php echo $scheme['id']; ?>">
                            <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); alert('Edit scheme mockup opened for ID: <?php echo $scheme['id']; ?>');"><i class="fa-regular fa-pen-to-square me-2 text-muted"></i> Edit Scheme</a></li>
                            <li><a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); if(confirm('Are you sure you want to archive this scheme?')) window.showToast('Scheme Archived', 'Successfully archived the scheme.', 'warning');"><i class="fa-regular fa-trash-can me-2"></i> Archive Scheme</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="custom-card-body d-flex flex-column h-100">
                    <h5 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($scheme['name']); ?></h5>
                    <p class="text-muted small mb-3 flex-grow-1" style="line-height: 1.6;">
                        <?php echo htmlspecialchars($scheme['description']); ?>
                    </p>
                    
                    <div class="bg-light p-3 rounded-3 mb-3 border">
                        <small class="d-block text-muted fw-semibold mb-1">ELIGIBILITY CRITERIA</small>
                        <p class="mb-0 text-dark small fw-medium"><?php echo htmlspecialchars($scheme['eligibility']); ?></p>
                    </div>
                    
                    <div class="row g-3 mb-3 text-center">
                        <div class="col-6 border-end">
                            <small class="text-muted d-block small mb-1">Total Budget</small>
                            <span class="fw-bold text-dark">$<?php echo number_format($scheme['budget']); ?></span>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block small mb-1">Total Disbursed</small>
                            <span class="fw-bold text-primary-gradient">$<?php echo number_format($scheme['disbursed']); ?></span>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                        <span class="text-muted small"><i class="fa-solid fa-users me-2"></i><?php echo $scheme['applicants_count']; ?> Applicants</span>
                        <a href="applications.php" class="btn btn-custom-sm btn-outline-primary py-1">View Candidates</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Create Scheme Modal -->
<div class="modal fade" id="createSchemeModal" tabindex="-1" aria-labelledby="createSchemeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom bg-light">
                <h5 class="modal-title fw-bold" id="createSchemeModalLabel">
                    <i class="fa-solid fa-hand-holding-heart me-2 text-primary"></i> Define Welfare Scheme
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="createSchemeForm" onsubmit="event.preventDefault(); bootstrap.Modal.getInstance(document.getElementById('createSchemeModal')).hide(); window.showToast('Scheme Created', 'Successfully established the new welfare program.', 'success'); this.reset();">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="schemeName" class="form-label form-label-custom">Scheme Name</label>
                            <input type="text" class="form-control form-control-custom" id="schemeName" required placeholder="e.g. Special Support Scholarship">
                        </div>
                        
                        <div class="col-12">
                            <label for="schemeDesc" class="form-label form-label-custom">Detailed Description</label>
                            <textarea class="form-control form-control-custom" id="schemeDesc" rows="3" required placeholder="Outline the purpose, coverage, and terms of the welfare assistance program..."></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label for="schemeElig" class="form-label form-label-custom">Eligibility Criteria Summary</label>
                            <input type="text" class="form-control form-control-custom" id="schemeElig" required placeholder="e.g. GPAs > 3.0, Annual family income < $5,000">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="schemeBudget" class="form-label form-label-custom">Allocated Budget ($)</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" class="form-control form-control-custom" id="schemeBudget" required min="1000" placeholder="50000">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="schemeStatus" class="form-label form-label-custom">Initial Status</label>
                            <select class="form-select form-control-custom" id="schemeStatus">
                                <option value="Active">Active (Open for applications)</option>
                                <option value="Inactive">Inactive (Draft / Suspended)</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer modal-footer-custom bg-light">
                    <button type="button" class="btn btn-custom btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-custom btn-primary-gradient">Publish Scheme</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
