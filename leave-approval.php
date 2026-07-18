<?php
$page_title = 'Leave Approval';
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';

// ── Dummy PHP Data ──────────────────────────────────────────────────────────
$leave_requests = [
    ['id' => 401, 'name' => 'Alice Johnson',   'roll' => 'CS2024045', 'dept' => 'CSE', 'type' => 'Medical (Hospitalization)',    'duration' => '7 days',  'from' => '2026-07-18', 'to' => '2026-07-25', 'proof' => 'medical_cert_cs045.pdf',     'status' => 'Pending',     'reason' => 'Acute appendectomy recovery phase requiring bed rest and follow-up visits.'],
    ['id' => 402, 'name' => 'David Miller',    'roll' => 'CS2025121', 'dept' => 'CSE', 'type' => 'Emergency Travel',             'duration' => '4 days',  'from' => '2026-07-16', 'to' => '2026-07-20', 'proof' => 'ticket_cs121.pdf',           'status' => 'Recommended', 'reason' => 'Sudden death in immediate family. Requires travel to hometown for last rites.'],
    ['id' => 403, 'name' => 'Bob Smith',       'roll' => 'ME2023089', 'dept' => 'ME',  'type' => 'Academic Term Extension',      'duration' => '10 days', 'from' => '2026-07-20', 'to' => '2026-07-30', 'proof' => 'self_declaration.pdf',       'status' => 'Pending',     'reason' => 'Working part-time to support family; delayed lab report submission needed.'],
    ['id' => 404, 'name' => 'Frank Castle',    'roll' => 'IT2024101', 'dept' => 'IT',  'type' => 'Medical Leave (Therapy)',      'duration' => '2 days',  'from' => '2026-07-15', 'to' => '2026-07-17', 'proof' => 'therapy_schedule.pdf',       'status' => 'Approved',    'reason' => 'Post-accident physical rehabilitation and therapy sessions.'],
    ['id' => 405, 'name' => 'Diana Prince',    'roll' => 'EC2025077', 'dept' => 'CSE', 'type' => 'Mental Health Leave',          'duration' => '3 days',  'from' => '2026-07-21', 'to' => '2026-07-24', 'proof' => 'counselor_note.pdf',         'status' => 'Pending',     'reason' => 'Ongoing anxiety and burnout certified by campus counseling center.'],
    ['id' => 406, 'name' => 'Clark Kent',      'roll' => 'ME2024018', 'dept' => 'ME',  'type' => 'Medical (Hospitalization)',    'duration' => '5 days',  'from' => '2026-07-19', 'to' => '2026-07-24', 'proof' => 'hospital_bill_me018.pdf',     'status' => 'Rejected',    'reason' => 'Hospitalization for viral fever treatment.'],
];

$stats = [
    'total'      => count($leave_requests),
    'pending'    => count(array_filter($leave_requests, fn($l) => $l['status'] === 'Pending')),
    'approved'   => count(array_filter($leave_requests, fn($l) => $l['status'] === 'Approved' || $l['status'] === 'Recommended')),
    'rejected'   => count(array_filter($leave_requests, fn($l) => $l['status'] === 'Rejected')),
];
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" style="font-size: 0.85rem;">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-muted">Home</a></li>
        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">HOD</a></li>
        <li class="breadcrumb-item active text-primary fw-medium" aria-current="page">Leave Approval</li>
    </ol>
</nav>

<!-- Page Header -->
<div class="page-title-box">
    <h3>Leave Approval Panel</h3>
    <p>Review student emergency leaves, medical extensions, and academic accommodation requests submitted for HOD recommendation.</p>
</div>

