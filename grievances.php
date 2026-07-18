<?php
$page_title = 'Grievances Management';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// ── Dummy PHP Data ──────────────────────────────────────────────────────────
$grievances = [
    ['id' => 301, 'name' => 'George Lucas',    'roll' => 'CS2025064', 'dept' => 'CSE', 'subject' => 'Severe Stress & Exam Anxiety',              'desc' => 'Student is struggling with overwhelming stress from academic workloads and requests a psychological counseling session with the campus wellness centre.',                                       'assigned_hod' => 'Dr. Alan Turing',    'severity' => 'High',     'status' => 'Scheduled',  'date' => '2026-07-16', 'session' => '2026-07-18 at 02:00 PM'],
    ['id' => 302, 'name' => 'Hannah Baker',    'roll' => 'IT2024056', 'dept' => 'IT',  'subject' => 'Bullying & Peer Harassment in Labs',       'desc' => 'Student reports persistent harassment and bullying behaviour by a peer group during laboratory sessions. Requests immediate departmental welfare intervention.',                                  'assigned_hod' => 'Prof. Grace Hopper', 'severity' => 'Critical', 'status' => 'In Progress','date' => '2026-07-15', 'session' => 'Under investigation'],
    ['id' => 303, 'name' => 'Ian Malcolm',     'roll' => 'ME2025078', 'dept' => 'ME',  'subject' => 'Hostel Accommodation Accessibility Issue',  'desc' => 'Student fitted with prosthetic leg requests ground-floor hostel room assignment for ease of mobility and safety.',                                                                          'assigned_hod' => 'Dr. Richard Feynman','severity' => 'Medium',   'status' => 'Resolved',   'date' => '2026-07-12', 'session' => 'Resolved on 2026-07-12'],
    ['id' => 304, 'name' => 'Julia Roberts',   'roll' => 'EC2024099', 'dept' => 'ECE', 'subject' => 'Financial Stress & Scholarship Delay',     'desc' => 'Student is overwhelmed due to long delays in external scholarship disbursement and requests a mental wellness follow-up counseling appointment.',                                              'assigned_hod' => 'Dr. John Bardeen',   'severity' => 'Medium',   'status' => 'Pending',    'date' => '2026-07-10', 'session' => 'Not yet scheduled'],
    ['id' => 305, 'name' => 'Alice Johnson',   'roll' => 'CS2024045', 'dept' => 'CSE', 'subject' => 'Academic Pressure & Mental Fatigue',       'desc' => 'Student reports persistent mental fatigue due to a dense assignment schedule, part-time work obligations, and lack of academic support. Requests HOD counseling meeting.',                    'assigned_hod' => 'Dr. Alan Turing',    'severity' => 'High',     'status' => 'Pending',    'date' => '2026-07-14', 'session' => 'Not yet scheduled'],
    ['id' => 306, 'name' => 'Bruce Wayne',     'roll' => 'CS2024002', 'dept' => 'CSE', 'subject' => 'Discrimination in Study Group Allocation',  'desc' => 'Student alleges systematic exclusion from collaborative study groups in the final year project module by certain faculty supervisors.',                                                             'assigned_hod' => 'Dr. Alan Turing',    'severity' => 'Critical', 'status' => 'Pending',    'date' => '2026-07-13', 'session' => 'Not yet scheduled'],
];

$stats = [
    'total'       => count($grievances),
    'pending'     => count(array_filter($grievances, fn($g) => $g['status'] === 'Pending')),
    'in_progress' => count(array_filter($grievances, fn($g) => $g['status'] === 'In Progress' || $g['status'] === 'Scheduled')),
    'resolved'    => count(array_filter($grievances, fn($g) => $g['status'] === 'Resolved')),
    'critical'    => count(array_filter($grievances, fn($g) => $g['severity'] === 'Critical')),
];
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" style="font-size: 0.85rem;">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Home</a></li>
        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">HOD</a></li>
        <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Grievances</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="page-title-box">
    <h3>Student Grievances Management</h3>
    <p>Monitor student welfare complaints, schedule counseling sessions, and coordinate resolutions across your department.</p>
</div>

