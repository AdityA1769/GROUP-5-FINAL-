<?php
/**
 * SWMS Page Boilerplate Template
 * 
 * Instructions:
 * 1. Copy this file and rename it (e.g. admin/my-new-page.php).
 * 2. Set the $page_title variable.
 * 3. Add your content inside the "MAIN CONTENT BLOCK".
 */

// Define Page Context & Title
$page_title = 'New Page Title'; 
$is_admin_context = true; // Set to false if creating a page under the hod/ folder

// Include layout headers and sidebars
include '../includes/header.php';
include '../includes/sidebar.php';
include '../includes/navbar.php';
?>

<!-- ==================================================================== -->
<!-- MAIN CONTENT BLOCK                                                   -->
<!-- ==================================================================== -->

<!-- Title Banner -->
<div class="page-title-box">
    <h3>New Dashboard Section</h3>
    <p>Describe the purpose of this section here.</p>
</div>

<!-- Grid System Example -->
<div class="row g-4 mb-4">
    <!-- Card 1 -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="custom-card-body">
                <!-- Content here -->
            </div>
        </div>
    </div>
</div>

<!-- ==================================================================== -->
<!-- END OF MAIN CONTENT BLOCK                                            -->
<!-- ==================================================================== -->

<?php
// Close main containers, output footer, and load JS bundles
include '../includes/footer.php';
?>
