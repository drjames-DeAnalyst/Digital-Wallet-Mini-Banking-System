<?php
require 'db.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id,password_hash FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $res = $stmt->get_result();

    if($u = $res->fetch_assoc()){
        if(password_verify($password,$u['password_hash'])){
            $_SESSION['user_id'] = $u['id'];
            header("Location: dashboard.php");
            exit;
        }
    }
    $error = "Invalid login details";
}
?>
<!DOCTYPE html><html><head><title>Login</title></head>
<body style="background:#000;color:#fff;font-family:Arial;padding:20px;">
<div style="max-width:500px;margin:auto;background:#111;padding:20px;border-radius:8px;">
<h2>Login</h2>
<?php if(!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
<form method="POST">
<input name="email" placeholder="Email" required style="width:100%;padding:8px;margin:6px 0;">
<input name="password" type="password" placeholder="Password" required style="width:100%;padding:8px;margin:6px 0;">
<button style="padding:10px;background:#28a745;color:#fff;border:none;">Login</button>
</form>
</div>
</body></html>