<!-- ── Dashboard Summary Cards ─────────────────────────────────────────── -->
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3 col-xl">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Total Grievances</h6>
                    <h3 class="mb-0 fw-bold"><?php echo $stats['total']; ?></h3>
                    <small class="text-muted d-block mt-1">This term</small>
                </div>
                <div class="card-icon-container bg-primary-light text-primary">
                    <i class="fa-solid fa-circle-question"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Pending</h6>
                    <h3 class="mb-0 fw-bold text-warning"><?php echo $stats['pending']; ?></h3>
                    <small class="text-warning fw-bold d-block mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Unresolved</small>
                </div>
                <div class="card-icon-container bg-warning-light text-warning">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">In Progress</h6>
                    <h3 class="mb-0 fw-bold text-info"><?php echo $stats['in_progress']; ?></h3>
                    <small class="text-info fw-bold d-block mt-1">Active sessions</small>
                </div>
                <div class="card-icon-container bg-info-light text-info">
                    <i class="fa-solid fa-spinner"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Resolved</h6>
                    <h3 class="mb-0 fw-bold text-success"><?php echo $stats['resolved']; ?></h3>
                    <small class="text-success fw-bold d-block mt-1"><i class="fa-solid fa-circle-check me-1"></i>Closed</small>
                </div>
                <div class="card-icon-container bg-success-light text-success">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 col-xl">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Critical Cases</h6>
                    <h3 class="mb-0 fw-bold text-danger"><?php echo $stats['critical']; ?></h3>
                    <small class="text-danger fw-bold d-block mt-1">Immediate action</small>
                </div>
                <div class="card-icon-container bg-danger-light text-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Grievances Table ─────────────────────────────────────────────────── -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0">Grievance Inbox</h5>
        <button class="btn btn-custom-sm btn-outline-secondary" onclick="alert('Exporting grievance report...');">
            <i class="fa-solid fa-file-export me-1"></i>Export
        </button>
    </div>
    <div class="custom-card-body">
        <!-- Search & Filter -->
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <div class="input-group" style="border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1;">
                    <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="grievSearch" class="form-control border-0 px-2" placeholder="Search by student name, roll, or issue...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="grievSeverity" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;">
                    <option value="">All Severities</option>
                    <option value="Critical">Critical</option>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="grievStatus" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Scheduled">Scheduled</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Resolved">Resolved</option>
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-outline-secondary w-100" style="border-radius: 8px;" onclick="resetGrievFilters()">Reset</button>
            </div>
        </div>

        <!-- Responsive Table -->
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover" id="grievTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Reported Issue</th>
                        <th>Severity</th>
                        <th>Filed On</th>
                        <th>Session Date</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grievances as $g): ?>
                    <tr data-search="<?php echo strtolower($g['name'] . ' ' . $g['roll'] . ' ' . $g['subject']); ?>"
                        data-severity="<?php echo $g['severity']; ?>"
                        data-status="<?php echo $g['status']; ?>">
                        <td class="text-muted fw-semibold" style="font-size: 0.8rem;">#<?php echo $g['id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                    style="width: 36px; height: 36px; font-size: 0.8rem; background: linear-gradient(135deg, #4f46e5, #7c3aed);">
                                    <?php $p = explode(' ', $g['name']); echo strtoupper(substr($p[0],0,1).substr(end($p),0,1)); ?>
                                </div>
                                <div>
                                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;"><?php echo htmlspecialchars($g['name']); ?></span>
                                    <small class="text-muted"><?php echo $g['roll']; ?> &bull; <?php echo $g['dept']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 0.88rem;"
                            title="<?php echo htmlspecialchars($g['subject']); ?>">
                            <?php echo htmlspecialchars($g['subject']); ?>
                        </td>
                        <td>
                            <?php
                            $sc = ['Critical' => 'bg-danger text-white', 'High' => 'bg-danger-light text-danger', 'Medium' => 'bg-warning-light text-warning', 'Low' => 'bg-success-light text-success'];
                            $bc = $sc[$g['severity']] ?? 'bg-light text-muted';
                            ?>
                            <span class="badge rounded-pill px-2 py-1 <?php echo $bc; ?>"><?php echo $g['severity']; ?></span>
                        </td>
                        <td class="text-muted font-monospace" style="font-size: 0.78rem;"><?php echo date('M d, Y', strtotime($g['date'])); ?></td>
                        <td class="text-dark" style="font-size: 0.82rem;"><?php echo htmlspecialchars($g['session']); ?></td>
                        <td>
                            <?php
                            $ss = ['Pending' => 'bg-warning-light text-warning', 'Scheduled' => 'bg-primary-light text-primary', 'In Progress' => 'bg-info-light text-info', 'Resolved' => 'bg-success-light text-success'];
                            $sb = $ss[$g['status']] ?? 'bg-light text-muted';
                            ?>
                            <span class="badge rounded-pill px-2 py-1 <?php echo $sb; ?>" id="griev-status-<?php echo $g['id']; ?>"><?php echo $g['status']; ?></span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-custom-sm btn-outline-info" title="View Details"
                                    data-bs-toggle="modal" data-bs-target="#grievModal"
                                    data-id="<?php echo $g['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($g['name']); ?>"
                                    data-roll="<?php echo $g['roll']; ?>"
                                    data-dept="<?php echo $g['dept']; ?>"
                                    data-subject="<?php echo htmlspecialchars($g['subject']); ?>"
                                    data-desc="<?php echo htmlspecialchars($g['desc']); ?>"
                                    data-severity="<?php echo $g['severity']; ?>"
                                    data-status="<?php echo $g['status']; ?>"
                                    data-date="<?php echo $g['date']; ?>"
                                    data-session="<?php echo htmlspecialchars($g['session']); ?>"
                                    data-hod="<?php echo htmlspecialchars($g['assigned_hod']); ?>">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <?php if (in_array($g['status'], ['Pending', 'Scheduled', 'In Progress'])): ?>
                                <button class="btn btn-custom-sm btn-outline-success" title="Mark Resolved"
                                    onclick="resolveGrievance(<?php echo $g['id']; ?>, '<?php echo htmlspecialchars($g['name']); ?>')">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                                <button class="btn btn-custom-sm btn-outline-danger" title="Dismiss / Escalate"
                                    onclick="dismissGrievance(<?php echo $g['id']; ?>, '<?php echo htmlspecialchars($g['name']); ?>')">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                                <?php else: ?>
                                <span class="text-muted" style="font-size: 0.75rem; white-space: nowrap;"><i class="fa-solid fa-circle-check text-success me-1"></i>Closed</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex align-items-center justify-content-between mt-4 flex-wrap gap-3">
            <span class="text-muted" style="font-size: 0.85rem;">Showing <?php echo count($grievances); ?> grievances this term</span>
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

