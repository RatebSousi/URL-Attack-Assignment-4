<?php
session_start();

// منع الوصول بدون تسجيل دخول
if (!isset($_SESSION['role'])) {
    echo "Access denied. Please login first.";
    exit();
}

// تحديد التقرير حسب الصلاحية الحقيقية
if ($_SESSION['role'] === 'admin') {
    echo "<h1>Admin Report</h1>";
    echo "<p>Confidential admin data</p>";
} else {
    echo "<h1>User Report</h1>";
    echo "<p>Normal user data</p>";
}
?>
