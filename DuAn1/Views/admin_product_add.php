<main>
  <h1>Thêm sản phẩm</h1>
  <form action="admin.php?ctrl=admin&act=postAddProduct" method="post" enctype="multipart/form-data">
    <label for="Ten">Tên sản phẩm</label><br>
    <input type="text" name="Ten" id="Ten"><br>

    <label for="Gia">Giá</label><br>
    <input type="number" name="Gia" id="Gia"><br>

    <label for="HinhAnh">Hình ảnh</label><br>
    <input type="file" name="HinhAnh" id="HinhAnh"><br>

    <label for="MoTa">Mô tả</label><br>
    <textarea name="MoTa" id="MoTa"></textarea><br>

    <label for="TrangThai">Trạng thái</label><br>
    <select name="TrangThai" id="TrangThai">
      <option value="Hiện">Hiện</option>
      <option value="Ẩn">Ẩn</option>
    </select>
    <br>
    <label for="MaDM">Danh mục</label><br>
    <select name="MaDM" id="MaDM">
      <?php foreach ($categoryList as $category): ?>
        <option value="<?= $category['MaDM'] ?>">
          <?= $category['Ten'] ?>
        </option>
      <?php endforeach; ?>
    </select>
    <br>
    <label for="MaTH">Thương hiệu</label><br>
    <select name="MaTH" id="MaTH">
      <?php foreach ($brandList as $brand): ?>
        <option value="<?= $brand['MaTH'] ?>">
          <?= $brand['Ten'] ?>
        </option>
      <?php endforeach; ?>
    </select>
    <br>
    <button type="submit">Lưu</button>
  </form>
</main>
