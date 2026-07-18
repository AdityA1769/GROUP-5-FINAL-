<?php
/**
 * Student Welfare Management System (SWMS) - Reusable Responsive Dashboard Layout Template
 * 
 * Instructions:
 * 1. Place this file in a 1st-level subdirectory (e.g., admin/ or hod/) so that include paths resolve correctly.
 * 2. Customize the $page_title value to update the dynamic header title.
 * 3. Add your page-specific HTML content inside the "Main Content" segment.
 */

// Define Page Context
$page_title = 'Layout Template Showcase';
$is_admin_context = true; // Set to false for HOD context

// 1. Include Layout Header (Initializes Document, CSS and JS links, Fonts, and Wrapper)
include '../includes/header.php';

// 2. Include Reusable Sidebar (Logo, Collapsible Navigation links, and Role Context blocks)
include '../includes/sidebar.php';

// 3. Include Reusable Navbar (Sticky ERP header, dynamic page titles, Search, Notifications, and Profile options)
include '../includes/navbar.php';
?>

<!-- ========================================== -->
<!-- MAIN CONTENT SECTION                       -->
<!-- ========================================== -->

<!-- Page Header (Standard Layout) -->
<div class="page-title-box">
    <h3>Responsive Dashboard Layout Reference</h3>
    <p>Use this reference grid template to design consistent dashboard views. Resize the viewport to inspect Desktop, Tablet, and Mobile layout states.</p>
</div>

<!-- SECTION 1: Responsive Grid Cards (Stacking Cards) -->
<!-- 
  Aesthetic Design Tips:
  - Use "row g-4" for standard padding between grid columns.
  - "col-12" (mobile view - cards stack 100% width)
  - "col-sm-6" (tablet landscape / large screen - cards sit 2-wide)
  - "col-xl-3" (desktop monitor view - cards sit 4-wide)
-->
<h5 class="mb-3 text-muted fw-bold" style="font-size: 0.88rem; letter-spacing: 0.5px; text-transform: uppercase;">
    1. Grid Columns Stacking System
</h5>
<div class="row g-4 mb-4">
    <!-- Card Item 1 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.88rem;">Metric Box (Primary)</h6>
                    <h3 class="mb-0 fw-bold">1,250</h3>
                    <small class="text-primary fw-bold d-block mt-2">
                        <i class="fa-solid fa-arrow-trend-up me-1"></i> +8.2% Active
                    </small>
                </div>
                <div class="card-icon-container bg-primary-light text-primary">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Item 2 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.88rem;">Metric Box (Success)</h6>
                    <h3 class="mb-0 fw-bold">$150,000</h3>
                    <small class="text-success fw-bold d-block mt-2">
                        <i class="fa-solid fa-circle-check me-1"></i> 100% Verified
                    </small>
                </div>
                <div class="card-icon-container bg-success-light text-success">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Item 3 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.88rem;">Metric Box (Warning)</h6>
                    <h3 class="mb-0 fw-bold">42</h3>
                    <small class="text-warning fw-bold d-block mt-2">
                        <i class="fa-solid fa-clock me-1"></i> Under Evaluation
                    </small>
                </div>
                <div class="card-icon-container bg-warning-light text-warning">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Item 4 -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="custom-card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-semibold mb-1" style="font-size: 0.88rem;">Metric Box (Danger)</h6>
                    <h3 class="mb-0 fw-bold">18</h3>
                    <small class="text-danger fw-bold d-block mt-2">
                        <i class="fa-solid fa-circle-xmark me-1"></i> Ineligible files
                    </small>
                </div>
                <div class="card-icon-container bg-danger-light text-danger">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 2: Responsive Content Division (Grid Column Layouts) -->
<!-- 
  Aesthetic Design Tips:
  - Divide contents dynamically on wider viewports (e.g. col-lg-8 main dashboard cards vs. col-lg-4 actions sidebar panels).
  - Cards will automatically line wrap on small screens (Tablet Portrait and Mobile screens) to guarantee full readability.
-->
<div class="row g-4 mb-4">
    <!-- Left Hand Side: Main Information Table -->
    <div class="col-12 col-lg-8">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5 class="mb-0">Responsive Table Container</h5>
                <button class="btn btn-custom-sm btn-outline-primary" onclick="alert('Table ledger exported.');">
                    <i class="fa-solid fa-download me-1"></i> Export Data
                </button>
            </div>
            
            <div class="custom-card-body p-0">
                <!-- 
                  Responsive Table Tip:
                  Always wrap table elements inside a "table-responsive-custom" (or bootstrap "table-responsive") container.
                  This ensures that if the table is wider than the parent container width (such as on mobile screens),
                  it will enable smooth horizontal scrolling instead of breaking the box constraints.
                -->
                <div class="table-responsive-custom">
                    <table class="table table-custom table-hover">
                        <thead>
                            <tr>
                                <th>Subject Profile</th>
                                <th>Category Tag</th>
                                <th>Status State</th>
                                <th class="text-end">Action Block</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark d-block">Demo Item 1</span>
                                    <small class="text-muted">Item Description details</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-primary border border-primary border-opacity-10 px-2 py-1">Primary Badge</span>
                                </td>
                                <td>
                                    <span class="badge bg-success-light text-success px-2.5 py-1 rounded-pill">Success Badge</span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-custom-sm btn-outline-secondary" onclick="alert('Action processed.');">Modify</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="fw-bold text-dark d-block">Demo Item 2</span>
                                    <small class="text-muted">Item Description details</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border px-2 py-1">Secondary Badge</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning-light text-warning px-2.5 py-1 rounded-pill">Warning Badge</span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-custom-sm btn-outline-secondary" onclick="alert('Action processed.');">Modify</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Right Hand Side: Side Action/Information Box -->
    <div class="col-12 col-lg-4">
        <div class="card dashboard-card h-100">
            <div class="custom-card-header">
                <h5 class="mb-0">Utility Action Panel</h5>
            </div>
            <div class="custom-card-body">
                <p class="text-muted" style="font-size: 0.88rem;">This secondary grid area houses configurations, secondary metrics, quick forms, or help cards.</p>
                <div class="border rounded p-3 bg-light mb-3" style="font-size: 0.85rem;">
                    <span class="fw-semibold text-dark d-block mb-1"><i class="fa-solid fa-lightbulb text-warning me-1.5"></i>Responsive Tip</span>
                    <span class="text-muted">When testing layouts, toggle your browser's Developer Tools (F12) to mobile emulation view to check breakpoint transitions.</span>
                </div>
                <button class="btn btn-primary w-100" onclick="alert('Mock action executed.');">
                    Perform Primary Action
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- END OF MAIN CONTENT SECTION                 -->
<!-- ========================================== -->

<?php
// 4. Include Layout Footer (Closes main containers, prints footer links, and loads Popper/Bootstrap Bundle JS)
include '../includes/footer.php';
?>
