<?php
/**
 * SWMS - Modern HOD Dashboard Overview (CSE Department ERP Style)
 */

$page_title = 'HOD Overview';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// HOD CSE Context State Variables
$dept_name = 'Computer Science & Engineering';
$dept_code = 'CSE';

// Dummy PHP Arrays (Simulation of HOD Database State)
$stats = [
    'total_students' => 280,
    'faculty_count' => 6,
    'pending_leaves' => 2,
    'pending_grievances' => 1,
    'assignment_progress' => 84, // percentage completion rate
    'dept_notices' => 4
];

$recent_leaves = [
    ['id' => 401, 'name' => 'Alice Johnson', 'roll' => 'CS2024045', 'type' => 'Medical (Hospitalization)', 'status' => 'Pending', 'duration' => '7 days'],
    ['id' => 402, 'name' => 'David Miller', 'roll' => 'CS2025121', 'type' => 'Emergency Travel', 'status' => 'Recommended', 'duration' => '4 days'],
    ['id' => 405, 'name' => 'John Doe', 'roll' => 'CS2023001', 'type' => 'Sick Leave', 'status' => 'Approved', 'duration' => '2 days']
];

$pending_grievances = [
    ['id' => 301, 'name' => 'George Lucas', 'roll' => 'CS2025064', 'subject' => 'Severe Stress & Exam Anxiety', 'severity' => 'High', 'status' => 'Scheduled'],
    ['id' => 305, 'name' => 'Alice Johnson', 'roll' => 'CS2024045', 'subject' => 'Financial scholarship delay', 'severity' => 'Medium', 'status' => 'Pending']
];

$dept_notices_list = [
    ['title' => 'Final Year Project Viva Timeline', 'date' => '2026-07-16', 'type' => 'Academic'],
    ['title' => 'Welfare Grant Verification for CSE Candidates', 'date' => '2026-07-15', 'type' => 'Welfare'],
    ['title' => 'HOD Counseling Sessions Schedule', 'date' => '2026-07-12', 'type' => 'Counseling']
];

// Charts Datasets
$performance_data = [
    'labels' => ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4', 'Sem 5', 'Sem 6'],
    'gpa' => [3.15, 3.28, 3.42, 3.39, 3.52, 3.48]
];

$assignment_data = [
    'labels' => ['Completed On Time', 'Submitted Late', 'Pending Review', 'Unsubmitted'],
    'values' => [72, 12, 10, 6]
];
?>

<!-- Page Header & Action Buttons -->
<div class="page-title-box d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div>
        <h3>Department Welfare & Academic Portal</h3>
        <p>Logged in as **Dr. Alan Turing** (Head of <?php echo $dept_name; ?> Department)</p>
    </div>
    <!-- Quick Actions Panel -->
    <div class="d-flex gap-2 flex-wrap">
        <a href="leave-approval.php" class="btn btn-custom-sm btn-outline-primary">
            <i class="fa-solid fa-calendar-check me-1.5"></i>Approve Leave
        </a>
        <a href="grievances.php" class="btn btn-custom-sm btn-outline-primary">
            <i class="fa-solid fa-circle-question me-1.5"></i>Review Grievance
        </a>
        <a href="department-report.php" class="btn btn-custom-sm btn-outline-primary">
            <i class="fa-solid fa-file-invoice me-1.5"></i>View Reports
        </a>
        <button class="btn btn-custom-sm btn-primary" onclick="publishDeptNotice()">
            <i class="fa-solid fa-bullhorn me-1.5"></i>Publish Notice
        </button>
    </div>
</div>

<!-- ================= DEPARTMENT OVERVIEW STATS ================= -->
<div class="row g-4 mb-4">
    <!-- Total Students -->
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.82rem;">Total Students</h6>
                    <h3 class="mb-0 fw-bold"><?php echo $stats['total_students']; ?></h3>
                    <small class="text-muted d-block mt-2">Active in CSE</small>
                </div>
                <div class="card-icon-container bg-primary-light text-primary">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Faculty Count -->
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.82rem;">Faculty Advisors</h6>
                    <h3 class="mb-0 fw-bold"><?php echo $stats['faculty_count']; ?></h3>
                    <small class="text-muted d-block mt-2">CSE Staff</small>
                </div>
                <div class="card-icon-container bg-info-light text-info">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pending Leaves -->
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.82rem;">Pending Leaves</h6>
                    <h3 class="mb-0 fw-bold text-warning"><?php echo $stats['pending_leaves']; ?></h3>
                    <small class="text-danger fw-bold d-block mt-2">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> Awaiting HOD
                    </small>
                </div>
                <div class="card-icon-container bg-warning-light text-warning">
                    <i class="fa-solid fa-calendar-day"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pending Grievances -->
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.82rem;">Grievances</h6>
                    <h3 class="mb-0 fw-bold text-danger"><?php echo $stats['pending_grievances']; ?></h3>
                    <small class="text-danger fw-bold d-block mt-2">In progress</small>
                </div>
                <div class="card-icon-container bg-danger-light text-danger">
                    <i class="fa-solid fa-hand-holding-hand"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignment Progress -->
    <div class="col-12 col-md-4 col-xl-2.5">
        <div class="card dashboard-card">
            <div class="custom-card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div>
                        <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.82rem;">Assignment Rate</h6>
                        <h4 class="mb-0 fw-bold"><?php echo $stats['assignment_progress']; ?>%</h4>
                    </div>
                    <div class="card-icon-container bg-success-light text-success">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <div class="progress" style="height: 6px; border-radius: 3px; background-color: #f1f5f9;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $stats['assignment_progress']; ?>%; border-radius: 3px;" aria-valuenow="<?php echo $stats['assignment_progress']; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <small class="text-muted d-block mt-2">Completion status</small>
            </div>
        </div>
    </div>

    <!-- Active Department Notices -->
    <div class="col-6 col-md-4 col-xl-1.5" style="flex-grow: 1;">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.82rem;">Active Notices</h6>
                    <h3 class="mb-0 fw-bold"><?php echo $stats['dept_notices']; ?></h3>
                    <small class="text-muted d-block mt-2">Active bulletins</small>
                </div>
                <div class="card-icon-container bg-dark-light text-dark">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= CHARTS SECTION (2 COLUMNS) ================= -->
