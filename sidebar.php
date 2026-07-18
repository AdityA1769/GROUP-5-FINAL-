<?php
// Detect active page for nav highlighting
$current_page = basename($_SERVER['PHP_SELF']);
$is_admin = (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false);
$is_hod   = (strpos($_SERVER['REQUEST_URI'], '/hod/')   !== false);

function is_active(string $page): string {
    return basename($_SERVER['PHP_SELF']) === $page ? ' active' : '';
}
?>

<!-- ══ Sidebar ══════════════════════════════════════════════════ -->
<nav id="sidebar">

    <!-- Brand Header -->
    <div class="sidebar-header">
        <a href="dashboard.php" class="sidebar-brand" title="SWMS Home">
            <div class="brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <div>
                <span class="brand-text-primary">SW</span><span class="brand-text-accent">MS</span>
                <span class="brand-text-primary d-block" style="font-size: 0.6rem; font-weight: 600; letter-spacing: 1px; opacity: 0.6; margin-top: -2px;">WELFARE PORTAL</span>
            </div>
        </a>
    </div>

    <!-- ── Navigation Menu ── -->
    <ul class="sidebar-menu">

        <!-- Section: Core -->
        <li class="menu-section-label">Core</li>

        <li class="menu-item">
            <a href="dashboard.php" class="menu-link<?php echo is_active('dashboard.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-gauge-high"></i></span>
                <span>Dashboard</span>
            </a>
        </li>

        <?php if ($is_admin): ?>
        <!-- ── Admin Menu ── -->
        <li class="menu-section-label">Administration</li>

        <li class="menu-item">
            <a href="students.php" class="menu-link<?php echo is_active('students.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-users"></i></span>
                <span>Students</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="faculty.php" class="menu-link<?php echo is_active('faculty.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-user-tie"></i></span>
                <span>Faculty</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="departments.php" class="menu-link<?php echo is_active('departments.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-building-columns"></i></span>
                <span>Departments</span>
            </a>
        </li>

        <li class="menu-section-label">Academic</li>

        <li class="menu-item">
            <a href="#assignmentsMenu" class="menu-link" data-bs-toggle="collapse" aria-expanded="false">
                <span class="menu-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                <span>Assignments</span>
                <i class="fa-solid fa-chevron-down ms-auto" style="font-size:0.7rem; transition:transform 0.25s;"></i>
            </a>
            <div class="collapse" id="assignmentsMenu">
                <ul class="list-unstyled ps-4 mt-1" style="font-size: 0.85rem;">
                    <li><a href="#" class="menu-link py-2"><span class="menu-icon" style="width:24px;height:24px;font-size:0.7rem;"><i class="fa-solid fa-circle-dot"></i></span>All Assignments</a></li>
                    <li><a href="#" class="menu-link py-2"><span class="menu-icon" style="width:24px;height:24px;font-size:0.7rem;"><i class="fa-solid fa-circle-dot"></i></span>Pending Review</a></li>
                </ul>
            </div>
        </li>

        <li class="menu-item">
            <a href="#marksMenu" class="menu-link" data-bs-toggle="collapse" aria-expanded="false">
                <span class="menu-icon"><i class="fa-solid fa-chart-simple"></i></span>
                <span>Marks & GPA</span>
                <i class="fa-solid fa-chevron-down ms-auto" style="font-size:0.7rem; transition:transform 0.25s;"></i>
            </a>
            <div class="collapse" id="marksMenu">
                <ul class="list-unstyled ps-4 mt-1" style="font-size: 0.85rem;">
                    <li><a href="#" class="menu-link py-2"><span class="menu-icon" style="width:24px;height:24px;font-size:0.7rem;"><i class="fa-solid fa-circle-dot"></i></span>Semester Marks</a></li>
                    <li><a href="#" class="menu-link py-2"><span class="menu-icon" style="width:24px;height:24px;font-size:0.7rem;"><i class="fa-solid fa-circle-dot"></i></span>GPA Tracker</a></li>
                </ul>
            </div>
        </li>

        <li class="menu-section-label">Welfare</li>

        <li class="menu-item">
            <a href="#" class="menu-link<?php echo is_active('leave-approval.php'); ?>">
                <span class="menu-icon"><i class="fa-regular fa-calendar-check"></i></span>
                <span>Leave Requests</span>
                <span class="badge-count">3</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link<?php echo is_active('grievances.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <span>Grievances</span>
                <span class="badge-count">5</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link">
                <span class="menu-icon"><i class="fa-regular fa-bell"></i></span>
                <span>Notice Board</span>
            </a>
        </li>

        <li class="menu-section-label">Analytics</li>

        <li class="menu-item">
            <a href="reports.php" class="menu-link<?php echo is_active('reports.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-chart-pie"></i></span>
                <span>Reports</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="settings.php" class="menu-link<?php echo is_active('settings.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-sliders"></i></span>
                <span>Settings</span>
            </a>
        </li>

        <?php elseif ($is_hod): ?>
        <!-- ── HOD Menu ── -->
        <li class="menu-section-label">Department</li>

        <li class="menu-item">
            <a href="leave-approval.php" class="menu-link<?php echo is_active('leave-approval.php'); ?>">
                <span class="menu-icon"><i class="fa-regular fa-calendar-check"></i></span>
                <span>Leave Approval</span>
                <span class="badge-count">2</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="grievances.php" class="menu-link<?php echo is_active('grievances.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-shield-halved"></i></span>
                <span>Grievances</span>
                <span class="badge-count">3</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="department-report.php" class="menu-link<?php echo is_active('department-report.php'); ?>">
                <span class="menu-icon"><i class="fa-solid fa-chart-pie"></i></span>
                <span>Dept. Report</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link">
                <span class="menu-icon"><i class="fa-regular fa-bell"></i></span>
                <span>Notices</span>
            </a>
        </li>

        <?php endif; ?>

        <!-- ── Common bottom items ── -->
        <li class="menu-section-label">Account</li>

        <li class="menu-item">
            <a href="#" class="menu-link" onclick="showProfileSettings()">
                <span class="menu-icon"><i class="fa-regular fa-circle-user"></i></span>
                <span>My Profile</span>
            </a>
        </li>

        <li class="menu-item">
            <a href="#" class="menu-link" onclick="if(confirm('Are you sure you want to log out?')) { window.showToast('Logged Out', 'Session ended. Redirecting…', 'info'); }">
                <span class="menu-icon" style="background:rgba(220,38,38,0.1) !important; color: var(--color-danger) !important;"><i class="fa-solid fa-right-from-bracket"></i></span>
                <span style="color:#fca5a5;">Logout</span>
            </a>
        </li>

    </ul>
</nav>
<!-- End Sidebar -->

<script>
// Rotate chevrons on collapse toggle
document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(trigger => {
    const icon = trigger.querySelector('.fa-chevron-down');
    if (!icon) return;
    const target = document.querySelector(trigger.getAttribute('href') || trigger.dataset.bsTarget);
    if (target) {
        target.addEventListener('show.bs.collapse', () => icon.style.transform = 'rotate(180deg)');
        target.addEventListener('hide.bs.collapse', () => icon.style.transform = 'rotate(0deg)');
    }
});

function showProfileSettings() {
    if (typeof window.showToast === 'function') window.showToast('Profile', 'Opening user profile settings…', 'primary');
    else alert('Opening profile settings…');
}
</script>
