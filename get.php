<?php
// إعدادات الملف الذي سيتم حفظ البيانات فيه
$filename = 'credentials.txt';

// التحقق من وجود البيانات
if (isset($_POST['username']) && isset($_POST['password'])) {
 $username = $_POST['username'];
 $password = $_POST['password'];
 $date = date('Y-m-d H:i:s');

 // كتابة البيانات في الملف (إضافة في نهاية الملف)
 $data = "اسم المستخدم: $username | كلمة المرور: $password | الوقت: $date\n";
 
 // محاولة حفظ الملف
 if (file_put_contents($filename, $data, FILE_APPEND | LOCK_EX)) {
 echo "تم الحفظ بنجاح!";
 } else {
 echo "فشل الحفظ.";
 }
} else {
 echo "لا توجد بيانات.";
}
?>