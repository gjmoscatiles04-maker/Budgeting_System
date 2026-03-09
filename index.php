<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login — ARO Management System</title>
<link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="login-page">
<div class="login-bg-art"></div>
<div class="login-left">
<div class="login-left-content">
<div class="login-left-logo">
<div class="logo-box">📋</div>
<div class="logo-name">ARO System<span>DepEd Dasmariñas City Division</span></div>
</div>
<h1 class="login-headline">Allotment &amp; Release<br><span>Order Management</span></h1>
<p class="login-sub">A unified platform for monitoring Sub-ARO records, budget utilization, and financial compliance across all divisions of DepEd Dasmariñas City.</p>
<div class="login-features">
<div class="login-feature"><div class="dot"></div>Real-time budget balance monitoring</div>
<div class="login-feature"><div class="dot"></div>Role-based access for all user levels</div>
<div class="login-feature"><div class="dot"></div>Automated balance computation &amp; alerts</div>
<div class="login-feature"><div class="dot"></div>Centralized remarks and cost tracking</div>
</div>
</div>
</div>
<div class="login-right">
<div class="login-form-card">
<div class="login-form-title">Welcome Back</div>
<p class="login-form-sub">Sign in to access your dashboard</p>
<div class="login-role-tabs">
<button class="role-tab" onclick="selectRole('superadmin',this)">Super Admin</button>
<button class="role-tab active" onclick="selectRole('admin',this)">Admin</button>
<button class="role-tab" onclick="selectRole('enduser',this)">End User</button>
</div>
<div class="login-input-group">
<span class="login-input-icon">👤</span>
<input type="text" class="login-input" id="username" placeholder="Username" value="admin">
</div>
<div class="login-input-group">
<span class="login-input-icon">🔒</span>
<input type="password" class="login-input" id="password" placeholder="Password" value="admin123">
</div>
<button class="login-btn" id="loginBtn" onclick="doLogin()">Sign In</button>

</div>
</div>
</div>
<script>
let currentRole='admin';
const dest={superadmin:'superadmin-dashboard.php',admin:'admin-dashboard.php',enduser:'enduser-dashboard.php'};
function selectRole(r,el){currentRole=r;document.querySelectorAll('.role-tab').forEach(t=>t.classList.remove('active'));el.classList.add('active');const c={superadmin:'superadmin',admin:'admin',enduser:'cid_user'};document.getElementById('username').value=c[r];}
function doLogin(){const btn=document.getElementById('loginBtn');btn.textContent='Signing in...';btn.disabled=true;setTimeout(()=>{window.location.href=dest[currentRole];},700);}
</script>
</body>
</html>
