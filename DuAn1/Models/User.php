<?php
include_once "./Models/Database.php";
class User
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }
  function login($email, $password){
    return $this->db->queryOne ("SELECT * FROM taikhoan WHERE email=? AND MatKhau=?", $email, md5($password));
  }
  function register($name, $email, $password)
  {
    return $this->db->insert ("INSERT INTO taikhoan 
    (`HoTen`, `Email`, `MatKhau`) VALUES (?, ?, ?)", 
    $name, $email, md5($password));
}
}