<!-- ── View Details Modal ────────────────────────────────────────────────── -->
<div class="modal fade" id="grievModal" tabindex="-1" aria-labelledby="grievModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header border-0 p-4" style="background: linear-gradient(135deg, #1e293b, #334155);">
                <div>
                    <h5 class="modal-title fw-bold mb-0 text-white" id="grievModalLabel">Grievance Case File</h5>
                    <small class="text-white opacity-60" id="gm-id-label">Case #—</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-user text-primary me-2"></i>Student Profile</h6>
                            <div class="d-flex flex-column gap-2" style="font-size: 0.88rem;">
                                <div class="d-flex justify-content-between"><span class="text-muted">Name</span><span class="fw-semibold text-dark" id="gm-name"></span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Roll No.</span><span class="fw-semibold text-dark" id="gm-roll"></span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Department</span><span class="fw-semibold text-dark" id="gm-dept"></span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Assigned HOD</span><span class="fw-semibold text-dark" id="gm-hod"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-shield-halved text-primary me-2"></i>Case Metadata</h6>
                            <div class="d-flex flex-column gap-2" style="font-size: 0.88rem;">
                                <div class="d-flex justify-content-between"><span class="text-muted">Filed On</span><span class="fw-semibold text-dark" id="gm-date"></span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Severity</span><span id="gm-severity-badge"></span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Status</span><span id="gm-status-badge"></span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Session</span><span class="fw-semibold text-dark" id="gm-session" style="font-size: 0.82rem;"></span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-tag text-primary me-2"></i>Reported Issue</h6>
                        <p class="text-dark fw-semibold mb-2" id="gm-subject"></p>
                        <div class="border rounded-3 p-3" style="background: #fafbff;">
                            <p class="text-muted mb-0" id="gm-desc" style="font-size: 0.88rem; line-height: 1.6;"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-outline-danger" id="gm-dismiss-btn">
                    <i class="fa-solid fa-xmark me-1"></i>Dismiss
                </button>
                <button type="button" class="btn btn-success" id="gm-resolve-btn">
                    <i class="fa-solid fa-check me-1"></i>Mark Resolved
                </button>
            </div>
        </div>
    </div>
