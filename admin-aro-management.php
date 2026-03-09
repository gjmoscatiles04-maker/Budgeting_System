<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>ARO Management — ARO System</title>
<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="app-layout">
<?php include "admin_includes/sidebar.php" ?>
<main class="main-content">
<header class="page-header">
<div class="header-left"><h1>ARO Management</h1><p>Manage Sub-ARO records — create, view, edit, and delete entries</p></div>
<div class="header-right">
<div class="header-date">📅 December 22, 2025</div>
<button class="btn btn-accent" onclick="openAddModal()">+ Add Sub-ARO</button>
</div>
</header>
<div class="page-body">
<div class="stats-grid" id="statsGrid" style="grid-template-columns:repeat(4,1fr)"></div>
<div class="table-card">
<div class="table-card-header">
<div><div class="table-card-title">Sub-ARO Records</div><div class="table-card-subtitle" id="recordCount"></div></div>
<div class="table-card-actions">
<div class="search-bar"><span class="icon">🔍</span><input type="text" placeholder="Search..." id="searchInput" oninput="applyFilters()"></div>
<select class="filter-select" id="deptFilter" onchange="applyFilters()">
<option value="">All Departments</option>
<option value="CID">CID</option>
<option value="SGOD">SGOD</option>
<option value="SDO">SDO</option>
</select>
<select class="filter-select" id="typeFilter" onchange="applyFilters()">
<option value="">All Types</option>
<option value="MOOE">MOOE</option>
<option value="CO">CO</option>
<option value="PS">PS</option>
</select>
<select class="filter-select" id="statusFilter" onchange="applyFilters()">
<option value="">All Status</option>
<option value="CURRENT">CURRENT</option>
<option value="CONT">CONT</option>
</select>
</div>
</div>
<div class="table-scroll">
<table class="data-table">
<thead><tr><th>Object Code</th><th>Type</th><th>PAP Code</th><th>PAP</th><th>Functional Division</th><th>Current/Continuing</th><th>Date Issued</th><th>Date Received</th><th>Sub-Aro-000</th><th>Sub-aro Number</th><th>Purpose</th><th>Amount</th><th>Amount Obligated</th><th>Remarks</th></tr></thead>
<tbody id="tableBody"></tbody>
</table>
</div>
<div class="pagination">
<div class="pagination-info" id="pageInfo"></div>
<div class="pagination-btns" id="pageBtns"></div>
</div>
</div>
</div>
</main>
</div>

<!-- ADD/EDIT MODAL -->
<div class="modal-overlay" id="formModal">
<div class="modal modal-wide">
<div class="modal-header"><div class="modal-title" id="formTitle">Add Sub-ARO Record</div><button class="modal-close" onclick="closeModal('formModal')">✕</button></div>
<div class="modal-body">
<div class="form-section-title">ARO Information</div>
<div class="form-row">
<div class="form-group"><label class="form-label">Sub-ARO Number *</label><input class="form-control" id="f_subaroNo" placeholder="e.g. SUB-ARO-001"></div>
<div class="form-group"><label class="form-label">ARO Number *</label><input class="form-control" id="f_aroNumber" placeholder="e.g. OSEC-4A-25-00001"></div>
</div>
<div class="form-row">
<div class="form-group"><label class="form-label">Department *</label>
<select class="form-control" id="f_dept">
<option value="">Select Department</option>
<option value="CID">CID - Curriculum &amp; Instruction Division</option>
<option value="SGOD">SGOD - School Governance &amp; Operations Division</option>
<option value="SDO">SDO - Schools Division Office</option>
</select></div>
<div class="form-group"><label class="form-label">Type *</label>
<select class="form-control" id="f_type">
<option value="">Select Type</option>
<option value="MOOE">MOOE - Maintenance &amp; Other Operating Expenses</option>
<option value="CO">CO - Capital Outlay</option>
<option value="PS">PS - Personnel Services</option>
</select></div>
</div>
<div class="form-group"><label class="form-label">PAP Code</label><input class="form-control" id="f_papCode" placeholder="e.g. PPA301"></div>
<div class="form-group"><label class="form-label">Program / PAP</label><input class="form-control" id="f_pap" placeholder="e.g. BASIC EDUCATION CURRICULUM"></div>
<div class="form-section-title" style="margin-top:16px">Budget Details</div>
<div class="form-row">
<div class="form-group"><label class="form-label">Allocated Amount *</label><input class="form-control" id="f_alloc" type="number" step="0.01" placeholder="0.00" oninput="calcBalance()"></div>
<div class="form-group"><label class="form-label">Amount Obligated *</label><input class="form-control" id="f_obli" type="number" step="0.01" placeholder="0.00" oninput="calcBalance()"></div>
</div>
<div class="form-row">
<div class="form-group"><label class="form-label">Remaining Balance</label><input class="form-control readonly-field" id="f_balance" readonly placeholder="Auto-computed"></div>
<div class="form-group"><label class="form-label">Status</label>
<select class="form-control" id="f_status"><option value="CURRENT">CURRENT</option><option value="CONT">CONT</option></select></div>
</div>
<div class="form-row">
<div class="form-group"><label class="form-label">Date Issued</label><input class="form-control" id="f_dateIssued" type="date"></div>
<div class="form-group"><label class="form-label">Date Received</label><input class="form-control" id="f_dateReceived" type="date"></div>
</div>
<div class="form-section-title" style="margin-top:16px">Remarks &amp; Cost</div>
<div class="form-group"><label class="form-label">Remarks</label><input class="form-control" id="f_remarks" placeholder="Enter remarks (optional)"></div>
<div class="form-group"><label class="form-label">Purpose / Description</label><textarea class="form-control" id="f_purpose" rows="3" placeholder="Describe the purpose of this Sub-ARO..."></textarea></div>
</div>
<div class="modal-footer">
<button class="btn btn-outline" onclick="closeModal('formModal')">Cancel</button>
<button class="btn btn-primary" onclick="saveRecord()" id="saveBtn">Save Record</button>
</div>
</div>
</div>

