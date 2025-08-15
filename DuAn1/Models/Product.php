<?php
include_once "./Models/Database.php";
class Product
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }

  function getAll()
  {
    $sql = "SELECT sp.*, dm.Ten AS TenDM, th.Ten AS TenTH 
    FROM sanpham sp INNER JOIN danhmuc dm ON sp.MaDM=dm.MaDM INNER JOIN thuonghieu th ON sp.MaTH=th.MaTH";
    return $this->db->query($sql);
  }

  function insert($Ten, $Gia, $MoTa, $TrangThai, $MaDM, $MaTH, $HinhAnh)
  {
    return $this->db->insert("INSERT INTO sanpham(`Ten`,`Gia`,`MoTa`,`TrangThai`,`MaDM`,`MaTH`,`HinhAnh`) VALUES(?,?,?,?,?,?,?)", $Ten, $Gia, $MoTa, $TrangThai, $MaDM, $MaTH, $HinhAnh);
  }
}
