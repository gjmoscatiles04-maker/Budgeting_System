<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard — ARO System</title>
<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="app-layout">
<?php include "admin_includes/sidebar.php" ?>
<main class="main-content">
<?php include "admin_includes/header.php" ?>


<div class="page-body">
<div class="welcome-banner">
<div class="welcome-text"><h2>Welcome, Maria! 👋</h2><p>FY 2025 budget summary as of December 22, 2025. All departments are being monitored.</p></div>
<div class="welcome-stat"><div class="big-num" id="totalBal">—</div><div class="big-label">Total Remaining Balance</div></div>
</div>
<div class="stats-grid" id="statsGrid"></div>
<div class="stats-grid">

<div class="stat-card" style="--card-color:var(--primary);--card-bg:rgba(26,58,92,0.08)">
<div class="stat-icon">💰</div>
<div class="stat-value">₱10,000,000</div>
<div class="stat-label">Total Allocated</div>
<div class="stat-sub">All Sub-AROs</div>
</div>

<div class="stat-card" style="--card-color:var(--info);--card-bg:rgba(2,132,199,0.08)">
<div class="stat-icon">📤</div>
<div class="stat-value">₱5,000,000</div>
<div class="stat-label">Amount Obligated</div>
<div class="stat-sub">50% of total</div>
</div>

<div class="stat-card" style="--card-color:var(--danger);--card-bg:rgba(220,38,38,0.08)">
<div class="stat-icon">✅</div>
<div class="stat-value">3</div>
<div class="stat-label">Fully Utilized</div>
<div class="stat-sub">AROs at ₱0 balance</div>
</div>

<div class="stat-card" style="--card-color:var(--accent);--card-bg:rgba(232,160,32,0.08)">
<div class="stat-icon">📋</div>
<div class="stat-value">20</div>
<div class="stat-label">Total Sub-AROs</div>
<div class="stat-sub">Active records</div>
</div>

</div>
<!-- Dept Summary -->
<div class="table-card" style="margin-bottom:24px">
<div class="table-card-header">
<div><div class="table-card-title">Department Budget Summary</div><div class="table-card-subtitle">Aggregated allocation and utilization by department</div></div>
</div>
<div class="table-scroll">
<table class="data-table" id="deptTable">
<thead><tr><th>Object Code</th><th>Type</th><th>PAP Code</th><th>PAP</th><th>Functional Division</th><th>Current/Continuing</th><th>Date Issued</th><th>Date Received</th>
        <th>Sub-Aro-000</th><th>Sub-aro Number</th><th>Purpose</th>
         <th>Amount</th><th>Amount Obligated</th><th>Remarks</th></tr></thead>
<tbody id="deptBody"></tbody>
</table>
</div>
</div>
<!-- Quick Actions -->
<div class="table-card">
<div class="table-card-header">
<div><div class="table-card-title">Recent ARO Records</div><div class="table-card-subtitle">Latest entries requiring attention</div></div>
<a href="admin-aro-management.html" class="btn btn-primary btn-sm">Manage ARO Records →</a>
</div>
<div class="table-scroll">
<table class="data-table">
<thead><tr><th>Object Code</th><th>Type</th><th>PAP Code</th><th>PAP</th><th>Functional Division</th>
        <th>Current/Continuing</th><th>Date Issued</th><th>Date Received</th><th>Sub-Aro-000</th><th>Sub-aro Number</th>
            <th>Purpose</th><th>Amount</th><th>Amount Obligated</th><th>Remarks</th></tr></thead>
<tbody id="recentBody"></tbody>
</table>
</div>
</div>
</div>
</main>
</div>
<!-- View Modal -->
<div class="modal-overlay" id="viewModal">
<div class="modal modal-wide">
<div class="modal-header"><div class="modal-title">ARO Record Details</div><button class="modal-close" onclick="closeModal('viewModal')">✕</button></div>
<div class="modal-body" id="viewBody"></div>
<div class="modal-footer"><button class="btn btn-outline" onclick="closeModal('viewModal')">Close</button></div>
</div>
</div>
<script src="data.js"></script>

</body>
</html>
