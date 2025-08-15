<div class="login-container">
  <div class="login-box">
    <h1>Đăng nhập</h1>
    <form action="?ctrl=user&act=postLogin" method="post">
      <input name="email" type="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Mật khẩu" required>
      <input type="submit" value="Đăng nhập">
    </form>

    <p>
      Bạn chưa có tài khoản?
      <a href="?ctrl=user&act=register">Đăng ký ngay</a>
    </p>
    <p>
      <a href="#">Quên mật khẩu?</a>
    </p>
  </div>
</div>
