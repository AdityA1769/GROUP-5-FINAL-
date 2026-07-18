<?php
$page_title = 'Faculty Directory';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// Fetch faculty records from mock DB helper
$faculty_list = MockDB::getFacultyList();
?>

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb">
    <ol class="breadcrumb" style="font-size: 0.85rem;">
        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Home</a></li>
        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Admin</a></li>
        <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Faculty</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="page-title-box">
    <h3>Faculty & Advisor Directory</h3>
    <p>Coordinate academic advisors, manage student welfare counseling assignments, and track advisor office locations.</p>
</div>

<!-- Faculty Table Roster Card -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0 fw-bold">Academic Advisors</h5>
        <!-- Add Button -->
        <button class="btn btn-custom-sm btn-primary" onclick="alert('Action: Registering new faculty advisor profile');">
            <i class="fa-solid fa-plus me-1.5"></i>Add Faculty
        </button>
    </div>
    
    <div class="custom-card-body">
        <!-- Search & Filter Controls -->
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <div class="input-group" style="border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1;">
                    <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control border-0 px-2" placeholder="Search by name, email, or role..." id="facultySearch" onkeyup="alert('Mock searching faculty databases...');">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;" onchange="alert('Filtering by department...');">
                    <option value="">All Departments</option>
                    <option value="CSE">Computer Science (CSE)</option>
                    <option value="IT">Information Tech (IT)</option>
                    <option value="ECE">Electronics (ECE)</option>
                    <option value="ME">Mechanical Eng (ME)</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;" onchange="alert('Filtering by caseload volume...');">
                    <option value="">All Caseload Levels</option>
                    <option value="high">High Caseload (>= 3 cases)</option>
                    <option value="low">Low Caseload (< 3 cases)</option>
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-outline-secondary w-100" style="border-radius: 8px;" onclick="alert('Resetting filters...');">Reset</button>
            </div>
        </div>

        <!-- Responsive Table -->
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Faculty Advisor</th>
                        <th>Role Title</th>
                        <th>Department</th>
                        <th>Institutional Email</th>
                        <th>Office Room</th>
                        <th>Active Caseload</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faculty_list as $fac): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; font-size: 0.95rem;">
                                        <?php 
                                        $parts = explode(' ', $fac['name']);
                                        $initials = '';
                                        foreach ($parts as $p) {
                                            if (strpos($p, 'Dr.') === false && strpos($p, 'Prof.') === false) {
                                                $initials .= substr($p, 0, 1);
                                            }
                                        }
                                        echo $initials ? strtoupper(substr($initials, 0, 2)) : 'F';
                                        ?>
                                    </div>
                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($fac['name']); ?></span>
                                </div>
                            </td>
                            <td class="text-muted"><?php echo htmlspecialchars($fac['role']); ?></td>
                            <td>
                                <span class="badge bg-light text-primary border border-primary border-opacity-10 px-2 py-1"><?php echo htmlspecialchars($fac['dept']); ?></span>
                            </td>
                            <td>
                                <a href="mailto:<?php echo $fac['email']; ?>" class="text-decoration-none text-muted">
                                    <i class="fa-regular fa-envelope me-1.5 text-primary"></i><?php echo htmlspecialchars($fac['email']); ?>
                                </a>
                            </td>
                            <td class="text-dark fw-medium"><?php echo htmlspecialchars($fac['office']); ?></td>
                            <td>
                                <span class="badge rounded-pill bg-danger-light text-danger px-2.5 py-1">
                                    <?php echo $fac['cases']; ?> Cases
                                </span>
                            </td>
                            <td class="text-end">
                                <!-- Action Buttons: View, Edit, Delete -->
                                <div class="d-inline-flex gap-1.5">
                                    <button class="btn btn-custom-sm btn-outline-info" title="View Faculty" onclick="alert('Viewing caseload profile for <?php echo htmlspecialchars($fac['name']); ?>');">
                                        <i class="fa-regular fa-eye"></i>
                                    </button>
                                    <button class="btn btn-custom-sm btn-outline-warning" title="Edit Faculty" onclick="alert('Editing advisor record for <?php echo htmlspecialchars($fac['name']); ?>');">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </button>
                                    <button class="btn btn-custom-sm btn-outline-danger" title="Delete Faculty" onclick="confirm('Are you sure you want to delete advisor <?php echo htmlspecialchars($fac['name']); ?>?');">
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
            <span class="text-muted" style="font-size: 0.85rem;">Showing 1 to <?php echo count($faculty_list); ?> of 18 active advisors</span>
            <nav aria-label="Table Page Navigation">
                <ul class="pagination pagination-sm mb-0" style="gap: 4px;">
                    <li class="page-item disabled"><a class="page-link border-0 rounded-circle" href="#"><i class="fa-solid fa-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link border-0 rounded-circle" href="#">1</a></li>
                    <li class="page-item"><a class="page-link border-0 rounded-circle" href="#" onclick="alert('Loading next records page...');">2</a></li>
                    <li class="page-item"><a class="page-link border-0 rounded-circle" href="#" onclick="alert('Loading next records page...');"><i class="fa-solid fa-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
