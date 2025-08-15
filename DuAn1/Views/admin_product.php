<main>
  <h3>Quản lý Sản phẩm</h3>

  <a href="admin.php?ctrl=admin&act=productAdd">
    Thêm sản phẩm
  </a>

  <table border="1">
    <thead>
      <tr>
        <th>ID</th>
        <th>Sản phẩm</th>
        <th>Giá bán</th>
        <th>Danh mục</th>
        <th>Thương hiệu</th>
        <th>Thao tác</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($productList as $product): ?>
        <tr>
          <td><?= $product['MaSP'] ?></td>
          <td><?= $product['Ten'] ?></td>
          <td><?= number_format($product['Gia']) ?>đ</td>
          <td><?= $product['TenDM'] ?></td>
          <td><?= $product['TenTH'] ?></td>
          <td>
            <a href="" class="action-link edit">Sửa</a>
            <a href="" class="action-link delete">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</main>
<!-- Đổ dữ liệu sản phẩm ra view này -->
<!-- 19:25 - 19:35 -->
 <style>
  /* Reset cơ bản */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* Tiêu đề */
h2, h3 {
    color: #222;
    margin-bottom: 15px;
}

/* Link điều hướng */
a {
    text-decoration: none;
    color: #d32f2f; /* Đỏ */
    font-weight: bold;
}
a:hover {
    text-decoration: underline;
}

/* Bảng sản phẩm */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background-color: white;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 6px;
    overflow: hidden;
}

/* Header bảng */
table thead tr {
    background-color: #ff9800; /* Vàng */
    color: white;
    text-align: left;
}
table th, table td {
    padding: 12px 15px;
    border-bottom: 1px solid #ddd;
}

/* Dòng xen kẽ */
table tbody tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Hover */
table tbody tr:hover {
    background-color: #fff3e0;
}

/* Nút sửa, xóa */
.action-link {
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 13px;
}
.edit {
    background-color: #ff9800;
    color: white;
}
.edit:hover {
    background-color: #e68900;
}
.delete {
    background-color: #d32f2f;
    color: white;
}
.delete:hover {
    background-color: #b71c1c;
}



 </style>