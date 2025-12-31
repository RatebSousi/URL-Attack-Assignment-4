<?php
session_start();

/*
  هذا مجرد مثال للتجربة
  نفترض أن المستخدم User
  (يمكنك تغييره إلى admin إذا أردت)
*/

$_SESSION['role'] = 'user';

echo "Logged in successfully. <a href='report.php'>Go to report</a>";
?>
