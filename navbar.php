<?php
$page_title = isset($page_title) ? $page_title : 'Dashboard';
$is_admin   = (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false);
$is_hod     = (strpos($_SERVER['REQUEST_URI'], '/hod/')   !== false);
$role_label = $is_admin ? 'Administrator' : ($is_hod ? 'HOD' : 'User');
$user_name  = $is_admin ? 'Admin User'    : ($is_hod ? 'Dr. Alan Turing' : 'User');
$initials   = $is_admin ? 'AU'            : ($is_hod ? 'AT' : 'U');
?>

<!-- ── Main Content Wrapper (opened here, closed in footer.php) ── -->
<div id="content-wrapper">

<!-- ══ Top Navbar ══════════════════════════════════════════════ -->
<nav class="main-navbar" role="navigation" aria-label="Top navigation bar">

    <!-- Left: Toggle + Page Title -->
    <div class="d-flex align-items-center gap-3" style="min-width: 0;">
        <button id="sidebarCollapse" class="toggle-sidebar-btn" aria-label="Toggle sidebar" title="Toggle Sidebar">
            <i class="fa-solid fa-bars" style="font-size: 0.95rem;"></i>
        </button>
        <div class="d-none d-md-block" style="min-width:0;">
            <h6 class="navbar-page-title mb-0"><?php echo htmlspecialchars($page_title); ?></h6>
        </div>
    </div>

    <!-- Centre: Search bar -->
    <div class="nav-search-wrap">
        <div class="nav-search-inner">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" id="navGlobalSearch" placeholder="Search students, faculty, reports…" autocomplete="off" aria-label="Global search">
        </div>
    </div>

    <!-- Right: Icon actions + Profile -->
    <div class="nav-right">

        <!-- Notifications -->
        <div class="dropdown">
            <button class="nav-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications" id="notifDropdown">
                <i class="fa-regular fa-bell"></i>
                <span class="badge-dot"></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="notifDropdown"
                 style="min-width: 300px; border-radius: 14px; overflow: hidden;">
                <!-- Notif header -->
                <div class="d-flex align-items-center justify-content-between px-4 py-3" style="border-bottom: 1.5px solid #f1f5f9; background: #fafbff;">
                    <span class="fw-bold text-dark" style="font-size: 0.9rem;">Notifications</span>
                    <span class="badge rounded-pill" style="background: rgba(29,78,216,0.1); color: var(--color-primary); font-size: 0.72rem;">3 new</span>
                </div>
                <!-- Notif items -->
                <div style="max-height: 280px; overflow-y: auto;">
                    <?php
                    $notifs = [
                        ['icon' => 'fa-calendar-check', 'color' => '#059669', 'bg' => 'rgba(5,150,105,0.09)', 'title' => 'Leave Request Pending',    'sub' => 'Alice Johnson — Medical Leave',     'time' => '5 min ago'],
                        ['icon' => 'fa-shield-halved',  'color' => '#dc2626', 'bg' => 'rgba(220,38,38,0.09)', 'title' => 'New Grievance Filed',       'sub' => 'Bruce Wayne — Discrimination issue','time' => '32 min ago'],
                        ['icon' => 'fa-chart-pie',      'color' => '#1d4ed8', 'bg' => 'rgba(29,78,216,0.09)', 'title' => 'Monthly Report Ready',      'sub' => 'CSE Dept — July Welfare Summary',  'time' => '2 hrs ago'],
                    ];
                    foreach ($notifs as $n): ?>
                    <div class="d-flex align-items-start gap-3 px-4 py-3 notif-item" style="border-bottom: 1px solid #f8fafc; cursor: pointer; transition: background 0.15s;">
                        <div style="width:36px;height:36px;border-radius:10px;background:<?php echo $n['bg']; ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fa-solid <?php echo $n['icon']; ?>" style="color:<?php echo $n['color']; ?>;font-size:0.85rem;"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div class="fw-semibold text-dark" style="font-size:0.83rem;line-height:1.3;"><?php echo $n['title']; ?></div>
                            <div class="text-muted text-truncate" style="font-size:0.76rem;"><?php echo $n['sub']; ?></div>
                            <div style="font-size:0.72rem;color:#94a3b8;margin-top:2px;"><?php echo $n['time']; ?></div>
                        </div>
                        <span style="width:7px;height:7px;border-radius:50%;background:var(--color-primary);flex-shrink:0;margin-top:5px;"></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center py-3" style="border-top: 1.5px solid #f1f5f9;">
                    <a href="#" class="text-decoration-none fw-semibold" style="font-size: 0.82rem; color: var(--color-primary);">View all notifications</a>
                </div>
            </div>
        </div>

        <!-- Messages -->
        <div class="dropdown">
            <button class="nav-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Messages" id="msgDropdown">
                <i class="fa-regular fa-envelope"></i>
                <span class="badge-dot"></span>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="msgDropdown" style="min-width: 250px;">
                <h6 class="dropdown-header fw-bold text-dark" style="font-size: 0.82rem;">Messages</h6>
                <div class="dropdown-item" style="cursor:pointer;">
                    <i class="fa-regular fa-envelope text-primary"></i>
                    <div>
                        <div class="fw-semibold text-dark" style="font-size:0.83rem;">Welfare Committee</div>
                        <div class="text-muted" style="font-size:0.75rem;">July allocation confirmed.</div>
                    </div>
                </div>
                <div class="dropdown-item" style="cursor:pointer;">
                    <i class="fa-regular fa-envelope text-primary"></i>
                    <div>
                        <div class="fw-semibold text-dark" style="font-size:0.83rem;">HOD — Dr. Alan Turing</div>
                        <div class="text-muted" style="font-size:0.75rem;">Please review leave request #401.</div>
                    </div>
                </div>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item text-center" style="font-size:0.82rem;color:var(--color-primary);justify-content:center;">Open Inbox</a>
            </div>
        </div>

        <!-- Settings shortcut -->
        <?php if ($is_admin): ?>
        <a href="settings.php" class="nav-icon-btn" title="Settings" aria-label="Settings">
            <i class="fa-solid fa-sliders"></i>
        </a>
        <?php endif; ?>

        <div class="nav-divider"></div>

        <!-- Profile Dropdown -->
        <div class="dropdown">
            <a href="#" class="profile-toggle" data-bs-toggle="dropdown" aria-expanded="false" aria-label="User profile menu" id="profileDropdown">
                <div class="profile-avatar-wrap"><?php echo htmlspecialchars($initials); ?></div>
                <div class="d-none d-lg-block">
                    <div class="profile-name"><?php echo htmlspecialchars($user_name); ?></div>
                    <div class="profile-role"><?php echo htmlspecialchars($role_label); ?></div>
                </div>
                <i class="fa-solid fa-chevron-down profile-caret d-none d-lg-block"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                <li>
                    <div class="px-4 py-3 border-bottom" style="border-color: #f1f5f9 !important;">
                        <div class="fw-bold text-dark" style="font-size: 0.88rem;"><?php echo htmlspecialchars($user_name); ?></div>
                        <div class="text-muted" style="font-size: 0.78rem;"><?php echo strtolower(str_replace(' ', '.', $user_name)); ?>@swms.edu</div>
                    </div>
                </li>
                <li><a class="dropdown-item mt-1" href="#"><i class="fa-regular fa-circle-user"></i>My Profile</a></li>
                <li><a class="dropdown-item" href="<?php echo $is_admin ? 'settings.php' : '#'; ?>"><i class="fa-solid fa-sliders"></i>Settings</a></li>
                <li><a class="dropdown-item" href="#" onclick="alert('Opening help centre…');"><i class="fa-regular fa-circle-question"></i>Help Centre</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="#"
                       onclick="if(confirm('Log out of SWMS?')) { window.showToast && window.showToast('Logged Out','Session ended. Redirecting…','info'); }">
                        <i class="fa-solid fa-right-from-bracket"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="main-content">

<style>
.notif-item:hover { background: #f8faff; }
</style>
