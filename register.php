<?php
require_once 'config/db.php';require_once 'includes/functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$role=$_POST['role']??'donor';$password=$_POST['password']??'';
 if(!in_array($role,['donor','hospital'],true))$role='donor';
 if(strlen($password)<8)$error='Password must contain at least 8 characters.';
 else {
  try{$pdo->beginTransaction();$q=$pdo->prepare('INSERT INTO users(name,email,password,role,phone) VALUES(?,?,?,?,?)');$q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role,$phone]);$uid=$pdo->lastInsertId();
   if($role==='donor'){$pdo->prepare('INSERT INTO donors(user_id) VALUES(?)')->execute([$uid]);}
   else {$pdo->prepare('INSERT INTO hospitals(user_id,hospital_name) VALUES(?,?)')->execute([$uid,$name]);}
   $pdo->commit();flash('Account created. Please log in.');redirect('login.php');
  }catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();$error='Could not create account. Email may already be registered.';}
 }
}
$page_title='Register';include 'includes/header.php';?>
<section class="auth-wrap"><div class="auth-card"><div class="eyebrow">JOIN THE NETWORK</div><h1>Create your account</h1><?php if($error):?><div class="alert error"><?=h($error)?></div><?php endif;?>
<form method="post"><label>Full name / Hospital name</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Phone</label><input name="phone" required><label>Account type</label><select name="role"><option value="donor">Donor</option><option value="hospital">Hospital</option></select><label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required><button class="btn full">Create account</button></form><p class="small center">Already registered? <a href="login.php">Login</a></p></div></section>
<?php include 'includes/footer.php';?>
