<!-- Banner Slider -->
<div class="slider">
    <div class="slides">
        <div class="slide active">
            <img src="public/img/banner1.jpg" alt="Banner 1">
        </div>
        <div class="slide">
            <img src="public/img/banner2.jpg" alt="Banner 2">
        </div>
        <div class="slide">
            <img src="public/img/banner3.jpg" alt="Banner 3">
        </div>
    </div>

    <!-- Nút điều hướng -->
    <button class="prev">&#10094;</button>
    <button class="next">&#10095;</button>
</div>

<script>
    const slides = document.querySelectorAll('.slide');
let currentIndex = 0;

document.querySelector('.next').addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlide();
});

document.querySelector('.prev').addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + slides.length) % slides.length;
    updateSlide();
});

function updateSlide() {
    slides.forEach((slide, index) => {
        slide.style.transform = `translateX(-${currentIndex * 100}%)`;
    });
}

// Chuyển tự động sau 5s
setInterval(() => {
    currentIndex = (currentIndex + 1) % slides.length;
    updateSlide();
}, 5000);
</script>
<!-- Sản phẩm bán chạy -->
<section class="best-seller">
    <h2>SẢN PHẨM BÁN CHẠY</h2>
    <div class="product-list">
        <div class="product-item">
            <img src="https://bizweb.dktcdn.net/100/492/434/products/acer-nitro-5-gaming-an515-57-5669-i5-11400h-8gb-512gb-144hz-4gb-gtx1650-win11-nhqehsv001-031221-100506-600x600.jpg?v=1717294493943" alt="Laptop 1" class="product-image">
            <h3>Laptop Gaming Acer Nitro 5</h3>
            <p class="price">25.000.000₫</p>
            <button>Mua ngay</button>
        </div>
        <div class="product-item">
            <img src="https://cdn.tgdd.vn/Products/Images/44/282885/apple-macbook-pro-m2-2022-xam-600x600.jpg" alt="Laptop 2" class="product-image">
            <h3>MacBook Pro M2</h3>
            <p class="price">42.000.000₫</p>
            <button>Mua ngay</button>
        </div>
        <div class="product-item">
            <img src="https://cdn.tgdd.vn/Products/Images/44/270031/asus-rog-strix-gaming-g513ih-r7-4800h-8gb-512gb-4gb-600x600.jpg" alt="Laptop 3">
            <h3>Asus ROG Strix G15</h3>
            <p class="price">36.500.000₫</p>
            <button>Mua ngay</button>
        </div>
        <div class="product-item">
            <img src="http://cdn.tgdd.vn/Products/Images/44/269554/dell-xps-13-9310-i5-1135g7-8gb-512gb-cap-office-600x600.jpg" alt="Laptop 4">
            <h3>Dell XPS 13</h3>
            <p class="price">30.900.000₫</p>
            <button>Mua ngay</button>
        </div>
    </div>
</section>
<style>/* ===== SẢN PHẨM BÁN CHẠY ===== */
.best-seller {
  padding: 40px 0;
  background-color: #f8f8f8;
  text-align: center;
}

.best-seller h2 {
  font-size: 24px;
  font-weight: bold;
  color: #d70018; /* Màu đỏ chủ đạo */
  margin-bottom: 25px;
  text-transform: uppercase;
}

.product-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 20px;
  padding: 0 15px;
}

.product-item {
  background: #fff;
  border-radius: 8px;
  overflow: hidden;
  padding: 15px;
  transition: all 0.3s ease;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.product-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.product-item img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 5px;
  margin-bottom: 10px;
}

.product-item h3 {
  font-size: 16px;
  color: #333;
  margin: 10px 0 5px;
  min-height: 40px;
}

.product-item .price {
  font-size: 18px;
  font-weight: bold;
  color: #d70018;
  margin-bottom: 10px;
}

.product-item button {
  background-color: #d70018;
  color: #fff;
  border: none;
  padding: 8px 15px;
  border-radius: 5px;
  cursor: pointer;
  font-weight: bold;
  transition: background 0.3s ease;
}

.product-item button:hover {
  background-color: #b30013;
}</style>