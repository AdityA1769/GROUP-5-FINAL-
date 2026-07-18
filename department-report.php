<?php
$page_title = 'Department Report';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// ── Dummy PHP Data ──────────────────────────────────────────────────────────
$dept_name = 'Computer Science & Engineering';
$dept_code = 'CSE';

$dept_stats = [
    'total_students'   => 280,
    'faculty_count'    => 6,
    'welfare_budget'   => 150000,
    'disbursed'        => 105000,
    'pending_leaves'   => 2,
    'active_grievances'=> 3,
    'assignments_total'=> 45,
    'assignments_done' => 38,
];

$welfare_applications = [
    ['id' => 101, 'name' => 'Alice Johnson',  'roll' => 'CS2024045', 'scheme' => 'Post-Matric Tuition Fee Waiver',  'applied' => '2026-07-10', 'gpa' => '3.62', 'income' => '$1,800/yr', 'hod_status' => 'Recommended', 'admin_status' => 'Pending'],
    ['id' => 104, 'name' => 'David Miller',   'roll' => 'CS2025121', 'scheme' => 'Emergency Medical Grant',         'applied' => '2026-07-15', 'gpa' => '2.95', 'income' => '$2,200/yr', 'hod_status' => 'Pending',     'admin_status' => 'Pending'],
    ['id' => 107, 'name' => 'Diana Prince',   'roll' => 'EC2025077', 'scheme' => 'Merit-cum-Means Assistance',     'applied' => '2026-07-12', 'gpa' => '3.85', 'income' => '$2,100/yr', 'hod_status' => 'Recommended', 'admin_status' => 'Approved'],
    ['id' => 109, 'name' => 'Bruce Wayne',    'roll' => 'CS2024002', 'scheme' => 'Textbook Lending Scheme',        'applied' => '2026-07-11', 'gpa' => '3.95', 'income' => '$1,200/yr', 'hod_status' => 'Pending',     'admin_status' => 'Pending'],
    ['id' => 111, 'name' => 'Jordan Miles',   'roll' => 'CS2023055', 'scheme' => 'Post-Matric Tuition Fee Waiver', 'applied' => '2026-07-09', 'gpa' => '3.20', 'income' => '$1,950/yr', 'hod_status' => 'Recommended', 'admin_status' => 'Approved'],
];

// Charts Data
$scheme_dist   = ['Tuition Waiver' => 95, 'Merit-cum-Means' => 42, 'Medical Grant' => 18, 'Library Scheme' => 32];
$semester_gpa  = ['Sem 1' => 3.15, 'Sem 2' => 3.28, 'Sem 3' => 3.42, 'Sem 4' => 3.39, 'Sem 5' => 3.52, 'Sem 6' => 3.48];
$budget_series = ['Total Budget' => 150000, 'Disbursed' => 105000, 'Remaining' => 45000];
$util_pct      = round(($dept_stats['disbursed'] / $dept_stats['welfare_budget']) * 100);
$assign_pct    = round(($dept_stats['assignments_done'] / $dept_stats['assignments_total']) * 100);
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" style="font-size: 0.85rem;">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Home</a></li>
        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">HOD</a></li>
        <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Department Report</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="page-title-box d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
        <h3><?php echo $dept_code; ?> – Department Welfare Report</h3>
        <p>Comprehensive semester snapshot for <strong><?php echo $dept_name; ?></strong> &mdash; welfare disbursements, student performance, and open case statuses.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-custom-sm btn-outline-primary" onclick="alert('Exporting PDF summary report...');">
            <i class="fa-solid fa-file-pdf me-1.5"></i>Export PDF
        </button>
        <button class="btn btn-custom-sm btn-primary" onclick="alert('Sending departmental welfare ledger to HOD inbox...');">
            <i class="fa-solid fa-envelope me-1.5"></i>Email Report
        </button>
    </div>
</div>

