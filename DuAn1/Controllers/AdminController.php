<?php
// Dùng để quản lý các trang không liên quan
// Vd: Trang chủ, trang liên hệ, trang giới thiệu
class AdminController
{
  function dashboard() {}
  function product()
  {
    include_once "./Models/Product.php";
    $productModel = new Product();
    $productList = $productModel->getAll();

    include_once "./Views/admin_product.php";
  }
  function productAdd()
  {
    include_once "./Models/Category.php";
    $categoryModel = new Category();
    $categoryList = $categoryModel->getAll();

    include_once "./Models/Brand.php";
    $brandModel = new Brand();
    $brandList = $brandModel->getAll();

    include_once "./Views/admin_product_add.php";
  }
  function postAddProduct()
  {
    $Ten = $_POST['Ten'];
    $Gia = $_POST['Gia'];
    $MoTa = $_POST['MoTa'];
    $TrangThai = $_POST['TrangThai'];
    $MaDM = $_POST['MaDM'];
    $MaTH = $_POST['MaTH'];

    //Xử lý upload ảnh
    $HinhAnh = "default.png";

    include_once "./Models/Product.php";
    $productModel = new Product();
    $productModel->insert($Ten, $Gia, $MoTa, $TrangThai, $MaDM, $MaTH, $HinhAnh);
    header("Location: admin.php?ctrl=admin&act=product");
  }
  function category()
  {
    include_once "./Views/admin_category.php";
  }
  function brand()
  {
    include_once "./Views/admin_brand.php";
  }
  function user()
  {
    include_once "./Views/admin_user.php";
  }
}
