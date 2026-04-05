<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'] ?? 'guest';
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gấu Bakery</title>

  <!-- ===== HEADER ===== -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ===== HEADER ===== */
#site-header {
  background: transparent;   /* ❌ BỎ NỀN TRẮNG */
  width: 100%;
  margin: 0;
  position: sticky;
  top: 0;
  z-index: 1000;
}


#site-header.scrolled .header-inner {
  box-shadow: 0 10px 30px rgba(0,0,0,.18);
  transform: translateY(-2px);
  transition: 0.3s ease;
}



/* ===== HEADER INNER (CỐ ĐỊNH CHIỀU CAO) ===== */
.header-inner {
  max-width: 1200px;
  margin: 20px auto;          
  height: 110px;
  padding: 0 24px;

  display: flex;
  align-items: center;
  justify-content: space-between;

  background: #fff;           
  border-radius: 18px;
  box-shadow: 0 6px 18px rgba(0,0,0,.12);
}

/* ===== LOGO (CỐ ĐỊNH) ===== */
.logo {
  display: flex;
  align-items: center;
  height: 100%;
}

.logo img {
  height: 80px;               
  width: auto;
  object-fit: contain;
}

/* ===== NAV ===== */
#main-nav {
  height: 100%;
  display: flex;
  align-items: center;
}

#main-nav ul {
  display: flex;
  align-items: center;
  list-style: none;
  margin: 0;
  padding: 0;
  gap: 22px;

  white-space: nowrap;        /* 🔒 KHÔNG XUỐNG DÒNG */
}

#main-nav li {
  margin: 0;
}

#main-nav a {
  font-size: 17px;
  font-weight: 500;
  color: #626A67;
  padding: 6px 4px;
  text-decoration: none;
  transition: 0.3s;
  line-height: 1;             /* 🔒 TRÁNH NHẢY */
}

#main-nav a:hover,
#main-nav a.active {
  color: #8b4513;
  border-bottom: 3px solid #8b4513;
}
/* ===== SEARCH ===== */
.search-box {
  position: relative;
}

.search-box input {
  padding: 8px 36px 8px 14px;
  border-radius: 20px;
  border: 1px solid #ccc;
  outline: none;
  width: 180px;
}

.search-box i {
  position: absolute;
  right: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #888;
}

.search-result {
  position: absolute;
  top: 40px;
  left: 0;
  width: 100%;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 6px 18px rgba(0,0,0,.15);
  display: none;
}

.search-result div {
  padding: 10px;
  cursor: pointer;
}

.search-result div:hover {
  background: #f5f5f5;
}
.search-box button {
  position: absolute;
  right: 8px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  color: #888;
}

/* ===== SEARCH RESULT ITEM (KHÓA SIZE ẢNH) ===== */
.search-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px;
  text-decoration: none;
  color: #333;
}

.search-item img {
  width: 56px;        /* 🔒 khóa chiều ngang */
  height: 56px;       /* 🔒 khóa chiều dọc */
  min-width: 56px;    /* 🔒 chống co */
  min-height: 56px;
  object-fit: cover;  /* ✨ cắt ảnh cho đẹp */
  border-radius: 8px;
  background: #f2f2f2;
}

.search-item:hover {
  background: #f5f5f5;
}

.search-info {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.search-name {
  font-size: 14px;
  font-weight: 500;
  line-height: 1.3;
}

.search-price {
  font-size: 13px;
  color: #8b4513;
}

/* ===== NOTIFICATION ===== */
.notify-box {
  position: relative;
}

.notify-list {
  position: absolute;
  right: 0;
  top: 30px;
  width: 260px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 6px 18px rgba(0,0,0,.15);
  display: none;
}

.notify-list div {
  padding: 12px;
  font-size: 14px;
  border-bottom: 1px solid #eee;
}

.notify-list div:last-child {
  border-bottom: none;
}
.notification-item {
    cursor: pointer;
    padding: 10px;
}

.notification-item:hover {
    background-color: #f2f2f2;
}


/* ===== USER ACTIONS ===== */
#user-actions {
  display: flex;
  align-items: center;
  height: 100%;
  gap: 18px;
}

#user-actions a {
  color: #626A67;
  font-size: 18px;
  transition: 0.3s;
  line-height: 1;             /* 🔒 TRÁNH NHẢY */
}

