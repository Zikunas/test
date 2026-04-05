
<?php
/* ==========================================================================
   PHẦN 1: CẤU HÌNH & KẾT NỐI (PHP)
   ========================================================================== */
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 1. Kết nối cơ sở dữ liệu
$conn = new mysqli("localhost", "root", "", "banh_store");
$conn->set_charset("utf8mb4");
if ($conn->connect_error) {
    die("Kết nối CSDL thất bại: " . $conn->connect_error);
}

// 2. Lấy giỏ hàng (nếu đã login)
$cartItems = [];
if (isset($_SESSION['user_id'])) {
    $uid = (int)$_SESSION['user_id'];
    $sql = "
        SELECT c.*, b.ten_banh, b.hinh_anh, b.gia
        FROM cart c
        JOIN banh b ON c.banh_id = b.id
        WHERE c.user_id = ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $cartItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// 3. Hàm hỗ trợ xử lý ảnh
function buildImageUrl(?string $path): string {
    if (!$path) return '/Project_cake/img/no-image.jpg';
    return '/Project_cake/' . ltrim($path, '/');
}


// 4. Kiểm tra trạng thái đăng nhập
$isLoggedIn   = isset($_SESSION['user_id']);
$loggedInUser = $_SESSION['username'] ?? 'Khách';

/* --------------------------------------------------------------------------
   XỬ LÝ AJAX (API - TRẢ VỀ JSON RỒI EXIT NGAY)
   -------------------------------------------------------------------------- */

// A. Tìm kiếm sản phẩm
if (isset($_POST['search_products'])) {
    header('Content-Type: application/json');
    $kw = trim($_POST['keyword']);
    $stmt = $conn->prepare("SELECT id, ten_banh, gia, hinh_anh FROM banh WHERE ten_banh LIKE ? LIMIT 5");
    $searchKw = "%$kw%";
    $stmt->bind_param("s", $searchKw);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    foreach ($result as &$item) {
        $item['hinh_anh'] = buildImageUrl($item['hinh_anh']);
        $item['formatted_price'] = number_format($item['gia'], 0, ',', '.') . ' VNĐ';
    }
    
    echo json_encode(['success' => true, 'products' => $result]);
    exit; // QUAN TRỌNG: Ngắt trang ngay
}

// B. Thêm vào giỏ hàng
if (isset($_POST['add_to_cart'])) {
    header('Content-Type: application/json');
    
    // 1. Check login
    if (!$isLoggedIn) {
        echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để mua hàng']);
        exit;
    }
    
    // 2. Validate dữ liệu
    $banh_id = isset($_POST['banh_id']) ? (int)$_POST['banh_id'] : 0;
    $qty     = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
    $user_id = (int)$_SESSION['user_id'];
    
    if ($banh_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID sản phẩm không hợp lệ']);
        exit;
    }
    
    // 3. Prepare SQL: Insert hoặc Update
    $sql = "INSERT INTO cart (user_id, banh_id, quantity) VALUES (?, ?, ?) 
            ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống (SQL): ' . $conn->error]);
        exit;
    }
    
    // 4. Bind & Execute
    $stmt->bind_param("iii", $user_id, $banh_id, $qty);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => '🛒 Đã thêm vào giỏ hàng thành công!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi khi thêm vào giỏ: ' . $stmt->error]);
    }
    exit; // Ngắt trang
}

/* --------------------------------------------------------------------------
   LẤY DỮ LIỆU ĐỂ HIỂN THỊ HTML (VIEW MODEL)
   -------------------------------------------------------------------------- */