<!-- ── Dashboard Summary Cards ─────────────────────────────────────────── -->
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Total Requests</h6>
                    <h3 class="mb-0 fw-bold"><?php echo $stats['total']; ?></h3>
                    <small class="text-muted d-block mt-1">This semester</small>
                </div>
                <div class="card-icon-container bg-primary-light text-primary">
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Pending Review</h6>
                    <h3 class="mb-0 fw-bold text-warning"><?php echo $stats['pending']; ?></h3>
                    <small class="text-warning fw-bold d-block mt-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Awaiting HOD</small>
                </div>
                <div class="card-icon-container bg-warning-light text-warning">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Approved / Recommended</h6>
                    <h3 class="mb-0 fw-bold text-success"><?php echo $stats['approved']; ?></h3>
                    <small class="text-success fw-bold d-block mt-1"><i class="fa-solid fa-circle-check me-1"></i>Forwarded</small>
                </div>
                <div class="card-icon-container bg-success-light text-success">
                    <i class="fa-solid fa-thumbs-up"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.8rem;">Rejected</h6>
                    <h3 class="mb-0 fw-bold text-danger"><?php echo $stats['rejected']; ?></h3>
                    <small class="text-danger fw-bold d-block mt-1">Declined</small>
                </div>
                <div class="card-icon-container bg-danger-light text-danger">
                    <i class="fa-solid fa-thumbs-down"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── Leave Requests Table ─────────────────────────────────────────────── -->
