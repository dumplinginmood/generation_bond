<?php
ob_start(); session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
include('db_connect.php');

// Insert Logic
if(isset($_POST['add'])){
$name = $_POST['name']; $role = $_POST['role']; $salary = $_POST['salary']; $date = $_POST['date'];
$conn->query("INSERT INTO Staff_management (Staff_name, Role, Salary, Join_date) VALUES ('$name', '$role', $salary, '$date')");
header("Location: staff.php");
}

// Update Logic
if(isset($_POST['update'])){
$id = $_POST['id']; $name = $_POST['name']; $role = $_POST['role']; $salary = $_POST['salary']; $date = $_POST['date'];
$conn->query("UPDATE Staff_management SET Staff_name='$name', Role='$role', Salary=$salary, Join_date='$date' WHERE Id=$id");
header("Location: staff.php");
}

// Search & Edit Logic
$search = $_GET['search'] ?? '';
$res = $conn->query("SELECT * FROM Staff_management WHERE Staff_name LIKE '%$search%' ORDER BY Id ASC");
$edit_data = isset($_GET['edit_id']) ? $conn->query("SELECT * FROM Staff_management WHERE Id=".$_GET['edit_id'])->fetch_assoc() : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff | Generation Bond</title>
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
.top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
.search-box { background: white; padding: 8px 15px; border-radius: 20px; display: flex; align-items: center; gap: 10px; width: 250px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
.search-box input { border: none; outline: none; width: 100%; font-size: 13px; }
.content-grid { display: grid; grid-template-columns: 1.6fr 0.9fr; gap: 25px; }
.card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); }
.input-box { margin-bottom: 12px; width: 90%; } 
.input-box label { display: block; font-size: 12px; font-weight: 600; color: #4a5568; margin-bottom: 5px; }
.input-box input { width: 100%; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid #e0e6ed; background: #f8f9ff; outline: none; font-size: 13px; color: #4a5568; }
.btn-add { background: #4318ff; color: white; border: none; width: 90%; padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer; }
.btn-update { background: #2b6cb0; color: white; border: none; width: 90%; padding: 10px; border-radius: 10px; font-weight: 700; cursor: pointer; }
table { width: 100%; border-collapse: collapse; }
th { text-align: left; color: #718096; font-size: 12px; padding: 12px; border-bottom: 1px solid #f4f7fe; font-weight: 600; text-transform: capitalize; }
td { padding: 12px; color: #4a5568; font-weight: 500; border-bottom: 1px solid #f4f7fe; font-size: 13px; }
.action-btns a { text-decoration: none; margin-right: 12px; }
.btn-edit { color: #4318ff; } .btn-delete { color: #ea4335; }
</style>
</head>
<body>
<div class="sidebar">
<div class="brand"><img src="gen_bon_logo.jpeg" alt="Logo"><span>Generation Bond</span></div>
<ul class="sidebar-menu">
<li><a href="dashboard.php"><i class="fa fa-th-large"></i> Dashboard</a></li>
<li><a href="residents.php"><i class="fa fa-users"></i> Residents</a></li>
<li><a href="staff.php" class="active"><i class="fa fa-user-tie"></i> Staff</a></li>
<li><a href="admission.php"><i class="fa fa-file-signature"></i> Admission</a></li>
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
<div class="top-bar">
<h1>Staff Management</h1>
<form method="GET" class="search-box">
<i class="fa fa-search"></i>
<input type="text" name="search" placeholder="Search staff..." value="<?php echo htmlspecialchars($search); ?>">
</form>
</div>

<div class="content-grid">
<div class="card">
<h3>Staff List</h3>
<table>
<thead>
<tr>
<th>Staff name</th>
<th>Role</th>
<th>Salary</th>
<th>Join date</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = $res->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['Staff_name']; ?></td>
<td><?php echo $row['Role']; ?></td>
<td><?php echo $row['Salary']; ?></td>
<td><?php echo $row['Join_date']; ?></td>
<td class="action-btns">
<a href="staff.php?edit_id=<?php echo $row['Id']; ?>" class="btn-edit"><i class="fa fa-edit"></i></a>
<a href="delete.php?id=<?php echo $row['Id']; ?>&table=Staff_management&page=staff.php" class="btn-delete" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

<div class="card">
<h3><?php echo $edit_data ? 'Update Staff' : 'Add Staff'; ?></h3>
<form method="POST">
<?php if($edit_data): ?><input type="hidden" name="id" value="<?php echo $edit_data['Id']; ?>"><?php endif; ?>
<div class="input-box"><label>Staff Name</label><input type="text" name="name" value="<?php echo $edit_data['Staff_name'] ?? ''; ?>" required></div>
<div class="input-box"><label>Role</label><input type="text" name="role" value="<?php echo $edit_data['Role'] ?? ''; ?>" required></div>
<div class="input-box"><label>Salary</label><input type="number" step="0.01" name="salary" value="<?php echo $edit_data['Salary'] ?? ''; ?>" required></div>
<div class="input-box"><label>Join Date</label><input type="text" name="date" placeholder="YYYY-MM-DD" value="<?php echo $edit_data['Join_date'] ?? ''; ?>" required></div>
<button type="submit" name="<?php echo $edit_data ? 'update' : 'add'; ?>" class="<?php echo $edit_data ? 'btn-update' : 'btn-add'; ?>">
<?php echo $edit_data ? 'Update Info' : 'Add Staff'; ?>
</button>
<?php if($edit_data): ?><br><a href="staff.php" style="font-size: 11px; color: #ea4335; text-decoration: none;">Cancel</a><?php endif; ?>
</form>
</div>
</div>
</div>
</body>
</html>
