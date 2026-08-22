<?php
require "config.php"; role("admin");
$m=$pdo->query("SELECT u.id,u.name,COUNT(o.id) n,COALESCE(SUM(o.price),0) sales,SUM(CASE WHEN o.status='delivered' THEN 1 ELSE 0 END) d,SUM(CASE WHEN o.status IN ('new','assigned','received','delivering') THEN 1 ELSE 0 END) active FROM users u LEFT JOIN orders o ON o.marketer_id=u.id WHERE u.role='marketer' GROUP BY u.id ORDER BY sales DESC")->fetchAll();
$c=$pdo->query("SELECT u.id,u.name,COUNT(o.id) n,COALESCE(SUM(o.price),0) sales,SUM(CASE WHEN o.status='delivered' THEN 1 ELSE 0 END) d,SUM(CASE WHEN o.status IN ('assigned','received','delivering') THEN 1 ELSE 0 END) active FROM users u LEFT JOIN orders o ON o.courier_id=u.id WHERE u.role='courier' GROUP BY u.id ORDER BY d DESC")->fetchAll();
$ms=(float)$pdo->query("SELECT COALESCE(SUM(price),0) FROM orders WHERE marketer_id IS NOT NULL")->fetchColumn();
$cs=(float)$pdo->query("SELECT COALESCE(SUM(price),0) FROM orders WHERE courier_id IS NOT NULL")->fetchColumn();
?>
<!doctype html><html lang="ar" dir="rtl"><head><?php include "partials/head.php";?></head><body><?php include "partials/nav.php";?><main>
<div class="title"><div><h2>التقارير والأداء</h2><p>لوحة مختصرة مع تقارير منفصلة للمسوّقات والمندوبين.</p></div></div>
<div class="cards"><div><small>مبيعات المسوّقات</small><b><?=number_format($ms,2)?> د.ل</b><i>📈</i></div><div><small>قيمة الطلبات عند المندوبين</small><b><?=number_format($cs,2)?> د.ل</b><i>🚚</i></div><div><small>عدد المسوّقات</small><b><?=count($m)?></b><i>🧑‍💼</i></div><div><small>عدد المندوبين</small><b><?=count($c)?></b><i>🛵</i></div></div>
<div class="report-links"><a class="report-card" href="reports_marketers.php"><b>📈 تقرير المسوّقات</b><span>الأداء، المبيعات، التسليم والطلبات لكل مسوّقة.</span></a><a class="report-card" href="reports_couriers.php"><b>🚚 تقرير المندوبين</b><span>الأداء، الطلبات المسلّمة، المتعثرة وقيمة الطلبات لكل مندوب.</span></a></div>
<div class="two"><div class="panel"><div class="ph"><h3>ملخص المسوّقات</h3><a href="reports_marketers.php">التقرير الكامل</a></div><table><tr><th>المسوّقة</th><th>الطلبات</th><th>المسلّمة</th><th>المبيعات</th></tr><?php foreach($m as $x):?><tr><td><?=e($x["name"])?></td><td><?=$x["n"]?></td><td><?=$x["d"]??0?></td><td><?=number_format($x["sales"],2)?> د.ل</td></tr><?php endforeach;?></table></div>
<div class="panel"><div class="ph"><h3>ملخص المندوبين</h3><a href="reports_couriers.php">التقرير الكامل</a></div><table><tr><th>المندوب</th><th>الطلبات</th><th>المسلّمة</th><th>القيمة</th></tr><?php foreach($c as $x):?><tr><td><?=e($x["name"])?></td><td><?=$x["n"]?></td><td><?=$x["d"]??0?></td><td><?=number_format($x["sales"],2)?> د.ل</td></tr><?php endforeach;?></table></div></div>
</main></body></html>
