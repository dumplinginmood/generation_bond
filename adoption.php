<?php
ob_start();
session_start();
include('db_connect.php');

if (!isset($_SESSION['user'])) {
header("Location: login.php");
exit();
}


if(isset($_POST['add'])){
$rid = $_POST['resident_id'];


$stmt = $conn->prepare("SELECT Name FROM Residents WHERE Id = ?");
$stmt->bind_param("i", $rid);
$stmt->execute();
$r_info = $stmt->get_result()->fetch_assoc();
$cname = $r_info['Name'];

$aname = $_POST['aname'];
$status = $_POST['status'];
$date = $_POST['date'];


$insert = $conn->prepare("INSERT INTO Adoption_guardianship (Resident_id, Child_name, Adopter_name, Status, Process_date) VALUES (?, ?, ?, ?, ?)");
$insert->bind_param("issss", $rid, $cname, $aname, $status, $date);

if($insert->execute()){
header("Location: adoption.php");
exit();
}
}

$residents = $conn->query("SELECT Id, Name FROM Residents");
$res = $conn->query("SELECT * FROM Adoption_guardianship ORDER BY Id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Adoption | Generation Bond</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { margin: 0; font-family: 'DM Sans', sans-serif; background-color: #f4f7fe; display: flex; height: 100vh; overflow: hidden; }
.sidebar { width: 280px; background: white; height: 100vh; position: fixed; border-right: 1px solid #e0e6ed; display: flex; flex-direction: column; padding-top: 20px; }
.brand { padding: 10px 25px 30px; display: flex; align-items: center; gap: 12px; }
.brand img { width: 45px; height: 45px; border-radius: 8px; }
.brand span { font-size: 1.2rem; font-weight: 800; color: #1b2559; }
.sidebar-menu { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
.sidebar-menu li a { display: flex; align-items: center; gap: 15px; padding: 12px 30px; color: #a3aed0; text-decoration: none; font-weight: 600; font-size: 14px; }
.sidebar-menu li a.active { color: #4318ff; background-color: #f8f9ff; border-right: 4px solid #4318ff; }
.main-container { margin-left: 280px; width: calc(100% - 280px); padding: 40px; box-sizing: border-box; overflow-y: auto; }
.card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px; }
.content-grid { display: grid; grid-template-columns: 1.8fr 0.7fr; gap: 25px; }
table { width: 100%; border-collapse: collapse; }
th { text-align: left; color: #1b2559; font-size: 12px; padding: 12px; border-bottom: 2px solid #f4f7fe; font-weight: 700; }
td { padding: 12px; color: #2d3748; border-bottom: 1px solid #f4f7fe; font-size: 13px; }
.input-box { margin-bottom: 15px; }
.input-box label { display: block; font-size: 12px; font-weight: 700; color: #1b2559; margin-bottom: 5px; }
.input-box input, .input-box select { width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid #e0e6ed; background: #f4f7fe; box-sizing: border-box; outline: none; }
.btn-add { background: #4318ff; color: white; border: none; width: 100%; padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer; }
.logout-item { margin-top: auto; padding-bottom: 20px; }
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
<li><a href="health.php"><i class="fa fa-heartbeat"></i> Health</a></li>
<li><a href="education.php"><i class="fa fa-graduation-cap"></i> Education</a></li>
<li><a href="adoption.php" class="active"><i class="fa fa-child"></i> Adoption</a></li>
<li><a href="mentorship.php"><i class="fa fa-chalkboard-teacher"></i> Mentorship</a></li>
<li><a href="security.php"><i class="fa fa-shield-alt"></i> Security</a></li>
<li><a href="donations.php"><i class="fa fa-hand-holding-heart"></i> Donations</a></li>
<li class="logout-item"><a href="logout.php" style="color:#ee5d50;"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
</ul>
</div>

<div class="main-container">
<h1 style="color: #1b2559; font-size: 24px;">Adoption & Guardianship</h1>
<div class="content-grid">
<div class="card">
<table>
<thead>
<tr><th>Child Name</th><th>Adopter</th><th>Status</th><th>Date</th><th>Action</th></tr>
</thead>
<tbody>
<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['Child_name']; ?></td>
<td><?php echo $row['Adopter_name']; ?></td>
<td><span style="font-weight:700; color:<?php echo ($row['Status']=='Completed')?'#05cd99':'#ffb547'; ?>"><?php echo $row['Status']; ?></span></td>
<td><?php echo $row['Process_date']; ?></td>
<td><a href="delete.php?id=<?php echo $row['Id']; ?>&table=Adoption_guardianship&page=adoption.php" style="color:#ee5d50;" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<form method="POST">
<div class="input-box">
<label>Select Child</label>
<select name="resident_id" required>
<?php while($r = $residents->fetch_assoc()): ?>
<option value="<?php echo $r['Id']; ?>"><?php echo $r['Name']; ?></option>
<?php endwhile; ?>
</select>
</div>
<div class="input-box"><label>Adopter Name</label><input type="text" name="aname" required></div>
<div class="input-box">
<label>Status</label>
<select name="status">
<option>Processing</option>
<option>Completed</option>
</select>
</div>
<div class="input-box"><label>Process Date</label><input type="text" name="date" placeholder="YYYY-MM-DD" required></div>
<button type="submit" name="add" class="btn-add">Save Entry</button>
</form>
</div>
</div>
</div>
</body>
</html>
