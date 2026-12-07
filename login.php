<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Generation Bond</title>
<style>
body { margin: 0; font-family: 'DM Sans', sans-serif; background-color: #f4f7fe; display: flex; justify-content: center; align-items: center; height: 100vh; }
.login-card { background: white; width: 1000px; min-height: 620px; display: flex; border-radius: 30px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
.left-panel { flex: 1; padding: 60px; text-align: center; border-right: 1px solid #f0f2f9; display: flex; flex-direction: column; justify-content: center; align-items: center; }
.left-panel img { width: 220px; margin-bottom: 30px; }
.left-panel h2 { color: #1b2559; font-size: 24px; line-height: 1.5; font-weight: 700; margin: 0; }
.right-panel { flex: 1.2; padding: 60px; display: flex; flex-direction: column; justify-content: center; }
.title { color: #1b2559; font-size: 28px; font-weight: 800; margin-bottom: 35px; }
.input-box { margin-bottom: 22px; }
.input-box label { display: block; color: #1b2559; font-weight: 600; font-size: 14px; margin-bottom: 10px; }
.input-box input, .input-box select { 
width: 100%; height: 55px; padding: 0 16px; border-radius: 15px; border: 1px solid #e0e6ed; 
background: #f8f9ff; box-sizing: border-box; outline: none; font-size: 15px; color: #1b2559; display: block;
}
.btn-login { background: #0052cc; color: white; border: none; width: 100%; padding: 16px; border-radius: 35px; font-weight: 700; cursor: pointer; margin-top: 15px; font-size: 16px; }
.btn-reset { background: #707eae; color: white; border: none; width: 100%; padding: 16px; border-radius: 35px; font-weight: 700; cursor: pointer; margin-top: 10px; font-size: 16px; }
</style>
</head>
<body>
<div class="login-card">
<div class="left-panel">
<img src="gen_bon_logo.jpeg" alt="Logo">
<h2>Bridging Generations,<br>Building Bonds</h2>
</div>
<div class="right-panel">
<div class="title">Generation Bond: Unified Home Database</div>
<form method="POST" action="login_process.php">
<div class="input-box">
<label>Select Role</label>
<select name="role"><option value="Admin">Admin</option><option value="Manager">Manager</option></select>
</div>
<div class="input-box">
<label>User ID / Email</label>
<input type="text" name="user_id" placeholder="Enter ID" required>
</div>
<div class="input-box">
<label>Password</label>
<input type="password" name="password" placeholder="Enter Password" required>
</div>
<button type="submit" name="login" class="btn-login">LOGIN</button>
<button type="reset" class="btn-reset">RESET</button>
</form>
</div>
</div>
</body>
</html>