<?php
// Đóng vai trò điều hướng đến các controller
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['VaiTro'] != 1) {
  $_SESSION['error'] = 'Bạn không có quyền truy cập trang này!';
  header("Location: index.php?ctrl=page&act=home");
  return;
}

include_once "./Views/layout_admin_header.php";
if (isset($_GET['ctrl']) && isset($_GET['act'])) {
  // Nếu có yêu cầu điều -> chuyển đến controller theo yêu cầu
  include_once "./Controllers/" . ucfirst($_GET['ctrl']) . "Controller.php";
  $ctrl = new (ucfirst($_GET['ctrl']) . "Controller")();
  $act = $_GET['act'];
  $args = array_splice($_GET, 2, count($_GET) - 2);
  $ctrl->$act(...$args);
} else {
  include_once "./Controllers/AdminController.php";
  $ctrl = new AdminController();
  $ctrl->product();
}
// include_once "./Views/layout_admin_footer.php";
