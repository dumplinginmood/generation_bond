<?php
ob_start();
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
include('db_connect.php');

// Count logic from database
$counts = [
'Residents' => $conn->query("SELECT COUNT(*) as t FROM Residents")->fetch_assoc()['t'] ?? 0,
'Staff' => $conn->query("SELECT COUNT(*) as t FROM Staff_management")->fetch_assoc()['t'] ?? 0,
'Admission' => $conn->query("SELECT COUNT(*) as t FROM Admission")->fetch_assoc()['t'] ?? 0,
'Security' => $conn->query("SELECT COUNT(*) as t FROM Visitor_security")->fetch_assoc()['t'] ?? 0,
'Donations' => $conn->query("SELECT SUM(Amount) as t FROM Donation_management")->fetch_assoc()['t'] ?? 0
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Generation Bond</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { margin: 0; font-family: 'DM Sans', sans-serif; background-color: #f4f7fe; display: flex; height: 100vh; overflow: hidden; }
.sidebar { width: 280px; background: white; height: 100vh; position: fixed; border-right: 1px solid #e0e6ed; display: flex; flex-direction: column; padding-top: 20px; }
.brand { padding: 10px 25px 30px; display: flex; align-items: center; gap: 12px; }
.brand img { width: 45px; height: 45px; border-radius: 8px; }
.brand span { font-size: 1.2rem; font-weight: 800; color: #1b2559; }
.sidebar-menu { list-style: none; padding: 0; margin: 0; overflow-y: auto; flex-grow: 1; }
.sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 30px; color: #a3aed0; text-decoration: none; font-weight: 600; font-size: 14px; }
.sidebar-menu li a:hover, .sidebar-menu li a.active { color: #4318ff; background-color: #f8f9ff; border-right: 4px solid #4318ff; }
.logout-box { padding: 20px; border-top: 1px solid #f4f7fe; }
.logout-btn { display: flex; align-items: center; gap: 15px; color: #ea4335; text-decoration: none; font-weight: 700; padding: 10px 30px; font-size: 14px; }
.main-container { margin-left: 280px; width: calc(100% - 280px); padding: 40px; box-sizing: border-box; overflow-y: auto; }
.header-section h1 { color: #1b2559; font-size: 26px; font-weight: 800; margin-bottom: 5px; }
.header-section p { color: #a3aed0; font-size: 15px; }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px; margin-top: 30px; }
.stat-card { background: white; padding: 25px; border-radius: 20px; display: flex; align-items: center; gap: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
.stat-icon { width: 55px; height: 55px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #f4f7fe; color: #4318ff; font-size: 20px; }
.stat-info h3 { margin: 0; color: #a3aed0; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; white-space: nowrap; }
.stat-info p { margin: 5px 0 0; color: #1b2559; font-size: 24px; font-weight: 800; }
</style>
</head>
<body>
<div class="sidebar">
<div class="brand">
<img src="gen_bon_logo.jpeg" alt="Logo">
<span>Generation Bond</span>
</div>
<ul class="sidebar-menu">
<li><a href="dashboard.php" class="active"><i class="fa fa-th-large"></i> Dashboard</a></li>
<li><a href="residents.php"><i class="fa fa-users"></i> Residents</a></li>
<li><a href="staff.php"><i class="fa fa-user-tie"></i> Staff</a></li>
<li><a href="admission.php"><i class="fa fa-file-signature"></i> Admission</a></li>
<li><a href="guardians.php"><i class="fa fa-id-card"></i> Guardians</a></li>
<li><a href="health.php"><i class="fa fa-heartbeat"></i> Health</a></li>
<li><a href="education.php"><i class="fa fa-graduation-cap"></i> Education</a></li>
<li><a href="adoption.php"><i class="fa fa-child"></i> Adoption</a></li>
<li><a href="mentorship.php"><i class="fa fa-chalkboard-teacher"></i> Mentorship</a></li>
<li><a href="security.php"><i class="fa fa-shield-alt"></i> Security</a></li>
<li><a href="donations.php"><i class="fa fa-hand-holding-heart"></i> Donations</a></li>
</ul>
<div class="logout-box">
<a href="login.php" class="logout-btn"><i class="fa fa-sign-out-alt"></i> Log Out</a>
</div>
</div>

<div class="main-container">
<div class="header-section">
<h1>Welcome, <?php echo $_SESSION['user']; ?></h1>
<p>Generation Bond: Unified Home Database</p>
</div>

<div class="stats-grid">
<div class="stat-card">
<div class="stat-icon"><i class="fa fa-users"></i></div>
<div class="stat-info"><h3>Total Residents</h3><p><?php echo $counts['Residents']; ?></p></div>
</div>

<div class="stat-card">
<div class="stat-icon"><i class="fa fa-user-tie"></i></div>
<div class="stat-info"><h3>Total Staff</h3><p><?php echo $counts['Staff']; ?></p></div>
</div>

<div class="stat-card">
<div class="stat-icon"><i class="fa fa-file-signature"></i></div>
<div class="stat-info"><h3>Total Admissions</h3><p><?php echo $counts['Admission']; ?></p></div>
</div>

<div class="stat-card">
<div class="stat-icon"><i class="fa fa-shield-alt"></i></div>
<div class="stat-info"><h3>Total Visitors</h3><p><?php echo $counts['Security']; ?></p></div>
</div>

<div class="stat-card">
<div class="stat-icon" style="color: #ff5e7e; background: #fff1f3;"><i class="fa fa-hand-holding-heart"></i></div>
<div class="stat-info"><h3>Total Donations</h3><p><?php echo $counts['Donations']; ?></p></div>
</div>
</div>
</div>
</body>
</html>