</div>

<script>
const grievModal = document.getElementById('grievModal');
grievModal.addEventListener('show.bs.modal', function(e) {
    const b = e.relatedTarget;
    const id = b.dataset.id, name = b.dataset.name, st = b.dataset.status, sev = b.dataset.severity;
    document.getElementById('gm-id-label').textContent  = 'Case #' + id;
    document.getElementById('gm-name').textContent      = name;
    document.getElementById('gm-roll').textContent      = b.dataset.roll;
    document.getElementById('gm-dept').textContent      = b.dataset.dept;
    document.getElementById('gm-hod').textContent       = b.dataset.hod;
    document.getElementById('gm-date').textContent      = b.dataset.date;
    document.getElementById('gm-session').textContent   = b.dataset.session;
    document.getElementById('gm-subject').textContent   = b.dataset.subject;
    document.getElementById('gm-desc').textContent      = b.dataset.desc;
    const sc = {Critical:'bg-danger text-white', High:'bg-danger-light text-danger', Medium:'bg-warning-light text-warning', Low:'bg-success-light text-success'};
    document.getElementById('gm-severity-badge').innerHTML = `<span class="badge rounded-pill px-2 py-1 ${sc[sev]||'bg-light'}">${sev}</span>`;
    const ss = {Pending:'bg-warning-light text-warning', Scheduled:'bg-primary-light text-primary', 'In Progress':'bg-info-light text-info', Resolved:'bg-success-light text-success'};
    document.getElementById('gm-status-badge').innerHTML  = `<span class="badge rounded-pill px-2 py-1 ${ss[st]||'bg-light'}">${st}</span>`;
    const open = !['Resolved'].includes(st);
    document.getElementById('gm-resolve-btn').style.display  = open ? '' : 'none';
    document.getElementById('gm-dismiss-btn').style.display  = open ? '' : 'none';
    document.getElementById('gm-resolve-btn').onclick = () => { bootstrap.Modal.getInstance(grievModal).hide(); resolveGrievance(id, name); };
    document.getElementById('gm-dismiss-btn').onclick = () => { bootstrap.Modal.getInstance(grievModal).hide(); dismissGrievance(id, name); };
});

function resolveGrievance(id, name) {
    const el = document.getElementById('griev-status-' + id);
    if (el) { el.className = 'badge rounded-pill px-2 py-1 bg-success-light text-success'; el.textContent = 'Resolved'; }
    if (typeof window.showToast === 'function') window.showToast('Grievance Resolved', `Case for ${name} has been marked resolved.`, 'success');
    else alert('Resolved: ' + name);
}
function dismissGrievance(id, name) {
    const el = document.getElementById('griev-status-' + id);
    if (el) { el.className = 'badge rounded-pill px-2 py-1 bg-danger-light text-danger'; el.textContent = 'Dismissed'; }
    if (typeof window.showToast === 'function') window.showToast('Case Dismissed', `Grievance for ${name} has been escalated for admin review.`, 'danger');
    else alert('Dismissed: ' + name);
}

// Filters
function applyGrievFilters() {
    const q  = document.getElementById('grievSearch').value.toLowerCase();
    const sv = document.getElementById('grievSeverity').value;
    const st = document.getElementById('grievStatus').value;
    document.querySelectorAll('#grievTable tbody tr').forEach(row => {
        const m1 = row.dataset.search.includes(q);
        const m2 = sv === '' || row.dataset.severity === sv;
        const m3 = st === '' || row.dataset.status === st;
        row.style.display = (m1 && m2 && m3) ? '' : 'none';
    });
}
document.getElementById('grievSearch').addEventListener('keyup', applyGrievFilters);
document.getElementById('grievSeverity').addEventListener('change', applyGrievFilters);
document.getElementById('grievStatus').addEventListener('change', applyGrievFilters);
function resetGrievFilters() {
    ['grievSearch','grievSeverity','grievStatus'].forEach(id => { const el = document.getElementById(id); el.tagName === 'INPUT' ? el.value = '' : el.selectedIndex = 0; });
    applyGrievFilters();
}
</script>

<?php include '../includes/footer.php'; ?>
