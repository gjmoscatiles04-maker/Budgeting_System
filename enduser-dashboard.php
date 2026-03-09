<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>End User Dashboard — ARO System</title>
<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="app-layout">
<aside class="sidebar">
<div class="sidebar-brand"><div class="brand-logo"><div class="brand-icon">📋</div><div class="brand-text">ARO System<span>Dasmariñas City Division</span></div></div></div>
<div class="sidebar-user"><div class="user-avatar ua-green">CU</div><div class="user-info"><div class="user-name">Jose Reyes</div><div class="user-role">End User · CID</div></div></div>
<nav class="sidebar-nav">
<div class="nav-section-label">My Department</div>
<a href="enduser-dashboard.html" class="nav-link active"><span class="nav-icon">🏠</span>Dashboard</a>
<a href="#" class="nav-link"><span class="nav-icon">📄</span>My Sub-ARO Records</a>
</nav>
<div class="sidebar-footer"><a href="index.php" class="logout-btn">🚪 Sign Out</a></div>
</aside>
<main class="main-content">
<header class="page-header">
<div class="header-left"><h1>CID Department Dashboard</h1><p>View-only access to Sub-ARO records for Curriculum and Instruction Division</p></div>
<div class="header-right"><div class="header-date">📅 December 22, 2025</div><span class="header-badge" style="background:var(--success)">CID — End User</span></div>
</header>
<div class="page-body">
<div class="welcome-banner" style="background:linear-gradient(135deg,#15803d,#16a34a)">
<div class="welcome-text"><h2>Hello, Jose! 👋</h2><p>Viewing Sub-ARO records assigned to the Curriculum and Instruction Division (CID). Read-only access.</p></div>
<div class="welcome-stat"><div class="big-num" id="cidCount">—</div><div class="big-label">CID Sub-ARO Records</div></div>
</div>
<div class="stats-grid" id="statsGrid"></div>
<!-- Filter chips -->
<div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap" id="filterChips">
<span class="chip chip-outline active" onclick="filterType('ALL',this)" data-type="ALL">All Types</span>
<span class="chip chip-outline" onclick="filterType('MOOE',this)" data-type="MOOE">MOOE</span>
<span class="chip chip-outline" onclick="filterType('CO',this)" data-type="CO">Capital Outlay</span>
<span class="chip chip-outline" onclick="filterType('PS',this)" data-type="PS">Personnel Services</span>
</div>
<div class="table-card">
<div class="table-card-header">
<div><div class="table-card-title">My Sub-ARO Records</div><div class="table-card-subtitle">CID department — view only, no modifications allowed</div></div>
<div class="table-card-actions">
<div class="search-bar"><span class="icon">🔍</span><input type="text" placeholder="Search records..." oninput="searchTable(this.value)" id="searchInput"></div>
</div>
</div>
<div class="table-scroll">
<table class="data-table">
<thead><tr><th>Object Code</th><th>Type</th><th>PAP Code</th><th>PAP</th><th>Functional Division</th><th>Current/Continuing</th>
        <th>Date Issued</th><th>Date Received</th><th>Sub-Aro-000</th><th>Sub-aro Number</th><th>Purpose</th>
             <th>Amount</th><th>Amount Obligated</th><th>Remarks</th></tr></thead>
<tbody id="tableBody"></tbody>
</table>
</div>
<div class="pagination">
<div class="pagination-info" id="pageInfo"></div>
<div class="pagination-btns" id="pageBtns"></div>
</div>
</div>
<div class="section-card" style="background:rgba(22,163,74,0.06);border-color:rgba(22,163,74,0.2)">
<div class="section-title">ℹ️ End User Access Notice</div>
<p style="font-size:13px;color:var(--text-muted);line-height:1.7">You are viewing Sub-ARO records assigned to the <strong>Curriculum and Instruction Division (CID)</strong>. This is a read-only view. You cannot add, edit, or delete records. For any concerns or updates, please contact the SDO Finance Office or your System Administrator.</p>
</div>
</div>
</main>
</div>
</body>
</html>
