<?php
require "config.php"; role("admin");
$rows=$pdo->query("SELECT u.id,u.name,u.username,u.phone,u.active,COUNT(o.id) total,COALESCE(SUM(o.price),0) value,SUM(CASE WHEN o.status='delivered' THEN 1 ELSE 0 END) delivered,SUM(CASE WHEN o.status IN ('assigned','received','delivering') THEN 1 ELSE 0 END) active_orders,SUM(CASE WHEN o.status IN ('failed','postponed','cancelled') THEN 1 ELSE 0 END) issues FROM users u LEFT JOIN orders o ON o.courier_id=u.id WHERE u.role='courier' GROUP BY u.id ORDER BY delivered DESC, value DESC")->fetchAll();
$total=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE courier_id IS NOT NULL")->fetchColumn();
$del=(int)$pdo->query("SELECT COUNT(*) FROM orders WHERE courier_id IS NOT NULL AND status='delivered'")->fetchColumn();
$value=(float)$pdo->query("SELECT COALESCE(SUM(price),0) FROM orders WHERE courier_id IS NOT NULL")->fetchColumn();
?>
<!doctype html><html lang="ar" dir="rtl"><head><?php include "partials/head.php";?></head><body><?php include "partials/nav.php";?><main>
<div class="title"><div><h2>تقرير المندوبين</h2><p>أداء كل مندوب والطلبات المسلّمة وقيمة الطلبات بشكل مستقل.</p></div><a class="btn ghost" href="reports.php">رجوع للتقارير</a></div>
<div class="cards"><div><small>إجمالي الطلبات المعيّنة</small><b><?=$total?></b><i>📦</i></div><div><small>تم التسليم</small><b><?=$del?></b><i>✅</i></div><div><small>قيمة الطلبات</small><b><?=number_format($value,2)?> د.ل</b><i>💰</i></div><div><small>نسبة التسليم</small><b><?=$total?number_format($del*100/$total,1):0?>%</b><i>📊</i></div></div>
<div class="panel table"><h3>أداء كل مندوب</h3><table><tr><th>المندوب</th><th>اسم المستخدم</th><th>الهاتف</th><th>الطلبات</th><th>المسلّمة</th><th>قيد التوصيل</th><th>متعذرة/مؤجلة</th><th>قيمة الطلبات</th><th>الحالة</th></tr><?php foreach($rows as $r):?><tr><td><b><?=e($r['name'])?></b></td><td><?=e($r['username'])?></td><td><?=e($r['phone']??'-')?></td><td><?=$r['total']?></td><td><?=$r['delivered']??0?></td><td><?=$r['active_orders']??0?></td><td><?=$r['issues']??0?></td><td><?=number_format($r['value'],2)?> د.ل</td><td><?=((int)$r['active']===1)?'مفعّل':'موقوف'?></td></tr><?php endforeach;?></table></div>
</main></body></html>
