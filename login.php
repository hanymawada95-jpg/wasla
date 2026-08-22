<?php require "config.php";if(!empty($_SESSION["user"])){header("Location:dashboard.php");exit;}
$err="";
if($_POST){$s=$pdo->prepare("SELECT * FROM users WHERE LOWER(username)=LOWER(?) AND active=1 LIMIT 1");
$s->execute([trim($_POST["username"])]);$u=$s->fetch();
if($u){
  $ok=password_verify(trim($_POST["password"]),$u["password"]);
  // توافق مع النسخ القديمة التي كانت تخزن MD5 في SQLite.
  if(!$ok && preg_match('/^[a-f0-9]{32}$/i',$u["password"])){
    $ok=hash_equals(strtolower($u["password"]),md5(trim($_POST["password"])));
    if($ok){
      $newHash=password_hash(trim($_POST["password"]),PASSWORD_DEFAULT);
      $up=$pdo->prepare("UPDATE users SET password=? WHERE id=?");
      $up->execute([$newHash,$u["id"]]);
      $u["password"]=$newHash;
    }
  }
  if($ok){$_SESSION["user"]=$u;header("Location:dashboard.php");exit;}
}
$err="بيانات الدخول غير صحيحة";}
?><!doctype html><html lang="ar" dir="rtl"><head><?php include "partials/head.php";?></head><body class="login"><div class="loginbox"><div class="logo">ط</div><h1>وصلة</h1><p>من الطلب إلى باب العميل</p><?php if($err):?><div class="error"><?=$err?></div><?php endif;?><form method="post"><label>اسم المستخدم</label><input name="username" required><label>كلمة المرور</label><input type="password" name="password" required><button>دخول</button></form>></div></body></html>