<!-- VIEW MODAL -->
<div class="modal-overlay" id="viewModal">
<div class="modal modal-wide">
<div class="modal-header"><div class="modal-title">Sub-ARO Record Details</div><button class="modal-close" onclick="closeModal('viewModal')">✕</button></div>
<div class="modal-body" id="viewBody"></div>
<div class="modal-footer" id="viewFooter"></div>
</div>
</div>

<!-- ADD REMARK MODAL -->
<div class="modal-overlay" id="remarkModal">
<div class="modal">
<div class="modal-header"><div class="modal-title">Add Remark &amp; Cost Deduction</div><button class="modal-close" onclick="closeModal('remarkModal')">✕</button></div>
<div class="modal-body">
<div id="remarkInfo" style="background:var(--bg);border-radius:8px;padding:14px;margin-bottom:16px;font-size:13px"></div>
<div class="form-group"><label class="form-label">Remark / Note *</label><input class="form-control" id="r_remark" placeholder="Enter remark..."></div>
<div class="form-group"><label class="form-label">Cost Deduction (₱)</label><input class="form-control" id="r_cost" type="number" step="0.01" placeholder="0.00" oninput="previewDeduction()"></div>
<div id="deductPreview" style="display:none;background:var(--bg);border-radius:8px;padding:12px;font-size:13px;margin-top:8px"></div>
</div>
<div class="modal-footer">
<button class="btn btn-outline" onclick="closeModal('remarkModal')">Cancel</button>
<button class="btn btn-primary" onclick="saveRemark()" id="saveRemarkBtn">Save Remark</button>
</div>
</div>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="modal-overlay" id="deleteModal">
<div class="modal">
<div class="modal-header"><div class="modal-title">Confirm Delete</div><button class="modal-close" onclick="closeModal('deleteModal')">✕</button></div>
<div class="modal-body">
<div class="alert-modal-icon alert-danger">🗑️</div>
<div class="alert-modal-title">Delete Sub-ARO Record?</div>
<p class="alert-modal-msg">You are about to delete <strong id="deleteSubAroNo"></strong>. This action cannot be undone.</p>
</div>
<div class="modal-footer">
<button class="btn btn-outline" onclick="closeModal('deleteModal')">Cancel</button>
<button class="btn btn-danger" onclick="confirmDelete()">Yes, Delete</button>
</div>
</div>
</div>

<!-- ZERO BALANCE ALERT -->
<div class="modal-overlay" id="zeroBalAlert">
<div class="modal">
<div class="modal-header"><div class="modal-title">Balance Fully Used</div><button class="modal-close" onclick="closeModal('zeroBalAlert')">✕</button></div>
<div class="modal-body" style="text-align:center;padding:28px 24px">
<div class="alert-modal-icon alert-danger">⚠️</div>
<div class="alert-modal-title">Balance Fully Used</div>
<p class="alert-modal-msg">The allocated balance for this ARO has already been fully used.<br><br>No further cost deductions or remarks can be added until additional funds are allocated.</p>
</div>
<div class="modal-footer" style="justify-content:center">
<button class="btn btn-danger" onclick="closeModal('zeroBalAlert')">Understood</button>
</div>
</div>
</div>