<div class="row g-4 mb-4">
    <!-- Chart 1: Department Performance -->
    <div class="col-12 col-lg-6">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Department GPA Performance Trends</h5>
            </div>
            <div class="custom-card-body">
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="performanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart 2: Assignment Completion -->
    <div class="col-12 col-lg-6">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Assignment Completion breakdown</h5>
            </div>
            <div class="custom-card-body">
                <div style="position: relative; height: 260px; width: 100%;">
                    <canvas id="assignmentCompletionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= RECENT TABLES (2 COLUMNS) ================= -->
<div class="row g-4 mb-4">
    <!-- Table 1: Recent Leave Requests -->
    <div class="col-12 col-lg-6">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Recent Leave Requests</h5>
                <a href="leave-approval.php" class="btn btn-custom-sm btn-outline-primary">View All</a>
            </div>
            <div class="custom-card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-custom table-hover" style="font-size: 0.88rem;">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Leave Type</th>
                                <th>Period</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_leaves as $rl): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-dark d-block"><?php echo htmlspecialchars($rl['name']); ?></span>
                                        <small class="text-muted"><?php echo htmlspecialchars($rl['roll']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($rl['type']); ?></td>
                                    <td><?php echo htmlspecialchars($rl['duration']); ?></td>
                                    <td>
                                        <?php
                                        $badge = 'bg-secondary';
                                        if ($rl['status'] === 'Approved' || $rl['status'] === 'Recommended') {
                                            $badge = 'bg-success-light text-success';
                                        } elseif ($rl['status'] === 'Pending') {
                                            $badge = 'bg-warning-light text-warning';
                                        }
                                        ?>
                                        <span class="badge px-2 py-0.5 rounded-pill <?php echo $badge; ?>"><?php echo htmlspecialchars($rl['status']); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Table 2: Pending Department Grievances -->
    <div class="col-12 col-lg-6">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5>Departmental Grievance Inbox</h5>
                <a href="grievances.php" class="btn btn-custom-sm btn-outline-primary">Manage Inbox</a>
            </div>
            <div class="custom-card-body p-0">
                <div class="table-responsive-custom">
                    <table class="table table-custom table-hover" style="font-size: 0.88rem;">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Logged Grievance Issue</th>
                                <th>Severity</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_grievances as $pg): ?>
                                <tr>
                                    <td>
                                        <span class="fw-bold text-dark d-block"><?php echo htmlspecialchars($pg['name']); ?></span>
                                        <small class="text-muted"><?php echo htmlspecialchars($pg['roll']); ?></small>
                                    </td>
                                    <td style="max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($pg['subject']); ?></td>
                                    <td>
                                        <?php 
                                        $badge = $pg['severity'] === 'High' ? 'bg-danger-light text-danger' : 'bg-warning-light text-warning';
                                        ?>
                                        <span class="badge px-2 py-0.5 rounded-pill <?php echo $badge; ?>"><?php echo htmlspecialchars($pg['severity']); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge px-2 py-0.5 bg-light text-dark border"><?php echo htmlspecialchars($pg['status']); ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // 1. Department Performance Chart (Line Chart)
    const ctxPerformance = document.getElementById('performanceChart').getContext('2d');
    new Chart(ctxPerformance, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($performance_data['labels']); ?>,
            datasets: [{
                label: 'Average GPA',
                data: <?php echo json_encode($performance_data['gpa']); ?>,
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.05)',
                borderWidth: 2.5,
                tension: 0.35,
                fill: true,
                pointBackgroundColor: '#4f46e5',
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { min: 2.5, max: 4.0, ticks: { font: { size: 9 } } },
                x: { ticks: { font: { size: 9 } } }
            }
        }
    });

    // 2. Assignment Completion Chart (Doughnut Chart)
    const ctxAssignment = document.getElementById('assignmentCompletionChart').getContext('2d');
    new Chart(ctxAssignment, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($assignment_data['labels']); ?>,
            datasets: [{
                data: <?php echo json_encode($assignment_data['values']); ?>,
                backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 9 } } }
            },
            cutout: '65%'
        }
    });
});

function publishDeptNotice() {
    const title = prompt("Enter Departmental Notice Title:");
    if (title) {
        if (typeof window.showToast === 'function') {
            window.showToast('Department Notice Posted', `Welfare bulletin "${title}" successfully posted on CSE announcement board.`, 'success');
        } else {
            alert(`Notice Published: "${title}"`);
        }
    }
}
</script>

<?php
include '../includes/footer.php';
?>
