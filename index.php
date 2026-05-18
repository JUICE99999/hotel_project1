<?php
session_start();
if (isset($_SESSION['admin_id']))   { header('Location: admin/dashboard.php'); exit; }
if (isset($_SESSION['visitor_id'])) { header('Location: visitor/index.php');  exit; }
header('Location: public.php');
exit;




