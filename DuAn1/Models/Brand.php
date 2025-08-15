<?php
include_once "./Models/Database.php";
class Brand
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }

  function getAll()
  {
    $sql = "SELECT * FROM thuonghieu";
    return $this->db->query($sql);
  }
}
