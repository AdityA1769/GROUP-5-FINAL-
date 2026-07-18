<?php
$page_title = 'Departments Management';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// Fetch departments from mock DB helper
$departments = MockDB::getDepartmentsList();
?>

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb" style="font-size: 0.85rem;">
        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Home</a></li>
        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Admin</a></li>
        <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Departments</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="page-title-box">
    <h3>Academic Departments Management</h3>
    <p>Monitor campus branches, check total student populations, coordinate allocated budgets, and track active cases.</p>
</div>

<!-- Department Overview Table Card -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0 fw-bold">Departmental Allocations</h5>
        <!-- Add Button -->
        <button class="btn btn-custom-sm btn-primary" onclick="alert('Action: Creating a new academic department');">
            <i class="fa-solid fa-plus me-1.5"></i>Add Department
        </button>
    </div>
    
    <div class="custom-card-body">
        <!-- Search & Filter Controls -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="input-group" style="border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1;">
                    <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border-0 px-2" placeholder="Search by department code, name, or HOD..." id="deptSearch" onkeyup="alert('Mock searching department databases...');">
                </div>
            </div>
            <div class="col-md-4">
                <select class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;" onchange="alert('Filtering by budget utilization level...');">
                    <option value="">All Utilization Levels</option>
                    <option value="high">High (> 80% disbursed)</option>
                    <option value="medium">Medium (50% - 80% disbursed)</option>
                    <option value="low">Low (< 50% disbursed)</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" style="border-radius: 8px;" onclick="alert('Resetting filters...');">Reset</button>
            </div>
        </div>

        <!-- Responsive Table -->
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Department</th>
                        <th>HOD Leader</th>
                        <th>Student Count</th>
                        <th>Welfare Budget</th>
                        <th>Total Disbursed</th>
                        <th>Budget Utilization</th>
                        <th>Active Cases</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departments as $dept): ?>
                        <?php
                        $util_percent = ($dept['budget'] > 0) ? round(($dept['disbursed'] / $dept['budget']) * 100) : 0;
                        
                        // Select color style based on utilization
                        $progress_color = 'bg-primary';
                        if ($util_percent > 85) $progress_color = 'bg-danger';
                        elseif ($util_percent > 65) $progress_color = 'bg-warning';
                        else $progress_color = 'bg-success';
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; font-size: 0.9rem;">
                                        <?php echo htmlspecialchars($dept['code']); ?>
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark d-block"><?php echo htmlspecialchars($dept['name']); ?></span>
                                        <small class="text-muted">Branch Code: <?php echo htmlspecialchars($dept['code']); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-semibold text-dark">
                                <i class="fa-solid fa-user-tie me-1.5 text-muted"></i><?php echo htmlspecialchars($dept['hod']); ?>
                            </td>
                            <td>
                                <span class="fw-bold text-dark"><?php echo number_format($dept['students']); ?></span>
                                <small class="text-muted d-block" style="font-size: 0.75rem;">Active Students</small>
                            </td>
                            <td class="fw-semibold text-dark">
                                $<?php echo number_format($dept['budget']); ?>
                            </td>
                            <td class="fw-semibold text-success">
                                $<?php echo number_format($dept['disbursed']); ?>
                            </td>
                            <td style="width: 180px;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 6px; border-radius: 3px; background-color: #f1f5f9;">
                                        <div class="progress-bar <?php echo $progress_color; ?>" role="progressbar" style="width: <?php echo $util_percent; ?>%; border-radius: 3px;" aria-valuenow="<?php echo $util_percent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <span class="fw-bold text-dark" style="font-size: 0.8rem; min-width: 32px;"><?php echo $util_percent; ?>%</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-danger-light text-danger px-2.5 py-1">
                                    <?php echo $dept['active_cases']; ?> Cases
                                </span>
                            </td>
                            <td class="text-end">
                                <!-- Action Buttons: View, Edit, Delete -->
                                <div class="d-inline-flex gap-1.5">
                                    <button class="btn btn-custom-sm btn-outline-info" title="View Department" onclick="alert('Viewing dashboard details for <?php echo htmlspecialchars($dept['code']); ?> department...');">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                    <button class="btn btn-custom-sm btn-outline-warning" title="Edit Department" onclick="alert('Modifying budget thresholds for <?php echo htmlspecialchars($dept['code']); ?>...');">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </button>
                                    <button class="btn btn-custom-sm btn-outline-danger" title="Delete Department" onclick="confirm('Are you sure you want to delete <?php echo htmlspecialchars($dept['name']); ?>? All active cases will be reassigned.');">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex align-items-center justify-content-between mt-4 flex-wrap gap-3">
            <span class="text-muted" style="font-size: 0.85rem;">Showing 1 to <?php echo count($departments); ?> of 5 active departments</span>
            <nav aria-label="Table Page Navigation">
                <ul class="pagination pagination-sm mb-0" style="gap: 4px;">
                    <li class="page-item disabled"><a class="page-link border-0 rounded-circle" href="#"><i class="fa-solid fa-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link border-0 rounded-circle" href="#">1</a></li>
                    <li class="page-item disabled"><a class="page-link border-0 rounded-circle" href="#"><i class="fa-solid fa-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
