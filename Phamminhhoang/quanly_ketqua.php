<?php
// Dữ liệu giả lập cho trang Quản lý Kết Quả (Dashboard Metrics)
$metrics = [
    'total_students' => 5800,
    'total_activities' => 125,
    'average_points' => 75.3,
    'violations_reported' => 45,
];

// Dữ liệu giả lập cho Bảng xếp hạng/Tra cứu
$ranking_list = [
    ['rank' => 1, 'id' => '2001010001', 'name' => 'Nguyễn Thị A', 'class' => 'DH20CNTT', 'points' => 98, 'rating' => 'Xuất Sắc'],
    ['rank' => 2, 'id' => '2001010045', 'name' => 'Lê Văn B', 'class' => 'DH20KT', 'points' => 95, 'rating' => 'Xuất Sắc'],
    ['rank' => 3, 'id' => '2101010022', 'name' => 'Phạm Thị C', 'class' => 'DH21DL', 'points' => 88, 'rating' => 'Tốt'],
    ['rank' => 4, 'id' => '1901010078', 'name' => 'Hoàng Minh D', 'class' => 'DH19QTKD', 'points' => 72, 'rating' => 'Khá'],
];

// Hàm dùng chung để tạo sidebar (Đảm bảo mục KẾT QUẢ active)
function render_sidebar($active_page) {
    $menu_items = [
        ['href' => 'home_admin.php', 'icon' => 'fas fa-home', 'label' => 'HOME'],
        ['href' => 'quanly_quantri.php', 'icon' => 'fas fa-user-shield', 'label' => 'QUẢN TRỊ'],
        ['href' => 'them_hoat_dong.php', 'icon' => 'fas fa-list-alt', 'label' => 'HOẠT ĐỘNG'],
        ['href' => 'quanly_noiquy.php', 'icon' => 'fas fa-gavel', 'label' => 'NỘI QUY - VI PHẠM'],
        ['href' => 'quanly_phanhoi.php', 'icon' => 'fas fa-comment', 'label' => 'PHẢN HỒI'],
        ['href' => 'quanly_ketqua.php', 'icon' => 'fas fa-chart-bar', 'label' => 'KẾT QUẢ'],
    ];

    $html = '<div class="hufi-logo" style="padding: 15px 20px; font-weight: 700; font-size: 1.5em; color: white;">HUFI</div>';
    $html .= '<div class="user-profile">';
    $html .= '<img src="https://placehold.co/40x40/007bff/ffffff?text=AD" onerror="this.onerror=null;this.src=\'https://via.placeholder.com/40\';" alt="Admin Avatar">';
    $html .= '<div><strong>AdminStord</strong><small>Administrator</small>';
    $html .= '<div style="font-size: 12px; display: flex; align-items: center;">';
    $html .= '<span style="height: 8px; width: 8px; background-color: #28a745; border-radius: 50%; display: inline-block; margin-right: 5px;"></span>Online</div></div>';
    $html .= '</div>';
    
    $html .= '<div class="sidebar-menu">';
    foreach ($menu_items as $item) {
        $active_class = (basename($item['href']) === $active_page) ? 'active' : '';
        $html .= '<a href="' . $item['href'] . '" class="' . $active_class . '">';
        $html .= '<i class="' . $item['icon'] . '"></i> ' . $item['label'] . '</a>';
    }
    $html .= '<div style="text-align: center; padding: 15px; border-top: 1px solid #343a40;">';
    $html .= '<button style="background-color: #dc3545; border: none; color: white; padding: 8px 15px; border-radius: 4px; cursor: pointer;"><i class="fas fa-power-off"></i> Đăng xuất</button>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Kết Quả | HUFI Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS dùng chung */
        :root { --hufi-blue: #007bff; --sidebar-bg: #212529; --sidebar-width: 250px; }
        body { font-family: 'Roboto', sans-serif; background-color: #f4f7f6; margin: 0; padding: 0; display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background-color: var(--sidebar-bg); color: #f8f9fa; height: 100vh; position: fixed; overflow-y: auto; transition: transform 0.3s ease-in-out; z-index: 1000; }
        .user-profile { padding: 15px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #343a40; }
        .user-profile img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .user-profile small { display: block; font-size: 11px; color: #adb5bd; }
        .sidebar-menu a { display: flex; align-items: center; color: #f8f9fa; text-decoration: none; padding: 15px 20px; font-weight: 500; border-left: 5px solid transparent; gap: 10px; }
        .sidebar-menu a.active { background-color: #007bff; border-left-color: #ffc107; }
        .sidebar-menu a:hover:not(.active) { background-color: #343a40; }
        .menu-toggle { display: none; position: fixed; top: 15px; left: 15px; z-index: 1001; background: var(--hufi-blue); color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .main-content { margin-left: var(--sidebar-width); flex-grow: 1; padding: 20px; transition: margin-left 0.3s ease-in-out; }
        .content-card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08); margin-bottom: 20px; }
        
        /* Dashboard Metrics */
        .metric-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .metric-card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; align-items: center; justify-content: space-between; border-left: 5px solid; }
        .metric-card i { font-size: 2.5em; opacity: 0.6; }
        .metric-card .value { font-size: 1.8em; font-weight: 700; color: #333; }
        .metric-card .label { font-size: 0.9em; color: #666; font-weight: 500; }

        .card-students { border-left-color: #007bff; color: #007bff; }
        .card-activities { border-left-color: #28a745; color: #28a745; }
        .card-points { border-left-color: #ffc107; color: #ffc107; }
        .card-violations { border-left-color: #dc3545; color: #dc3545; }

        /* Tra cứu & Bảng xếp hạng */
        .search-form { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-form input[type="text"], .search-form select { padding: 10px; border: 1px solid #ccc; border-radius: 4px; flex-grow: 1; }
        .search-form button { padding: 10px 15px; background-color: var(--hufi-blue); color: white; border: none; border-radius: 4px; cursor: pointer; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background-color: #f8f9fa; font-weight: 700; color: #333; }
        tr:hover { background-color: #f1f1f1; }
        
        /* Xếp hạng */
        .rating-XuấtSắc { background-color: #28a745; color: white; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .rating-Tốt { background-color: #007bff; color: white; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .rating-Khá { background-color: #ffc107; color: #333; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        .rating-Yếu { background-color: #dc3545; color: white; padding: 4px 8px; border-radius: 4px; font-weight: 500; }
        
        .action-btn { background-color: var(--hufi-blue); color: white; border: none; padding: 8px 12px; border-radius: 4px; cursor: pointer; margin-right: 5px; transition: background-color 0.2s; }

        @media (max-width: 768px) {
            .sidebar { width: 100%; max-width: var(--sidebar-width); transform: translateX(-100%); position: fixed; top: 0; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 70px; }
            .menu-toggle { display: block; }
            .table-container { overflow-x: auto; }
            table { width: 700px; } 
            .search-form { flex-direction: column; }
            .metric-grid { grid-template-columns: 1fr; }
        }
        .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 999; }
        .overlay.active { display: block; }
    </style>
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i> Menu</button>
    
    <div class="sidebar" id="sidebar">
        <?php echo render_sidebar('quanly_ketqua.php'); ?>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="main-content">
        <h1 style="color: #333; margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px;"><i class="fas fa-chart-bar"></i> Quản Lý Kết Quả & Thống Kê</h1>

        <!-- 1. DASHBOARD METRICS -->
        <h2>Tổng quan Hệ thống</h2>
        <div class="metric-grid">
            <div class="metric-card card-students">
                <div>
                    <div class="label">Tổng Sinh Viên</div>
                    <div class="value"><?= number_format($metrics['total_students']) ?></div>
                </div>
                <i class="fas fa-users"></i>
            </div>
            <div class="metric-card card-activities">
                <div>
                    <div class="label">Tổng Hoạt Động</div>
                    <div class="value"><?= number_format($metrics['total_activities']) ?></div>
                </div>
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="metric-card card-points">
                <div>
                    <div class="label">Điểm RL Trung bình</div>
                    <div class="value"><?= $metrics['average_points'] ?></div>
                </div>
                <i class="fas fa-medal"></i>
            </div>
            <div class="metric-card card-violations">
                <div>
                    <div class="label">Vi Phạm Cần Xử lý</div>
                    <div class="value"><?= $metrics['violations_reported'] ?></div>
                </div>
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>

        <!-- 2. TRA CỨU KẾT QUẢ SINH VIÊN -->
        <div class="content-card">
            <h3>Tra Cứu Kết Quả Chi Tiết</h3>
            <form class="search-form" onsubmit="searchResult(event)">
                <input type="text" id="searchInput" placeholder="Nhập Mã SV, Tên SV, hoặc Lớp..." required>
                <select id="searchFilter">
                    <option value="all">Tất cả</option>
                    <option value="class">Theo Lớp</option>
                    <option value="major">Theo Ngành</option>
                </select>
                <button type="submit"><i class="fas fa-search"></i> Tra Cứu</button>
                <button type="button" class="action-btn" style="background-color: #17a2b8;"><i class="fas fa-file-export"></i> Xuất Báo Cáo</button>
            </form>

            <h4>Bảng Xếp Hạng Top (Giả lập)</h4>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Hạng</th>
                            <th>Mã SV</th>
                            <th>Họ Tên</th>
                            <th>Lớp</th>
                            <th>Tổng Điểm RL</th>
                            <th>Xếp Loại</th>
                            <th>Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ranking_list as $student): ?>
                        <tr>
                            <td><?= $student['rank'] ?></td>
                            <td><?= $student['id'] ?></td>
                            <td><?= $student['name'] ?></td>
                            <td><?= $student['class'] ?></td>
                            <td><span style="font-weight: 700; color: #007bff;"><?= $student['points'] ?></span></td>
                            <td>
                                <span class="rating-<?= str_replace(' ', '', $student['rating']) ?>">
                                    <?= $student['rating'] ?>
                                </span>
                            </td>
                            <td>
                                <button class="action-btn detail-btn" title="Xem lịch sử chi tiết"><i class="fas fa-info-circle"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- CẤU TRÚC MODAL XEM CHI TIẾT LỊCH SỬ -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Lịch Sử Hoạt Động Của SV: <span id="svName"></span></h2>
            <div class="modal-body" id="detailContent">
                <p><strong>Mã SV:</strong> <span id="svId"></span></p>
                <p><strong>Lớp:</strong> <span id="svClass"></span></p>
                <p><strong>Tổng Điểm:</strong> <span id="svPoints" style="font-weight: 700; color: #007bff;"></span></p>
                
                <h4 style="margin-top: 20px; border-bottom: 1px solid #eee; padding-bottom: 5px;">Danh sách Hoạt Động Đã Tham Gia (Giả lập)</h4>
                <div class="message-box" style="font-size: 0.9em;">
                    <ul>
                        <li><span style="font-weight: 600;">HD002: Giải bóng đá (5/12/2025)</span> - Cộng 25 điểm</li>
                        <li><span style="font-weight: 600;">HD001: Hiến máu tình nguyện (20/11/2025)</span> - Cộng 10 điểm</li>
                        <li><span style="font-weight: 600; color: #dc3545;">VP001: Đi trễ (22/11/2025)</span> - Trừ 5 điểm</li>
                    </ul>
                </div>
            </div>
            <button class="action-btn" style="margin-top: 20px; width: 100%;" onclick="closeModal()">Đóng</button>
        </div>
    </div>
    <!-- KẾT THÚC CẤU TRÚC MODAL -->

    <script>
        // --- KHAI BÁO BIẾN DÙNG CHUNG ---
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const modal = document.getElementById('detailModal');
        
        // --- CÁC HÀM CƠ BẢN VỀ GIAO DIỆN ---
        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }
        
        function updateMainContentMargin() {
            const mainContent = document.querySelector('.main-content');
            const sidebarWidth = sidebar.offsetWidth; 
            if (window.innerWidth > 768) {
                mainContent.style.marginLeft = `${sidebarWidth}px`;
            } else {
                mainContent.style.marginLeft = '0';
            }
        }
        window.addEventListener('resize', updateMainContentMargin);
        window.addEventListener('load', updateMainContentMargin);

        // --- HÀM XỬ LÝ MODAL ---
        function openModal() {
            modal.style.display = "block";
        }

        function closeModal() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }
        
        // Xử lý nút TRA CỨU
        function searchResult(e) {
            e.preventDefault();
            const query = document.getElementById('searchInput').value;
            const filter = document.getElementById('searchFilter').value;
            alert(`Đang tìm kiếm với từ khóa "${query}" theo tiêu chí: ${filter} (Thao tác GIẢ LẬP)`);
            // Thực tế: Gửi AJAX request đến server và cập nhật bảng ranking_list
        }

        // Xử lý nút XEM LỊCH SỬ CHI TIẾT
        document.querySelectorAll('.detail-btn').forEach(button => {
            button.onclick = function() {
                const row = this.closest('tr');
                
                // Lấy dữ liệu từ hàng (giả lập)
                const svId = row.cells[1].textContent;
                const svName = row.cells[2].textContent;
                const svClass = row.cells[3].textContent;
                const svPoints = row.cells[4].textContent;

                // Điền dữ liệu vào Modal
                document.getElementById('svId').textContent = svId;
                document.getElementById('svName').textContent = svName;
                document.getElementById('svClass').textContent = svClass;
                document.getElementById('svPoints').textContent = svPoints;

                openModal();
            };
        });
    </script>
</body>
</html>