// 1. Dữ liệu Banner
$slides = [
    [
        'title' => 'Tết Tinh Túy',
        'sub'   => 'Bánh thủ công cho mùa đoàn viên – trọn vị yêu thương.',
        'img_noi' => 'img/banhngot/i6.jpg',
        'link'  => 'product.php',
        'event_class' => 'banner-tet',
        'icon_1' => '🌸', 'icon_2' => '🧧', 'icon_3' => '✨',
        'cta' => 'Đặt bánh Tết'
    ],
    [
        'title' => 'Ngọt Ngào Yêu Thương',
        'sub'   => 'Hương vị Sô-cô-la đậm đà cho mùa yêu.',
        'img_noi' => 'img/banhngot/i7.jpg',
        'link'  => 'product.php',
        'event_class' => 'banner-valentine',
        'icon_1' => '❤️', 'icon_2' => '🍫', 'icon_3' => '✨',
        'cta' => 'Chọn quà ngọt'
    ],
    [
        'title' => 'Tươi Mới Mỗi Ngày',
        'sub'   => 'Trái cây tươi trên từng lớp kem mát lành.',
        'img_noi' => 'img/banhngot/i8.jpg',
        'link'  => 'product.php',
        'event_class' => 'banner-default',
        'icon_1' => '🍓', 'icon_2' => '🍰', 'icon_3' => '✨',
        'cta' => 'Mua ngay'
    ]
];

// 2. Lấy sản phẩm bán chạy
$res_prod = $conn->query("SELECT * FROM banh WHERE is_featured=1 ORDER BY id DESC LIMIT 10");
$products = ($res_prod) ? $res_prod->fetch_all(MYSQLI_ASSOC) : [];