#user-actions a:hover {
  color: #8b4513;
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {
  .header-inner {
    height: auto;             /* Mobile cho co giãn */
    padding: 16px;
    flex-direction: column;
    gap: 14px;
  }

  #main-nav ul {
    flex-wrap: wrap;
    justify-content: center;
    white-space: normal;
  }
}
/* ===== NOTIFY ===== */
.notify-box {
    position: relative;
}

.notify-list {
    position: absolute;
    right: 0;
    top: 30px;
    width: 260px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,.15);
    display: none;
}

.notify-list div {
    padding: 12px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}
</style>

<header id="site-header">
  <div class="header-inner">

    <div class="logo">
      <a href="index.php">
        <img src="img/logo.jpg" alt="Gấu Bakery">
      </a>
    </div>

    <nav id="main-nav">
      <ul>
        <li><a href="index.php"><i class="fa-solid fa-house"></i> TRANG CHỦ</a></li>
        <li><a href="product.php"><i class="fa-solid fa-bread-slice"></i> SẢN PHẨM</a></li>
        <li><a href="sukien.php"><i class="fa-solid fa-calendar-day"></i> SỰ KIỆN</a></li>
        <li><a href="blog.php"><i class="fa-solid fa-blog"></i> BLOG</a></li>
        <li><a href="#contact"><i class="fa-solid fa-envelope"></i> LIÊN HỆ</a></li>
      </ul>
    </nav>
   <!-- SEARCH -->
    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Tìm bánh...">
        <button type="button" id="searchBtn">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <div class="search-result" id="searchResult"></div>
    </div>
    <div id="user-actions">
        <a href="thongtinkh.php"><i class="fa-solid fa-user"></i></a>
        <a href="giohang.php"><i class="fa-solid fa-cart-shopping"></i></a>

        <div class="notify-box">
            <i class="fa-solid fa-bell" onclick="toggleNotify()"></i>
            <div class="notify-list" id="notifyList">
                <?php if ($role === 'admin'): ?>
                    <div>📦 Có đơn hàng mới</div>
                <?php elseif ($role === 'user'): ?>
                    <div>🚚 Đơn hàng đang giao</div>
                <?php else: ?>
    <div class="notification-item" onclick="goToEvent()">
        🎉 Có sự kiện mới
    </div>
<?php endif; ?>
            </div>
        </div>
    </div>

</div>
</header>
<!-- ===== JS ===== -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
/* ===== SEARCH AJAX ===== */
$(document).ready(function () {

    function doSearch() {
        let keyword = $("#searchInput").val().trim();
        if (keyword.length < 2) {
            $("#searchResult").hide().html("");
            return;
        }

        $.ajax({
            url: "index.php",
            method: "POST",
            data: {
                search_products: true,
                keyword: keyword
            },
            dataType: "json",
            success: function (res) {
                if (res.success && res.products.length > 0) {
                    let html = "";
                    res.products.forEach(p => {
                        html += `
<a class="search-item" href="product.php?search=${encodeURIComponent(p.ten_banh)}">
    <img src="${p.hinh_anh}" alt="${p.ten_banh}">
    <div class="search-info">
        <div class="search-name">${p.ten_banh}</div>
        <small class="search-price">${p.formatted_price}</small>
    </div>
</a>`;


                    });
                    $("#searchResult").html(html).show();
                } else {
                    $("#searchResult").html("<div style='padding:10px'>Không tìm thấy</div>").show();
                }
            }
        });
    }

    $("#searchInput").on("keyup", doSearch);
    $("#searchBtn").on("click", doSearch);

    $("#searchInput").on("keypress", function(e){
        if (e.which === 13) {
            e.preventDefault();
            doSearch();
        }
    });

    $(document).on("click", function(e){
        if (!$(e.target).closest(".search-box").length) {
            $("#searchResult").hide();
        }
    });
});

/* ===== NOTIFY ===== */
function toggleNotify() {
    const box = document.getElementById("notifyList");
    box.style.display = box.style.display === "block" ? "none" : "block";
}
function goToEvent() {
    document.getElementById("notifyList").style.display = "none";
    window.location.href = "sukien.php";
}

</script>

</body>
</html>