<div class="card dashboard-card mb-4">
    <div class="custom-card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <h5 class="mb-0">Student Leave Requests</h5>
        <button class="btn btn-custom-sm btn-outline-secondary" onclick="alert('Exporting leave log to PDF...');">
            <i class="fa-solid fa-file-export me-1"></i>Export Log
        </button>
    </div>
    <div class="custom-card-body">
        <!-- Search & Filter -->
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <div class="input-group" style="border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1;">
                    <span class="input-group-text bg-white border-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="leaveSearch" class="form-control border-0 px-2" placeholder="Search by name or roll number...">
                </div>
            </div>
            <div class="col-md-3">
                <select id="leaveTypeFilter" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;">
                    <option value="">All Leave Types</option>
                    <option value="Medical">Medical</option>
                    <option value="Emergency">Emergency Travel</option>
                    <option value="Academic">Academic Extension</option>
                    <option value="Mental">Mental Health</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="leaveStatusFilter" class="form-select" style="border-radius: 8px; border: 1px solid #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Recommended">Recommended</option>
                    <option value="Approved">Approved</option>
                    <option value="Rejected">Rejected</option>
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-outline-secondary w-100" style="border-radius: 8px;" onclick="resetLeaveFilters()">Reset</button>
            </div>
        </div>

        <!-- Responsive Table -->
        <div class="table-responsive-custom">
            <table class="table table-custom table-hover" id="leaveTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student</th>
                        <th>Leave Type</th>
                        <th>Duration</th>
                        <th>Date Period</th>
                        <th>Proof Document</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leave_requests as $req): ?>
                    <tr data-status="<?php echo $req['status']; ?>" data-type="<?php echo $req['type']; ?>" data-name="<?php echo strtolower($req['name'] . ' ' . $req['roll']); ?>">
                        <td class="text-muted fw-semibold" style="font-size: 0.8rem;">#<?php echo $req['id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar bg-primary-light text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 0.8rem; flex-shrink: 0;">
                                    <?php
                                    $p = explode(' ', $req['name']);
                                    echo strtoupper(substr($p[0],0,1) . substr(end($p),0,1));
                                    ?>
                                </div>
                                <div>
                                    <span class="fw-bold text-dark d-block" style="font-size: 0.88rem;"><?php echo htmlspecialchars($req['name']); ?></span>
                                    <small class="text-muted"><?php echo htmlspecialchars($req['roll']); ?> &bull; <?php echo $req['dept']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td style="font-size: 0.88rem;"><?php echo htmlspecialchars($req['type']); ?></td>
                        <td><span class="badge bg-light text-dark border"><?php echo $req['duration']; ?></span></td>
                        <td class="text-muted font-monospace" style="font-size: 0.78rem;">
                            <?php echo date('M d', strtotime($req['from'])); ?> – <?php echo date('M d, Y', strtotime($req['to'])); ?>
                        </td>
                        <td>
                            <a href="#" class="text-decoration-none text-danger" onclick="alert('Preview: <?php echo $req['proof']; ?>'); return false;" style="font-size: 0.8rem;">
                                <i class="fa-regular fa-file-pdf me-1"></i><?php echo htmlspecialchars($req['proof']); ?>
                            </a>
                        </td>
                        <td>
                            <?php
                            $sc = ['Pending' => 'bg-warning-light text-warning', 'Recommended' => 'bg-success-light text-success', 'Approved' => 'bg-success-light text-success', 'Rejected' => 'bg-danger-light text-danger'];
                            $bc = $sc[$req['status']] ?? 'bg-light text-muted';
                            ?>
                            <span class="badge rounded-pill px-2 py-1 <?php echo $bc; ?>" id="status-badge-<?php echo $req['id']; ?>">
                                <?php echo $req['status']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <!-- View Modal Trigger -->
                                <button class="btn btn-custom-sm btn-outline-info" title="View Details"
                                    data-bs-toggle="modal" data-bs-target="#leaveModal"
                                    data-id="<?php echo $req['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($req['name']); ?>"
                                    data-roll="<?php echo htmlspecialchars($req['roll']); ?>"
                                    data-dept="<?php echo $req['dept']; ?>"
                                    data-type="<?php echo htmlspecialchars($req['type']); ?>"
                                    data-duration="<?php echo $req['duration']; ?>"
                                    data-from="<?php echo $req['from']; ?>"
                                    data-to="<?php echo $req['to']; ?>"
                                    data-proof="<?php echo $req['proof']; ?>"
                                    data-reason="<?php echo htmlspecialchars($req['reason']); ?>"
                                    data-status="<?php echo $req['status']; ?>">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                                <?php if ($req['status'] === 'Pending'): ?>
                                <!-- Approve -->
                                <button class="btn btn-custom-sm btn-outline-success" title="Recommend / Approve"
                                    onclick="updateLeave(<?php echo $req['id']; ?>, 'Recommended', '<?php echo htmlspecialchars($req['name']); ?>')">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                                <!-- Reject -->
                                <button class="btn btn-custom-sm btn-outline-danger" title="Reject"
                                    onclick="updateLeave(<?php echo $req['id']; ?>, 'Rejected', '<?php echo htmlspecialchars($req['name']); ?>')">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                                <?php else: ?>
                                <span class="text-muted" style="font-size: 0.75rem; white-space: nowrap;"><i class="fa-solid fa-circle-check text-success me-1"></i>Decided</span>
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
            <span class="text-muted" style="font-size: 0.85rem;">Showing <?php echo count($leave_requests); ?> requests this semester</span>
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
<div class="modal fade" id="leaveModal" tabindex="-1" aria-labelledby="leaveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-primary-gradient text-white border-0 p-4">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="leaveModalLabel">Leave Request Details</h5>
                    <small class="opacity-75" id="modal-id-label">Request #—</small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-user-graduate text-primary me-2"></i>Student Information</h6>
                            <div class="d-flex flex-column gap-2" style="font-size: 0.88rem;">
                                <div class="d-flex justify-content-between"><span class="text-muted">Full Name</span><span class="fw-semibold text-dark" id="m-name">—</span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Roll Number</span><span class="fw-semibold text-dark" id="m-roll">—</span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Department</span><span class="fw-semibold text-dark" id="m-dept">—</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa-regular fa-calendar text-primary me-2"></i>Leave Details</h6>
                            <div class="d-flex flex-column gap-2" style="font-size: 0.88rem;">
                                <div class="d-flex justify-content-between"><span class="text-muted">Leave Type</span><span class="fw-semibold text-dark" id="m-type">—</span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Duration</span><span class="fw-semibold text-dark" id="m-duration">—</span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Date Period</span><span class="fw-semibold text-dark" id="m-period">—</span></div>
                                <div class="d-flex justify-content-between"><span class="text-muted">Current Status</span><span id="m-status-badge">—</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="border rounded-3 p-3" style="background: #fafbff;">
                            <h6 class="fw-bold text-dark mb-2"><i class="fa-solid fa-quote-left text-primary me-2"></i>Student's Justification</h6>
                            <p class="text-muted mb-0" id="m-reason" style="font-size: 0.88rem; line-height: 1.6;"></p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex align-items-center gap-2 border rounded-3 p-3 bg-light">
                            <i class="fa-regular fa-file-pdf text-danger fs-5"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block" style="font-size: 0.88rem;">Uploaded Proof Document</span>
                                <a href="#" id="m-proof" class="text-primary text-decoration-none" style="font-size: 0.82rem;" onclick="return false;"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 gap-2">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-outline-danger" id="modal-reject-btn">
                    <i class="fa-solid fa-xmark me-1"></i>Reject
                </button>
                <button type="button" class="btn btn-success" id="modal-approve-btn">
                    <i class="fa-solid fa-check me-1"></i>Recommend
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Populate modal on show
const leaveModal = document.getElementById('leaveModal');
leaveModal.addEventListener('show.bs.modal', function (e) {
    const btn = e.relatedTarget;
    const id   = btn.dataset.id;
    const name = btn.dataset.name;
    const st   = btn.dataset.status;
    document.getElementById('modal-id-label').textContent = 'Request #' + id;
    document.getElementById('m-name').textContent     = name;
    document.getElementById('m-roll').textContent     = btn.dataset.roll;
    document.getElementById('m-dept').textContent     = btn.dataset.dept;
    document.getElementById('m-type').textContent     = btn.dataset.type;
    document.getElementById('m-duration').textContent = btn.dataset.duration;
    document.getElementById('m-period').textContent   = btn.dataset.from + ' → ' + btn.dataset.to;
    document.getElementById('m-reason').textContent   = btn.dataset.reason;
    const proofEl = document.getElementById('m-proof');
    proofEl.textContent = btn.dataset.proof;
    proofEl.href = '#';

    const sc = {Pending: 'bg-warning-light text-warning', Recommended: 'bg-success-light text-success', Approved: 'bg-success-light text-success', Rejected: 'bg-danger-light text-danger'};
    document.getElementById('m-status-badge').innerHTML = `<span class="badge rounded-pill px-2 py-1 ${sc[st] || 'bg-light text-muted'}">${st}</span>`;

    const pending = st === 'Pending';
    document.getElementById('modal-approve-btn').style.display = pending ? '' : 'none';
    document.getElementById('modal-reject-btn').style.display  = pending ? '' : 'none';

    document.getElementById('modal-approve-btn').onclick = () => { bootstrap.Modal.getInstance(leaveModal).hide(); updateLeave(id, 'Recommended', name); };
    document.getElementById('modal-reject-btn').onclick  = () => { bootstrap.Modal.getInstance(leaveModal).hide(); updateLeave(id, 'Rejected', name); };
});

