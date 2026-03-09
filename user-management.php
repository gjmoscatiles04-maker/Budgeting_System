<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>User Management — ARO System</title>
<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="app-layout">
<?php include 'admin_includes/supersidebar.php' ?>
<main class="main-content">
<header class="page-header">
<div class="header-left"><h1>User Management</h1><p>Create and manage department user accounts and access roles</p></div>
<div class="header-right">
<div class="header-date">📅 December 22, 2025</div>
<button class="btn btn-accent" onclick="openAddUser()">+ Add User</button>
</div>
</header>
<div class="page-body">
<!-- Stats -->
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:24px" id="statsGrid"></div>
<!-- Filters -->
<div class="table-card">
<div class="table-card-header">
<div><div class="table-card-title">All User Accounts</div><div class="table-card-subtitle" id="userCount"></div></div>
<div class="table-card-actions">
<div class="search-bar"><span class="icon">🔍</span><input type="text" placeholder="Search users..." oninput="applyFilters(this.value)" id="searchInput"></div>
<select class="filter-select" id="roleFilter" onchange="applyFilters()">
<option value="">All Roles</option>
<option value="Admin">Admin</option>
<option value="End User">End User</option>
</select>
<select class="filter-select" id="statusFilter" onchange="applyFilters()">
<option value="">All Status</option>
<option value="Active">Active</option>
<option value="Inactive">Inactive</option>
</select>
</div>
</div>
<div class="table-scroll">
<table class="data-table">
<thead><tr><th>#</th><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th><th>Last Login</th><th>Created</th><th style="text-align:center">Actions</th></tr></thead>
<tbody id="userBody"></tbody>
</table>
</div>
</div>
</div>
</main>
</div>

<!-- ADD/EDIT MODAL -->
<div class="modal-overlay" id="userModal">
<div class="modal modal-wide">
<div class="modal-header"><div class="modal-title" id="userModalTitle">Add New User</div><button class="modal-close" onclick="closeModal('userModal')">✕</button></div>
<div class="modal-body">
<div class="form-section-title">Account Information</div>
<div class="form-row">
<div class="form-group"><label class="form-label">Full Name *</label><input class="form-control" id="u_name" placeholder="e.g. Maria Santos"></div>
<div class="form-group"><label class="form-label">Username *</label><input class="form-control" id="u_username" placeholder="e.g. msantos"></div>
</div>
<div class="form-group"><label class="form-label">Email Address *</label><input class="form-control" id="u_email" type="email" placeholder="e.g. m.santos@deped.gov.ph"></div>
<div class="form-row">
<div class="form-group"><label class="form-label">Role *</label>
<select class="form-control" id="u_role">
<option value="">Select Role</option>
<option value="Admin">Admin</option>
<option value="End User">End User</option>
</select></div>
<div class="form-group"><label class="form-label">Department *</label>
<select class="form-control" id="u_dept">
<option value="">Select Department</option>
<option value="CID">CID - Curriculum &amp; Instruction Division</option>
<option value="SGOD">SGOD - School Governance &amp; Operations Division</option>
<option value="SDO">SDO - Schools Division Office</option>
<option value="SDO-Proper">SDO - Proper</option>
</select></div>
</div>
<div class="form-row">
<div class="form-group"><label class="form-label">Password *</label><input class="form-control" id="u_pass" type="password" placeholder="Enter password"></div>
<div class="form-group"><label class="form-label">Confirm Password *</label><input class="form-control" id="u_pass2" type="password" placeholder="Confirm password"></div>
</div>
<div class="form-group"><label class="form-label">Status</label>
<select class="form-control" id="u_status"><option value="Active">Active</option><option value="Inactive">Inactive</option></select></div>
</div>
<div class="modal-footer">
<button class="btn btn-outline" onclick="closeModal('userModal')">Cancel</button>
<button class="btn btn-primary" onclick="saveUser()">Save User</button>
</div>
</div>
</div>

<!-- DELETE CONFIRM -->
<div class="modal-overlay" id="deleteModal">
<div class="modal">
<div class="modal-header"><div class="modal-title">Confirm Delete</div><button class="modal-close" onclick="closeModal('deleteModal')">✕</button></div>
<div class="modal-body">
<div class="alert-modal-icon alert-danger">👤</div>
<div class="alert-modal-title">Remove User Account?</div>
<p class="alert-modal-msg">Are you sure you want to remove <strong id="deleteUserName"></strong>? This action cannot be undone and the user will lose all access.</p>
</div>
<div class="modal-footer">
<button class="btn btn-outline" onclick="closeModal('deleteModal')">Cancel</button>
<button class="btn btn-danger" onclick="confirmDelete()">Yes, Remove</button>
</div>
</div>
</div>
</body>
</html>
