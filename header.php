<?php
// Initialize mock database helper
require_once __DIR__ . '/db_helper.php';

// Dynamically determine the page title
$page_title = isset($page_title) ? $page_title : 'SWMS';
$current_uri = $_SERVER['REQUEST_URI'];

// Identify context (Admin or HOD)
$is_admin_context = (strpos($current_uri, '/admin/') !== false);
$is_hod_context = (strpos($current_uri, '/hod/') !== false);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Student Welfare Management System (SWMS) Admin and HOD Dashboards. Premium and responsive portals for tracking student aid and support.">
    <title><?php echo $page_title; ?> - Student Welfare Management System</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6.4.0 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js for beautiful analytical visualizations -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom SWMS Stylesheet -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div id="wrapper">