function updateLeave(id, action, name) {
    const badge = document.getElementById('status-badge-' + id);
    const sc    = {Recommended: 'bg-success-light text-success', Rejected: 'bg-danger-light text-danger'};
    if (badge) { badge.className = 'badge rounded-pill px-2 py-1 ' + sc[action]; badge.textContent = action; }
    const msg = action === 'Recommended' ? `Leave recommended for ${name}. Forwarded to admin committee.` : `Leave request declined for ${name}. Student notified.`;
    const type = action === 'Recommended' ? 'success' : 'danger';
    if (typeof window.showToast === 'function') window.showToast(action, msg, type); else alert(msg);
}

// Live Search + Filter
function applyLeaveFilters() {
    const q    = document.getElementById('leaveSearch').value.toLowerCase();
    const type = document.getElementById('leaveTypeFilter').value.toLowerCase();
    const stat = document.getElementById('leaveStatusFilter').value;
    document.querySelectorAll('#leaveTable tbody tr').forEach(row => {
        const nameMatch = row.dataset.name.includes(q);
        const typeMatch = type === '' || row.dataset.type.toLowerCase().includes(type);
        const statMatch = stat === '' || row.dataset.status === stat;
        row.style.display = (nameMatch && typeMatch && statMatch) ? '' : 'none';
    });
}
document.getElementById('leaveSearch').addEventListener('keyup', applyLeaveFilters);
document.getElementById('leaveTypeFilter').addEventListener('change', applyLeaveFilters);
document.getElementById('leaveStatusFilter').addEventListener('change', applyLeaveFilters);
function resetLeaveFilters() {
    ['leaveSearch','leaveTypeFilter','leaveStatusFilter'].forEach(id => { const el = document.getElementById(id); el.tagName === 'INPUT' ? el.value = '' : el.selectedIndex = 0; });
    applyLeaveFilters();
}
</script>

<?php include '../includes/footer.php'; ?>
