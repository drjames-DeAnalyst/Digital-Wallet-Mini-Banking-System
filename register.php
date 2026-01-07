<?php
require 'db.php';
require 'helpers.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if(empty($fullname) || empty($email) || empty($password)){
        $error = "Please fill required fields";
    } else {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email=? OR phone=? LIMIT 1");
        $stmt->bind_param("ss",$email,$phone);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0){
            $error = "User with this email or phone already exists";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare(
              "INSERT INTO users (fullname,email,phone,password_hash,kyc_status)
               VALUES (?,?,?,?,'none')"
            );
            $ins->bind_param("ssss",$fullname,$email,$phone,$hash);

            if($ins->execute()){
                $userid = $ins->insert_id;
                $currency = "NGN";
                $w = $mysqli->prepare("INSERT INTO wallets (user_id,currency,balance) VALUES (?,?,0)");
                $w->bind_param("is",$userid,$currency);
                $w->execute();
                header("Location: login.php?registered=1");
                exit;
            } else {
                $error = "Registration failed";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>DR WEB Wallet – Register</title></head>
<body style="font-family:Arial;background:#0b0b0b;color:#fff;padding:20px;">
<div style="max-width:600px;margin:auto;background:#111;padding:20px;border-radius:8px;">
<h2 style="color:#00c2ff">DR WEB Wallet – Register</h2>
<?php if(!empty($error)) echo "<p style='color:#ff7b7b;'>$error</p>"; ?>
<form method="POST">
<input name="fullname" placeholder="Full Name" required style="width:100%;padding:8px;margin:6px 0;background:#000;color:#fff;border:1px solid #222;">
<input name="email" type="email" placeholder="Email" required style="width:100%;padding:8px;margin:6px 0;background:#000;color:#fff;border:1px solid #222;">
<input name="phone" placeholder="Phone" required style="width:100%;padding:8px;margin:6px 0;background:#000;color:#fff;border:1px solid #222;">
<input name="password" type="password" placeholder="Password" required style="width:100%;padding:8px;margin:6px 0;background:#000;color:#fff;border:1px solid #222;">
<button style="padding:10px;background:#007BFF;border:none;color:#fff;border-radius:6px;">Create Account</button>
</form>
<p style="margin-top:10px;color:#aaa;">Already registered? <a href="login.php" style="color:#00c2ff;">Login</a></p>
</div>
</body>
</html>