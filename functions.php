<?php
header('Content-Type: text/html; charset=utf-8');
// ✅  30 دالة نصوص 

 // 1) strlen() تحسب طول النص

echo strlen("Ahmed"); // 5 

// 2) str_word_count() تحسب عدد الكلمات

echo str_word_count("Hello world"); // 2 

 // 3) strtoupper() تحويل لحروف كبيرة

echo strtoupper("ahmed"); // AHMED 

// 4) strtolower() تحويل لحروف صغيرة

echo strtolower("AHMED"); // ahmed 

// 5) ucfirst()أول حرف كبير  

echo ucfirst("ahmed"); // Ahmed 

//6️) ucwords() أول حرف من كل كلمة كبير

echo ucwords("hello world"); // Hello World 

//7️) strrev() عكس النص

echo strrev("Ahmed"); // demhA 

// 8️) strpos() موقع كلمة داخل النص

echo strpos("Hello World","World"); // 6 

//9️) str_replace() استبدال نص

echo str_replace("Ahmed","Ali","Hi Ahmed"); // Hi Ali 

//10)substr() قص جزء من النص

echo substr("Programming",0,4); // Prog 

//1️1️) trim() حذف الفراغات

echo trim(" Hi "); // Hi 

//1️2️) ltrim() حذف الفراغ من اليسار

echo ltrim(" Hi"); // Hi 

//1️3️) rtrim() حذف الفراغ من اليمين

echo rtrim("Hi "); // Hi 

//1️4️) strcmp() مقارنة نصين

echo strcmp("a","b"); // -1 

//1️5️) str_repeat() تكرار النص

echo str_repeat("Hi ",3); // Hi Hi Hi 

//1️6️) str_shuffle() خلط الحروف

echo str_shuffle("Ahmed"); 

//1️7️) nl2br() تحويل سطر جديد إلى <br>

echo nl2br("Hi\nHello"); 

//1️8️) htmlspecialchars() حماية النص من HTML

echo htmlspecialchars("<h1>Hi</h1>"); 

//1️9️) explode() تحويل نص إلى مصفوفة

print_r(explode(",","a,b,c")); 

//2️0️) implode() تحويل مصفوفة إلى نص

echo implode("-",[1,2,3]); // 1-2-3 

//2️1️) addslashes()إضافة شرطة للحماية

echo addslashes("O'Reilly"); 

//2️2️) stripslashes() إزالة الشرطة

echo stripslashes("O\'Reilly"); 

//2️3️) md5() تشفير النص

echo md5("123"); 

//2️4️) sha1() تشفير أقوى

echo sha1("123"); 

//2️5️) chunk_split() تقسيم النص

echo chunk_split("Hello",2,"-"); 

//2️6️) str_pad() إضافة حروف للنص

echo str_pad("5",3,"0"); // 005 

//2️7️) substr_count() عدد تكرار كلمة

echo substr_count("Hi Hi","Hi"); // 2 

//2️8️) soundex() تشابه نطق الكلمات

echo soundex("Ahmed"); 

//2️9️) wordwrap()تنظيم النص

echo wordwrap("Hello World",5,"<br>"); 

//3️0️ str_contains()التحقق من وجود كلمة

var_dump(str_contains("Hello World","Hello")); 

//✅  30 دالة مصفوفات (Array Functions)

//1️⃣ count()عدد العناصر

echo count([1,2,3]); // 3 

//2️⃣ array_push()
//إضافة عنصر

array_push($a=[1,2],3); 

//3️⃣ array_pop()
//حذف آخر عنصر

array_pop($a=[1,2,3]); 

//4️⃣ array_shift()
//حذف أول عنصر

array_shift($a=[1,2,3]); 

//5️⃣ array_unshift()
//إضافة في البداية

array_unshift($a=[2,3],1); 

//6️⃣ array_sum()
//جمع العناصر

echo array_sum([1,2,3]); // 6 

//7️⃣ array_merge()
//دمج مصفوفتين

print_r(array_merge([1],[2])); 

//8️⃣ in_array()
//التحقق من عنصر

echo in_array(2,[1,2,3]); 

//9️⃣ array_search()
//إرجاع المفتاح

echo array_search(2,[1,2,3]); 

//🔟 sort()
//ترتيب تصاعدي

sort($a=[3,1,2]); 

//1️⃣1️⃣ rsort()
//ترتيب تنازلي

rsort($a=[3,1,2]); 

//1️⃣2️⃣ asort()
//ترتيب مع الحفاظ على المفتاح

asort($a); 

//1️⃣3️⃣ ksort()
//ترتيب حسب المفتاح

ksort($a); 

//1️⃣4️⃣ array_reverse()
//عكس المصفوفة

print_r(array_reverse([1,2,3])); 

//1️⃣5️⃣ array_unique()
//حذف المكرر

print_r(array_unique([1,1,2])); 

//1️⃣6️⃣ array_keys()
//إرجاع المفاتيح

print_r(array_keys($a)); 

//1️⃣7️⃣ array_values()
//إرجاع القيم

print_r(array_values($a)); 

//1️⃣8️⃣ array_slice() قص جزء

print_r(array_slice([1,2,3,4],1,2)); 

//1️⃣9️⃣ array_splice() حذف/إضافة

array_splice($a=[1,2,3],1,1); 

//2️⃣0️⃣ array_fill()
//إنشاء مصفوفة

print_r(array_fill(0,3,"A")); 

//2️⃣1️⃣ array_combine()
//دمج مفاتيح مع قيم

array_combine(["a","b"],[1,2]); 

//2️⃣2️⃣ range()
//إنشاء نطاق

print_r(range(1,5)); 

//2️⃣3️⃣ shuffle()
//خلط العناصر

shuffle($a); 

//2️⃣4️⃣ array_rand()
//عنصر عشوائي

echo array_rand([10,20,30]); 

//2️⃣5️⃣ array_diff()
//الفرق بين مصفوفتين

array_diff([1,2],[2]); 

//2️⃣6️⃣ array_intersect()
//العناصر المشتركة

array_intersect([1,2],[2,3]); 

//2️⃣7️⃣ array_map()
//تطبيق دالة

array_map("sqrt",[4,9]); 

//2️⃣8️⃣ array_filter()
//تصفية العناصر

array_filter([1,2,3], fn($x)=>$x>1); 

//2️⃣9️⃣ array_reduce()
//اختزال المصفوفة

array_reduce([1,2,3], fn($a,$b)=>$a+$b); 

//3️⃣0️⃣ compact()
//تحويل متغيرات لمصفوفة

$a=1; $b=2; compact("a","b"); 

?>