<?php
// Dữ liệu giả lập cho trang Quản lý Quản trị (tái sử dụng từ file quanly_quantri.php)
$admin_list = [
    ['id' => 'AD001', 'name' => 'Nguyễn Văn Admin', 'role' => 'Administrator', 'email' => 'admin@hufi.edu.vn', 'status' => 'Active'],
    ['id' => 'AD002', 'name' => 'Lê Thị Giảng Viên', 'role' => 'Giảng Viên Cấp Khoa', 'email' => 'lethi@hufi.edu.vn', 'status' => 'Active'],
    ['id' => 'AD003', 'name' => 'Trần Văn Nhân Viên', 'role' => 'Nhân Viên Hỗ Trợ', 'email' => 'tranvan@hufi.edu.vn', 'status' => 'Inactive'],
];

// Hàm dùng chung để tạo sidebar (ĐÃ SỬA LỖI TRÙNG LẶP MENU)
function render_sidebar($active_page) {
    $menu_items = [
        ['href' => 'home_admin.php', 'icon' => 'fas fa-home', 'label' => 'HOME'],
        ['href' => 'quanly.php', 'icon' => 'fas fa-user-shield', 'label' => 'QUẢN TRỊ'],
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

// Dữ liệu giả lập cho dashboard
$total_admins = count($admin_list);
$total_active = count(array_filter($admin_list, fn($a) => $a['status'] === 'Active'));
$new_feedback = 7;
$pending_activities = 3;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOME | HUFI Admin Dashboard</title>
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
        .content-card { background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08); }
        
        /* Cụ thể cho trang này */
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px; }
        .stat-card { background-color: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); padding: 20px; display: flex; align-items: center; justify-content: space-between; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { font-size: 3em; opacity: 0.7; }
        .stat-info { text-align: right; }
        .stat-info h2 { margin: 0; font-size: 2.5em; font-weight: 700; }
        .stat-info p { margin: 0; font-size: 0.9em; color: #6c757d; font-weight: 500; }

        .bg-blue { background-color: var(--hufi-blue); color: white; }
        .bg-green { background-color: #28a745; color: white; }
        .bg-orange { background-color: #ffc107; color: #333; }
        .bg-red { background-color: #dc3545; color: white; }
        
        .recent-activity { margin-top: 30px; }

        /* Media Queries */
        @media (max-width: 768px) {
            .sidebar { width: 100%; max-width: var(--sidebar-width); transform: translateX(-100%); position: fixed; top: 0; }
            .sidebar.open { transform: translateX(0); }
            .main-content { margin-left: 0; padding-top: 70px; }
            .menu-toggle { display: block; }
        }
    </style>
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()"><i class="fas fa-bars"></i> Menu</button>
    
    <div class="sidebar" id="sidebar">
        <?php echo render_sidebar('home_admin.php'); ?>
    </div>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="main-content">
        <h1 style="color: #333; margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px;"><i class="fas fa-tachometer-alt"></i> Dashboard Tổng Quan</h1>

        <div class="dashboard-grid">
            <a href="quanly_quantri.php" style="text-decoration: none;">
                <div class="stat-card bg-blue">
                    <i class="fas fa-users-cog stat-icon"></i>
                    <div class="stat-info">
                        <h2><?= $total_admins ?></h2>
                        <p>Tổng Quản Trị Viên</p>
                    </div>
                </div>
            </a>
            <div class="stat-card bg-green">
                <i class="fas fa-user-check stat-icon"></i>
                <div class="stat-info">
                    <h2><?= $total_active ?></h2>
                    <p>Đang Hoạt Động</p>
                </div>
            </div>
            <a href="quanly_phanhoi.php" style="text-decoration: none;">
                <div class="stat-card bg-orange">
                    <i class="fas fa-comment-dots stat-icon"></i>
                    <div class="stat-info">
                        <h2><?= $new_feedback ?></h2>
                        <p>Phản Hồi Mới</p>
                    </div>
                </div>
            </a>
            <a href="them_hoat_dong.php" style="text-decoration: none;">
                <div class="stat-card bg-red">
                    <i class="fas fa-tasks stat-icon"></i>
                    <div class="stat-info">
                        <h2><?= $pending_activities ?></h2>
                        <p>Hoạt Động Chờ Duyệt</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="recent-activity content-card">
            <h3>Hoạt Động Gần Đây</h3>
            <ul>
                <li>AdminStord đã cập nhật Vai trò của người dùng AD002.</li>
                <li>Hệ thống ghi nhận 5 vi phạm nội quy mới.</li>
                <li>Đã thêm hoạt động 'Hiến máu tình nguyện' vào danh sách chờ duyệt.</li>
                <li>Người dùng AD003 đã được đánh dấu là 'Inactive'.</li>
            </ul>
            <p style="margin-top: 15px;"><a href="quanly_ketqua.php" style="color: var(--hufi-blue); text-decoration: none; font-weight: 500;">Xem chi tiết báo cáo...</a></p>
        </div>
    </div>

    <script>
        // JavaScript dùng chung
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }
        function updateMainContentMargin() {
            const mainContent = document.querySelector('.main-content');
            const sidebar = document.getElementById('sidebar');
            const sidebarWidth = sidebar.offsetWidth; 
            if (window.innerWidth > 768) {
                mainContent.style.marginLeft = `${sidebarWidth}px`;
            } else {
                mainContent.style.marginLeft = '0';
            }
        }
        window.addEventListener('resize', updateMainContentMargin);
        window.addEventListener('load', updateMainContentMargin);
    </script>
</body>
</html>