<?php
ob_start(); session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
include('db_connect.php');

if(isset($_POST['add'])){
$rid = $_POST['resident_id'];
$r_info = $conn->query("SELECT Name FROM Residents WHERE Id = $rid")->fetch_assoc();
$rname = $r_info['Name'];
$date = $_POST['date']; $weight = $_POST['weight']; $plan = $_POST['plan'];
$conn->query("INSERT INTO Health_nutrition (Resident_id, Resident_name, Checkup_date, Weight, Nutrition_plan) VALUES ($rid, '$rname', '$date', '$weight', '$plan')");
header("Location: health.php");
}

$search = $_GET['search'] ?? '';
$residents = $conn->query("SELECT Id, Name FROM Residents");
$res = $conn->query("SELECT * FROM Health_nutrition WHERE Resident_name LIKE '%$search%' ORDER BY Id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Health | Generation Bond</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

body { margin: 0; font-family: 'DM Sans', sans-serif; background-color: #f4f7fe; display: flex; height: 100vh; overflow: hidden; }
.sidebar { width: 280px; background: white; height: 100vh; position: fixed; border-right: 1px solid #e0e6ed; display: flex; flex-direction: column; padding-top: 20px; }
.brand { padding: 10px 25px 30px; display: flex; align-items: center; gap: 12px; }
.brand img { width: 45px; height: 45px; border-radius: 8px; }
.brand span { font-size: 1.2rem; font-weight: 800; color: #1b2559; }
.sidebar-menu { list-style: none; padding: 0; margin: 0; overflow-y: auto; flex-grow: 1; display: flex; flex-direction: column; }
.sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 30px; color: #a3aed0; text-decoration: none; font-weight: 600; font-size: 14px; }
.sidebar-menu li a.active, .sidebar-menu li a:hover { color: #4318ff; background-color: #f8f9ff; border-right: 4px solid #4318ff; }
.main-container { margin-left: 280px; width: calc(100% - 280px); padding: 40px; box-sizing: border-box; overflow-y: auto; }
th { text-align: left; color: #1b2559; font-size: 12px; padding: 12px; border-bottom: 2px solid #f4f7fe; font-weight: 700; white-space: nowrap; }
td { padding: 12px; color: #2d3748; font-weight: 500; border-bottom: 1px solid #f4f7fe; font-size: 13px; white-space: nowrap; }
.card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px; }
.search-container { background: white; padding: 6px 15px; border-radius: 12px; display: flex; align-items: center; gap: 10px; width: 320px; border: 1px solid #e0e6ed; }
.search-container input { border: none; outline: none; width: 100%; font-size: 13px; height: 25px; }
.content-grid { display: grid; grid-template-columns: 1.8fr 0.7fr; gap: 25px; }
.input-box { margin-bottom: 15px; width: 100%; } 
.input-box label { display: block; font-size: 12px; font-weight: 700; color: #1b2559; margin-bottom: 5px; }
.input-box input, .input-box select, .input-box textarea { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #e0e6ed; background: #f4f7fe; outline: none; font-size: 13px; box-sizing: border-box; font-family: inherit; }
.input-box textarea { height: 80px; resize: none; }
.btn-add { background: #4318ff; color: white; border: none; width: 100%; padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer; }
.logout-item { margin-top: auto; padding-bottom: 20px; }
.logout-item a { color: #ee5d50 !important; }
</style>
</head>
<body>
<div class="sidebar">
<div class="brand"><img src="gen_bon_logo.jpeg" alt="Logo"><span>Generation Bond</span></div>
<ul class="sidebar-menu">
<li><a href="dashboard.php"><i class="fa fa-th-large"></i> Dashboard</a></li>
<li><a href="residents.php"><i class="fa fa-users"></i> Residents</a></li>
<li><a href="staff.php"><i class="fa fa-user-tie"></i> Staff</a></li>
<li><a href="admission.php"><i class="fa fa-file-signature"></i> Admission</a></li>
<li><a href="guardians.php"><i class="fa fa-id-card"></i> Guardians</a></li>
<li><a href="health.php" class="active"><i class="fa fa-heartbeat"></i> Health</a></li>
<li><a href="education.php"><i class="fa fa-graduation-cap"></i> Education</a></li>
<li><a href="adoption.php"><i class="fa fa-child"></i> Adoption</a></li>
<li><a href="mentorship.php"><i class="fa fa-chalkboard-teacher"></i> Mentorship</a></li>
<li><a href="security.php"><i class="fa fa-shield-alt"></i> Security</a></li>
<li><a href="donations.php"><i class="fa fa-hand-holding-heart"></i> Donations</a></li>
<li class="logout-item"><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
</ul>
</div>

<div class="main-container">
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
<h1 style="font-size: 24px; color: #1b2559;">Health & Nutrition</h1>
<form method="GET" class="search-container">
<i class="fa fa-search"></i>
<input type="text" name="search" placeholder="Search by resident name..." value="<?php echo htmlspecialchars($search); ?>">
</form>
</div>

<div class="content-grid">
<div class="card">
<h3 style="margin-top:0; margin-bottom:20px; color:#1b2559;">Checkup Records</h3>
<div style="overflow-x:auto;">
<table>
<thead>
<tr><th>Resident</th><th>Checkup Date</th><th>Weight</th><th>Nutrition Plan</th><th>Action</th></tr>
</thead>
<tbody>
<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['Resident_name']; ?></td>
<td><?php echo $row['Checkup_date']; ?></td>
<td><?php echo $row['Weight']; ?></td>
<td><?php echo $row['Nutrition_plan']; ?></td>
<td><a href="delete.php?id=<?php echo $row['Id']; ?>&table=Health_nutrition&page=health.php" style="color:#ee5d50;"><i class="fa fa-trash"></i></a></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

<div class="card">
<h3 style="margin-top:0; margin-bottom:20px; color:#1b2559;">Log Health Data</h3>
<form method="POST">
<div class="input-box"><label>Select Resident</label>
<select name="resident_id" required>
<?php while($r = $residents->fetch_assoc()): ?>
<option value="<?php echo $r['Id']; ?>"><?php echo $r['Name']; ?></option>
<?php endwhile; ?>
</select>
</div>
<div class="input-box"><label>Checkup Date</label><input type="text" name="date" placeholder="YYYY-MM-DD" required></div>
<div class="input-box"><label>Weight (kg)</label><input type="text" name="weight" required></div>
<div class="input-box"><label>Nutrition Plan</label><textarea name="plan" placeholder="Details..."></textarea></div>
<button type="submit" name="add" class="btn-add">Save Record</button>
</form>
</div>
</div>
</div>
</body>
</html>
