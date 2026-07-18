<?php
$page_title = 'HOD Directory';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// Fetch HOD list and Audit Logs
$hods = MockDB::getHODList();
$audit_logs = MockDB::getAuditLogs();
?>

<!-- Page Header -->
<div class="page-title-box">
    <h3>Head of Departments (HOD) Directory</h3>
    <p>Monitor assigned welfare officers, coordinate student counseling, and track audit logs.</p>
</div>

<!-- HOD List Card -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header d-flex align-items-center justify-content-between">
        <h5 class="mb-0">Academic Branch Leaders</h5>
        <button class="btn btn-custom-sm btn-outline-primary" onclick="alert('Mock feature: Adding HOD profile');">
            <i class="fa-solid fa-plus me-1"></i> Register HOD
        </button>
    </div>
    
    <div class="custom-card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>HOD Name</th>
                        <th>Department</th>
                        <th>Institutional Email</th>
                        <th>Office Room</th>
                        <th>Active Support Cases</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hods as $hod): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-primary-light rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; font-size: 0.95rem;">
                                        <?php 
                                        $parts = explode(' ', $hod['name']);
                                        $initials = '';
                                        foreach ($parts as $p) {
                                            if (strpos($p, 'Dr.') === false && strpos($p, 'Prof.') === false) {
                                                $initials .= substr($p, 0, 1);
                                            }
                                        }
                                        echo $initials ? $initials : 'H';
                                        ?>
                                    </div>
                                    <span class="fw-bold text-dark"><?php echo htmlspecialchars($hod['name']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-primary border border-primary border-opacity-10 px-2 py-1"><?php echo htmlspecialchars($hod['dept']); ?></span>
                            </td>
                            <td>
                                <a href="mailto:<?php echo $hod['email']; ?>" class="text-decoration-none text-muted">
                                    <i class="fa-regular fa-envelope me-1"></i> <?php echo htmlspecialchars($hod['email']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($hod['office']); ?></td>
                            <td>
                                <span class="badge rounded-pill bg-danger-light text-danger px-2.5 py-1">
                                    <?php echo $hod['active_cases']; ?> Active Cases
                                </span>
                            </td>
                            <td class="text-end">
                                <button class="btn btn-custom-sm btn-outline-secondary" onclick="alert('Opening details for <?php echo htmlspecialchars($hod['name']); ?>');">
                                    Manage Profile
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Detailed Audit Logs -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header">
        <h5>Full Administration Audit Log</h5>
        <button class="btn btn-custom-sm btn-outline-secondary" onclick="alert('Exporting audit trail...');">
            <i class="fa-solid fa-download me-1"></i> Export Logs
        </button>
    </div>
    
    <div class="custom-card-body p-0">
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User (Actor)</th>
                        <th>System Role</th>
                        <th>Logged Activity Description</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($audit_logs as $log): ?>
                        <tr>
                            <td class="text-muted" style="width: 180px;"><?php echo date('M d, Y H:i:s', strtotime($log['timestamp'])); ?></td>
                            <td class="fw-bold text-dark"><?php echo htmlspecialchars($log['actor']); ?></td>
                            <td>
                                <span class="badge bg-light text-secondary"><?php echo htmlspecialchars($log['role']); ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-square-poll-horizontal text-primary-gradient"></i>
                                    <span><?php echo htmlspecialchars($log['action']); ?></span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
