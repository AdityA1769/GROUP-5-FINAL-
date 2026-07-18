<?php
$page_title = 'Welfare Analytics & Reports';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// Fetch lists from mock DB
$schemes = MockDB::getWelfareSchemes();
$students = MockDB::getStudentsList();

// Process data for charts
$scheme_names = [];
$scheme_budgets = [];
$scheme_disbursed = [];
foreach ($schemes as $s) {
    $scheme_names[] = $s['name'];
    $scheme_budgets[] = $s['budget'];
    $scheme_disbursed[] = $s['disbursed'];
}

$status_counts = ['Funded' => 0, 'Pending' => 0, 'Rejected' => 0, 'Not Eligible' => 0];
foreach ($students as $student) {
    if (isset($status_counts[$student['status']])) {
        $status_counts[$student['status']]++;
    }
}
?>

<!-- Page Header -->
<div class="page-title-box">
    <h3>Welfare Analytics & Reports</h3>
    <p>Analyze disbursement metrics across welfare programs, inspect application allocations, and export data summaries.</p>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Bar Chart: Budgets vs Disbursed -->
    <div class="col-xl-8">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Budget vs. Disbursement by Scheme</h5>
            </div>
            <div class="custom-card-body">
                <div style="position: relative; height: 320px; width: 100%;">
                    <canvas id="budgetDisbursementChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Doughnut Chart: Student Application Status -->
    <div class="col-xl-4">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Application Status Mix</h5>
            </div>
            <div class="custom-card-body d-flex flex-column align-items-center justify-content-center">
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="statusDistributionChart"></canvas>
                </div>
                <div class="w-100 mt-4 d-flex justify-content-around text-center" style="font-size: 0.82rem;">
                    <div>
                        <span class="d-block fw-bold text-success"><?php echo $status_counts['Funded']; ?></span>
                        <span class="text-muted">Funded</span>
                    </div>
                    <div>
                        <span class="d-block fw-bold text-warning"><?php echo $status_counts['Pending']; ?></span>
                        <span class="text-muted">Pending</span>
                    </div>
                    <div>
                        <span class="d-block fw-bold text-danger"><?php echo $status_counts['Rejected']; ?></span>
                        <span class="text-muted">Rejected</span>
                    </div>
                    <div>
                        <span class="d-block fw-bold text-secondary"><?php echo $status_counts['Not Eligible']; ?></span>
                        <span class="text-muted">Ineligible</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Report Generator Parameters -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header">
        <h5>On-Demand Report Generator</h5>
    </div>
    <div class="custom-card-body">
        <form id="reportForm" onsubmit="event.preventDefault(); triggerReportGeneration();">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Academic Term</label>
                    <select class="form-select" id="reportTerm" style="border-radius: 8px;">
                        <option value="2026-fall" selected>Fall Semester 2026</option>
                        <option value="2026-spring">Spring Semester 2026</option>
                        <option value="2025-fall">Fall Semester 2025</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Welfare Program / Scheme</label>
                    <select class="form-select" id="reportScheme" style="border-radius: 8px;">
                        <option value="all" selected>All Schemes & Grants</option>
                        <?php foreach ($schemes as $s): ?>
                            <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                        <?php endselect; ?>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label text-muted fw-semibold" style="font-size: 0.8rem;">Export File Format</label>
                    <select class="form-select" id="reportFormat" style="border-radius: 8px;">
                        <option value="pdf" selected>Portable Document (PDF)</option>
                        <option value="xlsx">Excel Spreadsheet (XLSX)</option>
                        <option value="csv">Comma Separated Values (CSV)</option>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100" style="height: 38px;">
                        <i class="fa-solid fa-file-export me-1.5"></i> Export Report
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Budget vs. Disbursement Bar Chart
    const ctxBar = document.getElementById('budgetDisbursementChart').getContext('2d');
    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode(array_map(function($n) { return strlen($n) > 25 ? substr($n, 0, 22) . '...' : $n; }, $scheme_names)); ?>,
            datasets: [
                {
                    label: 'Approved Budget ($)',
                    data: <?php echo json_encode($scheme_budgets); ?>,
                    backgroundColor: 'rgba(79, 70, 229, 0.15)',
                    borderColor: '#4f46e5',
                    borderWidth: 1.5,
                    borderRadius: 4
                },
                {
                    label: 'Disbursed Funds ($)',
                    data: <?php echo json_encode($scheme_disbursed); ?>,
                    backgroundColor: 'rgba(16, 185, 129, 0.85)',
                    borderColor: '#10b981',
                    borderWidth: 1.5,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { family: 'Plus Jakarta Sans', size: 11, weight: '500' },
                        color: '#475569'
                    }
                },
                tooltip: {
                    padding: 12,
                    cornerRadius: 8,
                    bodyFont: { family: 'Inter' }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        font: { family: 'Inter', size: 10 },
                        color: '#64748b'
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { family: 'Plus Jakarta Sans', size: 10 },
                        color: '#64748b'
                    }
                }
            }
        }
    });

    // 2. Status Distribution Doughnut Chart
    const ctxDoughnut = document.getElementById('statusDistributionChart').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: ['Funded', 'Pending', 'Rejected', 'Ineligible'],
            datasets: [{
                data: [
                    <?php echo $status_counts['Funded']; ?>,
                    <?php echo $status_counts['Pending']; ?>,
                    <?php echo $status_counts['Rejected']; ?>,
                    <?php echo $status_counts['Not Eligible']; ?>
                ],
                backgroundColor: [
                    '#10b981', // green
                    '#f59e0b', // warning orange
                    '#ef4444', // danger red
                    '#94a3b8'  // slate gray
                ],
                borderWidth: 3,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    padding: 12,
                    cornerRadius: 8,
                    bodyFont: { family: 'Inter' }
                }
            },
            cutout: '70%'
        }
    });
});

// Dynamic Alert / Toast on Submission
function triggerReportGeneration() {
    const format = document.getElementById('reportFormat').value.toUpperCase();
    const term = document.getElementById('reportTerm').options[document.getElementById('reportTerm').selectedIndex].text;
    
    if (typeof window.showToast === 'function') {
        window.showToast('Report Downloaded', `Successfully compiled and downloaded the ${format} report ledger for ${term}.`, 'success');
    } else {
        alert(`Exporting ${format} document for ${term}`);
    }
}
</script>

<?php
include '../includes/footer.php';
?>
