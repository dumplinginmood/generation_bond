<?php
ob_start(); session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
include('db_connect.php');

if(isset($_POST['add'])){
$name = $_POST['name']; $reg = $_POST['reg']; $age = $_POST['age']; 
$gender = $_POST['gender']; $date = $_POST['date'];
$conn->query("INSERT INTO Residents (Name, Reg_no, Age, Gender, Admission_date) VALUES ('$name', '$reg', $age, '$gender', '$date')");
header("Location: residents.php");
}

if(isset($_POST['update'])){
$id = $_POST['id']; $name = $_POST['name']; $reg = $_POST['reg']; 
$age = $_POST['age']; $gender = $_POST['gender']; $date = $_POST['date'];
$conn->query("UPDATE Residents SET Name='$name', Reg_no='$reg', Age=$age, Gender='$gender', Admission_date='$date' WHERE Id=$id");
header("Location: residents.php");
}

$search = $_GET['search'] ?? '';
$query = "SELECT * FROM Residents WHERE Name LIKE '%$search%' OR Reg_no LIKE '%$search%' ORDER BY Id ASC";
$res = $conn->query($query);

$edit_data = null;
if(isset($_GET['edit_id'])){
$eid = $_GET['edit_id'];
$edit_data = $conn->query("SELECT * FROM Residents WHERE Id=$eid")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Residents | Generation Bond</title>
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


.search-container { background: white; padding: 6px 15px; border-radius: 12px; display: flex; align-items: center; gap: 10px; width: 320px; border: 1px solid #e0e6ed; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
.search-container input { border: none; outline: none; width: 100%; font-size: 13px; height: 25px; color: #2d3748; }
.search-container i { color: #a3aed0; font-size: 14px; }


.content-grid { display: grid; grid-template-columns: 1.8fr 0.7fr; gap: 25px; }

.input-box { margin-bottom: 15px; width: 100%; } 
.input-box label { display: block; font-size: 12px; font-weight: 700; color: #1b2559; margin-bottom: 5px; }
.input-box input, .input-box select { width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid #e0e6ed; background: #f4f7fe; outline: none; font-size: 13px; color: #2d3748; box-sizing: border-box; }

.btn-add { background: #4318ff; color: white; border: none; width: 100%; padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.3s; }
.btn-update { background: #05cd99; color: white; border: none; width: 100%; padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer; }
.logout-item { margin-top: auto; padding-bottom: 20px; }
.logout-item a { color: #ee5d50 !important; }

.table-responsive { overflow-x: auto; width: 100%; }
table { width: 100%; border-collapse: collapse; }
</style>
</head>
<body>
<div class="sidebar">
<div class="brand"><img src="gen_bon_logo.jpeg" alt="Logo"><span>Generation Bond</span></div>
<ul class="sidebar-menu">
<li><a href="dashboard.php"><i class="fa fa-th-large"></i> Dashboard</a></li>
<li><a href="residents.php" class="active"><i class="fa fa-users"></i> Residents</a></li>
<li><a href="staff.php"><i class="fa fa-user-tie"></i> Staff</a></li>
<li><a href="admission.php"><i class="fa fa-file-signature"></i> Admission</a></li>
<li><a href="guardians.php"><i class="fa fa-id-card"></i> Guardians</a></li>
<li><a href="health.php"><i class="fa fa-heartbeat"></i> Health</a></li>
<li><a href="education.php"><i class="fa fa-graduation-cap"></i> Education</a></li>
<li><a href="adoption.php"><i class="fa fa-child"></i> Adoption</a></li>
<li><a href="mentorship.php"><i class="fa fa-chalkboard-teacher"></i> Mentorship</a></li>
<li><a href="security.php"><i class="fa fa-shield-alt"></i> Security</a></li>
<li><a href="donations.php"><i class="fa fa-hand-holding-heart"></i> Donations</a></li>
<li class="logout-item"><a href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
</ul>
</div>

<div class="main-container">
<div class="top-bar" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px;">
<h1 style="font-size: 24px; color: #1b2559;">Residents Management</h1>
<form method="GET" class="search-container">
<i class="fa fa-search"></i>
<input type="text" name="search" placeholder="Search residents by name or reg..." value="<?php echo htmlspecialchars($search); ?>">
</form>
</div>

<div class="content-grid">
<div class="card">
<h3 style="margin-top:0; margin-bottom:20px; color:#1b2559;">Resident Database</h3>
<div class="table-responsive">
<table>
<thead>
<tr>
<th>Reg No</th>
<th>Full Name</th>
<th>Age</th>
<th>Gender</th>
<th>Admission Date</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['Reg_no']; ?></td>
<td><?php echo $row['Name']; ?></td>
<td><?php echo $row['Age']; ?></td>
<td><?php echo $row['Gender']; ?></td>
<td><?php echo $row['Admission_date']; ?></td>
<td>
<a href="residents.php?edit_id=<?php echo $row['Id']; ?>" style="color:#4318ff; margin-right:12px;"><i class="fa fa-edit"></i></a>
<a href="delete.php?id=<?php echo $row['Id']; ?>&table=Residents&page=residents.php" style="color:#ee5d50;" onclick="return confirm('Delete this record?')"><i class="fa fa-trash"></i></a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

<div class="card">
<h3 style="margin-top:0; margin-bottom:20px; color:#1b2559;"><?php echo $edit_data ? 'Update Resident' : 'Registration Form'; ?></h3>
<form method="POST">
<?php if($edit_data): ?><input type="hidden" name="id" value="<?php echo $edit_data['Id']; ?>"><?php endif; ?>
<div class="input-box"><label>Full Name</label><input type="text" name="name" value="<?php echo $edit_data['Name'] ?? ''; ?>" required></div>
<div class="input-box"><label>Reg No</label><input type="text" name="reg" value="<?php echo $edit_data['Reg_no'] ?? ''; ?>" required></div>
<div class="input-box"><label>Age</label><input type="number" name="age" value="<?php echo $edit_data['Age'] ?? ''; ?>"></div>
<div class="input-box"><label>Gender</label>
<select name="gender">
<option <?php if(($edit_data['Gender']??'')=='Male') echo 'selected'; ?>>Male</option>
<option <?php if(($edit_data['Gender']??'')=='Female') echo 'selected'; ?>>Female</option>
</select>
</div>
<div class="input-box"><label>Admission Date</label><input type="text" name="date" value="<?php echo $edit_data['Admission_date'] ?? ''; ?>" placeholder="YYYY-MM-DD" required></div>
<button type="submit" name="<?php echo $edit_data ? 'update' : 'add'; ?>" class="<?php echo $edit_data ? 'btn-update' : 'btn-add'; ?>">
<?php echo $edit_data ? 'Save Changes' : 'Register Now'; ?>
</button>
<?php if($edit_data): ?><br><a href="residents.php" style="color:#ee5d50; font-size:12px; text-decoration:none; display:block; text-align:center; margin-top:10px; font-weight:700;">Cancel Edit</a><?php endif; ?>
</form>
</div>
</div>
</div>
</body>
</html>

