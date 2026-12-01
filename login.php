<?php
require_once 'config/db.php';require_once 'includes/functions.php';
if(is_logged_in())redirect('dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??'');$password=$_POST['password']??'';
 $q=$pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=?');$q->execute([$email]);$u=$q->fetch();
 if($u && password_verify($password,$u['password'])){unset($u['password']);$_SESSION['user']=$u;redirect('dashboard.php');}
 $error='Invalid email or password.';
}
$page_title='Login';include 'includes/header.php';?>
<section class="auth-wrap"><div class="auth-card"><div class="eyebrow">WELCOME BACK</div><h1>Sign in to LifeConnect</h1><p class="muted">Manage donations, blood requests and lives saved.</p><?php if($error):?><div class="alert error"><?=h($error)?></div><?php endif;?>
<form method="post"><label>Email address</label><input type="email" name="email" required placeholder="you@example.com"><label>Password</label><input type="password" name="password" required placeholder="Your password"><button class="btn full">Login to dashboard</button></form><p class="small center">New to LifeConnect? <a href="register.php">Create an account</a></p><div class="demo"><b>Demo admin:</b> admin@lifeconnect.test / Admin@123</div></div></section>
<?php include 'includes/footer.php';?>