<!-- ── Dashboard Summary Cards ─────────────────────────────────────────── -->
<div class="row g-4 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body">
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Total Students</h6>
                <h3 class="mb-0 fw-bold"><?php echo $dept_stats['total_students']; ?></h3>
                <div class="card-icon-container bg-primary-light text-primary mt-2"><i class="fa-solid fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body">
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Faculty Count</h6>
                <h3 class="mb-0 fw-bold"><?php echo $dept_stats['faculty_count']; ?></h3>
                <div class="card-icon-container bg-info-light text-info mt-2"><i class="fa-solid fa-user-tie"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body">
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Pending Leaves</h6>
                <h3 class="mb-0 fw-bold text-warning"><?php echo $dept_stats['pending_leaves']; ?></h3>
                <div class="card-icon-container bg-warning-light text-warning mt-2"><i class="fa-regular fa-calendar-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body">
                <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Active Grievances</h6>
                <h3 class="mb-0 fw-bold text-danger"><?php echo $dept_stats['active_grievances']; ?></h3>
                <div class="card-icon-container bg-danger-light text-danger mt-2"><i class="fa-solid fa-circle-question"></i></div>
            </div>
        </div>
    </div>
    <!-- Budget Card -->
    <div class="col-12 col-md-4 col-xl-4">
        <div class="card dashboard-card">
            <div class="custom-card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Welfare Budget Utilization</h6>
                        <h4 class="mb-0 fw-bold">$<?php echo number_format($dept_stats['disbursed']); ?> <span class="text-muted fs-6">/ $<?php echo number_format($dept_stats['welfare_budget']); ?></span></h4>
                    </div>
                    <div class="card-icon-container bg-success-light text-success"><i class="fa-solid fa-wallet"></i></div>
                </div>
                <div class="progress mt-2" style="height: 7px; border-radius: 4px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $util_pct; ?>%; border-radius: 4px;" aria-valuenow="<?php echo $util_pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted d-block mt-2"><?php echo $util_pct; ?>% allocated — $<?php echo number_format($dept_stats['welfare_budget'] - $dept_stats['disbursed']); ?> remaining</small>
            </div>
        </div>
    </div>
</div>

