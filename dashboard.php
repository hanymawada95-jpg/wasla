<?php
require "config.php"; auth();
$u=$_SESSION["user"];
$conditions=[]; $par=[];
if($u["role"]==="marketer"){ $conditions[]="marketer_id=?"; $par[]=$u["id"]; }
if($u["role"]==="courier"){ $conditions[]="courier_id=?"; $par[]=$u["id"]; }
$baseWhere=$conditions ? " WHERE ".implode(" AND ",$conditions) : "";
function countStatus($pdo,$conditions,$par,$statusList){
  $c=$conditions; $p=$par;
  $marks=implode(",",array_fill(0,count($statusList),"?"));
  $c[]="status IN ($marks)";
  $p=array_merge($p,$statusList);
  $sql="SELECT COUNT(*) AS n FROM orders WHERE ".implode(" AND ",$c);
  $q=$pdo->prepare($sql); $q->execute($p); return (int)$q->fetch()["n"];
}
$q=$pdo->prepare("SELECT COUNT(*) AS n FROM orders".$baseWhere); $q->execute($par); $total=(int)$q->fetch()["n"];
$del=countStatus($pdo,$conditions,$par,["delivered"]);
$active=countStatus($pdo,$conditions,$par,["new","assigned","received","delivering"]);
$q=$pdo->prepare("SELECT COALESCE(SUM(price),0) AS s FROM orders".$baseWhere); $q->execute($par); $sales=(float)$q->fetch()["s"];
?>
<!doctype html><html lang="ar" dir="rtl"><head><?php include "partials/head.php";?></head><body><?php include "partials/nav.php";?>
<main><div class="title"><div><h2>لوحة التحكم</h2><p>مرحباً <?=e($u["name"])?> 👋</p></div><?php if($u["role"]!=="courier"):?><a class="btn" href="order.php">+ تسجيل طلبية</a><?php endif;?></div>
<div class="cards"><div><small>إجمالي الطلبيات</small><b><?=$total?></b><i>📦</i></div><div><small>تم التسليم</small><b><?=$del?></b><i>✅</i></div><div><small>قيد المتابعة</small><b><?=$active?></b><i>🚚</i></div><div><small>قيمة المبيعات</small><b><?=number_format($sales,2)?> د.ل</b><i>💰</i></div></div>
<div class="panel"><div class="ph"><h3>آخر الطلبيات</h3><a href="orders.php">عرض الكل</a></div>
<?php
if($u["role"]==="marketer"){
 $s=$pdo->prepare("SELECT o.*,c.name AS city,u.name AS courier FROM orders o LEFT JOIN cities c ON c.id=o.city_id LEFT JOIN users u ON u.id=o.courier_id WHERE o.marketer_id=? ORDER BY o.id DESC LIMIT 10");
 $s->execute([$u["id"]]);
}elseif($u["role"]==="courier"){
 $s=$pdo->prepare("SELECT o.*,c.name AS city,u.name AS marketer FROM orders o LEFT JOIN cities c ON c.id=o.city_id LEFT JOIN users u ON u.id=o.marketer_id WHERE o.courier_id=? ORDER BY o.id DESC LIMIT 10");
 $s->execute([$u["id"]]);
}else{
 $s=$pdo->query("SELECT o.*,c.name AS city,m.name AS marketer,u.name AS courier FROM orders o LEFT JOIN cities c ON c.id=o.city_id LEFT JOIN users u ON u.id=o.courier_id LEFT JOIN users m ON m.id=o.marketer_id ORDER BY o.id DESC LIMIT 10");
}
foreach($s as $o):?>
<div class="orderrow"><a href="order.php?id=<?=$o["id"]?>"><b><?=e($o["order_no"])?></b></a><span><?=e($o["product_name"])?></span><span><?=e($o["recipient_name"])?></span><span><?=e($o["city"]??"-")?></span><span class="badge <?=e($o["status"])?>"><?=st($o["status"])?></span><strong><?=number_format($o["price"],2)?> د.ل</strong></div>
<?php endforeach;?></div></main></body></html>