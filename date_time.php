<?php

// ================================
// دوال التاريخ والوقت في PHP
// ================================

// 1) date()
// تستخدم لعرض التاريخ أو الوقت حسب التنسيق
echo date("Y-m-d"); 
// Y = السنة ، m = الشهر ، d = اليوم

echo "<br>";

// 2) time()
// ترجع الوقت الحالي بالثواني منذ 1970
echo time();

echo "<br>";

// 3) strtotime()
// تحول نص زمني إلى وقت (timestamp)
echo date("Y-m-d", strtotime("tomorrow"));
// مثال: today / tomorrow / +1 day

echo "<br>";

// 4) mktime()
// إنشاء تاريخ ووقت يدوي
echo date("Y-m-d", mktime(0, 0, 0, 10, 28, 2025));
// الساعة ، الدقيقة ، الثانية ، الشهر ، اليوم ، السنة

echo "<br>";

// 5) date_default_timezone_set()
// تحديد المنطقة الزمنية
date_default_timezone_set("Asia/Riyadh");
echo date("H:i");
// H = ساعة ، i = دقيقة

echo "<br>";

// 6) getdate()
// إرجاع التاريخ والوقت كمصفوفة
print_r(getdate());

echo "<br>";

// 7) localtime()
// إرجاع الوقت كمصفوفة محلية
print_r(localtime(time(), true));

echo "<br>";

// 8) checkdate()
// التحقق من صحة التاريخ
var_dump(checkdate(2, 29, 2024));
// true إذا كان التاريخ صحيح

echo "<br>";

// 9) gmdate()
// عرض الوقت بتوقيت GMT
echo gmdate("Y-m-d H:i");

echo "<br>";

// 10) microtime()
// إرجاع الوقت بالميلي ثانية
echo microtime(true);

echo "<br>";

// 11) date_create()
// إنشاء كائن تاريخ
$date = date_create("2025-10-28");
echo date_format($date, "Y/m/d");

echo "<br>";

// 12) date_add()
// إضافة مدة زمنية إلى التاريخ
$date = date_create();
date_add($date, date_interval_create_from_date_string("5 days"));
echo date_format($date, "Y-m-d");

echo "<br>";

// 13) date_diff()
// حساب الفرق بين تاريخين
$d1 = date_create("2025-01-01");
$d2 = date_create("2025-12-31");
$diff = date_diff($d1, $d2);
echo $diff->days;
// عدد الأيام بين التاريخين

echo "<br>";

// 14) date_sub()
// طرح مدة زمنية من التاريخ
$date = date_create();
date_sub($date, date_interval_create_from_date_string("1 month"));
echo date_format($date, "Y-m-d");

?>