// 3. Lấy đánh giá khách hàng
$sql_review = "SELECT * FROM reviews ORDER BY timestamp DESC LIMIT 4";
$res_review = $conn->query($sql_review);
$reviews    = ($res_review) ? $res_review->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gấu Bakery - Trang Chủ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

    
    <style>
        /* TỔNG HỢP CSS */
        * { box-sizing: border-box; }
        body {
            margin: 0; font-family: 'Poppins', sans-serif; color: #333; background-color: #e8f5f1;
            background-image:
                radial-gradient(circle at 10% 15%, rgba(255,255,255,.6) 0 40px, transparent 41px),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,.5) 0 35px, transparent 36px),
                url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160' opacity='0.15'><text x='10' y='40' font-size='28'>🍰</text><text x='90' y='60' font-size='26'>🍩</text></svg>");
        }
        a { text-decoration: none; color: inherit; }
        .btn-primary { background: #ff6b9c; color: #fff; padding: 12px 32px; border-radius: 30px; font-weight: 600; transition: .3s; cursor: pointer; border:none; }
        .btn-primary:hover { background: #e05585; transform: translateY(-2px); }

        /* BANNER */
        #banner { padding: 50px 20px; max-width: 1200px; margin: 0 auto; }
        .banner-wrap {
            position: relative; display: none; align-items: center; gap: 60px; padding: 40px 60px;
            min-height: 440px; border-radius: 36px; overflow: hidden;
            background: var(--bg-gradient);
            box-shadow: 0 40px 80px var(--shadow-color), inset 0 0 0 1px rgba(255,255,255,.6);
            transition: transform .4s ease;
        }
        .banner-wrap.fade { display: flex; animation: slideFade 1.2s cubic-bezier(.22,1,.36,1) both; }
        .banner-wrap:hover { transform: translateY(-2px); }
        
        .banner-content { flex: 0 0 45%; max-width: 45%; z-index: 2; }
        .hero-title { font-size: 58px; font-weight: 700; margin-bottom: 14px; letter-spacing: -0.6px; }
        .banner-content p { font-size: 18px; line-height: 1.6; opacity: .85; }
        .banner-content .btn { margin-top: 20px; padding: 14px 34px; border-radius: 999px; font-weight: 600; box-shadow: 0 14px 28px rgba(255,120,160,.35); transition: transform .3s ease, box-shadow .3s ease; }
        .banner-content .btn:hover { transform: translateY(-2px); box-shadow: 0 20px 40px rgba(255,120,160,.45); }

        .banner-image { flex: 0 0 55%; max-width: 55%; display: flex; justify-content: center; align-items: center; padding-right: 100px; }
        .banner-image img { width: 100%; max-width: 520px; object-fit: contain; border-radius: 28px; box-shadow: 0 30px 60px rgba(0,0,0,.18), 0 0 0 10px rgba(255,255,255,.35); animation: floatImage 6s ease-in-out infinite; }
        
        @keyframes floatImage { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes slideFade { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* ICONS & DOTS */
        .banner-icons span { position: absolute; font-size: 28px; opacity: 0.35; animation: iconFall linear infinite; pointer-events: none; }
        .banner-icons span:nth-child(1) { left: 15%; animation-duration: 14s; }
        .banner-icons span:nth-child(2) { left: 50%; animation-duration: 18s; }
        .banner-icons span:nth-child(3) { left: 80%; animation-duration: 16s; }
        @keyframes iconFall { from { top: -10%; transform: rotate(0deg); } to { top: 110%; transform: rotate(180deg); } }
        
        .dots-container { text-align: center; margin-top: 16px; }
        .dot { width: 12px; height: 12px; background: #ddd; border-radius: 50%; display: inline-block; margin: 0 5px; cursor: pointer; }
        .active-dot { background: #ff6b9c; }

        /* EVENT COLORS */
        .banner-tet { --bg-gradient: linear-gradient(135deg, #fff1f1, #ffe2e2); --shadow-color: rgba(255, 120, 120, 0.35); }
        .banner-valentine { --bg-gradient: linear-gradient(135deg, #fff0f4, #ffd6e4); --shadow-color: rgba(200, 80, 120, 0.35); }
        .banner-default { --bg-gradient: linear-gradient(135deg, #f6f9ff, #eef2ff); --shadow-color: rgba(120, 150, 255, 0.35); }

        /* PRODUCTS & REVIEWS */
        #products, #reviews { max-width: 1200px; margin: 60px auto; padding: 0 20px; }
        .products-decor { position: relative; padding: 90px 24px; border-radius: 40px; overflow: hidden; background: linear-gradient(135deg, #f7fffc 0%, #f1fbf7 35%, #fff6f9 100%); box-shadow: 0 40px 80px rgba(63,127,101,.18); }
        .section-title { text-align: center; font-size: 32px; margin-bottom: 30px; position: relative; z-index: 2; }
        
        .product-list { display: flex; gap: 25px; overflow-x: auto; padding-bottom: 25px; }
        .product-card { min-width: 260px; background: rgba(255,255,255,.92); border-radius: 18px; padding: 15px; text-align: center; box-shadow: 0 12px 30px rgba(0,0,0,.08); transition: .3s; }
        .product-card:hover { transform: translateY(-6px); }
        .product-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 14px; margin-bottom: 14px; }
        .price { color: #ff6b9c; font-weight: 700; display: block; margin-bottom: 15px; }
        .add-to-cart { width: 100%; background: #3f7f65; color: #fff; border: none; padding: 10px; border-radius: 22px; cursor: pointer; }
        .add-to-cart:hover { background: #2c5c49; }
/* ================= REVIEW SECTION ================= */
#reviews.products-decor {
    max-width: 1200px;
    margin: 70px auto;
    padding: 56px 28px 60px;
    border-radius: 42px;
    background: linear-gradient(
        135deg,
        #f7fffc 0%,
        #f1fbf7 35%,
        #fff6f9 100%
    );
    box-shadow: 0 40px 80px rgba(63,127,101,.18);
    position: relative;
}

/* ================= TITLE ================= */
#reviews .section-title {
    text-align: center;
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 32px;
    color: #333;
}

/* ================= REVIEW LIST ================= */
.review-list {
    display: flex;
    gap: 28px;
    overflow-x: auto;
    padding: 10px 8px 30px;
    scroll-snap-type: x mandatory;
    padding-bottom: 12px; /* trước 30px */
}

.review-list::-webkit-scrollbar {
    height: 8px;
}
.review-list::-webkit-scrollbar-thumb {
    background: #f3b6c6;
    border-radius: 10px;
}

/* ================= REVIEW CARD ================= */
.review-card {
    scroll-snap-align: start;
    min-width: 280px;
    max-width: 280px;
    min-height: 160px;
    background: rgba(255,255,255,.95);
    border-radius: 22px;
    padding: 22px 22px 20px;
    box-shadow: 0 14px 34px rgba(0,0,0,.09);
    display: flex;
    flex-direction: column;
    transition: .3s ease;
}

.review-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 44px rgba(0,0,0,.12);
}

/* ================= REVIEW HEADER ================= */
.review-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 14px;
}

.review-user {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #444;
}

/* ================= STARS ================= */
.review-stars {
    font-size: 14px;
    color: #ffb400;
}

/* ================= REVIEW BODY ================= */
.review-body {
    font-size: 14px;
    line-height: 1.65;
    color: #444;
    margin: 6px 0 16px;
    flex-grow: 1;
}

/* ================= REVIEW DATE ================= */
.review-date {
    font-size: 12px;
    color: #999;
    text-align: right;
    margin-top: auto;
}

/* ================= WRITE REVIEW BUTTON ================= */
.write-review-btn {
    position: absolute;
    top: 40px;
    right: 40px;
    background: #ff6f91;
    color: #fff;
    border-radius: 999px;
    padding: 10px 18px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: .3s;
}

.write-review-btn:hover {
    background: #ff4f78;
    transform: translateY(-2px);
}

/* ================= MOBILE ================= */
@media (max-width: 768px) {
    #reviews.products-decor {
        padding: 60px 18px;
        border-radius: 30px;
    }

    #reviews .section-title {
        font-size: 26px;
        margin-bottom: 34px;
    }

    .review-card {
        min-width: 250px;
        max-width: 250px;
        min-height: 170px;
    }

    .write-review-btn {
        top: 22px;
        right: 22px;
        padding: 8px 14px;
        font-size: 13px;
    }
}

/* ================= CONTACT SECTION (FINAL – CLEAN) ================= */
.contact-section {
    padding: 60px 0 70px;
    background: transparent;
}

/* ===== KHUNG SECTION (GIỐNG PRODUCTS / REVIEWS) ===== */
.contact-box {
    max-width: 1200px;
    margin: 0 auto;
    padding: 56px 28px 60px;
    border-radius: 42px;

    background: linear-gradient(
        135deg,
        #f7fffc 0%,
        #f1fbf7 35%,
        #fff6f9 100%
    );

    box-shadow: 0 40px 80px rgba(63,127,101,.18);
}

/* ===== HEADER (GIỐNG REVIEW) ===== */
.contact-header {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 36px;
}

/* dùng chung class section-title của site */
.contact-header .section-title {
    margin: 0;
}

/* ===== MAP ===== */
.map-container {
    width: 72%;
    max-width: 820px;
    height: 360px;
    margin: 0 auto;

    border-radius: 26px;
    overflow: hidden;
    background: #fff;

    box-shadow: 0 20px 45px rgba(0,0,0,0.15);
}

.map-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* ===== MOBILE ===== */
@media (max-width: 768px) {
    .contact-section {
        padding: 50px 0 60px;
    }

    .contact-box {
        padding: 42px 18px 46px;
        border-radius: 30px;
    }

    .map-container {
        width: 95%;
        height: 300px;
    }
}


/* icon chung */
.decor-icon {
    position: absolute;
    font-size: 42px;
    opacity: 0.16;
    filter: blur(1.8px);
    animation: decorFloat 9s ease-in-out infinite;
    user-select: none;
}

/* vị trí từng icon */
.decor-icon:nth-child(1) { top: 6%;  left: 6%;  animation-delay: 0s; }   /* 🍰 */
.decor-icon:nth-child(2) { top: 14%; right: 18%; animation-delay: 1s; }  /* 🎂 */
.decor-icon:nth-child(3) { bottom: 22%; left: 10%; animation-delay: 2s; } /* 🧁 */

.decor-icon:nth-child(4) { top: 36%; left: 2%;  animation-delay: 3s; }    /* 🐻 */
.decor-icon:nth-child(5) { bottom: 10%; right: 8%; animation-delay: 4s; } /* 💗 */
.decor-icon:nth-child(6) { top: 8%;  right: 34%; animation-delay: 5s; }   /* ✨ */

.decor-icon:nth-child(7) { bottom: 34%; right: 2%; animation-delay: 6s; } /* 📍 */
.decor-icon:nth-child(8) { top: 52%; right: 18%; animation-delay: 7s; }   /* ☎️ */
.decor-icon:nth-child(9) { bottom: 6%; left: 36%; animation-delay: 8s; }  /* ✉️ */

/* animation nổi chậm */
@keyframes decorFloat {
    0%, 100% {
        transform: translate(0, 0);
    }
    50% {
        transform: translate(8px, -18px);
    }
}

/* đảm bảo card nổi trên icon */
.contact-wrapper,
.contact-card {
    position: relative;
    z-index: 1;
}

/* mobile: ẩn icon */
@media (max-width: 768px) {
    .contact-decor {
        display: none;
    }
}

        .decor-icon { position: absolute; font-size: 38px; opacity: 0.18; filter: blur(1.5px); animation: decorFloat 8s ease-in-out infinite; }
        .decor-icon:nth-child(1) { top: 6%; left: 8%; animation-delay: 0s; }
        @keyframes decorFloat { 0%, 100% { transform: translateY(0) translateX(0); } 50% { transform: translateY(-18px) translateX(6px); } }

        /* MODAL */
        .review-modal { position: fixed; inset: 0; background: rgba(0,0,0,.5); display: none; align-items: center; justify-content: center; z-index: 2000; }
        .review-box { background: #fff; width: 100%; max-width: 420px; padding: 26px; border-radius: 22px; text-align: center; }
        .review-box textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 14px; margin-bottom: 15px; }
        .stars i { font-size: 26px; color: #ddd; cursor: pointer; margin: 0 5px; }
        .stars i.active { color: #ffb703; }

        /* RESPONSIVE */
        @media (max-width: 992px) { .contact-card { grid-template-columns: 1fr; padding: 40px 36px; } .map-card iframe { height: 320px; } }
        @media (max-width: 768px) { 
            .banner-wrap { flex-direction: column; text-align: center; padding: 30px; }
            .banner-content, .banner-image { max-width: 100%; }
            .banner-image img { height: 240px; width: 100%; }
        }
        @media (max-width: 576px) { .contact-wrapper { padding: 0 20px; } .contact-title { font-size: 28px; } }
    </style>
</head>
<body>

<!-- 1. HEADER -->
<?php include 'header.php'; ?>

<!-- 2. BANNER SLIDESHOW -->
<section id="banner">
    <div class="slideshow-container">
        <?php foreach ($slides as $index => $slide): ?>
        <div class="banner-wrap fade slide-item <?= $slide['event_class'] ?>">
            <!-- ICON RƠI NHẸ -->
            <div class="banner-icons">
                <span><?= $slide['icon_1'] ?? '✨' ?></span>
                <span><?= $slide['icon_2'] ?? '🌸' ?></span>
                <span><?= $slide['icon_3'] ?? '🧧' ?></span>
            </div>
            <!-- TEXT -->
            <div class="banner-content">
                <h1 class="hero-title"><?= $slide['title'] ?></h1>
                <p class="hero-subtitle"><?= $slide['sub'] ?></p>
                <a href="<?= $slide['link'] ?>" class="btn btn-primary">
                    <?= $slide['cta'] ?? 'Mua ngay' ?>
                </a>
            </div>
            <!-- IMAGE -->
            <div class="banner-image">
                <img src="<?= buildImageUrl($slide['img_noi']) ?>" alt="<?= htmlspecialchars($slide['title']) ?>">
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- DOTS -->
        <div class="dots-container">
            <?php foreach ($slides as $index => $slide): ?>
            <span class="dot" onclick="currentSlide(<?= $index + 1 ?>)"></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. SẢN PHẨM BÁN CHẠY -->
<section id="products" class="products-decor">
    <h2 class="section-title">Sản phẩm bán chạy</h2>
    <div style="text-align:center; color:#666; margin-bottom:15px;">
        <i class="fa-solid fa-arrow-right"></i> Kéo sang để xem thêm
    </div>
    <div class="product-list">
        <?php if(!empty($products)): ?>
            <?php foreach($products as $p): ?>
            <div class="product-card">
                <img src="<?= buildImageUrl($p['hinh_anh']) ?>" alt="<?= htmlspecialchars($p['ten_banh']) ?>">
                <h3><?= htmlspecialchars($p['ten_banh']) ?></h3>
                <span class="price"><?= number_format($p['gia'], 0, ',', '.') ?> VNĐ</span>
                <button class="add-to-cart" data-id="<?= $p['id'] ?>">
                    <i class="fa-solid fa-cart-plus"></i> Chọn mua
                </button>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; width:100%;">Đang cập nhật sản phẩm...</p>
        <?php endif; ?>
    </div>
</section>

<!-- 4. KHÁCH HÀNG ĐÁNH GIÁ -->
<section id="reviews" class="products-decor">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <h2 class="section-title" style="margin: 0 auto;">Khách hàng nói gì?</h2>
        <button onclick="openReviewForm()" class="btn-primary">
            <i class="fa-solid fa-pen"></i> Viết đánh giá
        </button>
    </div>
    <div class="review-list">
        <?php if (!empty($reviews)): ?>
            <?php foreach($reviews as $r): ?>
            <div class="review-card">
                <div class="review-header">
                    <div class="review-user">
                        <i class="fa-solid fa-circle-user" style="color: #ff6b9c;"></i>
                        <b><?= htmlspecialchars($r['name']) ?></b>

                    </div>
                    <div class="stars-show" style="color: #ffb703;">
                        <?php for($i=1; $i<=5; $i++): ?>
                            <i class="<?= $i <= ($r['rating'] ?? 5) ? 'fa-solid' : 'fa-regular' ?> fa-star"></i>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="review-body">
                    "<?= htmlspecialchars($r['text']) ?>"
                </div>
                <div class="review-date" style="font-size:12px; color:#999; text-align:right;">
                    <i class="fa-regular fa-clock"></i> <?= date('d/m/Y', strtotime($r['timestamp'])) ?>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align: center; color: #666;">
                <p>Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- 5. BẢN ĐỒ LIÊN HỆ -->

<section id="contact" class="contact-section">
    <div class="contact-box">

        <!-- HEADER giống review -->
        <div class="contact-header">
            <h2 class="section-title">Liên hệ với chúng tôi</h2>
        </div>

        <!-- MAP -->
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.314521786187!2d106.69414421018399!3d10.787205258951303!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f005001ccb3%3A0xdccf506f9c7ac11f!2zR-G6pFUgQmFrZXJ5!5e0!3m2!1svi!2s!4v1746437061125!5m2!1svi!2s"
                loading="lazy"
                allowfullscreen
            ></iframe>
        </div>

    </div>
</section>


<!-- MODAL ĐÁNH GIÁ -->
<div id="reviewModal" class="review-modal">
    <div class="review-box">
        <h3>Đánh giá của bạn</h3>
        <div class="stars">
            <i class="fa-solid fa-star" data-star="1"></i>
            <i class="fa-solid fa-star" data-star="2"></i>
            <i class="fa-solid fa-star" data-star="3"></i>
            <i class="fa-solid fa-star" data-star="4"></i>
            <i class="fa-solid fa-star" data-star="5"></i>
        </div>
        <textarea placeholder="Cảm nhận của bạn về bánh..." rows="4"></textarea>
        <div class="review-actions" style="display:flex; gap:10px; justify-content:center;">
            <button class="btn-primary" onclick="submitReview()">Gửi</button>
            <button class="btn-primary" style="background:#e0e0e0; color:#333;" onclick="closeReviewForm()">Hủy</button>
        </div>
    </div>
</div>

<!-- 6. FOOTER -->
<?php include 'footer.html'; ?>

<!-- JAVASCRIPT LOGIC -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    $("#searchInput").on("keyup", function () {
        let keyword = $(this).val().trim();
        if (keyword.length < 2) {
            $("#searchResult").html("").hide();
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
                            <a href="product_detail.php?id=${p.id}" class="search-item">
                                <img src="${p.hinh_anh}">
                                <div>
                                    <div>${p.ten_banh}</div>
                                    <small>${p.formatted_price}</small>
                                </div>
                            </a>
                        `;
                    });
                    $("#searchResult").html(html).show();
                } else {
                    $("#searchResult").html("<div class='empty'>Không tìm thấy</div>").show();
                }
            }
        });
    });

    // Click ngoài thì ẩn
    $(document).click(function(e){
        if(!$(e.target).closest(".search-box").length){
            $("#searchResult").hide();
        }
    });
});
</script>

<script>
    // --- 1. SLIDESHOW LOGIC ---
    let slideIndex = 1;
    showSlides(slideIndex);
    
    function currentSlide(n) { showSlides(slideIndex = n); }
    
    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("slide-item");
        let dots = document.getElementsByClassName("dot");
        if (slides.length === 0) return;
        if (n > slides.length) {slideIndex = 1}
        if (n < 1) {slideIndex = slides.length}
        
        for (i = 0; i < slides.length; i++) { slides[i].style.display = "none"; }
        for (i = 0; i < dots.length; i++) { dots[i].className = dots[i].className.replace(" active-dot", ""); }
        
        slides[slideIndex-1].style.display = "flex";
        if(dots.length > 0) { dots[slideIndex-1].className += " active-dot"; }
    }
    
    setInterval(function() { slideIndex++; showSlides(slideIndex); }, 4000);

    // --- 2. ADD TO CART AJAX ---
    $(document).ready(function() {
        $('.add-to-cart').click(function() {
            var btn = $(this);
            var originalText = btn.html();
            var banh_id = btn.data('id');
            
            btn.html('<i class="fa-solid fa-spinner fa-spin"></i> ...');
            btn.prop('disabled', true);
            
            $.ajax({
                url: 'index.php',
                type: 'POST',
                data: { add_to_cart: true, banh_id: banh_id, quantity: 1 },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                    } else {
                        alert('❌ ' + response.message);
                    }
                    btn.html(originalText);
                    btn.prop('disabled', false);
                },
                error: function(xhr, status, error) {
                    console.log('AJAX ERROR:', xhr.responseText);
                    alert('Lỗi kết nối server (Xem Console để biết chi tiết)');
                    btn.html(originalText);
                    btn.prop('disabled', false);
                }
            });
        });
    });

    // --- 3. REVIEW LOGIC ---
    let selectedStars = 0;
    function openReviewForm() { document.getElementById("reviewModal").style.display = "flex"; }
    function closeReviewForm() { document.getElementById("reviewModal").style.display = "none"; }
    
    document.querySelectorAll(".stars i").forEach(star => {
        star.addEventListener("click", function () {
            selectedStars = this.dataset.star;
            document.querySelectorAll(".stars i").forEach(s => {
                s.classList.toggle("active", s.dataset.star <= selectedStars);
            });
        });
    });
    
    function submitReview() {
        if (selectedStars == 0) { alert("Vui lòng chọn số sao ⭐"); return; }
        alert("Cảm ơn đánh giá của bạn! 💖");
        closeReviewForm();
    }
</script>
</body>
</html>
<?php if(isset($conn)) $conn->close(); ?>