<!-- ── Charts Row ───────────────────────────────────────────────────────── -->
<div class="row g-4 mb-4">
    <!-- GPA Trend Line -->
    <div class="col-12 col-lg-6">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Semester GPA Trend (CSE)</h5>
            </div>
            <div class="custom-card-body">
                <div style="position:relative; height:240px;">
                    <canvas id="gpaChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- Scheme Distribution Doughnut -->
    <div class="col-12 col-lg-3">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Scheme Distribution</h5>
            </div>
            <div class="custom-card-body d-flex align-items-center justify-content-center">
                <div style="position:relative; height:240px; width:100%;">
                    <canvas id="schemeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- Assignment Progress Doughnut -->
    <div class="col-12 col-lg-3">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Assignment Completion</h5>
            </div>
            <div class="custom-card-body d-flex flex-column align-items-center justify-content-center">
                <div style="position:relative; height:190px; width:100%;">
                    <canvas id="assignChart"></canvas>
                </div>
                <div class="mt-3 text-center">
                    <h4 class="fw-bold mb-0 text-success"><?php echo $assign_pct; ?>%</h4>
                    <small class="text-muted"><?php echo $dept_stats['assignments_done']; ?> of <?php echo $dept_stats['assignments_total']; ?> submitted</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Welfare Applications Table ───────────────────────────────────────── -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0">CSE Welfare Candidates</h5>
        <button class="btn btn-custom-sm btn-outline-secondary" onclick="alert('Exporting candidates list...');">
            <i class="fa-solid fa-download me-1"></i>Export CSV
        </button>
    </div>
    <div class="custom-card-body">
        <!-- Search & Filter -->
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <div class="input-group" style="border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1;">
                    <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="reportSearch" class="form-control border-0 px-2" placeholder="Search student name, roll, or scheme...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="reportHodFilter" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;">
                    <option value="">All HOD Statuses</option>
                    <option value="Recommended">Recommended</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="reportAdminFilter" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;">
                    <option value="">All Admin Statuses</option>
                    <option value="Approved">Approved</option>
                    <option value="Pending">Pending</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-outline-secondary w-100" style="border-radius: 8px;" onclick="resetReportFilters()">Reset</button>
            </div>
        </div>

        <!-- Responsive Table -->
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover" id="reportTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Scheme</th>
                        <th>Applied On</th>
                        <th>GPA</th>
                        <th>Family Income</th>
                        <th>HOD Status</th>
                        <th>Admin Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($welfare_applications as $app): ?>
                    <tr data-search="<?php echo strtolower($app['name'].' '.$app['roll'].' '.$app['scheme']); ?>"
                        data-hod="<?php echo $app['hod_status']; ?>"
                        data-admin="<?php echo $app['admin_status']; ?>">
                        <td class="text-muted fw-semibold" style="font-size: 0.8rem;">#<?php echo $app['id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 36px; height: 36px; font-size: 0.8rem;">
                                    <?php $p = explode(' ', $app['name']); echo strtoupper(substr($p[0],0,1).substr(end($p),0,1)); ?>
                                </div>
                                <div>
                                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;"><?php echo htmlspecialchars($app['name']); ?></span>
                                    <small class="text-muted"><?php echo $app['roll']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td style="font-size: 0.85rem; max-width: 180px;"><?php echo htmlspecialchars($app['scheme']); ?></td>
                        <td class="text-muted font-monospace" style="font-size: 0.78rem;"><?php echo date('M d, Y', strtotime($app['applied'])); ?></td>
                        <td class="fw-bold text-dark"><?php echo $app['gpa']; ?></td>
                        <td class="text-muted"><?php echo $app['income']; ?></td>
                        <td>
                            <?php
                            $hc = $app['hod_status'] === 'Recommended' ? 'bg-success-light text-success' : 'bg-warning-light text-warning';
                            ?>
                            <span class="badge rounded-pill px-2 py-1 <?php echo $hc; ?>"><?php echo $app['hod_status']; ?></span>
                        </td>
                        <td>
                            <?php
                            $ac = ['Approved' => 'bg-success-light text-success', 'Pending' => 'bg-warning-light text-warning', 'Rejected' => 'bg-danger-light text-danger'];
                            $bc = $ac[$app['admin_status']] ?? 'bg-light text-muted';
                            ?>
                            <span class="badge rounded-pill px-2 py-1 <?php echo $bc; ?>"><?php echo $app['admin_status']; ?></span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-custom-sm btn-outline-info" title="View Full Application"
                                data-bs-toggle="modal" data-bs-target="#reportModal"
                                data-id="<?php echo $app['id']; ?>"
                                data-name="<?php echo htmlspecialchars($app['name']); ?>"
                                data-roll="<?php echo $app['roll']; ?>"
                                data-scheme="<?php echo htmlspecialchars($app['scheme']); ?>"
                                data-applied="<?php echo $app['applied']; ?>"
                                data-gpa="<?php echo $app['gpa']; ?>"
                                data-income="<?php echo $app['income']; ?>"
                                data-hod="<?php echo $app['hod_status']; ?>"
                                data-admin="<?php echo $app['admin_status']; ?>">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex align-items-center justify-content-between mt-4 flex-wrap gap-3">
            <span class="text-muted" style="font-size: 0.85rem;">Showing <?php echo count($welfare_applications); ?> CSE welfare candidates</span>
            <nav>
                <ul class="pagination pagination-sm mb-0" style="gap: 4px;">
                    <li class="page-item disabled"><a class="page-link border-0 rounded-circle" href="#"><i class="fa-solid fa-chevron-left"></i></a></li>
                    <li class="page-item active"><a class="page-link border-0 rounded-circle" href="#">1</a></li>
                    <li class="page-item"><a class="page-link border-0 rounded-circle" href="#">2</a></li>
                    <li class="page-item"><a class="page-link border-0 rounded-circle" href="#"><i class="fa-solid fa-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<!-- ── View Application Modal ───────────────────────────────────────────── -->
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-primary-gradient text-white border-0 p-4">
                <h5 class="modal-title fw-bold mb-0" id="reportModalLabel">Application Details — #<span id="rm-id"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-column gap-3">
                    <div class="row g-2 bg-light rounded-3 p-3">
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">Student Name</div><div class="col-7 fw-bold text-dark" id="rm-name" style="font-size: 0.88rem;"></div>
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">Roll Number</div><div class="col-7 text-dark" id="rm-roll" style="font-size: 0.88rem;"></div>
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">GPA</div><div class="col-7 fw-bold text-success" id="rm-gpa" style="font-size: 0.88rem;"></div>
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">Family Income</div><div class="col-7 text-dark" id="rm-income" style="font-size: 0.88rem;"></div>
                    </div>
                    <div class="row g-2 rounded-3 border p-3">
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">Scheme Applied</div><div class="col-7 fw-semibold text-primary" id="rm-scheme" style="font-size: 0.85rem;"></div>
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">Applied Date</div><div class="col-7 text-dark font-monospace" id="rm-applied" style="font-size: 0.82rem;"></div>
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">HOD Status</div><div class="col-7" id="rm-hod-badge"></div>
                        <div class="col-5 text-muted fw-semibold" style="font-size: 0.85rem;">Admin Status</div><div class="col-7" id="rm-admin-badge"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="alert('Submitting HOD recommendation to admin committee...');" data-bs-dismiss="modal">
                    <i class="fa-solid fa-stamp me-1"></i>Recommend to Admin
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Populate report modal
document.getElementById('reportModal').addEventListener('show.bs.modal', function(e) {
    const b = e.relatedTarget;
    document.getElementById('rm-id').textContent     = b.dataset.id;
    document.getElementById('rm-name').textContent   = b.dataset.name;
    document.getElementById('rm-roll').textContent   = b.dataset.roll;
    document.getElementById('rm-gpa').textContent    = b.dataset.gpa;
    document.getElementById('rm-income').textContent = b.dataset.income;
    document.getElementById('rm-scheme').textContent = b.dataset.scheme;
    document.getElementById('rm-applied').textContent= b.dataset.applied;
    const hc = {'Recommended':'bg-success-light text-success','Pending':'bg-warning-light text-warning'};
    const ac = {'Approved':'bg-success-light text-success','Pending':'bg-warning-light text-warning','Rejected':'bg-danger-light text-danger'};
    document.getElementById('rm-hod-badge').innerHTML   = `<span class="badge rounded-pill px-2 py-1 ${hc[b.dataset.hod]||'bg-light'}">${b.dataset.hod}</span>`;
    document.getElementById('rm-admin-badge').innerHTML = `<span class="badge rounded-pill px-2 py-1 ${ac[b.dataset.admin]||'bg-light'}">${b.dataset.admin}</span>`;
});

