
<?php
/* =================================================================================
   PHẦN 1: CẤU HÌNH & HEADER
   ================================================================================= */
$pageTitle = 'Chính sách Thanh toán';
// Giả định file header.php đã tồn tại như trong source
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Thư viện CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- PHẦN 2: CSS TÙY CHỈNH (GIAO DIỆN SỔ TAY) -->
    <style>
        /* Thiết lập nền chung */
        body { background: #f6f7fb; }

        /* Khung bao bọc màu trắng */
        .policy-wrapper {
            background: #ffffff;
            border-radius: 32px;
            padding: 36px;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        /* Giao diện cuốn sổ (Nền vàng) */
        .notebook {
        background: linear-gradient(
        180deg,
        #fde8ee 0%,
        #f6f0ff 100%
    );

            border-radius: 24px;
            padding: 32px;
            position: relative;
        }


        /* Trang giấy (Accordion Item) */
        .notebook-page {
            background: #fff;
            border-radius: 18px !important;
            margin-bottom: 18px;
            border: none;
            box-shadow: 0 8px 24px rgba(0,0,0,.08);
            overflow: hidden; /* Đảm bảo bo góc đẹp */
        }

        /* Nút bấm Accordion */
        .accordion-button {
            border-radius: 18px !important;
            font-weight: 600;
            font-size: 17px;
            padding: 20px 24px;
            background: #eaf1ff;
            border: none;
            box-shadow: none !important; /* Loại bỏ viền xanh khi click của Bootstrap */
        }
        .accordion-button:not(.collapsed) {
            background: #dbe8ff;
            color: #1f3c88;
        }
        /* Ẩn mũi tên mặc định của Bootstrap */
        .accordion-button::after { display: none; }

        /* Icon đại diện cho từng mục */
        .page-icon {
            width: 42px; height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center; justify-content: center;
            color: #fff;
            margin-right: 14px;
            font-size: 18px;
        }
        /* Màu nền icon */
        .bg-blue  { background: #3b82f6; }
        .bg-red   { background: #ef4444; }
        .bg-green { background: #10b981; }

        /* Danh sách chính sách chi tiết */
        .policy-list { list-style: none; padding: 0; margin: 0; }
        
        .policy-list li {
            display: flex;
            gap: 16px;
            background: #f9fafb;
            padding: 18px 20px;
            border-radius: 16px;
            margin-bottom: 16px;
        }
        /* Loại bỏ margin bottom của item cuối cùng */
        .policy-list li:last-child { margin-bottom: 0; }

        .policy-item-icon { font-size: 22px; min-width: 30px; }
        
        .policy-item-content strong { display: block; margin-bottom: 4px; }
        
        .policy-item-content p {
            margin: 0;
            color: #444;
            font-size: 15px;
            line-height: 1.6;
        }
    </style>
</head>

<body>
    <!-- PHẦN 3: NỘI DUNG CHÍNH -->
    <section class="container my-5">
        <div class="card shadow-lg border-0 rounded-4 p-4">
            
            <!-- TIÊU ĐỀ TRANG (Đã sửa lỗi logic từ Đổi trả -> Thanh toán) -->
            <h1 class="text-center mb-4 fw-bold text-dark">
                <i class="fa-solid fa-wallet"></i> CHÍNH SÁCH THANH TOÁN
            </h1>

            <!-- Giao diện Sổ tay (Notebook) -->
            <div class="notebook">
                <div class="accordion" id="paymentNotebook">

                    <!-- MỤC A: HÌNH THỨC THANH TOÁN -->
                    <div class="accordion-item notebook-page">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#paymentA">
                                <span class="page-icon bg-blue"><i class="fa-solid fa-credit-card"></i></span>
                                Hình thức thanh toán
                            </button>
                        </h2>
                        <div id="paymentA" class="accordion-collapse collapse" data-bs-parent="#paymentNotebook">
                            <div class="accordion-body">
                                <ul class="policy-list">
                                    <!-- COD -->
                                    <li>
                                        <span class="policy-item-icon text-success"><i class="fa-solid fa-money-bill-wave"></i></span>
                                        <div class="policy-item-content">
                                            <strong>Thanh toán khi nhận hàng (COD)</strong>
                                            <p>Thanh toán trực tiếp bằng tiền mặt cho nhân viên giao hàng khi nhận sản phẩm.</p>
                                        </div>
                                    </li>
                                    <!-- Chuyển khoản -->
                                    <li>
                                        <span class="policy-item-icon text-primary"><i class="fa-solid fa-building-columns"></i></span>
                                        <div class="policy-item-content">
                                            <strong>Chuyển khoản ngân hàng</strong>
                                            <p>Thanh toán qua tài khoản ngân hàng theo thông tin Gấu Bakery cung cấp.</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- MỤC B: QUY ĐỊNH THANH TOÁN -->
                    <div class="accordion-item notebook-page">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#paymentB">
                                <span class="page-icon bg-red"><i class="fa-solid fa-circle-exclamation"></i></span>
                                Quy định thanh toán
                            </button>
                        </h2>
                        <div id="paymentB" class="accordion-collapse collapse" data-bs-parent="#paymentNotebook">
                            <div class="accordion-body">
                                <ul class="policy-list">
                                    <!-- Xác nhận -->
                                    <li>
                                        <span class="policy-item-icon text-warning"><i class="fa-solid fa-file-invoice"></i></span>
                                        <div class="policy-item-content">
                                            <strong>Xác nhận đơn hàng</strong>
                                            <p>Đơn hàng sẽ chỉ được xử lý và giao đi sau khi hệ thống xác nhận thanh toán thành công (đối với chuyển khoản).</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- MỤC C: BẢO MẬT THANH TOÁN -->
                    <div class="accordion-item notebook-page">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#paymentC">
                                <span class="page-icon bg-green"><i class="fa-solid fa-shield-halved"></i></span>
                                Bảo mật thanh toán
                            </button>
                        </h2>
                        <div id="paymentC" class="accordion-collapse collapse" data-bs-parent="#paymentNotebook">
                            <div class="accordion-body">
                                <ul class="policy-list">
                                    <!-- Bảo mật -->
                                    <li>
                                        <span class="policy-item-icon text-success"><i class="fa-solid fa-lock"></i></span>
                                        <div class="policy-item-content">
                                            <strong>Bảo mật thông tin</strong>
                                            <p>Mọi thông tin giao dịch và thanh toán của khách hàng đều được cam kết bảo mật tuyệt đối.</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div> <!-- Kết thúc Accordion -->
                
                <!-- Lời cảm ơn -->
                <p class="text-center fw-semibold mt-4 text-secondary">
                    💳 Cảm ơn Quý khách đã tin tưởng <strong>Gấu Bakery</strong>
                </p>
            </div>
        </div>
    </section>

    <!-- PHẦN 4: SCRIPTS & FOOTER -->
    <!-- Bootstrap JS Bundle (Bắt buộc để Accordion hoạt động) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php 
// Include footer
include 'footer.html'; 
?>
