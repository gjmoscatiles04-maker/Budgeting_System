<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Super Admin Dashboard — ARO System</title>
<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="app-layout">
<!-- SIDEBAR -->
<?php include 'admin_includes/supersidebar.php' ?>
<!-- MAIN -->
<main class="main-content">
<header class="page-header">
<div class="header-left"><h1>Super Admin Dashboard</h1><p>System overview and account management</p></div>
<div class="header-right">
<div class="header-date">📅 December 22, 2025</div>
<span class="header-badge">Super Admin</span>
</div>
</header>
<div class="page-body">
<!-- Welcome Banner -->
<div class="welcome-banner">
<div class="welcome-text"><h2>Good Morning, Administrator! 👋</h2><p>Here's your system-wide overview for FY 2025. All divisions are reporting normally.</p></div>
<div class="welcome-stat"><div class="big-num" id="totalAro">—</div><div class="big-label">Total Sub-ARO Records</div></div>
</div>
<!-- Stats -->
<div class="stats-grid" id="statsGrid"></div>
<!-- Charts Row -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
<div class="section-card">
<div class="section-title">📊 Budget by Department</div>
<div id="deptChart"></div>
</div>
<div class="section-card">
<div class="section-title">👥 User Accounts by Role</div>
<div id="roleChart"></div>
</div>
</div>
<!-- Recent ARO Table -->
<div class="table-card">
<div class="table-card-header">
<div><div class="table-card-title">Recent Sub-ARO Records</div><div class="table-card-subtitle">Latest 10 entries across all departments</div></div>
<a href="aro-management.html" class="btn btn-primary btn-sm">View All Records →</a>
</div>
<div class="table-scroll">
<table class="data-table" id="recentTable">
<thead><tr><th>Sub-ARO No.</th><th>ARO Number</th><th>Department</th><th>Type</th><th>Allocated</th><th>Obligated</th><th>Balance</th><th>Utilization</th></tr></thead>
<tbody id="recentBody"></tbody>
</table>
</div>
</div>
</div>
</main>
</div>
</body>
</html>