document.addEventListener("DOMContentLoaded", function () {
    // GPA Line Chart
    new Chart(document.getElementById('gpaChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode(array_keys($semester_gpa)); ?>,
            datasets: [{ label: 'Avg GPA', data: <?php echo json_encode(array_values($semester_gpa)); ?>, borderColor: '#4f46e5', backgroundColor: 'rgba(79,70,229,0.06)', borderWidth: 2.5, tension: 0.35, fill: true, pointBackgroundColor: '#4f46e5', pointHoverRadius: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { min: 2.5, max: 4.0, ticks: { font: { size: 9 } } }, x: { ticks: { font: { size: 9 } } } } }
    });

    // Scheme Distribution Doughnut
    new Chart(document.getElementById('schemeChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode(array_keys($scheme_dist)); ?>,
            datasets: [{ data: <?php echo json_encode(array_values($scheme_dist)); ?>, backgroundColor: ['#4f46e5','#10b981','#f59e0b','#06b6d4'], borderWidth: 2, borderColor: '#fff' }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 9 } } } }, cutout: '65%' }
    });

    // Assignment Doughnut
    new Chart(document.getElementById('assignChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Submitted', 'Pending'],
            datasets: [{ data: [<?php echo $dept_stats['assignments_done']; ?>, <?php echo $dept_stats['assignments_total'] - $dept_stats['assignments_done']; ?>], backgroundColor: ['#10b981','#f1f5f9'], borderWidth: 2, borderColor: '#fff' }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, cutout: '72%' }
    });
});

// Report Filters
function applyReportFilters() {
    const q  = document.getElementById('reportSearch').value.toLowerCase();
    const hf = document.getElementById('reportHodFilter').value;
    const af = document.getElementById('reportAdminFilter').value;
    document.querySelectorAll('#reportTable tbody tr').forEach(row => {
        const m1 = row.dataset.search.includes(q);
        const m2 = hf === '' || row.dataset.hod === hf;
        const m3 = af === '' || row.dataset.admin === af;
        row.style.display = (m1 && m2 && m3) ? '' : 'none';
    });
}
document.getElementById('reportSearch').addEventListener('keyup', applyReportFilters);
document.getElementById('reportHodFilter').addEventListener('change', applyReportFilters);
document.getElementById('reportAdminFilter').addEventListener('change', applyReportFilters);
function resetReportFilters() {
    ['reportSearch','reportHodFilter','reportAdminFilter'].forEach(id => { const el = document.getElementById(id); el.tagName === 'INPUT' ? el.value = '' : el.selectedIndex = 0; });
    applyReportFilters();
}
</script>

<?php include '../includes/footer.php'; ?>
