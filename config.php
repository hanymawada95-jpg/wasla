<?php
session_start();

/*
  Tawseel Pro
  لا يحتاج phpMyAdmin أو استيراد قاعدة بيانات.
  يستخدم SQLite داخل مجلد data ويتم إنشاؤه تلقائياً.
*/
$dataDir=__DIR__.'/data';
if(!is_dir($dataDir)) @mkdir($dataDir,0777,true);
$dbFile=$dataDir.'/tawseel.sqlite';

try{
  $pdo=new PDO('sqlite:'.$dbFile);
  $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
  $pdo->exec("PRAGMA foreign_keys = ON");

  $pdo->exec("CREATE TABLE IF NOT EXISTS users(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL, username TEXT UNIQUE NOT NULL, password TEXT NOT NULL,
    phone TEXT, role TEXT NOT NULL CHECK(role IN('admin','marketer','courier')),
    active INTEGER DEFAULT 1, created_at TEXT DEFAULT CURRENT_TIMESTAMP)");

  $pdo->exec("CREATE TABLE IF NOT EXISTS cities(
    id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT UNIQUE NOT NULL)");

  $pdo->exec("CREATE TABLE IF NOT EXISTS orders(
    id INTEGER PRIMARY KEY AUTOINCREMENT, order_no TEXT UNIQUE NOT NULL,
    product_name TEXT NOT NULL, product_type TEXT, model TEXT, price REAL DEFAULT 0,
    city_id INTEGER, address TEXT, recipient_name TEXT NOT NULL, recipient_phone TEXT,
    notes TEXT, marketer_id INTEGER, courier_id INTEGER,
    status TEXT DEFAULT 'new',
    created_at TEXT DEFAULT CURRENT_TIMESTAMP, updated_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(city_id) REFERENCES cities(id) ON DELETE SET NULL,
    FOREIGN KEY(marketer_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY(courier_id) REFERENCES users(id) ON DELETE SET NULL)");

  $pdo->exec("CREATE TABLE IF NOT EXISTS order_logs(
    id INTEGER PRIMARY KEY AUTOINCREMENT, order_id INTEGER NOT NULL, user_id INTEGER,
    action TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE)");

  // تأكد من وجود الحسابات الأساسية حتى لو كانت قاعدة البيانات قديمة.
  $accounts=[
    ['مدير وصلة','admin','admin123','0910000000','admin'],
    ['سارة المسوّقة','sara','123456','0920000000','marketer'],
    ['أحمد المندوب','ahmed','123456','0930000000','courier'],
    ['سالم المندوب','salem','123456','0940000000','courier']
  ];
  $find=$pdo->prepare("SELECT id FROM users WHERE username=?");
  $ins=$pdo->prepare("INSERT INTO users(name,username,password,phone,role) VALUES(?,?,?,?,?)");
  $upd=$pdo->prepare("UPDATE users SET name=?,phone=?,role=?,active=1 WHERE username=?");
  foreach($accounts as $a){
    $find->execute([$a[1]]);
    if($find->fetch()){
      $upd->execute([$a[0],$a[3],$a[4],$a[1]]);
    }else{
      $ins->execute([$a[0],$a[1],password_hash($a[2], PASSWORD_DEFAULT),$a[3],$a[4]]);
    }
  }
  if((int)$pdo->query("SELECT COUNT(*) FROM cities")->fetchColumn()===0){
    $ins=$pdo->prepare("INSERT INTO cities(name) VALUES(?)");
    foreach(['طرابلس','مصراتة','بنغازي','الزاوية','زليتن','الخمس'] as $c)$ins->execute([$c]);
  }
}catch(Throwable $e){
  die('<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><style>body{font-family:Arial;background:#f4fbfd;padding:40px;color:#183044}.box{max-width:700px;margin:auto;background:#fff;padding:30px;border-radius:20px}code{background:#eef8fa;padding:4px 8px;border-radius:6px}</style><div class="box"><h2>تعذر تشغيل قاعدة البيانات</h2><p>تأكد أن نسخة PHP في XAMPP تحتوي على <b>PDO SQLite</b> ثم أعد تشغيل Apache.</p><p>إذا ظهر هذا الخطأ مرة أخرى أرسل صورة الشاشة.</p><code>'.htmlspecialchars($e->getMessage()).'</code></div></html>');
}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function auth(){if(empty($_SESSION['user'])){header("Location: login.php");exit;}}
function role($r){auth();if($_SESSION['user']['role']!==$r){http_response_code(403);exit("غير مصرح");}}
function st($s){return ['new'=>'جديدة','assigned'=>'تم التعيين','received'=>'تم الاستلام','delivering'=>'قيد التوصيل','delivered'=>'تم التسليم','cancelled'=>'ملغاة','failed'=>'تعذر التسليم','postponed'=>'مؤجلة'][$s]??$s;}
