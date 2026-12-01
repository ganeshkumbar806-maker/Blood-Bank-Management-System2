<?php
if (session_status()===PHP_SESSION_NONE) session_start();
function is_logged_in(){return isset($_SESSION['user']);}
function redirect($path){header("Location: $path");exit;}
function require_login(){if(!is_logged_in())redirect('login.php');}
function require_role($role){require_login();if($_SESSION['user']['role']!==$role){http_response_code(403);exit('Access denied');}}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function flash($message,$type='success'){$_SESSION['flash']=['message'=>$message,'type'=>$type];}
function show_flash(){if(!empty($_SESSION['flash'])){$f=$_SESSION['flash'];echo '<div class="alert '.h($f['type']).'">'.h($f['message']).'</div>';unset($_SESSION['flash']);}}
