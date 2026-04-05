

<?php
/* =========================================
   PHẦN 1: PHP SETUP & LOGIC
   Nguồn:,,
   ========================================= */
session_start();
// include 'header.php'; // Có thể bỏ comment nếu có file này
date_default_timezone_set('Asia/Ho_Chi_Minh');

/* ===== KẾT NỐI DB ===== */
$conn = new mysqli("localhost", "root", "", "banh_store");
$conn->set_charset("utf8mb4");
if ($conn->connect_error) die("DB Error");

/* ===== TRẠNG THÁI LOGIN ===== */
$isLoggedIn = isset($_SESSION['user_id']);
$loggedInUser = $_SESSION['username'] ?? 'Khách';

/* ===== DANH MỤC ===== */
$ds_loai = ['ngot', 'man', 'mi', 'kem'];
$ten_loai = [
    'ngot' => 'Bánh ngọt',
    'man' => 'Bánh mặn',
    'mi' => 'Bánh mì',
    'kem' => 'Bánh kem'
];

/* ===== XỬ LÝ DỮ LIỆU (SEARCH/FILTER) ===== */
$loai_active = $_GET['loai'] ?? 'ngot';
$search = trim($_GET['search'] ?? '');
$san_pham = [];
$today = date('Y-m-d');

if ($search) {
    // Logic tìm kiếm
    $sql = "SELECT b.*, p.gia_khuyen_mai 
            FROM banh b 
            LEFT JOIN promotions p ON b.id=p.banh_id 
            AND p.ngay_bat_dau<=? AND p.ngay_ket_thuc>=? 
            WHERE b.ten_banh LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("sss", $today, $today, $like);
    $stmt->execute();
    $san_pham['search'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Cập nhật trạng thái hiển thị cho tìm kiếm
    $ten_loai['search'] = "Kết quả: \"$search\"";
    $loai_active = 'search';
} else {
    // Logic lấy sản phẩm theo danh mục
    foreach ($ds_loai as $loai) {
        $sql = "SELECT b.*, p.gia_khuyen_mai 
                FROM banh b 
                LEFT JOIN promotions p ON b.id=p.banh_id 
                AND p.ngay_bat_dau<=? AND p.ngay_ket_thuc>=? 
                WHERE b.loai=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $today, $today, $loai);
        $stmt->execute();
        $san_pham[$loai] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}

/* ===== HÀM HỖ TRỢ ===== */
function img($path) {
    if (!$path) return '/Project_cake/img/no-image.jpg';
    return '/Project_cake/' . ltrim($path, '/');
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm | Gấu Bakery</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Nguồn: -->
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        /* =========================================
           PHẦN 2: CSS STYLING
           Nguồn:,,,,,
           ========================================= */
        
        /* Body & Background */
        body {
            background-color: #e8f5f1;
            /* Họa tiết nền SVG và Gradient */
            background-image:
                radial-gradient(circle at 10% 15%, rgba(255,255,255,.6) 0 40px, transparent 41px),
                radial-gradient(circle at 80% 20%, rgba(255,255,255,.5) 0 35px, transparent 36px),
                radial-gradient(circle at 30% 80%, rgba(255,255,255,.5) 0 45px, transparent 46px),
                url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160' opacity='0.15'><text x='10' y='40' font-size='28'>🍰</text><text x='90' y='60' font-size='26'>🍩</text><text x='40' y='110' font-size='26'>🍬</text><text x='100' y='120' font-size='26'>🍓</text></svg>");
            background-repeat: repeat;
            background-size: auto, auto, auto, 220px 220px;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        /* Layout Chính */
        .products-wrap {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 24px;
            padding: 30px;
            background: rgba(255,255,255,0.35); /* Hiệu ứng kính mờ */
            border-radius: 24px;
            max-width: 1200px;
            margin: 20px auto;
        }

        @media(max-width: 900px) {
            .products-wrap { grid-template-columns: 1fr; }
        }

        /* Menu Bên Trái */
        .product-menu {
            background: #f1f8f5;
            padding: 20px;
            border-radius: 16px;
            height: fit-content;
        }
        .product-menu button {
            width: 100%;
            padding: 12px 16px;
            border: none;
            border-radius: 10px;
            background: #fff;
            margin-bottom: 10px;
            text-align: left;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }
        .product-menu button.active,
        .product-menu button:hover {
            background: #457762;
            color: #fff;
        }

        /* Lưới Sản Phẩm */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }
        .product-card {
            background: #fff;
            border-radius: 16px;
            padding: 14px;
            box-shadow: 0 6px 16px rgba(0,0,0,.08);
            display: flex;
            flex-direction: column;
        }
        .product-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 12px;
        }
        .product-name {
            font-weight: 600;
            margin: 10px 0;
            min-height: 42px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .price { margin-bottom: 10px; }
        .price del { color: #aaa; font-size: 14px; margin-right: 5px; }
        .price span { color: #e91e63; font-weight: 700; }
        
        .add-btn {
            margin-top: auto;
            background: #457762;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }
        .add-btn:hover { background: #2f5f4c; }

        /* Modal Popup */
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.6);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-box {
            background: #fff;
            width: 90%;
            max-width: 420px;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
        }
        .modal-box h3 { margin-top: 0; }
        .qty {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }
        .qty input {
            width: 60px;
            text-align: center;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .qty button {
            width: 30px;
            height: 30px;
            cursor: pointer;
            border: 1px solid #ddd;
            background: #f9f9f9;
            border-radius: 4px;
        }
        .hidden { display: none; }
    </style>
</head>
<?php
include 'header.php';
?>
<body>

    <!-- =========================================
         PHẦN 3: NỘI DUNG HTML
         Nguồn:,,,
         ========================================= -->
    <div class="products-wrap">
        <!-- MENU BÊN TRÁI -->
        <aside class="product-menu">
            <?php foreach($ten_loai as $k=>$v): ?>
                <button class="<?= $k == $loai_active ? 'active' : '' ?>"
                        onclick="showCat('<?= $k ?>')">
                    <?= $v ?>
                </button>
            <?php endforeach; ?>
        </aside>

        <!-- NỘI DUNG SẢN PHẨM -->
        <section>
            <?php foreach($san_pham as $k=>$ds): ?>
                <!-- Mỗi danh mục là một div, ẩn hiện bằng JS -->
                <div id="<?= $k ?>" class="cat <?= $k == $loai_active ? '' : 'hidden' ?>">
                    <h2><?= $ten_loai[$k] ?></h2>
                    
                    <div class="product-grid">
                        <?php if(!$ds): ?>
                            <p>Không có sản phẩm nào.</p>
                        <?php endif; ?>

                        <?php foreach($ds as $p): ?>
                            <div class="product-card">
                                <img src="<?= img($p['hinh_anh']) ?>" alt="<?= htmlspecialchars($p['ten_banh']) ?>">
                                <div class="product-name"><?= htmlspecialchars($p['ten_banh']) ?></div>
                                
                                <div class="price">
                                    <?php if($p['gia_khuyen_mai']): ?>
                                        <del><?= number_format($p['gia']) ?>đ</del>
                                        <span><?= number_format($p['gia_khuyen_mai']) ?>đ</span>
                                    <?php else: ?>
                                        <span><?= number_format($p['gia']) ?>đ</span>
                                    <?php endif; ?>
                                </div>

                                <button class="add-btn"
                                        onclick="openQty(<?= $p['id'] ?>,'<?= htmlspecialchars($p['ten_banh']) ?>',<?= $p['gia_khuyen_mai'] ?: $p['gia'] ?>,'<?= img($p['hinh_anh']) ?>')">
                                    <i class="fa fa-cart-plus"></i> Thêm giỏ
                                </button>
                                <button class="btn btn-success btn-add-cart"
        data-id="<?= $p['id'] ?>">

🛒 Thêm vào giỏ
</button>

                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    </div>

    <!-- MODAL CHỌN SỐ LƯỢNG -->
    <div id="qtyModal" class="modal">
        <div class="modal-box">
            <h3 id="mName"></h3>
            <div class="qty">
                <button onclick="chg(-1)">−</button>
                <input id="mQty" type="number" value="1" min="1">
                <button onclick="chg(1)">+</button>
            </div>
            <button class="add-btn" onclick="addCart()">Xác nhận thêm</button>
        </div>
    </div>

    <?php // include 'footer.html'; ?>

    <!-- =========================================
         PHẦN 4: JAVASCRIPT
         Nguồn:,,
         ========================================= -->
    <script>
        let cur = {}; // Biến lưu sản phẩm đang chọn
        const qtyModal = document.getElementById('qtyModal');
        const mQty = document.getElementById('mQty');

        // Hàm chuyển đổi tab danh mục
        function showCat(id) {
            // Ẩn tất cả các tab
            document.querySelectorAll('.cat').forEach(c => c.classList.add('hidden'));
            document.querySelectorAll('.product-menu button').forEach(b => b.classList.remove('active'));
            
            // Hiện tab được chọn
            const target = document.getElementById(id);
            if(target) target.classList.remove('hidden');
            
            // Highlight button (tìm button tương ứng trong menu nếu cần)
            event.target.classList.add('active');
        }

        // Mở modal chọn số lượng
        function openQty(id, name, price, img) {
            cur = { id, name, price, img };
            document.getElementById('mName').innerText = name;
            mQty.value = 1;
            qtyModal.style.display = 'flex';
        }

        // Tăng giảm số lượng
        function chg(v) {
            let newVal = parseInt(mQty.value) + v;
            mQty.value = Math.max(1, newVal);
        }

        // Thêm vào giỏ hàng (LocalStorage)
        function addCart() {
    let q = parseInt(mQty.value);

    fetch('giohang.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `action=add&banh_id=${cur.id}&qty=${q}`
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            alert('Đã thêm vào giỏ!');
            qtyModal.style.display = 'none';
        } else {
            alert('Lỗi thêm giỏ');
        }
    });
}


        // Đóng modal khi click ra ngoài
        qtyModal.onclick = e => {
            if (e.target.id == 'qtyModal') qtyModal.style.display = 'none';
        }
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.btn-add-cart').forEach(btn => {
    btn.onclick = () => {
      fetch('giohang.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'action=add&banh_id=' + btn.dataset.id
      })
      .then(r => r.json())
      .then(d => {
        if (d.success) {
          alert('Đã thêm vào giỏ!');
        } else {
          alert('Lỗi thêm giỏ');
        }
      });
    };
  });
});
    </script>
</body>
</html>
<?php $conn->close(); ?>
<?php
include 'footer.html';
?>