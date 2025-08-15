<?php
// Dùng để quản lý các trang liên quan đến người dùng, tài khoản: đăng nhập, đăng ký, đăng xuất, quên mật khẩu, hồ sơ cá nhân,...
class UserController
{
  // ?ctrl=page&act=home
  //        V         V
  // ?ctrl=user&act=register
  function login()
  {
    include_once "./Views/user_login.php";
  }
  function postLogin()
  {
    $email = $_POST['email'];
    $password = $_POST['password'];
    // Kiểm tra email và password có khớp với thông tin trong CSDL không?
    // select theo email và password. Nếu lấy ra được thông tin >> Đăng nhập thành công
    include_once "./Models/User.php";
    $userModel = new User();
    $user = $userModel->login($email, $password);
    if ($user) {
      $_SESSION['user'] = $user; // Lưu thông tin khi đăng nhập thành công

      if ($_SESSION['user']['VaiTro'] == 1) {
        // Chuyển đến trang quản lý khi đăng nhập là admin
        header("Location: admin.php?ctrl=admin&act=product");
      } else {
        // Chuyển về trang chủ khi đăng nhập thành công
        header("Location: ?ctrl=page&act=home");
      }
    } else {
      $_SESSION['error'] = "Email hoặc mật khẩu không đúng!";
      header("Location: ?ctrl=user&act=login");
    }
  }
  function register()
  {
    include_once "./Views/user_register.php";
  }
  function postRegister()
  {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    include_once "./Models/User.php";
    $userModel = new User();
    // Kiểm tra email có tồn hay chưa?
    $hasEmail = $userModel->checkEmail($email);
    if ($hasEmail) {
      // -> Trùng -> Báo lỗi
      $_SESSION['error'] = 'Email đã được sử dụng, không thể đăng ký!';
      header("Location: ?ctrl=user&act=register");
      return;
    }
    // -> Không trùng -> Cho đăng ký
    $userModel->register($name, $email, $password);
    header("Location: ?ctrl=user&act=login");
  }
  function logout()
{
    session_unset(); // Xóa tất cả biến session
    session_destroy(); // Hủy phiên session
    header("Location: ?ctrl=page&act=home");
    exit();
}
}
