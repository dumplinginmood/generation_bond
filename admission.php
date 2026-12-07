<?php
ob_start(); session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
include('db_connect.php');

// Fetch Residents for Dropdown
$residents = $conn->query("SELECT Id, Name FROM Residents");

// Insert Logic
if(isset($_POST['add'])){
$rid = $_POST['resident_id'];
// Select Resident name 
$r_info = $conn->query("SELECT Name FROM Residents WHERE Id = $rid")->fetch_assoc();
$rname = $r_info['Name'];
$status = $_POST['status']; $gname = $_POST['gname']; $fno = $_POST['fno'];

$conn->query("INSERT INTO Admission (Resident_id, Resident_name, Admission_status, Guardian_name, Form_no) VALUES ($rid, '$rname', '$status', '$gname', '$fno')");
header("Location: admission.php");
}

// Search Logic
$res = $conn->query("SELECT * FROM Admission ORDER BY Id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admission | Generation Bond</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>

body { margin: 0; font-family: 'DM Sans', sans-serif; background-color: #f4f7fe; display: flex; height: 100vh; overflow: hidden; }
.sidebar { width: 280px; background: white; height: 100vh; position: fixed; border-right: 1px solid #e0e6ed; display: flex; flex-direction: column; padding-top: 20px; }
.brand { padding: 10px 25px 30px; display: flex; align-items: center; gap: 12px; }
.brand img { width: 45px; height: 45px; border-radius: 8px; }
.brand span { font-size: 1.2rem; font-weight: 800; color: #1b2559; }
.sidebar-menu { list-style: none; padding: 0; margin: 0; overflow-y: auto; flex-grow: 1; }
.sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 30px; color: #a3aed0; text-decoration: none; font-weight: 600; font-size: 14px; }
.sidebar-menu li a.active { color: #4318ff; background-color: #f8f9ff; border-right: 4px solid #4318ff; }
.main-container { margin-left: 280px; width: calc(100% - 280px); padding: 40px; box-sizing: border-box; overflow-y: auto; }
.content-grid { display: grid; grid-template-columns: 1.6fr 0.9fr; gap: 25px; }
.card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
.input-box { margin-bottom: 12px; width: 90%; } 
.input-box label { display: block; font-size: 12px; font-weight: 600; color: #4a5568; margin-bottom: 5px; }
.input-box input, .input-box select { width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid #e0e6ed; background: #f8f9ff; outline: none; font-size: 13px; color: #4a5568; }
.btn-add { background: #4318ff; color: white; border: none; width: 90%; padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer; }
table { width: 100%; border-collapse: collapse; }
th { text-align: left; color: #718096; font-size: 12px; padding: 12px; border-bottom: 1px solid #f4f7fe; font-weight: 600; text-transform: capitalize; }
td { padding: 12px; color: #4a5568; font-weight: 500; border-bottom: 1px solid #f4f7fe; font-size: 13px; }
</style>
</head>
<body>
<div class="sidebar">
<div class="brand"><img src="gen_bon_logo.jpeg" alt="Logo"><span>Generation Bond</span></div>
<ul class="sidebar-menu">
<li><a href="dashboard.php"><i class="fa fa-th-large"></i> Dashboard</a></li>
<li><a href="residents.php"><i class="fa fa-users"></i> Residents</a></li>
<li><a href="staff.php"><i class="fa fa-user-tie"></i> Staff</a></li>
<li><a href="admission.php" class="active"><i class="fa fa-file-signature"></i> Admission</a></li>
<li><a href="guardians.php"><i class="fa fa-id-card"></i> Guardians</a></li>
<li><a href="health.php"><i class="fa fa-heartbeat"></i> Health</a></li>
<li><a href="education.php"><i class="fa fa-graduation-cap"></i> Education</a></li>
<li><a href="adoption.php"><i class="fa fa-child"></i> Adoption</a></li>
<li><a href="mentorship.php"><i class="fa fa-chalkboard-teacher"></i> Mentorship</a></li>
<li><a href="security.php"><i class="fa fa-shield-alt"></i> Security</a></li>
<li><a href="donations.php"><i class="fa fa-hand-holding-heart"></i> Donations</a></li>
</ul>
</div>

<div class="main-container">
<h1>Admission Management</h1>
<div class="content-grid">
<div class="card">
<h3>Admission Records</h3>
<table>
<thead>
<tr>
<th>Resident name</th>
<th>Status</th>
<th>Guardian</th>
<th>Form no</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['Resident_name']; ?></td>
<td><?php echo $row['Admission_status']; ?></td>
<td><?php echo $row['Guardian_name']; ?></td>
<td><?php echo $row['Form_no']; ?></td>
<td><a href="delete.php?id=<?php echo $row['Id']; ?>&table=Admission&page=admission.php" style="color:#ea4335;"><i class="fa fa-trash"></i></a></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h3>New Admission</h3>
<form method="POST">
<div class="input-box">
<label>Select Resident</label>
<select name="resident_id" required>
<?php while($r = $residents->fetch_assoc()): ?>
<option value="<?php echo $r['Id']; ?>"><?php echo $r['Name']; ?></option>
<?php endwhile; ?>
</select>
</div>
<div class="input-box"><label>Status</label><input type="text" name="status" placeholder="e.g. Approved" required></div>
<div class="input-box"><label>Guardian Name</label><input type="text" name="gname" required></div>
<div class="input-box"><label>Form No</label><input type="text" name="fno" required></div>
<button type="submit" name="add" class="btn-add">Confirm Admission</button>
</form>
</div>
</div>
</div>
</body>
</html>